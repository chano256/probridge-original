<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentRequest;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use App\Models\University;
use App\Traits\HelperTrait;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Config;

class StudentController extends Controller
{
    use HelperTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = Student::active();

        if (isset($request->search)) {
            $builder = Student::whereHas('user', function ($query) use ($request) {
                $query->where('name', $request->search);
            });
        }
        $agents = $builder->orderBy($order_column, $sort)->paginate($per_page);
        return StudentResource::collection($agents);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StudentRequest $request)
    {
        $data = $request->validated();
        $student = Student::create($data);
        return new JsonResource($student);
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        $student = Student::findOrFail($student->id);
        $student->no_of_views = $student->no_of_views++;
        $student->save();
        return new StudentResource($student);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StudentRequest $request, Student $student)
    {
        $data = $request->validated();
        $student = Student::findOrFail($student->id);
        $student->update($data);

        $user = $student->user;
        $user->update($data);
        return new StudentResource($student);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student = Student::findOrFail($student->id);
        $student->update(['deleted' => true]);
        return new StudentResource($student);
    }

     /**
     * Remove the specified resource from storage.
     */
    public function match(Student $student, University $University)
    {
        $student = Student::findOrFail($student->id);
        $university = University::findOrFail($University->id);

        abort_unless (
            $university->applicationRequirement,
            422,
            "University Application requirements do not exist. Please contact the university"
        );

        abort_unless (
            $student->primarySevenResult,
            422,
            "Please upload primary seven results to use matching"
        );

        abort_unless (
            $student->seniorFourResult,
            422,
            "Please upload senior four results to use matching"
        );

        abort_unless (
            $student->seniorSixResult,
            422,
            "Please upload senior six results to use matching"
        );

        $required_points = $university->applicationRequirement->grade_points ?? 0;
        $career_choices = $student->careerChoice->where('university_id', $university->id)->pluck(['universities'])->toArray();
        $reasons = array();
        $param_count = 0;
        $pass_count  = 0;

        if ($student->careerChoice) {
            if (in_array($university->id, $career_choices)) {
                array_push($reasons, "University is Student career choice");
                $pass_count ++;
            }
            $param_count ++;
        } else {
            $param_count ++;
            array_push($reasons, "No career choices on student profile");
        }

        if ($this->getGradedPoints($student) >= $required_points){
            array_push($reasons, "Points meet the university acceptance limit");
            $param_count ++;
            $pass_count ++;

        } else {
            if (!$university->applicationRequirement) {
                array_push($reasons, "University has not set its cut off points");
            }
            array_push($reasons, "You don't meet the required {$required_points} points");
            $param_count ++;
        }

        $pass_rate = $pass_count/$param_count * 100;

        if ($pass_rate < 50) {
            $student->drop->create(["reasons" => $reasons]);
        }

        return new JsonResource(['pass_rate' => $pass_rate, 'reasons' => $reasons]);
    }

    public function changeWallpaper(Request $request, Student $student)
    {
        $request->validate(['wallpaper' => 'required|file|image|mimes:jpeg,png,jpg|max:2048']);

        $data['wallpaper'] = $this->uploadFile($request, 'wallpaper');

        $student = Student::findOrFail($student->id);
        $user = $student->user;
        $user->update(['wallpaper' => $data['wallpaper']]);

        return new StudentResource($student);
    }
}

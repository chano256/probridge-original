<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentCareerChoiceRequest;
use App\Http\Resources\StudentCareerChoiceResource;
use App\Models\Student;
use App\Models\StudentCareerChoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class StudentCareerChoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = StudentCareerChoice::query();

        $results = $builder->orderBy($order_column, $sort)->paginate($per_page);
        return StudentCareerChoiceResource::collection($results);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StudentCareerChoiceRequest $request)
    {
        $data = $request->validated();

        if (!isset($data['student_id'])) {
            $data['student_id'] = auth()->user()->id;
        }

        $choices = StudentCareerChoice::Create($data);

        return new StudentCareerChoiceResource($choices);
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        $student = Student::findOrFail($student->id);

        return StudentCareerChoiceResource::collection($student->careerChoice);
    }

    // /**
    //  * Update the specified resource in storage.
    //  */
    // public function update(Request $request, StudentCareerChoice $studentCareerChoice)
    // {
    //     $data = $request->validated();

    //     $result = StudentCareerChoice::findOrFail($studentCareerChoice->id);

    //     $result->update($data);

    //     return new StudentCareerChoiceResource($result);
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $result = StudentCareerChoice::findOrFail($id);
        $result->delete();
        return new StudentCareerChoiceResource($result);
    }
}

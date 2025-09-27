<?php

namespace App\Http\Controllers;

use App\Http\Requests\UniversityRequest;
use App\Http\Resources\UniversityResource;
use App\Models\Arena;
use App\Models\Course;
use App\Models\Scholarship;
use App\Models\Student;
use App\Models\University;
use App\Models\UniversityCode;
use App\Traits\HelperTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class UniversityController extends Controller
{
    use HelperTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('app.records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'universities.id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');


        $builder = University::active()->join('users', 'users.id', '=', 'universities.user_id')
            ->select('universities.*', 'users.id as user_id', 'users.name as name');

        if (isset($request->search)) {
            $builder = University::whereHas('user', function ($query) use ($request) {
                $query->where('name', $request->search);
            })->OrWhere('code', $request->search);
        }

        if ($request->similar && auth()->check()) {
            $builder = University::active()->join('users', 'users.id', '=', 'universities.user_id')
            ->select('universities.*', 'users.id as user_id', 'users.name as name')
            ->whereIn('universities.id', $this->similarUniversities());
        }

        // $data = (object)[
        //     'context' => 'universities',
        //     'builder' => $builder
        // ];
        
        // $filters = [
        //     SearchFilter::class,
        //     CountryFilter::class
        // ];

        //$data = app(Pipeline::class)->send($data)->through($filters)->thenReturn();

        $universities = $builder->orderBy($order_column, $sort)->paginate($per_page);
        return UniversityResource::collection($universities);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UniversityRequest $request)
    {
        DB::beginTransaction();
        $data = $request->validated();

        $code = UniversityCode::whereShortCode($data['code'])->first();

        abort_unless(
            $code,
            422,
            "University code {$data['code']} does not exist. Contact Administrator or Change Code"
        );

        $university = University::create($data);
        $university->user->update(['name' => $code->full_name]);

        DB::commit();
        return new UniversityResource($university);

    }

    /**
     * Display the specified resource.
     */
    public function show(University $university)
    {
        $university = University::findOrFail($university->id);
        $university->no_of_views = $university->no_of_views++;
        $university->save();
        return new UniversityResource($university);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UniversityRequest $request, University $university)
    {
        DB::beginTransaction();
        $data = $request->validated();

        
        $code = UniversityCode::whereShortCode($data['code'])->first();

        abort_unless(
            $code,
            422,
            "University code {$data['code']} does not exist. Contact Administrator or Change Code"
        );

        $university = University::findOrFail($university->id);


        abort_unless($university->user_id == Auth::user()->id, 403, 'Unauthorized to update university profile');

        $updateData = [
            'name' => $code->full_name
        ];

        if ($data["current_address"]) {
            $updateData['current_address'] = $data['current_address'];
        }

        if ($data["home_address"]) {
            $updateData['home_address'] = $data['home_address'];
        }

        $university->user->update($updateData);

        $university->bio()->updateOrCreate(["university_id" => $university->id],
            [
                "religious_affiliation" => $data['religious_affiliation'],
                "accreditation_status" => $data['accreditation_status'], 
                "affiliated_body" => $data['affiliated_body'],
                "classification" =>  $data['classification'],
                "number_of_faculties" => $data['number_of_faculties'] ?? $university->faculty()->count(),
                "speciality" => $data['speciality']
            ]
        );

        $university->update(Arr::except(
            $data, 
            [
                'name',
                'logo',
                'current_address',
                'home_address',
                "religious_affiliation",
                "accreditation_status",
                "affiliated_body",
                "classification",
                "speciality"
            ]
        ));

        DB::commit();
        return  new UniversityResource($university);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(University $university)
    {
        $university = University::findOrFail($university->id);
        $university->update(['deleted' => true]);
        return new UniversityResource($university);
    }

    public function changeWallpaper(Request $request, University $university)
    {
        $request->validate(['wallpaper' => 'required|file|image|mimes:jpeg,png,jpg|max:2048']);

        $data['wallpaper'] = $this->uploadFile($request, 'wallpaper');

        $university = University::findOrFail($university->id);
        $user = $university->user;
        $user->update(['wallpaper' => $data['wallpaper']]);

        return new UniversityResource($university);
    }

    
     /**
     * Remove the specified resource from storage.
     */
    public function similar(University $University)
    {
        $university = University::findOrFail($University->id);

        abort_unless(
            $university->bio, 
            422,
            "University has no bio, Please contact admninistrator to match"
        );

        $univCourses  = Course::whereHas('department.faculty.campus', function ($camp) use ($university) {
            return $camp->whereIn('university_id', [$university->id]);
        })->pluck('name');

        $statCollection = collect();

        $univCollection = University::active()
        ->where('id', '!=', $university->id)
        ->whereHas('bio')
        ->get();

        foreach ($univCollection as $univ) {
            //try {
                if ($university->bio->religious_affiliation == $univ->bio->religious_affiliation) {

                    $statCollection->push(['university_id' => $univ->id, 'code' => $univ->code, 'score' => 1]);
                }


                if ($university->bio->affiliated_body == $univ->bio->affiliated_body) {
                    $statCollection->push(['university_id' => $univ->id, 'code' => $univ->code, 'score' => 1]);
                }
    
                if ($university->bio->accreditation_status == $univ->bio->accreditation_status) {
                    $statCollection->push(['university_id' => $univ->id, 'code' => $univ->code, 'score' => 10]);
                }
    
                if ($University->bio->classification == $univ->bio->classification) {
                    $statCollection->push(['university_id' => $univ->id, 'code' => $univ->code, 'score' => 10]);
                }
    
                if ($university->bio->speciality == $univ->bio->speciality) {
                    $statCollection->push(['university_id' => $univ->id, 'code' => $univ->code, 'score' => 10]);
                }
    
                if (($univ->bio->rank >= $university->bio->rank -5) && ($univ->bio->rank <= $university->bio->rank + 5)) { //check if between rank -10 , rank +10
                    $statCollection->push(['university_id' => $univ->id, 'code' => $univ->code, 'score' => 10]);
                }
    
                if ($university->bio->number_of_faculties ==  $univ->bio->number_of_faculties) {
                    $statCollection->push(['university_id' => $univ->id, 'code' => $univ->code, 'score' => 10]);
                }
    
                if (Carbon::parse($university->year_of_establishment)->lte($univ->year_of_establishment)) {
                    $statCollection->push(['university_id' => $univ->id, 'code' => $univ->code, 'score' => 10]);
                }
    
                if (Carbon::parse($university->year_of_establishment)->gte($univ->year_of_establishment + 5) ){
                    $statCollection->push(['university_id' => $univ->id, 'code' => $univ->code, 'score' => 10]);
                }
    
                if (Str::contains($university->user->address, $univ->user->address)) {
                    $statCollection->push(['university_id' => $univ->id, 'code' => $univ->code, 'score' => 10]);
                }

                $SimilarCourseCount = 0;

                foreach ($univCourses as $crsName) {
                    foreach (explode(' ',$crsName) as $search) {
                        $similar_courses_count = Course::whereHas('department.faculty.campus', function ($camp) use ($univ) {
                            return $camp->whereIn('university_id', [$univ->id]);
                        })->whereLike('name', '%'.$search.'%')->count();

                        $SimilarCourseCount += $similar_courses_count;
                    }
                }

                $statCollection->push(['university_id' => $univ->id,  'code' => $univ->code, 'score' => $SimilarCourseCount * 10]);
            
            //}  catch (Exception $ex) {
            //    dump($ex->getMessage());
           //     Log::error($ex->getMessage());
            //    Response()->json(['message' => 'Action failed, Contact Administrator']);
            //}
        }

            //group results by university code
        $reducedResults = $statCollection->reduce(
            function($carry, $item) {
                if(!isset($carry[$item['code']])){ 
                    $carry[$item['code']] = ['university_id'=> $item['university_id'], 'score'=>$item['score']]; 
                } else {
                    $carry[$item['code']]['score'] += $item['score']; 
                } 

                return $carry; 
            }
        );
          //take first 3 items of the resulting array 
        return new JsonResource(array_splice($reducedResults, 0, 3));
    }

    public function UniversityList(Request $request)
    {
        $json_path = resource_path('json-files/universities.json');
        if (File::exists($json_path)) {
            $file = File::get($json_path);
            $universities = json_decode($file, true);

            return new JsonResource($universities);
        }

        return Response()->json(['message' => 'Action failed, Contact Administrator']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function compare()
    {
        $userType = auth()->user()->user_types;

        $Arena = Arena::active()->latest()->first();
        abort_if (
            !isset($Arena), 
            422, 
            "You have no arena yet. Select items from the market place first"
        );

        abort_unless(
            ($Arena->universities || $Arena->scholarships), 
            422, 
            "Please Add an item to the arena"
        );

        $data = array('universities' => null, 'scholarhips' => null);

        //university will not be included in comparison data if it has no bio
        if ($Arena->universities) {
            $univCollection = University::active()
            ->whereIn('id', $Arena->universities)
            ->whereHas('bio')
            ->get();

            $data['universities'] = $univCollection->map(function($univ) {
                return [
                    'name' => $univ->user->name,
                    'code' => $univ->code,
                    'address' => $univ->user->address,
                    'no_of_programs' =>  $univ->faculty->count(function($fac) { return $fac->course;})
                ];
            });    
        }

        if ($Arena->scholarships) {
            $scholarships  = Scholarship::whereIn('id',  $Arena->scholarships)->get();
            $data['scholarhips'] = $scholarships->map(function($sch) {
                return [
                    'name' => $sch->name,
                    'sponsoring_organization' => $sch->sponsoring_organization->name,
                    'address' => $sch->sponsoring_organization->address,
                    'no_of_programs' => $sch->application ?  $sch->application->count() : 0
                ];
            });
        }
        
        return new JsonResource($data);
    }

    /**
     * Get student suitable university depending on their career choices
     */
    public function similarUniversities()
    {
        $student = Student::where('user_id', auth()->user()->id)->first();
        $careerChoices = $student->careerChoice;

        abort_unless (
            $student->bio,
            422,
            "Student has no bio. Please update the bio information to proceed"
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

        abort_if(
            $careerChoices->isEmpty(),
            422,
            "Student has no career choices. The model requires this data to provide reliable results"
        );

        //compare student career choices
        $set1 = University::whereIn('id', $careerChoices->pluck(['universities']))->get()->toArray();

        //compare student grades
        $set2 = University::whereHas('applicationRequirement', function ($application) use ($student) {
            return $application->where("grade_points", "<=", $this->getGradedPoints($student));
        })->get('id')->toArray();


        //compare university coursees
        $set3 = University::whereHas('faculty', function ($fac) use ($careerChoices) {
            return $fac->whereHas(
                'course', 
                function ($course) use ($careerChoices) {
                    return $course->whereIn('courses.id', $careerChoices->pluck(['courses'])->toArray());
                } );
        })->get('id')->toArray();

        //compare religious affiliation
       $set4 =  University::whereHas('bio', function ($bio) use ($student) {
            return $bio->where("religious_affiliation", "=", $student->bio->religious_affiliation);
        })->get('id')->toArray();


        //compare ranks of returned universities by order
        $set5 = University::whereHas('bio', function ($bio) use ($student) {
            return $bio->where("religious_affiliation", "=", $student->bio->religious_affiliation);
        })->get('id')->toArray();

        $uniSet = array_unique(array_merge($set1, $set2, $set3, $set4, $set5));

        return $uniSet;
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\CourseRequest;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = Course::query();

        if ($request->has("faculty_id")) {
            $builder->whereHas('department.faculty', function ($fac) use($request) {
                $fac->whereId($request->input("faculty_id"));
            });
        }

        $courses = $builder->orderBy($order_column, $sort)->paginate($per_page);
        return CourseResource::collection($courses);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CourseRequest $request)
    {
        $data = $request->validated();

        $courseNameTaken = Course::whereName($data['name'])
        ->where('department_id', $data['department_id'])
        ->exists();

        abort_if($courseNameTaken, 422, "The course name has already been registered");

        DB::beginTransaction();
        $course = Course::create($data);
        DB::commit();

        return new CourseResource($course);
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        $course = Course::findOrFail($course->id);

        return new CourseResource($course);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CourseRequest $request, Course $course)
    {
        $data = $request->validated();

        $courseNameTaken = Course::whereName($data['name'])
        ->where('department_id', $data['department_id'])
        ->exists();

        abort_if($courseNameTaken, 422, "The course name has already been registered");

        DB::beginTransaction();
        $course = Course::findOrFail($course->id);
        $course->update($data);
        DB::commit();

        return new CourseResource($course);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        $course = Course::findOrFail($course->id);
        $course->update(['deleted' => true]);

        return new CourseResource($course);
    }

      
     /**
     * Remove the specified resource from storage.
     */
    public function similar(Course $Course)
    {
        $course = Course::findOrFail($Course->id);

        $statCollection = collect();

        $courseCollection = Course::active()
        ->where('id', '!=', $course->id)
        ->get();

        foreach ($courseCollection as $crs) {
            //try {
                if ($course->Tuition > $crs->Tuition) {
                    $statCollection->push(['course_id' => $crs->id, 'shortname' => $crs->shortname, 'score' => 100]);
                }

                if ($course->shortname == $crs->shortname) {
                    $statCollection->push(['course_id' => $crs->id, 'shortname' => $crs->shortname, 'score' => 50]);
                }
            
                if ($course->level == $crs->level) {
                    $statCollection->push(['course_id' => $crs->id, 'shortname' => $crs->shortname, 'score' => 10]);
                }

                if ($course->mode_of_study == $crs->mode_of_study) {
                    $statCollection->push(['course_id' => $crs->id, 'shortname' => $crs->shortname, 'score' => 10]);                
                }
    
                if ($course->Tuition == $crs->Tuition) {
                    $statCollection->push(['course_id' => $crs->id, 'shortname' => $crs->shortname, 'score' => 50]);
                }
    
                if ($Course->offers_scholarships == $crs->offers_scholarships) {
                    $statCollection->push(['course_id' => $crs->id, 'shortname' => $crs->shortname, 'score' => 5]);
                }
    
                if ($course->scholarship_details == $crs->scholarship_details) {
                    $statCollection->push(['course_id' => $crs->id, 'shortname' => $crs->shortname, 'score' => 5]);
                }

                //compare names of courses

                $SimilarCourseCount = 0;
                foreach (explode(' ',$crs->name) as $search) {
                    $similar_courses_count = Course::whereId($crs->id)->whereLike('name', '%'.$search.'%')->count();
                    $SimilarCourseCount += $similar_courses_count;
                }
                $statCollection->push(['course_id' => $crs->id,  'shortname' => $crs->code, 'score' => $SimilarCourseCount * 10]);
            
            //}  catch (Exception $ex) {
            //    dump($ex->getMessage());
           //     Log::error($ex->getMessage());
            //    Response()->json(['message' => 'Action failed, Contact Administrator']);
            //}
        }

            //group results by course code
        $reducedResults = $statCollection->reduce(
            function($carry, $item) {
                if(!isset($carry[$item['shortname']])){ 
                    $carry[$item['shortname']] = ['course_id'=> $item['course_id'], 'score'=>$item['score']]; 
                } else {
                    $carry[$item['shortname']]['score'] += $item['score']; 
                } 

                return $carry; 
            }
        );
          //take first 3 items of the resulting array 
        return new JsonResource(array_splice($reducedResults, 0, 3));
    }
}

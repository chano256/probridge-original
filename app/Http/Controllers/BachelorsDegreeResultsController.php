<?php

namespace App\Http\Controllers;

use App\Http\Requests\HigherEducationResultsRequest;
use App\Http\Resources\HigherEducationResultsResource;
use App\Models\BachelorsDegreeResults;
use App\Models\StudentAttachment;
use App\Traits\HelperTrait;
use Illuminate\Http\Request;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class BachelorsDegreeResultsController extends Controller
{
    use HelperTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'bachelors_degree_results.id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = BachelorsDegreeResults::query();

        $data = (object)[
            'context' => 'bachelors_degree_results',
            'builder' => $builder
        ];

        $filters = [];

        $data = app(Pipeline::class)->send($data)->through($filters)->thenReturn();

        $results = $data->builder->orderBy($order_column, $sort)->paginate($per_page);
        return HigherEducationResultsResource::collection($results);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HigherEducationResultsRequest $request)
    {
        DB::beginTransaction();
        $data = $request->validated();

        $transcript = null;
        $certificate = null;

        abort_if (
            BachelorsDegreeResults::where('course_id', $data['course_id'])
            ->whereStudentId($data['student_id'])
            ->exists(),
            422,
            "You have already provided results for the above course"
        );

        $attachemnts = StudentAttachment::whereStudentId($data['student_id'])->first();

        if ($request->hasFile('transcript')) {
            abort_if(
                $attachemnts->bachelors_degree_transcript, 
                422, 
                "Transcript has already been provided"
            );
            $transcript = $this->uploadFile($request, 'transcript');
        }

        if ($request->hasFile('certificate')) {
            abort_if(
                $attachemnts->bachelors_degree_certificate, 
                422, 
                "Certificate has already been provided"
            );
            $certificate = $this->uploadFile($request, 'certificate');
        }

        StudentAttachment::updateOrCreate(
            ['student_id' => $data['student_id']],
            [
                "bachelors_degree_certificate" => $certificate, 
                "bachelors_degree_transcript" => $transcript
            ]
        );

        $results = BachelorsDegreeResults::create($data);

        DB::commit();
        return new HigherEducationResultsResource($results);
    }

    /**
     * Display the specified resource.
     */
    public function show(BachelorsDegreeResults $result)
    {
        $result = BachelorsDegreeResults::findOrFail($result->id);
        return new HigherEducationResultsResource($result);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HigherEducationResultsRequest $request, BachelorsDegreeResults $result)
    {
        $data = $request->validated();

        DB::beginTransaction();

        $result = BachelorsDegreeResults::findOrFail($result->id);

        $transcript = $this->uploadFile($request, 'transcript');
        $certificate = $this->uploadFile($request, 'certificate');

        StudentAttachment::updateOrCreate(
            ['student_id' => $data['student_id']],
            [
                "bachelors_degree_certificate" => $certificate, 
                "bachelors_degree_transcript" => $transcript
            ]
        );

        $result->update($data);

        DB::commit();
        return new HigherEducationResultsResource($result);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BachelorsDegreeResults $result)
    {
        $result = BachelorsDegreeResults::findOrFail($result->id);
        $result->delete();
        return new HigherEducationResultsResource($result);
    }
}

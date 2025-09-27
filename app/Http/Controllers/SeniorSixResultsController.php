<?php

namespace App\Http\Controllers;

use App\Http\Requests\LowerEducationResultsRequest;
use App\Http\Resources\LowerEducationResultsResource;
use App\Models\SeniorSixResults;
use App\Models\Student;
use App\Models\StudentAttachment;
use App\Traits\HelperTrait;
use Illuminate\Http\Request;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class SeniorSixResultsController extends Controller
{
    use HelperTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'senior_six_results.id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = SeniorSixResults::query();

        $data = (object)[
            'context' => 'senior_six_results',
            'builder' => $builder
        ];

        $filters = [];

        $data = app(Pipeline::class)->send($data)->through($filters)->thenReturn();

        $results = $data->builder->orderBy($order_column, $sort)->paginate($per_page);
        return LowerEducationResultsResource::collection($results);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LowerEducationResultsRequest $request)
    {
        DB::beginTransaction();

        $data = $request->validated();
        $transcript = null;
        $certificate = null;

        Student::findOrFail($data['student_id']);
        abort_if (
            SeniorSixResults::whereStudentId($data['student_id'])->exists(),
            422,
            "You have already provided results for the above student, please update their results"
        );

        $attachemnts = StudentAttachment::whereStudentId($data['student_id'])->first();

        if ($request->hasFile('transcript')) {
            abort_if(
                $attachemnts->senior_six_transcript, 
                422, 
                "Senior Six Transcript has already been provided"
            );
            $transcript = $this->uploadFile($request, 'transcript');
        }

        if ($request->hasFile('certificate')) {
            abort_if(
                $attachemnts->senior_six_certificate, 
                422, 
                "Senior Six Certificate has already been provided"
            );
            $certificate = $this->uploadFile($request, 'certificate');
        }

        StudentAttachment::updateOrCreate(
            ['student_id' => $data['student_id']],
            [
                "senior_six_certificate" => $certificate, 
                "senior_six_transcript" => $transcript
            ]
        );

        $results = SeniorSixResults::create($data);

        DB::commit();
        return new LowerEducationResultsResource($results);
    }

    /**
     * Display the specified resource.
     */
    public function show(SeniorSixResults $result)
    {
        $result = SeniorSixResults::findOrFail($result->id);
        return new LowerEducationResultsResource($result);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LowerEducationResultsRequest $request, SeniorSixResults $result)
    {
        $data = $request->validated();

        DB::beginTransaction();

        $result = SeniorSixResults::findOrFail($result->id);

        $transcript = $this->uploadFile($request, 'transcript');
        $certificate = $this->uploadFile($request, 'certificate');

        StudentAttachment::updateOrCreate(
            ['student_id' => $data['student_id']],
            [
                "senior_six_certificate" => $certificate, 
                "senior_six_transcript" => $transcript
            ]
        );

        $result->update($data);

        DB::commit();
        return new LowerEducationResultsResource($result);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SeniorSixResults $result)
    {
        $result = SeniorSixResults::findOrFail($result->id);
        $result->delete();
        return new LowerEducationResultsResource($result);
    }
}

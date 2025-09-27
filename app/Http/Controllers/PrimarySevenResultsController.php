<?php

namespace App\Http\Controllers;

use App\Http\Requests\LowerEducationResultsRequest;
use App\Http\Resources\LowerEducationResultsResource;
use App\Models\PrimarySevenResults;
use App\Models\Student;
use App\Models\StudentAttachment;
use App\Traits\HelperTrait;
use Illuminate\Http\Request;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class PrimarySevenResultsController extends Controller
{
    use HelperTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'primary_seven_results.id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = PrimarySevenResults::query();

        $data = (object)[
            'context' => 'primary_seven_results',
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
            PrimarySevenResults::whereStudentId($data['student_id'])->exists(),
            422,
            "You have already provided results for the student, please update their results"
        );

        $attachemnts = StudentAttachment::whereStudentId($data['student_id'])->first();

        if ($request->hasFile('transcript')) {
            abort_if(
                $attachemnts->primary_seven_transcript, 
                422, 
                "P7 Transcript has already been provided"
            );
            $transcript = $this->uploadFile($request, 'transcript');
        }

        if ($request->hasFile('certificate')) {
            abort_if(
                $attachemnts->primary_seven_certificate, 
                422, 
                "P7 Certificate has already been provided"
            );
            $certificate = $this->uploadFile($request, 'certificate');
        }

        StudentAttachment::updateOrCreate(
            ['student_id' => $data['student_id']],
            [
                "primary_seven_certificate" => $certificate, 
                "primary_seven_transcript" => $transcript
            ]
        );

        $results = PrimarySevenResults::create($data);

        DB::commit();
        return new LowerEducationResultsResource($results);
    }

    /**
     * Display the specified resource.
     */
    public function show(PrimarySevenResults $result)
    {
        $result = PrimarySevenResults::findOrFail($result->id);
        return new LowerEducationResultsResource($result);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LowerEducationResultsRequest $request, PrimarySevenResults $result)
    {
        $data = $request->validated();

        DB::beginTransaction();

        $result = PrimarySevenResults::findOrFail($result->id);

        $transcript = $this->uploadFile($request, 'transcript');
        $certificate = $this->uploadFile($request, 'certificate');

        StudentAttachment::updateOrCreate(
            ['student_id' => $data['student_id']],
            [
                "primary_seven_certificate" => $certificate, 
                "primary_seven_transcript" => $transcript
            ]
        );

        $result->update($data);

        DB::commit();
        return new LowerEducationResultsResource($result);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PrimarySevenResults $result)
    {
        $result = PrimarySevenResults::findOrFail($result->id);
        $result->delete();
        return new LowerEducationResultsResource($result);
    }
}

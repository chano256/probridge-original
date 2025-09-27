<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentBioRequest;
use App\Http\Resources\StudentBioResource;
use App\Models\Student;
use App\Models\StudentBio;
use Illuminate\Http\Response;

class StudentBioController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(StudentBioRequest $request, Student $student)
    {
        $data = $request->validated();

        $student = Student::findOrFail($student->id);
        $data['university_id'] = $student->id;
        $bio = StudentBio::create($data);

        return new StudentBioResource($bio);
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        $student_details = Student::active()->whereId($student->id)->first();
        abort_if(
            !$student_details,
            Response::HTTP_UNPROCESSABLE_ENTITY,
            "Student ".$student_details->user->name." is inactive."
        );

        abort_if(
            !$student->bio,
            Response::HTTP_UNPROCESSABLE_ENTITY,
            "Student ".$student->user->name." has no bio yet."
        );

        return new StudentBioResource($student->bio);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StudentBioRequest $request, StudentBio $bio)
    {
        $data = $request->validated();
        $student_bio = StudentBio::findOrFail($bio->id);
        $student_bio->update($data);
        return  new StudentBioResource($student_bio);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\HighSchoolBioRequest;
use App\Http\Resources\HighSchoolBioResource;
use App\Models\HighSchool;
use App\Models\HighSchoolBio;
use Illuminate\Http\Response;

class HighSchoolBioController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(HighSchoolBioRequest $request, HighSchool $school)
    {
        $data = $request->validated();

        $school = HighSchool::findOrFail($school->id);
        $data['school_id'] = $school->id;
        $bio = HighSchoolBio::create($data);

        return new HighSchoolBioResource($bio);
    }

    /**
     * Display the specified resource.
     */
    public function show(HighSchool $school)
    {
        $h_school = HighSchool::active()->whereId($school->id)->first();
        abort_if(
            !$h_school,
            Response::HTTP_UNPROCESSABLE_ENTITY,
            "High School ". $school->user->name." is inactive."
        );

        //$bio =  HighSchoolBio::whereSchoolId($school->id)->first();
        abort_if(
            !$school->bio,
            Response::HTTP_UNPROCESSABLE_ENTITY,
            "High School ". $school->user->name." has no bio yet."
        );

        return new HighSchoolBioResource($school->bio);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HighSchoolBioRequest $request, HighSchoolBio $bio)
    {
        $data = $request->validated();
        $school_bio = HighSchoolBio::findOrFail($bio->id);
        $school_bio->update($data);
        return  new HighSchoolBioResource($school_bio);
    }
}

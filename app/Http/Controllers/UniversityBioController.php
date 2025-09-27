<?php

namespace App\Http\Controllers;

use App\Http\Requests\UniversityBioRequest;
use App\Http\Resources\UniversityBioResource;
use App\Models\University;
use App\Models\UniversityBio;
use App\Models\UniversityRank;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class UniversityBioController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(UniversityBioRequest $request, University $university)
    {
        $data = $request->validated();
        $university = University::findOrFail($university->id);

        abort_if(
            is_null($university->code),
            422,
            "Please update University code first"
        );


        $rank = UniversityRank::whereHas('unicode', function ($codes) use($university) {
            $codes->whereShortCode($university->code);
        })->first();


        abort_unless(
            $rank,
            422,
            "University code {$university->code} has no ranking. Contact Administrator or Change Code"
        );

        $data['university_id'] = $university->id;
        $data['rank'] = $rank->rank;
        $bio = UniversityBio::updateOrCreate(['university_id' => $university->id],$data);

        return new UniversityBioResource($bio);
    }

    /**
     * Display the specified resource.
     */
    public function show(University $university)
    {
        $university_details = University::active()->whereId($university->id)->first();
        abort_if(
            !$university_details,
            Response::HTTP_UNPROCESSABLE_ENTITY,
            $university_details->user->name." University is inactive."
        );

        //$bio =  AgentBio::whereAgentId($agent->id)->first();
        abort_if(
            !$university->bio,
            Response::HTTP_UNPROCESSABLE_ENTITY,
            $university->user->name." University has no bio yet."
        );

        return new UniversityBioResource($university->bio);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UniversityBioRequest $request, UniversityBio $bio)
    {
        DB::beginTransaction();
        $data = $request->validated();
        $code = $bio->university->code;

        abort_if(
            is_null($code),
            422,
            "Please update University code first"
        );

        
        $rank = UniversityRank::whereHas('unicode', function ($unicode) use($code) {
            $unicode->whereCode($code);
        })->first();

        $rank = UniversityRank::whereCode($code)->first();

        abort_unless(
            $rank,
            422,
            "University code {$code} has no ranking. Contact Administrator or Change Code"
        );

        $univ_bio = UniversityBio::findOrFail($bio->id);
        $data['rank'] = $rank->rank;
        $univ_bio->update($data);

        DB::commit();
        return  new UniversityBioResource($univ_bio);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\AgentBioRequest;
use App\Http\Resources\AgentBioResource;
use App\Http\Resources\AgentResource;
use App\Models\Agent;
use App\Models\AgentBio;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AgentBioController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(AgentBioRequest $request, Agent $agent)
    {
        $data = $request->validated();
        $agent->bio->create($data);
        return new AgentBioResource($agent->bio);
    }

    /**
     * Display the specified resource.
     */
    public function show(Agent $agent)
    {
        $agent_details = Agent::active()->whereId($agent->id)->first();
        abort_if(
            !$agent_details,
            Response::HTTP_UNPROCESSABLE_ENTITY,
            "Agent ". $agent->user->name." is inactive."
        );

        //$bio =  AgentBio::whereAgentId($agent->id)->first();
        abort_if(
            !$agent->bio,
            Response::HTTP_UNPROCESSABLE_ENTITY,
            "Agent ". $agent->user->name." has no bio yet."
        );

        return new AgentBioResource($agent->bio);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AgentBioRequest $request, AgentBio $bio)
    {
        $data = $request->validated();
        $agent_bio = AgentBio::findOrFail($bio->id);
        $agent_bio->update($data);
        return  new AgentBioResource($agent_bio);
    }
}

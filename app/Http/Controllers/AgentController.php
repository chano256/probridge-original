<?php

namespace App\Http\Controllers;

use App\Http\Requests\AgentRequest;
use App\Http\Resources\AgentResource;
use App\Models\Agent;
use App\Traits\HelperTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class AgentController extends Controller
{
    use HelperTrait;
    
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'agents.id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = Agent::active();

        if (isset($request->search)) {
            $builder = Agent::whereHas('user', function ($query) use ($request) {
                $query->where('name', $request->search);
            });
        }

        $agents = $builder->orderBy($order_column, $sort)->paginate($per_page);
        return AgentResource::collection($agents);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AgentRequest $request)
    {
        $data = $request->validated();
        $agent = Agent::create($data);
        return new AgentResource($agent);
    }

    /**
     * Display the specified resource.
     */
    public function show(Agent $agent)
    {
        $agent = Agent::findOrFail($agent->id);
        $agent->no_of_views = $agent->no_of_views++;
        $agent->save();
        return new AgentResource($agent);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AgentRequest $request, Agent $agent)
    {
        DB::beginTransaction();
        $data = $request->validated();

        $agent = Agent::findOrFail($agent->id);

        $agent->user->update(
            [
                'country_id' => $data['country_id'],
                'name' => $data['name'],
                'email' => $data['email']
            ]
            );
        $agent->update(Arr::except($data, ['country_id','name','email']));

        //$user = $agent->user;
        //$user->update($data);

        DB::commit();

        return new AgentResource($agent);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Agent $agent)
    {
        $agent = Agent::findOrFail($agent->id);
        $agent->update(['deleted' => true]);
        return new AgentResource($agent);
    }

    public function changeWallpaper(Request $request, Agent $agent)
    {
        $request->validate(['wallpaper' => 'required|file|image|mimes:jpeg,png,jpg|max:2048']);

        $data['wallpaper'] = $this->uploadFile($request, 'wallpaper');

        $agent = Agent::findOrFail($agent->id);
        $user = $agent->user;
        $user->update(['wallpaper' => $data['wallpaper']]);

        return new AgentResource($agent);
    }
}

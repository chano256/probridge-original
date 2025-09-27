<?php

namespace App\Http\Controllers;

use App\Http\Requests\PolicyRequest;
use App\Http\Resources\PolicyResource;
use App\Models\Policy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class PolicyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = Policy::query();

        if (isset($request->search)) {
            $builder = Policy::where('title', "LIKE", '%'.$request->search.'%')
            ->orWhere('category', "LIKE", '%'.$request->search.'%');
        }

        $results = $builder->orderBy($order_column, $sort)->paginate($per_page);
        return PolicyResource::collection($results);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PolicyRequest $request)
    {
        $data = $request->validated();
        $policy = Policy::create($data);
        return new PolicyResource($policy);
    }

    /**
     * Display the specified resource.
     */
    public function show(Policy $policy)
    {
        $policy = Policy::findOrFail($policy->id);
        return new PolicyResource($policy);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(PolicyRequest $request, Policy $policy)
    {
        $data = $request->validated();
        $policy = Policy::findOrFail($policy->id);
        $policy->update($data);
        return new PolicyResource($policy);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function suspend(Policy $policy)
    {
        $policy = Policy::findOrFail($policy->id);
        $policy->active = false;
        $policy->save();
        return new PolicyResource($policy);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function activate(Policy $policy)
    {
        $policy = Policy::findOrFail($policy->id);
        $policy->active = true;
        $policy->save();
        return new PolicyResource($policy);
    }
}

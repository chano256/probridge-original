<?php

namespace App\Http\Controllers;

use App\Http\Requests\ScholarshipOrganizationRequest;
use App\Http\Resources\ScholarshipOrganizationResource;
use App\Models\ScholarshipOrganization;
use Illuminate\Http\Request;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\Config;

class ScholarshipOrganizationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'scholarship_organizations.id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = ScholarshipOrganization::query();

        $data = (object)[
            'context' => 'scholarship_organizations',
            'builder' => $builder
        ];

        $filters = [];

        $data = app(Pipeline::class)->send($data)->through($filters)->thenReturn();

        $results = $data->builder->orderBy($order_column, $sort)->paginate($per_page);
        return ScholarshipOrganizationResource::collection($results);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ScholarshipOrganizationRequest $request)
    {
        $data = $request->validated();
        $data['phone'] = $data['primary_contact'];
        unset($data['primary_contact']);

        $exists = ScholarshipOrganization::whereName($data['name'])->exists();
        
        abort_if(
            $exists, 
            422, 
            "Scholarship Organization with the provided name already exists"
        );
        $organization = ScholarshipOrganization::create($data);
        return new ScholarshipOrganizationResource($organization);
    }

    /**
     * Display the specified resource.
     */
    public function show(ScholarshipOrganization $organization)
    {
        $organization = ScholarshipOrganization::findOrFail($organization->id);
        return new ScholarshipOrganizationResource($organization);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ScholarshipOrganizationRequest $request, ScholarshipOrganization $organization)
    {
        $data = $request->validated();
        $data['phone'] = $data['primary_contact'];
        unset($data['primary_contact']);
        
        $organization = ScholarshipOrganization::findOrFail($organization->id);
        $organization->update($data);
        return new ScholarshipOrganizationResource($organization);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ScholarshipOrganization $organization)
    {
        $organization = ScholarshipOrganization::findOrFail($organization->id);
        $organization->delete();
        return new ScholarshipOrganizationResource($organization);
    }

     /**
     * Remove the specified resource from storage.
     */
    public function suspend(ScholarshipOrganization $organization)
    {
        $org = ScholarshipOrganization::findOrFail($organization->id);
        $org->active = false;
        $org->save();
        return new ScholarshipOrganizationResource($org);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function activate(ScholarshipOrganization $organization)
    {
        $org = ScholarshipOrganization::findOrFail($organization->id);
        $org->active = true;
        $org->save();
        return new ScholarshipOrganizationResource($org);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplicationRequirementRequest;
use App\Models\University;
use App\Models\UniversityApplicationRequirement;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Config;

class UniversityApplicationRequirementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('app.records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = UniversityApplicationRequirement::query();

        if (isset($request->search)) {
            $builder = UniversityApplicationRequirement::whereHas('university.user', function ($query) use ($request) {
                $query->where('name', $request->search);
            });
        }

        $universities = $builder->orderBy($order_column, $sort)->paginate($per_page);
        return JsonResource::collection($universities);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ApplicationRequirementRequest $request)
    {
        $data = $request->validated();

        abort_if(
            UniversityApplicationRequirement::where('university_id', $data['university_id'])->exists(),
            422,
            "Application requirements already exist. Please edit to update records"
        );

        $rec = UniversityApplicationRequirement::create($data);

        return new JsonResource($rec);
    }

    /**
     * Display the specified resource.
     */
    public function show(University $university)
    {
        return new JsonResource($university->applicationRequirement);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ApplicationRequirementRequest $request, UniversityApplicationRequirement $universityApplicationRequirement)
    {
        $data = $request->validated();
        $application = UniversityApplicationRequirement::findOrFail($universityApplicationRequirement->id);

        unset($data['university_id']);

        $application->update($data);

        return  new JsonResource($application);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UniversityApplicationRequirement $universityApplicationRequirement)
    {
        $universityApplicationRequirement->delete();
        return new JsonResource($universityApplicationRequirement);
    }
}

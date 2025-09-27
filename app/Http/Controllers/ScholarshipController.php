<?php

namespace App\Http\Controllers;

use App\Http\Requests\ScholarshipRequest;
use App\Http\Resources\ScholarshipResource;
use App\Models\Scholarship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class ScholarshipController extends Controller
{
    /**
    * Display a listing of the resource.
    */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'scholarships.id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = Scholarship::query();

        if (isset($request->search)) {
            $builder = Scholarship::whereName($request->search);
        }

        $results = $builder->orderBy($order_column, $sort)->paginate($per_page);
        return ScholarshipResource::collection($results);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ScholarshipRequest $request)
    {
        $data = $request->validated();
        $scholarship = Scholarship::create($data);
        return new ScholarshipResource($scholarship);
    }

    /**
     * Display the specified resource.
     */
    public function show(Scholarship $scholarship)
    {
        $scholarship = Scholarship::findOrFail($scholarship->id);
        return new ScholarshipResource($scholarship);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ScholarshipRequest $request, Scholarship $scholarship)
    {
        $data = $request->validated();
        $scholarship = Scholarship::findOrFail($scholarship->id);
        $scholarship->update($data);
        return new ScholarshipResource($scholarship);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Scholarship $scholarship)
    {
        $scholarship = Scholarship::findOrFail($scholarship->id);
        $scholarship->delete();
        return new ScholarshipResource($scholarship);
    }
}

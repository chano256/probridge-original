<?php

namespace App\Http\Controllers;

use App\Http\Requests\CampusRequest;
use App\Http\Resources\CampusResource;
use App\Models\Campus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class CampusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = Campus::query();

        if ($request->has("university_id")) {
            $builder = $builder->whereUniversityId($request->input("university_id"));
        }

        $campuses = $builder->orderBy($order_column, $sort)->paginate($per_page);
        return CampusResource::collection($campuses);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CampusRequest $request)
    {
        $data = $request->validated();

        $campus = Campus::create($data);
        return new CampusResource($campus);
    }

    /**
     * Display the specified resource.
     */
    public function show(Campus $campus)
    {
        $campus = Campus::with('university')->findOrFail($campus->id);
        return new CampusResource($campus);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CampusRequest $request, Campus $campus)
    {
        $data = $request->validated();

        $campus = Campus::findOrFail($campus->id);
        $campus->update($data);
        return new CampusResource($campus);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Campus $campus)
    {
        $campus = Campus::findOrFail($campus->id);
        $campus->update(['deleted' => true]);
        return new CampusResource($campus);
    }
}

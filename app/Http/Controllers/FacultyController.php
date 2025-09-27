<?php

namespace App\Http\Controllers;

use App\Http\Requests\FacultyRequest;
use App\Http\Resources\FacultyResource;
use App\Models\Faculty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class FacultyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = Faculty::query();
        $faculties = $builder->orderBy($order_column, $sort)->paginate($per_page);
        return FacultyResource::collection($faculties);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FacultyRequest $request)
    {
        $data = $request->validated();

        $faculty = Faculty::create($data);
        return new FacultyResource($faculty);
    }

    /**
     * Display the specified resource.
     */
    public function show(Faculty $faculty)
    {
        $faculty = Faculty::findOrFail($faculty->id);

        return new FacultyResource($faculty);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FacultyRequest $request, Faculty $faculty)
    {
        $data = $request->validated();

        $faculty = Faculty::findOrFail($faculty->id);
        $faculty->update($data);
        return new FacultyResource($faculty);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Faculty $faculty)
    {
        $faculty = Faculty::findOrFail($faculty->id);
        $faculty->update(['deleted' => true]);
        return new FacultyResource($faculty);
    }
}

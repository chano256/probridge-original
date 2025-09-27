<?php

namespace App\Http\Controllers;

use App\Http\Requests\FacultyDepartmentRequest;
use App\Http\Resources\FacultyDepartmentResource;
use App\Models\FacultyDepartment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class FacultyDepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = FacultyDepartment::query();

        if ($request->has("faculty_id")) {
            $builder->whereHas('faculty', function ($fac) use($request) {
                $fac->whereId($request->input("faculty_id"));
            });
        }
        $departments = $builder->orderBy($order_column, $sort)->paginate($per_page);
        
        return FacultyDepartmentResource::collection($departments);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FacultyDepartmentRequest $request)
    {
        $data = $request->validated();

        $department = FacultyDepartment::create($data);
        return new FacultyDepartmentResource($department);
    }

    /**
     * Display the specified resource.
     */
    public function show(FacultyDepartment $department)
    {
        $department = FacultyDepartment::findOrFail($department->id);

        return new FacultyDepartmentResource($department);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FacultyDepartmentRequest $request, FacultyDepartment $department)
    {
        $data = $request->validated();

        $department = FacultyDepartment::findOrFail($department->id);
        $department->update($data);

        return new FacultyDepartmentResource($department);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FacultyDepartment $department)
    {
        //
    }
}

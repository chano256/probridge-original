<?php

namespace App\Http\Controllers;

use App\Http\Resources\AccreditedSchoolResource;
use App\Models\AccreditedSchool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class AccreditedSchoolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = AccreditedSchool::query();

        if ($request->has("user_id")) {
            $builder->whereUserId($request->input("user_id"));
        }

        if (isset($request->search)) {
            $builder = AccreditedSchool::search($request->search)->constrain($builder);
        }

        $schools = $builder->orderBy($order_column, $sort)->paginate($per_page);
        return AccreditedSchoolResource::collection($schools);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(AccreditedSchool $accreditedSchool)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AccreditedSchool $accreditedSchool)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AccreditedSchool $accreditedSchool)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AccreditedSchool $accreditedSchool)
    {
        //
    }
}

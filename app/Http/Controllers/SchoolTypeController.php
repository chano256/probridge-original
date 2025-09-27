<?php

namespace App\Http\Controllers;

use App\Models\SchoolType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SchoolTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return JsonResource::collection(SchoolType::get());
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
    public function show(SchoolType $schoolType)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SchoolType $schoolType)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SchoolType $schoolType)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SchoolType $schoolType)
    {
        //
    }
}

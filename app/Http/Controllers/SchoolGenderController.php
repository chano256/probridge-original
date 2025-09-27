<?php

namespace App\Http\Controllers;

use App\Models\SchoolGender;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SchoolGenderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return JsonResource::collection(SchoolGender::get());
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
    public function show(SchoolGender $schoolGender)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SchoolGender $schoolGender)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SchoolGender $schoolGender)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SchoolGender $schoolGender)
    {
        //
    }
}

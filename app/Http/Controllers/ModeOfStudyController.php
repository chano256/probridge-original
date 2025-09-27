<?php

namespace App\Http\Controllers;

use App\Models\ModeOfStudy;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ModeOfStudyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return JsonResource::collection(ModeOfStudy::get());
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
    public function show(ModeOfStudy $modeOfStudy)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ModeOfStudy $modeOfStudy)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ModeOfStudy $modeOfStudy)
    {
        //
    }
}

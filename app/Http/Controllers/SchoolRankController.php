<?php

namespace App\Http\Controllers;

use App\Models\SchoolRank;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SchoolRankController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return JsonResource::collection(SchoolRank::get());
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
    public function show(SchoolRank $schoolRank)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SchoolRank $schoolRank)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SchoolRank $schoolRank)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SchoolRank $schoolRank)
    {
        //
    }
}

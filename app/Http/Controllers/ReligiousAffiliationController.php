<?php

namespace App\Http\Controllers;

use App\Models\ReligiousAffiliation;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReligiousAffiliationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return JsonResource::collection(ReligiousAffiliation::get());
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
    public function show(ReligiousAffiliation $religiousAffiliation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ReligiousAffiliation $religiousAffiliation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ReligiousAffiliation $religiousAffiliation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ReligiousAffiliation $religiousAffiliation)
    {
        //
    }
}

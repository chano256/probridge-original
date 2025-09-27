<?php

namespace App\Http\Controllers;

use App\Models\AccreditationStatus;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AccreditationStatusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return JsonResource::collection(AccreditationStatus::get());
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
    public function show(AccreditationStatus $accreditationStatus)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AccreditationStatus $accreditationStatus)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AccreditationStatus $accreditationStatus)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AccreditationStatus $accreditationStatus)
    {
        //
    }
}

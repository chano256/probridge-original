<?php

namespace App\Http\Controllers;

use App\Models\AffiliatedBody;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AffiliatedBodyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return JsonResource::collection(AffiliatedBody::get());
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
    public function show(AffiliatedBody $affiliatedBody)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AffiliatedBody $affiliatedBody)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AffiliatedBody $affiliatedBody)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AffiliatedBody $affiliatedBody)
    {
        //
    }
}

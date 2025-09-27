<?php

namespace App\Http\Controllers;

use App\Http\Requests\UniversityRankRequest;
use App\Http\Resources\UniversityRankResource;
use App\Models\UniversityRank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class UniversityRankController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = UniversityRank::active();
        $codes = $builder->orderBy($order_column, $sort)->paginate($per_page);
        return UniversityRankResource::collection($codes);
    }

  
    /**
     * Store a newly created resource in storage.
     */
    public function store(UniversityRankRequest $request)
    {
        $data = $request->validated();
        $rank = UniversityRank::create($data);
        return new UniversityRankResource($rank);
    }

    /**
     * Display the specified resource.
     */
    public function show(UniversityRank $rank)
    {
        $rank = UniversityRank::findOrFail($rank->id);
        return new UniversityRankResource($rank);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UniversityRankRequest $request, UniversityRank $rank)
    {
        $data = $request->validated();
        $rank = UniversityRank::active()->findOrFail($rank->id);
        $rank->update($data);
        return new UniversityRankResource($rank);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UniversityRank $rank)
    {
        $code = UniversityRank::active()->findOrFail($rank->id);
        $code->update(['deleted' => true]);
        return new UniversityRankResource($code);
    }
}

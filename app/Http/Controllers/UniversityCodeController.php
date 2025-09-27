<?php

namespace App\Http\Controllers;

use App\Http\Requests\UniversityCodeRequest;
use App\Models\UniversityCode;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Config;

class UniversityCodeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = UniversityCode::active();
        $codes = $builder->orderBy($order_column, $sort)->paginate($per_page);
        return JsonResource::collection($codes);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UniversityCodeRequest $request)
    {
        $data = $request->validated();
        $code = UniversityCode::create($data);
        return new JsonResource($code);
    }

    /**
     * Display the specified resource.
     */
    public function show(UniversityCode $code)
    {
        $code = UniversityCode::findOrFail($code->id);
        return new JsonResource($code);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UniversityCodeRequest $request, UniversityCode $code)
    {
        $data = $request->validated();
        $code = UniversityCode::active()->findOrFail($code->id);
        $code->update($data);
        return new JsonResource($code);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UniversityCode $code)
    {
        $code = UniversityCode::active()->findOrFail($code->id);
        $code->update(['deleted' => true]);
        return new JsonResource($code);
    }
}

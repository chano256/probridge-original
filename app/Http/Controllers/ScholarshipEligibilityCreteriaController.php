<?php

namespace App\Http\Controllers;

use App\Http\Requests\ScholarshipEligibilityCreteriaRequest;
use App\Http\Resources\ScholarshipEligibilityCreteriaResource;
use App\Models\ScholarshipEligibilityCreteria;
use Illuminate\Http\Request;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\Config;

class ScholarshipEligibilityCreteriaController extends Controller
{
    /**
    * Display a listing of the resource.
    */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'scholarship_eligibility_criterias.id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = ScholarshipEligibilityCreteria::query();

        $data = (object)[
            'context' => 'scholarship_eligibility_criterias',
            'builder' => $builder
        ];

        $filters = [];

        $data = app(Pipeline::class)->send($data)->through($filters)->thenReturn();

        $eligibilities = $data->builder->orderBy($order_column, $sort)->paginate($per_page);
        return ScholarshipEligibilityCreteriaResource::collection($eligibilities);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ScholarshipEligibilityCreteriaRequest $request)
    {
        $data = $request->validated();
        $eligibility = ScholarshipEligibilityCreteria::create($data);
        return new ScholarshipEligibilityCreteriaResource($eligibility);
    }

    /**
     * Display the specified resource.
     */
    public function show(ScholarshipEligibilityCreteria $eligibility)
    {
        $eligibility = ScholarshipEligibilityCreteria::findOrFail($eligibility->id);
        return new ScholarshipEligibilityCreteriaResource($eligibility);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ScholarshipEligibilityCreteriaRequest $request, ScholarshipEligibilityCreteria $eligibility)
    {
        $data = $request->validated();
        $eligibility = ScholarshipEligibilityCreteria::findOrFail($eligibility->id);
        $eligibility->update($data);
        return new ScholarshipEligibilityCreteriaResource($eligibility);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ScholarshipEligibilityCreteria $eligibility)
    {
        $eligibility = ScholarshipEligibilityCreteria::findOrFail($eligibility->id);
        $eligibility->delete();
        return new ScholarshipEligibilityCreteriaResource($eligibility);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\ScholarshipApplicationRequest;
use App\Http\Resources\ScholarshipApplicationResource;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class ScholarshipApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = ScholarshipApplication::query();

        if (isset($request->search)) {
            $builder = ScholarshipApplication::whereHas(
                'scholarship',
                function ($sch) use ($request) {
                    $sch->whereName($request->search);
                }
            );
        }

        $results = $builder->orderBy($order_column, $sort)->paginate($per_page);
        return ScholarshipApplicationResource::collection($results);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(ScholarshipApplicationRequest $request)
    {
        $data = $request->validated();
        $data['status'] = "Under Review";

        $scholar = Scholarship::findOrFail($data['scholarship_id']);

        abort_if(Carbon::parse($scholar->end_date)->isPast(), 422, "Sorry, The sponsorship has expired");

        $app = ScholarshipApplication::create($data);
    
        return new ScholarshipApplicationResource($app);
    }

    /**
     * Display the specified resource.
     */
    public function show(ScholarshipApplication $scholarshipApplication)
    {
        $scholarship = ScholarshipApplication::findOrFail($scholarshipApplication->id);
        return new ScholarshipApplicationResource($scholarship);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ScholarshipApplicationRequest $request, ScholarshipApplication $scholarshipApplication)
    {
        $data = $request->validated();

        $scholarship = ScholarshipApplication::findOrFail($scholarshipApplication->id);

        $scholarship->update($data);

        return new ScholarshipApplicationResource($scholarship->refresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ScholarshipApplication $scholarshipApplication)
    {
        $scholarship = ScholarshipApplication::findOrFail($scholarshipApplication->id);
        $scholarship->delete();
        return new ScholarshipApplicationResource($scholarship);
    }

    
    /**
     * Remove the specified resource from storage.
     */
    public function approve(ScholarshipApplication $scholarshipApplication)
    {
        $scholarship = ScholarshipApplication::findOrFail($scholarshipApplication->id);
        $scholarship->status = "Awarded";
        $scholarship->save();
        return new ScholarshipApplicationResource($scholarship);
    }

    
    /**
     * Remove the specified resource from storage.
     */
    public function reject(ScholarshipApplication $scholarshipApplication)
    {
        $scholarship = ScholarshipApplication::findOrFail($scholarshipApplication->id);
        $scholarship->status = 'Rejected';
        $scholarship->save();
        return new ScholarshipApplicationResource($scholarship);
    }

     /**
     * Remove the specified resource from storage.
     */
    public function suspend(ScholarshipApplication $scholarshipApplication)
    {
        $scholarship = ScholarshipApplication::findOrFail($scholarshipApplication->id);
        $scholarship->active = false;
        $scholarship->save();
        return new ScholarshipApplicationResource($scholarship);
    }
}

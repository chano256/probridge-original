<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\UniversityApplicationRequest;
use App\Http\Resources\UniversityApplicationResource;
use App\Models\Course;
use App\Models\University;
use App\Models\UniversityApplication;
use App\Traits\HelperTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class UniversityApplicationController extends Controller
{
    use HelperTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('app.records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'university_applications.id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = UniversityApplication::query();

        if (isset($request->search)) {
            $builder = UniversityApplication::whereHas('student.user', function ($query) use ($request) {
                $query->where('name', $request->search);
            })->OrWhere('status', $request->search);
        }

        if (isset($request->student_id)) {
            $builder = UniversityApplication::whereHas('student', function ($query) use ($request) {
                $query->where('id', $request->input("student_id"));
            });
        }

        if (isset($request->university_id)) {
            $builder = UniversityApplication::whereHas('university', function ($query) use ($request) {
                $query->where('id', $request->input("university_id"));
            });
        }

        $universities = $builder->orderBy($order_column, $sort)->paginate($per_page);
        return UniversityApplicationResource::collection($universities);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UniversityApplicationRequest $request)
    {
        $data = $request->validated();

        $course_app_fee =  Course::find($data['course_id'])->application_fee;
        abort_if($course_app_fee == 0, 422, "Course application fee is zero, Please proceed to approve");

        $data['submitted_by'] = Auth::user()->id;
        $data['payment_ref_number'] = "PRN".now()->format("dmYHis");
        $data["amount_to_pay"] = $course_app_fee ?? 0;
        $data['balance'] = $course_app_fee ?? 0;            
        
        DB::beginTransaction();

        // unset($data['documents']);
        abort_if(
            UniversityApplication::active()
            ->where('course_id', $data['course_id'])
            ->where('student_id', $data['student_id'])
            ->where('university_id', $data['university_id'])
            ->where("status", "pending")
            ->where("deleted", false)
            ->exists(),
            422,
            "You have already applied to this course. Please check status in archive"
        );

        $application = UniversityApplication::create($data);

        // // upload the documents
        // foreach ($request->input('documents') as $key => $document) {
        //     $path = $this->uploadFile($request, "documents.{$key}.file");

        //     ApplicationDocument::create([
        //         'application_id' => $application->id,
        //         'path' => $path,
        //         'type' => $document['type']
        //     ]);
        // }

        DB::commit();

        return new UniversityApplicationResource($application);

    }

    /**
     * Display the specified resource.
     */
    public function show(UniversityApplication $application)
    {
        $application = UniversityApplication::findOrFail($application->id);
        return new UniversityApplicationResource($application);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UniversityApplicationRequest $request, UniversityApplication $application)
    {
        $data = $request->validated();
        $application = UniversityApplication::findOrFail($application->id);

        // unset($data['documents']);
        unset($data['student_id']);
        unset($data['university_id']);

        $application->update($data['course_id']);

        // // upload the documents
        // if (!empty($request->input('documents'))) {
        //     foreach ($request->input('documents') as $key => $document) {
        //         $path = $this->uploadFile($request, "documents.{$key}.file");
    
        //         ApplicationDocument::create([
        //             'application_id' => $application->id,
        //             'path' => $path,
        //             'type' => $document['type']
        //         ]);
        //     }
        // }

        return  new UniversityApplicationResource($application);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UniversityApplication $application)
    {
        $application = UniversityApplication::findOrFail($application->id);
        $application->update(['deleted' => true]);
        return new UniversityApplicationResource($application);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function approve(UniversityApplication $application)
    {
        $application = UniversityApplication::findOrFail($application->id);

        abort_if(
            $application->draft,
            422,
            'University Application still Pending payment'
        );

        abort_unless(
            $application->status == 'pending',
            422,
            'University Application not pending'
        );

        $application->status = 'approved';
        $application->approve_reject_by = Auth::user()->id;
        $application->draft = false;
        $application->save();
        $application->refresh();

        return new UniversityApplicationResource($application);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function reject(UniversityApplication $application)
    {
        $application = UniversityApplication::findOrFail($application->id);

        abort_if(
            $application->draft,
            422,
            'University Application still Pending payment'
        );

        abort_unless(
            $application->status == 'pending',
            422,
            'University Application not pending'
        );
        
        $application->status = 'rejected';
        $application->approve_reject_by = Auth::user()->id;
        $application->save();

        return new UniversityApplicationResource($application);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function admit(UniversityApplication $application)
    {
        $application = UniversityApplication::findOrFail($application->id);

        abort_if(
            $application->draft,
            422,
            'University Application still Pending payment'
        );


        abort_unless(
            $application->status == 'approved',
            422,
            'University Application not yet approved'
        );
        
        $application->admitted_by = Auth::user()->id;
        $application->admitted_at = now();
        $application->save();

        return new UniversityApplicationResource($application);
    }
}

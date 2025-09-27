<?php

namespace App\Http\Controllers;

use App\Http\Requests\SystemMetricRequest;
use App\Models\Feedback;
use App\Models\StudentDrop;
use App\Models\SystemMetric;
use App\Models\UniversityApplication;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
     /**
     * Display a listing of the resource.
     */
    public function index(Request $request, string $metricType)
    {
      if ($metricType == 'applicationAcceptanceRate') {
        $total_applications  =  UniversityApplication::count();
        $approved_applications = UniversityApplication::whereStatus('approved')->count();
        $rejected_applications = UniversityApplication::whereStatus('rejected')->count();

        $r1 = $approved_applications/$total_applications * 100;
        $r2 = $rejected_applications/$total_applications * 100;

        return new JsonResource(['rejected_rate' => $r2 , 'approved_rate' => $r1]);
      }

      if ($metricType == 'studentDropOutRate') {
        $data = StudentDrop::select("student_id","reasons")->groupBy("student_id","reasons")->get();
        return JsonResource::collection($data);
      }

      $builder = SystemMetric::selectRaw("COUNT(*) AS total_views")
      //->selectRaw("MONTHNAME(created_at) as Month, YEAR(created_at) as Year,metric_owner");
      ->selectRaw("TO_CHAR(created_at, 'Month') as Month, metric_owner")
      ->selectRaw("EXTRACT(YEAR FROM created_at) as Year");
      $groupStatement = null;

      if ($metricType == 'userFeedback') { 
        $data = Feedback::query()
          ->selectRaw("COUNT(*) AS total_feedback")
          ->selectRaw("count(IF(rating >= 70, 1, NULL)) AS positive_feedback")
          ->selectRaw("count(IF((rating > 30 && rating < 70) || rating = 0, 1, NULL)) AS neutral_feedback")
          ->selectRaw("count(IF(rating > 0 && rating <= 30, 1, NULL)) AS negative_feedback")
          ->first();

        return new JsonResource($data);
      }

      if ($metricType == 'applicationGenderDemographics') {
        $builder = UniversityApplication::join(DB::raw('students st'), 'university_applications.student_id', '=', 'st.id')
        ->join(DB::raw('users'), 'users.id', '=', 'st.user_id')
        ->selectRaw("COUNT(*) AS total_submissions")
        ->selectRaw("users.gender")
        ->selectRaw("TO_CHAR(university_applications.created_at, 'Month') AS month_name");
  
        $groupStatement = "users.gender, ".DB::raw("TO_CHAR(university_applications.created_at, 'Month')").",".DB::raw("EXTRACT(YEAR FROM university_applications.created_at)");

        // $groupStatement = "users.gender,MONTHNAME(university_applications.created_at), YEAR(university_applications.created_at)";
      }

      if ($metricType == 'applicationDemographics') {
        $builder =  UniversityApplication::join(DB::raw('students st'), 'university_applications.student_id', '=', 'st.id')
        ->join(DB::raw('users'), 'users.id', '=', 'st.user_id')
        ->selectRaw("COUNT(*) AS total_submissions")
        ->selectRaw("users.region");

        //$groupStatement = "st.region,MONTHNAME(university_applications.created_at), YEAR(university_applications.created_at)";
        $groupStatement = "users.region, ".DB::raw("TO_CHAR(university_applications.created_at, 'Month')").",".DB::raw("EXTRACT(YEAR FROM university_applications.created_at)");
      }


      if ($metricType == 'applicationSubmissionRate') {
        $builder =  UniversityApplication::join(DB::raw('users us'), 'university_applications.submitted_by', '=', 'us.id')
        ->join(DB::raw('students st'), 'university_applications.student_id', '=', 'st.id')
        ->selectRaw("COUNT(*) AS total_submissions")
        ->selectRaw("us.user_types")
        ->whereIn("us.user_types", ['Agent', 'School'])
        ->whereRaw("st.user_id != us.id");

        //$groupStatement = "us.user_types,MONTHNAME(university_applications.created_at), YEAR(university_applications.created_at)";
        $groupStatement = "us.user_types, ".DB::raw("TO_CHAR(university_applications.created_at, 'Month')").",".DB::raw("EXTRACT(YEAR FROM university_applications.created_at)");
      }


      //metrics through feeds
      if (in_array($metricType, ['totalLoginViews','sessionDuration','userEngagement'])) 
      {

        $builder->where('metric_type',$metricType);
  
        if (isset($request->metric_owner)) {
            $builder->where('metric_owner',$request->input('metric_owner'));
        }

        //$groupStatement = "MONTHNAME(created_at), YEAR(created_at),metric_owner";
        $groupStatement ="metric_owner,created_at,". DB::raw("TO_CHAR(created_at, 'Month')").",".DB::raw("EXTRACT(YEAR FROM created_at)");
      }

      

      $builder->when(
        $request->start_date, 
        function ($q) use ($request) {
          $q->where('created_at', '>=', $request->start_date);
        }
      )
      ->when(
        $request->end_date, 
        function ($q) use ($request) {
          $q->where('created_at', '<=', $request->end_date);
        }
      );

      return $builder->groupByRaw($groupStatement)->get();
    }

    /**
     * Store a metric for logged in user.
     */
    public function store(SystemMetricRequest $request)
    {
      $data= $request->validated();

      abort_if(
        !in_array($data['metric_type'], ['sessionDuration','userEngagement']),
        422,
        "Metric type not whitelisted for direct feed"
      );

      $data['user_type'] = User::find($data['user_id'])->user_types;
      $metric = SystemMetric::create($data); 
      return new JsonResource($metric);
    }
}

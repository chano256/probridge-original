<?php

namespace App\Http\Controllers;

use App\Http\Requests\FeedbackRequest;
use App\Http\Requests\SystemSettingRequest;
use App\Http\Resources\SystemSettingResource;
use App\Models\BillingCategory;
use App\Models\BillingSubCategory;
use App\Models\FAQ;
use App\Models\Feedback;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class SystemSettingController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(SystemSettingRequest $request)
    {
        $data = $request->validated();

        $settings = SystemSetting::updateOrCreate($data);

        return new SystemSettingResource($settings);
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $settings = SystemSetting::first();
        return new SystemSettingResource($settings);
    }

     /**
     * Display the specified resource.
     */
    public function getBillingFeatures(Request $request)
    {
        abort_if(!$request->category, 422, "Please provide a category to proceed e.g 'messaging'");

        $features = Config::get("billingfeatures." .strtolower($request->category));
        return new JsonResource($features);
    }

     /**
     * Store a newly created resource in storage.
     */
    public function addFAQS(Request $request)
    {
        $data = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
            'rating' => 'nullable|numeric|max:100'
        ]);

        $faq = FAQ::firstOrCreate($data);

        return new JsonResource($faq);
    }

     /**
     * Store a newly created resource in storage.
     */
    public function updateFAQS(Request $request, FAQ $faq)
    {
        $data = $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
            'rating' => 'nullable|numeric|max:100'
        ]);

        $faq->update($data);

        return new JsonResource($faq);
    }

    /**
     * Display the specified resource.
     */
    public function allFAQS()
    {
        $faqs = FAQ::get();
        return  JsonResource::collection($faqs);
    }

    /**
     * Display the specified resource.
     */
    public function showFAQS(FAQ $faq)
    {
        $faq = FAQ::findOrFail($faq->id);
        return new JsonResource($faq);
    }

    /**
     * Display the specified resource.
     */
    public function deleteFAQS(FAQ $faq)
    {
        $faq = FAQ::findOrFail($faq->id);
        $faq->delete();
        return new JsonResource($faq);
    }

     /**
     * Store a newly created resource in storage.
     */
    public function storeFeedback(FeedbackRequest $request)
    {
        $data = $request->validated();

        $feedback = Feedback::create($data);
        return new JsonResource($feedback);
    }

    /**
     * Display the specified resource.
     */
    public function showAllFeedback()
    {
        $feedback = Feedback::get();
        return JsonResource::collection($feedback);
    }

    /**
     * Display the specified resource.
     */
    public function getBillingCategories()
    {
        $cats = BillingCategory::get();
        return JsonResource::collection($cats);
    }

    /**
     * Display the specified resource.
     */
    public function getBillingSubCategories(BillingSubCategory $category)
    {
        $subcats = BillingSubCategory::where('billing_category_id', $category->id)->get();
        return JsonResource::collection($subcats);
    }

     /**
     * Display the specified resource.
     */
    public function getBillingPackages(Request $request)
    {

        $packages = DB::table(DB::raw("billing_packages as pack"))
        ->join(DB::raw('billing_sub_categories sub'), 'pack.billing_sub_category_id', '=', 'sub.id')
        ->selectRaw("pack.id,stakeholder,sub.name as service_name")
        ->selectSub("select price from billing_packages where stakeholder = pack.stakeholder and (LOWER(title) LIKE '%monthly%' OR LOWER(frequency) LIKE '%monthly%') limit 1", "pro_monthly")
        ->selectSub("select price from billing_packages where stakeholder = pack.stakeholder and (LOWER(title) LIKE '%quarterly%' OR LOWER(frequency) LIKE '%quarterly%') limit 1", "pro_quarterly")
        ->selectSub("select price from billing_packages where stakeholder = pack.stakeholder and (LOWER(title) LIKE '%annually%' OR LOWER(frequency) LIKE '%annually%') limit 1", "pro_yearly")
        ->when($request->sub_category,function ($sc) use ($request) {$sc->whereRaw("sub.name = '".$request->sub_category."'");}) 
        ->get()->unique(['stakeholder','service_name']);
        
        // $packages = BillingPackage::get()->map(function ($pack) {
        //     return [
        //         "id" => $pack->id,
        //         "stakeholder" => $pack->stakeholder,
        //         "service_name" => $pack->billingSubCategory->name,
        //         "Pro Monthly" => BillingPackage::where('stakeholder', $pack->stakeholder)->where('title', 'Pro Monthly')->OrWhereRaw("LOWER(frequency) = 'monthly'")->first()->price,
        //         "Pro Quarterly" => BillingPackage::where('stakeholder', $pack->stakeholder)->where('title', 'Pro Quarterly')->OrWhereRaw("LOWER(frequency) = 'quarterly'")->first()->price,
        //         "Pro Yearly"  => BillingPackage::where('stakeholder', $pack->stakeholder)->where('title', 'Pro Yearly')->OrWhereRaw("LOWER(frequency) = 'annually'")->first()->price
        //     ];

        // });
        
        return response()->json($packages);
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function update(SystemSettingRequest $request)
    {
        $data = $request->validated();

        $settings = SystemSetting::first();

        abort_if(
            !$settings,
            422,
            "Settings are not found"
        );

        $settings->update($data);

        return new SystemSettingResource($settings);
    }
}

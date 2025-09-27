<?php

namespace App\Http\Controllers;

use App\Http\Requests\BillingPackageRequest as RequestsBillingPackageRequest;
use App\Http\Resources\BillingPackageResource;
use App\Models\BillingPackage;
use Illuminate\Http\Request;

class BillingPackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $builder = BillingPackage::query();

        $package = $builder->get();
        return BillingPackageResource::collection($package);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RequestsBillingPackageRequest $request)
    {
        $data = $request->validated();

        $recordExists = BillingPackage::where("stakeholder", $data['stakeholder'])
        ->where("billing_sub_category_id", $data['billing_sub_category_id'])
        ->exists();

        abort_if ($recordExists, 422, "Billing package with the same stakeholder and subcategory already exists");
        
        $package = BillingPackage::create($data);
        return new BillingPackageResource($package);
    }

    /**
     * Display the specified resource.
     */
    public function show(BillingPackage $billingPackage)
    {
        $package = BillingPackage::findOrFail($billingPackage->id);
        return new BillingPackageResource($package);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RequestsBillingPackageRequest $request, BillingPackage $billingPackage)
    {
        $data = $request->validated();

        $package = BillingPackage::findOrFail($billingPackage->id);
        $package->update($data);

        return new BillingPackageResource($package);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BillingPackage $billingPackage)
    {
        $package = BillingPackage::findOrFail($billingPackage->id);
        $package->update(['deleted' => true]);
        return new BillingPackageResource($package);
    }
}

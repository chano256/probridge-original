<?php

namespace App\Http\Controllers;

use App\Http\Resources\BillingCategoryRequest;
use App\Http\Resources\BillingCategoryResource;
use App\Models\BillingCategory;
use Illuminate\Http\Request;

class BillingCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $builder = BillingCategory::query();

        if (isset($request->search)) {
            $builder = $builder->where('name', 'LIKE', $request->search."%");
        }

        $category = $builder->get(); //$builder->orderBy($order_column, $sort)->paginate($per_page);
        return BillingCategoryResource::collection($category);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BillingCategoryRequest $request)
    {
        $data = $request->validated();
        $cat = BillingCategory::create($data);
        return new BillingCategoryResource($cat);
    }

    /**
     * Display the specified resource.
     */
    public function show(BillingCategory $billingCategory)
    {
        $cat = BillingCategory::findOrFail($billingCategory->id);
        return new BillingCategoryResource($cat);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(BillingCategoryRequest $request, BillingCategory $billingCategory)
    {
        $data = $request->validated();

        $cat = BillingCategory::findOrFail($billingCategory->id);
        $cat->update($data);

        return new BillingCategoryResource($cat);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BillingCategory $billingCategory)
    {
        $cat = BillingCategory::findOrFail($billingCategory->id);
        $cat->update(['deleted' => true]);
        return new BillingCategoryResource($cat);
    }
}

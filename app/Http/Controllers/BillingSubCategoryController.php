<?php

namespace App\Http\Controllers;

use App\Models\BillingCategory;
use App\Models\BillingSubCategory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BillingSubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, BillingCategory $Cat)
    {
        $builder = BillingSubCategory::where('billing_category_id', $Cat->id);

        if (isset($request->search)) {
            $builder = $builder->where(
                function ($query) use ($request) {
                    $query->where('name', 'LIKE', $request->search."%")
                    ->orWhereHas(
                        'billingCategory', 
                        function ($cat) use ($request) {
                            $cat->where('name', 'LIKE', $request->search."%");
                        }
                    );
                }
            );
        }

        $subCategory = $builder->get();
        return JsonResource::collection($subCategory);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validated();
        $subCat = BillingSubCategory::create($data);
        return new JsonResource($subCat);
    }

    /**
     * Display the specified resource.
     */
    public function show(BillingSubCategory $billingSubCategory)
    {
        $subCat = BillingSubCategory::findOrFail($billingSubCategory->id);
        return new JsonResource($subCat);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BillingSubCategory $billingSubCategory)
    {
        $data = $request->validated();

        $subCat = BillingSubCategory::findOrFail($billingSubCategory->id);
        $subCat->update($data);

        return new JsonResource($subCat);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BillingSubCategory $billingSubCategory)
    {
        $subCat = BillingSubCategory::findOrFail($billingSubCategory->id);
        $subCat->update(['deleted' => true]);
        return new JsonResource($subCat);
    }
}

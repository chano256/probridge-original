<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Cache;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function countries(Request $request)
    {
        $countries = Country::get();
        return JsonResource::collection($countries);
    }

    public function addresses(Request $request)
    {
        $order_column = !($request->input('orderby')) ? 'countries.name' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $countries = Cache::remember('countries', now()->addDay(), function () use ($order_column, $sort) {
            return Country::with(
                'districts',
                'districts.counties',
                'districts.counties.subCounties',
                'districts.counties.subCounties.parishes',
                'districts.counties.subCounties.parishes.villages'
            )->select('id', 'name')
            ->orderBy($order_column, $sort)
            ->get();
        });

        return JsonResource::collection($countries);
    }
}

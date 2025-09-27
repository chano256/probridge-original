<?php

namespace App\Http\Controllers;

use App\Http\Requests\FinanceSettingRequest;
use App\Http\Resources\FinanceSettingResource;
use App\Models\FinanceSetting;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class FinanceSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = FinanceSetting::query();

        if ($request->has("user_id")) {
            $builder->whereHas('user', function ($fac) use($request) {
                $fac->whereId($request->input("user_id"));
            });
        }
        $AllSettings = $builder->orderBy($order_column, $sort)->paginate($per_page);
        
        return FinanceSettingResource::collection($AllSettings);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FinanceSettingRequest $request, User $user)
    {
        $data = $request->validated();
        $data['user_id'] = $user->id;

        $setting = FinanceSetting::updateOrCreate(
            ['user_id' => $user->id],
            $data
        );
        return new FinanceSettingResource($setting);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $setting = FinanceSetting::whereUserId($user->id)->first();

        return new FinanceSettingResource($setting);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(FinanceSettingRequest $request, User $user)
    {
        $data = $request->validated();
        $setting = FinanceSetting::whereUserId($user->id)->firstOrFail();

        $setting->update($data);
       
        return new FinanceSettingResource($setting);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FinanceSetting $financeSetting)
    {
        //
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArenaRequest;
use App\Http\Resources\ArenaResource;
use App\Models\Arena;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;

class ArenaController extends Controller
{
    /**
    * Display a listing of the resource.
    */
    public function index(Request $request)
    {
        // $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        // $order_column = !($request->input('orderby')) ? 'arenas.id' : $request->input('orderby');
        // $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $Arena = Arena::active()->latest()->first();
        if (!isset($Arena)) {
            return new JsonResource([]);
           // return response()->json(["You have no arena yet. Select items from the market place first"]);
        }
        //>orderBy($order_column, $sort)
        
        return new ArenaResource($Arena);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ArenaRequest $request)
    {
        $data = $request->validated();
        $Arena = Arena::create($data);
        return new ArenaResource($Arena);
    }

    /**
     * Display the specified resource.
     */
    public function show(Arena $Arena)
    {
        $Arena = Arena::findOrFail($Arena->id);
        return new ArenaResource($Arena);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ArenaRequest $request, Arena $Arena)
    {
        $data = $request->validated();

        $Arena = Arena::findOrFail($Arena->id);
        $Arena->update($data);

        return new ArenaResource($Arena);
    }

    /**
    * Remove the specified resource from storage.
    */
    public function complete(Arena $Arena)
    {
        $arena = Arena::findOrFail($Arena->id);
        $arena->completed = true;
        $arena->save();
        return new ArenaResource($Arena);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function saveAsDraft(Arena $Arena)
    {
        $arena = Arena::findOrFail($Arena->id);
        $arena->draft = true;
        $arena->save();
        return new ArenaResource($Arena);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Arena $Arena)
    {
        $arena = Arena::findOrFail($Arena->id);
        $arena->deleted = true;
        $arena->save();
        return new ArenaResource($Arena);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function addItem(ArenaRequest $request, string $item_type)
    {
        $data = $request->validated();
        // $arena = Arena::updateOrCreate(
        //     [
        //         'user_id' => auth()->user()->id,
        //         'completed' => false,
        //         'draft' =>  false,
        //         'deleted' =>  false
        //     ],
        //     $data
        // );
        $arena = Arena::active()->first();

        if (!isset($arena)) {
            $arena = Arena::create(['user_id' => Auth::user()->id]);
        }

        switch ($item_type) {
            case 'high_school':
                $t_arr = array_merge($data['high_schools'],$arena->high_schools ?? []);

                $arena->high_schools = $t_arr ;
                break;
            case 'university':
                $t_arr = array_merge($data['universities'],$arena->universities ?? []);
                $arena->universities = $t_arr;
                break;
            case 'student':
                $t_arr = array_merge($data['students'],$arena->students ?? []);
                $arena->students = $t_arr;
                break;
            case 'agent':
                $t_arr = array_merge($data['agents'],$arena->agents ?? []);
                $arena->agents = $t_arr;
                break;
            case 'scholarship':
                $t_arr = array_merge($data['scholarships'],$arena->scholarships ?? []);
                $arena->scholarships = $t_arr;
        }
        $arena->save();

        return new ArenaResource($arena);
    }

    
    /**
     * Remove the specified resource from storage.
     */
    public function removeItem(ArenaRequest $request, string $item_type)
    {
        $data = $request->validated();

        $arena = Arena::active()->first();

        abort_if(
            !isset($arena), 
            442, 
            "No active arena found for logged in user"
        );

        switch ($item_type) {
            case 'high_school':
                $arena->update(
                    [
                        'high_schools' => array_values(array_diff($arena->high_schools, $data['high_schools']))
                    ]
                );
                break;
            case 'university':
                $arena->update(
                    [
                        'universities' => array_values(array_diff($arena->universities, $data['universities']))
                    ]
                );
                break;
            case 'student':
                $arena->update(
                    [
                        'students' => array_values(array_diff($arena->students, $data['students']))
                    ]
                );
                break;
            case 'agent':
                $arena->update(
                    [
                        'agents' => array_values(array_diff($arena->agents, $data['agents']))
                    ]
                );     
                break;
            case 'scholarship':
                $arena->update(
                    [
                        'scholarships' =>  array_values(array_diff($arena->scholarships, $data['scholarships']))
                    ]
                );
        }

        return new ArenaResource($arena);
    }
}

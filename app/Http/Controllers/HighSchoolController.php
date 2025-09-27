<?php

namespace App\Http\Controllers;

use App\Filters\SearchFilter;
use App\Http\Requests\HighSchoolRequest;
use App\Http\Resources\HighSchoolResource;
use App\Models\HighSchool;
use Illuminate\Http\Request;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class HighSchoolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'high_schools.id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = HighSchool::active()->join('users', 'users.id', '=', 'high_schools.user_id')
            ->select('high_schools.*', 'users.id as user_id', 'users.name as name');

        if ($request->has("user_id")) {
            $builder->whereUserId($request->input("user_id"));
        }

        if (isset($request->search)) {
            $builder = HighSchool::whereHas('user', function ($query) use ($request) {
                $query->where('name', $request->search);
            });
        }

        $school = $builder->orderBy($order_column, $sort)->paginate($per_page);
        return HighSchoolResource::collection($school);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(HighSchoolRequest $request)
    {
        $data = $request->validated();

        $school = HighSchool::create($data);
        return new HighSchoolResource($school);
    }

    /**
     * Display the specified resource.
     */
    public function show(HighSchool $highSchool)
    {
        $school = HighSchool::findOrFail($highSchool->id);
        $school->no_of_views = $school->no_of_views++;
        $school->save();
        return new HighSchoolResource($school);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HighSchoolRequest $request, HighSchool $highSchool)
    {
        DB::beginTransaction();
        $data = $request->validated();
        $school = HighSchool::findOrFail($highSchool->id);

        abort_unless($school->user_id == Auth::user()->id, 403, 'Unauthorized to update high school profile');

        $school->user->update(['name' => $data['name']]);

        $school->bio()->updateOrCreate(["school_id" => $school->id],
            [
                //bio details
                //"school_name" => $data["name"],
                "school_type" => $data["school_type"],
                "School_gender" =>  $data["School_gender"],
                "religious_affiliation" => $data["religious_affiliation"],
                "level" => $data["level"],
                "population" => $data["population"] ?? $data["intake_number"],
                "description" => $data["description"] ?? $data['about_us'],
                "no_of_s4_candidates" =>$data["no_of_s4_candidates"],
                "no_of_s6_candidates" => $data["no_of_s6_candidates"],
                "intake_number" => $data["intake_number"],
                "lot_number" => $data["population"] ?? null,
                "website" => $data["website"] ?? null,
                "affiliated_body" => $data["affiliated_body"]
            ]
        );    

        $school->update(Arr::only($data, ['motto','year_of_registration','mission',"vision","about_us"]));
        DB::commit();
        return  new HighSchoolResource($school);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HighSchool $highSchool)
    {
        $school = HighSchool::findOrFail($highSchool->id);
        $school->update(['deleted' => true]);
        return new HighSchoolResource($school);
    }

    public function changeWallpaper(Request $request, HighSchool $highSchool)
    {
        $request->validate(['wallpaper' => 'required|file|image|mimes:jpeg,png,jpg|max:2048']);

        $data['wallpaper'] = $this->uploadFile($request, 'wallpaper');

        $high_school = HighSchool::findOrFail($highSchool->id);
        $user = $high_school->user;
        $user->update(['wallpaper' => $data['wallpaper']]);

        return new HighSchoolResource($high_school);
    }


    public function schoolsList(Request $request)
    {
        $json_path = resource_path('json-files/schools.json');
        if (File::exists($json_path)) {
            $file = File::get($json_path);
            $universities = json_decode($file, true);

            return new JsonResource($universities);
        }

        return Response()->json(['message' => 'Action failed, Contact Administrator']);
    }
}

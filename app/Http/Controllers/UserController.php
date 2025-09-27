<?php

namespace App\Http\Controllers;

use App\Filters\SearchFilter;
use App\Filters\StatusFilter;
use App\Filters\UserTypesFilter;
use App\Http\Requests\AssignRoleRequest;
use App\Http\Requests\PermissionRequest;
use App\Http\Requests\UserRequest;
use App\Http\Resources\UserResource;
use App\Models\Agent;
use App\Models\BaseUser;
use App\Models\HighSchool;
use App\Models\Student;
use App\Models\University;
use App\Traits\HelperTrait;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    use HelperTrait;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $builder = BaseUser::query();

        $data = (object)[
            'context' => 'users',
            'builder' => $builder
        ];

        $filters = [
            SearchFilter::class,
            StatusFilter::class,
            UserTypesFilter::class
        ];

        $data = app(Pipeline::class)->send($data)->through($filters)->thenReturn();

        // DB::listen(function ($query) { dump($query->sql); dump($query->time); });

        return JsonResource::collection($data->builder->orderBy('id', 'asc')->paginate(env('PER_PAGE', 10)));
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $user = User::findOrFail($id);

        return new UserResource($user);
    }

    public function update(UserRequest $request, int $id)
    {
        $data = $request->validated();
        $user = BaseUser::findOrFail($id);

        DB::beginTransaction();

        if ($data['code']) {
            abort_if(
                $user->user_types !='University', 
                422, 
                "Code provided for non university user"
            );
            University::whereUserId($id)->update(['code' => $data['code']]);
        }

        abort_if(
            ((auth()->user()->id != $id) && (auth()->user()->name != 'Probridge')),
            Response::HTTP_UNPROCESSABLE_ENTITY,
            'You cannot update an account that is not yours'
        );

        $user->update($data);

        DB::commit();

        return new UserResource($user);
    }

    public function deactivate(int $id)
    {
        $user = BaseUser::findOrFail($id);

        abort_unless($user->active, Response::HTTP_UNPROCESSABLE_ENTITY, 'User is already inactive');

        $user->status = 'inactive';
        $user->save();

        return new JsonResource($user);
    }

    public function activate(int $id)
    {
        $user = BaseUser::findOrFail($id);

        abort_if($user->active, Response::HTTP_UNPROCESSABLE_ENTITY, 'User is already active');

        $user->status = 'active';
        $user->save();

        return new JsonResource($user);
    }

    public function changeProfilePicture(Request $request, int $id)
    {
        $data = $request->validate(['photo' => 'required|file|image|mimes:jpeg,png,jpg,gif,svg|max:2048']);

        $data['photo'] = $this->uploadFile($request);
        $user = User::findOrFail($id);
        $user->update(['photo' => $data['photo']]);

        return new UserResource($user);
    }

    public function register(UserRequest $request)
    {
        DB::beginTransaction();

        $data = $request->validated();

        $data['photo'] = $this->uploadFile($request);
        $data['password'] = Hash::make($data['password']);

        $school_id = $agent_id = null;

        $auth_user = auth()->user();
        if ($auth_user) {
            $data['parent_id'] = $auth_user->id;

            if ($auth_user->user_types == 'School') {
                $school_id = HighSchool::whereUserId($auth_user->id)->first()->id ?? null;
            }
            
            if ($auth_user->user_types == 'Agent') {
                $agent_id = Agent::whereUserId($auth_user->id)->first()->id ?? null;
            }
        }

        $user = User::create($data);
        $data['user_id'] = $user->id;


        switch ($data['user_types']) {
            case 'University':
                University::create($data);
                $user->givePermissionTo($this->universityPermissions());
                break;

            case 'Student':
                $data['school_id'] = $school_id;
                $data['agent_id'] = $agent_id;
                Student::create($data);
                //assign role
                $user->givePermissionTo($this->studentPermissions());
                break;

            case 'Agent':
                Agent::create($data);
                $user->givePermissionTo($this->agentPermissions());
                break;

            case 'School':
                $data['agent_id'] = $agent_id;
                HighSchool::create($data);
                $user->givePermissionTo($this->schoolPermissions());
                break;

            default:
                break;
        }

        DB::commit();

        return new UserResource($user);
    }


    public function approve(int $id)
    {
        $user = BaseUser::findOrFail($id);

        abort_if((!in_array($user->status, ['pending_verfication', 'suspended'])) , Response::HTTP_UNPROCESSABLE_ENTITY, 'User is already approved');

        $user->status = 'active';
        $user->save();

        return new JsonResource($user);
    }

    public function suspend(int $id)
    {
        $user = BaseUser::findOrFail($id);

        abort_if($user->status == 'suspended', Response::HTTP_UNPROCESSABLE_ENTITY, 'User has already been suspended');

        $user->status = 'suspended';
        $user->save();

        return new UserResource($user);
    }

    public function assignRole(AssignRoleRequest $request, int $id)
    {
        $data = $request->validated();

        $user = User::findOrFail($id);
        $user->assignRole($data['roles']);
        $user->save();

        return new UserResource($user);
    }

    public function detachRole(int $id, $role)
    {
        $user = User::findOrFail($id);
        $user->detachRole($role->name);
        $user->save();

        return new UserResource($user);
    }

    public function assignPermission(PermissionRequest $request, int $id)
    {
        $user = BaseUser::findOrFail($id);
        $data = $request->validated();

        $user->assignPermission($data['permissions']);

        return new UserResource($user);
    }

    public function detachPermission(int $id, $permission)
    {
        $user = BaseUser::findOrFail($id);

        $user->detachPermission($permission->name);

        return new UserResource($user);
    }

    public function changeWallpaper(Request $request, $id)
    {
        $request->validate(['wallpaper' => 'required|file|image|mimes:jpeg,png,jpg|max:2048']);

        $data['wallpaper'] = $this->uploadFile($request, 'wallpaper');

        $user = User::findOrFail($id);
        $user->update(['wallpaper' => $data['wallpaper']]);

        return new UserResource($user);
    }

    public function applicationSummary(User $user)
    {
        $user = User::findOrFail($user->id);
        
        $applications = ['pending' => 0, 'successful' => 0, 'rejected' => 0];
        switch ($user->user_types) {
            case 'Student':
                $student = Student::whereUserId($user->id)->firstOrFail();
                $applications['pending'] = $student->application()->whereStatus('pending')->get();
                $applications['successful'] = $student->application()->whereStatus('approved')->get();
                $applications['rejected'] = $student->application()->whereStatus('rejected')->get();
                break;
            case 'Agent':
                $agent = Agent::whereUserId($user->id)->firstOrFail();
                $applications['pending'] = $agent->application()->whereStatus('pending')->get();
                $applications['successful'] = $agent->application()->whereStatus('approved')->get();
                $applications['rejected'] = $agent->application()->whereStatus('rejected')->get();
                break;
            case 'School':
                $school = HighSchool::whereUserId($user->id)->firstOrFail();
                $applications['pending'] = $school->application()->whereStatus('pending')->get();
                $applications['successful'] = $school->application()->whereStatus('approved')->get();
                $applications['rejected'] = $school->application()->whereStatus('rejected')->get();
                break;
            case 'University':
                $university = University::whereUserId($user->id)->firstOrFail();
                $applications['pending'] = $university->application()->whereStatus('pending')->get();
                $applications['successful'] = $university->application()->whereStatus('approved')->get();
                $applications['rejected'] = $university->application()->whereStatus('rejected')->get();
                break;
            
            default:
                # code...
                break;
        }

        return response()->json($applications);
    }
}

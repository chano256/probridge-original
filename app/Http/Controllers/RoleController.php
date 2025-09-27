<?php

namespace App\Http\Controllers;

use App\Filters\SearchFilter;
use App\Http\Controllers\Controller;
use App\Http\Requests\PermissionRequest;
use App\Models\ModelHasRole;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    public function index()
    {
        $builder = Role::query();

        $data = (object)[
            'context' => 'roles',
            'builder' => $builder
        ];

        $filters = [
            SearchFilter::class
        ];

        $data = app(Pipeline::class)->send($data)->through($filters)->thenReturn();

        return JsonResource::collection($data->builder->orderBy('id', 'asc')->get());
    }

    public function show(int $id)
    {
        $role = Role::with('permissions')->findOrFail($id);

        return new JsonResource($role);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|unique:roles,name',
            'permissions' => 'nullable|min:1',
            'permissions.*' => 'exists:permissions,name'
        ]);

        DB::beginTransaction();

        $role = Role::create($data);
        $permissions = $request->input('permissions');
        if (!empty($permissions)) {
            $role->syncPermissions($permissions);
        }

        DB::commit();

        return new JsonResource($role);
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'name' => 'required|unique:roles,name,'.$id,
            'permissions' => 'nullable|min:1',
            'permissions.*' => 'exists:permissions,name'
        ]);

        $role = Role::findOrFail($id);

        DB::beginTransaction();

        $role->update($data);
        $permissions = $request->input('permissions');
        if (!empty($permissions)) {
            $role->syncPermissions($permissions);
        }

        DB::commit();

        return new JsonResource($role);
    }

    public function delete(int $id)
    {
        $role = Role::findOrFail($id);

        $role_has_users = ModelHasRole::where('role_id', $id)->first();
        abort_if(
            ($role_has_users != null && $role_has_users->role_id == $id),
            Response::HTTP_UNPROCESSABLE_ENTITY,
            'Cannot delete a role attached to users'
        );

        $permissions = $role->hasPermissions()->pluck('name');

        DB::beginTransaction();

        $role->revokePermissionTo($permissions->toArray());
        $role->delete();

        DB::commit();

        return new JsonResource($role);
    }

    public function assignPermission(PermissionRequest $request, int $id)
    {
        $role = Role::findOrFail($id);
        $data = $request->validated();
        $role->assignPermission($data['permissions']);

        return new JsonResource($role);
    }

    public function detachPermission(int $id, $permission)
    {
        $role = Role::findOrFail($id);
        $role->detachPermission($permission->name);

        return new JsonResource($role);
    }
}

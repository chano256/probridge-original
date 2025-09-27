<?php

namespace App\Http\Controllers;

use App\Filters\SearchFilter;
use App\Http\Controllers\Controller;
use App\Http\Requests\PermissionRequest;
use App\Http\Resources\PermissionResource;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\Config;

class PermissionController extends Controller
{
    public function index(Request $request)
    {
        $builder = Permission::query();

        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        if (isset($request->search)) {
            $builder = Permission::whereName($request->search);
        }

        $permissions = $builder->orderBy($order_column, $sort)->paginate($per_page);

        return PermissionResource::collection($permissions);
    }

    public function show(int $id)
    {
        $permission = Permission::findOrFail($id);

        return new JsonResource($permission);
    }

    public function store(PermissionRequest $request)
    {
        $data = $request->validated();
        $permission = Permission::create($data);

        return new PermissionResource($permission);
    }

    public function update(PermissionRequest $request, $permission)
    {
        $data = $request->validated();
        $permission->update($data);
        return new PermissionResource($permission);
    }

    public function delete($permission)
    {
        if ($permission->Assigned()) {
            abort(422, "Permission already assigned to a role or user");
        }
        $permission->delete();

        return new PermissionResource($permission);
    }
}

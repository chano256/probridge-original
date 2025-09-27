<?php

namespace App\Http\Controllers;

use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = $request->has('per_page') ? $request->per_page : env('PER_PAGE', 10);

        $builder = Log::query();

        if (isset($request->search)) {
            $builder = Log::whereMessage($request->search);
        }

        return JsonResource::collection($builder->orderBy('id', 'asc')->paginate($per_page));
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $audit = Log::findOrFail($id);

        return new JsonResource($audit);
    }
}

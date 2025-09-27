<?php

namespace App\Http\Controllers;

use App\Filters\AuditableIdFilter;
use App\Filters\EndDateFilter;
use App\Filters\EventFilter;
use App\Filters\StartDateFilter;
use App\Models\Audit;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pipeline\Pipeline;

class AuditController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $per_page = $request->has('per_page') ? $request->per_page : env('PER_PAGE', 10);

        $builder = Audit::query();

        $data = (object)[
            'context' => 'audits',
            'builder' => $builder
        ];

        $filters = [
            StartDateFilter::class,
            EndDateFilter::class,
            EventFilter::class,
            AuditableIdFilter::class
        ];

        $data = app(Pipeline::class)->send($data)->through($filters)->thenReturn();

        return JsonResource::collection($data->builder->orderBy('id', 'asc')->paginate($per_page));
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $audit = Audit::findOrFail($id);

        return new JsonResource($audit);
    }
}

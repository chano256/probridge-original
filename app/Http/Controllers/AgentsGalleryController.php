<?php

namespace App\Http\Controllers;

use App\Http\Requests\AgentsGalleryRequest;
use App\Http\Resources\AgentsGalleryResource;
use App\Models\AgentsGallery;
use App\Traits\HelperTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class AgentsGalleryController extends Controller
{
    use HelperTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        abort_if(
            !$request->input('agent_id'),
            422,
            "Agent Id parameter missing in the request"
        );

        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = AgentsGallery::with('agent')->whereAgentId($request->input('agent_id'));
        $galleries = $builder->orderBy($order_column, $sort)->paginate($per_page);
        return AgentsGalleryResource::collection($galleries);
    }

    /**
     * Store a newly created images in storage.
     */
    public function store(AgentsGalleryRequest $request)
    {
        $data = $request->validated();

        $data['image'] = $this->uploadFile($request, 'file');

        $file = AgentsGallery::create($data);

        return new AgentsGalleryResource($file);
    }

    /**
     * Display the specified resource.
     */
    public function show(AgentsGallery $gallery)
    {
        $gallery = AgentsGallery::with('agent')->findOrFail($gallery->id);

        return new AgentsGalleryResource($gallery);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AgentsGalleryRequest $request, AgentsGallery $gallery)
    {
        $data = $request->validated();

        $data['image'] = $this->uploadFile($request, 'file');

        $gallery = AgentsGallery::findOrFail($gallery->id);
        $gallery->update($data);

        return new AgentsGalleryResource($gallery);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AgentsGallery $gallery)
    {
        $gallery = AgentsGallery::findOrFail($gallery->id);
        $gallery->delete();

        return new AgentsGalleryResource($gallery);
    }
}

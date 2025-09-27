<?php

namespace App\Http\Controllers;

use App\Http\Requests\SchoolGalleryRequest;
use App\Http\Resources\SchoolGalleryResource;
use App\Models\SchoolsGallery;
use App\Traits\HelperTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class SchoolsGalleryController extends Controller
{
    use HelperTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        abort_if(
            !$request->input('school_id'),
            422,
            "School Id parameter missing in the request"
        ); 

        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = SchoolsGallery::with('school')->whereSchoolId($request->input('school_id'));
        $galleries = $builder->orderBy($order_column, $sort)->paginate($per_page);
        return SchoolGalleryResource::collection($galleries);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SchoolGalleryRequest $request)
    {
        $data = $request->validated();

        $data['image'] = $this->uploadFile($request, 'file');

        $file = SchoolsGallery::create($data);

        return new SchoolGalleryResource($file);
    }

    /**
     * Display the specified resource.
     */
    public function show(SchoolsGallery $gallery)
    {
        $gallery = SchoolsGallery::with('school')->findOrFail($gallery->id);

        return new SchoolGalleryResource($gallery);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SchoolGalleryRequest $request, SchoolsGallery $gallery)
    {
        $data = $request->validated();

        $data['image'] = $this->uploadFile($request, 'file');

        $gallery = SchoolsGallery::findOrFail($gallery->id);
        $gallery->update($data);

        return new SchoolGalleryResource($gallery);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SchoolsGallery $gallery)
    {
        $gallery = SchoolsGallery::findOrFail($gallery->id);
        $gallery->delete();

        return new SchoolGalleryResource($gallery);
    }
}

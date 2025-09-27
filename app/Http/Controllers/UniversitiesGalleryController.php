<?php

namespace App\Http\Controllers;

use App\Http\Requests\UniversitiesGalleryRequest;
use App\Http\Resources\UniversitiesGalleryResource;
use App\Models\UniversitiesGallery;
use App\Traits\HelperTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;

class UniversitiesGalleryController extends Controller
{
    use HelperTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        abort_if(
            !$request->input('univserity_id'),
            422,
            "Univserity Id parameter missing in the request"
        );
        $per_page = !($request->input('per_page')) ? Config::get('records_per_page') : $request->input('per_page');
        $order_column = !($request->input('orderby')) ? 'id' : $request->input('orderby');
        $sort = !($request->input('sort')) ? 'asc' : $request->input('sort');

        $builder = UniversitiesGallery::with('university')->whereUniversityId($request->input('univserity_id'));
        $galleries = $builder->orderBy($order_column, $sort)->paginate($per_page);
        return UniversitiesGalleryResource::collection($galleries);
    }

    /**
     * Store a newly created images in storage.
     */
    public function store(UniversitiesGalleryRequest $request)
    {
        $data = $request->validated();

        $data['image'] = $this->uploadFile($request, 'file');

        $file = UniversitiesGallery::create($data);

        return new UniversitiesGalleryResource($file);
    }

    /**
     * Display the specified resource.
     */
    public function show(UniversitiesGallery $gallery)
    {
        $gallery = UniversitiesGallery::with('university')->findOrFail($gallery->id);

        return new UniversitiesGalleryResource($gallery);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UniversitiesGalleryRequest $request, UniversitiesGallery $gallery)
    {
        $data = $request->validated();

        $data['image'] = $this->uploadFile($request, 'file');

        $gallery = UniversitiesGallery::findOrFail($gallery->id);
        $gallery->update($data);

        return new UniversitiesGalleryResource($gallery);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UniversitiesGallery $gallery)
    {
        $gallery = UniversitiesGallery::findOrFail($gallery->id);
        $gallery->delete();

        return new UniversitiesGalleryResource($gallery);
    }
}

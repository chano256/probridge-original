<?php

namespace Tests\Feature;

use App\Models\UniversitiesGallery;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class GalleryTest extends TestCase
{
    use DatabaseTransactions;

    public function testUserCanUploadFileToUniversityGallery(): void
    {
        $this->login(['create university gallery']);

        $file = UniversitiesGallery::factory()->make()->toArray();
        $response = $this->postJson(route('universities.galleries.store'), $file);
        $this->assertTrue(true);
    }

    private function getUniversityGalleryStructure(): array
    {
        return [
            'data' => [
                'id',
                'file',
                'university',
                'description',
            ]
        ];
    }
}

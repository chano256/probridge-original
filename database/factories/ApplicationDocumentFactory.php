<?php

namespace Database\Factories;

use App\Models\ApplicationDocument;
use App\Models\Student;
use App\Models\University;
use App\Models\UniversityApplication;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Http\UploadedFile;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UniversityApplication>
 */
class ApplicationDocumentFactory extends Factory
{
    protected $model = ApplicationDocument::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $file = UploadedFile::fake()->image('application_document.jpg');

        return [
            'application_id' => UniversityApplication::factory()->create()->id,
            'type' => fake()->randomElement(['CV', 'Transcript']),
            'path' => $file->path()
        ];
    }
}

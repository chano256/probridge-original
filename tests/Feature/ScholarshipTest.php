<?php

namespace Tests\Feature;

use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\ScholarshipOrganization;
use Database\Factories\ScholarshipApplicationFactory;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ScholarshipTest extends TestCase
{
    use DatabaseTransactions;

    public function testPermittedUserCanCreateOrganizationSponsoring(): void
    {
        $this->login(['create scholarship organization']);

        $org = ScholarshipOrganization::factory()->make()->toArray();
        $response = $this->postJson(route('scholarship.organizations.store'), $org);
        $response->assertStatus(201);
        $response->assertJsonStructure($this->getOrgStructure());

    
    }

    public function testPermittedUserCanCreateScholarship(): void
    {
        $this->login(['create scholarship']);

        $scholarship = Scholarship::factory()->make()->toArray();
        $response = $this->postJson(route('scholarships.store'), $scholarship);
        $response->assertStatus(201);
        $response->assertJsonStructure($this->getScholarshipStructure());
    }

    public function testUnPermittedUserCannotCreateScholarship(): void
    {
        $this->login();

        $scholarship = Scholarship::factory()->make()->toArray();
        $response = $this->postJson(route('scholarships.store'), $scholarship);
        $response->assertStatus(403);
    }

    public function testUnathenticatedUserCannotCreateScholarship(): void
    {
        $scholarship = Scholarship::factory()->make()->toArray();
        $response = $this->postJson(route('scholarships.store'), $scholarship);
        $response->assertStatus(401);
    }

    public function testUnPermittedUserCanGetScholarship(): void
    {
        $scholarship = Scholarship::factory()->create();
        $response = $this->getJson(route('scholarships.show', $scholarship->id));
        $response->assertStatus(200);
    }

    public function testUnPermittedUserCanGetAllScholarships(): void
    {
        Scholarship::factory()->times(3)->create();

        $response = $this->getJson(route('scholarships.index'));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getScholarshipCollectionStructure());
    }

    public function testPermittedUserCanUpdateScholarship(): void
    {
        $this->login(['update scholarship']);

        $scholarship = Scholarship::factory()->create();
        $data = Scholarship::factory()->make()->toArray();
        $response = $this->patchJson(route('scholarships.update', $scholarship->id), $data);
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getScholarshipStructure());
    }

    public function testUnPermittedUserCannotUpdateScholarship(): void
    {
        $this->login();

        $scholarship = Scholarship::factory()->create();
        $data = Scholarship::factory()->make()->toArray();
        $response = $this->patchJson(route('scholarships.update', $scholarship->id), $data);
        $response->assertStatus(403);
    }

    public function testPermittedUserCanDeleteScholarship(): void
    {
        $this->login(['delete scholarship']);

        $scholarship = Scholarship::factory()->create();
        $response = $this->deleteJson(route('scholarships.destroy', $scholarship->id));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getScholarshipStructure());
    }

    public function testUnPermittedUserCannotDeleteScholarship(): void
    {
        $this->login();

        $scholarship = Scholarship::factory()->create();
        $response = $this->deleteJson(route('scholarships.destroy', $scholarship->id));
        $response->assertStatus(403);
    }

    public function testPermittedUserCanCreateScholarshipApplication(): void
    {
        $this->login();

        $scholarship = ScholarshipApplication::factory()->make()->toArray();
        $response = $this->postJson(route('scholarships.applications.store'), $scholarship);
        $response->assertStatus(201);
    }

    public function testUnPermittedUserCanGetScholarshipApplication(): void
    {
        $this->login();
        $scholarship = ScholarshipApplication::factory()->create();
        $response = $this->getJson(route('scholarships.applications.show', $scholarship->id));
        $response->assertStatus(200);
    }

    public function testUnPermittedUserCanGetAllScholarshipApps(): void
    {
        $this->login();

        ScholarshipApplication::factory()->times(3)->create();

        $response = $this->getJson(route('scholarships.applications.index'));
        $response->assertStatus(200);
    }

    public function testPermittedUserCanUpdateScholarshipApps(): void
    {
        $this->login();

        $scholarship = ScholarshipApplication::factory()->create();
        $data = ScholarshipApplication::factory()->make()->toArray();
        $response = $this->patchJson(route('scholarships.applications.update', $scholarship->id), $data);
        $response->assertStatus(200);
    }

    public function testPermittedUserCanDeleteScholarshipApp(): void
    {
        $this->login();

        $scholarship = ScholarshipApplication::factory()->create();
        $response = $this->deleteJson(route('scholarships.applications.destroy', $scholarship->id));
        $response->assertStatus(200);
    }

    public function testPermittedUserCanApproveScholarshipApp(): void
    {
        $this->login();

        $scholarship = ScholarshipApplication::factory()->create();
        $response = $this->patchJson(route('scholarships.applications.approve', $scholarship->id));
        $response->assertStatus(200);

        $this->assertDatabaseHas('scholarship_applications', ['id' => $scholarship->id, 'status' => 'Awarded']);
    }

    public function testPermittedUserCanRejectScholarshipApp(): void
    {
        $this->login();

        $scholarship = ScholarshipApplication::factory()->create();
        $response = $this->patchJson(route('scholarships.applications.reject', $scholarship->id));
        $response->assertStatus(200);
        $this->assertDatabaseHas('scholarship_applications', ['id' => $scholarship->id, 'status' => 'Rejected']);
    }

    public function testPermittedUserCanSuspendScholarshipApp(): void
    {
        $this->login();

        $scholarship = ScholarshipApplication::factory()->create();
        $response = $this->patchJson(route('scholarships.applications.suspend', $scholarship->id));
        $response->assertStatus(200);

        $this->assertDatabaseHas('scholarship_applications', ['id' => $scholarship->id, 'active' => false]);
    }



    private function getScholarshipCollectionStructure(): array
    {
        return [
            'data' => ['*' => $this->getScholarshipStructure()['data']]
        ];
    }

    private function getScholarshipStructure(): array
    {
        return [
            'data' => [
                'id',
                'name',
                'scholarship_type',
                'sponsoring_organization',
                'available_slots',
                'start_date',
                'end_date',
                'application_deadline',
                'total_scholarship_value',
                'course'
            ]
        ];
    }

    private function getOrgStructure(): array
    {
        return [
            'data' => [
                'id',
                'name',
                'primary_contact', 
                'email',
                'website',
                'category',
                'mission',
                'vision', 
                'about_us',
                'secondary_contact',
                'map_link', 
                "address", 
                "postal_address"     
            ]
        ];
    }
}

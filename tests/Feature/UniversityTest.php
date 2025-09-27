<?php

namespace Tests\Feature;

use App\Models\Arena;
use App\Models\Campus;
use App\Models\Student;
use App\Models\University;
use App\Models\UniversityBio;
use App\Models\UniversityCode;
use App\Models\UniversityRank;
use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UniversityTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testLoggedInAuthenticatedUserCanGetAllUniversities()
    {
        $uni =University::factory()->count(3)->create();

        $params = [
            'sort' => 'desc',
            'per_page' => 12,
            'orderby' =>  'id',
            'search' => $uni[0]['code']
        ];

        $response = $this->getJson(route('university.index', $params));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getUniversityCollectionStructure());
    }

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testLoggedInAuthenticatedUserCanGetAUniversity()
    {
        $university = University::factory()->create();

        $filters = [
            'search' => $university->user->name,
            'code' => $university->code
        ];
        
        $response = $this->getJson(route('university.show', $university->id), $filters);
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getSingleUniversityStructure());
    }

    public function testPermittedUserCanUpdateAUniversity()
    {
        $user = $this->login(['update university']);

        $university = University::factory()->create(['user_id' => $user->id]);
    
        $data = University::factory(['user_id' => $user->id, 'code' => $university->code])->withBio()->make()->toArray();
        $data['name'] = fake()->word;
        $data['home_address'] = json_decode($university->user->home_address);
        $data['current_address'] = json_decode($university->user->current_address);

        $response = $this->patchJson(route('university.update', $university->id), $data);
        $response->assertStatus(200);
      

        $this->assertDatabaseHas(
            'university_bios', 
            [
                'university_id'=> $university->id, 
                "religious_affiliation" => $data['religious_affiliation'],
                "accreditation_status" => $data['accreditation_status'], 
                "affiliated_body" => $data['affiliated_body'],
                "classification" =>  $data['classification']
            ]
        );
        $response->assertJsonStructure($this->getSingleUniversityStructure());
    }

    public function testUnpermittedUserCannotUpdateAUniversity()
    {
        $user = $this->login();

        $university = University::factory()->create(['user_id' => $user->id]);

        $data = University::factory()->make()->toArray();
        $response = $this->patchJson(route('university.update', $university->id), $data);
        $response->assertStatus(403);
    }

    public function testPermittedUserCanDeleteAUniversity()
    {
        $user = $this->login(['delete university']);

        $university = University::factory()->create(['user_id' => $user->id]);

        $response = $this->deleteJson(route('university.destroy', $university->id));
        $response->assertStatus(200);
        $response->assertJsonStructure($this->getSingleUniversityStructure());
    }

    public function testUnpermittedUserCannotDeleteAUniversity()
    {
        $user = $this->login();

        $university = University::factory()->create(['user_id' => $user->id]);

        $response = $this->deleteJson(route('university.destroy', $university->id));
        $response->assertStatus(403);
    }

    public function testPermittedUserCanUpdateAUniversityBio()
    {
        $user = $this->login(['update university', 'create university']);

        $university = University::factory()->create(['user_id' => $user->id]);

        $data = University::factory()->withBio()->make()->toArray();

        //create university rank
        UniversityRank::factory()->create(['code' => UniversityCode::whereShortCode($university->code)->first()->id]);

        $data['name'] = fake()->name;
        $data['university_id'] = $university->id;
        $response = $this->postJson(route('university.bio.store', $university->id), $data);
        $response->assertStatus(201);

        //$response->assertJsonStructure($this->getSingleUniversityStructure());
    }
    
    public function testPermittedUserCanUpdateAUniversityWallPaper()
    {
        $user = $this->login(['update university']);

        $university = University::factory()->create(['user_id' => $user->id]);

        Storage::fake('local');
        $data = [
            'wallpaper' => UploadedFile::fake()->image('avatar.jpg')
        ];

        $response = $this->postJson(route('university.change.wallpaper', $university->id), $data);
        $response->assertStatus(200);
      
        $response->assertJsonStructure($this->getSingleUniversityStructure());
    }

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testCanGetSimilarUniversities()
    {
        $this->login();

        $university_bio = UniversityBio::factory()->create();

        $bios = UniversityBio::factory()->count(2)->create();

        Campus::factory(['university_id' => $university_bio->university_id])->withFaculties()->create();

        foreach ($bios as $bio) {
            Campus::factory(['university_id' => $bio['university_id']])->withFaculties()->create();
        }

        
        $response = $this->getJson(route('university.similar', $university_bio->university_id));
        $response->assertStatus(200);
    }

    
    /**
     * A basic test example.
     *
     * @return void
     */
    public function testCanCompareResults()
    {
        $Arena =  Arena::factory()->create();
        $student = Student::find($Arena['students'][0]);

        $Arena->user_id = $student->user_id;
        $Arena->save();
        
        $this->login([], $student->user);

        $response = $this->getJson(route('university.compare'));
        $response->assertStatus(200);
    }

    /**
     * A basic test example.
     *
     * @return void
     */
    public function testStudentGetsChoiceUniversities()
    {

        $student = User::factory()->student()->create(['user_types' => 'Student']);
        //add bio for analytics
        
        $this->login([], $student);

        $params = [
            'sort' => 'desc',
            'per_page' => 12,
            'orderby' =>  'id',
            'similar' => 'true'
        ];

        
        $response = $this->getJson(route('university.index', $params));
        $response->assertStatus(200);
    }


    private function getSingleUniversityStructure()
    {
        return [
            'data' => [
                'registration_number',
                'year_of_establishment',
                'code',
                'mission',
                'vision',
                'about_us',
            ]
        ];
    }

    private function getUniversityCollectionStructure()
    {
        return [
            'data' => ['*' => $this->getSingleUniversityStructure()['data']]
        ];
    }
}

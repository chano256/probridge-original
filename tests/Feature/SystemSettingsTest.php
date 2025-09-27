<?php

namespace Tests\Feature;

use App\Models\BillingCategory;
use App\Models\BillingPackage;
use App\Models\FAQ;
use App\Models\SystemSetting;
use App\User;
use Tests\TestCase;

class SystemSettingsTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
    /**
     * A basic feature test example.
     */
    public function testPermittedUserCanDeleteFAQ(): void
    {
        $this->login();

        $faq = FAQ::factory()->create();
        $this->assertDatabaseHas("f_a_q_s", ['id' => $faq->id]);
        $response = $this->deleteJson(route('faqs.destroy', $faq->id));
        $response->assertStatus(200);
        $this->assertDatabaseMissing("f_a_q_s", ['id' => $faq->id]);
        //$response->assertJsonStructure($this->getScholarshipStructure());
    }

     /**
     * A basic feature test example.
     */
    public function testPermittedUserCanFetchBillingCategories(): void
    {
        $this->login();

        $response = $this->getJson(route('billing.categories'));
        $response->assertStatus(200);
        //$response->assertJsonStructure($this->getScholarshipStructure());
    }

     /**
     * A basic feature test example.
     */
    public function testPermittedUserCanFetchBillingSubCategories(): void
    {
        $this->login();

        $billCat = BillingCategory::whereName('Communications')->first();

        $response = $this->getJson(route('billing.subcategories', $billCat->id));
        $response->assertStatus(200);
        //$response->assertJsonStructure($this->getScholarshipStructure());
    }

    /**
     * A basic feature test example.
     */
    public function testPermittedUserCanFetchSystemSettings(): void
    {
        $this->login();

        $response = $this->getJson(route('settings.show'));
        $response->assertStatus(200);
    }


    /**
     * A basic feature test example.
     */
    public function testPermittedUserCanAddSystemSettings(): void
    {
        $this->login();

        $data = SystemSetting::factory()->create()->toArray();

        $response = $this->postJson(route('settings.store'), $data);
        $response->assertStatus(200);
    }

    
    /**
     * A basic feature test example.
     */
    public function testPermittedUserCanUpdateSystemSettings(): void
    {
        $this->login();

        $settings = SystemSetting::factory()->create();

        $data = SystemSetting::factory()->create(
            [
                'email' => "infotest@probridge.online",
            ]
        )->toArray();

        $response = $this->patchJson(route('settings.update'), $data);
        $response->assertStatus(200);

        $this->assertDatabaseHas('system_settings', ['id' => $settings->id, 'email' => "infotest@probridge.online"]);
    }

     /**
     * A basic feature test example.
     */
    public function testPermittedUserCanFetchBillingFeatures(): void
    {
        $this->login();

        $response = $this->getJson(route('billing.features', ['category' => 'messaging']));
        $response->assertStatus(200);
    }

      /**
     * A basic feature test example.
     */
    public function testPermittedUserCanFetchBillingPackages(): void
    {
        $this->login([], User::first());

        $response = $this->getJson(route('billing.packages'));
        $response->assertStatus(200);
    }

    /**
     * A basic feature test example.
     */
    public function testPermittedUserCanAddBillingPackages(): void
    {
        $this->login();

        $pack = BillingPackage::factory()->make()->toArray();

        $response = $this->postJson(route('billing.packages.store'), $pack);
        $response->assertStatus(201);
    }
}

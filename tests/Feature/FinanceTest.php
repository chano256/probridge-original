<?php

namespace Tests\Feature;

use App\Models\FinanceSetting;
use App\Models\Payment;
use Tests\TestCase;

class FinanceTest extends TestCase
{
     /**
     * A basic unit test example.
     */
    public function testUserCanAddFinanceSettings(): void
    {
        $this->login();

        $setting = FinanceSetting::factory()->make();
        $response = $this->postJson(route('user.finance.setting.store', $setting->user_id), $setting->toArray());
        $response->assertStatus(201);
        //$response->assertJsonStructure($this->getCampusStructure());
    }

    /**
     * A basic unit test example.
     */
    public function testUserCanAddPayment(): void
    {
        $this->login();

        $payment = Payment::factory()->make();
        $response = $this->postJson(route('user.payment.store', $payment->receiver_id), $payment->toArray());
        $response->assertStatus(201);
        //$response->assertJsonStructure($this->getCampusStructure());
    }

    public function testUserCanGetFinanceSettings(): void
    {
        $this->login();

        $setting =FinanceSetting::factory()->create();

        $response = $this->getJson(route('user.finance.setting.show', $setting->user_id));
        $response->assertStatus(200);
    }

    public function testUserCanGetInstitutionPayments(): void
    {
        $user = $this->login();

        Payment::factory()->count(3)->create(['receiver_id' => $user->id]);

        $response = $this->getJson(route('user.payment.index', $user->id));
        $response->assertStatus(200);
    }


    public function testPermittedUserCanGetSinglePayment(): void
    {
        $this->login();

        $payment = Payment::factory()->create();

        $response = $this->getJson(route('user.payment.show', $payment->id));
        $response->assertStatus(200);
        //$response->assertJsonStructure($this->getCampusStructure());
    }

    public function testPermittedUserCanUpdateFinanceSettings(): void
    {
        $this->login();

        $setting = FinanceSetting::factory()->create();

        $data = FinanceSetting::factory()->make()->toArray();
        $response = $this->patchJson(route('user.finance.setting.update', $setting->user_id), $data);
        $response->assertStatus(200);
        //$response->assertJsonStructure($this->getCampusStructure());
    }

    public function testPermittedUserCanUpdatePayment(): void
    {
        $this->login();

        $payment = Payment::factory()->create();

        $data = Payment::factory()->make()->toArray();
        $response = $this->patchJson(route('user.payment.update', $payment->id), $data);
        $response->assertStatus(200);
        //$response->assertJsonStructure($this->getCampusStructure());
    }

    public function testPermittedUserCanDeletePayment(): void
    {
        $this->login();

        $payment = Payment::factory()->create();
        $response = $this->deleteJson(route('user.payment.destroy', $payment->id));
        $response->assertStatus(200);
        //$response->assertJsonStructure($this->getCampusStructure());

        $this->assertDatabaseHas('payments', ['id' => $payment->id, 'deleted' => true]);
    }
}

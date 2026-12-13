<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrmTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_and_can_return_to_the_requested_list(): void
    {
        $this->seed();
        $this->get('/login')->assertOk()->assertSee('ログイン')->assertDontSee('demo1234');
        $this->get('/customers')->assertRedirectToRoute('login');
        $this->get('/accounts')->assertRedirectToRoute('login');
        $this->post('/login', ['email' => 'demo@example.com', 'password' => 'demo1234'])
            ->assertRedirectToRoute('accounts');
        $this->assertAuthenticated();
        $this->post('/logout')->assertRedirectToRoute('login');
        $this->assertGuest();
        $this->get('/accounts')->assertRedirectToRoute('login');
    }

    public function test_bad_password_is_rejected_and_repeated_attempts_are_limited(): void
    {
        $this->seed();
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'demo@example.com', 'password' => 'wrong'])
                ->assertSessionHasErrors('email');
        }
        $this->post('/login', ['email' => 'demo@example.com', 'password' => 'demo1234'])
            ->assertSessionHasErrors(['email' => 'ログインの試行回数が上限に達しました。1分後にお試しください。']);
        $this->assertGuest();
    }

    public function test_customer_list_is_paginated_and_filters_are_combined(): void
    {
        $this->seed();
        $this->actingAs(User::firstOrFail());
        $this->get('/customers')->assertOk()->assertSee('青葉デザイン')->assertDontSee('こもれび');
        $this->get('/customers?page=3')->assertOk()->assertSee('こもれび');
        $this->get('/customers?q=山本&status=negotiating')->assertSee('ミナト商事')->assertDontSee('青葉デザイン');
        $this->get('/customers?q=青葉&status=lead')->assertSee('該当するデータがありません');
    }

    public function test_accounts_can_be_searched_and_reseeding_is_safe(): void
    {
        $this->seed();
        $this->seed();
        $this->assertSame(6, User::count());
        $this->assertSame(18, Customer::count());
        $this->actingAs(User::firstOrFail())->get('/accounts?q=営業二部')
            ->assertOk()->assertSee('木村 結衣')->assertSee('林 翔太')
            ->assertSee('4 件')->assertDontSee('佐藤 健太');
    }

    public function test_demo_data_is_not_seeded_in_production(): void
    {
        $this->app->detectEnvironment(fn () => 'production');
        (new DatabaseSeeder)->run();
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('customers', 0);
    }
}

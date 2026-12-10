<?php

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

it('logs in and blocks inactive users', function () {
    $user = User::factory()->create(['password' => 'secret123']);

    $this->postJson('/api/login', ['email' => $user->email, 'password' => 'secret123'])
        ->assertOk()->assertJsonStructure(['token']);

    $user->update(['is_active' => false]);

    $this->postJson('/api/login', ['email' => $user->email, 'password' => 'secret123'])
        ->assertStatus(403);
});

it('blocks cashiers from admin routes', function () {
    Sanctum::actingAs(User::factory()->create(['role' => 'cashier']));

    $this->getJson('/api/staff')->assertForbidden();
    $this->getJson('/api/dashboard')->assertForbidden();
});

it('checks out and reduces stock', function () {
    Sanctum::actingAs(User::factory()->create(['role' => 'cashier']));
    $product = Product::create(['name' => 'Tea', 'category' => 'Drinks', 'price' => 2, 'stock' => 10]);

    $this->postJson('/api/orders', [
        'items' => [['product_id' => $product->id, 'quantity' => 3]],
        'cash_received' => 10,
    ])->assertCreated()->assertJsonPath('total', 6)->assertJsonPath('change_due', 4);

    expect($product->fresh()->stock)->toBe(7);
});

it('rejects checkout when stock is too low', function () {
    Sanctum::actingAs(User::factory()->create(['role' => 'cashier']));
    $product = Product::create(['name' => 'Tea', 'category' => 'Drinks', 'price' => 2, 'stock' => 1]);

    $this->postJson('/api/orders', [
        'items' => [['product_id' => $product->id, 'quantity' => 5]],
        'cash_received' => 20,
    ])->assertStatus(422);

    expect($product->fresh()->stock)->toBe(1);
});
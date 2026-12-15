<?php

declare(strict_types=1);

use App\Models\User;

test('unauthenticated users are redirected to login', function () {
    $this->get('/')->assertRedirect(route('login'));
});

test('authenticated users see the dashboard', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/')->assertStatus(200);
});

<?php

use App\Models\User;
use App\Models\AccountLog;
use App\Models\HubAuditLog;

beforeEach(function () {
    // Create admin user
    $this->admin = User::create([
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
        'role' => 'SysAdmin',
        'created_time' => now(),
    ]);

    // Create regular user
    $this->user = User::create([
        'name' => 'Regular User',
        'email' => 'user@example.com',
        'password' => bcrypt('password'),
        'role' => 'user',
        'created_time' => now(),
    ]);
});

test('admin can view user list', function () {
    $response = $this->actingAs($this->admin)
        ->get('/admin/users');

    $response->assertStatus(200);
});

test('non-admin cannot access user list', function () {
    $response = $this->actingAs($this->user)
        ->get('/admin/users');

    $response->assertStatus(403);
});

test('admin can view user details', function () {
    $response = $this->actingAs($this->admin)
        ->get('/admin/users/' . $this->user->id);

    $response->assertStatus(200)
        ->assertSee($this->user->name)
        ->assertSee($this->user->email);
});

test('admin can update user role', function () {
    $response = $this->actingAs($this->admin)
        ->patch('/admin/users/' . $this->user->id, [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'role' => 'ServerHubAdmin',
            'admin_locked' => false,
        ]);

    $response->assertRedirect();

    $this->user->refresh();
    expect($this->user->name)->toBe('Updated Name');
    expect($this->user->role)->toBe('ServerHubAdmin');
});

test('admin can lock user account', function () {
    $response = $this->actingAs($this->admin)
        ->post('/admin/users/' . $this->user->id . '/lock');

    $response->assertRedirect();

    $this->user->refresh();
    expect($this->user->admin_locked)->toBeTrue();
});

test('admin can unlock user account', function () {
    $this->user->update(['admin_locked' => true]);

    $response = $this->actingAs($this->admin)
        ->post('/admin/users/' . $this->user->id . '/unlock');

    $response->assertRedirect();

    $this->user->refresh();
    expect($this->user->admin_locked)->toBeFalse();
});

test('user update creates audit log', function () {
    $this->actingAs($this->admin)
        ->patch('/admin/users/' . $this->user->id, [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'role' => 'user',
            'admin_locked' => false,
        ]);

    $this->assertDatabaseHas('hub_audit_logs', [
        'action' => 'user_updated',
    ]);
});

test('admin cannot delete own account', function () {
    $response = $this->actingAs($this->admin)
        ->delete('/admin/users/' . $this->admin->id);

    $response->assertRedirect();
    $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
});

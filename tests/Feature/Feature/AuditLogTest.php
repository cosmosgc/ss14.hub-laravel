<?php

use App\Models\User;
use App\Models\AccountLog;
use App\Models\HubAuditLog;
use App\Models\AdvertisedServer;

beforeEach(function () {
    $this->admin = User::create([
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
        'role' => 'SysAdmin',
        'created_time' => now(),
    ]);

    $this->user = User::create([
        'name' => 'Regular User',
        'email' => 'user@example.com',
        'password' => bcrypt('password'),
        'role' => 'user',
        'created_time' => now(),
    ]);
});

test('account log is created when user is locked', function () {
    $this->actingAs($this->admin)
        ->post('/admin/users/' . $this->user->id . '/lock');

    $this->assertDatabaseHas('account_logs', [
        'user_id' => $this->user->id,
        'type' => 'admin_lock',
    ]);
});

test('account log is created when user is unlocked', function () {
    $this->user->update(['admin_locked' => true]);

    $this->actingAs($this->admin)
        ->post('/admin/users/' . $this->user->id . '/unlock');

    $this->assertDatabaseHas('account_logs', [
        'user_id' => $this->user->id,
        'type' => 'admin_unlock',
    ]);
});

test('hub audit log is created when user is updated', function () {
    $this->actingAs($this->admin)
        ->patch('/admin/users/' . $this->user->id, [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'role' => 'user',
            'admin_locked' => false,
        ]);

    $this->assertDatabaseHas('hub_audit_logs', [
        'user_id' => $this->admin->id,
        'action' => 'user_updated',
    ]);
});

test('hub audit log is created when server is deleted', function () {
    $server = AdvertisedServer::create([
        'address' => 'ss14://test.com:1212/',
        'expires' => now()->addMinutes(3),
    ]);

    $this->actingAs($this->admin)
        ->delete('/admin/servers/' . $server->id);

    $this->assertDatabaseHas('hub_audit_logs', [
        'user_id' => $this->admin->id,
        'action' => 'server_deleted',
    ]);
});

test('hub audit log is created when community is created', function () {
    $this->actingAs($this->admin)
        ->post('/admin/communities', [
            'name' => 'Test Community',
            'notes' => 'Test notes',
            'is_banned' => false,
        ]);

    $this->assertDatabaseHas('hub_audit_logs', [
        'user_id' => $this->admin->id,
        'action' => 'community_created',
    ]);
});

test('audit log has correct structure', function () {
    $this->actingAs($this->admin)
        ->patch('/admin/users/' . $this->user->id, [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'role' => 'user',
            'admin_locked' => false,
        ]);

    $log = HubAuditLog::where('action', 'user_updated')->first();

    expect($log)->not->toBeNull();
    expect($log->user_id)->toBe($this->admin->id);
    expect($log->action)->toBe('user_updated');
    expect($log->data)->toBeArray();
});

test('account log has correct retention policy', function () {
    $this->actingAs($this->admin)
        ->post('/admin/users/' . $this->user->id . '/lock');

    $log = AccountLog::where('type', 'admin_lock')->first();

    expect($log)->not->toBeNull();
    expect($log->retention)->toBe('Forever');
});

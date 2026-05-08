<?php

use App\Models\AdvertisedServer;

beforeEach(function () {
    // Clean up the database before each test
    AdvertisedServer::truncate();
});

test('GET /api/servers returns empty array when no servers', function () {
    $response = $this->getJson('/api/servers');

    $response->assertStatus(200)
        ->assertJson([]);
});

test('GET /api/servers returns active servers', function () {
    // Create an active server
    AdvertisedServer::create([
        'address' => 'ss14://127.0.0.1:1212/',
        'expires' => now()->addMinutes(3),
        'status_data' => ['name' => 'Test Server', 'players' => 5],
        'inferred_tags' => 'lang:en,region:us',
    ]);

    // Mock HTTP client to return fresh status data
    Illuminate\Support\Facades\Http::fake([
        'http://127.0.0.1:1212/status' => Http::response([
            'name' => 'MyServer',
            'players' => 0,
            'map' => 'Dev',
        ], 200),
        'http://127.0.0.1:1212/info' => Http::response([], 200),
    ]);

    $response = $this->getJson('/api/servers');

    $response->assertStatus(200)
        ->assertJsonCount(1)
        ->assertJsonStructure([
            '*' => ['address', 'statusData', 'inferredTags']
        ]);

    // Check format matches official hub
    $data = $response->json();
    expect($data[0]['address'])->toBe('ss14://127.0.0.1:1212/');
    expect($data[0]['statusData']['name'])->toBe('MyServer');
    expect($data[0]['inferredTags'])->toBeArray();
});

test('POST /api/servers/advertise creates new server', function () {
    // Mock HTTP client to simulate successful status/info fetch
    Illuminate\Support\Facades\Http::fake([
        'http://192.168.1.1:1212/status' => Http::response([
            'name' => 'New Server',
            'players' => 0,
            'map' => 'Box',
        ], 200),
        'http://192.168.1.1:1212/info' => Http::response([
            'description' => 'A test server',
        ], 200),
    ]);

    $response = $this->postJson('/api/servers/advertise', [
        'address' => 'ss14://192.168.1.1:1212/',
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'address',
            'statusData',
            'inferredTags',
        ]);

    // Verify server was saved to database with fetched data
    $this->assertDatabaseHas('advertised_servers', [
        'address' => 'ss14://192.168.1.1:1212/',
    ]);

    $server = App\Models\AdvertisedServer::where('address', 'ss14://192.168.1.1:1212/')->first();
    expect($server->status_data['name'])->toBe('New Server');
});

test('POST /api/servers/advertise updates existing server', function () {
    // Mock HTTP client for both initial creation and update
    Illuminate\Support\Facades\Http::fake([
        'http://127.0.0.1:1212/status' => Http::sequence()
            ->push(['name' => 'Old Name', 'players' => 0], 200)
            ->push(['name' => 'Updated Name', 'players' => 5], 200),
        'http://127.0.0.1:1212/info' => Http::response(['description' => 'Test server'], 200),
    ]);

    // Create initial server
    $response1 = $this->postJson('/api/servers/advertise', [
        'address' => 'ss14://127.0.0.1:1212/',
    ]);

    $response1->assertStatus(200);

    // Advertise again with new data (will auto-fetch updated status)
    $response2 = $this->postJson('/api/servers/advertise', [
        'address' => 'ss14://127.0.0.1:1212/',
    ]);

    $response2->assertStatus(200);

    // Verify update
    $server = App\Models\AdvertisedServer::where('address', 'ss14://127.0.0.1:1212/')->first();
    expect($server->status_data['name'])->toBe('Updated Name');
    expect($server->status_data['players'])->toBe(5);
});

test('GET /api/servers/info returns server by url', function () {
    AdvertisedServer::create([
        'address' => 'ss14://example.com:1212/',
        'expires' => now()->addMinutes(3),
        'status_data' => ['name' => 'Example Server'],
        'inferred_tags' => 'lang:en',
    ]);

    $response = $this->getJson('/api/servers/info?url=' . urlencode('ss14://example.com:1212/'));

    $response->assertStatus(200)
        ->assertJsonStructure([
            'address',
            'statusData',
            'inferredTags',
        ]);

    $data = $response->json();
    expect($data['address'])->toBe('ss14://example.com:1212/');
});

test('GET /api/servers/info returns 404 for non-existent server', function () {
    $response = $this->getJson('/api/servers/info?url=' . urlencode('ss14://nonexistent.com:1212/'));

    $response->assertStatus(404)
        ->assertJson(['error' => 'Server not found']);
});

test('GET /api/servers/info returns 400 without url parameter', function () {
    $response = $this->getJson('/api/servers/info');

    $response->assertStatus(400)
        ->assertJson(['error' => 'URL parameter required']);
});

test('expired servers are not returned', function () {
    // Create expired server
    AdvertisedServer::create([
        'address' => 'ss14://expired.com:1212/',
        'expires' => now()->subMinutes(5), // Expired
        'status_data' => ['name' => 'Expired Server'],
    ]);

    // Create active server
    AdvertisedServer::create([
        'address' => 'ss14://active.com:1212/',
        'expires' => now()->addMinutes(3),
        'status_data' => ['name' => 'Active Server'],
    ]);

    // Mock HTTP response for the active server
    Illuminate\Support\Facades\Http::fake([
        'http://active.com:1212/status' => Http::response([
            'name' => 'Active Server',
            'players' => 5,
        ], 200),
        'http://active.com:1212/info' => Http::response([], 200),
    ]);

    $response = $this->getJson('/api/servers');

    $response->assertStatus(200)
        ->assertJsonCount(1);

    $data = $response->json();
    expect($data[0]['address'])->toBe('ss14://active.com:1212/');
});

test('inferred tags are returned as array', function () {
    AdvertisedServer::create([
        'address' => 'ss14://tagged.com:1212/',
        'expires' => now()->addMinutes(3),
        'status_data' => ['name' => '[EN] Tagged Server [HRP]'],
        'inferred_tags' => 'lang:en,rp:high',
    ]);

    // Mock HTTP response to update status
    Illuminate\Support\Facades\Http::fake([
        'http://tagged.com:1212/status' => Http::response([
            'name' => '[EN] Tagged Server [HRP]',
            'players' => 10,
        ], 200),
        'http://tagged.com:1212/info' => Http::response([], 200),
    ]);

    $response = $this->getJson('/api/servers');

    $data = $response->json();
    expect($data[0]['inferredTags'])->toBeArray();
});

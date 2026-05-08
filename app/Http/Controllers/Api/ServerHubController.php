<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AdvertisedServer;
use App\Models\TrackedCommunity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ServerHubController extends Controller
{
    /**
     * Display a listing of active servers.
     * Updates statusData for each server and removes unresponsive ones.
     */
    public function index()
    {
        $servers = AdvertisedServer::where('expires', '>', now())->get();
        $activeServers = [];

        foreach ($servers as $server) {
            // Try to fetch fresh status data
            $freshStatus = $this->fetchServerData($server->address, 'status');
            $freshInfo = $this->fetchServerData($server->address, 'info');

            if ($freshStatus !== null) {
                // Server responded - update with fresh data
                $server->update([
                    'status_data' => $freshStatus,
                    'info_data' => $freshInfo ?? $server->info_data,
                    'inferred_tags' => $this->inferTags($server->address, $freshStatus, $freshInfo ?? $server->info_data),
                ]);

                $activeServers[] = $this->formatServerResponse($server->fresh());
            } else {
                // Server didn't respond - remove it
                $server->delete();
            }
        }

        return response()->json($activeServers);
    }

    /**
     * Advertise a server.
     */
    public function advertise(Request $request)
    {
        $request->validate([
            'address' => 'required|string',
        ]);

        $address = $request->input('address');
        $advertiserAddress = $request->ip();

        // Check if server is banned via community tracking
        if ($this->isServerBanned($address, $advertiserAddress)) {
            return response()->json(['error' => 'This server or IP is banned.'], 403);
        }

        // Auto-fetch status and info from the server
        $statusData = $this->fetchServerData($address, 'status');
        $infoData = $this->fetchServerData($address, 'info');

        $server = AdvertisedServer::updateOrCreate(
            ['address' => $address],
            [
                'expires' => now()->addMinutes(3),
                'advertiser_address' => $advertiserAddress,
                'status_data' => $statusData,
                'info_data' => $infoData,
                'server_name' => is_array($infoData) ? ($infoData['name'] ?? null) : null,
                'server_player_list' => is_array($statusData) ? ($statusData['player_list'] ?? null) : null,
                'server_tags' => is_array($statusData) ? ($statusData['tags'] ?? []) : [],
                'inferred_tags' => $this->inferTags($address, $statusData, $infoData),
            ]
        );

        return response()->json($this->formatServerResponse($server));
    }

    /**
     * Fetch data from server endpoint (status or info).
     */
    private function fetchServerData($address, $type = 'status')
    {
        // Parse ss14://host:port/ format
        $parsed = parse_url($address);
        if (!$parsed || !isset($parsed['host']) || !isset($parsed['port'])) {
            return null;
        }

        $host = $parsed['host'];
        $port = $parsed['port'];
        $url = "http://{$host}:{$port}/{$type}";

        try {
            $response = Http::timeout(5)->get($url);
            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            // Server unreachable, return null
        }

        return null;
    }

    /**
     * Display the specified server by address.
     */
    public function show(Request $request)
    {
        $url = $request->query('url');
        if (!$url) {
            return response()->json(['error' => 'URL parameter required'], 400);
        }

        $server = AdvertisedServer::where('address', $url)
            ->where('expires', '>', now())
            ->first();

        if (!$server) {
            return response()->json(['error' => 'Server not found'], 404);
        }

        return response()->json($this->formatServerResponse($server));
    }

    /**
     * Format server response to match official hub API.
     */
    private function formatServerResponse($server)
    {
        $response = [
            'address' => $server->address,
            'statusData' => $server->status_data ?? null,
            'inferredTags' => $server->inferred_tags ? explode(',', $server->inferred_tags) : [],
        ];

        if ($server->server_name) {
            $response['server_name'] = $server->server_name;
        }
        if ($server->server_player_list) {
            $response['server_player_list'] = $server->server_player_list;
        }
        if ($server->server_tags) {
            $response['server_tags'] = $server->server_tags;
        }

        return $response;
    }

    /**
     * Infer tags from server address and data.
     */
    private function inferTags($address, $statusData, $infoData)
    {
        $tags = [];

        // Infer region from address
        if (str_contains($address, 'us-') || str_contains($address, 'america')) {
            $tags[] = 'region:us';
        } elseif (str_contains($address, 'eu-') || str_contains($address, 'europe')) {
            $tags[] = 'region:eu';
        }

        // Infer language from server name in info data
        if (is_array($infoData) && isset($infoData['name'])) {
            $name = $infoData['name'];
            if (preg_match('/\[EN\]/i', $name)) $tags[] = 'lang:en';
            if (preg_match('/\[RU\]/i', $name)) $tags[] = 'lang:ru';
            if (preg_match('/\[ES\]/i', $name)) $tags[] = 'lang:es';
            if (preg_match('/\[FR\]/i', $name)) $tags[] = 'lang:fr';
            if (preg_match('/\[DE\]/i', $name)) $tags[] = 'lang:de';

            // RP tags
            if (preg_match('/\[HRP\]/i', $name) || preg_match('/\[HIGH RP\]/i', $name)) $tags[] = 'rp:high';
            if (preg_match('/\[MRP\]/i', $name) || preg_match('/\[MED RP\]/i', $name)) $tags[] = 'rp:med';
            if (preg_match('/\[LRP\]/i', $name) || preg_match('/\[LOW RP\]/i', $name)) $tags[] = 'rp:low';
            if (preg_match('/\[NO RP\]/i', $name)) $tags[] = 'rp:none';

            // Age restriction
            if (preg_match('/\[18\+\]/i', $name)) $tags[] = '18+';
        }

        return implode(',', $tags);
    }

    private function isServerBanned($address, $ipAddress)
    {
        $bannedCommunities = TrackedCommunity::where('is_banned', true)->get();

        if ($bannedCommunities->isEmpty()) {
            return false;
        }

        foreach ($bannedCommunities as $community) {
            $addresses = $community->addresses()->get();
            foreach ($addresses as $addr) {
                if ($this->ipInRange($ipAddress, $addr->ip_cidr ?: $addr->address)) {
                    return true;
                }
            }

            $domains = $community->domains()->get();
            foreach ($domains as $domain) {
                if ($this->matchDomain($address, $domain->domain_name)) {
                    return true;
                }
            }
        }

        return false;
    }

    private function ipInRange($ip, $cidr)
    {
        if (str_contains($cidr, '/')) {
            list($subnet, $mask) = explode('/', $cidr);
            $ip_long = ip2long($ip);
            $subnet_long = ip2long($subnet);
            $mask_long = ~((1 << (32 - $mask)) - 1);
            return ($ip_long & $mask_long) === ($subnet_long & $mask_long);
        }
        return $ip === $cidr;
    }

    private function matchDomain($address, $domain)
    {
        $parsed = parse_url($address);
        if (!$parsed || !isset($parsed['host'])) {
            return false;
        }

        $host = strtolower($parsed['host']);
        $domain = strtolower(trim($domain, '.'));

        if ($host === $domain || str_ends_with($host, '.' . $domain)) {
            return true;
        }

        return false;
    }
}

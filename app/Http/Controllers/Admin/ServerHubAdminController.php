<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdvertisedServer;
use App\Models\HubAuditLog;
use App\Models\ServerStatusArchive;
use App\Models\TrackedCommunity;
use Illuminate\Http\Request;

class ServerHubAdminController extends Controller
{
    public function index()
    {
        $servers = AdvertisedServer::orderBy('expires', 'desc')->paginate(20);
        return view('admin.servers.index', compact('servers'));
    }

    public function show($id)
    {
        $server = AdvertisedServer::with('statusArchives')->findOrFail($id);
        return view('admin.servers.show', compact('server'));
    }

    public function update(Request $request, $id)
    {
        $server = AdvertisedServer::findOrFail($id);

        $validated = $request->validate([
            'list_names_admin' => 'nullable|string|max:255',
        ]);

        $server->update($validated);

        return redirect()->route('admin.servers.show', $server->id)->with('success', 'Server updated successfully.');
    }

    public function destroy($id)
    {
        $server = AdvertisedServer::findOrFail($id);
        $server->delete();

        HubAuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'server_deleted',
            'data' => json_encode(['server_id' => $id, 'address' => $server->address]),
        ]);

        return redirect()->route('admin.servers.index')->with('success', 'Server removed successfully.');
    }

    public function communities()
    {
        $communities = TrackedCommunity::with(['addresses', 'domains', 'infoMatches'])->paginate(20);
        return view('admin.communities.index', compact('communities'));
    }

    public function createCommunity()
    {
        return view('admin.communities.create');
    }

    public function storeCommunity(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'is_banned' => 'boolean',
        ]);

        $community = TrackedCommunity::create($validated);

        HubAuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'community_created',
            'data' => ['community_id' => $community->id, 'name' => $community->name],
        ]);

        return redirect()->route('admin.communities.index')->with('success', 'Community tracked successfully.');
    }

    public function editCommunity($id)
    {
        $community = TrackedCommunity::with(['addresses', 'domains', 'infoMatches'])->findOrFail($id);
        return view('admin.communities.edit', compact('community'));
    }

    public function updateCommunity(Request $request, $id)
    {
        $community = TrackedCommunity::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'is_banned' => 'boolean',
        ]);

        $community->update($validated);

        HubAuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'community_updated',
            'data' => ['community_id' => $community->id, 'name' => $community->name],
        ]);

        return redirect()->route('admin.communities.index')->with('success', 'Community updated successfully.');
    }

    public function destroyCommunity($id)
    {
        $community = TrackedCommunity::findOrFail($id);
        $name = $community->name;
        $community->delete();

        HubAuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'community_deleted',
            'data' => ['community_id' => $id, 'name' => $name],
        ]);

        return redirect()->route('admin.communities.index')->with('success', 'Community removed successfully.');
    }

    public function addAddress(Request $request, $communityId)
    {
        $community = TrackedCommunity::findOrFail($communityId);

        $validated = $request->validate([
            'address' => 'required|string|max:255',
            'ip_cidr' => 'nullable|string|max:45',
        ]);

        $community->addresses()->create([
            'address' => $validated['address'],
            'ip_cidr' => $validated['ip_cidr'] ?? null,
        ]);

        return redirect()->route('admin.communities.edit', $community->id)->with('success', 'Address added successfully.');
    }

    public function removeAddress($communityId, $addressId)
    {
        $community = TrackedCommunity::findOrFail($communityId);
        $community->addresses()->where('id', $addressId)->delete();

        return redirect()->route('admin.communities.edit', $community->id)->with('success', 'Address removed successfully.');
    }

    public function addDomain(Request $request, $communityId)
    {
        $community = TrackedCommunity::findOrFail($communityId);

        $validated = $request->validate([
            'domain_name' => 'required|string|max:255',
        ]);

        $community->domains()->create([
            'domain_name' => $validated['domain_name'],
        ]);

        return redirect()->route('admin.communities.edit', $community->id)->with('success', 'Domain added successfully.');
    }

    public function removeDomain($communityId, $domainId)
    {
        $community = TrackedCommunity::findOrFail($communityId);
        $community->domains()->where('id', $domainId)->delete();

        return redirect()->route('admin.communities.edit', $community->id)->with('success', 'Domain removed successfully.');
    }

    public function addInfoMatch(Request $request, $communityId)
    {
        $community = TrackedCommunity::findOrFail($communityId);

        $validated = $request->validate([
            'path' => 'required|string|max:255',
            'field' => 'required|string|max:255',
        ]);

        $community->infoMatches()->create([
            'path' => $validated['path'],
            'field' => $validated['field'],
        ]);

        return redirect()->route('admin.communities.edit', $community->id)->with('success', 'Info match rule added successfully.');
    }

    public function removeInfoMatch($communityId, $matchId)
    {
        $community = TrackedCommunity::findOrFail($communityId);
        $community->infoMatches()->where('id', $matchId)->delete();

        return redirect()->route('admin.communities.edit', $community->id)->with('success', 'Info match rule removed successfully.');
    }
}

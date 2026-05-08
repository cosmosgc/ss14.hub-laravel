<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeveloperController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $user = Auth::user();
        $oauthApps = $user->oauthClients()->get();

        return view('developer.index', compact('oauthApps'));
    }

    /**
     * Show the form to create a new OAuth app.
     */
    public function create()
    {
        return view('developer.create');
    }

    /**
     * Store a new OAuth app.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'redirect' => 'required|url|max:2000',
        ]);

        $client = Auth::user()->oauthClients()->create([
            'name' => $validated['name'],
            'redirect' => $validated['redirect'],
            'secret' => \Illuminate\Support\Str::random(40),
            'personal_access_client' => false,
            'password_client' => true,
            'revoked' => false,
        ]);

        return redirect()->route('developer.index')->with('success', 'OAuth app created successfully. Client ID: ' . $client->id);
    }

    /**
     * Delete an OAuth app.
     */
    public function destroy($id)
    {
        $app = Auth::user()->oauthClients()->findOrFail($id);
        $app->delete();

        return redirect()->route('developer.index')->with('success', 'OAuth app deleted successfully.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OAuthClientController extends Controller
{
    /**
     * List all OAuth clients (SysAdmin only).
     */
    public function index()
    {
        $clients = DB::table('oauth_clients')
            ->leftJoin('users', 'oauth_clients.user_id', '=', 'users.id')
            ->select(
                'oauth_clients.*',
                'users.name as user_name',
                'users.email as user_email'
            )
            ->get();

        return view('admin.clients.index', compact('clients'));
    }

    /**
     * Delete any OAuth client (SysAdmin only).
     */
    public function destroy($id)
    {
        $client = DB::table('oauth_clients')->where('id', $id)->first();
        $clientName = $client->name ?? 'Unknown';
        
        DB::table('oauth_clients')->where('id', $id)->delete();

        return redirect()->route('admin.clients.index')
            ->with('success', "OAuth client '{$clientName}' deleted successfully.");
    }
}

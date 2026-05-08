<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:make-admin {identifier : Email or user ID} {--role=SysAdmin : Role (SysAdmin or ServerHubAdmin)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Promote a user to admin role';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $identifier = $this->argument('identifier');
        $role = $this->option('role');

        if (!in_array($role, ['SysAdmin', 'ServerHubAdmin'])) {
            $this->error('Role must be SysAdmin or ServerHubAdmin');
            return 1;
        }

        // Find user by ID or email
        $user = is_numeric($identifier) 
            ? User::find($identifier)
            : User::where('email', $identifier)->first();

        if (!$user) {
            $this->error("User not found: {$identifier}");
            return 1;
        }

        $user->update(['role' => $role]);

        $this->info("User '{$user->name}' ({$user->email}) promoted to {$role}");
        return 0;
    }
}

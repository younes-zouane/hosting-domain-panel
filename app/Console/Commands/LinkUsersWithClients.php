<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Client;

class LinkUsersWithClients extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'link:users-with-clients';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Link existing users with client records';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $users = User::where('role', 'client')->doesntHave('client')->get();
        
        foreach ($users as $user) {
            $client = Client::where('email', $user->email)->first();
            
            if ($client) {
                $client->update(['user_id' => $user->id]);
                $this->info("Linked user {$user->email} with existing client record");
            } else {
                Client::create([
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'category_id' => 1, // Set default category
                    'activity_id' => 1, // Set default activity
                    'address' => 'Not specified' // Default address
                ]);
                $this->info("Created new client record for user {$user->email}");
            }
        }
        
        $this->info("Completed linking users with clients. Processed {$users->count()} users.");
    }
}

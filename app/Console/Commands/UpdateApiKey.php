<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

class UpdateApiKey extends Command
{
    protected $signature = 'update-user';
    protected $description = "Update user's API key";

    public function handle()
    {
        $email = $this->ask("Enter the email account for the user to update the API key");
 
        //validate the email address
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $this->error('Invalid email address');
            return 1;
        }

        $user = User::where('email', $email)->first();

        if(!$user){
            $this->error('User not found');
            return 1;
        }

        $apikey = bin2hex(random_bytes(32));

        // update the user in api key
        $user->api_key = $apikey;
        $user->save();

        $this->info('API user updated successfully');
        $this->info("Email: {$user->email}");
        $this->info("New API Key: {$user->api_key}");
        $this->info('Please keep this key safe. Copy to a safe place!');
        
        return 0;
    }
}

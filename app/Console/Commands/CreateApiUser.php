<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

class CreateApiUser extends Command
{
    protected $signature = 'create-user';
    protected $description = 'Create a new API user with a unique API key';

    public function handle()
    {
        // ask for email account
        $email = $this->ask('Enter the email for the new API user');

        //validate the email address
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $this->error('Invalid email address');
            return 1;
        }

        $apikey = bin2hex(random_bytes(32));

        // create the user in the database
        $user = User::create([
            'email' => $email,
            'api_key' => $apikey
        ]);

        $this->info('API user created successfully');
        $this->info("Email: {$user->email}");
        $this->info("API Key: {$user->api_key}");
        $this->info('Please keep this key safe. Copy to a safe place!');

        return 0;
    }
}

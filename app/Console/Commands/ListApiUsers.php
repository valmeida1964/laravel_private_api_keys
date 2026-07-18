<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

class ListApiUsers extends Command
{
    protected $signature   = 'list-users';
    protected $descriprion = 'List all API users';

    public function handle()
    {
        $users = User::all()->pluck('email')->toArray();
        $this->info('API users list:');
        foreach($users as $user) {
            $this->line($user);
        }   
    }
}

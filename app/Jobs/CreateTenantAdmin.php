<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CreateTenantAdmin implements ShouldQueue
{
    use Queueable;

    public $tenant;

    public function __construct($tenant)
    {
        $this->tenant = $tenant;
    }

    public function handle(): void
    {
        $this->tenant->run(function () {
            \App\Models\User::create([
                'name' => 'Hotel Admin',
                'email' => $this->tenant->email, // Using tenant email as default
                'password' => bcrypt('password'), // Static password for now, can be improved
                'role' => 'Admin',
            ]);
        });
    }
}

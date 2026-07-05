<?php

namespace App\Providers;

use App\Models\BloodBag;
use App\Models\BloodBank;
use App\Models\Refrigerator;
use App\Policies\BloodBagPolicy;
use App\Policies\BloodBankPolicy;
use App\Policies\RefrigeratorPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        BloodBank::class => BloodBankPolicy::class,
        Refrigerator::class => RefrigeratorPolicy::class,
        BloodBag::class => BloodBagPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}

<?php

use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
    App\Support\Multitenancy\TenantServiceProvider::class,
];

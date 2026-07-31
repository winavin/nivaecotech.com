<?php

use App\Providers\AppServiceProvider;
use App\Providers\FortifyServiceProvider;
use Modules\Chat\Providers\ChatServiceProvider;
use Modules\Webmail\Providers\WebmailServiceProvider;

return [
    AppServiceProvider::class,
    FortifyServiceProvider::class,
    WebmailServiceProvider::class,
    ChatServiceProvider::class,
];

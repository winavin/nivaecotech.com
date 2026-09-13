<?php

namespace App\Enums;

// Ensure UserRole is loaded first
require_once __DIR__.'/UserRole.php';

if (! class_exists(UserType::class, false)) {
    class_alias(UserRole::class, UserType::class);
}

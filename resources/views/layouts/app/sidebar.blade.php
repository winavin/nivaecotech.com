@php
    $user = auth()->user();
    $sidebarView = match(true) {
        $user?->isSuperAdmin() || $user?->type === \App\Enums\UserType::SuperAdmin => 'layouts.app.super-admin-sidebar',
        $user?->type === \App\Enums\UserType::Admin => 'layouts.app.admin-sidebar',
        $user?->type === \App\Enums\UserType::Employee => 'layouts.app.employee-sidebar',
        $user?->type === \App\Enums\UserType::Customer => 'layouts.app.customer-sidebar',
        $user?->type === \App\Enums\UserType::Vendor => 'layouts.app.vendor-sidebar',
        default => 'layouts.app.employee-sidebar',
    };
@endphp

@include($sidebarView, ['title' => $title ?? null, 'slot' => $slot])

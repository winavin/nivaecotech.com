@php
    $user = auth()->user();
    $sidebarView = match(true) {
        $user?->isSuperAdmin() || $user?->type === \App\Enums\UserRole::SuperAdmin => 'layouts.app.super-admin-sidebar',
        $user?->type === \App\Enums\UserRole::Admin => 'layouts.app.admin-sidebar',
        $user?->type === \App\Enums\UserRole::Employee => 'layouts.app.employee-sidebar',
        $user?->type === \App\Enums\UserRole::Customer => 'layouts.app.customer-sidebar',
        $user?->type === \App\Enums\UserRole::Vendor => 'layouts.app.vendor-sidebar',
        default => 'layouts.app.employee-sidebar',
    };
@endphp

@include($sidebarView, ['title' => $title ?? null, 'slot' => $slot])

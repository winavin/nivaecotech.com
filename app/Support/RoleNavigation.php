<?php

namespace App\Support;

use App\Models\Role;
use App\Models\User;

class RoleNavigation
{
    /**
     * Determine if the user with the given active role can access a specific sidebar menu item.
     */
    public static function canAccess(string $item, ?Role $role, User $user): bool
    {
        // Dashboard and Chat are universally accessible
        if (in_array($item, ['dashboard', 'chat'], true)) {
            return true;
        }

        // Super Admin with Super Administrator role (or when no specific role selected for admins) has access to admin items
        $isSuperAdminRole = $role !== null && in_array($role->slug, ['super-administrator', 'super-admin'], true);
        if ($isSuperAdminRole || ($role === null && $user->isAdmin())) {
            return ! in_array($item, ['leads', 'client-businesses', 'emails'], true);
        }

        $slug = $role->slug ?? '';
        $deptSlug = $role?->department->slug ?? '';
        $deptName = strtolower($role?->department->name ?? '');

        $isHR = str_contains($slug, 'human-resource')
            || str_contains($slug, 'hr-')
            || $deptSlug === 'human-resource'
            || str_contains($deptName, 'human resource');

        $isSales = str_contains($slug, 'sales')
            || str_contains($slug, 'account-manager')
            || str_contains($slug, 'business-development')
            || str_contains($slug, 'marketing')
            || $deptSlug === 'sales'
            || $deptSlug === 'marketing'
            || str_contains($deptName, 'sales')
            || str_contains($deptName, 'marketing');

        $isOperations = str_contains($slug, 'operation')
            || str_contains($slug, 'site-')
            || str_contains($slug, 'engineer')
            || str_contains($slug, 'technician')
            || $deptSlug === 'operations'
            || str_contains($deptName, 'operations');

        $isAccounts = str_contains($slug, 'cfo')
            || str_contains($slug, 'financial')
            || str_contains($slug, 'account')
            || str_contains($slug, 'finance')
            || $deptSlug === 'bookkeeping'
            || $deptSlug === 'accounts'
            || str_contains($deptName, 'account')
            || str_contains($deptName, 'bookkeeping');

        $isManagement = str_contains($slug, 'chief-executive')
            || str_contains($slug, 'director')
            || str_contains($slug, 'chief-advisor')
            || str_contains($slug, 'consultant')
            || str_contains($slug, 'trainee')
            || $deptSlug === 'management'
            || str_contains($deptName, 'management');

        return match ($item) {
            'users' => $isHR || $isManagement,
            'user-roles' => $isHR || $isManagement,
            'users.verifications' => $isHR,
            'teams' => $isHR || $isOperations || $isManagement,
            'projects' => $isOperations || $isSales || $isAccounts || $isManagement || true, // Projects is core work item
            'blogs' => true, // All authenticated staff can access blogs
            'emails' => $isSales || $isManagement,
            'leads' => $isSales || $isManagement,
            'client-businesses' => $isSales || $isAccounts || $isManagement,
            'pipelines' => $isOperations || $isSales,
            'products' => $isSales || $isOperations,
            'departments' => $isHR || $isManagement,
            'roles' => $isHR,
            'tree-view' => $isHR || $isManagement,
            'testimonials' => $isSales || $isManagement || $user->isAdmin(),
            default => false,
        };
    }

    /**
     * Determine if any System Settings items are accessible for the active role.
     */
    public static function hasAnySettingsAccess(?Role $role, User $user): bool
    {
        $settingsItems = ['pipelines', 'products', 'departments', 'roles', 'tree-view'];

        foreach ($settingsItems as $item) {
            if (self::canAccess($item, $role, $user)) {
                return true;
            }
        }

        return false;
    }
}

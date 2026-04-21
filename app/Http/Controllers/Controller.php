<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function ensureRole(array $roles): void
    {
        abort_unless(auth()->check() && auth()->user()->hasAnyRole($roles), 403);
    }

    protected function ensureOrganization(int $organizationId): void
    {
        if (auth()->user()->isSuperAdmin()) {
            return;
        }

        abort_if(auth()->user()->organization_id !== $organizationId, 403);
    }
}

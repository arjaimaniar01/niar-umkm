<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use RPillz\LaravelVisitor\Models\VisitorIgnore;
use Illuminate\Auth\Access\HandlesAuthorization;

class VisitorIgnorePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:VisitorIgnore');
    }

    public function view(AuthUser $authUser, VisitorIgnore $visitorIgnore): bool
    {
        return $authUser->can('View:VisitorIgnore');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:VisitorIgnore');
    }

    public function update(AuthUser $authUser, VisitorIgnore $visitorIgnore): bool
    {
        return $authUser->can('Update:VisitorIgnore');
    }

    public function delete(AuthUser $authUser, VisitorIgnore $visitorIgnore): bool
    {
        return $authUser->can('Delete:VisitorIgnore');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:VisitorIgnore');
    }

    public function restore(AuthUser $authUser, VisitorIgnore $visitorIgnore): bool
    {
        return $authUser->can('Restore:VisitorIgnore');
    }

    public function forceDelete(AuthUser $authUser, VisitorIgnore $visitorIgnore): bool
    {
        return $authUser->can('ForceDelete:VisitorIgnore');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:VisitorIgnore');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:VisitorIgnore');
    }

    public function replicate(AuthUser $authUser, VisitorIgnore $visitorIgnore): bool
    {
        return $authUser->can('Replicate:VisitorIgnore');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:VisitorIgnore');
    }

}
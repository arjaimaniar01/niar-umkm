<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Categoryproject;
use Illuminate\Auth\Access\HandlesAuthorization;

class CategoryprojectPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Categoryproject');
    }

    public function view(AuthUser $authUser, Categoryproject $categoryproject): bool
    {
        return $authUser->can('View:Categoryproject');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Categoryproject');
    }

    public function update(AuthUser $authUser, Categoryproject $categoryproject): bool
    {
        return $authUser->can('Update:Categoryproject');
    }

    public function delete(AuthUser $authUser, Categoryproject $categoryproject): bool
    {
        return $authUser->can('Delete:Categoryproject');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Categoryproject');
    }

    public function restore(AuthUser $authUser, Categoryproject $categoryproject): bool
    {
        return $authUser->can('Restore:Categoryproject');
    }

    public function forceDelete(AuthUser $authUser, Categoryproject $categoryproject): bool
    {
        return $authUser->can('ForceDelete:Categoryproject');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Categoryproject');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Categoryproject');
    }

    public function replicate(AuthUser $authUser, Categoryproject $categoryproject): bool
    {
        return $authUser->can('Replicate:Categoryproject');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Categoryproject');
    }

}
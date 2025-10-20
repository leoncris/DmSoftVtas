<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Master;
use Illuminate\Auth\Access\HandlesAuthorization;

class MasterPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Master');
    }

    public function view(AuthUser $authUser, Master $master): bool
    {
        return $authUser->can('View:Master');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Master');
    }

    public function update(AuthUser $authUser, Master $master): bool
    {
        return $authUser->can('Update:Master');
    }

    public function delete(AuthUser $authUser, Master $master): bool
    {
        return $authUser->can('Delete:Master');
    }

    public function restore(AuthUser $authUser, Master $master): bool
    {
        return $authUser->can('Restore:Master');
    }

    public function forceDelete(AuthUser $authUser, Master $master): bool
    {
        return $authUser->can('ForceDelete:Master');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Master');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Master');
    }

    public function replicate(AuthUser $authUser, Master $master): bool
    {
        return $authUser->can('Replicate:Master');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Master');
    }

}
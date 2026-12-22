<?php

namespace App\Policies;

use App\Enums\RequestStatus;
use App\Models\ServiceRequest;
use App\Models\User;

class ServiceRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, ServiceRequest $serviceRequest): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isStaff()) {
            return $serviceRequest->assigned_to === $user->id;
        }

        return $serviceRequest->customer_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->is_active && ($user->isAdmin() || $user->isCustomer());
    }

    public function update(User $user, ServiceRequest $serviceRequest): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isStaff()) {
            return $serviceRequest->assigned_to === $user->id;
        }

        return $serviceRequest->customer_id === $user->id
            && in_array($serviceRequest->status, [RequestStatus::New, RequestStatus::UnderReview], true);
    }

    public function assign(User $user, ServiceRequest $serviceRequest): bool
    {
        return $user->is_active && $user->isAdmin();
    }

    public function updateStatus(User $user, ServiceRequest $serviceRequest): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        return $user->isStaff() && $serviceRequest->assigned_to === $user->id;
    }

    public function reply(User $user, ServiceRequest $serviceRequest): bool
    {
        return $this->view($user, $serviceRequest);
    }

    public function addInternalNote(User $user, ServiceRequest $serviceRequest): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        return $user->isStaff() && $serviceRequest->assigned_to === $user->id;
    }

    public function viewInternalNotes(User $user, ServiceRequest $serviceRequest): bool
    {
        return $this->addInternalNote($user, $serviceRequest);
    }

    public function uploadAttachment(User $user, ServiceRequest $serviceRequest): bool
    {
        return $this->view($user, $serviceRequest);
    }

    public function delete(User $user, ServiceRequest $serviceRequest): bool
    {
        return $user->is_active && $user->isAdmin();
    }
}

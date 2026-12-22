<?php

namespace App\Models;

use App\Enums\RequestPriority;
use App\Enums\RequestStatus;
use Database\Factories\ServiceRequestFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'reference_number',
    'title',
    'description',
    'service_category_id',
    'customer_id',
    'assigned_to',
    'status',
    'priority',
    'due_date',
    'completed_at',
])]
class ServiceRequest extends Model
{
    /** @use HasFactory<ServiceRequestFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => RequestStatus::class,
            'priority' => RequestPriority::class,
            'due_date' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Category this request belongs to.
     *
     * @return BelongsTo<ServiceCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    /**
     * Customer who submitted this request.
     *
     * @return BelongsTo<User, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * Staff member or admin assigned to this request.
     *
     * @return BelongsTo<User, $this>
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Conversation messages (both customer-visible and internal notes).
     *
     * @return HasMany<RequestMessage, $this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(RequestMessage::class)->oldest();
    }

    /**
     * Attachments uploaded for this request.
     *
     * @return HasMany<RequestAttachment, $this>
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(RequestAttachment::class)->latest();
    }

    /**
     * Chronological activity logs for this request.
     *
     * @return HasMany<RequestActivityLog, $this>
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(RequestActivityLog::class)->latest('created_at')->latest('id');
    }

    /**
     * Scope requests visible to a given user based on role.
     *
     * @param  Builder<ServiceRequest>  $query
     * @return Builder<ServiceRequest>
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }

        if ($user->isStaff()) {
            return $query->where('assigned_to', $user->id);
        }

        return $query->where('customer_id', $user->id);
    }

    /**
     * Scope open (non-terminal) requests.
     *
     * @param  Builder<ServiceRequest>  $query
     * @return Builder<ServiceRequest>
     */
    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', RequestStatus::openValues());
    }

    /**
     * Scope overdue open requests.
     *
     * @param  Builder<ServiceRequest>  $query
     * @return Builder<ServiceRequest>
     */
    public function scopeOverdue(Builder $query): Builder
    {
        return $query
            ->open()
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', today());
    }

    public function isOverdue(): bool
    {
        return $this->status->isOpen()
            && $this->due_date !== null
            && $this->due_date->isBefore(today());
    }

    public function isDueSoon(): bool
    {
        return $this->status->isOpen()
            && $this->due_date !== null
            && $this->due_date->isBetween(today(), today()->addDays(2));
    }
}

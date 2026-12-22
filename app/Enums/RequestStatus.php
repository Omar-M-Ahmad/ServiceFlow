<?php

namespace App\Enums;

enum RequestStatus: string
{
    case New = 'new';
    case UnderReview = 'under_review';
    case InProgress = 'in_progress';
    case WaitingForCustomer = 'waiting_for_customer';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::New => 'New',
            self::UnderReview => 'Under Review',
            self::InProgress => 'In Progress',
            self::WaitingForCustomer => 'Waiting for Customer',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
        };
    }

    public function dotColor(): string
    {
        return match ($this) {
            self::New => 'bg-blue-500',
            self::UnderReview => 'bg-amber-500',
            self::InProgress => 'bg-indigo-500',
            self::WaitingForCustomer => 'bg-purple-500',
            self::Completed => 'bg-emerald-500',
            self::Cancelled => 'bg-slate-400',
        };
    }

    public function chartColor(): string
    {
        return match ($this) {
            self::New => '#3b82f6',
            self::UnderReview => '#f59e0b',
            self::InProgress => '#6366f1',
            self::WaitingForCustomer => '#a855f7',
            self::Completed => '#10b981',
            self::Cancelled => '#94a3b8',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::New => 'bg-blue-50 text-blue-700 ring-blue-600/20 dark:bg-blue-500/10 dark:text-blue-300 dark:ring-blue-400/20',
            self::UnderReview => 'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-300 dark:ring-amber-400/20',
            self::InProgress => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20 dark:bg-indigo-500/10 dark:text-indigo-300 dark:ring-indigo-400/20',
            self::WaitingForCustomer => 'bg-purple-50 text-purple-700 ring-purple-600/20 dark:bg-purple-500/10 dark:text-purple-300 dark:ring-purple-400/20',
            self::Completed => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-300 dark:ring-emerald-400/20',
            self::Cancelled => 'bg-slate-100 text-slate-600 ring-slate-500/20 dark:bg-slate-700/40 dark:text-slate-400 dark:ring-slate-500/30',
        };
    }

    public function isOpen(): bool
    {
        return ! $this->isTerminal();
    }

    public function isTerminal(): bool
    {
        return in_array($this, [self::Completed, self::Cancelled], true);
    }

    /**
     * @return list<string>
     */
    public static function openValues(): array
    {
        return [
            self::New->value,
            self::UnderReview->value,
            self::InProgress->value,
            self::WaitingForCustomer->value,
        ];
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}

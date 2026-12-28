<?php
namespace App\Enums;

enum PaymentGateway: string
{
    case PENDING = 'pending';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case DRAFT = 'draft';
    case CANCELLED = 'cancelled';
    case COMPLETED = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'pending',
            self::APPROVED => 'approved',
            self::REJECTED => 'rejected',
            self::DRAFT => 'draft',
            self::CANCELLED => 'cancelled',
            self::COMPLETED => 'completed',
        };
    }
}

enum QuoteStatus: string
{
    case PENDING = 'PENDING';
    case APPROVED = 'APPROVED';
    case REJECTED = 'REJECTED';
}
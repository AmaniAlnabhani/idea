<?php

namespace App;

enum IdeaStatus: string
{
    case PENDING = 'pending';
    case    INPROGRESS = 'in_progress';
    case COMPLETE = 'completed';
    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::INPROGRESS => 'In Progress',
            self::COMPLETE => 'Completed',
        };
    }
}

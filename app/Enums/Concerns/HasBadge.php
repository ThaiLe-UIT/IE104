<?php

namespace App\Enums\Concerns;

trait HasBadge
{
    /** Class badge Bootstrap tương ứng màu Filament. */
    public function badgeClass(): string
    {
        return 'text-bg-'.($this->getColor() === 'gray' ? 'secondary' : $this->getColor());
    }
}

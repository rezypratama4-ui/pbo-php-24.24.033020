<?php

declare(strict_types=1);

namespace App\Traits;

use DateTimeImmutable;

trait Timestampable
{
    public DateTimeImmutable $createdAt;
    public ?DateTimeImmutable $updatedAt = null;

    public function initTimestamps(): void
    {
        $now = new DateTimeImmutable();
        $this->createdAt = $now;
        $this->updatedAt = $now;
    }

    public function touch(): void
    {
        $this->updatedAt = new DateTimeImmutable();
    }
}
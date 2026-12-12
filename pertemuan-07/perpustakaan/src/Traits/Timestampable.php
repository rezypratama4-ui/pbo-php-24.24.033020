<?php

namespace App\Traits;

trait Timestampable
{
    public ?string $createdAt = null;
    public ?string $updatedAt = null;

    public function touch(): void
    {
        $now = (string) date('Y-m-d H:i:s');

        if ($this->createdAt === null) {
            $this->createdAt = $now;
        }

        $this->updatedAt = $now;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }
}
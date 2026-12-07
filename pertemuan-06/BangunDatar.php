<?php

declare(strict_types=1);

abstract class BangunDatar
{
    abstract public function luas(): float;

    abstract public function keliling(): float;

    public function ringkasan(): string
    {
        $luasFmt = number_format($this->luas(), 2, ',', '.');
        $kelilingFmt = number_format($this->keliling(), 2, ',', '.');

        return static::class . " | Luas: {$luasFmt} | Keliling: {$kelilingFmt}";
    }
}
<?php
// Name: Jessica Makafui Botsoe
// Student ID: 22449359

declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return sprintf('Generated on %s', $date);
    }
}


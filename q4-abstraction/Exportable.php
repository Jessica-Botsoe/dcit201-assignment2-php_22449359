<?php


declare(strict_types=1);

interface Exportable
{
    /**
     * @param list<array<string, scalar|null>> $rows
     */
    public function export(array $rows): string;

    public function getFileExtension(): string;
}


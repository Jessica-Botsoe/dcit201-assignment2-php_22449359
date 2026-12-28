<?php
// Name: Jessica Makafui Botsoe
// Student ID: 22449359

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $safeBasename = basename($basename);
    if ($safeBasename === '' || $safeBasename === '.' || $safeBasename === '..') {
        throw new InvalidArgumentException('Invalid report basename.');
    }

    $outputDir = __DIR__ . '/output';
    if (!is_dir($outputDir) && !mkdir($outputDir, 0775, true) && !is_dir($outputDir)) {
        throw new RuntimeException('Failed to create output directory.');
    }

    $extension = ltrim($e->getFileExtension(), '.');
    $filePath = $outputDir . DIRECTORY_SEPARATOR . $safeBasename . '.' . $extension;
    $content = $e->export($rows);

    if (file_put_contents($filePath, $content) === false) {
        throw new RuntimeException("Failed to write report to {$filePath}");
    }

    return $filePath;
}


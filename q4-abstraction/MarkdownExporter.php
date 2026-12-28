<?php
// Name: Jessica Makafui Botsoe
// Student ID: 22449359

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $escapedCols = array_map(
            static fn(string $col): string => self::escapeCell($col),
            $columns
        );
        $headerLine = '| ' . implode(' | ', $escapedCols) . ' |';
        $separatorLine = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return sprintf('# %s%s%s%s%s', $this->title, PHP_EOL . PHP_EOL, $headerLine, PHP_EOL, $separatorLine);
    }

    protected function formatRow(array $row): string
    {
        $cells = array_map(
            static fn(mixed $value): string => self::escapeCell($value === null ? '' : (string)$value),
            array_values($row)
        );

        return '| ' . implode(' | ', $cells) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return PHP_EOL . sprintf('_%s_', parent::formatFooter($count));
    }

    private static function escapeCell(string $value): string
    {
        return str_replace('|', '\|', $value);
    }
}


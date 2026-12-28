<?php


declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return $this->encodeCsvRow($columns);
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            static fn(mixed $value): string => $value === null ? '' : (string)$value,
            array_values($row)
        );

        return $this->encodeCsvRow($values);
    }

    protected function formatFooter(int $count): string
    {
        return $this->encodeCsvRow([
            sprintf('Total records: %d', $count),
            $this->stamp($this->date),
        ]);
    }

    /**
     * @param list<string> $fields
     */
    private function encodeCsvRow(array $fields): string
    {
        $stream = fopen('php://temp', 'r+');
        if ($stream === false) {
            throw new RuntimeException('Unable to open temporary memory stream for CSV export.');
        }

        fputcsv($stream, $fields, ',', '"', '\\');
        rewind($stream);
        $line = stream_get_contents($stream);
        fclose($stream);

        if ($line === false) {
            throw new RuntimeException('Unable to read CSV export line.');
        }

        return rtrim($line, "\r\n");
    }
}


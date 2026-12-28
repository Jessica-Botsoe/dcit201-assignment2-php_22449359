<?php


declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected readonly string $title,
        protected readonly string $date,
    )
    {
        if (trim($this->title) === '') {
            throw new InvalidArgumentException('Report title cannot be empty.');
        }

        if (trim($this->date) === '') {
            throw new InvalidArgumentException('Report date cannot be empty.');
        }
    }

    /**
     * @param list<string> $columns
     */
    abstract protected function formatHeader(array $columns): string;

    /**
     * @param array<string, scalar|null> $row
     */
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return sprintf('Records: %d | %s', $count, $this->stamp($this->date));
    }

    /**
     * Template Method: enforces the export pipeline while subclasses supply formatting.
     *
     * @param list<array<string, scalar|null>> $rows
     */
    final public function export(array $rows): string
    {
        if ($rows === []) {
            return $this->formatFooter(0) . PHP_EOL;
        }

        $columns = array_keys($rows[0]);
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode(PHP_EOL, $lines) . PHP_EOL;
    }
}


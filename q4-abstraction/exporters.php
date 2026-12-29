<?php
// Name: Hafiz Alhassan | Student ID: 22461566 | Question 4
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date)
    {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "$count records. " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $lines = [];
        if (count($rows) > 0) {
            // array_key_first gives the position of the first row
            $lines[] = $this->formatHeader(array_keys($rows[array_key_first($rows)]));
        }
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));

        return implode(PHP_EOL, $lines) . PHP_EOL;
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', $row);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $divider = str_repeat('| --- ', count($columns)) . '|';

        return "# {$this->title}" . PHP_EOL . PHP_EOL
            . $this->formatRow($columns) . PHP_EOL
            . $divider;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        // A blank line ends the table
        return PHP_EOL . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir('output')) {
        mkdir('output');
    }
    $path = "output/$basename." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));

    return $path;
}

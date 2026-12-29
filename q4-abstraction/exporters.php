<?php
// Name: Agbley Dennis Kwaku
// Student ID: 22453196
// Question 4: Abstraction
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
        return "Records: $count. {$this->stamp($this->date)}";
    }

    final public function export(array $rows): string
    {
        $columns = $rows === [] ? [] : array_keys(reset($rows));
        $lines = [$this->formatHeader($columns)];
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", array_filter($lines, fn (string $line): bool => $line !== '')) . "\n";
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        // Quote any value that would otherwise break the columns.
        $values = array_map(function ($value): string {
            $value = (string) $value;
            return strpbrk($value, ",\"\r\n") === false
                ? $value
                : '"' . str_replace('"', '""', $value) . '"';
        }, $row);

        return implode(',', $values);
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
        $heading = "# {$this->title}\n";
        if ($columns === []) {
            return $heading;
        }
        $divider = array_fill(0, count($columns), '---');

        return $heading . "\n" . $this->formatRow($columns) . "\n" . $this->formatRow($divider);
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(fn ($v): string => str_replace('|', '\|', (string) $v), $row);

        return '| ' . implode(' | ', $values) . ' |';
    }

    // The blank line stops the footer being read as part of the table.
    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir('output') && !mkdir('output')) {
        throw new RuntimeException('Could not create the output folder.');
    }
    $path = "output/$basename.{$e->getFileExtension()}";
    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException("Could not save $path.");
    }

    return $path;
}

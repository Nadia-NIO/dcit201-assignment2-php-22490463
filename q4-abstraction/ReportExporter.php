<?php
declare(strict_types=1);

// Name:Ibrahim Nadia Olabimpe
// Student ID: 22490463
// Question: 4 - Abstraction

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Total Records: " . $count
            . "\n" . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $output = "";

        if (count($rows) > 0) {
            $columns = array_keys($rows[0]);

            $output .= $this->formatHeader($columns) . "\n";

            foreach ($rows as $row) {
                $output .= $this->formatRow($row) . "\n";
            }
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}

<?php
declare(strict_types=1);

// Name:Ibrahim Nadia Olabimpe
// Student ID: 22490463
// Question: 4 - Abstraction

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . "\n\n";

        $header .= "| " . implode(" | ", $columns) . " |\n";

        $separators = [];

        foreach ($columns as $column) {
            $separators[] = "---";
        }

        $header .= "| " . implode(" | ", $separators) . " |";

        return $header;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}

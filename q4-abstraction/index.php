<?php
declare(strict_types=1);

// Name:Ibrahim Nadia Olabimpe
// Student ID: 22490463
// Question: 4 - Abstraction

require_once "Exportable.php";
require_once "Timestampable.php";
require_once "ReportExporter.php";
require_once "CsvExporter.php";
require_once "MarkdownExporter.php";

function saveReport(
    Exportable $exporter,
    array $rows,
    string $basename
): string {
    $folder = __DIR__ . "/output";

    if (!is_dir($folder)) {
        mkdir($folder);
    }

    $filePath = $folder . "/" . $basename
        . "." . $exporter->getFileExtension();

    file_put_contents($filePath, $exporter->export($rows));

    return $filePath;
}

echo "===== CAMPUS SHOP REPORT EXPORTER =====\n\n";

$rows = [
    ["Product" => "Jasmine Rice", "Price" => 120.00, "Quantity" => 5],
    ["Product" => "Powdered Milk", "Price" => 85.00, "Quantity" => 3],
    ["Product" => "Samsung Phone", "Price" => 4500.00, "Quantity" => 2]
];

$csvExporter = new CsvExporter(
    "Campus Shop Report",
    "2026-12-28"
);

$markdownExporter = new MarkdownExporter(
    "Campus Shop Report",
    "2026-12-28"
);

echo "===== CSV REPORT =====\n";
echo $csvExporter->export($rows) . "\n\n";

echo "===== MARKDOWN REPORT =====\n";
echo $markdownExporter->export($rows) . "\n\n";

echo "===== SAVING REPORTS =====\n";

$csvFile = saveReport($csvExporter, $rows, "campus-report");
$markdownFile = saveReport($markdownExporter, $rows, "campus-report");

echo "CSV report saved: q4-abstraction/output/campus-report.csv\n";
echo "Markdown report saved: q4-abstraction/output/campus-report.md\n";

echo "\n===== TESTING ABSTRACTION =====\n";

try {
    $report = new ReportExporter("Test Report", "2026-12-28");
} catch (Error $e) {
    echo "Abstract class cannot be instantiated directly.\n";
}

echo "\n===== TESTING COMPLETE =====\n";

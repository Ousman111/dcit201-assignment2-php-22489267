<?php
declare(strict_types=1);

// Name: Ousmane Yakubu Sy
// Student ID: 22489267
// Question 4: Abstraction

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

echo "===== REPORT EXPORTER TEST =====\n\n";

// Sample report data containing three records.
$rows = [
    [
        "Name" => "Ousmane",
        "Course" => "DCIT 201",
        "Score" => 85,
    ],
    [
        "Name" => "Mary",
        "Course" => "DCIT 202",
        "Score" => 78,
    ],
    [
        "Name" => "John",
        "Course" => "DCIT 203",
        "Score" => 90,
    ],
];

// Create CSV and Markdown exporters.
$csvExporter = new CsvExporter("Student Academic Report", "2026-12-21");

$markdownExporter = new MarkdownExporter(
    "Student Academic Report",
    "2026-12-21"
);

// Generate and display CSV report.
echo "CSV REPORT:\n";
echo $csvExporter->export($rows) . "\n";

// Generate and display Markdown report.
echo "MARKDOWN REPORT:\n";
echo $markdownExporter->export($rows) . "\n";

// Save both reports.
echo "SAVING REPORTS:\n";

$csvPath = saveReport($csvExporter, $rows, "student_report");

$markdownPath = saveReport(
    $markdownExporter,
    $rows,
    "student_report"
);

echo "CSV saved to: " . $csvPath . "\n";
echo "Markdown saved to: " . $markdownPath . "\n\n";

// Test that the abstract class cannot be instantiated.
echo "TESTING ABSTRACT CLASS:\n";

try {
    $report = new ReportExporter("Test Report", "2026-12-21");
} catch (Error $error) {
    echo "Rejected: " . $error->getMessage() . "\n";
}

echo "\n===== END OF TEST =====\n";
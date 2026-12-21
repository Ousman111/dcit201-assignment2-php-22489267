<?php
declare(strict_types=1);

// Name: Ousmane Yakubu Sy
// Student ID: 22489267
// Question 4: Abstraction

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $output = "# " . $this->title . "\n\n";

        $output .= "| " . implode(" | ", $columns) . " |\n";

        $output .= "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |\n";

        return $output;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_map('strval', $row)) . " |\n";
    }

    protected function formatFooter(int $count): string
    {
        return "\nRecords: " . $count . "\n"
            . $this->stamp($this->date) . "\n";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}
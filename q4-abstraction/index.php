<?php
declare(strict_types=1);

// Name: NANA YAA BOADIWAA ATAKORA | Student ID: 22444092 | Question 4

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDir = __DIR__ . '/output';
    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0777, true);
    }

    $content = $e->export($rows);
    $ext = $e->getFileExtension();
    $relativePath = "output/{$basename}.{$ext}";
    $fPath = "{$outputDir}/{$basename}.{$ext}";

    file_put_contents($fPath, $content);

    return $relativePath;
}

$labScores = [
    ["Student ID" => "22444092", "Name" => "Nana Yaa Atakora", "Score" => 88.5, "Grade" => "A"],
    ["Student ID" => "22451018", "Name" => "Nhyira Osei", "Score" => 50.0, "Grade" => "D"],
    ["Student ID" => "22463304", "Name" => "Kwame Mensah", "Score" => 68.5, "Grade" => "C+"],
    ["Student ID" => "22470912", "Name" => "Sofia Appiah", "Score" => 90.0, "Grade" => "A"]
];

$csvExporter = new CsvExporter("DCIT 201 Exams Scores", "2027-12-29");
$mdExporter = new MarkdownExporter("DCIT 201 Lab Scores", "2027-01-27");

echo "--- CSV Export ---\n";
echo $csvExporter->export($labScores) . "\n\n";
$csvFile = saveReport($csvExporter, $labScores, "dcit201_scores");
echo "Saved CSV to: {$csvFile}\n\n";

echo "--- Markdown Export ---\n";
echo $mdExporter->export($labScores) . "\n\n";
$mdFile = saveReport($mdExporter, $labScores, "dcit201_scores");
echo "Saved Markdown to: {$mdFile}\n\n";

echo "--- Testing Abstract Class Instantiation ---\n";
try {
    $report = new ReportExporter("Test Report", "2026-12-29");
} catch (Error $e) {
    echo "Abstract class error caught: " . $e->getMessage() . "\n";
}

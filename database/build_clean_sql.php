<?php

declare(strict_types=1);

$source = __DIR__ . '/dulieu.sql';
$target = __DIR__ . '/dulieu_clean.sql';

if (!is_file($source)) {
    fwrite(STDERR, "Missing source file: {$source}\n");
    exit(1);
}

$sql = file_get_contents($source);
if ($sql === false) {
    fwrite(STDERR, "Unable to read source file.\n");
    exit(1);
}

function looksBroken(string $value): bool
{
    $markers = ['Ã', 'Ä', 'Â', 'Æ', 'á»', 'áº', 'chá»', 'Quáº', 'Ná»', 'Tráº', 'Thá»', 'CÃ²n', 'Háº¿t'];
    foreach ($markers as $marker) {
        if (str_contains($value, $marker)) {
            return true;
        }
    }

    return false;
}

function weirdScore(string $value): int
{
    $markers = ['Ã', 'Ä', 'Â', 'Æ', 'á»', 'áº', '�'];
    $score = 0;

    foreach ($markers as $marker) {
        $score += substr_count($value, $marker);
    }

    return $score;
}

function repairMojibake(string $value): string
{
    if (!looksBroken($value)) {
        return $value;
    }

    $candidate = @iconv('UTF-8', 'Windows-1252//IGNORE', $value);
    if ($candidate === false || $candidate === '') {
        return $value;
    }

    if (!mb_check_encoding($candidate, 'UTF-8')) {
        return $value;
    }

    return weirdScore($candidate) < weirdScore($value) ? $candidate : $value;
}

$cleanSql = preg_replace_callback(
    "/'((?:''|[^'])*)'/u",
    static function (array $matches): string {
        $literal = str_replace("''", "'", $matches[1]);
        $fixed = repairMojibake($literal);
        return "'" . str_replace("'", "''", $fixed) . "'";
    },
    $sql
);

if ($cleanSql === null) {
    fwrite(STDERR, "Failed to process SQL.\n");
    exit(1);
}

$prefix = "SET NAMES utf8mb4;\n\n";
if (!str_starts_with($cleanSql, 'SET NAMES utf8mb4;')) {
    $cleanSql = $prefix . $cleanSql;
}

if (file_put_contents($target, $cleanSql) === false) {
    fwrite(STDERR, "Unable to write target file.\n");
    exit(1);
}

fwrite(STDOUT, "Created: {$target}\n");

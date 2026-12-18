<?php

namespace App;

class Csv
{
    public static function download($name, $headers, $rows)
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $headers, ';', '"', '');
            foreach ($rows as $row) {
                $fields = array_map(fn ($v) => preg_match('/^[=+@\\-\\t\\r]/', (string) $v) ? "'".$v : $v, $row);
                fputcsv($out, $fields, ';', '"', '');
            }
            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=utf-8']);
    }
}

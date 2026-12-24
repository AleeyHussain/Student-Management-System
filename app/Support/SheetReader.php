<?php

namespace App\Support;

// Reads the first sheet of .xlsx, or a .csv, with no extra packages
class SheetReader
{
    // Returns rows keyed by the header line: [['name' => 'Ali', 'mobile' => '...'], ...]
    public static function read(string $path, string $extension): array
    {
        $rows = strtolower($extension) === 'xlsx' ? self::xlsx($path) : array_map(fn ($line) => str_getcsv($line, ',', '"', ''), file($path, FILE_IGNORE_NEW_LINES));
        if (!$rows) {
            return [];
        }

        $head = array_map(fn ($h) => str_replace(' ', '_', strtolower(trim((string) $h, " \t\xEF\xBB\xBF"))), array_shift($rows));
        $out = [];
        foreach ($rows as $row) {
            $item = [];
            foreach ($head as $i => $key) {
                $item[$key] = trim((string) ($row[$i] ?? ''));
            }
            if (implode('', $item) !== '') {
                $out[] = $item;
            }
        }

        return $out;
    }

    private static function xlsx(string $path): array
    {
        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) {
            return [];
        }
        $load = function (string $name) use ($zip) {
            $xml = $zip->getFromName($name, 5_000_000); // size cap against zip bombs
            return $xml ? simplexml_load_string($xml) : null;
        };

        $shared = [];
        foreach ($load('xl/sharedStrings.xml')?->si ?? [] as $si) {
            $text = (string) $si->t;
            foreach ($si->r as $run) {
                $text .= (string) $run->t;
            }
            $shared[] = $text;
        }

        $rows = [];
        foreach ($load('xl/worksheets/sheet1.xml')?->sheetData->row ?? [] as $row) {
            $cells = [];
            foreach ($row->c as $c) {
                // "C7" -> column 2, so empty cells don't shift the data
                $col = 0;
                foreach (str_split(preg_replace('/\d/', '', (string) $c['r'])) as $letter) {
                    $col = $col * 26 + ord($letter) - 64;
                }
                $cells[$col - 1] = match ((string) $c['t']) {
                    's' => $shared[(int) $c->v] ?? '',
                    'inlineStr' => (string) $c->is->t,
                    default => (string) $c->v,
                };
            }
            $rows[] = $cells;
        }
        $zip->close();

        return $rows;
    }

    // Excel stores dates as day numbers
    public static function date(string $value): ?string
    {
        if (is_numeric($value)) {
            return gmdate('Y-m-d', ((int) $value - 25569) * 86400);
        }
        $time = strtotime($value);

        return $time ? date('Y-m-d', $time) : null;
    }

    // Excel drops the leading zero of 03xx numbers
    public static function mobile(string $value): string
    {
        $digits = preg_replace('/[^\d+]/', '', $value);

        return preg_match('/^3\d{9}$/', $digits) ? '0' . $digits : $digits;
    }
}

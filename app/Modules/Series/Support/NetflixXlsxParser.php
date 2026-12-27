<?php

declare(strict_types=1);

namespace App\Modules\Series\Support;

use RuntimeException;
use ZipArchive;

final class NetflixXlsxParser
{
    /**
     * Parse a Netflix viewing history XLSX file.
     * Netflix exports all data in column A, with each cell containing a CSV line: "Title,Date"
     *
     * @return list<array{title: string, date: string}>
     */
    public function parse(string $path): array
    {
        $zip = new ZipArchive;

        if ($zip->open($path) !== true) {
            throw new RuntimeException('Cannot open xlsx file.');
        }

        $sharedStrings = $this->readSharedStrings($zip);
        $columnA = $this->readColumnA($zip, $sharedStrings);
        $zip->close();

        // Row 0: generic "Column1, Column2..." header — skip
        // Row 1: "Title,Date" header — skip
        $rows = [];
        foreach (array_slice($columnA, 2) as $cell) {
            if (trim($cell) === '') {
                continue;
            }

            $parts = str_getcsv($cell);

            if (count($parts) < 2) {
                continue;
            }

            $rows[] = [
                'title' => trim($parts[0]),
                'date' => trim($parts[1]),
            ];
        }

        return $rows;
    }

    /** @return list<string> */
    private function readSharedStrings(ZipArchive $zip): array
    {
        $content = $zip->getFromName('xl/sharedStrings.xml');

        if ($content === false) {
            return [];
        }

        $xml = new \SimpleXMLElement($content);
        $strings = [];

        foreach ($xml->si as $si) {
            // Rich text: multiple <r><t> elements
            $text = '';
            foreach ($si->r as $r) {
                $text .= (string) $r->t;
            }
            // Simple text: single <t>
            if ($text === '') {
                $text = (string) $si->t;
            }
            $strings[] = $text;
        }

        return $strings;
    }

    /**
     * @param  list<string>  $sharedStrings
     * @return list<string>
     */
    private function readColumnA(ZipArchive $zip, array $sharedStrings): array
    {
        $content = $zip->getFromName('xl/worksheets/sheet1.xml');

        if ($content === false) {
            return [];
        }

        $xml = new \SimpleXMLElement($content);
        $values = [];

        foreach ($xml->sheetData->row as $row) {
            $found = false;
            foreach ($row->c as $cell) {
                $ref = (string) $cell['r'];

                if (! str_starts_with($ref, 'A')) {
                    continue;
                }

                $type = (string) $cell['t'];
                $value = '';

                if ($type === 's') {
                    $value = $sharedStrings[(int) (string) $cell->v] ?? '';
                } elseif ($type === 'inlineStr') {
                    $value = (string) $cell->is->t;
                } else {
                    $value = (string) $cell->v;
                }

                $values[] = $value;
                $found = true;
                break;
            }

            if (! $found) {
                $values[] = '';
            }
        }

        return $values;
    }
}

<?php

namespace App\Support;

/** Small dependency-free OOXML writer for report workbooks. All text is written as inline strings. */
class SimpleXlsx
{
    public function download(string $filename, string $title, array $metadata, array $headers, array $rows, array $numericColumns = []): \Symfony\Component\HttpFoundation\Response
    {
        $tableHeaderRow = count($metadata) + 3;
        $sheetRows = [];
        $sheetRows[] = [$title, 'title'];
        foreach ($metadata as [$label, $value]) $sheetRows[] = [$label.': '.$value, 'metadata'];
        $sheetRows[] = ['', 'blank'];
        $sheetRows[] = [$headers, 'header'];
        foreach ($rows as $row) $sheetRows[] = [$row, 'data'];

        $xmlRows = '';
        foreach ($sheetRows as $index => [$values, $kind]) {
            $rowNumber = $index + 1;
            if ($kind === 'blank') { $xmlRows .= '<row r="'.$rowNumber.'"/>'; continue; }
            if ($kind === 'title' || $kind === 'metadata') $values = [$values];
            $cells = '';
            foreach (array_values($values) as $columnIndex => $value) {
                $reference = $this->columnName($columnIndex + 1).$rowNumber;
                $style = $kind === 'title' ? 1 : ($kind === 'header' ? 2 : 0);
                if ($kind === 'data' && in_array($columnIndex, $numericColumns, true) && is_numeric($value)) {
                    $cells .= '<c r="'.$reference.'" s="3"><v>'.(string) (0 + $value).'</v></c>';
                } else {
                    $text = htmlspecialchars((string) ($value ?? ''), ENT_XML1 | ENT_QUOTES, 'UTF-8');
                    $cells .= '<c r="'.$reference.'" s="'.$style.'" t="inlineStr"><is><t xml:space="preserve">'.$text.'</t></is></c>';
                }
            }
            $xmlRows .= '<row r="'.$rowNumber.'">'.$cells.'</row>';
        }

        $lastColumn = $this->columnName(count($headers));
        $lastRow = count($sheetRows);
        $widths = '';
        foreach (range(1, count($headers)) as $column) {
            $width = $column === 1 ? 30 : (in_array($column, [2, 3], true) ? 24 : 18);
            $widths .= '<col min="'.$column.'" max="'.$column.'" width="'.$width.'" customWidth="1"/>';
        }
        $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheetViews><sheetView workbookViewId="0"><pane ySplit="'.($tableHeaderRow - 1).'" topLeftCell="A'.$tableHeaderRow.'" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            .'<cols>'.$widths.'</cols><sheetData>'.$xmlRows.'</sheetData><autoFilter ref="A'.$tableHeaderRow.':'.$lastColumn.$lastRow.'"/></worksheet>';

        $files = [
            '[Content_Types].xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>',
            '_rels/.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>',
            'xl/workbook.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Informe" sheetId="1" r:id="rId1"/></sheets></workbook>',
            'xl/_rels/workbook.xml.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>',
            'xl/styles.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><numFmts count="1"><numFmt numFmtId="164" formatCode="#,##0.###"/></numFmts><fonts count="3"><font><sz val="11"/><name val="Calibri"/></font><font><b/><color rgb="FFFFFFFF"/><sz val="16"/><name val="Calibri"/></font><font><b/><color rgb="FFFFFFFF"/><sz val="11"/><name val="Calibri"/></font></fonts><fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill><fill><patternFill patternType="solid"><fgColor rgb="FF172554"/><bgColor indexed="64"/></patternFill></fill></fills><borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="4"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0"/><xf numFmtId="0" fontId="2" fillId="2" borderId="0" xfId="0"/><xf numFmtId="164" fontId="0" fillId="0" borderId="0" xfId="0"/></cellXfs></styleSheet>',
            'xl/worksheets/sheet1.xml' => $sheet,
        ];

        $body = '';
        $central = '';
        $offset = 0;
        foreach ($files as $name => $contents) {
            $compressed = gzdeflate($contents, 6);
            $crc = crc32($contents);
            $nameLength = strlen($name);
            $local = pack('VvvvvvVVVvv', 0x04034b50, 20, 0, 8, 0, 33, $crc, strlen($compressed), strlen($contents), $nameLength, 0).$name.$compressed;
            $body .= $local;
            $central .= pack('VvvvvvvVVVvvvvvVV', 0x02014b50, 20, 20, 0, 8, 0, 33, $crc, strlen($compressed), strlen($contents), $nameLength, 0, 0, 0, 0, 0, $offset).$name;
            $offset += strlen($local);
        }
        $zip = $body.$central.pack('VvvvvVVv', 0x06054b50, 0, 0, count($files), count($files), strlen($central), strlen($body), 0);

        return response($zip, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Content-Length' => (string) strlen($zip),
        ]);
    }

    private function columnName(int $number): string
    {
        $name = '';
        while ($number > 0) { $remainder = ($number - 1) % 26; $name = chr(65 + $remainder).$name; $number = intdiv($number - 1, 26); }
        return $name;
    }
}

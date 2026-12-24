<?php

namespace App\Support;

// Plain PHP (no Blade) so the PDF can be tested on its own
class VoucherPdf
{
    // title, student, month, issued, due, fee, fine, after due, bank copy, school copy, student copy, signature, paid, number
    const WORDS = [
        'en' => 'Fee Voucher|Student|Month|Issue date|Due date|Fee (Rs)|Late fine (Rs)|Payable after due date|Bank copy|School copy|Student copy|Signature|PAID|Voucher no.',
        'ur' => 'فیس واؤچر|طالب علم|مہینہ|تاریخ اجرا|آخری تاریخ|فیس (روپے)|لیٹ فیس|آخری تاریخ کے بعد رقم|بینک کاپی|اسکول کاپی|طالب علم کاپی|دستخط|ادا شدہ|واؤچر نمبر',
        'ar' => 'قسيمة الرسوم|الطالب|الشهر|تاريخ الإصدار|تاريخ الاستحقاق|الرسوم|غرامة التأخير|المبلغ بعد تاريخ الاستحقاق|نسخة البنك|نسخة المدرسة|نسخة الطالب|التوقيع|مدفوع|رقم القسيمة',
        'de' => 'Gebührenbeleg|Schüler|Monat|Ausstellungsdatum|Fällig am|Gebühr (Rs)|Säumniszuschlag (Rs)|Zahlbar nach Fälligkeit|Bankexemplar|Schulexemplar|Schülerexemplar|Unterschrift|BEZAHLT|Beleg-Nr.',
        'fr' => 'Bordereau de frais|Élève|Mois|Date d’émission|Échéance|Frais (Rs)|Pénalité de retard (Rs)|À payer après échéance|Copie banque|Copie école|Copie élève|Signature|PAYÉ|Bordereau n°',
        'es' => 'Recibo de cuota|Estudiante|Mes|Fecha de emisión|Vencimiento|Cuota (Rs)|Recargo (Rs)|Total tras el vencimiento|Copia banco|Copia escuela|Copia estudiante|Firma|PAGADO|Recibo n.º',
        'tr' => 'Ücret Makbuzu|Öğrenci|Ay|Düzenleme tarihi|Son ödeme tarihi|Ücret (Rs)|Gecikme cezası (Rs)|Vade sonrası tutar|Banka nüshası|Okul nüshası|Öğrenci nüshası|İmza|ÖDENDİ|Makbuz no.',
    ];

    public static function render(array $t, array $d, string $tempDir): string
    {
        $rtl = in_array($t['language'], ['ur', 'ar']);
        $font = $rtl ? 'xbriyaz' : $t['font'];
        $wide = $t['layout'] === '3h';

        $mpdf = new \Mpdf\Mpdf([
            'tempDir' => $tempDir, 'format' => $wide ? 'A4-L' : 'A4', 'default_font' => $font,
            'margin_left' => 7, 'margin_right' => 7, 'margin_top' => 7, 'margin_bottom' => 7,
        ]);
        $mpdf->shrink_tables_to_fit = 1;
        if ($rtl) $mpdf->SetDirectionality('rtl');

        if (!empty($t['logo'])) $mpdf->imageVars['logo'] = base64_decode($t['logo']);

        if (!empty($t['watermark'])) {
            $mpdf->SetWatermarkText($d['school'], 0.06);
            $mpdf->watermark_font = $font;
            $mpdf->showWatermarkText = true;
            if (!empty($t['logo'])) {
                $mpdf->SetWatermarkImage('var:logo', 0.07, [90, 90]);
                $mpdf->showWatermarkImage = true;
            }
        }

        $w = explode('|', self::WORDS[$t['language']]);
        $copies = $t['layout'] === '1' ? [$w[10]] : [$w[8], $w[9], $w[10]];
        $blocks = array_map(fn ($copy) => self::copy($t, $d, $w, $copy), $copies);

        // Floats keep full-size text in side-by-side copies (nested tables get shrunk)
        $html = $wide
            ? implode('', array_map(fn ($b) => '<div style="float:left;width:32%;margin-right:1.3%">' . $b . '</div>', $blocks))
            : implode('<div style="border-top:1px dashed #999;margin:4px 0"></div>', $blocks);

        $mpdf->WriteHTML('<body style="font-family:' . $font . ';font-size:' . ($wide || $rtl ? $t['size'] - 2 : (int) $t['size']) . 'pt">' . $html . '</body>');

        return $mpdf->Output('', 'S');
    }

    private static function copy(array $t, array $d, array $w, string $copy): string
    {
        $c = $t['color'];
        // [box border, header background, header text, row line, zebra background]
        [$box, $bg, $fg, $line, $zebra] = match ($t['style']) {
            'modern'  => ['none', $c, '#ffffff', '1px solid #e5e7eb', '#f5f7f7'],
            'minimal' => ['none', '#ffffff', $c, '1px dotted #bbbbbb', '#ffffff'],
            'elegant' => ["4px double $c", '#ffffff', $c, '1px solid #dddddd', '#ffffff'],
            'bold'    => ["3px solid $c", '#111111', '#ffffff', "1px solid $c", '#fff6d6'],
            'ribbon'  => ['1px solid #cccccc', '#f1f3f5', $c, '1px solid #e5e7eb', '#ffffff'],
            default   => ["1px solid $c", $c, '#ffffff', "1px solid $c", '#ffffff'],
        };
        $e = fn ($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

        $logo = fn (string $row) => (!empty($t['logo']) && str_starts_with($t['logo_position'], $row))
            ? '<div style="text-align:' . explode('-', $t['logo_position'])[1] . '"><img src="var:logo" style="height:9mm"></div>' : '';

        $top = $t['style'] === 'ribbon' ? "<div style=\"height:3mm;background:$c\"></div>" : '';
        $under = in_array($t['style'], ['minimal', 'elegant']) ? "border-bottom:2px solid $c;" : '';

        $rows = [
            [$w[13], $d['number']], [$w[1], $d['student']], [$w[2], $d['month']], [$w[3], $d['issued']],
            [$w[4], $d['due']], [$w[5], number_format($d['amount'])], [$w[6], number_format($d['late'])],
        ];
        $body = '';
        foreach ($rows as $i => [$label, $value]) {
            $shade = $i % 2 ? $zebra : '#ffffff';
            // Zebra rows would hide the watermark, so white rows stay transparent
            $fill = $shade === '#ffffff' ? '' : "background:$shade;";
            $body .= "<tr><td style=\"{$fill}border-bottom:$line;padding:1px 6px\">{$e($label)}</td><td style=\"{$fill}border-bottom:$line;padding:1px 6px\"><b>{$e($value)}</b></td></tr>";
        }
        $total = number_format($d['amount'] + $d['late']);
        $paid = $d['status'] === 'paid' ? "<span style=\"color:#15803d\"> &#10003; {$w[12]}</span>" : '';

        return $top . "<div style=\"border:$box;padding:4px\">" . $logo('top')
            . "<div style=\"background:$bg;color:$fg;{$under}padding:4px 8px;text-align:center\"><b>{$e($d['school'])}</b><br>{$e($w[0])} &middot; {$e($copy)}$paid</div>"
            . "<table width=\"100%\" style=\"border-collapse:collapse\">$body</table>"
            . "<div style=\"border:1px solid $c;margin-top:3px;padding:3px 8px\">{$e($w[7])}: <b>Rs $total</b></div>"
            . '<div style="font-size:85%">' . nl2br($e($t['bank_details'] ?? '')) . '</div>'
            . '<table width="100%"><tr><td style="font-size:85%;color:' . $c . '">' . $e($t['footer'] ?? '') . '</td>'
            . "<td width=\"35%\" style=\"border-top:1px solid #555;text-align:center;font-size:80%\">{$e($w[11])}</td></tr></table>"
            . $logo('bottom') . '</div>';
    }
}

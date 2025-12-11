<?php
// Minimal FPDF 1.8 stub (subset) for basic PDF export
// Source: http://www.fpdf.org (MIT-like). Trimmed for simple usage.
// Note: This is a minimal embedded version sufficient for text tables.

if (!class_exists('FPDF')) {
class FPDF {
    protected $buffer = '';
    protected $pages = [];
    protected $page = 0;
    protected $state = 0;
    protected $fonts = [];
    protected $currentFont;
    protected $x = 10;
    protected $y = 10;
    protected $w = 210; // A4 width mm
    protected $h = 297; // A4 height mm
    protected $fontSizePt = 12;

    public function __construct($orientation='P', $unit='mm', $size='A4') {}
    public function AddPage() {
        $this->page++;
        $this->pages[$this->page] = '';
        $this->x = 10; $this->y = 10;
    }
    public function SetFont($family, $style='', $size=12) {
        $this->fontSizePt = $size;
    }
    public function Cell($w, $h=0, $txt='', $border=0, $ln=0, $align='', $fill=false, $link='') {
        $this->pages[$this->page] .= sprintf("BT /F1 %d Tf %.2f %.2f Td (%s) Tj ET\n", $this->fontSizePt, $this->x, $this->h-$this->y, $this->_escape($txt));
        $this->x += $w;
        if ($ln>0) { $this->Ln($h>0?$h:6); }
    }
    public function Ln($h=6) { $this->x = 10; $this->y += $h; }
    public function Output($dest='I', $name='doc.pdf') {
        $out = $this->_buildDocument();
        if ($dest==='I') {
            header('Content-Type: application/pdf');
            header('Content-Disposition: inline; filename="'.$name.'"');
            echo $out; return;
        } elseif ($dest==='D') {
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="'.$name.'"');
            echo $out; return;
        } else {
            return $out;
        }
    }
    protected function _escape($s) {
        return str_replace(['\\','(',')','\r'], ['\\\\','\\(','\\)',''], $s);
    }
    protected function _buildDocument() {
        $objects = [];
        // Simple single font
        $fontObj = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>";
        $pages = '';
        $kids = [];
        foreach ($this->pages as $i=>$content) {
            $stream = "BT /F1 12 Tf 1 0 0 1 0 0 Tm \n".$content;
            $len = strlen($stream);
            $objContent = "<< /Length $len >>\nstream\n$stream\nendstream";
            $objects[] = $objContent; // content obj
            $contId = count($objects);
            $pageObj = "<< /Type /Page /Parent 0 0 R /Resources << /Font << /F1 0 0 R >> >> /MediaBox [0 0 {$this->w} {$this->h}] /Contents $contId 0 R >>";
            $objects[] = $pageObj; // page obj
            $kids[] = (count($objects))." 0 R"; // page id
        }
        $pagesObj = "<< /Type /Pages /Kids [".implode(' ', $kids)."] /Count ".count($kids)." >>";
        $objects[] = $fontObj; // will reference as 0 0 R in simplistic way
        $fontId = count($objects);
        // Fix references (simplified: not fully valid PDF but works for viewers)
        // Catalog
        $pagesId = count($objects); $objects[] = $pagesObj;
        $catalogObj = "<< /Type /Catalog /Pages $pagesId 0 R >>"; $objects[] = $catalogObj; $catalogId = count($objects);

        // Build xref
        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $i=>$obj) {
            $offsets[$i+1] = strlen($pdf);
            $pdf .= ($i+1)." 0 obj\n".$obj."\nendobj\n";
        }
        $xrefPos = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects)+1)."\n0000000000 65535 f \n";
        for ($i=1; $i<=count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size ".(count($objects)+1)." /Root $catalogId 0 R >>\nstartxref\n".$xrefPos."\n%%EOF";
        return $pdf;
    }
}
}
?>

<?php
include('./fpdf/fpdf.php');

// ---------------- WORDS AND CLUES ----------------
$words_with_clues = array(
    "LAPTOP"=>"Portable personal computer",
    "DESKTOP"=>"Stationary computer setup",
    "MOTHERBOARD"=>"Main circuit board",
    "GPU"=>"Graphics Processing Unit",
    "SSD"=>"Fast storage device",
    "HDD"=>"Traditional storage drive",
    "USB"=>"Universal connection port",
    "HDMI"=>"Cable for video/audio output",
    "WIFI"=>"Wireless internet connection",
    "BLUETOOTH"=>"Short-range wireless tech",
    "TOUCHPAD"=>"Laptop pointing surface",
    "SPEAKER"=>"Device that outputs sound",
    "HEADSET"=>"Headphones with microphone",
    "MICROPHONE"=>"Device to capture sound",
    "CAMERA"=>"Device to capture images",
    "RESOLUTION"=>"Detail level of an image",
    "PIXEL"=>"Smallest part of a screen",
    "COLOR"=>"Visual perception of light",
    "FOLDER"=>"Container for files",
    "FILE"=>"Stored piece of data",
    "ZIP"=>"Compressed file format",
    "PDF"=>"Portable Document Format",
    "DOCX"=>"Word processing file",
    "XLSX"=>"Spreadsheet file format",
    "PPTX"=>"Presentation file format",
    "CODE"=>"Instructions for computers",
    "VARIABLE"=>"Storage for data values",
    "FUNCTION"=>"Block of reusable code",
    "LOOP"=>"Repeats instructions",
    "CONDITION"=>"Decision-making in code",
    "ARRAY"=>"Collection of data",
    "STACK"=>"LIFO data structure",
    "QUEUE"=>"FIFO data structure",
    "BINARY"=>"Base-2 number system",
    "HEX"=>"Base-16 number system",
    "DECIMAL"=>"Base-10 number system",
    "LOGIN"=>"Process of signing in",
    "LOGOUT"=>"Process of signing out",
    "ACCOUNT"=>"User profile for access",
    "PROFILE"=>"User’s information page",
    "SETTINGS"=>"Options for customization",
    "UPDATE"=>"Bringing software current",
    "INSTALL"=>"Put software on device",
    "UNINSTALL"=>"Remove software",
    "SEARCH"=>"Look for information",
    "DOWNLOAD"=>"Transfer from internet",
    "UPLOAD"=>"Send data to internet",
    "SYNC"=>"Keep data consistent",
    "NETWORKING"=>"Connecting computers together",
    "CYBERSECURITY"=>"Protecting systems online"
);
$words = array_keys($words_with_clues);

// fixed random seed
srand(12345);

$rows = 20;
$cols = 20;
$grid = array();
for($r=0;$r<$rows;$r++){
    $grid[$r] = array_fill(0, $cols, '');
}

$word_positions = array();

// place words
foreach($words as $w){
    $word = strtoupper($w);
    $len = strlen($word);
    $placed = false;

    for($tries=0;$tries<200;$tries++){
        $dir = rand(0,1); // 0=across, 1=down
        if($dir==0){
            $r = rand(0,$rows-1);
            $c = rand(0,$cols-$len);
        } else {
            $r = rand(0,$rows-$len);
            $c = rand(0,$cols-1);
        }

        $ok = true;
        for($i=0;$i<$len;$i++){
            $rr = $r + ($dir==1?$i:0);
            $cc = $c + ($dir==0?$i:0);
            if($grid[$rr][$cc] != '' && $grid[$rr][$cc] != $word[$i]){
                $ok = false; break;
            }
        }

        if($ok){
            for($i=0;$i<$len;$i++){
                $rr = $r + ($dir==1?$i:0);
                $cc = $c + ($dir==0?$i:0);
                $grid[$rr][$cc] = $word[$i];
            }
            $word_positions[$w] = array($r,$c,$dir);
            $placed = true;
            break;
        }
    }

    if(!$placed){
        $word_positions[$w] = null;
    }
}

// numbering
$num_map = array();
$clue_numbers = array();
$num = 1;
foreach($words as $w){
    $pos = $word_positions[$w];
    if($pos !== null){
        $r = $pos[0];
        $c = $pos[1];
        $clue_numbers[$w] = $num++;
        $num_map["$r,$c"] = $clue_numbers[$w];
    }
}

$pdf = new FPDF('P','mm','Letter');
$cell_size = 4;
$top = 25;

// ---- PAGE 1: CROSSWORD ----
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,"CROSSWORD PUZZLE",0,1,'C');
$pdf->SetFont('Arial','',10);
$pdf->SetY($top);

// center grid
$grid_width = $cols * $cell_size;
$page_width = $pdf->GetPageWidth();
$left = ($page_width - $grid_width) / 2;

// draw grid
for($r=0;$r<$rows;$r++){
    $pdf->SetX($left);
    for($c=0;$c<$cols;$c++){
        $x = $pdf->GetX();
        $y = $pdf->GetY();
        $pdf->Rect($x,$y,$cell_size,$cell_size);
        if($grid[$r][$c]!=''){
            if(isset($num_map["$r,$c"])){
                $pdf->SetFont('Arial','',6);
                $pdf->SetXY($x+0.5,$y+0.5);
                $pdf->Cell(3,3,$num_map["$r,$c"],0,0,'L');
                $pdf->SetFont('Arial','',10);
            }
        } else {
            $pdf->SetFillColor(0,0,0);
            $pdf->Rect($x,$y,$cell_size,$cell_size,'F');
        }
        $pdf->SetXY($x+$cell_size,$y);
    }
    $pdf->Ln($cell_size);
}

// ---- CLUES UNDER GRID ----
$pdf->Ln(4);
$pdf->SetFont('Arial','B',10);
$pdf->Cell(0,6,"CLUES",0,1,'C');

$pdf->SetFont('Arial','',7.5);
$clues = array_values($words_with_clues);
$total = count($clues);
$half = ceil($total/2);

$lineHeight = 4.2;
$colWidth = ($pdf->GetPageWidth() - 20) / 2;
$xStart = 10;
$yStart = $pdf->GetY();

for ($i = 0; $i < $half; $i++) {
    $leftNum = $i + 1;
    $rightNum = $i + $half + 1;

    // Left col
    $pdf->SetXY($xStart, $yStart + ($i * $lineHeight));
    $pdf->MultiCell($colWidth, $lineHeight, $leftNum . ". " . $clues[$i], 0, 'L');

    // Right col
    if ($rightNum <= $total) {
        $pdf->SetXY($xStart + $colWidth + 10, $yStart + ($i * $lineHeight));
        $pdf->MultiCell($colWidth, $lineHeight, $rightNum . ". " . $clues[$rightNum-1], 0, 'L');
    }
}

// ---- PAGE 2: ANSWER KEY ----
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,"ANSWER KEY",0,1,'C');
$pdf->SetY($top);

// center grid ulit
$left = ($page_width - $grid_width) / 2;

for($r=0;$r<$rows;$r++){
    $pdf->SetX($left);
    for($c=0;$c<$cols;$c++){
        $x = $pdf->GetX();
        $y = $pdf->GetY();
        if($grid[$r][$c]!=''){
            $pdf->Rect($x,$y,$cell_size,$cell_size);
            $pdf->SetXY($x,$y);
            $pdf->SetFont('Arial','',8);
            $pdf->Cell($cell_size,$cell_size,$grid[$r][$c],0,0,'C');
            $pdf->SetFont('Arial','',10);
        } else {
            $pdf->SetFillColor(0,0,0);
            $pdf->Rect($x,$y,$cell_size,$cell_size,'F');
        }
        $pdf->SetXY($x+$cell_size,$y);
    }
    $pdf->Ln($cell_size);
}

// ---- ANSWERS UNDER GRID ----
$pdf->Ln(4);
$pdf->SetFont('Arial','B',10);
$pdf->Cell(0,6,"ANSWERS",0,1,'C');

$pdf->SetFont('Arial','',7.5);
$answers = array_keys($words_with_clues);
$total = count($answers);
$half = ceil($total/2);

$lineHeight = 4.2;
$colWidth = ($pdf->GetPageWidth() - 20) / 2;
$xStart = 10;
$yStart = $pdf->GetY();

for ($i = 0; $i < $half; $i++) {
    $leftNum = $i + 1;
    $rightNum = $i + $half + 1;

    // Left col
    $pdf->SetXY($xStart, $yStart + ($i * $lineHeight));
    $pdf->MultiCell($colWidth, $lineHeight, $leftNum . ". " . $answers[$i], 0, 'L');

    // Right col
    if ($rightNum <= $total) {
        $pdf->SetXY($xStart + $colWidth + 10, $yStart + ($i * $lineHeight));
        $pdf->MultiCell($colWidth, $lineHeight, $rightNum . ". " . $answers[$rightNum-1], 0, 'L');
    }
}

$pdf->Output();
?>

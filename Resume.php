<?php
require('fpdf/fpdf.php');

// Create PDF
$pdf = new FPDF();
$pdf->AddPage();

// ---- HEADER ----
$pdf->Ln(8);
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,8,'Kyle Vincent M. Madriaga',0,1,'L');

$pdf->SetFont('Arial','',11);
$pdf->Cell(0,6,'105 Gen. Concepcion St. Bagong Barrio, Caloocan City',0,1,'L');
$pdf->Cell(0,6,'0905-333-8082 | kylemadriaga29@gmail.com',0,1,'L');
$pdf->Ln(4);

// Divider line under header
$pdf->SetDrawColor(100,149,237); // cornflower blue
$pdf->SetLineWidth(0.6);
$y = $pdf->GetY();
$pdf->Line(10, $y, 200, $y);
$pdf->Ln(6);

// ---- PROFILE PICTURE (Right Side, higher) ----
if(file_exists("profile.jpg")) {
    $pdf->Image('profile.jpg', 170, 8, 28, 28);
}

// ---- ABOUT ME ----
$pdf->SetFillColor(220,230,241); // light blue background
$pdf->SetFont('Arial','B',13);
$pdf->Cell(0,8,'ABOUT ME',0,1,'L',true);
$pdf->SetFont('Arial','',10);
$pdf->MultiCell(0,6,
"I am Kyle Vincent Madriaga, an enthusiastic and driven individual with a passion for web development. My goal is to become a proficient front-end developer, utilizing my skills to create visually appealing and user-friendly interfaces that enhance the online experience. With a foundation in HTML, CSS, and JavaScript, I am eager to contribute my talents to a dynamic team where I can continue to grow and refine my abilities in web development."
);
$pdf->Ln(4);

// ---- SKILLS ----
$pdf->SetFillColor(220,230,241);
$pdf->SetFont('Arial','B',13);
$pdf->Cell(0,8,'SKILLS',0,1,'L',true);
$pdf->SetFont('Arial','',10);
$pdf->MultiCell(0,6,
chr(149)." Front-End Development - Proficient in HTML, CSS, and JavaScript for building responsive and visually appealing web interfaces.\n".
chr(149)." Technical Support - Skilled in assisting users with system navigation, troubleshooting, and resolving issues efficiently."
);
$pdf->Ln(4);

// ---- EDUCATION ----
$pdf->SetFillColor(220,230,241);
$pdf->SetFont('Arial','B',13);
$pdf->Cell(0,8,'EDUCATION',0,1,'L',true);
$pdf->SetFont('Arial','',10);
$pdf->MultiCell(0,6,
"University of Caloocan City\nBachelor of Science in Computer Science\n2023 - Present\n\n".
"Caloocan High School Senior High\n2021 - 2023\n\n".
"Bagong Barrio National High School\n2017 - 2021\n\n".
"Morning Breeze Elementary School\n2010 - 2017"
);
$pdf->Ln(4);

// ---- EXPERIENCES ----
$pdf->SetFillColor(220,230,241);
$pdf->SetFont('Arial','B',13);
$pdf->Cell(0,8,'EXPERIENCES',0,1,'L',true);
$pdf->SetFont('Arial','',10);
$pdf->MultiCell(0,6,
chr(149)." Special Program for Employment of Students (SPES) - City Hall - Treasury Department (2023)\n".
"   - Assisted residents by providing their payment history for house and lot taxes.\n".
"   - Handled records, retrieved tax information, and ensured accurate and timely service.\n\n".
chr(149)." University of Caloocan City - MIS Department (2024)\n".
"   - Assisted professors and students with the university portal.\n".
"   - Supported enrollment processes for students and schedule encoding/plotting for professors using the AIMS system.\n".
"   - Provided technical support, troubleshooting, and guidance."
);

// ---- OUTPUT ----
$pdf->Output();
?>

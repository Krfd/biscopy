<?php
ob_start();
error_reporting(0);
@ini_set('display_errors', 0);
require("../fpdf/fpdf.php");

$pdf = new FPDF();

if (!isset($_GET['form-id']) || !isset($_GET['user-id'])) {
    header("location: config.php?logout=true");
    exit;  // Make sure no further code is executed after the redirect
}

$id = htmlspecialchars($_GET['form-id']);
$user_id = htmlspecialchars($_GET['user-id']);

$servername = "192.168.101.68";
$db = "IAP_BPHUB";
$password = "SB1Admin";
$options = array(
    PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8,
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
);
// check connection
try {
    $conn = new PDO("sqlsrv:server=$servername;database=$db;TrustServerCertificate=true", "sa", $password, $options);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$formData = $conn->prepare("SELECT * FROM form WHERE user_id = :user_id AND id = :id");
$formData->bindParam(":user_id", $user_id);
$formData->bindParam(":id", $id);
$formData->execute();

$fetchFormData = $formData->fetchAll(PDO::FETCH_OBJ);

if ($fetchFormData) {
    foreach ($fetchFormData as $data) {

        // FORM DATA
        $id = $data->id;
        $manager = $data->manager;
        $branch = $data->branch;
        $target_date = $data->mnth . ' ' . $data->yr;
        $region = $data->area;
        $branch_status = $data->branch_status;
        $ownership = $data->ownership;
        $status = $data->status;
        $rm = $data->regional_manager;
        $rm_contact = $data->rm_contact;
        $bm = $data->branch_manager;
        $bm_contact = $data->bm_contact;
        $cncm = $data->cnc_manager;
        $cncm_contact = $data->cncm_contact;
        $whsman = $data->whsman;
        $whsman_contact =  $data->whsman_contact;

        if (empty(trim($whsman)) || $whsman == "") {
            $whsman = "N/A";
        } else {
            $whsman = $whsman;
        }
        if (empty(trim($whsman_contact)) || $whsman_contact == "") {
            $whsman_contact = "N/A";
        } else {
            $whsman_contact = $whsman_contact;
        }
        $company = $data->company;
        $property = $data->property;
        $property = str_replace('ñ', 'n', $property);
        $population = $data->population;
        if (!empty($population)) {
            $population = $population;
        } else {
            $population = "N/A";
        }
        $livelihood = $data->livelihood;
        if (!empty($livelihood)) {
            $livelihood = $livelihood;
        } else {
            $livelihood = "N/A";
        }
        $firms = $data->firms;
        $st = $data->street;
        $bldg = $data->building;
        $province = $data->province;
        $city = $data->municipality;
        $brgy = $data->brgy;
        $st = str_replace('Ñ', 'N', $st);
        $bldg = str_replace('Ñ', 'N', $bldg);
        $province = str_replace('Ñ', 'N', $province);
        $city = str_replace('Ñ', 'N', $city);
        $brgy = str_replace('Ñ', 'N', $brgy);
        $zip = $data->zip_code;
        // BANKS AND PAYMENT CENTER SHOULD MATCH THE TOTAL ELEMENTS
        $bank = $data->bank;

        $excessBank = [];

        $banks = explode(",", $bank);
        if (count($banks) > 0) {
            $banks = $banks;
            if (count($banks) > 8) {
                $excessBank = array_slice($banks, 8);
            }
        } else {
            $banks = [];
        }

        $payment_centers = $data->distance;
        $payment_centers = explode(",", $payment_centers);
        $telco = $data->telcom;
        $telcom = explode(",", $telco);

        $remarks = $data->remarks;
        if ((empty($remarks) || trim($remarks) == "") && !$excessBank) {
            $remarks = "No Remarks";
        }
        $lot = $data->lot;
        $frontage = $data->frontage;

        // IMAGES
        $map = $data->mapView;
        $front = $data->frontView;
        $right = $data->rightView;
        $rear = $data->rearView;
        $left = $data->leftView;
        $landmark = $data->landmark;
        $lndmrk = explode(",", $landmark);

        $created = date("F j, Y", strtotime($data->created));
        $modified = date("F j, Y", strtotime($data->modified));

        $branchWidth = $pdf->GetStringWidth($branch);
        $regionWidth = $pdf->GetStringWidth($region);
        $branch_status_width = $pdf->GetStringWidth($branch_status);
        $ownershipWidth = $pdf->GetStringWidth($ownership);
        $statusWidth = $pdf->GetStringWidth($status);
        $rmWidth = $pdf->GetStringWidth($rm);
        $bmWidth = $pdf->GetStringWidth($bm);
        $cncmWidth = $pdf->GetStringWidth($cncm);
        $companyWidth = $pdf->GetStringWidth($company);
        $propertyWidth = $pdf->GetStringWidth($property);
        $stWidth = $pdf->GetStringWidth($st);
        $bldgWidth = $pdf->GetStringWidth($bldg);
        $provinceWidth = $pdf->GetStringWidth($province);
        $cityWidth = $pdf->GetStringWidth($city);
        $brgyWidth = $pdf->GetStringWidth($brgy);
        $remarksWidth = $pdf->GetStringWidth($remarks);
        $lotWidth = $pdf->GetStringWidth($lot);
        $frontageWidth = $pdf->GetStringWidth($frontage);
    }
}

$pdf->SetTopMargin(0);
$pdf->AddPage();
$imagePath = "icons/header-logo.png";
$imageWidth = 40;
$imageHeight = 0;

// Calculate the X position to center the image
$pageWidth = $pdf->GetPageWidth();
$x = ($pageWidth - $imageWidth) / 2;

// Set Y position for the image
$y = 5;

$pdf->Image($imagePath, $x, $y, $imageWidth, $imageHeight);
$pdf->SetY($pdf->GetY() + $imageHeight + 5);

$pdf->SetTextColor(46, 46, 46);
$pdf->SetFont("Arial", "B", 15);
$pdf->SetY($pdf->GetY() + 30);
$pdf->Cell(190, 10, "Branch Information Sheet", 0, 1, "C", false, "");
$pdf->SetFont("Arial", "", 8);
$pdf->SetX(72);
$pdf->Cell(167, 5, "Date Created:" . '          ' . $created, 0, 1, "L", false, "");
$pdf->SetX(72);
$pdf->Cell(174, 5, "Date Last Modified:" . ' ' . $modified, 0, 1, "L", false, "");
$pdf->SetFont("Arial", "", 11);
$y = $pdf->GetY() + 10;

$checkbox_data = 1;
$size = 5;

$x_left = 10;
$x_branch = $x_left + 25;
$x_checkbox = $x_branch + 50;
$x_target_date_label = $x_checkbox + $size + 25;
$x_target_date_field = $x_target_date_label + 45;

$pdf->SetY($y);
$pdf->SetXY($x_left, $y - 5);
$pdf->SetFont('', 'BU');
$pdf->Cell(40, 10, $branch_status, 0, 0, "L");

$own_left = $pdf->GetPageWidth() - 75;
$pdf->SetXY($own_left, $y - 5);
$pdf->SetFont('', 'BU');
$pdf->SetX($pdf->GetX() + 2);
$pdf->Cell(43, 10, $ownership, 0, 0, "L", false, '', 0, 0, 'L'); // Adding padding and separating the borders

$pdf->SetXY(28, $y + 5);
$pdf->SetFont('', '');

// FIRST ROW
$pdf->SetY($y);
$pdf->SetXY($x_left, $y + 5);
$pdf->SetFont("Arial", "I", 11);
$pdf->Cell(15, 10, "Branch:", 0, 0, "L");
$pdf->SetFont("Arial", "", 11);
$pdf->SetFont('', 'B');
$pdf->SetXY(45, $y + 5);
$pdf->Cell($branchWidth, 10, $branch, 0, 0, "L");
$pdf->SetFont('', '');

$pdf->SetXY(130, $y + 5);
$pdf->SetFont("Arial", "I", 11);
$pdf->Cell(30, 10, "Target Date:", 0, 0, "R");
$pdf->SetFont("Arial", "", 11);
$pdf->SetFont('', 'B');
$pdf->SetX($pdf->GetX() + 6);
$pdf->Cell(30, 10, $target_date, 0, 0, "L");
$pdf->SetFont('', '');

// REGION
$y2 = $y + 10;
$pdf->SetY($y2);
$pdf->SetXY($x_left, $y2 + 5);
$pdf->SetFont("Arial", "I", 11);
$pdf->Cell(15, 10, "Area/Region:", 0, 0, "L");
$pdf->SetFont("Arial", "", 11);
$pdf->SetFont('', 'B');
$pdf->SetXY(45, $y2 + 5);
$pdf->Cell($regionWidth + 2, 10, html_entity_decode($region), 0, 0, "L");
$pdf->SetFont('', '');

$status_x = $pdf->GetPageWidth() - 90;
$pdf->SetXY($status_x, $y2 + 5);
$pdf->SetFont("Arial", "I", 11);
$pdf->Cell(30, 10, "Status:", 0, 0, "R");
$pdf->SetFont("Arial", "", 11);
$pdf->SetFont('', 'B');
$pdf->SetX($pdf->GetX() + 16);
$pdf->Cell(46, 10, $status, 0, 0, "L");
$pdf->SetFont('', '');

// RM
$y2 = $y + 25;
$pdf->SetY($y2);
$pdf->SetXY($x_left, $y2);
$pdf->SetFont("Arial", "I", 11);
$pdf->Cell(15, 10, "Regional Manager:", 0, 0, "L");
$pdf->SetFont("Arial", "", 11);
$pdf->SetFont('', 'B');
$pdf->SetXY(45, $y2);
$pdf->Cell($rmWidth + 2, 10, $rm, 0, 0, "L");
$pdf->SetFont('', '');
$status_x = $pdf->GetPageWidth() - 88;
$pdf->SetXY($status_x, $y2);
$pdf->SetFont("Arial", "I", 11);
$pdf->Cell(34, 10, "Contact #:", 0, 0, "R");
$pdf->SetFont("Arial", "", 11);
$pdf->SetFont('', 'B');
$pdf->setX($pdf->GetPageWidth() - 50);
$pdf->Cell(32, 10, $rm_contact, 0, 0, "R");
$pdf->SetFont('', '');

// BM
$y2 = $y + 35;
$pdf->SetY($y2);
$pdf->SetXY($x_left, $y2);

$warehouseLists = $conn->prepare("SELECT warehouse FROM warehouses");
$warehouseLists->execute();
$warehouses = $warehouseLists->fetchAll(PDO::FETCH_COLUMN);

$pdf->SetFont("Arial", "I", 11);
if ($branch_status == "Warehouse" || $branch_status == "Transfer" && in_array($branch, $warehouses)) {
    $pdf->Cell(15, 10, "Warehouseman:", 0, 0, "L");
} else {
    $pdf->Cell(15, 10, "Branch Manager:", 0, 0, "L");
}
$pdf->SetFont("Arial", "", 11);
$pdf->SetFont('', 'B');
$pdf->SetXY(45, $y2);
if ($branch_status == "Warehouse" || $branch_status == "Transfer" && in_array($branch, $warehouses)) {
    $pdf->Cell($bmWidth + 2, 10, $whsman, 0, 0, "L");
} else {
    $pdf->Cell($bmWidth + 2, 10, $bm, 0, 0, "L");
}
$pdf->SetFont('', '');
$status_x = $pdf->GetPageWidth() - 88;
$pdf->SetXY($status_x, $y2);
$pdf->SetFont("Arial", "I", 11);
$pdf->Cell(34, 10, "Contact #:", 0, 0, "R");
$pdf->SetFont("Arial", "", 11);
$pdf->SetFont('', 'B'); // Bold font
$pdf->setX($pdf->GetPageWidth() - 50);

if ($branch_status == "Warehouse" || $branch_status == "Transfer" && in_array($branch, $warehouses)) {
    $pdf->Cell(32, 10, $whsman_contact, 0, 0, "R");
} else {
    $pdf->Cell(32, 10, $bm_contact, 0, 0, "R");
}
$pdf->SetFont('', '');

// CNC
$y2 = $y + 45;
$pdf->SetY($y2);
$pdf->SetXY($x_left, $y2);
$pdf->SetFont("Arial", "I", 11);
if ($branch_status != "Warehouse" && !($branch_status == "Transfer" && in_array($branch, $warehouses))) {
    $pdf->Cell(15, 10, "CNC Manager:", 0, 0, "L");
}
$pdf->SetFont("Arial", "", 11);
$pdf->SetFont('', 'B');
$pdf->SetXY(45, $y2);
if ($branch_status != "Warehouse" || !($branch_status == "Transfer" && in_array($branch, $warehouses))) {
    $pdf->Cell($cncmWidth + 2, 10, $cncm, 0, 0, "L");
}
$pdf->SetFont('', '');
$status_x = $pdf->GetPageWidth() - 88;
$pdf->SetXY($status_x, $y2);
$pdf->SetFont("Arial", "I", 11);
if ($branch_status != "Warehouse" && !($branch_status == "Transfer" && in_array($branch, $warehouses))) {
    $pdf->Cell(34, 10, "Contact #:", 0, 0, "R");
}
$pdf->SetFont("Arial", "", 11);
$pdf->SetFont('', 'B');
$pdf->setX($pdf->GetPageWidth() - 50);
if (!$branch_status != "Warehouse" || !($branch_status == "Transfer" && in_array($branch, $warehouses))) {
    $pdf->Cell(32, 10, $cncm_contact, 0, 0, "R");
}
$pdf->SetFont('', '');

// COMPANY
if ($branch_status == "Warehouse" || $branch_status == "Transfer" && in_array($branch, $warehouses)) {
    $y2 = $y + 45;
    $pdf->SetY($y2);
} else {
    $y2 = $y + 55;
    $pdf->SetY($y2);
}
$pdf->SetXY($x_left, $y2);
$pdf->SetFont("Arial", "I", 11);
$pdf->Cell(15, 10, "Company:", 0, 0, "L");
$pdf->SetFont("Arial", "", 11);
$pdf->SetFont('', 'B');
$pdf->SetXY(45, $y2);
$pdf->Cell($companyWidth + 2, 10, $company, 0, 0, "L");
$pdf->SetFont('', '');

// PROPERTY
$status_x = $pdf->GetPageWidth() - (110 + $propertyWidth + ($size - 1) + 5); // Adjust as needed
$pdf->SetXY($status_x, $y2);
if ($ownership != "Rental") {
    $pdf->SetFont("Arial", "I", 11);
    if ($property == "TTK Realty") {
        $pdf->Cell($propertyWidth + 75, 10, "Property Name:", 0, 0, "R");
    } else {
        $pdf->Cell($propertyWidth + 75, 10, "Property Name:", 0, 0, "R");
    }
    $pdf->SetFont("Arial", "", 11);
}
$pdf->SetFont('Arial', 'B');
$pdf->Cell($propertyWidth, 10, $property, 0, 0, "L");
$pdf->SetFont('Arial', '');

// PROVINCE
if (
    $branch_status == "Warehouse" || $branch_status == "Transfer" && in_array($branch, $warehouses)
) {
    $y2 = $y + 60;
    $pdf->SetY($y2);
} else {
    $y2 = $y + 70;
    $pdf->SetY($y2);
}
$pdf->SetXY($x_left, $y2);
$pdf->SetFont("Arial", "I", 11);
$pdf->Cell(15, 10, "Address:", 0, 0, "L");
$pdf->SetFont("Arial", "", 11);
$pdf->SetXY(32, $y2);
if (strlen($province) > 18) {
    $pdf->SetFont('Arial', 'BU', 10);
} else {
    $pdf->SetFont('Arial', 'BU', 11);
}

$province_length = strlen($province);

$province_y = 10;

if ($province_length >= 25) {
    $province_y -= 6;
}

$pdf->Cell(40, $province_y, $province, 0, 0, "C");

// MUNICIPALITY
$status_x = $pdf->GetPageWidth() - 120;
$pdf->SetXY($status_x, $y2);
if (strlen($city) > 20) {
    $pdf->SetFont('Arial', 'BU', 7);
} else {
    $pdf->SetFont('Arial', 'BU', 11);
}

$city_width = 45;
$city_height = 4;

$city_length = strlen($city);
$current_city_y = $pdf->GetY();

if ($city_length < 15) {
    $current_city_y += 3;
} elseif ($city_length >= 15 && $city_length < 25) {
    if ($ownership == "Rental") {
        $current_city_y -= 1;
    } else {
        $current_city_y += 3;
    }
} elseif ($city_length == 25) {
    if ($branch_status == "Rental") {
        $current_city_y -= 6;
    } else {
        $current_city_y += 3;
    }
} elseif ($city_length > 25 && $city_length <= 30) {
    if ($branch_status == "Rental") {
        $current_city_y += 1;
    } else {
        $current_city_y -= 1;
    }
} elseif ($city_length > 30 && $city_length < 40) {
    if ($branch_status == "Rental") {
        $current_city_y -= 1;
    } else {
        $current_city_y += 1;
    }
} else {
    $current_city_y -= 2;
}
$pdf->SetXY($status_x, $current_city_y);
$pdf->MultiCell($city_width, $city_height, $city, 0, 'C');


// BRGY
$status_x = $pdf->GetPageWidth() - 60;
$pdf->SetXY($status_x, $y2);
if (strlen($brgy) >= 19) {
    $pdf->SetFont('Arial', 'BU', 7);
} else {
    $pdf->SetFont('Arial', 'BU', 11);
}

$brgy_width = 45;
$line_height = 4;

$text_length = strlen($brgy);

$current_y = $pdf->GetY();

if ($text_length < 15) {
    if ($ownership == "Rental") {
        $current_y += 3;
    } else {
        $current_y += 3;
    }
} elseif ($text_length >= 15 && $text_length < 25) {
    $current_y += 3;
} elseif ($text_length == 25) {
    $current_y += 3;
} elseif ($text_length > 25 && $text_length <= 27) {
    $current_y += 1;
} elseif ($text_length > 27 && $text_length <= 30) {
    $current_y += 3;
} elseif ($text_length > 30 && $text_length < 40) {
    if ($ownership == "Rental") {
        $current_y += 1;
    } else {
        $current_y;
    }
} else {
    $current_y -= 1;
}
$pdf->SetXY($status_x, $current_y);
$pdf->MultiCell($brgy_width, $line_height, $brgy, 0, 'C');

$pdf->SetFont('', ''); // Normal font
$pdf->SetFont('Arial', '', 11);

// PROVINCE
if ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses))) {
    $y2 = $y + 75;
} else {
    $y2 = $y + 85;
}
$pdf->SetY($y2);
$pdf->SetXY($x_left, $y2);

$pdf->SetXY(32, $y2 - 5);
$pdf->SetFont("Arial", "I", 11);
$pdf->Cell(40, 1, "Province", 0, 0, "C");

// MUNICIPALITY
$status_x = $pdf->GetPageWidth() - 120;
$pdf->SetXY($status_x, $y2 - 5);
$pdf->Cell(45, 1, "Municipality", 0, 0, "C");

// BRGY
$status_x = $pdf->GetPageWidth() - 60;
$pdf->SetXY($status_x, $y2 - 5);
$pdf->Cell(45, 1, "Barangay", 0, 0, "C");
$pdf->SetFont("Arial", "", 11);

// STREET
if ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses))) {
    $y2 = $y + 75;
} else {
    $y2 = $y + 85;
}
$pdf->SetY($y2);
$pdf->SetXY($x_left, $y2);
$pdf->SetXY(32, $y2);
$st = trim($st);
if (strlen($st) >= 19) {
    $pdf->SetFont('Arial', 'BU', 7);
} else {
    $pdf->SetFont('Arial', 'BU', 11);
}

$st_length = strlen($st);
$st_height = 4;

if ($st_length <= 15) {
    $st_height += 8;
} elseif ($st_length > 15 && $st_length < 25) {
    if ($ownership == "Rental") {
        $st_height += 9;
    } else {
        $st_height += 9;
    }
} elseif ($st_length == 25) {
    $st_height += 8;
} elseif ($st_length > 25 && $st_length <= 27) {
    $st_height += 8;
} elseif ($st_length > 27 && $st_length <= 30) {
    $st_height;
} else if ($st_length > 30 && $st_length < 40) {
    if ($ownership == "Rental") {
        $st_height;
    } else {
        $st_height;
    }
}

$pdf->MultiCell(45, $st_height, $st, 0, 'C');

// BUILDING
$status_x = $pdf->GetPageWidth() - 120;
$pdf->SetXY($status_x, $y2);
if (strlen($bldg) > 20) {
    $pdf->SetFont('Arial', 'BU', 7); // Set font size to 10 if the length of $province is greater than 10
} else {
    $pdf->SetFont('Arial', 'BU', 11); // Set default font size, for example, 12
}
$bldg_length = strlen($bldg);
$bldg_y = 10;

if ($bldg_length < 15) {
    $bldg_y += 1;
} elseif ($bldg_length >= 15 && $bldg_length < 25) {
    $bldg_y -= 1;
} else {
    $bldg_y -= 1;
}


$pdf->Cell(45, $bldg_y, $bldg, 0, 0, "C");
$pdf->SetFont('Arial', 'BU', 11);

// ZIP
$status_x = $pdf->GetPageWidth() - 60;
$pdf->SetXY($status_x, $y2);
$pdf->Cell(45, 10, $zip, 0, 0, "C");
$pdf->SetFont('', '');
$pdf->SetFont('Arial', '', 11);

// STREET
if ($branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses))) {
    $y2 = $y + 90;
} else {
    $y2 = $y + 100;
}
$pdf->SetY($y2);
$pdf->SetXY($x_left, $y2);

$pdf->SetXY(32, $y2 - 5);
$pdf->SetFont("Arial", "I", 11);
$pdf->Cell(45, 1, "Street", 0, 0, "C");

// BUILDING
$status_x = $pdf->GetPageWidth() - 120;
$pdf->SetXY($status_x, $y2 - 5);
$pdf->Cell(45, 1, "Building", 0, 0, "C");

// ZIP CODE
$status_x = $pdf->GetPageWidth() - 60;
$pdf->SetXY($status_x, $y2 - 5);
$pdf->Cell(45, 1, "Zip Code", 0, 0, "C");
$pdf->SetFont("Arial", "", 11);

// PAYMENT CENTER
$y2 = $y + 110;
$pdf->SetY($y2);
$pdf->SetXY($x_left, $y2);

$gap = 2;
$startY = $y + 110;
if ($branch_status != "Warehouse" && !($branch_status == "Transfer" && in_array($branch, $warehouses))) {
    $pdf->SetFont("Arial", "I", 11);
    $pdf->Cell(15, 5 - 10, "Bank near the area:", 0, 0, "L");
    $pdf->SetFont("Arial", "", 11);
    if (count($banks) == 0 || $bank == "") {
        $checkbox_y3 = $y2 + 2;
        $pdf->SetXY(42 + $size + 2, $checkbox_y3);
        $pdf->SetFont('', 'B');
        $pdf->Cell(-5, 5, "No bank selected", 0, 0, "R");
        $pdf->SetFont('', '');
    } else {
        for ($i = 0; $i < count($banks) && $i < 8; $i++) {
            $pdf->SetFont('', 'B'); // Bold font
            $bank_name = $banks[$i];

            $bank_width = $pdf->GetStringWidth($bank_name);

            $y2 = $startY + ($i * ($gap + 5));
            $checkbox_y3 = $y2 + 2;

            $pdf->SetXY(3 + $size + 2, $checkbox_y3);

            $pdf->Cell($bank_width, 5, $bank_name, 0, 0, "L");

            $payment_center = $payment_centers[$i];  // Get the first payment center

            $payment_center_width = $pdf->GetStringWidth($payment_center);

            $separator = " - ";
            $distance = " km/s.";
            $separator_width = $pdf->GetStringWidth($separator);

            $pdf->Cell($payment_center_width + $separator_width, 5, $separator . $payment_center . $distance, 0, 0, "L");
        }
        $y2 = $y2 + 10;
    }
}
$total_banks = count($banks);

// POPULATION
$pdf->SetFont('', '');
if ($branch_status != "Warehouse" && !($branch_status == "Transfer" && in_array($branch, $warehouses))) {

    $marginY = 170;

    $pdf->SetXY($size + 100, $marginY);
    $pdf->SetFont('', '');
    $pdf->SetFont("Arial", "I", 11);
    $pdf->Cell(30, 7, "Population: ", 0, 0, "L");
    $pdf->SetFont("Arial", "", 11);
    $pdf->SetFont('', 'B');
    $pdf->Cell(155, 7, $population, 0, 0, "L");
    $pdf->SetFont('', '');

    $firms = trim($firms);
}

// COMPETITORS
if ($branch_status != "Warehouse" && !($branch_status == "Transfer" && in_array($branch, $warehouses))) {

    $marginY = 180;

    $competitorLabelWidth = 30;
    $competitorTextWidth = 50;

    // Set position for competitors text
    $pdf->SetXY($size + 100, $marginY);

    $pdf->SetFont('', '');
    $pdf->SetFont("Arial", "I", 11);
    $pdf->Cell($competitorLabelWidth, 7, "Competitors: ", 0, 0, "L");
    $pdf->SetFont("Arial", "", 11);

    if (strlen($firms) > 50) {
        $pdf->SetFont('', 'B', 10);
    } else {
        $pdf->SetFont('', 'B', 11);
    }

    if (empty($firms)) {
        $firms = "No competitors indicated";
    }

    $firms = preg_replace('/,\s*/', ', ', $firms);

    // Check if the length of $firms exceeds the available width
    if ($pdf->GetStringWidth($firms) > $competitorTextWidth) {
        // Use MultiCell to wrap text if it's too long to fit in the available space
        $pdf->MultiCell($competitorTextWidth, 7, $firms);
    } else {
        $pdf->Cell($competitorTextWidth, 7, $firms, 0, 0, "L");
    }

    $pdf->SetFont('', '', 11);
}

// LIVELIHOOD
if ($branch_status != "Warehouse" && !($branch_status == "Transfer" && in_array($branch, $warehouses))) {

    $marginY = 190;

    // Define available space for the text.
    $livelihoodWidth = 30;
    $livelihoodTextWidth = 50;

    // Set position for competitors text
    $pdf->SetXY($size + 100, $marginY);

    $pdf->SetFont('', '');
    $pdf->SetFont("Arial", "I", 11);
    $pdf->Cell($livelihoodWidth, 7, "Livelihood: ", 0, 0, "L");
    $pdf->SetFont("Arial", "", 11);

    // Use bold font for competitors' names
    if (strlen($livelihood) > 50) {
        $pdf->SetFont('', 'B', 10);
    } else {
        $pdf->SetFont('', 'B', 11);
    }

    if (empty($livelihood)) {
        $livelihood = "N/A";
    }

    // Check if the length of $livelihood exceeds the available width
    if ($pdf->GetStringWidth($livelihood) > $livelihoodTextWidth) {
        // Use MultiCell to wrap text if it's too long to fit in the available space
        $pdf->MultiCell($livelihoodTextWidth, 7, $livelihood);
    } else {
        // If the text fits, just print it in a regular Cell
        $pdf->Cell($livelihoodTextWidth, 7, $livelihood, 0, 0, "L");
    }

    // Reset the font after printing
    $pdf->SetFont('', '');
}

// LOT AREA
if ($branch_status != "Warehouse" && !($branch_status == "Transfer" && in_array($branch, $warehouses))) {
    switch ($total_banks) {
        case "1":
            $y2 = $y + $startY - 20 + $gap - 40;
            break;
        case "2":
            $y2 = $y + $startY - 20 + $gap - 30;
            break;
        case "3":
            $y2 = $y + $startY - 20 + $gap - 10;
            break;
        case "4":
            $y2 = $y + $startY - 20 + $gap;
            break;
        case "5":
            $y2 = $y + $startY - 20 + $gap;
            break;
        case "6":
            $y2 = $y + $startY - 20 + $gap;
            break;
        case "7":
            $y2 = $y + $startY - 20 + $gap + 5;
            break;
        default:
            $y2 = $y + $startY - 20 + $gap + 10;
    }
} else {
    $y2 = $y + $startY - 20 + $gap - 50;
}

$pdf->SetY($y2);
$pdf->SetXY($x_left, $y2);
$pdf->SetFont("Arial", "I", 11);
$pdf->Cell(15, 10, "Lot Area:", 0, 0, "L");
$pdf->SetFont("Arial", "", 11);

$pdf->SetFont('', 'B');
$pdf->SetXY(40, $y2);
$pdf->Cell($lotWidth, 10, $lot . " sqms.", 0, 0, "L");
$pdf->SetFont('', '');
if ($branch_status != "Warehouse" && !($branch_status == "Transfer" && in_array($branch, $warehouses))) {
    switch ($total_banks) {
        case "1":
            $y2 = $y + $startY - 20 + $gap - 30;
            break;
        case "2":
            $y2 = $y + $startY - 20 + $gap - 20;
            break;
        case "3":
            $y2 = $y + $startY - 20 + $gap;
            break;
        case "4":
            $y2 = $y + $startY - 20 + $gap + 10;
            break;
        case "5":
            $y2 = $y + $startY - 20 + $gap + 10;
            break;
        case "6":
            $y2 = $y + $startY - 20 + $gap + 10;
            break;
        case "7":
            $y2 = $y + $startY - 20 + $gap + 13;
            break;
        default:
            $y2 = $y + $startY - 20 + $gap + 20;
    }
} else {
    $y2 = $y + $startY - 20 + $gap - 40;
}
$pdf->SetY($y2);
$pdf->SetXY($x_left, $y2);
$pdf->SetFont("Arial", "I", 11);
$pdf->Cell(15, 10, "Frontage Area:", 0, 0, "L");
$pdf->SetFont("Arial", "", 11);

$pdf->SetFont('', 'B');
$pdf->SetXY(40, $y2);
$pdf->Cell($frontageWidth, 10, $frontage . " sqms.", 0, 0, "L");
$pdf->SetFont('', '');
if ($branch_status != "Warehouse" && !($branch_status == "Transfer" && in_array($branch, $warehouses))) {
    switch ($total_banks) {
        case "1":
            $y2 = $y + $startY - 20 + $gap - 20;
            break;
        case "2":
            $y2 = $y + $startY - 20 + $gap - 10;
            break;
        case "3":
            $y2 = $y + $startY - 20 + $gap + 10;
            break;
        case "4":
            $y2 = $y + $startY - 20 + $gap + 20;
            break;
        case "5":
            $y2 = $y + $startY - 20 + $gap + 20;
            break;
        case "6":
            $y2 = $y + $startY - 20 + $gap + 20;
            break;
        case "7":
            $y2 = $y + $startY - 20 + $gap + 23;
            break;
        default:
            $y2 = $y + $startY - 20 + $gap + 30;
    }
} else {
    $y2 = $y + $startY - 20 + $gap - 30;
}
$pdf->SetY($y2);
$pdf->SetXY($x_left, $y2);
$pdf->SetFont("Arial", "I", 11);
$pdf->Cell(15, 10, "Telco:", 0, 0, "L");
$pdf->SetFont("Arial", "", 11);
$pdf->SetFont('', 'B');

$currentX = 40;
$totalTelcoCount = count($telcom);
$index = 0;
for ($k = 0; $k < $totalTelcoCount; $k++) {
    if (isset($telcom[$k]) && !empty($telcom[$k]) && $telcom[$k] !== null) {
        $telcoWidth = $pdf->GetStringWidth($telcom[$k]);
        $pdf->SetXY($currentX, $y2 + 3);
        $pdf->Cell($telcoWidth, 5, $telcom[$k], 0, 0, "L");
        if ($index < $totalTelcoCount - 1) {
            $pdf->Cell(5, 5, ',', 0, 0, "L");
        }
        $currentX += 2 + $telcoWidth;
    }
    $index++;
}

if (!isset($telco) || empty($telco)) {
    $pdf->SetLeftMargin(40);
    $pdf->Cell(40, 10, "No telco selected", 0, 0, "L");
}

if ($branch_status != "Warehouse" && !($branch_status == "Transfer" && in_array($branch, $warehouses))) {
    switch ($total_banks) {
        case "1":
            $y2 = $y + $startY - 20 + $gap - 10;
            break;
        case "2":
            $y2 = $y + $startY - 20 + $gap;
            break;
        case "3":
            $y2 = $y + $startY - 20 + $gap + 20;
            break;
        case "4":
            $y2 = $y + $startY - 20 + $gap + 30;
            break;
        case "5":
            $y2 = $y + $startY - 20 + $gap + 30;
            break;
        case "6":
            $y2 = $y + $startY - 20 + $gap + 30;
            break;
        case "7":
            $y2 = $y + $startY - 20 + $gap + 35;
            break;
        default:
            $y2 = $y + $startY - 20 + $gap + 40;
    }
} else {
    $y2 = $y - 40 + $startY + $gap;
}

$pdf->SetY($y2);
$pdf->SetXY($x_left, $y2);
$pdf->SetFont('', '');
$pdf->SetFont("Arial", "I", 11);
$pdf->Cell(10, 10, "Remarks:", 0, 0, "L");
$pdf->SetFont("Arial", "", 11);
$pdf->SetFont('', 'B');
if ($branch_status != "Warehouse" && !($branch_status == "Transfer" && in_array($branch, $warehouses))) {
    if ($total_banks >= 8) {
        if (strlen($remarks) > 100) {
            $pdf->SetXY(32, $y2 + 3);
        } else {
            $pdf->SetXY(32, $y2 + 2);
        }
    } else {
        $pdf->SetXY(32, $y2 + 3);
    }
} else {
    $pdf->SetXY(32, $y2 + 3);
}
$pageWidth = $pdf->GetPageWidth(); // Get the total page width
$leftMargin = 40;   // Set left margin (adjust as needed)
$rightMargin = 10;  // Set right margin (adjust as needed)
$availableWidth = $pageWidth - $leftMargin - $rightMargin; // Calculate available width for text

// Set font size (use whatever font and size you're using in your document)
$remarks = preg_replace('/\s+/', ' ', $remarks); // Clean extra spaces
$remarks = trim($remarks); // Trim leading and trailing spaces

if ($branch_status != "Warehouse" && !($branch_status == "Transfer" && in_array($branch, $warehouses))) {
    if (strlen($remarks) > 100) {
        $pdf->SetFont('', 'B', 8);
    } else {
        $pdf->SetFont('', 'B', 11);
    }
} else {
    $pdf->SetFont('', 'B', 11);
}

// Calculate the width of the remarks text
$remarksWidth = $pdf->GetStringWidth($remarks);

// Variable to store the total height taken by remarks (either wrapped or single-line)
$totalHeight = 0;

// Check if the text fits in the available width
if ($remarksWidth > $availableWidth) {
    // If the text is too long, split it manually into lines
    $pdf->SetX($leftMargin); // Set X position to left margin
    if ($excessBank) {
        $pdf->MultiCell($availableWidth, 5, $remarks . " Other banks: " . implode(", ", $excessBank), 0, 'L'); // Wrap text with MultiCell
    } else {
        $pdf->MultiCell($availableWidth, 5, $remarks, 0, 'L'); // Wrap text with MultiCell
    }
    // Calculate how many lines the remarks span
    $lines = $pdf->getY() - $pdf->GetY(); // Calculate the vertical space used by the MultiCell
    $lineHeight = 5;  // The height of a single line (adjust as needed)
    $totalHeight = ceil($lines / $lineHeight) * $lineHeight; // Total height of the wrapped text

} else {
    // If the text fits in one line, print it normally
    $pdf->SetX($leftMargin); // Set X position to left margin
    if (
        $branch_status == "Warehouse" || ($branch_status == "Transfer" && in_array($branch, $warehouses))
    ) {
        $pdf->Cell($availableWidth, 5, $remarks, 0, 0, "L");
    } else {
        if (isset($banks)) {
            if ($excessBank) {
                if ($remarks) {
                    $pdf->Cell($availableWidth, 5, $remarks . ". Other banks: " . implode(", ", $excessBank), 0, 0, "L");
                } else {
                    $pdf->Cell($availableWidth, 5, "Other banks: " . implode(", ", $excessBank), 0, 0, "L");
                }
            } else {
                $pdf->Cell($availableWidth, 5, $remarks, 0, 0, "L");
            }
        } else {
            if ($excessBank) {
                $pdf->Cell($availableWidth, -10, $remarks . ". Other banks: " . implode(", ", $excessBank), 0, 0, "L");
            } else {
                $pdf->Cell($availableWidth, -10, $remarks, 0, 0, "L");
            }
        }
    }
    // Set total height for single-line remarks
    $totalHeight = 5; // Height for the single line
}

if ($status != 'Rejected') {
    if (!empty($map) || !empty($front) || !empty($right) || !empty($rear) || !empty($left) || !empty($landmark)) {
        // NEW PAGE FOR IMAGES
        $pdf->SetTopMargin(0);
        $pdf->AddPage();
        $imagePath = "icons/header-logo.png";
        $imageWidth = 40;
        $imageHeight = 0;

        // Calculate the X position to center the image
        $pageWidth = $pdf->GetPageWidth();
        $x = ($pageWidth - $imageWidth) / 2;

        // Set Y position for the image
        $y = 5;

        $pdf->Image($imagePath, $x, $y, $imageWidth, $imageHeight);
        $pdf->SetY($pdf->GetY() + $imageHeight + 5);

        $pdf->SetY($pdf->GetY() + 30);
        $pdf->SetFont("Arial", "I", 11);
        $pdf->Cell(190, 10, "Google Map View:", 0, 1, "L", false, "");
        $pdf->SetX(110);
        $pdf->Cell(190, -10, "Front View:", 0, 1, "L", false, "");

        // FILE DIRECTORIES
        $dir = "..\users\\" . $user_id . ' - ' . $manager . "\\" . $user_id . ' - ' . $branch . "\\";
        $mapView = $dir . 'map\\' . $map;
        $frontView = $dir . 'front\\' . $front;
        $rightView = $dir . 'right\\' . $right;
        $rearView = $dir . 'rear\\' . $rear;
        $leftView = $dir . 'left\\' . $left;

        $width = 80;
        $height = 60;

        $pdf->Image($mapView, 10, 50, $width, $height);
        $pdf->SetY($pdf->GetY() + $height + 5);
        $pdf->Image($frontView, 110, 50, $width, $height);
        $pdf->SetY($pdf->GetY() + $height + 5);

        $pdf->SetY($pdf->GetY() - 50);
        $pdf->Cell(190, 10, "Right View:", 0, 1, "L", false, "");
        $pdf->SetX(110);
        $pdf->Cell(190, -10, "Rear View:", 0, 1, "L", false, "");
        $pdf->Image($rightView, 10, 130, $width, $height);
        $pdf->SetY($pdf->GetY() + $height + 5);
        $pdf->Image($rearView, 110, 130, $width, $height);
        $pdf->SetY($pdf->GetY() + $height + 5);

        $pdf->SetY($pdf->GetY() - 50);
        $pdf->Cell(190, 10, "Left View:", 0, 1, "L", false, "");
        $pdf->Image($leftView, 10, 210, $width, $height);
        $pdf->SetY($pdf->GetY() + $height + 5);

        // NEW PAGE FOR IMAGES
        $pdf->SetTopMargin(0);
        $pdf->AddPage();
        $imagePath = "icons/header-logo.png";
        $imageWidth = 40;
        $imageHeight = 0;

        // Calculate the X position to center the image
        $pageWidth = $pdf->GetPageWidth();
        $x = ($pageWidth - $imageWidth) / 2;

        // Set Y position for the image
        $y = 5;

        $pdf->Image($imagePath, $x, $y, $imageWidth, $imageHeight);
        $pdf->SetY($pdf->GetY() + $imageHeight + 5);

        $maxWidth = 3;
        $xPos = 10;
        $yPos = 40;
        $imageWidth = 80;
        $imageHeight = 60;
        $spacing = 10;

        for ($i = 0; $i < count($lndmrk); $i++) {
            // Define the full image path
            $landmarkView = $dir . 'landmark\\' . trim($lndmrk[$i]);

            // Check if the image exists before rendering
            if (file_exists($landmarkView)) {
                // Set Y position and render the image
                $pdf->SetY($yPos);
                $pdf->SetX($xPos); // Set X position dynamically

                // Render label with dynamic text
                $pdf->Cell(190, 10, "Landmark " . ($i + 1) . ":", 0, 1, "L", false, "");

                // Render the image with adjusted Y to avoid overlap with the label
                $pdf->Image($landmarkView, $xPos, $yPos + 10, $imageWidth, $imageHeight);

                // Update X position for the next image
                $xPos += $imageWidth + $spacing;

                // If the number of images in one row is reached, reset X and move Y to the next row
                if (($i + 1) % $maxWidth == 0) {
                    $xPos = 10; // Reset X to the starting position
                    $yPos += $imageHeight + $spacing + 10; // Move to the next row (bottom of the first image)
                }

                // If we've placed 2 images in the row, move to the next row for the next image
                if (($i + 1) % 2 == 0 && ($i + 1) % $maxWidth != 0) {
                    $yPos += $imageHeight + $spacing + 10; // Move to the next row after the 2nd image
                    $xPos = 10; // Reset X to the starting position for the next row
                }
            } else {
                // If image does not exist, print the error message with the full path for debugging
                $pdf->Cell(190, 10, "Image not found for Landmark " . ($i + 1) . " (Path: " . $landmarkView . ")", 0, 1, "L", false, "");
            }
        }
        $y = 50;

        if (count($lndmrk) == 3) {
            $pdf->SetXY(10, $y + 80);
            $pdf->Cell(20, 145, "Prepared By:", 0, 0, "L");
        } else {
            $pdf->SetXY(10, $y);
            $pdf->Cell(20, 170, "Prepared By:", 0, 0, "L");
        }
        $pdf->SetFont("Arial", "", 11);

        $pdf->SetFont('', ''); // Normal font
        if (count($lndmrk) == 3) {
            $pdf->SetXY(10, $y + 120);
        } else {
            $pdf->SetXY(10, $y + 50);
        }
        $pdf->SetFont('', 'U'); // Underline font
        $pdf->Cell(0, 90, $manager, 0, 0, "L");
        $pdf->SetFont('', '');

        $regionY = $pdf->GetY() + 5;
        $pdf->SetXY(10, $regionY);

        // Print the region
        $pdf->Cell(0, 90, $region, 0, 0, "L");
    }
}
$width = 80;
$height = 60;
ob_end_clean();
$pdf->Output('', $branch . ".pdf");

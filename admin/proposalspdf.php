<?php

include("config.php");

require("../dompdf/dompdf/autoload.inc.php");

use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('defaultFont', 'Arial');
$options->set('isHtml5ParserEnabled', true);
$options->set('isPhpEnabled', true);
$options->set('isRemoteEnabled', true);
$options->set('chroot', realpath(''));
$dompdf = new Dompdf($options);

$bootstrap_css = file_get_contents('../lib/css/bootstrap.min.css');
$bootstrap_js = file_get_contents('../lib/js/bootstrap.bundle.min.js');
$html = '
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User\'s Accounts</title>

    <link rel="icon" href="icons/logo.jpg"/>

    <script src="' . $bootstrap_js . '"></script>
    <style>
    body, p {
            margin: 0;
            font-family: Arial, sans-serif;
        }
        ' . $bootstrap_css . '
        table {
            width: 100%;
            border-collapse: collapse
        }
        table th, table td {
            border: 1px solid #dee2e6;
            padding: .25rem;
            text-align:left;
        }
        table th {
            background-color: #f8f9fa;
            color: #495057;
        }
            table tbody tr:nth-child(even) {
    background-color: #f2f2f2;
  }
    table thead th {
    background-color: #495057;
    color: #f2f2f2;
  }
    .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 12px;
            color: #555;
        }
           .watermark {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1000;
            opacity: 0.3; /* Adjust transparency */
            background-size: cover;
        } 
    </style>
</head>
<body>
<h1 class="text-center fw-bold text-secondary">Branch Proposals</h1>
<div class="d-block mx-auto text-center">
<small>As of ' . date("F Y") . '</small>
</div>
    <div>
    <hr class="divider">
    <div class="table-responsive-sm">
    <table class="table table-striped w-100 table-auto shadow-sm table-bordered">
      <thead class="text-start">
        <tr>
            <th>ID</th>
            <th>Regional Manager</th>
            <th>Branch Name</th>
            <th>Province</th>
            <th>Municipality</th>
            <th>Baranggay</th>
            <th>Status</th>
            <th>Date Modified</th>
        </tr>
      </thead>';

$data = $conn->query("SELECT id, manager, branch, province, municipality, brgy, status, created FROM form ORDER BY id");
$data->execute();
foreach ($data as $user) {

    $date = date('F d, Y', strtotime($user['created']));
    $html .= '
    <tbody>
    <tr>
        <td>' . $user['id'] . '</td>
        <td>' . $user['manager'] . '</td>
        <td>' . $user['branch'] . '</td>
        <td>' . $user['province'] . '</td>
        <td>' . $user['municipality'] . '</td>
        <td>' . $user['brgy'] . '</td>
        <td>' . $user['status'] . '</td>
        <td>' . $date . '</td>
    </tr>
    
    </tbody>
    ';
}
$html .= '
    </table>
    </div>
    </div>
    <img src="./icons/iap.jpg" class="watermark" />
    <div class="footer">
        &copy; ' . date("Y") . ' Imperial Appliance Plaza. All rights reserved.
    </div>
</body>
';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$fileName = str_replace(" ", " ", "Branch Proposals");
$dompdf->stream($fileName, array('Attachment' => 0));

$pdf = $dompdf->output();
$renamedFile = $fileName . ".pdf";

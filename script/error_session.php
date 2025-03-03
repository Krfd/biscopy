<?php
// Start the session
session_start();

// Check if the value is passed via POST
if (isset($_POST['frontage'])) {
    $frontageValue = $_POST['frontage'];
    $_SESSION['frontage'] = $frontageValue;
    echo $_SESSION['frontage'];
    exit();
}

if (isset($_POST['lot'])) {
    $lotValue = $_POST['lot'];
    $_SESSION['lot'] = $lotValue;
    echo $_SESSION['lot'];
    exit();
}

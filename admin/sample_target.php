<?php

// $currentDate = date("F, Y");

// $currentDate = date("F, Y", strtotime("+24 months"));
// echo $currentDate;


// $month = 3;  // Number of months you want to add (example)
// $currentMonth = date("F");  // Current month as a full month name (e.g., "January")
// $currentYear = date("Y");  // Current year

// // Add $month months to the current date
// $newDate = strtotime("+" . $month . " months");

// // Get the new month and year from the modified date
// $newMonth = date("F", $newDate);  // Month name (e.g., "April")
// $newYear = date("Y", $newDate);   // Year (e.g., "2025")

// echo "New Month: " . $newMonth;
// echo "<br>";
// echo "New Year: " . $newYear;

$currentMonth = date("F");
$currentYear = date("Y");

$inputDate = date($currentMonth . ', ' . $currentYear);

$targetMonth = date("F", strtotime("+2 months"));
$targetYear = date("Y", strtotime("+1 year"));

$targetDate = date($targetMonth . ', ' . $targetYear);

if ($inputDate < $targetDate) {
    echo "Less than target";
} else {
    echo "Above or equal to target date";
}

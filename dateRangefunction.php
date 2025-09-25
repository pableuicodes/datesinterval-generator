<?php
function isDateInRange($inputDate, $from, $to) {
    // Convert to DateTime objects
    $date  = new DateTime($inputDate);
    $start = new DateTime($from);
    $end   = new DateTime($to);

    // Check if input date is within range (inclusive)
    return ($date >= $start && $date <= $end);
}

// Example usage:
$from = "2025-09-01";
$to   = "2025-09-30";

var_dump(isDateInRange("2025-09-15", $from, $to)); // true
var_dump(isDateInRange("2025-10-01", $from, $to)); // false
?>

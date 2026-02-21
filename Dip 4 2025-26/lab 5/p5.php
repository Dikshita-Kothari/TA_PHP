<?php
$year = 2024; 
  if (($year % 4 === 0 && $year % 100 !== 0) || ($year % 400 === 0)) {
        return "Yes, $year is a leap year.";
    } else {
        return "No, $year is not a leap year.";
    }

?>
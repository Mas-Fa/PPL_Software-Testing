<?php
//File: test_age.php
require_once "Validator.php";

//Test Case 1: Umur valid
try {
    $result = validateAge(25);
    echo "PASS: Umur 25 diterima <br>";
} catch (Exception $e) {
    echo "FAIL: Umur 25 tidak diterima. Error: " . $e->getMessage(). "<br>";
}

//Test Case 3: Umur negatif
try {
    $result = validateAge(-5);
    echo "FAIL: Umur -5 seharusnya ditolak<br>";
} catch (Exception $e) {
    echo "PASS: Umur -5 ditolak. Error: " . $e->getMessage(). "<br>";
}
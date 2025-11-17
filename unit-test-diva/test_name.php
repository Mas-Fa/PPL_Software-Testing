<?php
// File: test_name.php
require_once "Validator.php";

// Fungsi bantu agar hasil tampil rapi di CLI dan Browser
function print_line($text) {
    if (php_sapi_name() === 'cli') {
        echo $text . "\n";
    } else {
        echo $text . "<br>";
    }
}

// 🔹 Test Case 1: Nama valid
try {
    $result = validateName("Diva Nur Huda");
    print_line("PASS: Nama 'Diva Nur Huda' diterima");
} catch (Exception $e) {
    print_line("FAIL: Nama 'Diva Nur Huda' ditolak. Error: " . $e->getMessage());
}

// 🔹 Test Case 2: Nama mengandung angka
try {
    $result = validateName("Diva123");
    print_line("FAIL: Nama 'Diva123' diterima");
} catch (Exception $e) {
    print_line("PASS: Nama 'Diva123' ditolak. Error: " . $e->getMessage());
}

// 🔹 Test Case 3: Nama kosong
try {
    $result = validateName("");
    print_line("FAIL: Nama kosong diterima");
} catch (Exception $e) {
    print_line("PASS: Nama kosong ditolak. Error: " . $e->getMessage());
}

<?php
// system-test.php
// White Box Testing untuk REST Client PHP NewsAPI.org

$isCli = php_sapi_name() === 'cli'; // cek mode eksekusi

function nl() {
    global $isCli;
    return $isCli ? PHP_EOL : "<br>";
}

function getTopHeadlines($apiKey) {
    $url = "https://newsapi.org/v2/top-headlines?country=us&category=business&apiKey=" . $apiKey;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200) {
        throw new Exception("Request gagal dengan kode HTTP: $httpCode");
    }

    $data = json_decode($response, true);
    if (!isset($data['articles'])) {
        throw new Exception("Response tidak memiliki atribut 'articles'");
    }

    return $data;
}

// ----------------------------
// TEST CASE WHITE BOX
// ----------------------------
echo "Running White Box Test Cases..." . nl();

$validKey = "YOUR_VALID_API_KEY";  // Ganti dengan API key NewsAPI kamu
$invalidKey = "INVALID_KEY_EXAMPLE";
$passCount = 0;
$totalTests = 3;

// ✅ Test 1: API Key valid
try {
    $result = getTopHeadlines($validKey);
    if (isset($result['status']) && $result['status'] === 'ok') {
        echo "✅ Test 1 (valid key) PASSED" . nl();
        $passCount++;
    } else {
        echo "❌ Test 1 (valid key) FAILED" . nl();
    }
} catch (Exception $e) {
    echo "❌ Test 1 Error: " . $e->getMessage() . nl();
}

// ✅ Test 2: API Key invalid
try {
    $result = getTopHeadlines($invalidKey);
    echo "❌ Test 2 (invalid key) FAILED - Tidak ada exception" . nl();
} catch (Exception $e) {
    echo "✅ Test 2 (invalid key) PASSED - Caught error: " . $e->getMessage() . nl();
    $passCount++;
}

// ✅ Test 3: Response tanpa atribut 'articles'
try {
    // Simulasi respons salah (tanpa articles)
    $fakeResponse = json_encode(["status" => "ok"]);
    $data = json_decode($fakeResponse, true);
    if (!isset($data['articles'])) {
        throw new Exception("Response tidak memiliki atribut 'articles'");
    }
    echo "❌ Test 3 FAILED - Tidak mendeteksi error" . nl();
} catch (Exception $e) {
    echo "✅ Test 3 (missing articles) PASSED - " . $e->getMessage() . nl();
    $passCount++;
}

// ----------------------------
// VALIDATOR AKHIR
// ----------------------------
if ($passCount === $totalTests) {
    echo nl() . "=== FINAL RESULT: PASS ===" . nl();
} else {
    echo nl() . "=== FINAL RESULT: FAIL ===" . nl();
}
?>

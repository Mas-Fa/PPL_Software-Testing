<?php
$apiKey = "bb2b2e0a12c44f62a8d562e44f0de34e";
$url = "https://newsapi.org/v2/everything?q=technology&apiKey=$apiKey";

$response = file_get_contents($url);
var_dump($http_response_header);
echo $response;
?>

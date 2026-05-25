<?php
header('Content-Type: text/plain; charset=utf-8');

$apiKey = 'AIzaSyAdi_Dh-xfSYHpfvpv55h2guvcPrt3DBF4';

echo "=== 1. KIỂM TRA KẾT NỐI MẠNG XAMPP ===\n";
$test_connect = @fsockopen("www.google.com", 80, $errno, $errstr, 5);
if ($test_connect) {
    echo "SẠCH: XAMPP có thể kết nối ra internet.\n";
    fclose($test_connect);
} else {
    echo "LỖI: XAMPP đang bị Firewall hoặc mạng chặn không cho ra ngoài ($errstr).\n";
}

echo "\n=== 2. KIỂM TRA PHIÊN BẢN CURL ===\n";
$cv = curl_version();
echo "Phiên bản cURL: " . $cv['version'] . "\n";
echo "Hỗ trợ SSL: " . $cv['ssl_version'] . "\n";

echo "\n=== 3. THỬ GỌI AI (DEBUG RAW) ===\n";
// Sử dụng endpoint và model có khả năng thành công cao nhất cho v1beta
$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $apiKey;

$payload = json_encode([
    "contents" => [["parts" => [["text" => "Xin chào, đây là test kết nối."]]]]
]);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
curl_setopt($ch, CURLOPT_VERBOSE, true); // Bật chế độ chi tiết

$verbose = fopen('php://temp', 'w+');
curl_setopt($ch, CURLOPT_STDERR, $verbose);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if(curl_errno($ch)) {
    echo "LỖI CURL THẬT SỰ: " . curl_error($ch) . "\n";
}

echo "HTTP CODE: " . $httpCode . "\n";
echo "PHẢN HỒI THÔ: " . $response . "\n";

echo "\n=== 4. NHẬT KÝ KẾT NỐI (VERBOSE) ===\n";
rewind($verbose);
echo stream_get_contents($verbose);
fclose($verbose);
curl_close($ch);
?>
<?php
// ==================== API 代理 api_proxy.php ====================
// 作用：调用远程ISBN接口，返回原始JSON数据
if (basename($_SERVER['PHP_SELF']) == 'api_proxy.php') {
    header('Content-Type: application/json');
    $isbn = $_GET['isbn'] ?? '';
    if (!$isbn) {
        http_response_code(400);
        echo json_encode(['error' => '缺少ISBN参数']);
        exit;
    }
// 此处改为你自己的图书查找API“ urlencode($isbn)”为书的isbn
    $url = "API请求地址" . urlencode($isbn) . "后缀等，如APIkey";
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_SSL_VERIFYPEER => false
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($httpCode == 200) {
        echo $response;
    } else {
        http_response_code(500);
        echo json_encode(['error' => '远程API请求失败']);
    }
    exit;
}
?>
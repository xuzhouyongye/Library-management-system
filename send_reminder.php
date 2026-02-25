<?php
/**
 * 发送借阅提醒短信（最终稳定版）
 * 确保任何错误都输出 JSON，绝不输出 HTML。
 */

// 强制关闭所有错误输出到屏幕，改为记录日志（可选）
// 开发时可注释掉下面两行以查看错误
// ini_set('display_errors', 0);
// ini_set('log_errors', 1);
// 开发时可临时开启错误显示（但确保格式为 text/plain 查看）
// 这里我们保留严格模式，所有错误由 try-catch 捕获并转为 JSON

require __DIR__ . '/config.php';          // 数据库配置
require __DIR__ . '/vendor/autoload.php'; // 腾讯云 SDK

use TencentCloud\Common\Credential;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Profile\HttpProfile;
use TencentCloud\Sms\V20210111\SmsClient;
use TencentCloud\Sms\V20210111\Models\SendSmsRequest;

// 腾讯云短信配置（与您提供的一致）
define('SMS_SECRET_ID', '腾讯云SECRET_ID');
define('SMS_SECRET_KEY', '腾讯云SECRET_KEY');
define('SMS_APP_ID', '腾讯云短信应用APPID');
define('SMS_SIGN_NAME', '签名');
define('SMS_TEMPLATE_ID', '模版ID'); // 请确认该模板为固定内容（无变量）

// 确保输出 JSON
header('Content-Type: application/json');

// 清理所有之前可能输出的内容（防止有空格或BOM）
if (ob_get_level()) ob_clean();

try {
    // 1. 获取 POST 参数
    $daysBefore = isset($_POST['days_before']) ? intval($_POST['days_before']) : 0;
    $overdue    = isset($_POST['overdue']) ? true : false;

    if ($daysBefore <= 0 && !$overdue) {
        throw new Exception('请至少选择一个提醒对象');
    }

    // 2. 检查数据库连接
    if (!isset($pdo) || !$pdo) {
        throw new Exception('数据库连接失败（PDO 对象不存在）');
    }

    // 3. 构建查询条件
    $conditions = [];
    $params = [];

    if ($daysBefore > 0) {
        // 注意：这里使用了命名占位符，避免与后面的占位符冲突
        $conditions[] = "DATE_ADD(r.borrow_time, INTERVAL r.borrow_days DAY) 
                         BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL :days DAY)";
        $params[':days'] = $daysBefore;
    }
    if ($overdue) {
        $conditions[] = "DATE_ADD(r.borrow_time, INTERVAL r.borrow_days DAY) < CURDATE()";
    }

    // 重要：请根据您的数据库实际字段名修改下面的 borrower_phone
    // 如果字段名不是 borrower_phone，请修改为正确的名称（如 phone、borrow_phone 等）
    $sql = "SELECT DISTINCT r.borrower_phone AS phone
            FROM borrow_records r
            WHERE r.return_time IS NULL AND (" . implode(' OR ', $conditions) . ")";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($users)) {
        throw new Exception('没有符合条件的用户');
    }

    // 4. 初始化腾讯云客户端
    $cred = new Credential(SMS_SECRET_ID, SMS_SECRET_KEY);
    $httpProfile = new HttpProfile();
    $httpProfile->setEndpoint('sms.tencentcloudapi.com');
    $clientProfile = new ClientProfile();
    $clientProfile->setHttpProfile($httpProfile);
    $client = new SmsClient($cred, 'ap-guangzhou', $clientProfile);

    $successCount = 0;
    $failCount = 0;
    $errors = [];

    foreach ($users as $user) {
        $phone = $user['phone'];  // 注意上面 AS phone

        // 格式化手机号（国内号码加 +86）
        if (!preg_match('/^\+\d+/', $phone)) {
            $phone = '+86' . ltrim($phone, '0');
        }

        $req = new SendSmsRequest();
        $req->SmsSdkAppId = SMS_APP_ID;
        $req->SignName = SMS_SIGN_NAME;
        $req->TemplateId = SMS_TEMPLATE_ID;
        $req->PhoneNumberSet = [$phone];
        // 模板无变量，故不设置 TemplateParamSet

        try {
            $resp = $client->SendSms($req);
            $successCount++;
        } catch (Exception $e) {
            $failCount++;
            $errors[] = "手机号 {$phone} 失败：" . $e->getMessage();
            // 可选：记录错误日志
            error_log('短信发送失败：' . $e->getMessage() . ' 手机号：' . $phone);
        }
    }

    echo json_encode([
        'success' => true,
        'message' => "发送完成，成功 {$successCount} 条，失败 {$failCount} 条",
        'errors'  => $errors
    ]);

} catch (Throwable $e) {
    // 捕获所有异常和错误，确保返回 JSON
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
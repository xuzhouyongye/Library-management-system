<?php
/**
 * 单个借阅记录发送提醒短信
 * 接收 POST 参数：
 *   record_id: 借阅记录ID (必填)
 * 返回 JSON
 */
require __DIR__ . '/config.php';
require __DIR__ . '/vendor/autoload.php';

use TencentCloud\Common\Credential;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Profile\HttpProfile;
use TencentCloud\Sms\V20210111\SmsClient;
use TencentCloud\Sms\V20210111\Models\SendSmsRequest;

// 腾讯云短信配置
define('SMS_SECRET_ID', '');
define('SMS_SECRET_KEY', '');
define('SMS_APP_ID', '');
define('SMS_SIGN_NAME', '');
define('SMS_TEMPLATE_ID', ''); // 固定内容模板，无变量

header('Content-Type: application/json');
if (ob_get_level()) ob_clean();

try {
    // 1. 获取并验证参数
    $recordId = isset($_POST['record_id']) ? intval($_POST['record_id']) : 0;
    if ($recordId <= 0) {
        throw new Exception('无效的借阅记录ID');
    }

    // 2. 查询借阅记录，获取手机号（确保记录存在且未归还，可选）
    $stmt = $pdo->prepare("SELECT borrower_phone FROM borrow_records WHERE id = ?");
    $stmt->execute([$recordId]);
    $record = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$record) {
        throw new Exception('借阅记录不存在');
    }

    $phone = $record['borrower_phone'];
    if (empty($phone)) {
        throw new Exception('该记录没有手机号');
    }

    // 3. 格式化手机号（国内号码加 +86）
    if (!preg_match('/^\+\d+/', $phone)) {
        $phone = '+86' . ltrim($phone, '0');
    }

    // 4. 初始化腾讯云客户端
    $cred = new Credential(SMS_SECRET_ID, SMS_SECRET_KEY);
    $httpProfile = new HttpProfile();
    $httpProfile->setEndpoint('sms.tencentcloudapi.com');
    $clientProfile = new ClientProfile();
    $clientProfile->setHttpProfile($httpProfile);
    $client = new SmsClient($cred, 'ap-guangzhou', $clientProfile);

    // 5. 发送短信
    $req = new SendSmsRequest();
    $req->SmsSdkAppId = SMS_APP_ID;
    $req->SignName = SMS_SIGN_NAME;
    $req->TemplateId = SMS_TEMPLATE_ID;
    $req->PhoneNumberSet = [$phone];
    // 无变量模板，不设置 TemplateParamSet

    $resp = $client->SendSms($req);

    echo json_encode([
        'success' => true,
        'message' => '提醒短信发送成功'
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => '发送失败：' . $e->getMessage()
    ]);
}
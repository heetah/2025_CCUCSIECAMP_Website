<?php
// 設置響應頭，告訴瀏覽器返回的是JSON格式
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // 在實際部署時應限制來源
header('Access-Control-Allow-Methods: GET');

// 日誌記錄（使用try-catch以避免寫入錯誤）
try {
    $logFile = __DIR__ . '/search_log.txt';
    $clientIP = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'unknown';
    $timestamp = date('Y-m-d H:i:s');
    $requestData = json_encode($_GET);
    @file_put_contents($logFile, "[$timestamp] IP: $clientIP Request: $requestData\n", FILE_APPEND);
} catch (Exception $e) {
    // 捕獲寫入錯誤但不影響主要功能
}

// 獲取查詢參數
$name = isset($_GET['name']) ? trim($_GET['name']) : '';

// 驗證輸入
if (empty($name)) {
    sendResponse(false, '請提供查詢姓名');
    exit;
}

// 載入報名資料（實際應用中應從數據庫獲取）
$registeredPeople = [
    [
        'name' => '張軒閩', 
        'school' => '高雄市私立復華高級中學',
        'type' => '早鳥個人報名',
        'payment_status' => '已繳費',
        'fee' => 6000
    ],
    [
        'name' => '顏志丞', 
        'school' => '中正高工',
        'type' => '早鳥個人報名',
        'payment_status' => '已繳費',
        'fee' => 6000
    ],
    [
        'name' => '高佑佳', 
        'school' => '斗六高中',
        'type' => '早鳥個人報名',
        'payment_status' => '已繳費',
        'fee' => 6000
    ],
    [
        'name' => '蘇冠瑜', 
        'school' => '台中清水高中',
        'type' => '早鳥個人報名',
        'payment_status' => '已繳費',
        'fee' => 6000
    ],
    [
        'name' => '郭品杰', 
        'school' => '成德高中',
        'type' => '早鳥個人報名',
        'payment_status' => '未繳費',
        'fee' => 6000
    ],
    [
        'name' => '徐翊嘉', 
        'school' => '六家高中',
        'type' => '清寒報名',
        'payment_status' => '已繳費',
        'fee' => 3000
    ],
    [
        'name' => '吳東橙', 
        'school' => '黎明中學',
        'type' => '早鳥個人報名',
        'payment_status' => '未繳費',
        'fee' => 6000
    ],
    [
        'name' => '林子暘', 
        'school' => '北港高中',
        'type' => '一般個人報名',
        'payment_status' => '未繳費',
        'fee' => 7000
    ],
    [
        'name' => '卓佑恩', 
        'school' => '高雄市立鳳新高中',
        'type' => '一般個人報名',
        'payment_status' => '未繳費',
        'fee' => 7000
    ],
    [
        'name' => '黃宥明', 
        'school' => '國立中興大學附屬中學',
        'type' => '一般個人報名',
        'payment_status' => '未繳費',
        'fee' => 7000
    ],
    [
        'name' => '莊雅雯', 
        'school' => '慈大附中',
        'type' => '一般個人報名',
        'payment_status' => '未繳費',
        'fee' => 7000
    ],
    [
        'name' => '沈晴禾', 
        'school' => '新營高中',
        'type' => '一般個人報名',
        'payment_status' => '已繳費',
        'fee' => 7000
    ],
    [
        'name' => '李沂芩',
        'school' => '台南女中',
        'type' => '一般團體報名',
        'payment_status' => '已繳費',
        'fee' => 6000
    ],
    [
        'name' => '李韋辰', 
        'school' => '松山高中',
        'type' => '一般個人報名',
        'payment_status' => '已繳費',
        'fee' => 6500
    ],
    [
        'name' => '謝沛樺',
        'school' => '台南女中',
        'type' => '一般個人報名',
        'payment_status' => '已繳費',
        'fee' => 7000
    ],
    [
        'name' => '黃奕慈',
        'school' => '台南女中',
        'type' => '一般個人報名',
        'payment_status' => '已繳費',
        'fee' => 7000
    ],
    [
        'name' => '曾忻',
        'school' => '台南女中',
        'type' => '一般團體報名',
        'payment_status' => '已繳費',
        'fee' => 6000
    ],
    [
        'name' => '蔡承訓',
        'school' => '嘉義高中',
        'type' => '一般個人報名',
        'payment_status' => '已繳費',
        'fee' => 7000
    ],
    [
        'name' => '吳研菁',
        'school' => '台南女中',
        'type' => '一般團體報名',
        'payment_status' => '已繳費',
        'fee' => 6000
    ],
    [
        'name' => '方詠雋',
        'school' => '南光高中',
        'type' => '一般個人報名',
        'payment_status' => '已繳費',
        'fee' => 7000
    ],
    [
        'name' => '張哲瑋',
        'school' => '精誠高中',
        'type' => '一般個人報名',
        'payment_status' => '未繳費',
        'fee' => 7000
    ],
    [
        'name' => '吳鎧全',
        'school' => '泰山高中',
        'type' => '一般個人報名',
        'payment_status' => '未繳費',
        'fee' => 7000
    ],
    [
        'name' => '林恩誼',
        'school' => '沙鹿國中',
        'type' => '一般個人報名',
        'payment_status' => '已繳費',
        'fee' => 7000
    ],
    [
        'name' => '許庭禎',
        'school' => '溪湖高中',
        'type' => '一般個人報名',
        'payment_status' => '已繳費',
        'fee' => 7000
    ],
    [
        'name' => '徐斐薇',
        'school' => '嘉義女中',
        'type' => '一般個人報名',
        'payment_status' => '已繳費',
        'fee' => 7000
    ],
    [
        'name' => '蔡曜宇',
        'school' => '家齊高中',
        'type' => '一般個人報名',
        'payment_status' => '已繳費',
        'fee' => 7000
    ],
    [
        'name' => '謝政軒',
        'school' => '辭修高中',
        'type' => '一般團體報名',
        'payment_status' => '已繳費',
        'fee' => 6000
    ],
    [
        'name' => '吳冠頡',
        'school' => '辭修高中',
        'type' => '一般團體報名',
        'payment_status' => '已繳費',
        'fee' => 6000
    ],
    [
        'name' => '黃進男',
        'school' => '北港高中',
        'type' => '清寒報名',
        'payment_status' => '未繳費',
        'fee' => 3000
    ],
    [
        'name' => '鄭達德',
        'school' => '虎尾高中',
        'type' => '一般團體報名',
        'payment_status' => '已繳費',
        'fee' => 6000
    ],
    [
        'name' => '林均澄',
        'school' => '虎尾高中',
        'type' => '一般團體報名',
        'payment_status' => '已繳費',
        'fee' => 6000
    ],
    [
        'name' => '陳柏言',
        'school' => '虎尾高中',
        'type' => '一般團體報名',
        'payment_status' => '已繳費',
        'fee' => 6000
    ],
    [
        'name' => '郭嘉祐',
        'school' => '嘉華中學',
        'type' => '一般團體報名',
        'payment_status' => '未繳費',
        'fee' => 6000
    ],
    [
        'name' => '許丞葦',
        'school' => '嘉華中學',
        'type' => '一般團體報名',
        'payment_status' => '未繳費',
        'fee' => 6000
    ],
    [
        'name' => '劉畇甫',
        'school' => '嘉華中學',
        'type' => '一般團體報名',
        'payment_status' => '未繳費',
        'fee' => 6000
    ],
    [
        'name' => '陳宥妘',
        'school' => '竹南高中',
        'type' => '一般個人報名',
        'payment_status' => '已繳費',
        'fee' => 7000
    ],
    [
        'name' => '楊濬銘',
        'school' => '中和高中',
        'type' => '一般個人報名',
        'payment_status' => '已繳費',
        'fee' => 7000
    ],
    [
        'name' => '陳冠臣',
        'school' => '中和高中',
        'type' => '一般個人報名',
        'payment_status' => '已繳費',
        'fee' => 7000
    ],
    [
        'name' => '巫昕澔',
        'school' => '溪湖國中',
        'type' => '一般個人報名',
        'payment_status' => '已繳費',
        'fee' => 7000
    ],
    [
        'name' => '陳又僖',
        'school' => '嘉華中學',
        'type' => '一般個人報名',
        'payment_status' => '已繳費',
        'fee' => 7000
    ],
    [
        'name' => '侯宇謙',
        'school' => '大直高中',
        'type' => '一般個人報名',
        'payment_status' => '已繳費',
        'fee' => 7000
    ],
    [
        'name' => '簡靖翰',
        'school' => '嘉華中學',
        'type' => '一般團體報名',
        'payment_status' => '已繳費',
        'fee' => 6000
    ],
    [
        'name' => '林紀勝',
        'school' => '嘉華中學',
        'type' => '一般團體報名',
        'payment_status' => '已繳費',
        'fee' => 6000
    ],
    [
        'name' => '蘇展翊',
        'school' => '嘉華中學',
        'type' => '一般團體報名',
        'payment_status' => '已繳費',
        'fee' => 6000
    ],
    [
        'name' => '朱育維',
        'school' => '武陵高中',
        'type' => '一般個人報名',
        'payment_status' => '已繳費',
        'fee' => 7000
    ],
    [
        'name' => '劉力維',
        'school' => '辭修高中',
        'type' => '一般團體報名',
        'payment_status' => '已繳費',
        'fee' => 6000
    ],
    [
        'name' => '謝秉桓',
        'school' => '輔仁中學',
        'type' => '一般個人報名',
        'payment_status' => '已繳費',
        'fee' => 7000
    ],
    [
        'name' => '資工營',
        'school' => '中正大學',
        'type' => '一般個人報名',
        'payment_status' => '已繳費',
        'fee' => 7000
    ]
    
    
];

// 僅根據姓名查找並返回單個用戶數據
$found = false;
$personData = null;

foreach ($registeredPeople as $person) {
    if ($person['name'] === $name) {
        $found = true;
        $personData = [
            'name' => $person['name'],
            'school' => $person['school'],
            'type' => $person['type'],
            'payment_status' => $person['payment_status'],
            'fee' => $person['fee']
        ];
        break; // 找到後立即停止循環
    }
}

// 返回響應
if ($found) {
    // 只返回查詢對象的數據，不傳輸其他人的信息
    sendResponse(true, '查詢成功', $personData);
} else {
    sendResponse(false, "很抱歉，未找到 $name 的報名記錄。");
}

/**
 * 發送JSON格式的響應
 * @param bool $success 是否成功
 * @param string $message 消息內容
 * @param array $data 可選數據
 */
function sendResponse($success, $message, $person = null) {
    $response = [
        'success' => $success,
        'message' => $message
    ];
    
    if ($person !== null) {
        $response['person'] = $person;
    }
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}
?> 
<?php
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data || !isset($data['name']) || !isset($data['address']) || !isset($data['phone']) || !isset($data['amount'])) {
        echo json_encode(['success' => false, 'error' => 'Missing required fields']);
        exit;
    }
    // ตัวอย่าง: บันทึกข้อมูลลงไฟล์ (หรือฐานข้อมูล)
    $order = [
        'name' => $data['name'],
        'address' => $data['address'],
        'phone' => $data['phone'],
        'amount' => $data['amount'],
        'shoe' => $data['shoe'],
        'price' => $data['price'],
        'size' => $data['size'],
        'color' => $data['color'],
        'time' => date('Y-m-d H:i:s')
    ];
    $orders = [];
    $file = __DIR__ . '/orders.json';
    if (file_exists($file)) {
        $orders = json_decode(file_get_contents($file), true) ?: [];
    }
    $orders[] = $order;
    file_put_contents($file, json_encode($orders, JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT));
    echo json_encode(['success' => true, 'order' => $order]);
    exit;
}
echo json_encode(['success' => false, 'error' => 'Invalid request']);

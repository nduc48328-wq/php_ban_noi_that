<?php
require_once __DIR__ . '/../core/config.php';

header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';

// Load JSON data
$json_file = __DIR__ . '/../assets/data/addresses.json';
if (!file_exists($json_file)) {
    http_response_code(404);
    echo json_encode(['error' => 'Dữ liệu địa chỉ không tìm thấy']);
    exit;
}

$data = json_decode(file_get_contents($json_file), true);
$provinces = $data['data'] ?? [];

if ($action === 'provinces') {
    // Lấy danh sách tỉnh/thành phố
    $result = [];
    foreach ($provinces as $p) {
        $result[] = ['id' => $p['id'], 'name' => $p['name']];
    }
    echo json_encode($result);
    
} elseif ($action === 'districts') {
    // Lấy danh sách quận/huyện theo tỉnh
    $province_id = intval($_GET['province_id'] ?? 0);
    $result = [];
    
    foreach ($provinces as $p) {
        if ($p['id'] == $province_id) {
            foreach ($p['districts'] as $d) {
                $result[] = ['id' => $d['id'], 'name' => $d['name']];
            }
            break;
        }
    }
    echo json_encode($result);
    
} elseif ($action === 'wards') {
    // Lấy danh sách phường/xã theo quận
    $province_id = intval($_GET['province_id'] ?? 0);
    $district_id = intval($_GET['district_id'] ?? 0);
    $result = [];
    
    foreach ($provinces as $p) {
        if ($p['id'] == $province_id) {
            foreach ($p['districts'] as $d) {
                if ($d['id'] == $district_id) {
                    foreach ($d['wards'] as $w) {
                        $result[] = ['id' => $w['id'], 'name' => $w['name']];
                    }
                    break;
                }
            }
            break;
        }
    }
    echo json_encode($result);
    
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Action không hợp lệ']);
}
?>

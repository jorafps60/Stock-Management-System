<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// ── Main API URL (Node.js) ──
define('MAIN_API', 'http://localhost:3000/api');

// Helper: GET from Main API
function apiGet($endpoint) {
    $ch = curl_init(MAIN_API . $endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $result = curl_exec($ch);
    curl_close($ch);
    return json_decode($result, true);
}

// Helper: POST to Main API
function apiPost($endpoint, $data) {
    $ch = curl_init(MAIN_API . $endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    $result = curl_exec($ch);
    curl_close($ch);
    return json_decode($result, true);
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch($action) {

    // ==================
    // PRODUCTS / ITEMS
    // ==================
    case 'get_products':
        echo json_encode(apiGet('/products'));
        break;

    case 'add_product':
        $body = json_decode(file_get_contents('php://input'), true);
        if (!$body) { echo json_encode(['error' => 'Invalid JSON']); exit; }
        echo json_encode(apiPost('/products', $body));
        break;

    // ==================
    // SUPPLIERS
    // ==================
    case 'get_suppliers':
        echo json_encode(apiGet('/suppliers'));
        break;

    case 'add_supplier':
        $body = json_decode(file_get_contents('php://input'), true);
        if (!$body) { echo json_encode(['error' => 'Invalid JSON']); exit; }
        echo json_encode(apiPost('/suppliers', $body));
        break;

    // ==================
    // SALES
    // ==================
    case 'get_sales':
        echo json_encode(apiGet('/sales'));
        break;

    case 'add_sale':
        $body = json_decode(file_get_contents('php://input'), true);
        if (!$body) { echo json_encode(['error' => 'Invalid JSON']); exit; }
        echo json_encode(apiPost('/sales', $body));
        break;

    // ==================
    // PURCHASES
    // ==================
    case 'get_purchases':
        echo json_encode(apiGet('/purchases'));
        break;

    case 'add_purchase':
        $body = json_decode(file_get_contents('php://input'), true);
        if (!$body) { echo json_encode(['error' => 'Invalid JSON']); exit; }
        echo json_encode(apiPost('/purchases', $body));
        break;

    // ==================
    // STOCK
    // ==================
    case 'get_stock':
        echo json_encode(apiGet('/stock'));
        break;

    // ==================
    // CUSTOMERS
    // ==================
    case 'get_customers':
        echo json_encode(apiGet('/customers'));
        break;

    case 'add_customer':
        $body = json_decode(file_get_contents('php://input'), true);
        if (!$body) { echo json_encode(['error' => 'Invalid JSON']); exit; }
        echo json_encode(apiPost('/customers', $body));
        break;

    // ==================
    // USERS
    // ==================
    case 'get_users':
        echo json_encode(apiGet('/users'));
        break;

    // ==================
    // BACK ORDERS
    // ==================
    case 'get_backorders':
        echo json_encode(apiGet('/backorders'));
        break;

    // ==================
    // RECEIVING
    // ==================
    case 'get_receiving':
        echo json_encode(apiGet('/receiving'));
        break;

    // ==================
    // RETURNS
    // ==================
    case 'get_returns':
        echo json_encode(apiGet('/returns'));
        break;

    // ==================
    // USER LOGS
    // ==================
    case 'get_userlogs':
        echo json_encode(apiGet('/userlogs'));
        break;

    default:
        echo json_encode(['error' => 'Invalid action']);
        break;
}
?>
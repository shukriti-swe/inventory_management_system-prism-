<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', '0');
error_reporting(E_ALL);

define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASSWORD", "1qaz21`");
define("DB_DATABASE", "db_inventory_mngt");

$connect = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_DATABASE);

if (!$connect) {
    http_response_code(500);
    echo json_encode(["status" => false, "message" => "DB connection failed"]);
    exit;
}

/* ----------------------------------------------------
    FUNCTION 1: Get product info
---------------------------------------------------- */
function getProductInfo($connect, $pdt_code)
{
    $safe_code = mysqli_real_escape_string($connect, $pdt_code);

    $sql = "
        SELECT * FROM inv_p_pdt_alloc 
        LEFT JOIN inv_p_pdt_info 
            ON inv_p_pdt_alloc.pdt_code = inv_p_pdt_info.id 
        LEFT JOIN inv_p_brand_info 
            ON inv_p_pdt_info.brand = inv_p_brand_info.id
        LEFT JOIN inv_p_pdt_purchase 
            ON inv_p_pdt_purchase.pdt_id=inv_p_pdt_alloc.pdt_code
        WHERE inv_p_pdt_alloc.pdt_code = '$safe_code'
    ";

    $res = mysqli_query($connect, $sql);
    if (!$res) {
        return ["status" => false, "message" => "Query error: " . mysqli_error($connect)];
    }

    $data = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $data[] = $row;
    }

    if (count($data) > 0) {
        return ["status" => true, "count" => count($data), "data" => $data[0]];
    } else {
        return ["status" => false, "message" => "No record found"];
    }
}

/* ----------------------------------------------------
    FUNCTION 2: Get all brands (example 2nd API)
---------------------------------------------------- */
function getAllProduct($connect,$code)
{
    $code = mysqli_real_escape_string($connect, $code);

    $sql2 = "SELECT inv_p_pdt_info.id, inv_p_pdt_info.modelno FROM inv_p_pdt_info LEFT JOIN inv_p_pdt_purchase on inv_p_pdt_purchase.pdt_id=inv_p_pdt_info.id WHERE inv_p_pdt_info.id LIKE '%".$code."%'";

    $res = mysqli_query($connect, $sql2);
    if (!$res) {
        return ["status" => false, "message" => "Query error: " . mysqli_error($connect)];
    }

    $data = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $data[] = $row;
    }

    return ["status" => true, "count" => count($data), "data" => $data];
}

function getProductByStaff($connect, $staff_id)
{
    $staffId = mysqli_real_escape_string($connect, $staff_id);

    $sql = "SELECT * FROM inv_p_pdt_alloc 
        LEFT JOIN inv_p_pdt_info 
            ON inv_p_pdt_alloc.pdt_code = inv_p_pdt_info.id 
        LEFT JOIN inv_p_brand_info 
            ON inv_p_pdt_info.brand = inv_p_brand_info.id
        LEFT JOIN inv_p_pdt_purchase 
            ON inv_p_pdt_purchase.pdt_id=inv_p_pdt_alloc.pdt_code
        WHERE inv_p_pdt_alloc.staff_id = '$staffId' ORDER BY inv_p_pdt_info.cat_id ASC, inv_p_pdt_alloc.id desc";

    $res = mysqli_query($connect, $sql);
    if (!$res) {
        return ["status" => false, "message" => "Query error: " . mysqli_error($connect)];
    }

    $data = [];
    while ($row = mysqli_fetch_assoc($res)) {
        $data[] = $row;
    }

    if (count($data) > 0) {
        return ["status" => true, "count" => count($data), "data" => $data[0]];
    } else {
        return ["status" => false, "message" => "No record found"];
    }
}



/* ----------------------------------------------------
    ROUTER: Decide which API to run
---------------------------------------------------- */
$action = $_GET['action'] ?? '';

switch ($action) {

    case 'product':
        $pdt_code = $_GET['pdt_code'] ?? '';

        if ($pdt_code === '') {
            echo json_encode(["status" => false, "message" => "Missing pdt_code"]);
            exit;
        }

        echo json_encode(getProductInfo($connect, $pdt_code));
    break;

    case 'searchcode':
        $code = $_GET['code'] ?? '';

        if ($code === '') {
            echo json_encode(["status" => false, "message" => "Missing code parameter"]);
            exit;
        }

        echo json_encode(getAllProduct($connect, $code));
    break;

    case 'byStaff':
        $staff_id = $_GET['staff_id'] ?? '';

        if ($staff_id === '') {
            echo json_encode(["status" => false, "message" => "Missing Staff Id"]);
            exit;
        }

        echo json_encode(getProductByStaff($connect, $staff_id));
    break;

    default:
        echo json_encode([
            "status" => false,
            "message" => "Invalid action. Use action=product or action=brands"
        ]);
}

mysqli_close($connect);

<?php
// session_start();
// // ini_set('display_errors'. 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
// require "./frontend/conn.php";
// header('Content-Type: application/json; charset=utf-8');
// if ($_SERVER['REQUEST_METHOD'] !== 'GET') { http_response_code(405);
//  echo json_encode([
//   'success'=>false,
//   'message'=>'Invalid request method'
//   ]);
//    exit;
//    }
// $order_id = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);
// if (!$order_id || $order_id < 1) { http_response_code(400);
//  echo json_encode([
//   'success'=>false,
//   'message'=>'Invalid order ID'
//   ]);
//    exit;
//     }

// $stmt=$conn->prepare("SELECT id, customer_name, email, subtotal, delivery_fee, total, status, date_created FROM orders WHERE id=? LIMIT 1");
// if(!$stmt){http_response_code(500);
// echo json_encode([
//   'success'=>false,
//   'message'=>'Prepare failed: '.$conn->error]);
//   exit;
//   }
// $stmt->bind_param('i',$order_id);
// $stmt->execute();
// $order=$stmt->get_result()->fetch_assoc();
// $stmt->close();
// if(!$order){http_response_code(404);
// echo json_encode([
//   'success'=>false,
//   'message'=>'Order not found'
//   ]);
//   exit;
//   }

// $stmt=$conn->prepare("SELECT id, product_id, product_name, product_price, product_image, quantity, subtotal
//  FROM order_items WHERE Order_id = ? ORDER BY id ASC");
// if(!$stmt){http_response_code(500);
// echo json_encode([
//   'success'=>false,'message'=>'Items prepare failed: '.$conn->error]);
//   exit;}
// $stmt->bind_param('i',$order_id);$stmt->execute();$r=$stmt->get_result();$items=[];
// while($item=$r->fetch_assoc()){
//   $items[]=['id'=>(int)$item['ID'],'product_id'=>(int)$item['Product_id'],'product_name'=>(string)$item['Product_name'],'product_price'=>(float)$item['Product_price'],'product_image'=>(string)$item['Product_image'],'quantity'=>(int)$item['Quantity'],'subtotal'=>(float)$item['Subtotal']];
// }
// $stmt->close();
// echo json_encode([
//   'success'=>true,
//   'order'=>['id'=>(int)$order['ID'],
//   'customer_name'=>$order['Customer_name'],
//   'email'=>$order['Email'],
//   'subtotal'=>(float)$order['Subtotal'],
//   'delivery_fee'=>(float)$order['Delivery_fee'],
//   'total'=>(float)$order['Total'],
//   'status'=>$order['Status'],
//   'date_created'=>$order['Date_created']],
//   'items'=>$items
// ]);





session_start();

ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

require "./frontend/conn.php";

header("Content-Type: application/json; charset=UTF-8");


/* =========================
   CHECK REQUEST
========================= */

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Invalid request method"
    ]);

    exit;
}


/* =========================
   GET ORDER ID
========================= */

$order_id = filter_input(
    INPUT_GET,
    "order_id",
    FILTER_VALIDATE_INT
);

if (!$order_id || $order_id < 1) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Invalid order ID"
    ]);

    exit;
}


/* =========================
   GET ORDER
========================= */

$sql = " SELECT
        id,
        customer_name,
        email,
        subtotal,
        delivery_fee,
        total,
        status,
        date_created
    FROM orders
    WHERE id = ?
    LIMIT 1
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Order query failed: " . $conn->error
    ]);

    exit;
}

$stmt->bind_param("i", $order_id);

if (!$stmt->execute()) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Order execution failed: " . $stmt->error
    ]);

    $stmt->close();
    exit;
}


/* =========================
   GET ORDER DATA
========================= */

$stmt->store_result();

if ($stmt->num_rows === 0) {

    http_response_code(404);

    echo json_encode([
        "success" => false,
        "message" => "Order not found"
    ]);

    $stmt->close();
    exit;
}

$stmt->bind_result(
    $db_order_id,
    $db_customer_name,
    $db_email,
    $db_subtotal,
    $db_delivery_fee,
    $db_total,
    $db_status,
    $db_date_created
);

$stmt->fetch();

$stmt->close();


/* =========================
   GET ORDER ITEMS
========================= */

$sql = " SELECT
        id,
        product_id,
        product_name,
        product_price,
        product_image,
        quantity,
        subtotal
    FROM order_items
    WHERE order_id = ?
    ORDER BY id ASC
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Order items query failed: " . $conn->error
    ]);

    exit;
}

$stmt->bind_param("i", $order_id);

if (!$stmt->execute()) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Order items execution failed: " . $stmt->error
    ]);

    $stmt->close();
    exit;
}


/* =========================
   READ ITEMS
========================= */

$stmt->store_result();

$stmt->bind_result(
    $item_id,
    $product_id,
    $product_name,
    $product_price,
    $product_image,
    $quantity,
    $item_subtotal
);

$items = [];

while ($stmt->fetch()) {

    $items[] = [
        "id" => (int) $item_id,
        "product_id" => (int) $product_id,
        "product_name" => (string) $product_name,
        "product_price" => (float) $product_price,
        "product_image" => (string) $product_image,
        "quantity" => (int) $quantity,
        "subtotal" => (float) $item_subtotal
    ];
}

$stmt->close();


/* =========================
   FINAL JSON RESPONSE
========================= */

echo json_encode([
    "success" => true,

    "order" => [
        "id" => (int) $db_order_id,
        "customer_name" => (string) $db_customer_name,
        "email" => (string) $db_email,
        "subtotal" => (float) $db_subtotal,
        "delivery_fee" => (float) $db_delivery_fee,
        "total" => (float) $db_total,
        "status" => (string) $db_status,
        "date_created" => (string) $db_date_created
    ],

    "items" => $items
]);

exit;
?>
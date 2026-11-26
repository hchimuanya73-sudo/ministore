<?php
require "./frontend/conn.php";
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);die('Invalid request method');}
$order_id=(int)($_POST['order_id']??0);$status=strtolower(trim($_POST['status']??''));
$allowed=['pending','processing','delivered','cancelled'];
if($order_id<1)die('Invalid order ID');
if(!in_array($status,$allowed,true))die('Invalid status');
$stmt=$conn->prepare('UPDATE orders SET Status=? WHERE ID=?');
if(!$stmt)die('Prepare failed: '.$conn->error);
$stmt->bind_param('si',$status,$order_id);
if(!$stmt->execute())die('Update failed: '.$stmt->error);
$stmt->close();
header('Location: orders.php?updated=1');exit;

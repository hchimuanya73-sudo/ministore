<?php
session_start();
require "./frontend/header.php";


$sql = "SELECT o.id, o.customer_name, o.email, o.total, o.status, o.date_created,
               COALESCE(COUNT(oi.id),0) AS item_count
        FROM orders o
        LEFT JOIN order_items oi ON oi.order_id = o.id
        GROUP BY o.id, o.customer_name, o.email, o.total, o.status, o.date_created
        ORDER BY o.date_created DESC";
$result = $conn->query($sql);
if (!$result) die("Orders query failed: " . $conn->error);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Orders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="./bootstrap.min.css">
<script src="./bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="orders.css">
</head>
<body>
<div class="admin-shell">
  <aside class="sidebar">
    <div class="brand">🛍️</div>
    <a class="side-link" href="#">⌂</a><a class="side-link active" href="#">▤</a>
    <a class="side-link" href="#">◈</a><a class="side-link" href="#">♙</a>
    <a class="side-link" href="#">▥</a><a class="side-link" href="#">⚙</a>
    <div class="side-bottom"><a class="side-link" href="#">↪</a></div>
  </aside>

  <main class="main-content">
    <div class="page-top">
      <div><h1>Orders</h1><p>Manage and track all customer orders</p></div>
      <div class="search-box">⌕<input id="orderSearch" type="search" placeholder="Search by order id, customer..."></div>
    </div>

    <div class="table-card">
      <div class="table-responsive">
        <table class="orders-table" id="ordersTable">
          <thead><tr>
            <th>Order id</th><th>Customer</th><th>email</th><th>total</th>
            <th>status</th><th>Items</th><th>Date</th><th>Action</th>
          </tr></thead>
          <tbody>
          <?php if ($result->num_rows): while ($row = $result->fetch_assoc()):
              $status = strtolower(trim((string)$row['status']));
              $statusClass = match($status){'processing'=>'processing','delivered'=>'delivered','cancelled'=>'cancelled',default=>'pending'};
              $search = strtolower($row['id'].' '.$row['customer_name'].' '.$row['email']);
          ?>
            <tr data-search="<?= htmlspecialchars($search, ENT_QUOTES) ?>">
              <td class="order-id">#<?= (int)$row['id'] ?></td>
              <td class="customer-name"><?= htmlspecialchars($row['customer_name']) ?></td>
              <td class="email"><?= htmlspecialchars($row['email']) ?></td>
              <td class="total">₦<?= number_format((float)$row['total'],2) ?></td>
              <td>
                <form class="status-form" action="update_order_status.php" method="POST">
                  <input type="hidden" name="order_id" value="<?= (int)$row['id'] ?>">
                  <select name="status" class="status-select <?= $statusClass ?>" onchange="this.form.submit()">
                    <option value="pending" <?= $status==='pending'?'selected':'' ?>>Pending</option>
                    <option value="processing" <?= $status==='processing'?'selected':'' ?>>Processing</option>
                    <option value="delivered" <?= $status==='delivered'?'selected':'' ?>>Delivered</option>
                    <option value="cancelled" <?= $status==='cancelled'?'selected':'' ?>>Cancelled</option>
                  </select>
                </form>
              </td>
              <td><span class="item-count">▣ <?= (int)$row['item_count'] ?></span></td>
              <td class="date">
                <?php $t=strtotime((string)$row['date_created']); if($t) { echo date('M d, Y',$t).'<small>'.date('h:i A',$t).'</small>'; } else { echo htmlspecialchars($row['date_created']); } ?>
              </td>
              <td><button type="button" class="view-items-btn" data-order-id="<?= (int)$row['id'] ?>" data-bs-toggle="offcanvas" data-bs-target="#itemsOffcanvas">◉ View Items</button></td>
            </tr>
          <?php endwhile; else: ?>
            <tr><td colspan="8" class="empty-row">No orders found.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
      <div class="table-footer"><span id="resultInfo">Showing orders</span><div class="pagination-simple"><button disabled>‹</button><button class="active">1</button><button>›</button></div></div>
    </div>
  </main>
</div>

<div class="offcanvas offcanvas-end order-offcanvas" tabindex="-1" id="itemsOffcanvas">
  <div class="offcanvas-header">
    <div class="offcanvas-heading">
      <div class="cube-icon">◈</div>
      <div><h5 id="offcanvasTitle">Order Items</h5>
      <div id="orderMeta" class="order-meta">Loading...</div></div>
    </div>
    <button class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <div id="orderSummary" class="order-summary d-none"><div><spooan>Items</span><strong id="summaryItems">0</strong></div><div><span>total</span><strong id="summaryTotal">₦0.00</strong></div><div><span>status</span><strong id="summaryStatus">Pending</strong></div></div>
    <h6 class="section-title">Ordered Products</h6>
    <div id="itemsContent"><div class="loading-state">Loading order items...</div></div>
    <div id="orderTotals" class="order-totals d-none"><div class="total-row"><span>Subtotal</span><strong id="drawerSubtotal">₦0.00</strong></div><div class="total-row"><span>Delivery Fee</span><strong id="drawerDelivery">₦0.00</strong></div><div class="total-row grand-total"><span>total</span><strong id="drawerTotal">₦0.00</strong></div></div>
    <button id="printOrderBtn" class="print-btn" type="button">🖨 Print Order</button>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="orders.js"></script>
</body></n></html>

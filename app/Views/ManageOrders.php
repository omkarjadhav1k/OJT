<?php
if (!isset($user) || !function_exists('clean')) {
    header('Location: ../../login');
    exit;
}

$pageTitle  = 'Manage Orders - The Bakery';
$activePage = $activePage ?? 'manage-orders';
$orders     = $orders ?? [];
$customers  = $customers ?? [];

$orderBadgeMap = [
    'completed'  => 'badge-success',
    'processing' => 'badge-info',
    'cancelled'  => 'badge-danger',
    'pending'    => 'badge-warning',
];

$paymentBadgeMap = [
    'paid'    => 'badge-success',
    'failed'  => 'badge-danger',
    'pending' => 'badge-warning',
];

require __DIR__ . '/partials/header.php';
?>

<div class="page-header">
    <div>
        <h1>Manage Orders</h1>
        <p class="page-subtitle">Track customer orders, payments, and fulfillment status.</p>
    </div>
    <button type="button" class="btn btn-primary" id="openAddOrderBtn">
        <i class="fa-solid fa-plus"></i>
        <span>Add Order</span>
    </button>
</div>

<section class="panel">
    <div class="panel-toolbar">
        <div class="toolbar-controls">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="orderSearch" placeholder="Search order ID, customer, or phone...">
            </div>
            <select id="statusFilter" class="filter-select" aria-label="Filter by order status">
                <option value="">All Order Status</option>
                <option value="Pending">Pending</option>
                <option value="Processing">Processing</option>
                <option value="Completed">Completed</option>
                <option value="Cancelled">Cancelled</option>
            </select>
            <select id="paymentFilter" class="filter-select" aria-label="Filter by payment status">
                <option value="">All Payment Status</option>
                <option value="Pending">Pending</option>
                <option value="Paid">Paid</option>
                <option value="Failed">Failed</option>
            </select>
        </div>
        <span class="toolbar-count" id="orderCount"><?= count($orders) ?> <?= count($orders) === 1 ? 'order' : 'orders' ?></span>
    </div>

    <div class="table-wrap">
        <table class="data-table" id="ordersTable">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="ordersTableBody">
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="fa-solid fa-bag-shopping"></i>
                                <p>No orders yet. Click "Add Order" to create one.</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <?php
                        $orderId       = (int)$order['order_id'];
                        $customerName  = $order['customer_name'] ?? 'Unknown';
                        $customerPhone = $order['customer_phone'] ?? '';
                        $orderDate     = !empty($order['order_date']) ? date('d M Y, h:i A', strtotime($order['order_date'])) : '-';
                        $totalAmount   = (float)($order['total_amount'] ?? 0);
                        $paymentMethod = $order['payment_method'] ?? 'Cash';
                        $paymentStatus = $order['payment_status'] ?? 'Pending';
                        $orderStatus   = $order['order_status'] ?? 'Pending';
                        $orderBadge    = $orderBadgeMap[strtolower($orderStatus)] ?? 'badge-warning';
                        $paymentBadge  = $paymentBadgeMap[strtolower($paymentStatus)] ?? 'badge-warning';
                        ?>
                        <tr
                            data-row
                            data-order-id="<?= $orderId ?>"
                            data-customer-name="<?= clean(strtolower($customerName)) ?>"
                            data-customer-phone="<?= clean(strtolower($customerPhone)) ?>"
                            data-order-status="<?= clean($orderStatus) ?>"
                            data-payment-status="<?= clean($paymentStatus) ?>"
                        >
                            <td class="row-id">#<?= $orderId ?></td>
                            <td>
                                <div class="cell-primary"><?= clean($customerName) ?></div>
                                <?php if ($customerPhone !== ''): ?>
                                    <div class="cell-secondary"><?= clean($customerPhone) ?></div>
                                <?php endif; ?>
                            </td>
                            <td><?= clean($orderDate) ?></td>
                            <td class="num-cell">₹<?= number_format($totalAmount, 2) ?></td>
                            <td>
                                <div class="payment-method"><?= clean($paymentMethod) ?></div>
                                <span class="badge <?= $paymentBadge ?>"><?= clean($paymentStatus) ?></span>
                            </td>
                            <td>
                                <span class="badge <?= $orderBadge ?>"><?= clean($orderStatus) ?></span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button
                                        type="button"
                                        class="icon-btn edit-btn"
                                        title="Edit Order"
                                        data-id="<?= $orderId ?>"
                                        data-customer="<?= clean($customerName) ?>"
                                        data-total="<?= clean($totalAmount) ?>"
                                        data-method="<?= clean($paymentMethod) ?>"
                                        data-payment-status="<?= clean($paymentStatus) ?>"
                                        data-order-status="<?= clean($orderStatus) ?>"
                                    >
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <button
                                        type="button"
                                        class="icon-btn delete-btn"
                                        title="Delete Order"
                                        data-id="<?= $orderId ?>"
                                    >
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<div class="modal-overlay" id="orderModal" aria-hidden="true">
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="modal-header">
            <h2 id="modalTitle">Add Order</h2>
            <button type="button" class="modal-close" data-modal-close aria-label="Close modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="orderForm">
            <input type="hidden" id="orderIdInput" name="order_id" value="">
            <div class="modal-body">
                <div class="form-group" id="customerSelectGroup">
                    <label for="customerIdInput">Customer</label>
                    <select id="customerIdInput" name="customer_id" required>
                        <option value="">Select a customer</option>
                        <?php foreach ($customers as $customer): ?>
                            <option value="<?= (int)$customer['customer_id'] ?>">
                                <?= clean($customer['customer_name']) ?><?= !empty($customer['customer_phone']) ? ' (' . clean($customer['customer_phone']) . ')' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group" id="customerReadonlyGroup" hidden>
                    <label for="customerNameReadonly">Customer</label>
                    <input type="text" id="customerNameReadonly" readonly>
                </div>

                <div class="form-group">
                    <label for="totalAmountInput">Total Amount (₹)</label>
                    <input type="number" id="totalAmountInput" name="total_amount" step="0.01" min="0" placeholder="0.00" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="paymentMethodInput">Payment Method</label>
                        <select id="paymentMethodInput" name="payment_method">
                            <option value="Cash">Cash</option>
                            <option value="UPI">UPI</option>
                            <option value="Card">Card</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="paymentStatusInput">Payment Status</label>
                        <select id="paymentStatusInput" name="payment_status">
                            <option value="Pending">Pending</option>
                            <option value="Paid">Paid</option>
                            <option value="Failed">Failed</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="orderStatusInput">Order Status</label>
                    <select id="orderStatusInput" name="order_status">
                        <option value="Pending">Pending</option>
                        <option value="Processing">Processing</option>
                        <option value="Completed">Completed</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary" id="saveOrderBtn">Save Order</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var urls = {
        create: <?= json_encode(baseUrl('orders/create')) ?>,
        update: <?= json_encode(baseUrl('orders/update')) ?>,
        remove: <?= json_encode(baseUrl('orders/delete')) ?>
    };

    var searchInput = document.getElementById('orderSearch');
    var statusFilter = document.getElementById('statusFilter');
    var paymentFilter = document.getElementById('paymentFilter');
    var tableBody = document.getElementById('ordersTableBody');
    var countEl = document.getElementById('orderCount');

    var modal = document.getElementById('orderModal');
    var modalTitle = document.getElementById('modalTitle');
    var form = document.getElementById('orderForm');
    var idInput = document.getElementById('orderIdInput');
    var customerSelectGroup = document.getElementById('customerSelectGroup');
    var customerIdInput = document.getElementById('customerIdInput');
    var customerReadonlyGroup = document.getElementById('customerReadonlyGroup');
    var customerNameReadonly = document.getElementById('customerNameReadonly');
    var totalAmountInput = document.getElementById('totalAmountInput');
    var paymentMethodInput = document.getElementById('paymentMethodInput');
    var paymentStatusInput = document.getElementById('paymentStatusInput');
    var orderStatusInput = document.getElementById('orderStatusInput');
    var saveBtn = document.getElementById('saveOrderBtn');

    function applyFilters() {
        var query = searchInput.value.trim().toLowerCase();
        var status = statusFilter.value;
        var payment = paymentFilter.value;

        BakeryUI.filterRows(tableBody, function (row) {
            var orderId = row.dataset.orderId || '';
            var name = row.dataset.customerName || '';
            var phone = row.dataset.customerPhone || '';
            var matchesSearch = !query || ('#' + orderId).includes(query) || orderId.includes(query) || name.includes(query) || phone.includes(query);
            var matchesStatus = !status || row.dataset.orderStatus === status;
            var matchesPayment = !payment || row.dataset.paymentStatus === payment;
            return matchesSearch && matchesStatus && matchesPayment;
        }, 7, 'No orders match your filters.', countEl, 'order');
    }

    function openOrderModal(data) {
        if (data) {
            modalTitle.textContent = 'Edit Order #' + data.id;
            idInput.value = data.id;
            customerSelectGroup.hidden = true;
            customerIdInput.required = false;
            customerReadonlyGroup.hidden = false;
            customerNameReadonly.value = data.customer;
            totalAmountInput.value = data.total;
            paymentMethodInput.value = data.method;
            paymentStatusInput.value = data.paymentStatus;
            orderStatusInput.value = data.orderStatus;
            saveBtn.textContent = 'Update Order';
        } else {
            modalTitle.textContent = 'Add Order';
            form.reset();
            idInput.value = '';
            customerSelectGroup.hidden = false;
            customerIdInput.required = true;
            customerReadonlyGroup.hidden = true;
            saveBtn.textContent = 'Save Order';
        }
        BakeryUI.openModal(modal);
    }

    searchInput.addEventListener('input', applyFilters);
    statusFilter.addEventListener('change', applyFilters);
    paymentFilter.addEventListener('change', applyFilters);
    document.getElementById('openAddOrderBtn').addEventListener('click', function () {
        openOrderModal(null);
    });

    tableBody.addEventListener('click', function (e) {
        var editBtn = e.target.closest('.edit-btn');
        if (editBtn) {
            openOrderModal({
                id: editBtn.dataset.id,
                customer: editBtn.dataset.customer,
                total: editBtn.dataset.total,
                method: editBtn.dataset.method,
                paymentStatus: editBtn.dataset.paymentStatus,
                orderStatus: editBtn.dataset.orderStatus
            });
            return;
        }

        var deleteBtn = e.target.closest('.delete-btn');
        if (deleteBtn) {
            var orderId = deleteBtn.dataset.id;
            BakeryUI.deleteRow(urls.remove + '/' + orderId, 'Delete Order #' + orderId + '?', 'Failed to delete order.');
        }
    });

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        var orderId = idInput.value.trim();
        var targetUrl = orderId ? (urls.update + '/' + orderId) : urls.create;

        saveBtn.disabled = true;
        try {
            var result = await BakeryUI.postForm(targetUrl, new FormData(form));
            if (result.success) {
                BakeryUI.closeModal(modal);
                BakeryUI.toast(result.message || 'Order saved.', 'success');
                setTimeout(function () { window.location.reload(); }, 450);
            } else {
                BakeryUI.toast(result.message || 'Could not save order.', 'error');
            }
        } catch (err) {
            BakeryUI.toast('Network error while saving order.', 'error');
        } finally {
            saveBtn.disabled = false;
        }
    });
});
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>

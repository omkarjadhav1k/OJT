<?php
if (!isset($user) || !function_exists('clean')) {
    header('Location: ../../login');
    exit;
}

$pageTitle  = 'Manage Customers - The Bakery';
$activePage = $activePage ?? 'manage-customers';
$customers  = $customers ?? [];

require __DIR__ . '/partials/header.php';
?>

<div class="page-header">
    <div>
        <h1>Manage Customers</h1>
        <p class="page-subtitle">Customer directory, phone numbers, and delivery addresses.</p>
    </div>
    <button type="button" class="btn btn-primary" id="openAddCustomerBtn">
        <i class="fa-solid fa-plus"></i>
        <span>Add Customer</span>
    </button>
</div>

<section class="panel">
    <div class="panel-toolbar">
        <div class="toolbar-controls">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="customerSearch" placeholder="Search by name, phone, email, or address...">
            </div>
        </div>
        <span class="toolbar-count" id="customerCount"><?= count($customers) ?> <?= count($customers) === 1 ? 'customer' : 'customers' ?></span>
    </div>

    <div class="table-wrap">
        <table class="data-table" id="customersTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="customersTableBody">
                <?php if (empty($customers)): ?>
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fa-solid fa-users"></i>
                                <p>No customers yet. Click "Add Customer" to create one.</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($customers as $cust): ?>
                        <?php
                        $customerId      = (int)$cust['customer_id'];
                        $userId          = $cust['user_id'] !== null ? (string)(int)$cust['user_id'] : '';
                        $customerName    = $cust['customer_name'] ?? '';
                        $customerPhone   = $cust['customer_phone'] ?? '';
                        $customerAddress = $cust['customer_address'] ?? '';
                        $userEmail       = $cust['user_email'] ?? '';
                        $createdAt       = !empty($cust['created_at']) ? date('d M Y', strtotime($cust['created_at'])) : '-';
                        ?>
                        <tr
                            data-row
                            data-customer-name="<?= clean(strtolower($customerName)) ?>"
                            data-customer-phone="<?= clean(strtolower($customerPhone)) ?>"
                            data-customer-email="<?= clean(strtolower($userEmail)) ?>"
                            data-customer-address="<?= clean(strtolower($customerAddress)) ?>"
                        >
                            <td class="row-id">#<?= $customerId ?></td>
                            <td>
                                <div class="cell-primary"><?= clean($customerName) ?></div>
                                <?php if ($userEmail !== ''): ?>
                                    <div class="cell-secondary"><?= clean($userEmail) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="num-cell"><?= clean($customerPhone) ?></td>
                            <td>
                                <div class="cell-truncate" title="<?= clean($customerAddress) ?>">
                                    <?= $customerAddress !== '' ? clean($customerAddress) : '-' ?>
                                </div>
                            </td>
                            <td><?= clean($createdAt) ?></td>
                            <td>
                                <div class="action-buttons">
                                    <button
                                        type="button"
                                        class="icon-btn edit-btn"
                                        title="Edit Customer"
                                        data-id="<?= $customerId ?>"
                                        data-user-id="<?= clean($userId) ?>"
                                        data-name="<?= clean($customerName) ?>"
                                        data-phone="<?= clean($customerPhone) ?>"
                                        data-address="<?= clean($customerAddress) ?>"
                                    >
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <button
                                        type="button"
                                        class="icon-btn delete-btn"
                                        title="Delete Customer"
                                        data-id="<?= $customerId ?>"
                                        data-name="<?= clean($customerName) ?>"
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

<div class="modal-overlay" id="customerModal" aria-hidden="true">
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="modal-header">
            <h2 id="modalTitle">Add Customer</h2>
            <button type="button" class="modal-close" data-modal-close aria-label="Close modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="customerForm">
            <input type="hidden" id="customerIdInput" name="customer_id" value="">
            <input type="hidden" id="userIdInput" name="user_id" value="">
            <div class="modal-body">
                <div class="form-group">
                    <label for="customerNameInput">Customer Name</label>
                    <input type="text" id="customerNameInput" name="customer_name" placeholder="e.g., Priya Sharma" required>
                </div>

                <div class="form-group">
                    <label for="customerPhoneInput">Phone Number</label>
                    <input type="text" id="customerPhoneInput" name="customer_phone" placeholder="e.g., 9876543210" required>
                </div>

                <div class="form-group">
                    <label for="customerAddressInput">Address</label>
                    <textarea id="customerAddressInput" name="customer_address" placeholder="Delivery or billing address..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary" id="saveCustomerBtn">Save Customer</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var urls = {
        create: <?= json_encode(baseUrl('customers/create')) ?>,
        update: <?= json_encode(baseUrl('customers/update')) ?>,
        remove: <?= json_encode(baseUrl('customers/delete')) ?>
    };

    var searchInput = document.getElementById('customerSearch');
    var tableBody = document.getElementById('customersTableBody');
    var countEl = document.getElementById('customerCount');

    var modal = document.getElementById('customerModal');
    var modalTitle = document.getElementById('modalTitle');
    var form = document.getElementById('customerForm');
    var idInput = document.getElementById('customerIdInput');
    var userIdInput = document.getElementById('userIdInput');
    var nameInput = document.getElementById('customerNameInput');
    var phoneInput = document.getElementById('customerPhoneInput');
    var addressInput = document.getElementById('customerAddressInput');
    var saveBtn = document.getElementById('saveCustomerBtn');

    function applyFilters() {
        var query = searchInput.value.trim().toLowerCase();

        BakeryUI.filterRows(tableBody, function (row) {
            if (!query) return true;
            var name = row.dataset.customerName || '';
            var phone = row.dataset.customerPhone || '';
            var email = row.dataset.customerEmail || '';
            var address = row.dataset.customerAddress || '';
            return name.includes(query) || phone.includes(query) || email.includes(query) || address.includes(query);
        }, 6, 'No customers match your search.', countEl, 'customer');
    }

    function openCustomerModal(data) {
        if (data) {
            modalTitle.textContent = 'Edit Customer #' + data.id;
            idInput.value = data.id;
            userIdInput.value = data.userId || '';
            nameInput.value = data.name;
            phoneInput.value = data.phone;
            addressInput.value = data.address || '';
            saveBtn.textContent = 'Update Customer';
        } else {
            modalTitle.textContent = 'Add Customer';
            form.reset();
            idInput.value = '';
            userIdInput.value = '';
            saveBtn.textContent = 'Save Customer';
        }
        BakeryUI.openModal(modal);
    }

    searchInput.addEventListener('input', applyFilters);
    document.getElementById('openAddCustomerBtn').addEventListener('click', function () {
        openCustomerModal(null);
    });

    tableBody.addEventListener('click', function (e) {
        var editBtn = e.target.closest('.edit-btn');
        if (editBtn) {
            openCustomerModal({
                id: editBtn.dataset.id,
                userId: editBtn.dataset.userId,
                name: editBtn.dataset.name,
                phone: editBtn.dataset.phone,
                address: editBtn.dataset.address
            });
            return;
        }

        var deleteBtn = e.target.closest('.delete-btn');
        if (deleteBtn) {
            var name = deleteBtn.dataset.name || ('#' + deleteBtn.dataset.id);
            BakeryUI.deleteRow(urls.remove + '/' + deleteBtn.dataset.id, 'Delete "' + name + '"?', 'Failed to delete customer.');
        }
    });

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        var customerId = idInput.value.trim();
        var targetUrl = customerId ? (urls.update + '/' + customerId) : urls.create;

        saveBtn.disabled = true;
        try {
            var result = await BakeryUI.postForm(targetUrl, new FormData(form));
            if (result.success) {
                BakeryUI.closeModal(modal);
                BakeryUI.toast(result.message || 'Customer saved.', 'success');
                setTimeout(function () { window.location.reload(); }, 450);
            } else {
                BakeryUI.toast(result.message || 'Could not save customer.', 'error');
            }
        } catch (err) {
            BakeryUI.toast('Network error while saving customer.', 'error');
        } finally {
            saveBtn.disabled = false;
        }
    });
});
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>

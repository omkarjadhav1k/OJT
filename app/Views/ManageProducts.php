<?php
if (!isset($user) || !function_exists('clean')) {
    header('Location: ../../login');
    exit;
}

$pageTitle  = 'Manage Products - The Bakery';
$activePage = $activePage ?? 'manage-products';
$products   = $products ?? [];
$categories = $categories ?? [];

require __DIR__ . '/partials/header.php';
?>

<div class="page-header">
    <div>
        <h1>Manage Products</h1>
        <p class="page-subtitle">Manage menu items, prices, and available stock.</p>
    </div>
    <button type="button" class="btn btn-primary" id="openAddProductBtn">
        <i class="fa-solid fa-plus"></i>
        <span>Add Product</span>
    </button>
</div>

<section class="panel">
    <div class="panel-toolbar">
        <div class="toolbar-controls">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="productSearch" placeholder="Search by product name or description...">
            </div>
            <select id="categoryFilter" class="filter-select" aria-label="Filter by category">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int)$cat['category_id'] ?>"><?= clean($cat['category_name']) ?></option>
                <?php endforeach; ?>
            </select>
            <select id="availabilityFilter" class="filter-select" aria-label="Filter by availability">
                <option value="">All Availability</option>
                <option value="Available">Available</option>
                <option value="Unavailable">Unavailable</option>
            </select>
        </div>
        <span class="toolbar-count" id="productCount"><?= count($products) ?> <?= count($products) === 1 ? 'product' : 'products' ?></span>
    </div>

    <div class="table-wrap">
        <table class="data-table" id="productsTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Availability</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="productsTableBody">
                <?php if (empty($products)): ?>
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="fa-solid fa-bread-slice"></i>
                                <p>No products yet. Click "Add Product" to create one.</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <?php
                        $productId    = (int)$product['product_id'];
                        $productName  = $product['product_name'] ?? '';
                        $description  = $product['description'] ?? '';
                        $categoryId   = $product['category_id'] !== null ? (string)(int)$product['category_id'] : '';
                        $categoryName = $product['category_name'] ?? 'Uncategorized';
                        $price        = (float)($product['price'] ?? 0);
                        $quantity     = (int)($product['quantity'] ?? 0);
                        $availability = $product['availability'] ?? 'Available';
                        $isAvailable  = strcasecmp($availability, 'Available') === 0;
                        ?>
                        <tr
                            data-row
                            data-product-name="<?= clean(strtolower($productName)) ?>"
                            data-product-desc="<?= clean(strtolower($description)) ?>"
                            data-category-id="<?= clean($categoryId) ?>"
                            data-availability="<?= clean($availability) ?>"
                        >
                            <td class="row-id">#<?= $productId ?></td>
                            <td>
                                <div class="cell-primary"><?= clean($productName) ?></div>
                                <?php if ($description !== ''): ?>
                                    <div class="cell-secondary cell-truncate" title="<?= clean($description) ?>"><?= clean($description) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="category-tag"><?= clean($categoryName) ?></span>
                            </td>
                            <td class="num-cell">₹<?= number_format($price, 2) ?></td>
                            <td class="num-cell <?= $quantity <= 5 ? 'qty-low' : '' ?>"><?= $quantity ?></td>
                            <td>
                                <span class="badge <?= $isAvailable ? 'badge-success' : 'badge-danger' ?>">
                                    <?= clean($availability) ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button
                                        type="button"
                                        class="icon-btn edit-btn"
                                        title="Edit Product"
                                        data-id="<?= $productId ?>"
                                        data-name="<?= clean($productName) ?>"
                                        data-category="<?= clean($categoryId) ?>"
                                        data-price="<?= clean($price) ?>"
                                        data-quantity="<?= $quantity ?>"
                                        data-description="<?= clean($description) ?>"
                                        data-availability="<?= clean($availability) ?>"
                                    >
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <button
                                        type="button"
                                        class="icon-btn delete-btn"
                                        title="Delete Product"
                                        data-id="<?= $productId ?>"
                                        data-name="<?= clean($productName) ?>"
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

<div class="modal-overlay" id="productModal" aria-hidden="true">
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="modal-header">
            <h2 id="modalTitle">Add Product</h2>
            <button type="button" class="modal-close" data-modal-close aria-label="Close modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="productForm">
            <input type="hidden" id="productIdInput" name="product_id" value="">
            <div class="modal-body">
                <div class="form-group">
                    <label for="productNameInput">Product Name</label>
                    <input type="text" id="productNameInput" name="product_name" placeholder="e.g., Chocolate Croissant" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="categoryIdInput">Category</label>
                        <select id="categoryIdInput" name="category_id">
                            <option value="">Uncategorized</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int)$cat['category_id'] ?>"><?= clean($cat['category_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="availabilityInput">Availability</label>
                        <select id="availabilityInput" name="availability">
                            <option value="Available">Available</option>
                            <option value="Unavailable">Unavailable</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="priceInput">Price (₹)</label>
                        <input type="number" id="priceInput" name="price" step="0.01" min="0" placeholder="0.00" required>
                    </div>

                    <div class="form-group">
                        <label for="quantityInput">Stock Quantity</label>
                        <input type="number" id="quantityInput" name="quantity" step="1" min="0" value="0" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="descriptionInput">Description</label>
                    <textarea id="descriptionInput" name="description" placeholder="Short description of the product..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary" id="saveProductBtn">Save Product</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var urls = {
        create: <?= json_encode(baseUrl('products/create')) ?>,
        update: <?= json_encode(baseUrl('products/update')) ?>,
        remove: <?= json_encode(baseUrl('products/delete')) ?>
    };

    var searchInput = document.getElementById('productSearch');
    var categoryFilter = document.getElementById('categoryFilter');
    var availabilityFilter = document.getElementById('availabilityFilter');
    var tableBody = document.getElementById('productsTableBody');
    var countEl = document.getElementById('productCount');

    var modal = document.getElementById('productModal');
    var modalTitle = document.getElementById('modalTitle');
    var form = document.getElementById('productForm');
    var idInput = document.getElementById('productIdInput');
    var nameInput = document.getElementById('productNameInput');
    var categoryInput = document.getElementById('categoryIdInput');
    var availabilityInput = document.getElementById('availabilityInput');
    var priceInput = document.getElementById('priceInput');
    var quantityInput = document.getElementById('quantityInput');
    var descInput = document.getElementById('descriptionInput');
    var saveBtn = document.getElementById('saveProductBtn');

    function applyFilters() {
        var query = searchInput.value.trim().toLowerCase();
        var cat = categoryFilter.value;
        var avail = availabilityFilter.value;

        BakeryUI.filterRows(tableBody, function (row) {
            var name = row.dataset.productName || '';
            var desc = row.dataset.productDesc || '';
            var matchesSearch = !query || name.includes(query) || desc.includes(query);
            var matchesCat = !cat || row.dataset.categoryId === cat;
            var matchesAvail = !avail || row.dataset.availability === avail;
            return matchesSearch && matchesCat && matchesAvail;
        }, 7, 'No products match your filters.', countEl, 'product');
    }

    function openProductModal(data) {
        if (data) {
            modalTitle.textContent = 'Edit Product #' + data.id;
            idInput.value = data.id;
            nameInput.value = data.name;
            categoryInput.value = data.category || '';
            availabilityInput.value = data.availability || 'Available';
            priceInput.value = data.price;
            quantityInput.value = data.quantity;
            descInput.value = data.description || '';
            saveBtn.textContent = 'Update Product';
        } else {
            modalTitle.textContent = 'Add Product';
            form.reset();
            idInput.value = '';
            quantityInput.value = 0;
            availabilityInput.value = 'Available';
            saveBtn.textContent = 'Save Product';
        }
        BakeryUI.openModal(modal);
    }

    searchInput.addEventListener('input', applyFilters);
    categoryFilter.addEventListener('change', applyFilters);
    availabilityFilter.addEventListener('change', applyFilters);
    document.getElementById('openAddProductBtn').addEventListener('click', function () {
        openProductModal(null);
    });

    tableBody.addEventListener('click', function (e) {
        var editBtn = e.target.closest('.edit-btn');
        if (editBtn) {
            openProductModal({
                id: editBtn.dataset.id,
                name: editBtn.dataset.name,
                category: editBtn.dataset.category,
                price: editBtn.dataset.price,
                quantity: editBtn.dataset.quantity,
                description: editBtn.dataset.description,
                availability: editBtn.dataset.availability
            });
            return;
        }

        var deleteBtn = e.target.closest('.delete-btn');
        if (deleteBtn) {
            var productName = deleteBtn.dataset.name || ('#' + deleteBtn.dataset.id);
            BakeryUI.deleteRow(urls.remove + '/' + deleteBtn.dataset.id, 'Delete "' + productName + '"?', 'Failed to delete product.');
        }
    });

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        var productId = idInput.value.trim();
        var targetUrl = productId ? (urls.update + '/' + productId) : urls.create;

        saveBtn.disabled = true;
        try {
            var result = await BakeryUI.postForm(targetUrl, new FormData(form));
            if (result.success) {
                BakeryUI.closeModal(modal);
                BakeryUI.toast(result.message || 'Product saved.', 'success');
                setTimeout(function () { window.location.reload(); }, 450);
            } else {
                BakeryUI.toast(result.message || 'Could not save product.', 'error');
            }
        } catch (err) {
            BakeryUI.toast('Network error while saving product.', 'error');
        } finally {
            saveBtn.disabled = false;
        }
    });
});
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>

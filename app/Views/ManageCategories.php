<?php
if (!isset($user) || !function_exists('clean')) {
    header('Location: ../../login');
    exit;
}

$pageTitle  = 'Manage Categories - The Bakery';
$activePage = $activePage ?? 'manage-categories';
$categories = $categories ?? [];

require __DIR__ . '/partials/header.php';
?>

<div class="page-header">
    <div>
        <h1>Manage Categories</h1>
        <p class="page-subtitle">Organize bakery items into product categories.</p>
    </div>
    <button type="button" class="btn btn-primary" id="openAddCategoryBtn">
        <i class="fa-solid fa-plus"></i>
        <span>Add Category</span>
    </button>
</div>

<section class="panel">
    <div class="panel-toolbar">
        <div class="toolbar-controls">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="categorySearch" placeholder="Search by category name or description...">
            </div>
            <select id="statusFilter" class="filter-select" aria-label="Filter by status">
                <option value="">All Status</option>
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
            </select>
        </div>
        <span class="toolbar-count" id="categoryCount"><?= count($categories) ?> <?= count($categories) === 1 ? 'category' : 'categories' ?></span>
    </div>

    <div class="table-wrap">
        <table class="data-table" id="categoriesTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="categoriesTableBody">
                <?php if (empty($categories)): ?>
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fa-solid fa-layer-group"></i>
                                <p>No categories yet. Click "Add Category" to create one.</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($categories as $cat): ?>
                        <?php
                        $categoryId     = (int)$cat['category_id'];
                        $categoryName   = $cat['category_name'] ?? '';
                        $categoryDesc   = $cat['category_description'] ?? '';
                        $categoryStatus = $cat['category_status'] ?? 'Active';
                        $isActive       = strcasecmp($categoryStatus, 'Active') === 0;
                        $createdAt      = !empty($cat['created_at']) ? date('d M Y', strtotime($cat['created_at'])) : '-';
                        ?>
                        <tr
                            data-row
                            data-category-name="<?= clean(strtolower($categoryName)) ?>"
                            data-category-desc="<?= clean(strtolower($categoryDesc)) ?>"
                            data-category-status="<?= clean($categoryStatus) ?>"
                        >
                            <td class="row-id">#<?= $categoryId ?></td>
                            <td class="cell-primary"><?= clean($categoryName) ?></td>
                            <td>
                                <div class="cell-truncate" title="<?= clean($categoryDesc) ?>">
                                    <?= $categoryDesc !== '' ? clean($categoryDesc) : '-' ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge <?= $isActive ? 'badge-success' : 'badge-danger' ?>">
                                    <?= clean($categoryStatus) ?>
                                </span>
                            </td>
                            <td><?= clean($createdAt) ?></td>
                            <td>
                                <div class="action-buttons">
                                    <button
                                        type="button"
                                        class="icon-btn edit-btn"
                                        title="Edit Category"
                                        data-id="<?= $categoryId ?>"
                                        data-name="<?= clean($categoryName) ?>"
                                        data-description="<?= clean($categoryDesc) ?>"
                                        data-status="<?= clean($categoryStatus) ?>"
                                    >
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <button
                                        type="button"
                                        class="icon-btn delete-btn"
                                        title="Delete Category"
                                        data-id="<?= $categoryId ?>"
                                        data-name="<?= clean($categoryName) ?>"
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

<div class="modal-overlay" id="categoryModal" aria-hidden="true">
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="modal-header">
            <h2 id="modalTitle">Add Category</h2>
            <button type="button" class="modal-close" data-modal-close aria-label="Close modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="categoryForm">
            <input type="hidden" id="categoryIdInput" name="category_id" value="">
            <div class="modal-body">
                <div class="form-group">
                    <label for="categoryNameInput">Category Name</label>
                    <input type="text" id="categoryNameInput" name="category_name" placeholder="e.g., Cakes & Pastries" required>
                </div>

                <div class="form-group">
                    <label for="categoryStatusInput">Status</label>
                    <select id="categoryStatusInput" name="category_status">
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="categoryDescInput">Description</label>
                    <textarea id="categoryDescInput" name="category_description" placeholder="Short description of this category..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
                <button type="submit" class="btn btn-primary" id="saveCategoryBtn">Save Category</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var urls = {
        create: <?= json_encode(baseUrl('categories/create')) ?>,
        update: <?= json_encode(baseUrl('categories/update')) ?>,
        remove: <?= json_encode(baseUrl('categories/delete')) ?>
    };

    var searchInput = document.getElementById('categorySearch');
    var statusFilter = document.getElementById('statusFilter');
    var tableBody = document.getElementById('categoriesTableBody');
    var countEl = document.getElementById('categoryCount');

    var modal = document.getElementById('categoryModal');
    var modalTitle = document.getElementById('modalTitle');
    var form = document.getElementById('categoryForm');
    var idInput = document.getElementById('categoryIdInput');
    var nameInput = document.getElementById('categoryNameInput');
    var statusInput = document.getElementById('categoryStatusInput');
    var descInput = document.getElementById('categoryDescInput');
    var saveBtn = document.getElementById('saveCategoryBtn');

    function applyFilters() {
        var query = searchInput.value.trim().toLowerCase();
        var status = statusFilter.value;

        BakeryUI.filterRows(tableBody, function (row) {
            var name = row.dataset.categoryName || '';
            var desc = row.dataset.categoryDesc || '';
            var matchesSearch = !query || name.includes(query) || desc.includes(query);
            var matchesStatus = !status || row.dataset.categoryStatus === status;
            return matchesSearch && matchesStatus;
        }, 6, 'No categories match your filters.', countEl, 'category', 'categories');
    }

    function openCategoryModal(data) {
        if (data) {
            modalTitle.textContent = 'Edit Category #' + data.id;
            idInput.value = data.id;
            nameInput.value = data.name;
            statusInput.value = data.status || 'Active';
            descInput.value = data.description || '';
            saveBtn.textContent = 'Update Category';
        } else {
            modalTitle.textContent = 'Add Category';
            form.reset();
            idInput.value = '';
            statusInput.value = 'Active';
            saveBtn.textContent = 'Save Category';
        }
        BakeryUI.openModal(modal);
    }

    searchInput.addEventListener('input', applyFilters);
    statusFilter.addEventListener('change', applyFilters);
    document.getElementById('openAddCategoryBtn').addEventListener('click', function () {
        openCategoryModal(null);
    });

    tableBody.addEventListener('click', function (e) {
        var editBtn = e.target.closest('.edit-btn');
        if (editBtn) {
            openCategoryModal({
                id: editBtn.dataset.id,
                name: editBtn.dataset.name,
                description: editBtn.dataset.description,
                status: editBtn.dataset.status
            });
            return;
        }

        var deleteBtn = e.target.closest('.delete-btn');
        if (deleteBtn) {
            var name = deleteBtn.dataset.name || ('#' + deleteBtn.dataset.id);
            BakeryUI.deleteRow(urls.remove + '/' + deleteBtn.dataset.id, 'Delete "' + name + '"?', 'Failed to delete category.');
        }
    });

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        var categoryId = idInput.value.trim();
        var targetUrl = categoryId ? (urls.update + '/' + categoryId) : urls.create;

        saveBtn.disabled = true;
        try {
            var result = await BakeryUI.postForm(targetUrl, new FormData(form));
            if (result.success) {
                BakeryUI.closeModal(modal);
                BakeryUI.toast(result.message || 'Category saved.', 'success');
                setTimeout(function () { window.location.reload(); }, 450);
            } else {
                BakeryUI.toast(result.message || 'Could not save category.', 'error');
            }
        } catch (err) {
            BakeryUI.toast('Network error while saving category.', 'error');
        } finally {
            saveBtn.disabled = false;
        }
    });
});
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>

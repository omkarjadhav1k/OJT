<?php
if (!isset($user) || !function_exists('clean')) {
    header('Location: ../../login');
    exit;
}

$pageTitle   = 'Dashboard - The Bakery';
$activePage  = $activePage ?? 'dashboard';
$pageScripts = ['https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js'];

$stats = $stats ?? [
    'todaySale'       => 0,
    'todayCustomers'  => 0,
    'totalOrders'     => 0,
    'totalCategories' => 0,
    'totalProducts'   => 0,
    'pendingOrders'   => 0,
];
$salesChart = $salesChart ?? [
    'labels' => [],
    'values' => [],
    'total'  => 0,
];

require __DIR__ . '/partials/header.php';
?>

<div class="page-header">
    <div>
        <h1>Dashboard</h1>
        <p class="page-subtitle">Welcome back, <?= clean($user['user_name'] ?? 'Admin') ?></p>
    </div>
    <div class="date-chip">
        <i class="fa-regular fa-calendar"></i>
        <span><?= clean(date('D, d M Y')) ?></span>
    </div>
</div>

<section class="stats-grid" aria-label="Bakery Summary">
    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Today's Sale</span>
            <span class="stat-icon"><i class="fa-solid fa-indian-rupee-sign"></i></span>
        </div>
        <div class="stat-value">₹<?= number_format((float)$stats['todaySale'], 2) ?></div>
    </div>

    <a href="<?= clean(baseUrl('manage-customers')) ?>" class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Today's Customers</span>
            <span class="stat-icon"><i class="fa-solid fa-users"></i></span>
        </div>
        <div class="stat-value"><?= (int)$stats['todayCustomers'] ?></div>
    </a>

    <a href="<?= clean(baseUrl('manage-orders')) ?>" class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Total Orders</span>
            <span class="stat-icon"><i class="fa-solid fa-bag-shopping"></i></span>
        </div>
        <div class="stat-value"><?= (int)$stats['totalOrders'] ?></div>
    </a>

    <a href="<?= clean(baseUrl('manage-categories')) ?>" class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Categories</span>
            <span class="stat-icon"><i class="fa-solid fa-layer-group"></i></span>
        </div>
        <div class="stat-value"><?= (int)$stats['totalCategories'] ?></div>
    </a>

    <a href="<?= clean(baseUrl('manage-products')) ?>" class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Products</span>
            <span class="stat-icon"><i class="fa-solid fa-bread-slice"></i></span>
        </div>
        <div class="stat-value"><?= (int)$stats['totalProducts'] ?></div>
    </a>

    <a href="<?= clean(baseUrl('manage-orders')) ?>" class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Pending Orders</span>
            <span class="stat-icon"><i class="fa-regular fa-clock"></i></span>
        </div>
        <div class="stat-value"><?= (int)$stats['pendingOrders'] ?></div>
    </a>
</section>

<section class="panel" aria-label="Sales Overview">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Sales Overview</h2>
            <p class="panel-subtitle">Daily sales for the last 7 days</p>
        </div>
        <div class="chart-summary">
            <span class="chart-summary-label">7-Day Total</span>
            <span class="chart-summary-value">₹<?= number_format((float)$salesChart['total'], 2) ?></span>
        </div>
    </div>
    <div class="chart-body">
        <div class="chart-container">
            <canvas id="salesChart"></canvas>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var canvas = document.getElementById('salesChart');
    if (!canvas || typeof Chart === 'undefined') return;

    var labels = <?= json_encode($salesChart['labels']) ?>;
    var values = <?= json_encode($salesChart['values']) ?>.map(Number);
    var hasPositive = values.some(function (v) { return v > 0; });

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Sales',
                data: values,
                backgroundColor: 'rgba(184, 86, 39, 0.85)',
                hoverBackgroundColor: '#9c461d',
                borderRadius: 6,
                maxBarThickness: 38
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#2d241e',
                    titleColor: '#ffffff',
                    bodyColor: '#f7f4ef',
                    padding: 10,
                    cornerRadius: 6,
                    displayColors: false,
                    callbacks: {
                        label: function (ctx) {
                            return '₹' + Number(ctx.parsed.y || 0).toLocaleString('en-IN', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    border: { color: '#e6dfd5' },
                    ticks: {
                        color: '#6e635a',
                        font: { size: 12, family: "'Plus Jakarta Sans', sans-serif" }
                    }
                },
                y: {
                    min: 0,
                    suggestedMax: hasPositive ? undefined : 1000,
                    border: { display: false },
                    grid: { color: '#efeae2' },
                    ticks: {
                        color: '#6e635a',
                        precision: 0,
                        font: { size: 12, family: "'Plus Jakarta Sans', sans-serif" },
                        callback: function (value) {
                            return '₹' + Number(value).toLocaleString('en-IN');
                        }
                    }
                }
            }
        }
    });
});
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>

<?php
require_once 'db.php';

// 1. ÖSSZESÍTETT STATISZTIKÁK LEKÉRDEZÉSE
$totalVehicles = $pdo->query("SELECT COUNT(*) FROM vehicles")->fetchColumn();
$activeVehicles = $pdo->query("SELECT COUNT(*) FROM vehicles WHERE status = 'active'")->fetchColumn();
$serviceVehicles = $pdo->query("SELECT COUNT(*) FROM vehicles WHERE status = 'in_service'")->fetchColumn();
$avgMileage = $pdo->query("SELECT ROUND(AVG(mileage)) FROM vehicles")->fetchColumn() ?? 0;

$activePercentage = ($totalVehicles > 0) ? round(($activeVehicles / $totalVehicles) * 100) : 0;

// 2. HAVI LEBONTÁSÚ MŰSZAKI / SZERVIZ ESEDÉKESSÉG
$monthly_sql = "
SELECT
    DATE_FORMAT(service_due_date, '%Y-%m') AS month_key,
    COUNT(*) AS month_total,
    SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) AS month_active,
    SUM(CASE WHEN status = 'in_service' THEN 1 ELSE 0 END) AS month_service
FROM vehicles
WHERE service_due_date IS NOT NULL
GROUP BY month_key
ORDER BY month_key ASC
";
$monthly_stats = $pdo->query($monthly_sql)->fetchAll();

$hungarian_months = [
    '01' => 'Január', '02' => 'Február', '03' => 'Március', '04' => 'Április', '05' => 'Május', '06' => 'Június',
    '07' => 'Július', '08' => 'Augusztus', '09' => 'Szeptember', '10' => 'Október', '11' => 'November', '12' => 'December'
];
?>
<?php include 'header.php'; ?>

<main>
    <h2>Gépjárművek Áttekintése és Statisztikák</h2>

    <section class="stats-grid">
        <div class="stat-card">
            <h3>Összes jármű</h3>
            <p class="stat-number"><?php echo $totalVehicles; ?> db</p>
        </div>

        <div class="stat-card">
            <h3>Üzemképes</h3>
            <p class="stat-number text-green"><?php echo $activeVehicles; ?> db</p>
        </div>

        <div class="stat-card">
            <h3>Szervizben</h3>
            <p class="stat-number text-amber"><?php echo $serviceVehicles; ?> db</p>
        </div>

        <div class="stat-card">
            <h3>Átlag futás</h3>
            <p class="stat-number text-blue"><?php echo number_format($avgMileage, 0, ',', ' '); ?> km</p>
        </div>
    </section>

    <section class="card">
        <h3>Járművek üzemképessége (<?php echo $activePercentage; ?>%)</h3>
        <div class="progress-bg">
            <div class="progress-fill-green" style="width: <?php echo $activePercentage; ?>%;"></div>
        </div>

        <hr class="divider">

        <h3>Esedékes szervizek / ITP havi bontásban</h3>
        <?php if (empty($monthly_stats)): ?>
            <p class="muted-text">Még nincs rögzített szerviz- vagy műszaki határidő a rendszerben.</p>
        <?php else: ?>
            <div class="monthly-list">
                <?php foreach ($monthly_stats as $stat):
                    list($year, $month) = explode('-', $stat['month_key']);
                    $month_name = $hungarian_months[$month] ?? $month;
                    $month_pct = $stat['month_total'] > 0 ? round(($stat['month_active'] / $stat['month_total']) * 100) : 0;
                ?>
                    <div class="monthly-item">
                        <div class="monthly-header">
                            <strong><?php echo $year . '. ' . $month_name; ?></strong>
                            <span class="muted-text">
                                Esedékes jármű: <strong><?php echo $stat['month_total']; ?> db</strong> |
                                <span class="text-green">Üzemképes: <?php echo $stat['month_active']; ?></span> |
                                <span class="text-amber">Szervizben: <?php echo $stat['month_service']; ?></span>
                            </span>
                        </div>
                        <div class="progress-bg small">
                            <div class="progress-fill-blue" style="width: <?php echo $month_pct; ?>%;"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
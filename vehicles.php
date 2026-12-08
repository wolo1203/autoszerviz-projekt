<?php
require_once 'db.php';

// 1. CREATE: Új gépjármű rögzítése
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_vehicle'])) {
    $plate = strtoupper(trim($_POST['license_plate']));
    $brand = trim($_POST['brand_model']);
    $year = (int)$_POST['manufacture_year'];
    $mileage = (int)$_POST['mileage'];
    $due_date = !empty($_POST['service_due_date']) ? $_POST['service_due_date'] : null;

    if (!empty($plate) && !empty($brand) && $year > 1900) {
        $stmt = $pdo->prepare("INSERT INTO vehicles (license_plate, brand_model, manufacture_year, mileage, service_due_date) VALUES (:plate, :brand, :year, :mileage, :due_date)");
        $stmt->execute([
            ':plate' => $plate,
            ':brand' => $brand,
            ':year' => $year,
            ':mileage' => $mileage,
            ':due_date' => $due_date
        ]);
        header("Location: vehicles.php?added=1");
        exit();
    }
}

// 2. UPDATE: Jármű adatainak helyben történő módosítása
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_vehicle'])) {
    $id = (int)$_POST['vehicle_id'];
    $plate = strtoupper(trim($_POST['license_plate']));
    $brand = trim($_POST['brand_model']);
    $year = (int)$_POST['manufacture_year'];
    $mileage = (int)$_POST['mileage'];
    $due_date = !empty($_POST['service_due_date']) ? $_POST['service_due_date'] : null;

    if (!empty($plate) && !empty($brand) && $id > 0) {
        $stmt = $pdo->prepare("UPDATE vehicles SET license_plate = :plate, brand_model = :brand, manufacture_year = :year, mileage = :mileage, service_due_date = :due_date WHERE id = :id");
        $stmt->execute([
            ':plate' => $plate,
            ':brand' => $brand,
            ':year' => $year,
            ':mileage' => $mileage,
            ':due_date' => $due_date,
            ':id' => $id
        ]);
        header("Location: vehicles.php?updated=1");
        exit();
    }
}

// 3. UPDATE (Toggle Status): Üzemképes <-> Szervizben váltás
if (isset($_GET['toggle_id'])) {
    $id = (int)$_GET['toggle_id'];
    $stmt = $pdo->prepare("UPDATE vehicles SET status = IF(status = 'active', 'in_service', 'active') WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header("Location: vehicles.php?updated=1");
    exit();
}

// 4. DELETE: Jármű törlése
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM vehicles WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header("Location: vehicles.php?deleted=1");
    exit();
}

// 5. RENDEZÉSI BEÁLLÍTÁS BEOLVASÁSA SÜTIBŐL
$sort_cookie = $_COOKIE['vehicle_sort'] ?? 'plate';
switch ($sort_cookie) {
    case 'mileage':
        $orderBy = "mileage DESC";
        break;
    case 'status':
        $orderBy = "status DESC, license_plate ASC";
        break;
    case 'plate':
    default:
        $orderBy = "license_plate ASC";
        break;
}

// 6. READ: Járművek lekérdezése
$vehicles = $pdo->query("SELECT * FROM vehicles ORDER BY $orderBy")->fetchAll();
$edit_id = isset($_GET['edit_id']) ? (int)$_GET['edit_id'] : null;
?>
<?php include 'header.php'; ?>

<main>
    <h2>Gépjárművek Kezelése</h2>

    <?php if (isset($_GET['added'])): ?>
        <div id="flash-message" class="alert-success">Új gépjármű sikeresen rögzítve!</div>
    <?php elseif (isset($_GET['updated'])): ?>
        <div id="flash-message" class="alert-success">Gépjármű adatai frissítve!</div>
    <?php elseif (isset($_GET['deleted'])): ?>
        <div id="flash-message" class="alert-success">Gépjármű törölve a nyilvántartásból!</div>
    <?php endif; ?>

    <!-- Új jármű felvétele -->
    <section class="card">
        <h3>Új jármű hozzáadása</h3>
        <form action="vehicles.php" method="POST" class="form-grid">
            <div>
                <label for="license_plate">Rendszám (RO):</label>
                <input type="text" id="license_plate" name="license_plate" maxlength="12" required placeholder="pl. B 123 ABC">
            </div>
            <div>
                <label for="brand_model">Márka és típus:</label>
                <input type="text" id="brand_model" name="brand_model" required placeholder="pl. Dacia Duster 1.5 dCi">
            </div>
            <div>
                <label for="manufacture_year">Évjárat:</label>
                <input type="number" id="manufacture_year" name="manufacture_year" min="1950" max="2026" required value="2020">
            </div>
            <div>
                <label for="mileage">Kilométeróra állás (km):</label>
                <input type="number" id="mileage" name="mileage" min="0" required placeholder="pl. 125000">
            </div>
            <div>
                <label for="service_due_date">Következő szerviz / ITP:</label>
                <input type="date" id="service_due_date" name="service_due_date">
            </div>
            <div class="form-submit">
                <button type="submit" name="add_vehicle" class="btn btn-primary">Jármű rögzítése</button>
            </div>
        </form>
    </section>

    <!-- Járművek listája -->
    <section class="card">
        <h3>Nyilvántartott járművek</h3>
        <?php if (empty($vehicles)): ?>
            <p class="muted-text">Még nincs rögzített jármű az adatbázisban.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Állapot</th>
                            <th>Rendszám</th>
                            <th>Márka / Típus</th>
                            <th>Évjárat</th>
                            <th>Futásteljesítmény</th>
                            <th>Szerviz / ITP határidő</th>
                            <th>Műveletek</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($vehicles as $v): ?>
                            <tr>
                                <?php if ($edit_id === (int)$v['id']): ?>
                                    <!-- SZERKESZTŐ MÓD (Inline Edit) -->
                                    <td>
                                        <span class="badge <?php echo $v['status'] === 'active' ? 'badge-green' : 'badge-amber'; ?>">
                                            <?php echo $v['status'] === 'active' ? 'Üzemképes' : 'Szervizben'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <input type="text" form="edit-form-<?php echo $v['id']; ?>" name="license_plate" maxlength="12" value="<?php echo htmlspecialchars($v['license_plate']); ?>" required style="width: 110px;">
                                    </td>
                                    <td>
                                        <input type="text" form="edit-form-<?php echo $v['id']; ?>" name="brand_model" value="<?php echo htmlspecialchars($v['brand_model']); ?>" required>
                                    </td>
                                    <td>
                                        <input type="number" form="edit-form-<?php echo $v['id']; ?>" name="manufacture_year" value="<?php echo $v['manufacture_year']; ?>" required style="width: 75px;">
                                    </td>
                                    <td>
                                        <input type="number" form="edit-form-<?php echo $v['id']; ?>" name="mileage" value="<?php echo $v['mileage']; ?>" required style="width: 100px;">
                                    </td>
                                    <td>
                                        <input type="date" form="edit-form-<?php echo $v['id']; ?>" name="service_due_date" value="<?php echo htmlspecialchars($v['service_due_date'] ?? ''); ?>">
                                    </td>
                                    <td class="actions-cell">
                                        <form id="edit-form-<?php echo $v['id']; ?>" action="vehicles.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="vehicle_id" value="<?php echo $v['id']; ?>">
                                            <button type="submit" name="update_vehicle" class="btn btn-green">Mentés</button>
                                        </form>
                                        <a href="vehicles.php" class="btn btn-gray">Mégse</a>
                                    </td>
                                <?php else: ?>
                                    <!-- NORMÁL MEGJELENÍTÉS -->
                                    <td>
                                        <?php if ($v['status'] === 'active'): ?>
                                            <span class="badge badge-green">Üzemképes</span>
                                        <?php else: ?>
                                            <span class="badge badge-amber">Szervizben</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?php echo htmlspecialchars($v['license_plate']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($v['brand_model']); ?></td>
                                    <td><?php echo $v['manufacture_year']; ?></td>
                                    <td><?php echo number_format($v['mileage'], 0, ',', ' '); ?> km</td>
                                    <td><?php echo $v['service_due_date'] ? htmlspecialchars($v['service_due_date']) : 'Nincs megadva'; ?></td>
                                    <td class="actions-cell">
                                        <a href="vehicles.php?edit_id=<?php echo $v['id']; ?>" class="btn btn-amber">Módosítás</a>
                                        <a href="vehicles.php?toggle_id=<?php echo $v['id']; ?>" class="btn btn-blue">
                                            <?php echo $v['status'] === 'active' ? 'Szervizbe küld' : 'Készre jelent'; ?>
                                        </a>
                                        <a href="vehicles.php?delete_id=<?php echo $v['id']; ?>"
                                           onclick="return confirm('Biztosan törölni szeretnéd ezt a járművet?');"
                                           class="btn btn-red">Törlés</a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>

<script>
    const flash = document.getElementById('flash-message');
    if (flash) {
        setTimeout(() => {
            flash.style.transition = "opacity 0.5s ease";
            flash.style.opacity = "0";
            setTimeout(() => flash.remove(), 500);
        }, 3000);
    }
</script>
</body>
</html>
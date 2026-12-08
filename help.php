<?php
// Beállítások mentése sütikbe (30 napra)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    $theme = $_POST['theme'] === 'dark' ? 'dark' : 'light';
    $sort = in_array($_POST['vehicle_sort'], ['plate', 'mileage', 'status']) ? $_POST['vehicle_sort'] : 'plate';

    setcookie('theme', $theme, time() + (3600 * 24 * 30), '/');
    setcookie('vehicle_sort', $sort, time() + (3600 * 24 * 30), '/');

    header("Location: help.php?saved=1");
    exit();
}

$current_theme = $_COOKIE['theme'] ?? 'light';
$current_sort = $_COOKIE['vehicle_sort'] ?? 'plate';
?>
<?php include 'header.php'; ?>

<main>
    <h2>Súgó és Rendszerbeállítások</h2>

    <?php if (isset($_GET['saved'])): ?>
        <div id="flash-message" class="alert-success">Beállítások sikeresen elmentve!</div>
    <?php endif; ?>

    <section class="card">
        <h3>Megjelenés és Listázási Beállítások (Cookie)</h3>
        <form action="help.php" method="POST" class="settings-form">
            <div class="form-group">
                <label for="theme">Színséma választása:</label>
                <select name="theme" id="theme">
                    <option value="light" <?php echo $current_theme === 'light' ? 'selected' : ''; ?>>Világos mód (Light Mode)</option>
                    <option value="dark" <?php echo $current_theme === 'dark' ? 'selected' : ''; ?>>Sötét mód (Dark Mode)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="vehicle_sort">Járművek alapértelmezett rendezése:</label>
                <select name="vehicle_sort" id="vehicle_sort">
                    <option value="plate" <?php echo $current_sort === 'plate' ? 'selected' : ''; ?>>Rendszám szerint (A-Z)</option>
                    <option value="mileage" <?php echo $current_sort === 'mileage' ? 'selected' : ''; ?>>Futásteljesítmény szerint (csökkenő)</option>
                    <option value="status" <?php echo $current_sort === 'status' ? 'selected' : ''; ?>>Állapot szerint (Szervizben elöl)</option>
                </select>
            </div>

            <button type="submit" name="save_settings" class="btn btn-primary">Beállítások mentése</button>
        </form>
    </section>

    <section class="card">
        <h3>Gyakran Ismételt Kérdések (GYIK)</h3>
        <details>
            <summary>Hogyan tudok új gépjárművet rögzíteni a nyilvántartásba?</summary>
            <p>Lépj a <strong>Járművek kezelése</strong> menüpontra, töltsd ki a felső űrlapon a rendszámot (pl. <em>B 123 ABC</em>), márkát/típust, évjáratot, kilométeróra-állást és a következő szerviz időpontját, majd kattints a <em>Jármű rögzítése</em> gombra.</p>
        </details>

        <details>
            <summary>Hogyan jelölhetek egy autót szervizben lévőnek vagy üzemképesnek?</summary>
            <p>A járművek táblázatában a kék <strong>Szervizbe küld / Készre jelent</strong> gombbal egyetlen kattintással válthatsz a két állapot között. A statisztikák a főoldalon azonnal frissülnek.</p>
        </details>

        <details>
            <summary>Hogyan frissíthetem a kilométeróra-állást vagy a műszaki érvényességét?</summary>
            <p>Kattints az adott jármű sorában a narancssárga <strong>Módosítás</strong> gombra. A sor mezői szerkeszthetővé válnak, majd a zöld <strong>Mentés</strong> gombbal véglegesítheted az új adatokat.</p>
        </details>
    </section>
</main>
</body>
</html>
<?php
$is_dark = isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutóSzerviz - Gépjármű Nyilvántartó</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?php echo $is_dark ? 'dark-mode' : ''; ?>">
    <header>
        <div class="header-container">
            <h1>AutóSzerviz</h1>
            <nav>
                <a href="index.php" class="<?php echo $current_page === 'index.php' ? 'active' : ''; ?>">Áttekintés</a>
                <a href="vehicles.php" class="<?php echo $current_page === 'vehicles.php' ? 'active' : ''; ?>">Járművek kezelése</a>
                <a href="help.php" class="<?php echo $current_page === 'help.php' ? 'active' : ''; ?>">Súgó & Beállítások</a>
            </nav>
        </div>
    </header>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Modular - Data Barang</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>
    <header>
        <h1>Aplikasi Modular PHP</h1>
    </header>
    <div class="layout">
        <?php include __DIR__ . "/sidebar.php"; ?>
        <main>
            <?php if (!empty($_SESSION["flash"])): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($_SESSION["flash"], ENT_QUOTES, "UTF-8") ?>
                </div>
                <?php unset($_SESSION["flash"]); ?>
            <?php endif; ?>

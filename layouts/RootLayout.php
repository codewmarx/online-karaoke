<?php
$content = $content ?? '';
?>

<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <?php require __DIR__ . '/partials/head.base.php'; ?>
    <script>
        window.BASE_URL = "<?= BASE_URL ?>";
    </script>
</head>

<body class="font-sans antialiased bg-background-light dark:bg-background-dark text-slate-900 dark:text-white min-h-screen flex flex-col">
    <?php echo $content; ?>
    <?php require __DIR__ . '/partials/notification.php' ?>
    <?php require_once BASE_PATH . '/helpers/Flash.php'; ?>
    <?php $roomNotFound = Flash::pull('room_not_found'); ?>
    <?php var_dump($_SESSION); ?>
    <?php require __DIR__ . '/partials/footer.php' ?>
    <?php echo $scripts ?? ''; ?>
    <script>
        window.SERVER_FLASH = {
        room_not_found: <?= json_encode($roomNotFound) ?>
        };
    </script>
</body> 
</html>

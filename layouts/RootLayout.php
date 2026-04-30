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

<body class="font-sans antialiased bg-black text-[#C8C8C8] min-h-screen flex flex-col">
    <?php echo $content; ?>
    
    <?php require __DIR__ . '/partials/notification.php' ?>
    <!-- <?php require __DIR__ . '/partials/footer.php' ?> -->
    <?php echo $scripts ?? ''; ?>

    <script>
        window.SERVER_FLASH = <?= json_encode($serverFlash ?? []) ?>;
    </script>

</body> 
</html>

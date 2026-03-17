<?php

$content = $content ?? '';
$title = $title ?? 'Karaoke Room';

?>

<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <?php require __DIR__ . '/partials/head.base.php'; ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/room.css">
</head>
<body class="font-display bg-background-black text-white min-h-screen overflow-hidden">
    <?= $content ?> 
    <?php require __DIR__ . '/partials/notification.php' ?>
    <?= $scripts ?? '' ?>
</body>
</html>
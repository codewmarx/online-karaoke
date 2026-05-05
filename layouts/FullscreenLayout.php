<?php

$content = $content ?? '';
$title = $title ?? 'Karaoke Room';

?>

<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <?php require __DIR__ . '/partials/head.base.php'; ?>
</head>
<body class="font-display bg-background text-white min-h-screen overflow-hidden">
    <?= $content ?> 
    <?php require __DIR__ . '/partials/notification.php' ?>
    <?= $scripts ?? '' ?>
</body>
</html>
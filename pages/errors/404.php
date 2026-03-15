<?php

    require_once __DIR__ . '/../../config/app.php';
    
    $title = 'Page not found';

    ob_start();

    $content =  ob_get_clean();

    require BASE_PATH . '/layouts/FullscreenLayout.php';
?>

<div class="min-h-screen flex items-center justify-center bg-gray-900 text-white">

    <div class="text-center max-w-md">

        <h1 class="text-6xl font-bold mb-4">404</h1>

        <p class="text-lg text-gray-300 mb-6">
            The page you are looking for does not exist.
        </p>

        <div class="flex justify-center gap-4">

            <a href="<?= BASE_URL ?>/pages/home/index.php" 
               class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 rounded-lg">
               Go Home
            </a>

            <button 
                onclick="openJoinRoomModal()" 
                class="px-4 py-2 bg-gray-700 hover:bg-gray-600 rounded-lg">
                Join Room
            </button>

        </div>

    </div>

</div>
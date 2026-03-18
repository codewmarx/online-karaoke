<?php 

$title = "404 - Page Not Found";

ob_start();

?>

<div class="flex items-center justify-center min-h-screen p-6 bg-background-black">
    <div class="max-w-md w-full flex flex-col items-center text-center space-y-8">
        <div class="flex items-center justify-center w-14 h-14 rounded-xl bg-surface-dark border border-border-dark">
            <span class="material-symbols-outlined text-text-secondary text-3xl">
                search_off
            </span>
        </div>

        <div class="space-y-2">
            <h1 class="text-8xl font-bold tracking-tighter">
                404
            </h1>
            <h2 class="text-2lg font-semibold text-text-secondary">
                Page Not Found
            </h2>
        </div>

        <p class="text-text-secondary max-w-sm leading-relaxed">
            Ooops! It looks like you are 
            trying to access a page that does not exist or has been removed.
        </p>

        <div class="flex justify-center">
            <a href="<?= BASE_URL ?> 
            "class="px-4 py-2 text-sm font-medium bg-surface-dark border border-border-dark rounded-md hover:bg-surface-dark/80 transition">
                Back to home
            </a>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

require __DIR__ . '/../../layouts/FullscreenLayout.php';
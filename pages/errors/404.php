<?php 

$title = "404 - Room Not Found";

ob_start();

?>

<div class="flex items-center justify-center min-h-screen p-6 bg-background-dark">
    <div class="max-w-md w-full flex flex-col items-center text-center space-y-8">
        <div class="flex items-center justify-center w-24 h-24 rounded-full bg-surface-dark">
            <span class="material-symbols-outlined text-primary text-6xl">
                mic_off
            </span>
        </div>

        <div class="space-y-2">
            <h1 class="text-8xl font-bold tracking-tighter">404</h1>
            <h2 class="text-xl font-semibold text-text-secondary">
                Page Not Found
            </h2>
        </div>

        <p class="text-text-secondary max-w-sm leading-relaxed">
            Ooops! It looks like you are 
            trying to access a room that does not exist or has been removed.
        </p>

        <div class="flex justify-center">
            <a href="<?= BASE_URL ?>"
            class="px-6 py-2 border-2 border-primary text-primary font-semibold hover:bg-primary/10 hover:text-white transition-colors rounded-full">
                Back to Home 
            </a>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();

require __DIR__ . '/../../layouts/FullscreenLayout.php';
<?php

    require_once __DIR__ . '/../../config/app.php';
    
    $title = 'Karaoke Room';

    $scripts = '
    <script>
        window.ROOM_CODE = "' . htmlspecialchars($room['room_code'], ENT_QUOTES) . '";
    </script>
    <script type="module" src="' . BASE_URL . '/assets/js/components/core/bootstrap.js"></script>';

    ob_start();
    require_once BASE_PATH . '/components/modals/EnterUsernameModal.php';
    $content =  ob_get_clean();

    require BASE_PATH . '/layouts/FullscreenLayout.php';

?>

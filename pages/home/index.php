  
<?php
  require_once __DIR__ . '/../../config/app.php';

  use App\Helpers\Flash;

  $title = 'Karaoke Room - Sing Together, Anywhere';

  $scripts = '';
  // $scripts .= '<script src="' . BASE_URL . '/assets/js/components/snow-animation.js"></script>';
  $scripts .= '<script type="module" src="' . BASE_URL . '/assets/js/home.js"></script>';
  
  ob_start();

  $serverFlash = [
    'room_not_found' => Flash::pull('room_not_found'),
  ];

  //partial components
  require_once __DIR__ . '/partials/NavBar.php';
  require_once __DIR__ . '/partials/Hero.php';
  require_once __DIR__ . '/partials/Features.php';
  require_once __DIR__ . '/partials/HowItWorks.php';
  require_once __DIR__ . '/partials/UseCases.php';
  require_once __DIR__ . '/partials/Testimonials.php';
  require_once __DIR__ . '/partials/CTA.php';
  require_once __DIR__ . '/partials/Footer.php';

  require_once BASE_PATH . '/components/modals/CreateRoomModal.php';
  require_once BASE_PATH . '/components/modals/JoinRoomModal.php';
 
?>


<?php

  $content = ob_get_clean();
  require_once BASE_PATH . '/layouts/RootLayout.php';

?>
 
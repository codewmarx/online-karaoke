<?php

$defaultTitle = 'Karaoke Party - Sing Together, Anywhere';
$pageTitle = $title ?? $defaultTitle;

?>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?></title>

<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#36e27b",
                        "primary-hover": "#2bc968",
                        "background-light": "#f6f8f7",
                        "background-dark": "#112117",
                        "surface-dark": "#1c2e24",
                        "border-dark": "#2a4034",
                        "text-secondary": "#9eb7a8"
                    },
                    fontFamily: {
                        sans: ["Inter", 
                        "system-ui",
                        "sans-serif"],
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"},
                },
            },
        }
    </script>   
    
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/modal.css">
<link href="<?=  BASE_URL ?>/assets/css/globals.css" rel="stylesheet">
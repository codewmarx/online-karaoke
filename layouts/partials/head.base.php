<?php
$defaultTitle = 'Karaoke Party';
$pageTitle = $title ?? $defaultTitle;
?>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?></title>

<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script>
tailwind.config = {
    darkMode: "class",
    theme: {
        extend: {
            colors: {
                background: "#000000",
                surface: "#111111",
                "surface-2": "#161616",
                element: "#1A1A1A",

                primary: "#f0f0f0",
                fontColor: "#0a0a0a",

                border: "#1E1E1E",
                "border-md": "#2A2A2A",         
                "border-lg": "#3A3A3A",

                text: "#C8C8C8",
                muted: "#909090",
                dim: "#666666",

                accent: "#f2c028",
                "accent-hover": "#7A6BE8"
            },  
            fontFamily: {
                sans: ["Inter", "system-ui", "sans-serif"],
            },
            borderRadius: {
                lg: "0.5rem",
                xl: "0.75rem",
                full: "9999px"
            },
            keyframes: {
                'fade-in-down': {
                    '0%': { opacity: '0', transform: 'translateY(-16px) scale(0.80)' },
                    '100%': { opacity: '1', transform: 'translateY(0) scale(1)' },
                }
            },
            animation: {
                'fade-in-down': 'fade-in-down 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards'
            }
        }
    }
}
</script>

<link href="<?= BASE_URL ?>/assets/css/globals.css" rel="stylesheet">
<link href="<?= BASE_URL ?>/assets/css/modal.css" rel="stylesheet">
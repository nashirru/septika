<?php
// assets/assets.php
// File ini me-render CSS dan JS yang dibutuhkan
?>

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<!-- Tailwind CSS via CDN -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Tailwind Configuration -->
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    primary: '#DB2777', // Pink 600
                    'primary-soft': '#FBCFE8', // Pink 200
                    'primary-hover': '#BE185D', // Pink 700
                    secondary: '#FDF2F8', // Pink 50
                    dark: '#831843', // Pink 900
                },
                fontFamily: {
                    sans: ['Poppins', 'sans-serif'],
                    serif: ['Playfair Display', 'serif'],
                }
            }
        }
    }
</script>

<!-- Custom CSS Overrides -->
<style>
    body {
        background-color: #FDF2F8; /* Pink 50 */
        color: #831843;
    }
    .aesthetic-shadow {
        box-shadow: 0 10px 30px -10px rgba(219, 39, 119, 0.2);
    }
    .btn-aesthetic {
        transition: all 0.3s ease;
    }
    .btn-aesthetic:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -5px rgba(219, 39, 119, 0.4);
    }
    /* Hide scrollbar for clean look */
    ::-webkit-scrollbar {
        width: 8px;
    }
    ::-webkit-scrollbar-track {
        background: #FDF2F8;
    }
    ::-webkit-scrollbar-thumb {
        background: #FBCFE8;
        border-radius: 10px;
    }
    ::-webkit-scrollbar-thumb:hover {
        background: #DB2777;
    }
</style>
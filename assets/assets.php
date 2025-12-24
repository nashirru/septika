<?php
// assets/assets.php
// File ini me-render CSS dan JS yang dibutuhkan
?>

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<!-- Font Awesome 6 (Icons) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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
                    secondary: '#FFF1F2', // Pink 50 (Lebih soft)
                    dark: '#881337', // Pink 900
                },
                fontFamily: {
                    sans: ['Poppins', 'sans-serif'],
                    serif: ['Playfair Display', 'serif'],
                },
                animation: {
                    'float': 'float 6s ease-in-out infinite',
                    'fade-in-up': 'fadeInUp 0.8s ease-out',
                    'fade-in-down': 'fadeInDown 0.5s ease-out',
                },
                keyframes: {
                    float: {
                        '0%, 100%': { transform: 'translateY(0)' },
                        '50%': { transform: 'translateY(-20px)' },
                    },
                    fadeInUp: {
                        '0%': { opacity: '0', transform: 'translateY(20px)' },
                        '100%': { opacity: '1', transform: 'translateY(0)' },
                    },
                    fadeInDown: {
                        '0%': { opacity: '0', transform: 'translateY(-20px)' },
                        '100%': { opacity: '1', transform: 'translateY(0)' },
                    }
                }
            }
        }
    }
</script>

<!-- Custom CSS Overrides -->
<style>
    body {
        background-color: #FFF1F2; /* Very Light Pink */
        color: #881337;
    }
    .aesthetic-shadow {
        box-shadow: 0 10px 40px -10px rgba(219, 39, 119, 0.15);
    }
    .btn-aesthetic {
        transition: all 0.3s ease;
    }
    .btn-aesthetic:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px rgba(219, 39, 119, 0.4);
    }
    /* Smooth Scroll */
    html { scroll-behavior: smooth; }
    
    /* Hide scrollbar for clean look */
    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-track { background: #FFF1F2; }
    ::-webkit-scrollbar-thumb { background: #FBCFE8; border-radius: 10px; }
    ::-webkit-scrollbar-thumb:hover { background: #DB2777; }
</style>
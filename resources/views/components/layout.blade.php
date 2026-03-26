<!DOCTYPE html>
<html class="scroll-smooth" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="referrer" content="no-referrer-when-downgrade">

        <!-- <title>{{ config('app.name', 'Laravel') }}</title> -->
        <title>{{ $title ?? 'Trang chủ' }}</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
        <!-- Styles / Scripts -->
         <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
        <script id="tailwind-config">
                tailwind.config = {
                    darkMode: "class",
                    theme: {
                        extend: {
                            colors: {
                                "primary": "#137fec",
                                "background-light": "#f6f7f8",
                                "background-dark": "#101922",
                            },
                            fontFamily: {
                                "display": ["Inter"]
                            },
                            borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
                        },
                    },
                }
            </script>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&amp;display=swap" rel="stylesheet"/>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>

        @vite(['resources/css/app.css'])
        
    </head>
    <body class="bg-background-light dark:bg-background-dark font-display text-text-main min-h-screen flex flex-col">
        

        {{ $slot }}

       

        @vite(['resources/js/app.js'])
    </body>
</html>

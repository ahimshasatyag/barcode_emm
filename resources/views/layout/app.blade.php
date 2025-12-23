<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>EMM</title>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; text-decoration: none; }
            body { min-height: 100vh; background: var(--background); color: var(--text); }
            header { width: 100%; position: fixed; left: 0; top: 0; right: 0; background-color: var(--surface); padding: 20px 6%; display: flex; justify-content: space-between; align-items: center; z-index: 999; }
            header .logo { display: flex; align-items: center; gap: 12px; font-size: 24px; text-transform: capitalize; letter-spacing: 1px; font-weight: 700; }
            header .logo img { height: 36px; width: auto; display: block; }
            nav a { font-size: 18px; text-transform: capitalize; margin: 15px; padding: 8px; color: var(--text); font-weight: 500; border-bottom: solid transparent 3px; transition: .3s ease; }
            nav a:hover { border-bottom: solid var(--primary) 3px; color: var(--primary); }
            .btn { display: inline-block; padding: 10px 30px; background-color: var(--primary); color: var(--on-primary); border-radius: 10px; transition: .3s ease; font-size: 20px; text-transform: capitalize; font-weight: 600; }
            #chek { display: none; }
            #chek:checked ~ nav { left: 0; opacity: 1; }
            label { font-size: 28px; cursor: pointer; color: var(--text); display: none; }
            .content { padding: 24px 6%; margin-top: 80px; }
            @media (max-width: 898px) { header { padding: 4%; transition: .3s ease; } nav a { margin: 10px; transition: .3s ease; } }
            @media (max-width: 798px) {
                header nav { position: absolute; left: -100%; top: 100%; right: 0; width: 100%; background-color: var(--surface); padding: 20px; border-radius: 10px; transition: .3s ease; opacity: 0; }
                header nav a { display: block; text-align: center; padding: 10px; box-shadow: 0 0 10px var(--primary); border-radius: 10px; margin-top: 30px; font-size: 22px; }
                label { display: block; }
            }
        </style>
    </head>
    <body>
        @php
            $logoPath = null;
            if (file_exists(public_path('logo.jpg'))) {
                $logoPath = 'logo.jpg';
            } elseif (file_exists(public_path('images/logo.jpg'))) {
                $logoPath = 'images/logo.jpg';
            } elseif (file_exists(public_path('images/emm_logo.png'))) {
                $logoPath = 'images/emm_logo.png';
            } elseif (file_exists(public_path('images/emma_logo.png'))) {
                $logoPath = 'images/emma_logo.png';
            } 
        @endphp

        <header>
            <input type="checkbox" id="chek">
            <label for="chek"><i class="fa-solid fa-bars"></i></label>
            <div class="logo">
                @php $fallback = 'images/emma_logo.png'; @endphp
                <img src="{{ asset($logoPath ?? $fallback) }}" alt="EMM Logo">
            </div>
            <nav>
                <a href="{{ route('dashboard', [], false) }}">Dashboard</a>
                <a href="{{ route('barcode.list', [], false) }}">Barcode</a>
            </nav>
        </header>

        <main class="content">
            @yield('content')
        </main>
    </body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>EMM</title>
        <style>
            html, body { height: 100%; margin: 0; }
            body { background: #f7fafc; font-family: system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif; }
            .page { min-height: 100vh; display: flex; align-items: center; justify-content: center; transition: transform .9s ease-in-out, opacity .9s ease-in-out; transform-origin: 50% 50%; transform: scale(1); opacity: 1; }
            .zoom-enter { transform: scale(.97); opacity: 0; }
            .zoom-leave { transform: scale(1.03); opacity: 0; }
            .wrap { text-align: center; }
            .img { max-width: 60vw; max-height: 60vh; }
        </style>
    </head>
    <body>
        <div class="page zoom-enter">
            <div class="wrap">
                <img id="emma" class="img" src="{{ asset('images/emma_logo.png') }}" alt="EMMA Logo">
            </div>
        </div>
        <script>
            const page = document.querySelector('.page');
            document.addEventListener('DOMContentLoaded', () => {
                requestAnimationFrame(() => {
                    page.classList.remove('zoom-enter');
                    setTimeout(() => {
                        page.classList.add('zoom-leave');
                        setTimeout(() => { window.location.assign("{{ route('dashboard', [], false) }}"); }, 900);
                    }, 1000);
                });
            });
        </script>
    </body>
</html>

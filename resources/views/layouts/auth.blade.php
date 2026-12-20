<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Account') · Stockroom</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="account-page">
    <main class="account-shell">
        <aside class="account-aside">
            <a class="brand" href="{{ route('home') }}" aria-label="Stockroom home">
                <span class="brand-icon" aria-hidden="true">S</span>
                <span>stockroom<span class="brand-period">.</span></span>
            </a>

            <div class="aside-copy">
                <p class="overline">INVENTORY, IN GOOD ORDER</p>
                <h2>Know what’s<br>on your shelves.</h2>
                <p class="aside-description">A clear view of your products, orders, and the people who keep things moving.</p>
            </div>

            <div class="shelf-card" aria-hidden="true">
                <div class="shelf-card-top">
                    <span>STOCK / 001</span>
                    <span class="shelf-status"><i></i> TRACKED</span>
                </div>
                <div class="shelf-rows">
                    <div class="shelf-row"><span class="shelf-box box-one"></span><span class="shelf-box box-two"></span><span class="shelf-box box-three"></span></div>
                    <div class="shelf-line"></div>
                    <div class="shelf-row"><span class="shelf-box box-four"></span><span class="shelf-box box-five"></span></div>
                    <div class="shelf-line"></div>
                </div>
                <div class="shelf-card-bottom">
                    <span>EVERY ITEM HAS A PLACE</span>
                    <span>↗</span>
                </div>
            </div>

            <p class="aside-footnote">A little more order, every day.</p>
        </aside>

        <section class="account-main">
            <div class="account-topline">
                <span class="topline-label">@yield('topline', 'ACCOUNT ACCESS')</span>
                @yield('top-action')
            </div>
            <div class="form-panel">
                @yield('content')
            </div>
            <footer class="account-footer">
                <span>STOCKROOM · INVENTORY MANAGEMENT</span>
                <span>BUILT FOR THE EVERYDAY</span>
            </footer>
        </section>
    </main>
</body>
</html>

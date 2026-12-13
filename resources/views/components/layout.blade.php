@props(['title'])
<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Nagi CRM</title>
    <link rel="icon" href="/mark.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/app.css">
    <script defer src="/app.js"></script>
</head>
<body @guest class="guest" @endguest>
@auth
    <header>
        <div class="wrap header-content">
            <a class="brand" href="{{ route('customers') }}"><img src="/mark.svg" alt="">Nagi <span>CRM</span></a>
            <nav aria-label="メインメニュー">
                @foreach(['customers' => '顧客一覧', 'accounts' => 'アカウント一覧'] as $route => $label)
                    <a href="{{ route($route) }}" @if(request()->routeIs($route)) aria-current="page" @endif><x-icon :name="$route"/>{{ $label }}</a>
                @endforeach
            </nav>
            <div class="profile">
                <x-avatar :user="auth()->user()"/>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout" title="ログアウト" aria-label="ログアウト"><x-icon name="logout"/></button>
                </form>
            </div>
        </div>
    </header>
@endauth
<main @auth class="wrap" @endauth>
    {{ $slot }}
</main>
</body>
</html>

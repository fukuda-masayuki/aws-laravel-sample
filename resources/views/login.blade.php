<x-layout title="ログイン">
    <div class="login-panel">
        <div class="scenery">
            <div class="brand"><img src="/mark.svg" alt="">Nagi <span>CRM</span></div>
        </div>
        <div class="login-content">
            <h1>ログイン</h1>
            <p>メールアドレスとパスワードを入力してください。</p>
            <form method="post" action="{{ route('login.store') }}">
                @csrf
                @if($errors->any())
                    <div class="error" role="alert">{{ $errors->first() }}</div>
                @endif
                <label for="email">メールアドレス</label>
                <div class="field">
                    <x-icon name="mail"/>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="name@example.com" autocomplete="username" maxlength="255" required>
                </div>
                <label for="password">パスワード</label>
                <div class="field">
                    <x-icon name="lock"/>
                    <input id="password" name="password" type="password" placeholder="パスワードを入力" autocomplete="current-password" maxlength="255" required>
                    <button type="button" class="toggle" aria-label="パスワードを表示" aria-pressed="false"><x-icon name="eye"/></button>
                </div>
                <button class="primary login-button">ログイン<x-icon name="arrow"/></button>
                @env('local')
                    <div class="demo"><span>デモアカウント</span><button type="button" id="fill">入力する</button>
                        <code>demo@example.com</code><code>demo1234</code>
                    </div>
                @endenv
            </form>
        </div>
    </div>
</x-layout>

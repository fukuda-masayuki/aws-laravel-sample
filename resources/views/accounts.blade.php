<x-layout title="アカウント一覧">
    <x-directory title="アカウント一覧" :records="$accounts" :q="$q">
        <table class="accounts">
            <thead>
                <tr><th>アカウント名</th><th>メールアドレス</th><th>所属部署</th><th>担当顧客数</th><th>登録日</th></tr>
            </thead>
            <tbody>
                @foreach($accounts as $account)
                    <tr>
                        <th scope="row"><x-avatar :user="$account"/>@if($account->is(auth()->user()))<small>自分</small>@endif</th>
                        <td data-label="メール" class="secondary">{{ $account->email }}</td>
                        <td data-label="所属部署">{{ $account->department ?? '未所属' }}</td>
                        <td data-label="担当顧客数">{{ $account->customers_count }} 件</td>
                        <td data-label="登録日" class="secondary">{{ $account->created_at->format('Y/m/d') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-directory>
</x-layout>

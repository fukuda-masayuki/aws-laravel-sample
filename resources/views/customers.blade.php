<x-layout title="顧客一覧">
    <x-directory title="顧客一覧" :records="$customers" :q="$q" :statuses="$statuses" :status="$status">
        <table>
            <thead>
                <tr><th>会社名</th><th>顧客名</th><th>メールアドレス</th><th>ステータス</th><th>自社担当者</th><th>最終連絡日</th></tr>
            </thead>
            <tbody>
                @foreach($customers as $customer)
                    <tr>
                        <th scope="row">{{ $customer->company }}</th>
                        <td data-label="顧客名">{{ $customer->name }}</td>
                        <td data-label="メール" class="secondary">{{ $customer->email }}</td>
                        <td data-label="ステータス"><span class="badge {{ $customer->status }}">{{ $statuses[$customer->status] }}</span></td>
                        <td data-label="自社担当者"><x-avatar :user="$customer->owner"/></td>
                        <td data-label="最終連絡日" class="secondary">{{ $customer->contacted_at->format('Y/m/d') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-directory>
</x-layout>

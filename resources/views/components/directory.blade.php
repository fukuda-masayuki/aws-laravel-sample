@props(['title', 'records', 'q', 'statuses' => [], 'status' => ''])
<div class="heading"><h1>{{ $title }}</h1><span>{{ $records->total() }}件</span></div>
<section class="directory" aria-label="{{ $title }}">
    <form class="filters" method="get" action="{{ url()->current() }}" role="search">
        <div class="field">
            <x-icon name="search"/>
            <input name="q" type="search" aria-label="キーワード" value="{{ $q }}" maxlength="80"
                placeholder="{{ $statuses ? '会社名・氏名・メールアドレスで検索' : '氏名・部署・メールアドレスで検索' }}">
        </div>
        @if($statuses)
            <div class="select">
                <select name="status" aria-label="ステータス">
                    <option value="">すべてのステータス</option>
                    @foreach($statuses as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <x-icon name="down"/>
            </div>
        @endif
        <button class="primary">検索</button>
        @if($q !== '' || $status !== '')
            <a class="reset" href="{{ url()->current() }}">クリア</a>
        @endif
    </form>
    @if($records->isEmpty())
        <div class="empty">
            <x-icon name="search"/>
            <strong>該当するデータがありません</strong>
            <a href="{{ url()->current() }}">すべて表示する</a>
        </div>
    @else
        {{ $slot }}
        <footer>
            <span>全 {{ $records->total() }} 件中　{{ $records->firstItem() }} – {{ $records->lastItem() }} 件</span>
            @if($records->hasPages())
                <nav aria-label="ページ切り替え">
                    @if($records->onFirstPage())
                        <span class="disabled"><x-icon name="back"/></span>
                    @else
                        <a href="{{ $records->previousPageUrl() }}" aria-label="前のページ"><x-icon name="back"/></a>
                    @endif
                    @foreach($records->getUrlRange(1, $records->lastPage()) as $page => $link)
                        <a href="{{ $link }}" @if($records->currentPage() === $page) aria-current="page" @endif>{{ $page }}</a>
                    @endforeach
                    @if($records->hasMorePages())
                        <a href="{{ $records->nextPageUrl() }}" aria-label="次のページ"><x-icon name="next"/></a>
                    @else
                        <span class="disabled"><x-icon name="next"/></span>
                    @endif
                </nav>
            @endif
        </footer>
    @endif
</section>

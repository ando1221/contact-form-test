@extends('layouts.admin')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('content')
<div class="admin">

    <h2 class="page-title">Admin</h2>

    <div class="admin__container">

        {{-- 検索フォーム --}}
        <form class="admin-search" method="GET" action="{{ route('admin') }}">

            <input
                type="text"
                name="keyword"
                placeholder="名前やメールアドレスを入力してください"
                value="{{ request('keyword') }}"
            >

            <select name="gender">
                <option value="">性別</option>
                <option value="all" @selected(request('gender') === 'all')>全て</option>
                <option value="1:男性" @selected(request('gender') === '1:男性')>男性</option>
                <option value="2:女性" @selected(request('gender') === '2:女性')>女性</option>
                <option value="3:その他" @selected(request('gender') === '3:その他')>その他</option>
            </select>

            <select name="category_id">
                <option value="">お問い合わせの種類</option>

                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected((string)request('category_id') === (string)$category)
                    >
                        {{ $category->content }}
                    </option>
                @endforeach
            </select>

            <input type="date" name="date" value="{{ request('date') }}">

            <div class="admin-search__right">
                <button type="submit" class="search-btn">検索</button>
                <a href="{{ route('admin') }}" class="reset-btn">リセット</a>
            </div>
        </form>

        {{-- エクスポート + ページネーション --}}
        <div class="admin-toolbar">
            <div class="admin-export">
                <a
                    href="{{ route('admin.export', request()->query()) }}"
                    class="export-btn"
                >
                    エクスポート
                </a>
            </div>

            <div class="admin-pagination-wrap">
                {{ $contacts->onEachSide(0)->links('vendor.pagination.admin') }}
            </div>
        </div>

        {{-- ヘッダー行 --}}
        <div class="admin-grid admin-grid--header">
            <div class="admin-grid__cell">お名前</div>
            <div class="admin-grid__cell">性別</div>
            <div class="admin-grid__cell">メールアドレス</div>
            <div class="admin-grid__cell">お問い合わせの種類</div>
            <div class="admin-grid__cell admin-grid__cell--detail"></div>
        </div>

        {{-- データ行 --}}
        @foreach ($contacts as $contact)
            <div class="admin-grid admin-grid--row">
                <div class="admin-grid__cell">
                    {{ $contact->last_name }} {{ $contact->first_name }}
                </div>
                <div class="admin-grid__cell">{{ $contact->gender_label }}</div>
                <div class="admin-grid__cell">{{ $contact->email }}</div>
                <div class="admin-grid__cell">{{ $contact->category_label }}</div>

                <div class="admin-grid__cell admin-grid__cell--detail">
                    <a href="#modal-{{ $contact->id }}" class="detail-btn">詳細</a>
                </div>
            </div>
        @endforeach

        {{-- 詳細モーダル --}}
        @foreach ($contacts as $contact)
            <div id="modal-{{ $contact->id }}" class="modal">
                <a href="#" class="modal__overlay"></a>

                <div class="modal__content">
                    <a href="#" class="modal__close">×</a>

                    <div class="modal__list-wrap">
                        <dl class="modal__list">
                            <dt>お名前</dt><dd>{{ $contact->last_name }} {{ $contact->first_name }}</dd>
                            <dt>性別</dt><dd>{{ $contact->gender_label }}</dd>
                            <dt>メールアドレス</dt><dd>{{ $contact->email }}</dd>
                            <dt>電話番号</dt><dd>{{ $contact->tel }}</dd>
                            <dt>住所</dt><dd>{{ $contact->address }}</dd>
                            <dt>建物名</dt><dd>{{ $contact->building }}</dd>
                            <dt>お問い合わせの種類</dt><dd>{{ $contact->category_label }}</dd>
                            <dt>お問い合わせ内容</dt>
                            <dd class="modal__content-text">{{ $contact->detail }}</dd>
                        </dl>
                    </div>

                    <form method="POST" action="{{ route('admin.contacts.destroy', $contact->id) }}">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="delete-btn">削除</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

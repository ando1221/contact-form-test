@extends('layouts.auth')

@section('css')
  <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endsection

@section('content')
  <div class="auth">

    <h2 class="page-title">Login</h2>

    <div class="auth__card">
      <form class="form" action="{{ route('login') }}" method="POST" novalidate>
        @csrf

        <div class="auth__group">
          <label>メールアドレス</label>
          <input
            type="email"
            name="email"
            placeholder="例）test@example.com"
            value="{{ old('email') }}"
          >
          @error('email')
            <p class="error__message">{{ $message }}</p>
          @enderror
        </div>

        <div class="auth__group">
          <label>パスワード</label>
          <input
            type="password"
            name="password"
            placeholder="例）coachtech1106"
          >
          @error('password')
            <p class="error__message">{{ $message }}</p>
          @enderror
        </div>

        <div class="auth__btn-area">
          <button type="submit">ログイン</button>
        </div>
      </form>
    </div>
  </div>
@endsection

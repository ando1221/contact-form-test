@extends('layouts.app')

@section('css')
  <link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')
  <div class="contact">
    <h2 class="page-title">Contact</h2>

    <form action="{{ route('contact.confirm') }}" method="POST" class="contact__form" novalidate>
      @csrf

      {{-- お名前 --}}
      <div class="contact__row">
        <label>お名前 <span class="required">※</span></label>

        <div>
          <div class="contact__inputs">
            <input type="text" name="last_name" placeholder="例）山田" value="{{ old('last_name') }}">
            <input type="text" name="first_name" placeholder="例）太郎" value="{{ old('first_name') }}">
          </div>

          @error('last_name')
            <p class="error__message">{{ $message }}</p>
          @enderror

          @error('first_name')
            <p class="error__message">{{ $message }}</p>
          @enderror
        </div>
      </div>

      {{-- 性別 --}}
      <div class="contact__row">
        <label>性別 <span class="required">※</span></label>

        <div>
          <div class="contact__radio">
            <label>
              <input type="radio" name="gender" value="1:男性" {{ old('gender') === '1:男性' ? 'checked' : '' }}>
              男性
            </label>

            <label>
              <input type="radio" name="gender" value="2:女性" {{ old('gender') === '2:女性' ? 'checked' : '' }}>
              女性
            </label>

            <label>
              <input type="radio" name="gender" value="3:その他" {{ old('gender') === '3:その他' ? 'checked' : '' }}>
              その他
            </label>
          </div>

          @error('gender')
            <p class="error__message">{{ $message }}</p>
          @enderror
        </div>
      </div>

      {{-- メールアドレス --}}
      <div class="contact__row">
        <label>メールアドレス <span class="required">※</span></label>

        <div>
          <input type="email" name="email" placeholder="例）test@example.com" value="{{ old('email') }}">

          @error('email')
            <p class="error__message">{{ $message }}</p>
          @enderror
        </div>
      </div>

      {{-- 電話番号 --}}
      <div class="contact__row">
        <label>電話番号 <span class="required">※</span></label>

        <div>
          <div class="contact__tel">
            <input type="text" name="tel1" placeholder="080" value="{{ old('tel1') }}">
            <span>-</span>
            <input type="text" name="tel2" placeholder="1234" value="{{ old('tel2') }}">
            <span>-</span>
            <input type="text" name="tel3" placeholder="5678" value="{{ old('tel3') }}">
          </div>

          @error('tel1')
            <p class="error__message">{{ $message }}</p>
          @enderror
          @error('tel2')
            <p class="error__message">{{ $message }}</p>
          @enderror
          @error('tel3')
            <p class="error__message">{{ $message }}</p>
          @enderror
        </div>
      </div>

      {{-- 住所 --}}
      <div class="contact__row">
        <label>住所 <span class="required">※</span></label>

        <div>
          <input
            type="text"
            name="address"
            placeholder="例）東京都渋谷区千駄ヶ谷1-2-3"
            value="{{ old('address') }}"
          >

          @error('address')
            <p class="error__message">{{ $message }}</p>
          @enderror
        </div>
      </div>

      {{-- 建物名 --}}
      <div class="contact__row">
        <label>建物名</label>

        <div>
          <input type="text" name="building" placeholder="例）千駄ヶ谷マンション101" value="{{ old('building') }}">

          @error('building')
            <p class="error__message">{{ $message }}</p>
          @enderror
        </div>
      </div>

      {{-- お問い合わせの種類 --}}
      <div class="contact__row">
        <label>お問い合わせの種類 <span class="required">※</span></label>

        <div>
          <select name="category_id">
            <option value="">選択してください</option>

            @foreach ($categories as $category)
              <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                {{ $category->content }}
              </option>
            @endforeach
          </select>

          @error('category_id')
            <p class="error__message">{{ $message }}</p>
          @enderror
        </div>
      </div>

      {{-- お問い合わせ内容 --}}
      <div class="contact__row">
        <label>お問い合わせ内容 <span class="required">※</span></label>

        <div>
          <textarea name="detail" rows="5" placeholder="お問い合わせ内容をご記入ください">{{ old('detail') }}</textarea>

          @error('detail')
            <p class="error__message">{{ $message }}</p>
          @enderror
        </div>
      </div>

      <div class="contact__btn-area">
        <button type="submit">確認画面</button>
      </div>
    </form>
  </div>
@endsection

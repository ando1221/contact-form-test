@extends('layouts.app')

@section('css')
  <link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
@endsection

@section('content')
  <div class="confirm">

    <h1 class="page-title">Confirm</h1>

    <form action="{{ route('contact.store') }}" method="POST">
      @csrf

      @foreach ($data as $key => $value)
        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
      @endforeach

      <table class="confirm__table">
        <tr>
          <th>お名前</th>
          <td>{{ $contact->full_name }}</td>
        </tr>

        <tr>
          <th>性別</th>
          <td>{{ $contact->gender_label }}</td>
        </tr>

        <tr>
          <th>メールアドレス</th>
          <td>{{ $contact['email'] }}</td>
        </tr>

        <tr>
          <th>電話番号</th>
          <td>{{ $contact['tel'] }}</td>
        </tr>

        <tr>
          <th>お問い合わせの種類</th>
          <td>{{ $contact->category_label }}</td>
        </tr>

        <tr>
          <th>お問い合わせ内容</th>
          <td>{{ $contact['detail'] }}</td>
        </tr>
      </table>

      <div class="confirm__btns">
        <button type="submit" class="btn-send">送信</button>
        <button type="submit" name="back" value="1" class="btn-back">修正</button>
      </div>
    </form>
  </div>
@endsection

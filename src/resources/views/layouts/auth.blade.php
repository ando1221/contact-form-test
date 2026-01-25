<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Attendance Management</title>
  <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}">
  <link rel="stylesheet" href="{{ asset('css/common.css') }}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inika:wght@400;700&display=swap" rel="stylesheet">

  @yield('css')
</head>

<body>
  <header class="site-header">
    <div class="header__inner">
      <div class="header-utilities">
        <a class="header__logo" href="{{ route('contact.index') }}">FashionablyLate</a>

        <nav>
          <ul class="header-nav">
            @if (request()->routeIs('login'))
              <li><a class="header-nav__link" href="{{ route('register') }}">register</a></li>
            @elseif (request()->routeIs('register'))
              <li><a class="header-nav__link" href="{{ route('login') }}">login</a></li>
            @endif
          </ul>
        </nav>
      </div>
    </div>
  </header>

  <main class="site-main">
    @yield('content')
  </main>
</body>
</html>
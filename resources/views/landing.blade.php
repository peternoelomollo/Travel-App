<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>home</title>
    <link rel="stylesheet" href="{{url('/css/home.css')}}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>



<!-- Header -->
  <header class="hero">
    <div class="navbar">
      <div class="logo">● TRAVEL</div>
      <nav>
        <ul>
          <li><a href="#">ГЛАВНАЯ</a></li>
          <li><a href="#">О НАС</a></li>
          <li><a href="#">ТУРЫ</a></li>
          <li><a href="#">ГАЛЕРЕЯ</a></li>
          <li><a href="#">ОТЗЫВЫ</a></li>
          <li><a href="#">КОНТАКТЫ</a></li>
        </ul>
      </nav>
    </div>
    <div class="hero-content">
      <h1>VISIT TOKYO</h1>
      <div class="hero-boxes">
        <div class="box">
          <p>Пару предложений текста и еще что-нибудь интересное для мотивации</p>
          <a href="#">ПОДРОБНЕЕ →</a>
        </div>
        <div class="box">
          <p>Пару предложений текста и еще что-нибудь интересное для мотивации</p>
          <a href="#">ПОДРОБНЕЕ →</a>
        </div>
        <div class="box">
          <p>Пару предложений текста и еще что-нибудь интересное для мотивации</p>
          <a href="#">ПОДРОБНЕЕ →</a>
        </div>
      </div>
    </div>
  </header>

  <!-- Popular Tours -->
<section class="tours">
    <h2>ПОПУЛЯРНЫЕ ТУРЫ </h2>
    <div class="tour-cards">
      <div class="tour-card">
        <div class="img-placeholder"></div>
        <h3>ТУР №1</h3>
        <p>и получите незабываемые</p>
      </div>
      <div class="tour-card">
        <div class="img-placeholder"></div>
        <h3>ТУР №2</h3>
        <p>и получите незабываемые</p>
      </div>
      <div class="tour-card">
        <div class="img-placeholder"></div>
        <h3>ТУР №3</h3>
        <p>и получите незабываемые</p>
      </div>
      <div class="tour-card">
        <div class="img-placeholder"></div>
        <h3>ТУР №4</h3>
        <p>и получите незабываемые</p>
      </div>
    </div>
</section>

  <!-- Inspire Section -->
  <section class="inspire">
    <div class="inspire-text">
      <h2>TRAVEL AND INSPIRE YOUR LIFE</h2>
      <a href="#" class="video-button">Смотреть видео</a>
      <p>Здесь может быть описание для видео, которое хорошо бы выглядело и мотивировало.</p>
    </div>
    <div class="inspire-videos">
      <div class="video-thumb"></div>
      <div class="video-thumb"></div>
    </div>
  </section>

</body>
</html>

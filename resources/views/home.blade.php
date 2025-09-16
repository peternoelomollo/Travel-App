<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Travel — Visit Tokyo</title>
</head>
<body>

  <x-layout>
    <x-slot:heading>
      LogIN Page
    </x-slot:heading>

<div class="container">
<header class="nav" role="navigation"aria-label="Main navigation">
  <div class="brand">
    <div class="logo">TR</div>
    <div style="font-weight:700">Travel</div>
    <div class="small">Explore the world</div>
                        {{-- <form class="d-flex" role="search">
                        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
                       <button class="btn btn-outline-success" type="submit">Search</button>
                       </form> --}}  
  </div>
         

      
      <nav class="nav-links" aria-label="Primary">
          <a href="#">Главная</a>
          <a href="#">О нас</a>
          <a href="#">Туры</a>
          <a href="#">Контакты</a>
      </nav>

    <div style="display:flex;gap:12px;align-items:center">
          <a class="btn" href="signup.html">Sign up</a>
    </div>

</header>


    <!-- HERO -->
<section class="hero" style=" background-image: url('/images/car_215707a4-0869-4a78-9bec-8355ef5225d9_640_0.jpg');">
      <div class="hero-content">
          <div class="hero-left">
          <h1>Visit Tokyo</h1>
          <p>Experience neon streets, ancient temples and modern culinary delights — carefully crafted tours and unforgettable moments.</p>

          <div class="hero-cta">
            <a class="btn" href="#">Book a tour</a>
            <a class="small" href="#">Learn more →</a>
          </div>
      </div>

        <div class="hero-side">
          <div class="round-step">01</div>
          <div class="round-step">02</div>
          <div class="round-step">03</div>
        </div>
     
</section>

    <!-- Popular Tours -->
<section class="section">
      <div class="section-title">Популярные туры</div>
      <div class="cards" aria-live="polite">
        <article class="card">
          <div class="thumb" style="background-image : url('/images/car_215707a4-0869-4a78-9bec-8355ef5225d9_640_0.jpg')"></div>
          <div class="card-body">
            <h3>ТУР №1 — Old Town Walk</h3>
            <p class="small">Stroll through lantern-lit streets and hidden shrines.</p>
          </div>
        </article>

        <article class="card">
          <div class="thumb" style="background-image:url('/images/car_215707a4-0869-4a78-9bec-8355ef5225d9_640_0.jpg')"></div>
          <div class="card-body">
            <h3>ТУР №2 — Temple Highlights</h3>
            <p class="small">Iconic temples and seasonal blossoms.</p>
          </div>
        </article>

        <article class="card">
          <div class="thumb" style="background-image:url('/images/car_215707a4-0869-4a78-9bec-8355ef5225d9_640_0.jpg')"></div>
          <div class="card-body">
            <h3>ТУР №3 — Food & Night Markets</h3>
            <p class="small">Taste the city: yakitori, ramen, and sweets.</p>
          </div>
        </article>

        <article class="card">
          <div class="thumb" style="background-image:url('/images/car_215707a4-0869-4a78-9bec-8355ef5225d9_640_0.jpg')"></div>
          <div class="card-body">
            <h3>ТУР №4 — Photographer's Day</h3>
            <p class="small">Sunrise, skyline, and cityscapes.</p>
          </div>
        </article>
      </div> 
</section>

    <!-- Big Banner -->
    <section class="large-banner" style="background-image:url('/images/car_215707a4-0869-4a78-9bec-8355ef5225d9_640_0.jpg');">
      <div class="banner-inner">
        <div class="kicker">Travel and inspire your life</div>
        <h2 class="h-intro">Create memories across mountains and coastlines</h2>
        <p class="small">Short trips, longer stories. Discover curated itineraries and local experiences.</p>
      </div>
    </section>





</div>

  <script>
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>


  </x-layout>
  
</body>
</html>
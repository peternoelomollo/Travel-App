<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>signup</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</head>
<x-layout>
      <x-slot:heading>
        settings
  </x-slot:heading>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Sign up — Travel</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="container" style="max-width:900px;">
    <header class="nav">
      <div class="brand">
        <div class="logo">TR</div>
        <div>
          <div style="font-weight:700">Travel</div>
          <div class="small">Join our community</div>
        </div>
      </div>
      <div style="display:flex;gap:12px;align-items:center">
        <a class="btn" href="index.html">Home</a>
      </div>
    </header>

    <main style="display:flex;gap:24px;margin-top:28px;align-items:flex-start;flex-wrap:wrap">
      <section style="flex:1;min-width:280px">
        <div class="form-card">
          <div class="kicker">Create an account</div>
          <h2 style="margin-bottom:8px">Sign up</h2>
          <p class="small" style="margin-bottom:16px">Register to manage bookings and receive exclusive offers.</p>

          <form id="signupForm" action="#" method="POST" novalidate>
            <label class="label" for="name">Full name</label>
            <input class="input" id="name" name="name" placeholder="Your name" required>

            <label class="label" for="email">Email</label>
            <input class="input" id="email" name="email" type="email" placeholder="you@example.com" required>

            <label class="label" for="password">Password</label>
            <input class="input" id="password" name="password" type="password" placeholder="password" required>

            <div style="display:flex;gap:12px;margin-top:10px;align-items:center">
              <button class="btn" type="submit">Create account</button>
              <a class="small" href="#">Already have an account?</a>
            </div>
          </form>
        </div>
      </section>

      <aside style="width:360px;min-width:260px;">
        <div style="background-image:url('images/signup-hero.jpg'); background-size:cover; border-radius:14px; min-height:260px; box-shadow: inset 0 -30px 60px rgba(0,0,0,0.45); display:flex; align-items:flex-end;">
          <div style="padding:18px;">
            <div style="font-weight:700; font-size:20px">Welcome aboard</div>
            <div class="small">Save favorites and get early access to deals</div>
          </div>
        </div>

        <div style="margin-top:12px" class="form-card">
          <div class="small">Or sign up with</div>
          <div style="display:flex; gap:8px; margin-top:10px">
            <button class="input" style="flex:1">Continue with Google</button>
            <button class="input" style="flex:1">Continue with Apple</button>
          </div>
        </div>
      </aside>
    </main>

    <footer class="footer" style="margin-top:28px">Questions? <a href="#" class="small">Contact us</a></footer>
  </div>

  <script>
    // Simple client-side validation demo (non-production)
    document.getElementById('signupForm').addEventListener('submit', function(e){
      e.preventDefault();
      const name = document.getElementById('name').value.trim();
      const email = document.getElementById('email').value.trim();
      const pwd = document.getElementById('password').value;
      if(!name || !email || !pwd){ alert('Please fill all fields'); return; }
      alert('Account created — replace this with your signup flow.');
      // redirect to admin or home for demo
      window.location = 'index.html';
    });
  </script>
</body>
</html>


</x-layout>
</body>
</html>
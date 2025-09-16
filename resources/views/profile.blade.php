<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Travel — Visit Tokyo</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

  <x-layout>
<x-slot:heading>
      LogIN Page
    </x-slot:heading>
  <div class="container" style="max-width:1300px;">
    <header class="nav">
      <div class="brand">
        <div class="logo">TR</div>
        <div>
          <div style="font-weight:700">Travel Admin</div>
          <div class="small">Dashboard</div>
        </div>
      </div>

      <div style="display:flex; gap:12px; align-items:center;">
        <div class="small">Admin</div>
        <a class="btn" href="index.html">Visit site</a>
      </div>
    </header>

    <main class="app" style="margin-top:20px">
      <aside class="sidebar" aria-label="Sidebar">
        <div style="margin-bottom:12px">
          <div style="font-weight:700">Overview</div>
          <div class="small">Welcome back — manager</div>
        </div>

        <nav>
          <div class="side-item active">Dashboard</div>
          <div class="side-item">Bookings</div>
          <div class="side-item">Tours</div>
          <div class="side-item">Users</div>
          <div class="side-item">Settings</div>
        </nav>
      </aside>

      <section class="dash-main">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px">
          <div>
            <div class="kicker">Overview</div>
            <h2 style="margin:0">Today's snapshot</h2>
            <div class="small">Real-time insights for tours & bookings</div>
          </div>
          <div class="admin-top-actions" style="display:flex;gap:8px">
            <button class="btn">New tour</button>
            <button class="btn" style="background:#444">Export</button>
          </div>
        </div>

        <div class="row" style="margin-bottom:20px">
          <div class="metric">
            <div class="small">Bookings</div>
            <div style="font-size:28px;font-weight:700">1,282</div>
            <div class="small">+8% from yesterday</div>
          </div>
          <div class="metric">
            <div class="small">Revenue</div>
            <div style="font-size:28px;font-weight:700">$23,410</div>
            <div class="small">+3% this week</div>
          </div>
          <div class="metric">
            <div class="small">Active users</div>
            <div style="font-size:28px;font-weight:700">7,912</div>
            <div class="small">New: 86</div>
          </div>
        </div>

        <div class="row" style="margin-bottom:20px">
          <div style="flex:2">
            <div class="table">
              <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
                <div class="small">Recent bookings</div>
                <div class="small">Showing last 7 days</div>
              </div>
              <table>
                <thead>
                  <tr>
                    <th>Booking ID</th>
                    <th>User</th>
                    <th>Tour</th>
                    <th>Date</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <tr><td>#B-8932</td><td>A. Ivanov</td><td>Temple Highlights</td><td>2025-09-02</td><td>Confirmed</td></tr>
                  <tr><td>#B-8927</td><td>M. Chen</td><td>Food & Night Markets</td><td>2025-09-01</td><td>Confirmed</td></tr>
                  <tr><td>#B-8910</td><td>L. Kim</td><td>Photographer's Day</td><td>2025-08-31</td><td>Cancelled</td></tr>
                  <tr><td>#B-8895</td><td>J. Smith</td><td>Old Town Walk</td><td>2025-08-30</td><td>Pending</td></tr>
                </tbody>
              </table>
            </div>
          </div>

          <aside style="flex:1; min-width:260px;">
            <div class="form-card" style="margin-bottom:16px">
              <div class="small">Quick actions</div>
              <div style="display:flex;flex-direction:column;gap:8px;margin-top:12px">
                <button class="btn">Create booking</button>
                <button class="btn" style="background:#444">Refund</button>
                <button class="btn" style="background:#2a2a2a">Contact user</button>
              </div>
            </div>

            <div class="form-card">
              <div class="small">Recent signups</div>
              <div style="margin-top:8px">
                <div style="padding:8px 0;border-bottom:1px solid rgba(255,255,255,0.03)"><strong>Y. Park</strong><div class="small">3 days ago</div></div>
                <div style="padding:8px 0;border-bottom:1px solid rgba(255,255,255,0.03)"><strong>M. Rossi</strong><div class="small">4 days ago</div></div>
                <div style="padding:8px 0"><strong>D. Lopez</strong><div class="small">6 days ago</div></div>
              </div>
            </div>
          </aside>
        </div>

      </section>
    </main>

  </div>

  <script>
    // small interactive demo: toggle sidebar items
    document.querySelectorAll('.side-item').forEach(el=>{
      el.addEventListener('click', ()=>{
        document.querySelectorAll('.side-item').forEach(s=>s.classList.remove('active'));
        el.classList.add('active');
      });
    });
  </script>
  </x-layout>
  
</body>
</html>
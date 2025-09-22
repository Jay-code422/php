<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Creative Journal</title>

  <!-- Optional Google Font -->
  <!-- <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet"> -->

  <style>
    :root {
      --bg: #1a1c28;
      --card: #232637;
      --soft: #2d3145;
      --text: #f2f4fa;
      --muted: #9da7bf;
      --brand: #d982ff;
      --brand-2: #ffb672;
      --ring: #413c5c;
      --shadow: 0 10px 30px rgba(0,0,0,0.3);
      --radius: 18px;
      --radius-sm: 12px;
      --maxw: 1100px;
    }

    * { box-sizing: border-box; }
    html, body { height: 100%; }

    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background:
        radial-gradient(1000px 700px at 80% -10%, rgba(217,130,255,0.2), transparent 60%),
        radial-gradient(800px 600px at -10% 30%, rgba(255,182,114,0.18), transparent 60%),
        var(--bg);
      color: var(--text);
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    a { color: inherit; text-decoration: none; }
    img { max-width: 100%; display: block; }

    .container { width: min(100% - 2rem, var(--maxw)); margin-inline: auto; }

    header {
      position: sticky; top: 0; z-index: 10;
      backdrop-filter: blur(8px);
      background: linear-gradient(180deg, rgba(26,28,40,.85), rgba(26,28,40,.5));
      border-bottom: 1px solid rgba(217,130,255,0.15);
    }

    .nav {
      display: flex; align-items: center; justify-content: space-between;
      padding: .9rem 0;
    }

    .brand {
      display: inline-flex; gap: .6rem; align-items: center; font-weight: 700; letter-spacing:.3px;
    }

    .brand-badge {
      width: 36px; height: 36px; border-radius: 10px;
      background: linear-gradient(135deg, var(--brand), var(--brand-2));
      display: grid; place-items: center; color: #1a1c28; font-weight: 900;
      box-shadow: 0 6px 18px rgba(217,130,255,0.35);
    }

    .menu { display: flex; gap: 1.2rem; align-items: center; }
    .menu a { color: var(--muted); font-weight: 600; }
    .menu a:hover { color: var(--text); }

    .cta {
      padding: .65rem 1rem; border-radius: 999px; font-weight: 700;
      background: linear-gradient(180deg, rgba(217,130,255,0.15), rgba(217,130,255,0.05));
      color: var(--text); border: 1px solid var(--ring);
      box-shadow: inset 0 0 0 1px rgba(217,130,255,0.15);
    }

    .cta:hover { box-shadow: inset 0 0 0 1px rgba(217,130,255,0.4); }

    .hero { padding: 5rem 0 3rem; }

    .hero h1 {
      font-size: clamp(2.2rem, 3vw + 1rem, 3.5rem);
      margin: 0.6rem 0 1.2rem;
      font-weight: 800;
    }

    .eyebrow {
      color: var(--brand-2);
      font-weight: 800;
      text-transform: uppercase;
      font-size: .75rem;
      letter-spacing: 0.1em;
    }

    .lead {
      color: var(--muted);
      font-size: 1.1rem;
      max-width: 600px;
    }

    .hero-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
      margin-top: 2rem;
    }

    .btn {
      padding: .75rem 1.2rem;
      font-weight: 700;
      border-radius: 12px;
      cursor: pointer;
      border: none;
      box-shadow: var(--shadow);
      background: linear-gradient(135deg, var(--brand), #bf5fff);
      color: #1a1c28;
    }

    .btn.secondary {
      background: transparent;
      border: 1px solid var(--ring);
      color: var(--text);
      box-shadow: none;
    }

    .btn.secondary:hover {
      border-color: var(--brand);
      color: var(--brand);
    }

    /* Optional adjustments to footer, cards, or other sections here... */

    @media (max-width: 720px) {
      .hero h1 {
        font-size: 2rem;
      }

      .btn {
        width: 100%;
      }

      .hero-actions {
        flex-direction: column;
        align-items: stretch;
      }
    }
  </style>
</head>

<body>
  <?php include('layouts/navbar.php'); ?>

  <section class="hero">
    <div class="container">
      <div class="eyebrow">Your Creative Companion</div>
      <h1>Insights on Design, Code & Innovation</h1>
      <p class="lead">Fresh tutorials, design ideas, and thought-provoking stories — delivered weekly. Built for creators who care about craft.</p>

      <div class="hero-actions">
        <a class="btn" href="#featured">Explore Articles</a>
        <a class="btn secondary" href="#newsletter">Subscribe</a>
      </div>
    </div>
  </section>

  <!-- Leave rest of content (cards, newsletter, footer, etc.) unchanged -->
  <?php include('layouts/footer.php'); ?>

  <script>
    document.getElementById('year')?.textContent = new Date().getFullYear();
  </script>
</body>
</html>

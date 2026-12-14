<?php require_once 'includes/config.php'; http_response_code(404); include 'includes/header.php'; ?>
<div class="not-found">
  <div>
    <div style="font-size:5rem;margin-bottom:1rem">🏗️</div>
    <div style="font-family:'Oswald',sans-serif;font-size:7rem;font-weight:700;color:var(--red);line-height:1">404</div>
    <h1 style="font-family:'Oswald',sans-serif;font-size:1.8rem;text-transform:uppercase;margin:1rem 0">This Shelf is Empty</h1>
    <p style="color:var(--grey);font-size:.9rem;line-height:1.7;max-width:420px;margin:0 auto 2rem">The page you're looking for has been moved, removed, or never existed. Let's get you back.</p>
    <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap">
      <a href="index.php" class="btn btn-red">Go Home</a>
      <a href="pages/contact.php" class="btn btn-outline">Contact Us</a>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>

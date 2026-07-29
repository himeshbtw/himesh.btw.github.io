<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your Cart — Oaken</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
  :root{--ink:#211B16;--teal:#2F5D62;--teal-dark:#20444A;--oak:#C9A272;--linen:#EDE4D3;--cream:#FBF8F2;--line:rgba(33,27,22,0.12);--shadow:0 20px 50px rgba(33,27,22,0.14);--radius:4px;}
  *{margin:0;padding:0;box-sizing:border-box;}
  body{font-family:'Inter',sans-serif;background:var(--linen);color:var(--ink);line-height:1.6;}
  a{color:inherit;text-decoration:none;}
  h1,h2{font-family:'Fraunces',serif;font-weight:600;}
  .container{max-width:900px;margin:0 auto;padding:40px 32px;}
  .logo{font-family:'Fraunces',serif;font-weight:700;font-size:23px;margin-bottom:40px;display:inline-block;}
  .logo span{color:var(--teal);}
  .btn{display:inline-flex;align-items:center;justify-content:center;padding:14px 28px;border-radius:var(--radius);font-size:14px;font-weight:600;border:none;cursor:pointer;font-family:inherit;transition:all .3s ease;}
  .btn-primary{background:var(--teal);color:var(--cream);}
  .btn-primary:hover{background:var(--teal-dark);}
  .btn-outline{background:transparent;border:1.5px solid var(--ink);color:var(--ink);}
  .btn-outline:hover{background:var(--ink);color:var(--cream);}
  .btn-danger{background:transparent;border:1.5px solid #7a2a1c;color:#7a2a1c;font-size:13px;padding:8px 16px;}
  .btn-danger:hover{background:#7a2a1c;color:var(--cream);}
  .cart-item{display:grid;grid-template-columns:100px 1fr auto;gap:24px;padding:24px 0;border-bottom:1px solid var(--line);align-items:center;}
  .cart-item img{width:100px;height:80px;object-fit:cover;border-radius:var(--radius);}
  .cart-item h3{font-size:18px;margin-bottom:4px;}
  .cart-item .sku{font-family:'IBM Plex Mono',monospace;font-size:11px;color:rgba(33,27,22,.5);}
  .cart-item .term{font-size:13px;color:rgba(33,27,22,.6);margin-top:6px;}
  .cart-item .price{font-family:'Fraunces',serif;font-size:22px;text-align:right;}
  .cart-item .price span{font-size:12px;color:rgba(33,27,22,.5);font-family:'Inter',sans-serif;}
  .summary{background:var(--cream);border:1px solid var(--line);border-radius:var(--radius);padding:32px;margin-top:40px;}
  .summary-row{display:flex;justify-content:space-between;padding:10px 0;font-size:15px;}
  .summary-row.total{border-top:1.5px solid var(--line);margin-top:12px;padding-top:18px;font-weight:600;font-size:18px;}
  .summary-row.total b{font-family:'Fraunces',serif;font-size:26px;}
  .actions{display:flex;gap:16px;margin-top:24px;flex-wrap:wrap;}
  .empty{text-align:center;padding:80px 20px;}
  .empty h2{font-size:28px;margin-bottom:12px;}
  .empty p{color:rgba(33,27,22,.6);margin-bottom:28px;}
  .toast-wrap{position:fixed;bottom:28px;right:28px;z-index:100;}
  .toast{background:var(--ink);color:var(--cream);padding:16px 20px;border-radius:var(--radius);min-width:280px;box-shadow:var(--shadow);transform:translateX(120%);opacity:0;transition:all .5s ease;}
  .toast.show{transform:translateX(0);opacity:1;}
  .toast strong{display:block;font-size:14px;}
  .toast span{font-size:12px;color:rgba(251,248,242,.6);}
  @media(max-width:640px){.cart-item{grid-template-columns:80px 1fr;}.cart-item .price{grid-column:2;text-align:left;margin-top:8px;}}
</style>
</head>
<body>
<div class="container">
  <a href="index.php" class="logo">OAKEN<span>.</span></a>
  <h1 style="font-size:36px;margin-bottom:8px;">Your cart</h1>
  <p style="color:rgba(33,27,22,.6);margin-bottom:32px;">Review your rental selections before checkout.</p>

  <div id="cartContent">
    <p style="color:rgba(33,27,22,.5)">Loading cart…</p>
  </div>
</div>
<div class="toast-wrap" id="toastWrap"></div>

<script>
const IS_LOGGED_IN = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;

function showToast(title, msg) {
  const wrap = document.getElementById('toastWrap');
  const t = document.createElement('div');
  t.className = 'toast';
  t.innerHTML = `<strong>${title}</strong><span>${msg}</span>`;
  wrap.appendChild(t);
  requestAnimationFrame(() => t.classList.add('show'));
  setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 500); }, 3600);
}

function renderEmpty(needLogin) {
  document.getElementById('cartContent').innerHTML = `
    <div class="empty">
      <h2>${needLogin ? 'Please log in' : 'Your cart is empty'}</h2>
      <p>${needLogin ? 'Log in to see items you\'ve added to your cart.' : 'Browse our catalog and add pieces to get started.'}</p>
      <a href="index.php${needLogin ? '#auth' : '#shop'}" class="btn btn-primary">${needLogin ? 'Go to login' : 'Browse catalog'}</a>
    </div>`;
}

function renderCart(data) {
  if (!data.items.length) { renderEmpty(false); return; }

  let html = '';
  data.items.forEach(item => {
    html += `
      <div class="cart-item" data-id="${item.id}">
        <img src="${item.image}" alt="${item.name}">
        <div>
          <span class="sku">${item.sku}</span>
          <h3>${item.name}</h3>
          <p class="term">${item.months}-month rental term</p>
          <button class="btn btn-danger" onclick="removeItem(${item.id})" style="margin-top:10px">Remove</button>
        </div>
        <div class="price">$${Math.round(item.monthly_price)}<span>/mo</span></div>
      </div>`;
  });

  html += `
    <div class="summary">
      <div class="summary-row"><span>Items</span><span>${data.count}</span></div>
      <div class="summary-row"><span>Delivery &amp; setup</span><span>Free</span></div>
      <div class="summary-row"><span>Damage protection</span><span>Included</span></div>
      <div class="summary-row total"><span>Monthly total</span><b>$${Math.round(data.total)}/mo</b></div>
      <div class="actions">
        <button class="btn btn-primary" onclick="doCheckout()">Confirm rental order</button>
        <a href="index.php#shop" class="btn btn-outline">Continue shopping</a>
      </div>
    </div>`;

  document.getElementById('cartContent').innerHTML = html;
}

function loadCart() {
  if (!IS_LOGGED_IN) { renderEmpty(true); return; }

  fetch('get_cart.php')
    .then(r => r.json())
    .then(data => { if (data.ok) renderCart(data); })
    .catch(() => { document.getElementById('cartContent').innerHTML = '<p>Could not load cart. Is XAMPP running?</p>'; });
}

function removeItem(id) {
  const fd = new FormData();
  fd.append('rental_id', id);
  fetch('remove_from_cart.php', { method: 'POST', body: fd })
    .then(r => r.json())
    .then(data => {
      if (data.ok) { showToast('Removed', data.message); loadCart(); }
      else showToast('Error', data.message);
    });
}

function doCheckout() {
  fetch('checkout.php', { method: 'POST' })
    .then(r => r.json())
    .then(data => {
      if (data.ok) {
        showToast('Order confirmed', data.message);
        setTimeout(() => { window.location.href = 'index.php'; }, 2000);
      } else if (data.need_login) {
        window.location.href = 'index.php#auth';
      } else {
        showToast('Error', data.message);
      }
    });
}

loadCart();
</script>
</body>
</html>

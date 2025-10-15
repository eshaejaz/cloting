<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fashion Store</title>
    <link rel="stylesheet" href="styles.css">
    <script defer src="script.js"></script>
    <title>Product Cards</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <script defer src="script.js"></script>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
{{-- <script defer src="{{ asset('js/app.js') }}"></script>  --}} {{-- only if you add it --}}

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        header {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background-color: black;
            color: white;
        }
        .logo img {
            height: 50px;
        }
        nav ul {
            list-style: none;
            display: flex;
            margin-left: auto;
        }
        nav ul li {
            margin: 0 15px;
        }
        .icons {
            margin-left: auto;
        }
        .hero {
            position: relative;
            overflow: hidden;
            max-width: 100%;
        }
        .slider {
            display: flex;
            transition: transform 0.5s ease-in-out;
        }
        .hero {
    position: relative;
    overflow: hidden;
    max-width: 100%;
    height: 400px; /* بینر کا معیاری سائز */
}

.slider video {
    width: 100%;
    height: 100%;
    object-fit: cover; /* ویڈیو کو بینر کے سائز میں فٹ کرنے کے لیے */
}
body {
            font-family: Arial, sans-serif;
            text-align: center;
            background-color: #f9f5f0;
        }
        .container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            max-width: 800px;
            margin: auto;
            padding: 20px;
        }
        .category a {
    text-decoration: none; /* Removes underline */
    color: black !important; /* Forces black text */
    font-weight: bold; /* Makes text bold */
}

        .category {
            text-align: center;
        }
        .category img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #ccc;
        }
        h2 {
            margin-bottom: 20px;
            font-size: 24px;
            color: #333;
        }
.new-arrivals {
            text-align: center;
            padding: 20px;
        }
        .products {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        .product {
            width: 250px;
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .product:hover {
            transform: rotateY(10deg) rotateX(5deg) scale(1.05);
        }
        .product img {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }
        .product h3 {
            font-size: 16px;
            margin: 10px 0;
        }
        .product p {
            font-size: 14px;
            color: #555;
        }
        .price {
            font-weight: bold;
            color: #000;
        }
        body {
            font-family: Arial, sans-serif;
        }
        .accessories-section a {
    text-decoration: none; /* Link ka underline hata dega */
    color: black !important; /* Text ko black force karega */
    font-weight: bold; /* Text ko thoda mota (bold) karega */
    display: block; /* Pura element clickable banayega */
    text-align: center; /* Text ko center me rakhega */
}

        .accessories-section {
            width: 90%;
            margin: auto;
            padding: 20px 0;
        }
        .swiper {
            width: 100%;
            overflow: hidden;
        }
        .swiper-wrapper {
            display: flex;
            flex-wrap: nowrap;
        }
        .swiper-slide {
            width: auto;
            flex-shrink: 0;
            text-align: center;
            margin:3px; /* Adds spacing between slides */
        }
        .swiper-slide img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 10px;
        }

        

        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background-color: #f9f5f0;
        }
        .products {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
            padding: 20px;
        }
        .product {
            width: 250px;
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .product:hover {
            transform: rotateY(10deg) rotateX(5deg) scale(1.05);
        }
        .product img {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }
        .product h3 {
            font-size: 16px;
            margin: 10px 0;
        }
        .price {
            font-weight: bold;
            color: #000;
        }


        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            background-color: #f9f9f9;
        }
        footer {
            background-color: #fdfaf5;
            padding: 40px 10%;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            border-top: 1px solid #ddd;
        }
        .footer-column {
            width: 45%;
            min-width: 250px;
        }
        .footer-column h3 {
            font-size: 16px;
            margin-bottom: 10px;
            color: #000;
            font-weight: bold;
        }
        .footer-column ul {
            list-style: none;
        }
        .footer-column ul li {
            margin: 5px 0;
        }
        .footer-column ul li a {
            text-decoration: none;
            color: #666;
            font-size: 14px;
        }
        .footer-column ul li a:hover {
            color: #000;
        }
        .social-icons {
            margin-top: 10px;
        }
        .social-icons a {
            margin-right: 10px;
            display: inline-block;
        }
        .social-icons img {
            width: 24px;
            height: 24px;
        }
        .payments {
            margin-top: 10px;
            font-size: 14px;
            color: #666;
        }
        .payments img {
            width: 50px;
            margin-right: 5px;
        }
        .copyright {
            text-align: center;
            font-size: 12px;
            color: #666;
            margin-top: 20px;
        }
        /* Cart counter top-right */
.cart-container {
  position: fixed;
  top: 20px;
  right: 30px;
  font-size: 28px;
  color: #333;
}

.cart-container i {
  font-size: 32px;
}

#cart-count {
 
  color: #fff;
  font-size: 14px;
  font-weight: bold;
  border-radius: 50%;
  padding: 4px 8px;
  position: absolute;
  top: -10px;
  right: -10px;
  transition: transform 0.3s ease;
}

/* Button Styling */
.add-to-cart {
  margin-top: 10px;
  padding: 10px 18px;
  background: linear-gradient(135deg, #ff6a00, #ee0979);
  color: #fff;
  border: none;
  border-radius: 25px;
  cursor: pointer;
  font-weight: bold;
  font-size: 14px;
  transition: all 0.3s ease;
  box-shadow: 0 4px 10px rgba(0,0,0,0.15);
}

.add-to-cart:hover {
  transform: scale(1.05);
  background: linear-gradient(135deg, #ee0979, #ff6a00);
}

/* Click animation */
.add-to-cart:active {
  transform: scale(0.95);
}

/* Cart bump animation */
.bump {
  transform: scale(1.2);
}
body {
  font-family: Arial, sans-serif;
  padding: 30px;
}

.products {
  display: flex;
  gap: 20px;
  flex-wrap: wrap;
}

.product {
  width: 200px;
  border: 1px solid #ccc;
  padding: 10px;
  cursor: pointer;
}

.product img {
  width: 100%;
  height: auto;
}

/* Modal Styling */
.modal {
  display: none;
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.6);
  z-index: 1000;
}

.modal-content {
  background: #fff;
  margin: 5% auto;
  padding: 20px;
  width: 80%;
  position: relative;
}

.close {
  position: absolute;
  top: 10px; right: 20px;
  font-size: 30px;
  cursor: pointer;
}

.product-detail {
  display: flex;
  gap: 40px;
}

.left img {
  width: 400px;
}

.right {
  max-width: 400px;
}

.size-options button,
.qty-controls button,
.add-to-cart,
.buy-now {
  margin: 5px;
  padding: 10px 15px;
  border: 1px solid #000;
  background: #fff;
  cursor: pointer;
}

.buy-now {
  background: #000;
  color: #fff;
  width: 100%;
}

.add-to-cart {
  width: 100%;
}

.size-chart {
  display: block;
  margin: 10px 0;
  text-decoration: underline;
}
/* Extra side space hatane ke liye */
html, body {
    margin: 0;
    padding: 0;
    width: 100%;
    overflow-x: hidden; /* Horizontal scroll hatane ke liye */
}

/* Container ko full width karna */
.container {
    width: 100%;
    max-width: 100% !important;
    margin: 0 auto;
    padding: 20px;
}
.products {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); /* 250 → 300 kiya */
    gap: 25px;
    width: 100%;
    max-width: 1400px;  /* zyada space use karega */
    margin: 0 auto;
    padding: 20px;
}

.product-card img {
    width: 100%;
    height: 320px;   /* 250 → 320 kiya */
    object-fit: cover;
}
.products {
  display: grid;
  grid-template-columns: repeat(4, 1fr); /* ek row me 4 product */
  gap: 0; /* products ke beech ka space khatam */
}

.product {
  text-align: center;
  padding: 10px;
}

.product img {
  width: 100%;
  height: auto;
  display: block;
}

    </style>
</head>
<body>
    <!-- CART ICON HEADER -->
<header style="background-color: black; padding: 10px 0; display: flex; align-items: center;">
    <div style="display: flex; align-items: center; flex: 1;">
        <img src="{{ asset('assets/img/whatsap-removebg-preview.png') }}" alt="WhatsApp" width="30" style="margin-right: 10px;">
        <img src="{{ asset('assets/img/call2-removebg-preview.png') }}" alt="Call" width="30" style="margin-right: 10px;">
        <input type="text" placeholder="Search" style="padding: 5px; border-radius: 5px; border: none;">
    </div>
    <div style="text-align: center; flex: 1;">
        <img src="{{ asset('assets/img/logo.avif') }}" alt="LimeLight Logo" style="height: 50px;">
    </div>
    <div style="display: flex; align-items: center; flex: 1; justify-content: flex-end;">
        <img src="{{ asset('assets/img/cards-removebg-preview.png') }}" alt="Delivery" width="30" style="margin-right: 10px;">
        <select style="padding: 5px; border-radius: 5px;">
            <option>PKR</option>
        </select>
        
        <!-- CART ICON WITH COUNTER -->
        <div style="position: relative; margin-left: 10px;">
            <img src="{{ asset('assets/img/cart44-removebg-preview.png') }}" alt="Cart" width="35">
            <span id="cart-count" 
                  style="position:absolute; top:-5px; right:-10px; background:red; color:white; 
                         border-radius:50%; padding:2px 6px; font-size:12px;">0</span>
        </div>
    </div>
</header>
    
    
    

    <nav>
        <ul>
           
        </ul>
    </nav>
   
    <section class="hero">
        <div class="slider">
            <video src="{{ asset('assets/img/Limelight Velvet Ready-to-Wear Collection _ Featuring Maya Ali _ Winter Glam 2024.mp4') }}" autoplay muted loop></video>

        </div>
    </section>

<div class="container">
  <div class="category">
    <a href="{{ route('summer') }}">
      <img src="{{ asset('assets/img/summer.webp') }}" alt="Summer Collection">
      <p>SUMMER COLLECTION</p>
    </a>
  </div>

  <div class="category">
    <a href="{{ route('dailywear') }}">
      <img src="{{ asset('assets/img/daily wear.webp') }}" alt="Daily Wear">
      <p>DAILY WEAR</p>
    </a>
  </div>

  <div class="category">
    <a href="{{ route('glam-pret') }}">
      <img src="{{ asset('assets/img/glam.webp') }}" alt="Glam">
      <p>GLAM</p>
    </a>
  </div>

  <div class="category">
    <a href="{{ route('signature') }}">
      <img src="{{ asset('assets/img/SIGNATURE.webp') }}" alt="Signature">
      <p>SIGNATURE</p>
    </a>
  </div>

  <div class="category">
    <a href="{{ route('formals') }}">
      <img src="{{ asset('assets/img/FORMAL.webp') }}" alt="Formal">
      <p>FORMAL</p>
    </a>
  </div>

  <div class="category">
    <a href="{{ route('co-ords') }}">
      <img src="{{ asset('assets/img/CO-ORDS.jpg') }}" alt="Co-Ords">
      <p>CO-ORDS</p>
    </a>
  </div>

  <div class="category">
    <a href="{{ route('eastern-tops') }}">
      <img src="{{ asset('assets/img/EASTERN TOPS.webp') }}" alt="Eastern Tops">
      <p>EASTERN TOPS</p>
    </a>
  </div>
</div>
  <div class="accessories-section">
  <h1>Accessories</h1>
  <div class="swiper mySwiper">
    <div class="swiper-wrapper">
 <div class="swiper-slide">
        <a href="{{ route('belts') }}">
          <img src="{{ asset('assets/img/Belts.webp') }}" alt="Belts">
          <p>Belts</p>
        </a>
      </div>
      <div class="swiper-slide">
        <a href="{{ route('jewerly') }}">
          <img src="{{ asset('assets/img/Jewellery.webp') }}" alt="Jewellery">
          <p>Jewellery</p>
        </a>
      </div>

      

      <div class="swiper-slide">
        <a href="{{ route('watches') }}">
          <img src="{{ asset('assets/img/Watches.webp') }}" alt="Watches">
          <p>Watches</p>
        </a>
      </div>

      <div class="swiper-slide">
        <a href="{{ route('glassess') }}">
          <img src="{{ asset('assets/img/Sunglasses.webp') }}" alt="Sunglasses">
          <p>Sunglasses</p>
        </a>
      </div>
 <div class="swiper-slide">
        <a href="{{ route('watches') }}">
          <img src="{{ asset('assets/img/Watches.webp') }}" alt="Watches">
          <p>Watches</p>
        </a>
      </div>
      
      <div class="swiper-slide">
        <a href="{{ route('Hair Accessories') }}">
          <img src="{{ asset('assets/img/Hair.webp') }}" alt="Hair Accessories">
          <p>Hair Bands</p>
        </a>
      </div>

      
      <div class="swiper-slide">
        <a href="{{ route('belts') }}">
          <img src="{{ asset('assets/img/Belts.webp') }}" alt="Belts">
          <p>Belts</p>
        </a>
      </div>

    </div>
  </div>
</div>

<h1>New Arrivals</h1>

<div class="products">
  <div class="product" onclick="openDetail('{{ asset('assets/img/w4.webp') }}', '2 Piece Velvet Suit', 'RS.13,999')">
    <img src="{{ asset('assets/img/w4.webp') }}" alt="Product 1">
    <h3>2 Piece Velvet Suit</h3>
    <p class="price">Rs. 13,999</p>
  </div>
  <div class="product" onclick="openDetail('{{ asset('assets/img/ff.webp') }}', '2 Piece Velvet Suit', 'RS.14,999')">
    <img src="{{ asset('assets/img/ff.webp') }}" alt="Product 2">
    <h3>2 Piece Velvet Suit</h3>
    <p class="price">Rs. 14,999</p>
  </div>
  <div class="product" onclick="openDetail('{{ asset('assets/img/w2.webp') }}', '3 Piece Velvet Suit', 'RS.17,999')">
    <img src="{{ asset('assets/img/w2.webp') }}" alt="Product 3">
    <h3>3 Piece Velvet Suit</h3>
    <p class="price">Rs. 17,999</p>
  </div>
  <div class="product" onclick="openDetail('{{ asset('assets/img/w1.webp') }}', '3 Piece Velvet Suit', 'RS.18,999')">
    <img src="{{ asset('assets/img/w1.webp') }}" alt="Product 4">
    <h3>3 Piece Velvet Suit</h3>
    <p class="price">Rs. 18,999</p>
  </div>
</div>

<!-- SINGLE Product Detail Modal -->
<div id="product-modal" class="modal" style="display:none">
  <div class="modal-content">
    <span class="close" onclick="closeDetail()">&times;</span>
    <div class="product-detail">
      <div class="left">
        <img id="modal-img" src="{{ asset('assets/img/w4.webp') }}" alt="Product Image">
      </div>
      <div class="right">
        <h1 id="modal-title">Product Title</h1>
        <p class="price" id="modal-price">Price</p>

        <div class="size">
          <label>Size:</label>
          <div class="size-options">
            <button type="button">S</button>
            <button type="button">M</button>
            <button type="button">L</button>
            <button type="button">Custom Size</button>
          </div>
        </div>

        <div class="quantity">
          <label>Quantity:</label>
          <div class="qty-controls">
            <button type="button" onclick="changeQty(-1)">−</button>
            <span id="qty">1</span>
            <button type="button" onclick="changeQty(1)">+</button>
          </div>
        </div>

        <a href="#" class="size-chart">Size Chart</a>

        <div class="actions">
          <button type="button" class="add-to-cart">ADD TO CART
            
          </button>
          <button type="button" class="buy-now">BUY IT NOW</button>
        </div>

        <div class="share">
          <span>SHARE</span>
          <a href="#">F</a>
          <a href="#">M</a>
          <a href="#">L</a>
        </div>

        <!-- 🔒 Hidden forms (stay hidden, don’t affect design) -->
        <form id="cartForm" action="{{ route('cart.add') }}" method="POST" style="display:none;">
          @csrf
          <input type="hidden" name="product_id" id="f_product_id">
          <input type="hidden" name="title"      id="f_title">
          <input type="hidden" name="price"      id="f_price">
          <input type="hidden" name="image"      id="f_image">
          <input type="hidden" name="size"       id="f_size">
          <input type="hidden" name="qty"        id="f_qty" value="1">
        </form>

        <form id="buyForm" action="{{ route('cart.buyNow') }}" method="POST" style="display:none;">
          @csrf
          <input type="hidden" name="product_id" id="b_product_id">
          <input type="hidden" name="title"      id="b_title">
          <input type="hidden" name="price"      id="b_price">
          <input type="hidden" name="image"      id="b_image">
          <input type="hidden" name="size"       id="b_size">
          <input type="hidden" name="qty"        id="b_qty" value="1">
        </form>
      </div>
    </div>
  </div>
</div>
</footer>

<p class="copyright">© 2024, Limelight. Powered by abcxyz</p>

</body>
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

{{-- Single tiny script to intercept clicks (no design change, no backend needed) --}}
<script>
/* ---------- Swiper (unchanged) ---------- */
document.addEventListener("DOMContentLoaded", function () {
  new Swiper(".mySwiper", {
    slidesPerView: 2,
    spaceBetween: 10,
    loop: true,
    autoplay: { delay: 2000, disableOnInteraction: false },
    speed: 1000,
    breakpoints: {
      320: { slidesPerView: 2, spaceBetween: 10 },
      768: { slidesPerView: 3, spaceBetween: 15 },
      1024: { slidesPerView: 4, spaceBetween: 20 }
    }
  });
});

/* ---------- Modal + Qty (unchanged) ---------- */
function openDetail(img, title, price) {
  document.getElementById('modal-img').src = img;
  document.getElementById('modal-title').innerText = title;
  document.getElementById('modal-price').innerText = price;
  document.getElementById('qty').innerText = 1;
  document.getElementById('product-modal').style.display = 'block';

  // Store useful info for cart calls (no visual change)
  const addBtn = document.querySelector('.actions .add-to-cart');
  addBtn.dataset.title = title;   // used by PRODUCT_IDS lookup below
  addBtn.dataset.qtyEl = '#qty';  // where to read qty from
}

function closeDetail() {
  document.getElementById('product-modal').style.display = 'none';
}

function changeQty(change) {
  const qtyElem = document.getElementById('qty');
  let qty = parseInt(qtyElem.innerText);
  qty = Math.max(1, qty + change);
  qtyElem.innerText = qty;
}

/* ---------- Cart UI counters + bump animation (kept) ---------- */
let cartCount = 0;
const cartCountEl = document.getElementById("cart-count");

/* ---------- Backend wiring (design-safe) ---------- */
// 1) Map product titles to real DB IDs (fill with your actual IDs from products table)
//    This avoids changing your HTML. Update the right side numbers to match your DB.
const PRODUCT_IDS = {
  "2 Piece Velvet Suit": 1,
  "3 Piece Velvet Suit": 2
  // add more titles → ids as needed
};

// 2) Helper: CSRF + POST
const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';
const post = (url, payload={}) =>
  fetch(url, {
    method: 'POST',
    headers: {
      'X-CSRF-TOKEN': CSRF,
      'Accept': 'application/json',
      'Content-Type': 'application/json'
    },
    body: JSON.stringify(payload)
  }).then(r => { if(!r.ok) throw new Error('Request failed'); return r.json(); });

// 3) Update counters if present (safe: does nothing if elements absent)
const setCounters = c => {
  if (cartCountEl) {
    cartCountEl.textContent = c.count;
    cartCountEl.classList.add("bump");
    setTimeout(() => cartCountEl.classList.remove("bump"), 300);
  }
  const totalEl = document.getElementById('cart-total');
  if (totalEl) totalEl.textContent = Number(c.total || 0).toFixed(2);
  document.dispatchEvent(new CustomEvent('cart:updated', { detail: c }));
};

// 4) Initial sync (won’t change layout)
window.addEventListener('load', () => {
  fetch('{{ route('cart.get') }}', { headers: { 'Accept': 'application/json' } })
    .then(r => r.ok ? r.json() : null)
    .then(c => c && setCounters(c))
    .catch(() => {});
});

// 5) Hook existing ".add-to-cart" button INSIDE the modal
document.addEventListener('click', async (e) => {
  const btn = e.target.closest('.actions .add-to-cart');
  if (!btn) return;

  // Determine product id from title
  const title = btn.dataset.title || document.getElementById('modal-title')?.innerText?.trim();
  const id = PRODUCT_IDS[title];
  const qtySel = btn.dataset.qtyEl || '#qty';
  const qtyEl = document.querySelector(qtySel);
  const qty = qtyEl ? Number(qtyEl.textContent || qtyEl.value || 1) : 1;

  if (!id) { console.warn('No product ID mapped for title:', title); return; }

  try {
    // Call your Laravel cart routes (JSON)
    const cart = await post('{{ route('cart.add') }}', { id, qty });
    setCounters(cart);
  } catch (err) {
    console.error(err);
  }
});

// 6) Also make the grid cards’ simple “ADD TO CART” buttons (if any) call backend
document.addEventListener('click', async (e) => {
  const gridBtn = e.target.closest('.add-to-cart:not(.actions .add-to-cart)');
  if (!gridBtn) return;

  // Try to infer title from nearest .product card h3
  const card = gridBtn.closest('.product') || document;
  const title = card.querySelector('h3')?.innerText?.trim();
  const id = PRODUCT_IDS[title];
  const qty = 1;

  if (!id) { console.warn('No product ID mapped for title:', title); return; }

  try {
    const cart = await post('{{ route('cart.add') }}', { id, qty });
    setCounters(cart);
  } catch (err) {
    console.error(err);
  }

  // BUY NOW: add the current modal item, then go to checkout
document.addEventListener('click', async (e) => {
  const btn = e.target.closest('.actions .buy-now');
  if (!btn) return;

  const title = document.getElementById('modal-title')?.innerText?.trim();
  const id = (window.PRODUCT_IDS || {})[title];
  const qty = Number(document.getElementById('qty')?.innerText || 1);

  if (!id) { console.warn('Missing PRODUCT_IDS mapping for', title); return; }

  try {
    await fetch('{{ route('cart.add') }}', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ id, qty })
    });
    window.location.href = '{{ route('checkout.show') }}';
  } catch (err) {
    console.error(err);
  }

   // Intercept clicks on your existing buttons anywhere on the page
  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.add-to-cart, .buy-now');
    if (!btn) return;
    e.preventDefault();
    alert('🛑 Purchasing is not available right now. Please check back later.');
  }, { passive: false });
});
});
(() => {
  // Use the first modal block you have on the page
  const modal = document.getElementById('product-modal') || document.querySelector('.modal');
  if (!modal) return;

  const modalImg   = modal.querySelector('#modal-img');
  const modalTitle = modal.querySelector('#modal-title');
  const modalPrice = modal.querySelector('#modal-price');
  const qtyEl      = modal.querySelector('#qty');

  // Open the detail modal and fill content
  window.openDetail = function(imgUrl, title, price){
    if (modalImg)   modalImg.src = imgUrl;
    if (modalTitle) modalTitle.textContent = title;
    if (modalPrice) modalPrice.textContent = price;
    if (qtyEl)      qtyEl.textContent = '1';

    // show modal (works even if you don't have a special "show" class)
    modal.style.display = 'block';
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden'; // prevent background scroll
  };

  // Close the modal
  window.closeDetail = function(){
    modal.style.display = 'none';
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = ''; // restore scroll
  };

  // Change quantity inside the modal
  window.changeQty = function(delta){
    if (!qtyEl) return;
    let v = parseInt(qtyEl.textContent || '1', 10);
    if (isNaN(v)) v = 1;
    v = Math.max(1, v + delta);
    qtyEl.textContent = String(v);
  };

  // Close when clicking outside the content
  modal.addEventListener('click', (e) => {
    if (e.target === modal) window.closeDetail();
  });

  // Close on Escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') window.closeDetail();
  });

  // For now: block buying and show a friendly message (no backend errors)
  function purchasingDisabled(){
    alert('🛑 Purchasing is not available right now. Please check back later.');
  }

  // Intercept clicks on the modal's action buttons
  modal.addEventListener('click', (e) => {
    const btn = e.target.closest('.add-to-cart, .buy-now');
    if (!btn) return;
    e.preventDefault();
    purchasingDisabled();
  });

  // If you also have "Add to Cart / Buy" buttons outside the modal, catch them too:
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('.add-to-cart, .buy-now');
    // Skip if that button lives inside our modal (already handled above)
    if (!btn || modal.contains(btn)) return;
    e.preventDefault();
    purchasingDisabled();
  }, { passive: false });

})();

(() => {
  const modal = document.getElementById('product-modal') || document.querySelector('.modal');
  if (!modal) return;

  const right       = modal.querySelector('.right');
  const modalImg    = modal.querySelector('#modal-img');
  const modalTitle  = modal.querySelector('#modal-title');
  const modalPrice  = modal.querySelector('#modal-price');
  const qtyEl       = modal.querySelector('#qty');
  const sizeBtns    = modal.querySelectorAll('.size-options button');

  let selectedSize = '';

  // helper: strip "RS.", commas etc → number
  const parsePrice = (t) => parseInt(String(t).replace(/[^\d]/g, ''), 10) || 0;

  // your card calls this; we extend it to stash data on the modal for the form
  window.openDetail = function(imgUrl, title, priceText){
    if (modalImg)   modalImg.src = imgUrl;
    if (modalTitle) modalTitle.textContent = title;
    if (modalPrice) modalPrice.textContent = priceText;
    if (qtyEl)      qtyEl.textContent = '1';

    // store data for form submit
    right.dataset.productId = title.toLowerCase().replace(/\s+/g,'-'); // temp id from title
    right.dataset.title     = title;
    right.dataset.price     = parsePrice(priceText);
    right.dataset.image     = imgUrl;
    selectedSize = '';

    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';
  };

  window.closeDetail = function(){
    modal.style.display = 'none';
    document.body.style.overflow = '';
  };

  window.changeQty = function(delta){
    let v = parseInt(qtyEl.textContent || '1', 10);
    if (isNaN(v)) v = 1;
    v = Math.max(1, v + delta);
    qtyEl.textContent = String(v);
  };

  // size selection
  sizeBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      sizeBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      selectedSize = btn.textContent.trim();
    });
  });

  const CART_ADD_URL = "{{ route('cart.add') }}";
  const BUY_NOW_URL  = "{{ route('cart.buyNow') }}";

  function submitTo(url){
    const form = document.getElementById('cartForm');
    form.action = url;

    document.getElementById('f_product_id').value = right.dataset.productId;
    document.getElementById('f_title').value      = right.dataset.title;
    document.getElementById('f_price').value      = right.dataset.price;
    document.getElementById('f_image').value      = right.dataset.image;
    document.getElementById('f_size').value       = selectedSize;
    document.getElementById('f_qty').value        = parseInt(qtyEl.textContent || '1', 10);

    form.submit();
  }

  // buttons in the modal
  modal.addEventListener('click', (e) => {
    const addBtn = e.target.closest('.add-to-cart');
    const buyBtn = e.target.closest('.buy-now');

    if (addBtn) { e.preventDefault(); submitTo(CART_ADD_URL); }
    if (buyBtn) { e.preventDefault(); submitTo(BUY_NOW_URL); }
  });

  // close when clicking backdrop
  modal.addEventListener('click', (e) => { if (e.target === modal) closeDetail(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeDetail(); });
})();

(() => {
  const modal = document.getElementById('product-modal');
  const right = modal.querySelector('.right');
  const modalImg   = modal.querySelector('#modal-img');
  const modalTitle = modal.querySelector('#modal-title');
  const modalPrice = modal.querySelector('#modal-price');
  const qtyEl      = modal.querySelector('#qty');
  const sizeBtns   = modal.querySelectorAll('.size-options button');

  let selectedSize = '';

  // Price like "RS.13,999" -> 13999
  const parsePrice = (t) => parseInt(String(t).replace(/[^\d]/g,''), 10) || 0;

  // Called by each card
  window.openDetail = function(imgUrl, title, priceText){
    modalImg.src = imgUrl;
    modalTitle.textContent = title;
    modalPrice.textContent = priceText;
    qtyEl.textContent = '1';
    selectedSize = '';

    // store data for form submit (temp product_id from title)
    right.dataset.productId = title.toLowerCase().replace(/\s+/g,'-');
    right.dataset.title     = title;
    right.dataset.price     = parsePrice(priceText);
    right.dataset.image     = imgUrl;

    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';
  };

  window.closeDetail = function(){
    modal.style.display = 'none';
    document.body.style.overflow = '';
  };

  window.changeQty = function(delta){
    let v = parseInt(qtyEl.textContent || '1', 10);
    if (isNaN(v)) v = 1;
    v = Math.max(1, v + delta);
    qtyEl.textContent = String(v);
  };

  // size selection highlight
  sizeBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      sizeBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      selectedSize = btn.textContent.trim();
    });
  });

  // routes (buyNow falls back to cart.add if not defined)
  const CART_ADD_URL = "{{ route('cart.add') }}";
  const BUY_NOW_URL  = "{{ \Illuminate\Support\Facades\Route::has('cart.buyNow') ? route('cart.buyNow') : route('cart.add') }}";

  function submitTo(url){
    const form = document.getElementById('cartForm');
    form.action = url;

    document.getElementById('f_product_id').value = right.dataset.productId;
    document.getElementById('f_title').value      = right.dataset.title;
    document.getElementById('f_price').value      = right.dataset.price;
    document.getElementById('f_image').value      = right.dataset.image;
    document.getElementById('f_size').value       = selectedSize;
    document.getElementById('f_qty').value        = parseInt(qtyEl.textContent || '1', 10);

    form.submit();
  }

  // handle Add to Cart / Buy Now
  modal.addEventListener('click', (e) => {
    const addBtn = e.target.closest('.add-to-cart');
    const buyBtn = e.target.closest('.buy-now');
    if (!addBtn && !buyBtn) return;

    e.preventDefault();
    submitTo(addBtn ? CART_ADD_URL : BUY_NOW_URL);
  });

  // close when clicking backdrop or Escape
  modal.addEventListener('click', (e) => { if (e.target === modal) closeDetail(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeDetail(); });
})();

// Current product state (filled by openDetail)
  const state = { id:null, title:null, price:null, image:null, size:null, qty:1 };

  // Call this from your product cards (you already do)
  window.openDetail = function(img, title, price, id = null) {
    state.id    = id || title;        // fallback id
    state.image = img;
    state.title = title;
    state.price = price;
    state.size  = null;
    state.qty   = 1;

    // Update the visible modal UI
    document.getElementById('modal-img').src = img;
    document.getElementById('modal-title').textContent = title;
    document.getElementById('modal-price').textContent = price;
    document.getElementById('qty').textContent = '1';
    document.getElementById('product-modal').style.display = 'block';
  };

  // Quantity buttons in the modal
  window.changeQty = function(delta) {
    const el = document.getElementById('qty');
    let q = Math.max(1, (parseInt(el.textContent) || 1) + delta);
    el.textContent = q;
    state.qty = q;
  };

  // Delegate clicks so it works with any modal instance
  document.addEventListener('click', function(e) {
    // pick size (S/M/L/Custom Size)
    const sizeBtn = e.target.closest('.size-options button');
    if (sizeBtn) state.size = sizeBtn.textContent.trim();

    // ADD TO CART
    if (e.target.closest('.add-to-cart')) {
      submitCart('cart-form');
    }

    // BUY IT NOW
    if (e.target.closest('.buy-now')) {
      submitCart('buy-form');
    }
  });

  function submitCart(formId) {
    const form = document.getElementById(formId);
    if (!form) return alert('Form not found.');

    form.product_id.value = state.id || state.title;
    form.title.value      = state.title || '';
    form.price.value      = state.price || '';
    form.image.value      = state.image || '';
    form.size.value       = state.size || '';
    form.qty.value        = state.qty || 1;

    form.submit();
  }

    // Current product state for the modal
  let current = { id: null, title: '', price: 0, img: '', priceLabel: '' };

  function openDetail(img, title, priceLabel, id = null) {
    current = {
      id: id || title, // fallback if you don’t pass a product id
      title,
      img,
      priceLabel,
      // strip non-digits from "RS.13,999" -> 13999
      price: parseInt(String(priceLabel).replace(/[^\d]/g, ''), 10) || 0
    };

    // Fill modal
    document.getElementById('modal-img').src = img;
    document.getElementById('modal-title').textContent = title;
    document.getElementById('modal-price').textContent = priceLabel;
    document.getElementById('qty').textContent = '1';
    document.querySelectorAll('.size-options button').forEach(b => b.classList.remove('active'));

    // Show modal
    document.getElementById('product-modal').style.display = 'block';
  }

  function closeDetail() {
    document.getElementById('product-modal').style.display = 'none';
  }

  function changeQty(delta) {
    const el = document.getElementById('qty');
    const v = Math.max(1, (parseInt(el.textContent, 10) || 1) + delta);
    el.textContent = v;
  }

  // Size selection
  document.addEventListener('click', (e) => {
    if (e.target.matches('.size-options button')) {
      const group = e.target.closest('.size-options');
      group.querySelectorAll('button').forEach(b => b.classList.remove('active'));
      e.target.classList.add('active');
    }

    // Actions
    if (e.target.closest('.add-to-cart')) {
      e.preventDefault();
      submitForm('cart');
    }
    if (e.target.closest('.buy-now')) {
      e.preventDefault();
      submitForm('buy');
    }
  });

  function submitForm(kind) {
    const modal = document.getElementById('product-modal');
    const sizeBtn = modal.querySelector('.size-options button.active');
    const size = sizeBtn ? sizeBtn.textContent.trim() : '';
    const qty  = parseInt(modal.querySelector('#qty').textContent, 10) || 1;

    if (kind === 'cart') {
      document.getElementById('f_product_id').value = current.id;
      document.getElementById('f_title').value      = current.title;
      document.getElementById('f_price').value      = current.price;
      document.getElementById('f_image').value      = current.img;
      document.getElementById('f_size').value       = size;
      document.getElementById('f_qty').value        = qty;
      document.getElementById('cartForm').submit();
    } else {
      document.getElementById('b_product_id').value = current.id;
      document.getElementById('b_title').value      = current.title;
      document.getElementById('b_price').value      = current.price;
      document.getElementById('b_image').value      = current.img;
      document.getElementById('b_size').value       = size;
      document.getElementById('b_qty').value        = qty;
      document.getElementById('buyForm').submit();
    }
  }
</script>
</html>
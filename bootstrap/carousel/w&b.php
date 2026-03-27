<!doctype html>
<html lang="en" class="h-full">
 <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Whisk &amp; Bake - Products</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="/_sdk/element_sdk.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&amp;family=Lato:wght@300;400;500;600&amp;display=swap" rel="stylesheet">
  <style>
    body {
      box-sizing: border-box;
    }
    .font-display { font-family: 'Playfair Display', serif; }
    .font-body { font-family: 'Lato', sans-serif; }
  </style>
  <style>@view-transition { navigation: auto; }</style>
  <script src="/_sdk/data_sdk.js" type="text/javascript"></script>
 </head>
 <body class="h-full font-body">
  <div id="app-wrapper" class="w-full h-full overflow-auto" style="background-color: #FDF6E9;"><!-- Header -->
   <header class="w-full py-4 px-6 flex items-center justify-between" style="background-color: #F5E6C8;">
    <div class="flex items-center gap-3"><!-- W&B Logo -->
     <div class="relative">
      <svg width="60" height="60" viewbox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="30" cy="30" r="28" fill="#5C4033" stroke="#D4A574" stroke-width="2" /> <text x="30" y="38" text-anchor="middle" font-family="Playfair Display, serif" font-size="22" font-weight="700" fill="#E5B94E">
        W&amp;B
       </text>
      </svg>
     </div>
     <div>
      <h1 class="font-display text-2xl font-bold" style="color: #5C4033;">Whisk &amp; Bake</h1>
      <p id="tagline" class="text-sm" style="color: #8B7355;">Artisan Baked Goods</p>
     </div>
    </div><!-- Navigation -->
    <nav class="hidden md:flex items-center gap-8"><a href="#home" class="nav-link font-medium transition-colors hover:opacity-80" style="color: #5C4033;" data-page="home">Home</a> <a href="#products" class="nav-link font-medium transition-colors hover:opacity-80" style="color: #5C4033;" data-page="products">Products</a> <a href="#about" class="nav-link font-medium transition-colors hover:opacity-80" style="color: #5C4033;" data-page="about">About</a> <a href="#contact" class="nav-link font-medium transition-colors hover:opacity-80" style="color: #5C4033;" data-page="contact">Contact</a>
    </nav><!-- Cart Icon --> <button class="relative p-2 rounded-full transition-colors" style="background-color: #E5B94E;">
     <svg width="24" height="24" viewbox="0 0 24 24" fill="none" stroke="#5C4033" stroke-width="2"><path d="M6 6h15l-1.5 9h-12z" /> <circle cx="9" cy="20" r="1" /> <circle cx="18" cy="20" r="1" /> <path d="M6 6L5 3H2" />
     </svg><span class="absolute -top-1 -right-1 w-5 h-5 rounded-full text-xs flex items-center justify-center font-semibold" style="background-color: #5C4033; color: #FDF6E9;">3</span> </button>
   </header><!-- Main Content Area -->
   <main id="main-content" class="w-full"><!-- Pages will be dynamically loaded here -->
   </main><!-- Newsletter Section -->
   <section class="w-full py-16 px-6" style="background-color: #5C4033;">
    <div class="max-w-2xl mx-auto text-center">
     <h3 class="font-display text-3xl font-bold mb-4" style="color: #E5B94E;">Join Our Baking Family</h3>
     <p class="mb-6" style="color: #F5E6C8;">Get exclusive recipes, early access to new products, and special discounts delivered to your inbox.</p>
     <form id="newsletter-form" class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto"><label for="email-input" class="sr-only">Email address</label> <input type="email" id="email-input" placeholder="Enter your email" class="flex-1 px-4 py-3 rounded-full font-body focus:outline-none focus:ring-2" style="background-color: #FDF6E9; color: #5C4033; --tw-ring-color: #E5B94E;"> <button type="submit" class="px-8 py-3 rounded-full font-semibold transition-transform hover:scale-105" style="background-color: #E5B94E; color: #5C4033;">Subscribe</button>
     </form>
     <p id="newsletter-message" class="mt-4 text-sm" style="color: #F5E6C8; display: none;"></p>
    </div>
   </section><!-- Footer -->
   <footer class="w-full py-8 px-6" style="background-color: #F5E6C8;">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
     <div class="flex items-center gap-2">
      <svg width="40" height="40" viewbox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="30" cy="30" r="28" fill="#5C4033" stroke="#D4A574" stroke-width="2" /> <text x="30" y="38" text-anchor="middle" font-family="Playfair Display, serif" font-size="22" font-weight="700" fill="#E5B94E">
        W&amp;B
       </text>
      </svg><span class="font-display font-semibold" style="color: #5C4033;">Whisk &amp; Bake</span>
     </div>
     <p class="text-sm" style="color: #8B7355;">© 2024 Whisk &amp; Bake. All rights reserved. Made with 🧡</p>
     <div class="flex gap-4"><a href="#" class="p-2 rounded-full transition-colors hover:opacity-80" style="background-color: #E5B94E;">
       <svg width="20" height="20" viewbox="0 0 24 24" fill="#5C4033">
        <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
       </svg></a> <a href="#" class="p-2 rounded-full transition-colors hover:opacity-80" style="background-color: #E5B94E;">
       <svg width="20" height="20" viewbox="0 0 24 24" fill="#5C4033">
        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
       </svg></a>
     </div>
    </div>
   </footer>
  </div>
  <script>
    const defaultConfig = {
      shop_tagline: 'Artisan Baked Goods',
      products_title: 'Our Delicious Products',
      background_color: '#FDF6E9',
      surface_color: '#F5E6C8',
      text_color: '#5C4033',
      primary_action: '#E5B94E',
      secondary_action: '#D4A574',
      font_family: 'Playfair Display',
      font_size: 16
    };

    const products = [
      { id: 1, name: 'Sourdough Loaf', category: 'bread', price: 8.50, emoji: '🍞', description: 'Crusty artisan sourdough with a tangy flavor' },
      { id: 2, name: 'Butter Croissant', category: 'pastry', price: 4.25, emoji: '🥐', description: 'Flaky, buttery layers of perfection' },
      { id: 3, name: 'Chocolate Cake', category: 'cake', price: 42.00, emoji: '🎂', description: 'Rich Belgian chocolate with ganache' },
      { id: 4, name: 'Oatmeal Cookies', category: 'cookie', price: 12.00, emoji: '🍪', description: 'Chewy oats with raisins (dozen)' },
      { id: 5, name: 'Baguette', category: 'bread', price: 5.00, emoji: '🥖', description: 'Traditional French bread, crispy crust' },
      { id: 6, name: 'Cinnamon Roll', category: 'pastry', price: 5.50, emoji: '🧁', description: 'Warm swirls with cream cheese glaze' },
      { id: 7, name: 'Carrot Cake', category: 'cake', price: 38.00, emoji: '🥕', description: 'Moist cake with cream cheese frosting' },
      { id: 8, name: 'Chocolate Chip', category: 'cookie', price: 10.00, emoji: '🍪', description: 'Classic cookies, gooey center (dozen)' },
      { id: 9, name: 'Focaccia', category: 'bread', price: 9.00, emoji: '🫓', description: 'Rosemary & sea salt topped flatbread' },
      { id: 10, name: 'Pain au Chocolat', category: 'pastry', price: 4.75, emoji: '🍫', description: 'Buttery pastry with dark chocolate' },
      { id: 11, name: 'Red Velvet', category: 'cake', price: 45.00, emoji: '❤️', description: 'Velvety layers with cream cheese' },
      { id: 12, name: 'Macarons', category: 'cookie', price: 18.00, emoji: '🌸', description: 'French almond cookies (box of 12)' }
    ];

    let currentFilter = 'all';
    let cart = [];
    let currentPage = 'home';

    // Page Templates
    function getHomePage() {
      const config = window.elementSdk?.config || defaultConfig;
      return `
        <!-- Hero Section -->
        <section class="w-full py-20 px-6 text-center" style="background: linear-gradient(180deg, ${config.surface_color || defaultConfig.surface_color} 0%, ${config.background_color || defaultConfig.background_color} 100%);">
          <div class="max-w-4xl mx-auto">
            <h2 class="font-display text-5xl md:text-6xl font-bold mb-6" style="color: ${config.text_color || defaultConfig.text_color};">Welcome to Whisk & Bake</h2>
            <p class="text-xl md:text-2xl mb-8" style="color: ${config.text_color || defaultConfig.text_color}88;">Where Every Bite is a Sweet Memory</p>
            <p class="text-lg mb-10 max-w-2xl mx-auto" style="color: ${config.text_color || defaultConfig.text_color};">Discover our handcrafted artisan baked goods made with passion, tradition, and the finest ingredients. From sunrise breads to sunset pastries, we bake happiness into every creation.</p>
            <button onclick="navigateTo('products')" class="px-10 py-4 rounded-full text-lg font-semibold transition-all hover:scale-105" style="background-color: ${config.primary_action || defaultConfig.primary_action}; color: ${config.text_color || defaultConfig.text_color};">
              Explore Our Products
            </button>
          </div>
        </section>

        <!-- Features Section -->
        <section class="w-full py-16 px-6">
          <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center p-8 rounded-2xl" style="background-color: ${config.surface_color || defaultConfig.surface_color};">
              <div class="text-5xl mb-4">🥖</div>
              <h3 class="font-display text-2xl font-semibold mb-3" style="color: ${config.text_color || defaultConfig.text_color};">Fresh Daily</h3>
              <p style="color: ${config.text_color || defaultConfig.text_color}88;">Baked fresh every morning using traditional methods and premium ingredients</p>
            </div>
            <div class="text-center p-8 rounded-2xl" style="background-color: ${config.surface_color || defaultConfig.surface_color};">
              <div class="text-5xl mb-4">👨‍🍳</div>
              <h3 class="font-display text-2xl font-semibold mb-3" style="color: ${config.text_color || defaultConfig.text_color};">Expert Bakers</h3>
              <p style="color: ${config.text_color || defaultConfig.text_color}88;">Our skilled artisans bring decades of baking expertise to every creation</p>
            </div>
            <div class="text-center p-8 rounded-2xl" style="background-color: ${config.surface_color || defaultConfig.surface_color};">
              <div class="text-5xl mb-4">🌾</div>
              <h3 class="font-display text-2xl font-semibold mb-3" style="color: ${config.text_color || defaultConfig.text_color};">Quality Ingredients</h3>
              <p style="color: ${config.text_color || defaultConfig.text_color}88;">We source locally and use only organic, sustainable ingredients</p>
            </div>
          </div>
        </section>

        <!-- Featured Products Teaser -->
        <section class="w-full py-16 px-6" style="background-color: ${config.surface_color || defaultConfig.surface_color};">
          <div class="max-w-6xl mx-auto text-center">
            <h3 class="font-display text-4xl font-bold mb-4" style="color: ${config.text_color || defaultConfig.text_color};">Customer Favorites</h3>
            <p class="text-lg mb-10" style="color: ${config.text_color || defaultConfig.text_color}88;">Our most loved creations, baked with passion</p>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-10">
              <div class="p-6 rounded-xl" style="background-color: ${config.background_color || defaultConfig.background_color};">
                <div class="text-6xl mb-2">🥐</div>
                <p class="font-semibold" style="color: ${config.text_color || defaultConfig.text_color};">Croissants</p>
              </div>
              <div class="p-6 rounded-xl" style="background-color: ${config.background_color || defaultConfig.background_color};">
                <div class="text-6xl mb-2">🎂</div>
                <p class="font-semibold" style="color: ${config.text_color || defaultConfig.text_color};">Cakes</p>
              </div>
              <div class="p-6 rounded-xl" style="background-color: ${config.background_color || defaultConfig.background_color};">
                <div class="text-6xl mb-2">🍞</div>
                <p class="font-semibold" style="color: ${config.text_color || defaultConfig.text_color};">Sourdough</p>
              </div>
              <div class="p-6 rounded-xl" style="background-color: ${config.background_color || defaultConfig.background_color};">
                <div class="text-6xl mb-2">🍪</div>
                <p class="font-semibold" style="color: ${config.text_color || defaultConfig.text_color};">Cookies</p>
              </div>
            </div>
            <button onclick="navigateTo('products')" class="px-8 py-3 rounded-full font-semibold transition-all hover:scale-105" style="background-color: ${config.primary_action || defaultConfig.primary_action}; color: ${config.text_color || defaultConfig.text_color};">
              View All Products
            </button>
          </div>
        </section>
      `;
    }

    function getProductsPage() {
      const config = window.elementSdk?.config || defaultConfig;
      return `
        <!-- Hero Section -->
        <section class="w-full py-12 px-6 text-center" style="background: linear-gradient(180deg, ${config.surface_color || defaultConfig.surface_color} 0%, ${config.background_color || defaultConfig.background_color} 100%);">
          <h2 id="products-title" class="font-display text-4xl md:text-5xl font-bold mb-4" style="color: ${config.text_color || defaultConfig.text_color};">Our Delicious Products</h2>
          <p class="text-lg max-w-2xl mx-auto" style="color: ${config.text_color || defaultConfig.text_color}88;">Handcrafted with love using the finest ingredients. Every bite tells a story of passion and tradition.</p>
          
          <!-- Filter Buttons -->
          <div class="flex flex-wrap justify-center gap-3 mt-8">
            <button class="filter-btn active px-6 py-2 rounded-full font-medium transition-all" style="background-color: ${config.primary_action || defaultConfig.primary_action}; color: ${config.text_color || defaultConfig.text_color};" data-filter="all">All</button>
            <button class="filter-btn px-6 py-2 rounded-full font-medium transition-all" style="background-color: #FFFFFF; color: ${config.text_color || defaultConfig.text_color}; border: 2px solid ${config.secondary_action || defaultConfig.secondary_action};" data-filter="bread">Breads</button>
            <button class="filter-btn px-6 py-2 rounded-full font-medium transition-all" style="background-color: #FFFFFF; color: ${config.text_color || defaultConfig.text_color}; border: 2px solid ${config.secondary_action || defaultConfig.secondary_action};" data-filter="pastry">Pastries</button>
            <button class="filter-btn px-6 py-2 rounded-full font-medium transition-all" style="background-color: #FFFFFF; color: ${config.text_color || defaultConfig.text_color}; border: 2px solid ${config.secondary_action || defaultConfig.secondary_action};" data-filter="cake">Cakes</button>
            <button class="filter-btn px-6 py-2 rounded-full font-medium transition-all" style="background-color: #FFFFFF; color: ${config.text_color || defaultConfig.text_color}; border: 2px solid ${config.secondary_action || defaultConfig.secondary_action};" data-filter="cookie">Cookies</button>
          </div>
        </section>

        <!-- Products Grid -->
        <section class="w-full py-12 px-6">
          <div id="products-grid" class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <!-- Product Cards will be rendered here -->
          </div>
        </section>
      `;
    }

    function getAboutPage() {
      const config = window.elementSdk?.config || defaultConfig;
      return `
        <!-- Hero Section -->
        <section class="w-full py-16 px-6 text-center" style="background: linear-gradient(180deg, ${config.surface_color || defaultConfig.surface_color} 0%, ${config.background_color || defaultConfig.background_color} 100%);">
          <h2 class="font-display text-4xl md:text-5xl font-bold mb-4" style="color: ${config.text_color || defaultConfig.text_color};">Our Story</h2>
          <p class="text-lg max-w-2xl mx-auto" style="color: ${config.text_color || defaultConfig.text_color}88;">A journey of passion, flour, and love</p>
        </section>

        <!-- Story Section -->
        <section class="w-full py-16 px-6">
          <div class="max-w-4xl mx-auto">
            <div class="mb-12 p-8 rounded-2xl" style="background-color: ${config.surface_color || defaultConfig.surface_color};">
              <div class="text-6xl mb-6 text-center">🏪</div>
              <h3 class="font-display text-3xl font-bold mb-4 text-center" style="color: ${config.text_color || defaultConfig.text_color};">Since 2015</h3>
              <p class="text-lg mb-4" style="color: ${config.text_color || defaultConfig.text_color};">Whisk & Bake began as a small family bakery with a simple dream: to bring the authentic taste of artisan bread and pastries to our community. What started in a tiny kitchen has grown into a beloved neighborhood bakery, but our commitment to quality remains unchanged.</p>
              <p class="text-lg" style="color: ${config.text_color || defaultConfig.text_color};">Every morning before sunrise, our bakers arrive to start their craft. Using time-honored techniques passed down through generations, combined with the finest organic ingredients, we create baked goods that warm both the heart and soul.</p>
            </div>

            <!-- Values -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
              <div class="p-6 rounded-xl" style="background-color: ${config.surface_color || defaultConfig.surface_color};">
                <div class="text-4xl mb-3">🌾</div>
                <h4 class="font-display text-xl font-semibold mb-2" style="color: ${config.text_color || defaultConfig.text_color};">Local & Organic</h4>
                <p style="color: ${config.text_color || defaultConfig.text_color}88;">We partner with local farms to source organic flour, butter, and seasonal ingredients.</p>
              </div>
              <div class="p-6 rounded-xl" style="background-color: ${config.surface_color || defaultConfig.surface_color};">
                <div class="text-4xl mb-3">♻️</div>
                <h4 class="font-display text-xl font-semibold mb-2" style="color: ${config.text_color || defaultConfig.text_color};">Sustainable</h4>
                <p style="color: ${config.text_color || defaultConfig.text_color}88;">From compostable packaging to zero-waste practices, we care for our planet.</p>
              </div>
              <div class="p-6 rounded-xl" style="background-color: ${config.surface_color || defaultConfig.surface_color};">
                <div class="text-4xl mb-3">👨‍👩‍👧‍👦</div>
                <h4 class="font-display text-xl font-semibold mb-2" style="color: ${config.text_color || defaultConfig.text_color};">Community First</h4>
                <p style="color: ${config.text_color || defaultConfig.text_color}88;">We support local events, donate to food banks, and employ neighborhood talent.</p>
              </div>
              <div class="p-6 rounded-xl" style="background-color: ${config.surface_color || defaultConfig.surface_color};">
                <div class="text-4xl mb-3">💛</div>
                <h4 class="font-display text-xl font-semibold mb-2" style="color: ${config.text_color || defaultConfig.text_color};">Made with Love</h4>
                <p style="color: ${config.text_color || defaultConfig.text_color}88;">Every loaf, pastry, and cookie is handcrafted with care and attention to detail.</p>
              </div>
            </div>

            <!-- Team -->
            <div class="text-center p-8 rounded-2xl" style="background-color: ${config.surface_color || defaultConfig.surface_color};">
              <h3 class="font-display text-3xl font-bold mb-6" style="color: ${config.text_color || defaultConfig.text_color};">Meet Our Team</h3>
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div class="p-4">
                  <div class="text-5xl mb-3">👨‍🍳</div>
                  <h5 class="font-semibold text-lg mb-1" style="color: ${config.text_color || defaultConfig.text_color};">Boss Wynn</h5>
                  <p class="text-sm" style="color: ${config.text_color || defaultConfig.text_color}88;">Head Baker & Founder</p>
                </div>
                <div class="p-4">
                  <div class="text-5xl mb-3">👩‍🍳</div>
                  <h5 class="font-semibold text-lg mb-1" style="color: ${config.text_color || defaultConfig.text_color};">Master Crisha</h5>
                  <p class="text-sm" style="color: ${config.text_color || defaultConfig.text_color}88;">Pastry Specialist</p>
                </div>
                <div class="p-4">
                  <div class="text-5xl mb-3">👨‍🍳</div>
                  <h5 class="font-semibold text-lg mb-1" style="color: ${config.text_color || defaultConfig.text_color};">Papang</h5>
                  <p class="text-sm" style="color: ${config.text_color || defaultConfig.text_color}88;">Bread Master</p>
                </div>
              </div>
            </div>
          </div>
        </section>
      `;
    }

    function getContactPage() {
      const config = window.elementSdk?.config || defaultConfig;
      return `
        <!-- Hero Section -->
        <section class="w-full py-16 px-6 text-center" style="background: linear-gradient(180deg, ${config.surface_color || defaultConfig.surface_color} 0%, ${config.background_color || defaultConfig.background_color} 100%);">
          <h2 class="font-display text-4xl md:text-5xl font-bold mb-4" style="color: ${config.text_color || defaultConfig.text_color};">Get in Touch</h2>
          <p class="text-lg max-w-2xl mx-auto" style="color: ${config.text_color || defaultConfig.text_color}88;">We'd love to hear from you!</p>
        </section>

        <!-- Contact Content -->
        <section class="w-full py-16 px-6">
          <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- Contact Form -->
            <div class="p-8 rounded-2xl" style="background-color: ${config.surface_color || defaultConfig.surface_color};">
              <h3 class="font-display text-2xl font-bold mb-6" style="color: ${config.text_color || defaultConfig.text_color};">Send Us a Message</h3>
              <form id="contact-form" class="space-y-4">
                <div>
                  <label for="contact-name" class="block text-sm font-medium mb-2" style="color: ${config.text_color || defaultConfig.text_color};">Your Name</label>
                  <input type="text" id="contact-name" required class="w-full px-4 py-3 rounded-lg font-body focus:outline-none focus:ring-2" style="background-color: ${config.background_color || defaultConfig.background_color}; color: ${config.text_color || defaultConfig.text_color}; --tw-ring-color: ${config.primary_action || defaultConfig.primary_action};">
                </div>
                <div>
                  <label for="contact-email" class="block text-sm font-medium mb-2" style="color: ${config.text_color || defaultConfig.text_color};">Email Address</label>
                  <input type="email" id="contact-email" required class="w-full px-4 py-3 rounded-lg font-body focus:outline-none focus:ring-2" style="background-color: ${config.background_color || defaultConfig.background_color}; color: ${config.text_color || defaultConfig.text_color}; --tw-ring-color: ${config.primary_action || defaultConfig.primary_action};">
                </div>
                <div>
                  <label for="contact-subject" class="block text-sm font-medium mb-2" style="color: ${config.text_color || defaultConfig.text_color};">Subject</label>
                  <input type="text" id="contact-subject" required class="w-full px-4 py-3 rounded-lg font-body focus:outline-none focus:ring-2" style="background-color: ${config.background_color || defaultConfig.background_color}; color: ${config.text_color || defaultConfig.text_color}; --tw-ring-color: ${config.primary_action || defaultConfig.primary_action};">
                </div>
                <div>
                  <label for="contact-message" class="block text-sm font-medium mb-2" style="color: ${config.text_color || defaultConfig.text_color};">Message</label>
                  <textarea id="contact-message" required rows="4" class="w-full px-4 py-3 rounded-lg font-body focus:outline-none focus:ring-2 resize-none" style="background-color: ${config.background_color || defaultConfig.background_color}; color: ${config.text_color || defaultConfig.text_color}; --tw-ring-color: ${config.primary_action || defaultConfig.primary_action};"></textarea>
                </div>
                <button type="submit" class="w-full py-3 rounded-full font-semibold transition-all hover:scale-105" style="background-color: ${config.primary_action || defaultConfig.primary_action}; color: ${config.text_color || defaultConfig.text_color};">
                  Send Message
                </button>
                <p id="contact-form-message" class="text-sm text-center" style="color: ${config.text_color || defaultConfig.text_color}; display: none;"></p>
              </form>
            </div>

            <!-- Contact Info -->
            <div class="space-y-6">
              <div class="p-6 rounded-2xl" style="background-color: ${config.surface_color || defaultConfig.surface_color};">
                <div class="text-4xl mb-4">📍</div>
                <h4 class="font-display text-xl font-semibold mb-2" style="color: ${config.text_color || defaultConfig.text_color};">Visit Our Bakery</h4>
                <p style="color: ${config.text_color || defaultConfig.text_color};">123 Baker Street<br>Sweet Town, ST 12345<br>United States</p>
              </div>

              <div class="p-6 rounded-2xl" style="background-color: ${config.surface_color || defaultConfig.surface_color};">
                <div class="text-4xl mb-4">⏰</div>
                <h4 class="font-display text-xl font-semibold mb-2" style="color: ${config.text_color || defaultConfig.text_color};">Opening Hours</h4>
                <p style="color: ${config.text_color || defaultConfig.text_color};">Monday - Friday: 7:00 AM - 7:00 PM<br>Saturday: 8:00 AM - 6:00 PM<br>Sunday: 9:00 AM - 4:00 PM</p>
              </div>

              <div class="p-6 rounded-2xl" style="background-color: ${config.surface_color || defaultConfig.surface_color};">
                <div class="text-4xl mb-4">📞</div>
                <h4 class="font-display text-xl font-semibold mb-2" style="color: ${config.text_color || defaultConfig.text_color};">Contact Info</h4>
                <p style="color: ${config.text_color || defaultConfig.text_color};">Phone: (555) 123-4567<br>Email: hello@whiskandbake.com</p>
              </div>

              <div class="p-6 rounded-2xl text-center" style="background-color: ${config.surface_color || defaultConfig.surface_color};">
                <h4 class="font-display text-xl font-semibold mb-4" style="color: ${config.text_color || defaultConfig.text_color};">Follow Us</h4>
                <div class="flex justify-center gap-4">
                  <a href="#" class="p-3 rounded-full transition-colors hover:opacity-80" style="background-color: ${config.primary_action || defaultConfig.primary_action};">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="${config.text_color || defaultConfig.text_color}"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                  </a>
                  <a href="#" class="p-3 rounded-full transition-colors hover:opacity-80" style="background-color: ${config.primary_action || defaultConfig.primary_action};">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="${config.text_color || defaultConfig.text_color}"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                  </a>
                  <a href="#" class="p-3 rounded-full transition-colors hover:opacity-80" style="background-color: ${config.primary_action || defaultConfig.primary_action};">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="${config.text_color || defaultConfig.text_color}"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </section>
      `;
    }

    // Navigation function
    function navigateTo(page) {
      currentPage = page;
      const mainContent = document.getElementById('main-content');
      
      // Update nav active state
      document.querySelectorAll('.nav-link').forEach(link => {
        const config = window.elementSdk?.config || defaultConfig;
        if (link.dataset.page === page) {
          link.style.color = config.primary_action || defaultConfig.primary_action;
          link.style.borderBottom = `2px solid ${config.primary_action || defaultConfig.primary_action}`;
        } else {
          link.style.color = config.text_color || defaultConfig.text_color;
          link.style.borderBottom = 'none';
        }
      });

      // Load page content
      switch(page) {
        case 'home':
          mainContent.innerHTML = getHomePage();
          break;
        case 'products':
          mainContent.innerHTML = getProductsPage();
          renderProducts();
          setupFilterButtons();
          break;
        case 'about':
          mainContent.innerHTML = getAboutPage();
          break;
        case 'contact':
          mainContent.innerHTML = getContactPage();
          setupContactForm();
          break;
      }
    }

    // Make navigateTo available globally
    window.navigateTo = navigateTo;

    function renderProducts(filter = 'all') {
      const grid = document.getElementById('products-grid');
      if (!grid) return;
      
      const config = window.elementSdk?.config || defaultConfig;
      const filteredProducts = filter === 'all' ? products : products.filter(p => p.category === filter);
      
      grid.innerHTML = filteredProducts.map(product => `
        <div class="product-card group rounded-2xl overflow-hidden shadow-lg transition-all duration-300 hover:shadow-xl hover:-translate-y-1" style="background-color: ${config.surface_color || defaultConfig.surface_color};">
          <div class="h-48 flex items-center justify-center text-7xl" style="background: linear-gradient(135deg, ${config.primary_action || defaultConfig.primary_action}22, ${config.secondary_action || defaultConfig.secondary_action}33);">
            ${product.emoji}
          </div>
          <div class="p-5">
            <div class="flex items-start justify-between gap-2 mb-2">
              <h3 class="font-display font-semibold text-lg" style="color: ${config.text_color || defaultConfig.text_color};">${product.name}</h3>
              <span class="font-bold whitespace-nowrap" style="color: ${config.primary_action || defaultConfig.primary_action};">$${product.price.toFixed(2)}</span>
            </div>
            <p class="text-sm mb-4" style="color: ${config.text_color || defaultConfig.text_color}88;">${product.description}</p>
            <button onclick="addToCart(${product.id})" class="w-full py-2.5 rounded-full font-semibold transition-all hover:scale-105 active:scale-95" style="background-color: ${config.primary_action || defaultConfig.primary_action}; color: ${config.text_color || defaultConfig.text_color};">
              Add to Cart
            </button>
          </div>
        </div>
      `).join('');
    }

    function setupFilterButtons() {
      const filterButtons = document.querySelectorAll('.filter-btn');
      if (!filterButtons.length) return;
      
      filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
          const config = window.elementSdk?.config || defaultConfig;
          filterButtons.forEach(b => {
            b.style.backgroundColor = '#FFFFFF';
            b.style.border = `2px solid ${config.secondary_action || defaultConfig.secondary_action}`;
          });
          btn.style.backgroundColor = config.primary_action || defaultConfig.primary_action;
          btn.style.border = 'none';
          currentFilter = btn.dataset.filter;
          renderProducts(currentFilter);
        });
      });
    }

    function setupContactForm() {
      const form = document.getElementById('contact-form');
      if (!form) return;
      
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        const msg = document.getElementById('contact-form-message');
        msg.textContent = '✓ Thank you! We\'ll get back to you within 24 hours.';
        msg.style.display = 'block';
        form.reset();
        setTimeout(() => {
          msg.style.display = 'none';
        }, 5000);
      });
    }

    function addToCart(productId) {
      const product = products.find(p => p.id === productId);
      if (product) {
        cart.push(product);
        updateCartCount();
        showAddedFeedback(productId);
      }
    }

    function updateCartCount() {
      const cartBadge = document.querySelector('header button span');
      if (cartBadge) {
        cartBadge.textContent = cart.length;
        cartBadge.classList.add('scale-125');
        setTimeout(() => cartBadge.classList.remove('scale-125'), 200);
      }
    }

    function showAddedFeedback(productId) {
      const buttons = document.querySelectorAll('.product-card button');
      const index = (currentFilter === 'all' ? products : products.filter(p => p.category === currentFilter)).findIndex(p => p.id === productId);
      if (buttons[index]) {
        const btn = buttons[index];
        const originalText = btn.textContent;
        btn.textContent = '✓ Added!';
        setTimeout(() => btn.textContent = originalText, 1000);
      }
    }

    // Newsletter form
    document.getElementById('newsletter-form').addEventListener('submit', (e) => {
      e.preventDefault();
      const email = document.getElementById('email-input').value;
      const msg = document.getElementById('newsletter-message');
      if (email) {
        msg.textContent = '🎉 Thanks for subscribing! Check your inbox for a sweet surprise.';
        msg.style.display = 'block';
        document.getElementById('email-input').value = '';
      }
    });

    // Element SDK initialization
    async function initApp() {
      if (window.elementSdk) {
        await window.elementSdk.init({
          defaultConfig,
          onConfigChange: async (config) => {
            // Update background
            document.getElementById('app-wrapper').style.backgroundColor = config.background_color || defaultConfig.background_color;
            
            // Update surfaces
            document.querySelector('header').style.backgroundColor = config.surface_color || defaultConfig.surface_color;
            document.querySelector('footer').style.backgroundColor = config.surface_color || defaultConfig.surface_color;
            
            // Update text colors
            document.querySelectorAll('h1, h2, nav a').forEach(el => {
              el.style.color = config.text_color || defaultConfig.text_color;
            });
            
            // Update primary action colors
            document.querySelectorAll('header button').forEach(el => {
              el.style.backgroundColor = config.primary_action || defaultConfig.primary_action;
            });
            
            // Update fonts
            const fontFamily = config.font_family || defaultConfig.font_family;
            document.querySelectorAll('.font-display, h1, h2, h3').forEach(el => {
              el.style.fontFamily = `${fontFamily}, serif`;
            });
            
            // Update font size
            const baseSize = config.font_size || defaultConfig.font_size;
            document.body.style.fontSize = `${baseSize}px`;
            
            // Update editable text
            const tagline = document.getElementById('tagline');
            if (tagline) {
              tagline.textContent = config.shop_tagline || defaultConfig.shop_tagline;
            }
            
            // Reload current page with new config
            navigateTo(currentPage);
          },
          mapToCapabilities: (config) => ({
            recolorables: [
              {
                get: () => config.background_color || defaultConfig.background_color,
                set: (value) => window.elementSdk.setConfig({ background_color: value })
              },
              {
                get: () => config.surface_color || defaultConfig.surface_color,
                set: (value) => window.elementSdk.setConfig({ surface_color: value })
              },
              {
                get: () => config.text_color || defaultConfig.text_color,
                set: (value) => window.elementSdk.setConfig({ text_color: value })
              },
              {
                get: () => config.primary_action || defaultConfig.primary_action,
                set: (value) => window.elementSdk.setConfig({ primary_action: value })
              },
              {
                get: () => config.secondary_action || defaultConfig.secondary_action,
                set: (value) => window.elementSdk.setConfig({ secondary_action: value })
              }
            ],
            borderables: [],
            fontEditable: {
              get: () => config.font_family || defaultConfig.font_family,
              set: (value) => window.elementSdk.setConfig({ font_family: value })
            },
            fontSizeable: {
              get: () => config.font_size || defaultConfig.font_size,
              set: (value) => window.elementSdk.setConfig({ font_size: value })
            }
          }),
          mapToEditPanelValues: (config) => new Map([
            ['shop_tagline', config.shop_tagline || defaultConfig.shop_tagline],
            ['products_title', config.products_title || defaultConfig.products_title]
          ])
        });
      }
      
      // Navigate to home page initially
      navigateTo('home');
      
      // Setup nav links
      document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', (e) => {
          e.preventDefault();
          navigateTo(link.dataset.page);
        });
      });
    }

    initApp();
  </script>
 <script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'9c2e4faf02e0fd0c',t:'MTc2OTI0NDkyMC4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
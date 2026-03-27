<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="carousel.css" rel="stylesheet" />
    <link href="../assets/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <script src="../assets/js/color-modes.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <title>Whisk & Bake</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #fffdf3;
        }

        .navbar {
            font-family: 'Poppins';
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: space-between;
            align-items: center;
            background-color: #fffdf3; 
            padding: 12px 30px;
            font-family: Arial, sans-serif;
            top: 0;
            position: sticky;
            overflow: hidden;
            z-index: 99;
        }

        .nav-left a {
            font-family: 'Poppins';
            margin-left: 20px;
            text-decoration: none;
            color: #5a3a39;
            font-weight: 600;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .nav-left a:hover {
            transform: scale(1.1);
            color: #FEBA17; 
        }

        .nav-left a:active {
            transform: scale(0.9);
            color: #5a3a39;
        }

        .logo {
            font-family: 'Georgia';
            color: #FEBA17;
            font-size: x-large;
            margin-right: 15px;
            font-weight: bold;
            cursor: pointer;
            display: inline-block;
            transition: transform 0.3s ease-in-out;
        }

        .logo:hover {
            transform: scale(1.1);
        }

        .logo:active {
            transform: scale(0.9);
        }

        .nav-center input {
            width: 500px;
            font-family: 'Poppins';
            padding: 7px 12px;
            border: 1px solid black;
            border-radius: 8px;
        }

        .nav-center input:focus {
            border-color: #FEBA17;
            outline: none;
        }

        .nav-center button {
            font-family: 'Poppins';
            padding: 8px 14px;
            margin-left: 8px;
            border: none;
            background-color: #FEBA17;
            color: #5a3a39;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .nav-center button:hover {
            background-position: 0.0;
            background: linear-gradient(1955deg,  #FEBA17, #FFD76C);
            transform: scale(1.1);
        }

        .nav-center button:active {
            background-color: #FEBA17;
            transform: scale(0.9);
        }

        .nav-right button {
            background-color: #feba17;
            font-size: 18px;
            color: #5a3a39;
            border-radius: 15px;
            border: none;
            padding: 3px 5px;
            transition: all 0.3s ease-in-out;
        }

        .nav-right button:hover {
            background-position: 0.0;
            background: linear-gradient(1955deg,  #FEBA17, #FFD76C);
            transform: scale(1.1);
        }

        .nav-right button {
            background-color: #FEBA17;
            transform: scale(0.9);
        }

        .add_details {
            background-color: #fffdf3;
            display: flex;
            justify-content: center;
            gap: 25px;
            margin: 60px 0 60px 0;
            padding: 10px;
        }

        .card {
            background-color: #fffdf3;
            width: 23%;
            padding: 20px;
            border-radius: 20px;
        }

        .card span {
            text-align: center;
            font-size: 50px;
            margin-bottom: 8px;
        }

        .card h4 {
            font-family: 'Georgia';
            text-align: center;
            font-weight: bold;
            color: #5a3a39;
        }

        .card p {
            font-family: 'Poppins';
            text-align: center;
            color: #5a3a39;
        }

        .fp_section h2 {
            font-family: 'Georgia';
            text-align: center;
            color: #5a3a39;
            font-weight: bold;
            margin-top: 60px;
        }

        .fp_section p {
            font-family: 'Poppins';
            color: #5a3a39;
            text-align: center;
            margin-top: 15px;
        }

        .featured_products {
            max-width: 1200px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
            gap: 30px;
            margin: 30px auto 0 auto;
            padding: 0 10px;
        }

        .featured_products p {
            font-family: 'Poppins';
            text-align: center;
        }

        .product_card {
            width: 100%;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            color: #5a3a39;
            border: 1px solid #5a3a39;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
        }

        .product_card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.08);
        }

        .product_card img {
            margin-top: 20px;
            width: 40%;
            max-width: 200px;
            height: auto;
            object-fit: contain;
            transition: all 0.3s ease-in-out;
        }

        .product_card img:hover {
            transform: scale(1.1);
        }

        .product_card h2 {
            font-family: 'Georgia';
            font-weight: 600;
            margin-bottom: 20px;
            font-size: 25px;
        }

        .view {
            background-color: #feba17;
            font-family: 'Poppins';
            color: #5a3a39;
            font-weight: 500;
            padding: 12px 17px 12px 17px;
            border: none;
            border-radius: 25px;
            display: block;
            margin: 0 auto;
            margin-top: 30px;
            transition: all 0.3s ease-in-out;
        }

        .view:hover {
            transform: scale(1.1);
        }

        .view:active {
            transform: scale(0.9);
        }

        .footer {
            margin-top : 50px;
        }

        .join {
            background-color: #4B352A;
            padding: 70px;
        }

        .join h1 {
            font-family: 'Georgia';
            font-size: 28px;
            font-weight: bold;
            color: #feba17;
            text-align: center;
        }

        .join p {
            font-family: 'Poppins';
            color: white;
            text-align: center;
        }

        .subs {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .subs input[type=text] {
            font-family: 'Poppins';
            width: 20%;
            padding: 12px;
            border-radius: 30px;
            border: none;
        }

        .subs button {
            background-color: #feba17;
            font-family: 'Poppins';
            color: #5a3a39;
            font-weight: 500;
            width: 9%;
            padding: 12px;
            border-radius: 30px;
            border: none;
            transition: all 0.3s ease-in-out;
        }

        .subs button:hover {
            transform: scale(1.1);
        }

        .subs button:active {
            transform: scale(0.9);
        }

        .footer-content {
            background-color: #fffdf3; /* efe7cb */
            padding: 30px 70px 10px 70px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: space-between;
        }

        .footer-content p {
            font-family: 'Poppins';
            color: #5a3a39;
        }

        .footer-content a {
            text-decoration: none;
            color: #5a3a39;
            font-family: 'Poppins';
            font-weight: 600;
            display: inline-block;
            transition: all 0.3s ease-in-out;
        }

        .footer-content a:hover {
            transform: scale(1.1);
            color: #FEBA17;
        }

        .footer-content a:active {
            transform: scale(0.9);
            color: #5a3a39;
        }

        .policy, .terms {
            margin-right: 20px;
        }
    </style>
</head>
<body>
    <!-- navbar -->
    <nav class="navbar">
        <div class="nav-left">
            <span class="logo" onclick="window.location.href='index.php'">W&B</span>
            <a href="products.php">Products</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
        </div>

        <div class="nav-center">
            <input type="text" placeholder="Search pastries...">
            <button>Search</button>
        </div>

        <div class="nav-right">
            <button> <i class="fas fa-shopping-basket"> </i> </button>
        </div>
    </nav>

    <!-- carousel odits -->
    <div id="myCarousel" class="carousel slide mb-6" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="1.jpg" alt="">
                <div class="container slide1">
                    <div class="carousel-caption text-start">
                        <h1>CRAFTED TO DELIGHT</h1>
                        <p class="opacity-75">From crusty loaves to delicate pastries, every bite is baked with love.</p>
                    </div>
                </div>
            </div>

            <div class="carousel-item">
                <img src="2.jpg" alt="">
                <div class="container slide2">
                    <div class="carousel-caption">
                        <h1>A BITE OF ADVENTURE</h1>
                        <p>Flaky croissants, rich tarts, and sweet surprises waiting for you.</p>
                    </div>
                </div>
            </div>

            <div class="carousel-item">
                <img src="3.jpg" alt="">
                <div class="container slide3">
                    <div class="carousel-caption text-end">
                        <h1>FRESH FROM OUR OVEN</h1>
                        <p>Daily baked breads and pastries, made with the finest ingredients.</p>
                    </div>
                </div>
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- additional -->
     <section class="add_details">
        <div class="card">
            <span> 🥖 </span>
            <h4> Baked Daily </h4>
            <p> Baked fresh every morning using<br> traditional methods and premium <br> ingredients </p>
        </div>

        <div class="card">
            <span> 👨🏻‍🍳 </span>
            <h4> Expert Bakers </h4>
            <p> Our skilled artisans bring decades of <br> baking expertise to every creation </p>
        </div>

        <div class="card">
            <span> 🌾 </span>
            <h4> Quality Ingredients </h4>
            <p> We source locally and use only organic, <br> sustainable ingredients </p>
        </div>
     </section>

     <hr>

    <!-- featured products -->
    <section class="fp_section">
        <h2>Customer Favorites</h2>
        <p> Our most loved creations, baked with passion </p>
    </section>

    <div class="featured_products">
        <div class="product_card">
            <img src="cookie.png">
            <h2>Cookies</h2>
        </div>

        <div class="product_card">
            <img src="macaron.png">
            <h2>Macarons</h2>
        </div>

        <div class="product_card">
            <img src="croissant.png">
            <h2>Croissants</h2>
        </div>

        <div class="product_card">
            <img src="donut.jpg">
            <h2>Donuts</h2>
        </div>
    </div>

    <button class="view" onclick="window.location.href='products.php'"> View All Products </button>

    <!-- footer -->
    <section class="footer">
        <div class="join">
            <h1> Join Our Baking Family </h1>
            <p> Get exclusive recipes, early access to new products, and special discounts delivered to your inbox. </p>
            <div class="subs">
                <input type="text" placeholder="Enter your email"> <button> Subscribe </button>
            </div>
        </div>

        <div class="footer-content">
            <p>© 2026 Whisk & Bake. All rights reserved.</p>
            <div>
                <a href="#" class="policy">Privacy Policy</a>
                <a href="#" class="terms">Terms of use</a>
            </div>
        </div>
    </section>

    <script src="../assets/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

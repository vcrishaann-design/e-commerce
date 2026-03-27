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
    <title> Whisk & Bake </title>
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

.nav-right input {
    width: 500px;
    font-family: 'Poppins';
  padding: 7px 12px;
  border: 1px solid black;
  border-radius: 8px;
}

.nav-right input:focus {
    border-color: #FEBA17;
    outline: none;
}

.nav-right button {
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

.nav-right button:hover {
    background-position: 0.0;
    background: linear-gradient(1955deg,  #FEBA17, #FFD76C);
    transform: scale(1.1);
}

.nav-right button:active {
  background-color: #FEBA17;
  transform: scale(0.9);
}


.fp_section p {
  font-family: 'Poppins';
  color: #5a3a39;
  text-align: center;
  margin-top: 60px;
}

.featured_products {
  max-width: 1100px;
  display: flex;
  justify-content: space-evenly;
  margin: 30px auto 0 auto;
}

.featured_products p {
    font-family: 'Poppins';
    text-align: center;
}

.product_card {
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
  color: #5a3a39;
  border: 1px solid #5a3a39;
  border-radius: 10px;
  width: 280px;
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
  width: auto;
  height: 110px;
  transition: all 0.3s ease-in-out;
}

.product_card img:hover {
    transform: scale(1.1);
}

.product_card h2 {
  font-family: 'Georgia';
  font-weight: 600;
}

.product_details {
  font-family: 'Poppins';
  display: flex;
  justify-content: space-between;
  gap: 20px;
}

/* .price {
font-weight: bold;
} */

.fav, .cart {
  color: #5a3a39;
  background-color: #fffdf3;
  margin-bottom: 20px;
  border: none;
  width: auto;
  transition: all 0.3s ease-in-out;
}

/* .stocks {
  font-family: 'Poppins';
  font-size: 15px;
  margin-bottom: 20px;
} */


.fp-btns button {
  font-family: 'Poppins';
  color: #5a3a39;
  background-color: #fffdf3;
  border: none;
  width: auto;
  padding: 7px;
  border-radius: 17px;
  margin-bottom: 20px;
  transition: all 0.3s ease-in-out;
}

.fav:hover {
    transform: scale(1.2);
    color: #FD7979;
}

.cart:hover {
    transform: scale(1.2);
    color: #FEBA17;
}

.footer {
  /* background-color: #eadbc8; */
  margin-top : 50px;
}

.footer hr {
  background-color: #5a3a3980;
  width: 91%;
  height: 1px;
  border: none;
  margin: 0 auto;
}

.footer-content {
  padding: 15px 70px 15px 70px;
  display: flex;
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
    <nav class="navbar">
  <div class="nav-left">
    <span class="logo" class="logo" onclick="index.html"> W&B </span>
    <a href="#">Admin</a>
    <a href="#">Contact Us</a>
    <a href="#">Shop</a>
  </div>

  <div class="nav-right">
    <input type="text" placeholder="Search pastries...">
    <button>Search</button>
  </div>
</nav>
          <div id="myCarousel" class="carousel slide mb-6" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <button
            type="button"
            data-bs-target="#myCarousel"
            data-bs-slide-to="0"
            class="active"
            aria-current="true"
            aria-label="Slide 1"
          ></button>
          <button
            type="button"
            data-bs-target="#myCarousel"
            data-bs-slide-to="1"
            aria-label="Slide 2"
          ></button>
          <button
            type="button"
            data-bs-target="#myCarousel"
            data-bs-slide-to="2"
            aria-label="Slide 3"
          ></button>
        </div>
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="1.jpg" alt="">
            <svg
              aria-hidden="true"
              class="bd-placeholder-img"
              height="100%"
              preserveAspectRatio="xMidYMid slice"
              width="100%"
              xmlns="http://www.w3.org/2000/svg">
              <rect
                width="100%"
                height="100%"
                fill="var(--bs-secondary-color)"
              ></rect>
            </svg>
            <div class="container slide1">
              <div class="carousel-caption text-start">
                <h1> CRAFTED TO DELIGHT </h1>
                <p class="opacity-75">
                  From crusty loaves to delicate pastries, every bite is baked with love.
                </p>
                <p>
                  <a class="btn btn-lg btn-primary" href="#">Sign up today</a>
                </p>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <img src="2.jpg" alt="">
            <svg
              aria-hidden="true"
              class="bd-placeholder-img"
              height="100%"
              preserveAspectRatio="xMidYMid slice"
              width="100%"
              xmlns="http://www.w3.org/2000/svg"
            >
              <rect
                width="100%"
                height="100%"
                fill="var(--bs-secondary-color)"
              ></rect>
            </svg>
            <div class="container slide2">
              <div class="carousel-caption">
                <h1> A BITE OF ADVENTURE </h1>
                <p>
                  Flaky croissants, rich tarts, and sweet surprises waiting for you.
                </p>
                <p><a class="btn btn-lg btn-primary" href="#">Learn more</a></p>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <img src="3.jpg" alt="">
            <svg
              aria-hidden="true"
              class="bd-placeholder-img"
              height="100%"
              preserveAspectRatio="xMidYMid slice"
              width="100%"
              xmlns="http://www.w3.org/2000/svg"
            >
              <rect
                width="100%"
                height="100%"
                fill="var(--bs-secondary-color)"
              ></rect>
            </svg>
            <div class="container slide3">
              <div class="carousel-caption text-end">
                <h1> FRESH FROM OUR OVEN </h1>
                <p>
                  Daily baked breads and pastries, made with the finest ingredients.
                </p>
                <p>
                  <a class="btn btn-lg btn-primary" href="#">Browse gallery</a>
                </p>
              </div>
            </div>
          </div>
        </div>
        <button
          class="carousel-control-prev"
          type="button"
          data-bs-target="#myCarousel"
          data-bs-slide="prev"
        >
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button
          class="carousel-control-next"
          type="button"
          data-bs-target="#myCarousel"
          data-bs-slide="next"
        >
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
      
      <section class="fp_section">
        <p> FEATURED PRODUCTS </p>
        </section>
        <div class="featured_products">
            <?php
            include 'dibi.php';

            $sql = 'SELECT * FROM product';
            $result = $conn->query(query: $sql);
            ?>
          <!-- <div class="product_card">
            <img src="cookie.png" alt="Cookies">
            <h2> Cookies </h2>
            <div class="product_details">
              <button class="fav"> <i class="fas fa-heart"> </i> </button>
              <span class="price"> PHP 45 </span>
              <span class="stocks"> Stocks: 34 </span>
              <button class="cart"> <i class="fas fa-shopping-cart"> </i> </button>
            </div>
          </div>
        </div>
      </section> -->

<section class="footer">
  <hr>
  <div class="footer-content">
    <p> © 2025 Whisk & Bake. All rights reserved. </p>
    <div class="footer-links">
      <a href="#" class="policy"> Privacy Policy </a>
      <a href="#" class="terms"> Terms of use </a>
    </div>
  </div>
  </div>
</section>
</main>
<script
src="../assets/dist/js/bootstrap.bundle.min.js"
class="astro-vvvwv3sm"
    ></script>
</body>
</html>
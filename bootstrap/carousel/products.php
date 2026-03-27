<?php
if (isset($_GET['order']) && $_GET['order'] === 'success') {
    echo "<script> alert('Order placed successfully !'); window.location.href = 'products.php'; </script>";
    exit;
}
?>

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

        .fp_section {
            text-align: center;
            margin: 40px 0 50px 0;
        }

        .fp_section h2 {
            font-family: 'Georgia';
            color: #5a3a39;
            font-weight: bold;
            margin-top: 60px;
        }

        .fp_section p {
            font-family: 'Poppins';
            color: #5a3a39;
            text-align: center;
            margin: 15px 0 30px 0;
        }

        .categories {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
        }

        .categories button {
            background-color: #fffdf3;
            font-family: 'Poppins';
            padding: 10px 20px;
            border-radius: 30px;
            border: 1px solid #5a3a39;
            transition: all 0.3s ease-in-out;
        }

        .categories button:hover {
            background-color: #5a3a39;
            color: #fffdf3;
            border: 1px solid #5a3a39;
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
            width: 90%;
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
        }

        .product_details {
            font-family: 'Poppins';
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }

        .product-btns {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        .product-btns button {
            background-color: #fffdf3;
            color: #5a3a39;
            border: none;
            padding: 7px;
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

        .buy:hover {
            transform: scale(1.2);
            color: #B8DB80;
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

        dialog#modal {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: none;
            border-radius: 15px;
            padding: 25px;
            max-width: 400px;
            width: 90%;
            font-family: 'Poppins';
            color: #5a3a39;
        }

        dialog::backdrop {
            background: rgba(0, 0, 0, 0.4);
        }

        #modal img {
            display: block;
            margin: 0 auto 15px;
        }

        #modal h2 {
            font-family: 'Georgia';
            text-align: center;
            font-weight: bold;
        }

        #modal-price,
        #modal-stock {
            text-align: center;
            margin: 5px 0;
        }

        #close {
            float: right;
            border: none;
            background: none;
            font-size: 20px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        #close:hover{
          transform: rotate(360deg);
          color: #e04c4cff;
        }

        #modal button:last-child {
            background-color: #FEBA17;
            color: #5a3a39;
            border: none;
            padding: 8px;
            width: 100%;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        #modal button:last-child:hover {
            transform: scale(1.05);
            background: linear-gradient(1955deg, #FEBA17, #FFD76C);
        }

        .quantity-group {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin: 10px 0 17px 0;
        }

        #quantity {
            width: 75px;
            text-align: center;
            padding: 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
    </style>
</head>
<body>
    <!-- navbar -->
    <nav class="navbar">
        <div class="nav-left">
            <span class="logo" onclick="window.location.href='index.php'">W&B</span>
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
        </div>

        <div class="nav-center">
            <input type="text" placeholder="Search pastries...">
            <button>Search</button>
        </div>

        <div class="nav-right">
            <button class="side-cart"> <i class="fas fa-shopping-basket"> </i> </button>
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

    <!-- products -->
    <section class="fp_section">
        <h2>Our Delicious Products</h2>
        <p> Handcrafted with love using the finest ingredients. Every bite tells <br> a story of passion and tradition.</p>
        <div class="categories">
            <button> All </button>
            <button> Breads </button>
            <button> Pastries </button>
            <button> Cakes </button>
            <button> Cookies </button>
        </div>
    </section>

    <div class="featured_products">
        <?php
        include 'db.php';

        $sql = "SELECT * FROM products";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($product = $result->fetch_assoc()) {
        ?>
                <div class="product_card">
                    <img src="showImage.php?id=<?php echo $product['product_id']; ?>" alt="<?php echo $product['product_name']; ?>">
                    <h2><?php echo $product['product_name']; ?></h2>
                    <div class="product_details">
                        <span class="price"> PHP <?php echo number_format($product['price'], 2); ?> </span>
                        <span class="stocks"> Stocks: <?php echo $product['stocks']; ?> </span>
                    </div>
                    <div class="product-btns">
                        <button class="fav"> <i class="fas fa-heart"></i> </button>
                        <button class="cart"> <i class="fas fa-shopping-cart"></i> </button>
                        <button class="buy buy-btn"
                            data-id="<?php echo $product['product_id']; ?>"
                            data-name="<?php echo $product['product_name']; ?>"
                            data-price="<?php echo $product['price']; ?>"
                            data-stock="<?php echo $product['stocks']; ?>"
                            data-img="showImage.php?id=<?php echo $product['product_id']; ?>">
                            <i class="fas fa-shopping-bag"></i>
                        </button>
                    </div>
                </div>
        <?php
            }
        } else {
            echo "<p>No products available.</p>";
        }

        $conn->close();
        ?>
    </div>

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

    <dialog id="modal">
        <form method="POST" action="product.php">
            <button id="close" type="button"> × </button>
            <img id="modal-img" width="180">
            <h2 id="modal-name"></h2>
            <p id="modal-price"></p>
            <p id="modal-stock"></p>

            <input type="hidden" name="product_id" id="product_id">
            <input type="hidden" name="product_name" id="product_name">
            <input type="hidden" name="price" id="price">

            <div class="quantity-group">
                <label for="quantity"><strong> Quantity: </strong></label>
                <input type="number" name="quantity" id="quantity" min="1" required>
            </div>
            
            <!-- customer details -->
             <div style="margin: 15px 0;">
                <label><strong>Full Name</strong></label>
                <input type="text" name="customer_name" required style="width:100%; padding:8px; border-radius:6px; border:1px solid #ccc;">
            </div>

<div style="margin: 15px 0;">
    <label><strong>Contact Number</strong></label>
    <input type="tel" name="contact_number" required
        style="width:100%; padding:8px; border-radius:6px; border:1px solid #ccc;">
</div>

<div style="margin: 15px 0;">
    <label><strong>Delivery Address</strong></label>
    <textarea name="address" rows="3" required
        style="width:100%; padding:8px; border-radius:6px; border:1px solid #ccc; resize:none;"></textarea>
</div>

            <button type="submit"> Checkout </button>
        </form>
    </dialog>

    <script src="../assets/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const modal = document.getElementById("modal");
        const closeBtn = document.getElementById("close");

        const modalImg = document.getElementById("modal-img");
        const modalName = document.getElementById("modal-name");
        const modalPrice = document.getElementById("modal-price");
        const modalStock = document.getElementById("modal-stock");
        const quantityInput = document.getElementById("quantity");

        document.querySelectorAll(".buy-btn").forEach(button => {
            button.addEventListener("click", () => {
                modalImg.src = button.dataset.img;
                modalName.textContent = button.dataset.name;
                modalPrice.innerHTML = `<strong> Price: </strong> PHP ${button.dataset.price}`;
                modalStock.innerHTML = `<strong> Stocks available: </strong> ${button.dataset.stock}`;

                quantityInput.max = button.dataset.stock;
                quantityInput.value = 1;

                document.getElementById("product_id").value = button.dataset.id;
                document.getElementById("product_name").value = button.dataset.name;
                document.getElementById("price").value = button.dataset.price;

                modal.showModal();
            });
        });

        closeBtn.addEventListener("click", () => {
            modal.close();
        });
    </script>
</body>
</html>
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
            margin-center: 15px;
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

        .abt-us {
            max-width: 100%;
        }

        .header {
            text-align: center;
        }

        .header h2 {
            font-family: 'Georgia';
            color: #5a3a39;
            font-weight: bold;
            margin-top: 60px;
        }

        .header p {
            font-family: 'Poppins';
            color: #5a3a39;
            margin-bottom: 70px;
        }

        .our-story {
            border: 1px solid #5a3a39;
            border-radius: 10px;
            width: 61%;
            display: block;
            margin-left: auto;
            margin-right: auto;
            padding: 15px 25px;
            margin-bottom: 27px;
        }

        .our-story span {
            font-size: 50px;
            color: #5a3a39;
            display: flex;
            justify-content: center;
            margin-bottom: 14px;
            margin-top: 8px;
        }

        .our-story h3 {
            font-family: 'Georgia';
            font-weight: bold;
            color: #5a3a39;
            text-align: center;
            margin-bottom: 12px;
        }

        .our-story p {
            font-family: 'Poppins';
            color: #5a3a39;
        }

        .double-card {
            max-width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 17px;
        }

        .mini-card {
            width: 30%;
            border: 1px solid #5a3a39;
            border-radius: 10px;
            margin-top: 20px;
            padding: 15px 25px;
        }

        .mini-card span {
            color: #5a3a39;
            font-size: 35px;
        }

        .mini-card h4 {
            font-family: 'Georgia';
            font-weight: bold;
            color: #5a3a39;
            margin: 8px 0 12px 0;
        }

        .mini-card p {
            font-family: 'Poppins';
            color: #5a3a39;
        }

        .team {
            max-width: 100%;
        }

        .team-card {
            width: 61%;
            border: 1px solid #5a3a39;
            border-radius: 30px;
            margin-top: 40px;
            border-radius: 10px;
            padding: 25px 25px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        .meet-us h2 {
            text-align: center;
            font-family: 'Georgia';
            font-weight: bold;
            color: #5a3a39;
            margin-bottom: 30px;
        }

        .staff {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 80px;
        }

        .masterminds {
            text-align: center;
        }

        .masterminds span {
            font-size: 35px;
        }

        .masterminds h4 {
            font-family: 'Georgia';
            font-weight: bold;
            color: #5a3a39;
            margin: 8px 0 12px 0;
        }

        .masterminds p {
            font-family: 'Poppins';
            color: #5a3a39;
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
            <a href="index.php">Home</a>
            <a href="products.php">Products</a>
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

    <section class="abt-us">
        <div class="header">
            <h2> Our Story </h2>
            <p> A journey of passion, flour, and love </p>
        </div>
    </section>

    <section class="our-story">
        <span> <i class="fa-solid fa-store"> </i> </span>
        <h3> Since 2016 </h3>
        <p> Whisk & Bake began as a small family bakery with a simple dream: to bring the authentic taste of artisan bread and pastries to our community. What started in a tiny kitchen has grown into a beloved neighborhood bakery, but our commitment to quality remains unchanged. </p>
        <p> Every morning before sunrise, our bakers arrive to start their craft. Using time-honored techniques passed down through generations, combined with the finest organic ingredients, we create baked goods that warm both the heart and soul. </p>
    </section>

    <section class="double-card">
        <div class="mini-card">
            <span> <i class="fa-solid fa-seedling"> </i> </span>
            <h4> Local & Organic </h4>
            <p> We partner with local farms to source organic flour, butter, and seasonal ingredients. </p>
        </div>

        <div class="mini-card">
            <span> <i class="fa-solid fa-recycle"> </i> </span>
            <h4> Sustainable </h4>
            <p> From compostable packaging to zero-waste practices, we care for our planet. </p>
        </div>
    </section>

    <section class="double-card">
        <div class="mini-card">
            <span> <i class="fa fa-users"> </i> </span>
            <h4> Community First </h4>
            <p> We support local events, donate to food banks, and employ neighborhood talent. </p>
        </div>

        <div class="mini-card">
            <span> <i class="fa fa-heart"> </i> </span>
            <h4> Made with Love </h4>
            <p> Every loaf, pastry, and cookie is handcrafted with care and attention to detail. </p>
        </div>
    </section>

    <section class="team">
        <div class="team-card">
            <div class="meet-us">
                <h2> Meet Our Team </h2>
            </div>
            
            <div class="staff">
                <div class="masterminds">
                    <span> 👨‍🍳 </span>
                    <h4> Boss Wynn </h4>
                    <p> Head Baker & Founder </p>
                </div>

                <div class="masterminds">
                    <span> 👩‍🍳 </span>
                    <h4> Master Crisha </h4>
                    <p> Pastry Specialist </p>
                </div>

                <div class="masterminds">
                    <span> 👨‍🍳 </span>
                    <h4> Papang </h4>
                    <p> Bread Master </p>
                </div>
            <div>
        </div>
    </section>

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
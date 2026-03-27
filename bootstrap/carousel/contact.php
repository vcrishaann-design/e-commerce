<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="carousel.css" rel="stylesheet" />
    <link href="../assets/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <script src="../assets/js/color-modes.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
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

        .header {
            text-align: center;
            margin: 60px 0 60px 0;
        }

        .header h2 {
            font-family: 'Georgia';
            font-weight: bold;
            color: #5a3a39;
        }

        .header p {
            font-family: 'Poppins';
            color: #5a3a39;
        }

        .contact-cards {
            display: flex;
            justify-content: center;
            gap: 30px;
        }

        .left-card {
            width: 35%;
            border: 1px solid #5a3a39;
            padding: 25px 25px;
            border-radius: 10px;
        }

        .left-card h4 {
            font-family: 'Georgia';
            font-weight: bold;
            color: #5a3a39;
            margin-bottom: 30px;
        }

        .left-card label {
            font-family: 'Poppins';
            color: #5a3a39;
            margin-bottom: 5px;
        }

        .right-card h5 {
            font-family: 'Georgia';
            font-weight: bold;
            color: #5a3a39;
            margin-top: 10px;
        }

        .right-card p {
            font-family: 'Poppins';
            color: #5a3a39;
        }

        .smol {
            font-family: 'Poppins';
            width: 100%;
            height: 6%;
            border-radius: 5px;
            margin-bottom: 15px;
            border: 1px solid black;
            padding: 5px;
        }

        .smol:focus {
            border-color: #feba17;
        }

        .mssg {
            font-family: 'Poppins';
            width: 100%;
            height: 30%;
            border-radius: 5px;
            margin-bottom: 15px;
            border: 1px solid black;
            padding: 5px;
        }

        .send {
            background-color: #feba17;
            font-family: 'Poppins';
            font-weight: 500;
            color: #5a3a39;
            width: 100%;
            padding: 8px 0;
            border-radius: 20px;
            border: none;
            transition: transform 0.3s ease;
        }

        .send:hover {
            transform: scale(1.04);
        }

        .mini-card {
            width: 100%;
            border: 1px solid #5a3a39;
            border-radius: 10px;
            margin-bottom: 25px;
            padding: 15px 40px 10px 25px;
        }

        .mini-card span {
            font-size: 30px;
            color: #5a3a39;
        }

        .socials {
            width: 100%;
            height: 19%;
            border: 1px solid #5a3a39;
            border-radius: 10px;
            margin-bottom: 25px;
            padding: 15px 40px 10px 25px;
            text-align: center;
        }

        .socials h5 {
            margin-bottom: 15px;
        }

        .links {
            display: flex;
            justify-content: center;
            gap: 20px;
            font-size: 25px;
            color: #5a3a39;
            transition: all 0.3s ease-in-out;
        }

        .links span {
            background-color: #feba17;
            font-size: 25px;
            color: #5a3a39;
            transition: all 0.3s ease-in-out;
            margin-bottom: 6px;
            border-radius: 50%;
            padding: 5px 14px;
            transition: all 0.3s ease;
        }

        .links span:hover {
            color: #feba17;
            background-color: #5a3a39;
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
            <a href="about.php">About</a>
        </div>

        <div class="nav-center">
            <input type="text" placeholder="Search pastries...">
            <button>Search</button>
        </div>

        <div class="nav-right">
            <button class="side-cart"> <i class="fas fa-shopping-basket"> </i> </button>
        </div>
    </nav>

    <section class="contact">
        <div class="header">
            <h2> Get in Touch </h2>
            <p> We'd love to hear from you! </p>
        </div>
    </section>

    <section class="contact-cards">
        <div class="left-card">
            <h4> Send Us a Message </h4>
            <label> Your Name </label>
            <input type="text" class="smol" name="name" required>
            <label> Email Address </label>
            <input type="text" class="smol" name="name" required>
            <label> Subject </label>
            <input type="text" class="smol" name="name" required>
            <label> Message </label>
            <textarea class="mssg" name="message" required> </textarea> <br>
            <input type="Submit" class="send" name="send" value="Send Message">
        </div>

        <div class="right-card">
            <div class="mini-card">
                <span> <i class="fas fa-map-marker-alt"> </i> </span>
                <h5> Visit Our Bakery </h5>
                <p> 123 Three Kings<br>
                Lagro, QC 1234567 <br>
                Philippines </p>
            </div>

            <div class="mini-card">
                <span> <i class="fa-solid fa-clock"> </i> </span>
                <h5> Opening Hours </h5>
                <p> Monday - Friday: 7:00 AM - 7:00 PM
                    <br> Saturday: 8:00 AM - 6:00 PM
                <br> Sunday: 9:00 AM - 4:00 PM </p>
            </div>

            <div class="mini-card">
                <span> <i class="fas fa-phone"> </i> </span>
                <h5> Contact Info </h5>
                <p> Phone: (555) 123-4567 <br>
                Email: hello@whiskandbake.com </p>
            </div>

            <div class="socials">
                <h5> Follow Us </h5>
                <div class="links">
                <span> <i class="fa fa-twitter"> </i> </span>
                <span> <i class="fa fa-instagram"> </i> </span>
                <span> <i class="fa fa-facebook"> </i> </span>
                </div>
            </div>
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
</body>
</html>
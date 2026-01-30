<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Food for Growth</title>
    
    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background-color: #f4f4f9;
            scroll-behavior: smooth;
        }
        a {
            text-decoration: none;
            color: inherit;
        }
        h1, h2, h3, p {
            margin: 0;
            padding: 0;
        }

        /* Navbar */
        .navbar {
            background-color: #2a9d8f;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar .brand {
            font-size: 24px;
            font-weight: bold;
        }
        .navbar ul {
            list-style: none;
            display: flex;
            gap: 15px;
        }
        .navbar ul li {
            display: inline;
        }
        .navbar ul li a {
            color: white;
            padding: 5px 10px;
            transition: color 0.3s;
        }
        .navbar ul li a:hover {
            color: #f4a261;
        }

        /* Hero Section */
        .hero {
            background-image: url('bg3.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            text-align: center;
            padding: 100px 20px;
        }
        .hero h1 {
            font-size: 48px;
            margin-bottom: 10px;
        }
        .hero p {
            font-size: 20px;
        }

        /* About Section */
        .about-section {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            padding: 50px 20px;
            background-color: #fff;
        }
        .about-section img {
            max-width: 300px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-right: 30px;
        }
        .about-content {
            max-width: 600px;
        }
        .about-content h2 {
            color: #2a9d8f;
            margin-bottom: 15px;
        }
        .about-content p {
            color: #555;
            line-height: 1.6;
        }

        /* Call to Action */
        .cta {
            background-color: #2a9d8f;
            color: white;
            padding: 40px 20px;
            text-align: center;
        }
        .cta h2 {
            margin-bottom: 20px;
        }
        .cta button {
            background-color: #f4a261;
            color: white;
            border: none;
            padding: 15px 25px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .cta button:hover {
            background-color: #e76f51;
        }

        /* Footer */
        footer {
            background-color: #264653;
            color: white;
            text-align: center;
            padding: 15px;
        }

        /* Responsive */
        @media(max-width: 768px) {
            .about-section {
                flex-direction: column;
                text-align: center;
            }
            .about-section img {
                margin: 0 0 20px 0;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="brand">Food <span style="color: #f4a261;">for Growth</span></div>
        <ul>
            <li><a href="mdashboard.php">Home</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="index.php">Login</a></li>
        </ul>
    </nav>

    

    <!-- About Section -->
    <section class="about-section">
        <img src="aboutbg.jpg" alt="Healthy Food">
        <div class="about-content">
            <h2>Our Story</h2>
            <p>
                Food for Growth was born from the belief that good nutrition is the foundation of a healthy life.
                Our mission is to empower individuals by offering personalized meal plans that suit their lifestyle and health goals.
                We are dedicated to promoting balanced eating habits and a sustainable approach to nutrition.
            </p>
            <p>
                Join us on this journey towards better health and growth. Together, we can make nutritious eating an enjoyable and rewarding experience!
            </p>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta">
        <h2>Ready to Start Your Healthy Journey?</h2>
        <button onclick="window.location.href='login.php';">Join Us Now</button>
    </section>

    <!-- Footer -->
    <footer>
        &copy; 2025 Food for Growth | Nurturing Health, One Meal at a Time!
    </footer>

</body>
</html>

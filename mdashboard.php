<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food for Growth</title>

    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            background-color: #f4f4f9;
        }
        a {
            text-decoration: none;
            color: inherit;
        }
        h1, h2, h5, p {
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
                background-image: url('bg3.jpg'); /* If in the same folder */
                /* If inside an 'img' folder, use: url('img/bg3.jpg'); */
                background-size: cover;
                background-position: center;
                color: white;
                text-align: center;
                padding: 120px 20px;
            }
        .hero h1 {
            font-size: 48px;
            margin-bottom: 10px;
        }
        .hero p {
            font-size: 20px;
        }

        /* About Section */
        .about {
            padding: 50px 20px;
            text-align: center;
        }
        .about h2 {
            color: #2a9d8f;
            margin-bottom: 15px;
        }
        .about p {
            color: #555;
            line-height: 1.6;
        }

        /* Food Categories */
        .categories {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            padding: 20px;
        }
        .category-item {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s;
        }
        .category-item:hover {
            transform: scale(1.05);
        }
        .category-item img {
            width: 100%;
            border-bottom: 2px solid #2a9d8f;
        }
        .category-item h5 {
            text-align: center;
            padding: 10px;
            color: #333;
        }

        /* Footer */
        footer {
            background-color: #264653;
            color: white;
            text-align: center;
            padding: 15px;
        }

        /* Responsive */
        @media(max-width: 600px) {
            .navbar ul {
                flex-direction: column;
                gap: 10px;
            }
            .hero h1 {
                font-size: 32px;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="brand">Food <span style="color: #f4a261;">for Growth</span></div>
        <ul>
            <li><a href="dashboard.php">Home</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="login.php">Login</a></li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <h1>Eat Healthy, Live Healthy</h1>
        <p>Nutritious Meals for Growth</p>
    </section>

    <!-- About Section -->
    <section class="about">
        <h2>About Food for Growth</h2>
        <p>
            Our mission is to provide healthy and balanced meal plans tailored to your dietary needs. 
            Track your intake and maintain a healthy lifestyle.
        </p>
    </section>

    <!-- Food Categories -->
    <!-- <section class="categories">
        <div class="category-item">
            <img src="https://via.placeholder.com/400x300" alt="Fruits">
            <h5>Fruits</h5>
        </div>
        <div class="category-item">
            <img src="https://via.placeholder.com/400x300" alt="Vegetables">
            <h5>Vegetables</h5>
        </div>
        <div class="category-item">
            <img src="https://via.placeholder.com/400x300" alt="Dry Fruits">
            <h5>Dry Fruits</h5>
        </div>
        <div class="category-item">
            <img src="https://via.placeholder.com/400x300" alt="Salads">
            <h5>Salads</h5>
        </div>
    </section> -->

    <!-- Footer -->
    <footer>
        &copy; 2025 Food for Growth | Stay Healthy, Stay Happy!
    </footer>

</body>
</html>

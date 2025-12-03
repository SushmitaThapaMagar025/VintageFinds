<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VinatageFinds</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <?php include 'header.php'; ?>
<div class="main-content">
            <!-- Main Content -->
        <div class="mainPage"  >
            <div class="text">
                <h1>Welcome to VintageFinds World!</h1>
                <p>Your one-stop shop for unique vintage items from 90s.</p>
            </div>
        </div>

    <section class="featured-products">
        <h2>Featured Products</h2>
        <div class="product-container">
            <?php
            require("./connection.php");

            $select_products = mysqli_query($conn, "SELECT * FROM `products` LIMIT 6");
            if (mysqli_num_rows($select_products) > 0) {
                while ($fetch_product = mysqli_fetch_assoc($select_products)) {
            ?>
            <div class="product-item">
                <img src="./img/<?php echo htmlspecialchars($fetch_product['image']); ?>" alt="<?php echo htmlspecialchars($fetch_product['name']); ?>">
                 <a href="home.php" class="btn">Learn More</a>
            </div>
            <?php
                }
            } else {
                echo "<p>No products found.</p>";
            }
            ?>
        </div>
    </section>

    <section class="about-us">
        <h2>About Us</h2>
        <p>The 1990s were a fun time filled with cool vintage products that many people still remember fondly. 
            Walkmans let you listen to your favorite cassette tapes on the go, while CDs brought music into homes 
            with colorful covers to explore. Kids loved their Tamagotchis, tiny digital pets that needed care, and 
            Beanie Babies became popular collectibles. Fashion was all about flannel shirts, bright colors, and scrunchies 
            in hair. Saturday mornings were for watching cartoons with a bowl of cereal and a VHS tape ready to record. 
            Each of these vintage items brings back memories of a simpler, exciting time in life.</p>
    </section>

    

    <script>
        document.getElementById('heroSection').style.display = 'initial';
    </script>
    </div>


</body>
</html>
   <?php 
   include 'footer.php';
   ?>


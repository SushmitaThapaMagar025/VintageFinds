<?php
@include 'connection.php';
session_start();

if (!isset($_SESSION['userId'])) {
    header("Location: login.php"); // Redirect if user is not logged in
    exit();
}

$userId = $_SESSION['userId'];

if (isset($_POST['add_to_cart'])) {
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $product_quantity = 1;
 
    $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$userId'");
 
    if (mysqli_num_rows($select_cart) > 0) {
       $message[] = 'Product already added to cart';
    } else {
       $insert_product = mysqli_query($conn, "INSERT INTO `cart`(name, price, image, quantity, user_id) VALUES('$product_name', '$product_price', '$product_image', '$product_quantity', '$userId')");
       if ($insert_product) {
          $message[] = 'Product added to cart successfully';
       } else {
          $message[] = 'Failed to add product to cart';
       }
    }
 }


if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];
    $select_product = mysqli_query($conn, "SELECT * FROM `products` WHERE id = '$product_id'");
    if (mysqli_num_rows($select_product) > 0) {
        $product = mysqli_fetch_assoc($select_product);
    } else {
        echo 'Product not found.';
        exit();
    }
} else {
    echo 'No product ID provided.';
    exit();
}

// Content-based recommendation system (based on product name keywords)


// Split name into words for matching (simplified for vintage/retro)
$product_keywords = explode(" ", $product['name']);
// Optionally add tags: $tags_keywords = explode(",", $product['tags']);

// Build SQL WHERE clause for matching keywords
$keyword_where = [];
foreach ($product_keywords as $word) {
    $word = mysqli_real_escape_string($conn, $word);
    if (strlen($word) > 2) {
        $keyword_where[] = "name LIKE '%$word%'";
    }
}
$where_clause = implode(" OR ", $keyword_where);
$recommended_query = "SELECT * FROM `products` WHERE id != '$product_id' AND ($where_clause) LIMIT 4";
$recommended_result = mysqli_query($conn, $recommended_query);



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>

    <!-- Font Awesome CDN link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Custom CSS file link -->
    <link rel="stylesheet" href="product_detailss.css">
 
</head>
<body>
<?php include 'header.php'; ?>


<div>
    <div class="container11">
    <div class="product-details22">
        <div class="product-image33">
            <img src="./img/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>
        <div class="product-info0">
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            <h4>Vintage designs often feature muted or sepia tones, giving a faded or aged appearance. Retro designs may incorporate bold, vibrant colors, often inspired by popular color schemes from the 1950s, 1960s, or 1970s.</h4>
            <br>
            <h4>Product Description :</h4>
            <h4>HomeInspo</h4>
            <h4>Aesthetic</h4>
            <h4>VintageFinds</h4>
            <br>
            <div class="price">Rs. <?php echo htmlspecialchars($product['price']); ?>/-</div>
            <p><?php echo htmlspecialchars($product['description']); ?></p>
            
            <form action="" method="post">
                <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['name']); ?>">
                <input type="hidden" name="product_price" value="<?php echo htmlspecialchars($product['price']); ?>">
                <input type="hidden" name="product_image" value="<?php echo htmlspecialchars($product['image']); ?>">
                <input type="submit" class="btn" value="Add to Cart" name="add_to_cart">
                <input type="submit" class="btn" value="Buy Now" name="buy_now">
            </form>
        </div>
    </div>

    
</div>

<div class="container11">
     <h2>Recommended Products</h2>
     <br>
     <div class="product-details22">
        <?php if ($recommended_result && mysqli_num_rows($recommended_result) > 0): ?>
           
                <?php while ($rec_product = mysqli_fetch_assoc($recommended_result)): ?>
                    <div class="product-image33">
                        <img src="./img/<?php echo htmlspecialchars($rec_product['image']); ?>" alt="<?php echo htmlspecialchars($rec_product['name']); ?>" />
                    </div>

                    <div class="product-info0">
                             <h1><?php echo htmlspecialchars($rec_product['name']); ?></h1>
                             <h4>Many vintage items were made with superior craftsmanship compared to mass-produced goods today. Artisans often used high-quality materials, resulting in durable products that stand the test of time.</h4>
            <br>
            <h4>Product Description :</h4>
            <h4>Nostalgia and Storytelling</h4>
            <h4>Aesthetic</h4>
            <h4>Collectibility</h4>
            <br>
                        <div class="price">Rs. <?php echo htmlspecialchars($rec_product['price']); ?>/-</div>
                        <a href="product_details.php?product_id=<?php echo $rec_product['id']; ?>" class="btn">View Details</a>
                    
                    </div>
                       
                   
                <?php endwhile; ?>
     
    <?php endif; ?>
     </div>
</div>
</div>




   <!-- Custom JS file link -->
   <script src="script.js"></script>
   <?php 
   include 'footer.php';
   ?>


</body>
</html>

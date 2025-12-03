   <?php

   @include 'connection.php';
// Sorting Algorithm
   // Insertion Sort Function
   function insertionSort($array, $key) {
      $n = count($array);
      for ($i = 1; $i < $n; $i++) {
         $key_value = $array[$i];
         $j = $i - 1;
         
         // Move elements that are greater than key to one position ahead
         while ($j >= 0 && $array[$j][$key] > $key_value[$key]) {
            $array[$j + 1] = $array[$j];
            $j = $j - 1;
         }
         $array[$j + 1] = $key_value;
      }
      return $array;
   }

   if(isset($_POST['update_update_btn'])){
      $update_value = $_POST['update_quantity'];
      $update_id = $_POST['update_quantity_id'];
      $update_quantity_query = mysqli_query($conn, "UPDATE `cart` SET quantity = '$update_value' WHERE id = '$update_id'");
      if($update_quantity_query){
         header('location:cart.php');
      };
   };

   if(isset($_GET['remove'])){
      $remove_id = $_GET['remove'];
      mysqli_query($conn, "DELETE FROM `cart` WHERE id = '$remove_id'");
      header('location:cart.php');
   };

   if(isset($_GET['delete_all'])){
      mysqli_query($conn, "DELETE FROM `cart`");
      header('location:cart.php');
   }

   // Get cart items and apply sorting if requested
   $select_cart = mysqli_query($conn, "SELECT * FROM `cart`");
   $cart_items = array();
   $grand_total = 0;
   
   if(mysqli_num_rows($select_cart) > 0){
      while($fetch_cart = mysqli_fetch_assoc($select_cart)){
         $cart_items[] = $fetch_cart;
         $grand_total += $fetch_cart['price'] * $fetch_cart['quantity'];
      }
   }

   // Apply insertion sort based on user selection
   $sort_by = isset($_GET['sort']) ? $_GET['sort'] : '';
   if($sort_by && !empty($cart_items)) {
      switch($sort_by) {
         case 'name':
            $cart_items = insertionSort($cart_items, 'name');
            break;
         case 'price':
            $cart_items = insertionSort($cart_items, 'price');
            break;

         case 'quantity':
            $cart_items = insertionSort($cart_items, 'quantity');
            break;
         case 'total':
            // Sort by total price (price * quantity)
            usort($cart_items, function($a, $b) {
               $total_a = $a['price'] * $a['quantity'];
               $total_b = $b['price'] * $b['quantity'];
               return $total_a - $total_b;
            });
            break;
      }
   }

   ?>

   <!DOCTYPE html>
   <html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Shopping Cart</title>
      <!-- font awesome cdn link  -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

      <!-- custom css file link  -->
      <link rel="stylesheet" href="cart.css">


   </head>
   <body>
   <?php include 'header.php'; ?>

   <div class="container1">

   <section class="shopping-cart">

      <h1 class="head1">Shopping Cart</h1>

      <!-- Sorting Options -->
      <div class="sorting-options" style="margin-bottom: 20px; text-align: center;">
         <label for="sort">Sort by: </label>
         <select id="sort" onchange="sortItems(this.value)" style="padding: 5px; margin: 0 10px;">
            <option value="">No Sorting</option>
            <option value="name" <?= ($sort_by == 'name') ? 'selected' : '' ?>>Name (A-Z)</option>
            <option value="price" <?= ($sort_by == 'price') ? 'selected' : '' ?>>Price (Low to High)</option>
            <option value="quantity" <?= ($sort_by == 'quantity') ? 'selected' : '' ?>>Quantity (Low to High)</option>
            <option value="total" <?= ($sort_by == 'total') ? 'selected' : '' ?>>Total Price (Low to High)</option>
         </select>
      </div>

      <table>

         <thead>
         <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total price</th>
            <th>Action</th>
         </tr>

         </thead>

       <tbody>
   <?php 
   if(!empty($cart_items)){
      foreach($cart_items as $fetch_cart){
   ?>
   <tr>
      <td><img src="./img/<?php echo $fetch_cart['image']; ?>" alt=""></td>
      <td><?php echo $fetch_cart['name']; ?></td>
      <td>Rs.<?php echo number_format($fetch_cart['price']); ?>/-</td>
      <td>1</td> <!-- Set quantity to 1 since we are removing the input -->
      <td>Rs.<?php echo number_format($fetch_cart['price']); ?>/-</td> <!-- Total price updated accordingly -->
      <td><a href="cart.php?remove=<?php echo $fetch_cart['id']; ?>" onclick="return confirm('Remove item from cart?')" class="delete-btn"> <i class="fas fa-trash"></i> remove</a></td>
   </tr>
   <?php
      };
   } else {
      echo '<tr><td colspan="6" style="text-align: center;">No items in cart</td></tr>';
   }
   ?>
   <tr class="table-bottom">
      <td><a href="home.php" class="option-btn1" style="margin-top: 0;">Continue shopping</a></td>
      <td colspan="3">Grand Total</td>
      <td>Rs.<?php echo number_format($grand_total); ?>/-</td>
      <td><a href="cart.php?delete_all" onclick="return confirm('Are you sure you want to delete all?');" class="delete-btn"> <i class="fas fa-trash"></i> Delete All </a></td>
   </tr>
</tbody>

      </table>

      <div class="checkout-btn">
         <a href="checkout.php" class="btn <?= ($grand_total > 1)?'':'disabled'; ?>">Proceed to Checkout</a>
      </div>

   </section>

   </div>
      
   <!-- custom js file link  -->
   <script src="script.js"></script>
   
   <script>
   function sortItems(sortBy) {
      if(sortBy) {
         window.location.href = 'cart.php?sort=' + sortBy;
      } else {
         window.location.href = 'cart.php';
      }
   }
   </script>
<!-- custom css file link  -->
   <?php include 'footer.php'; ?>
   </body>
   </html>

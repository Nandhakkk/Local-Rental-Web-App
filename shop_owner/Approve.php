<?php 

$id = $_GET['approveId'];

$connect = mysqli_connect("localhost", "root", "", "rent_kart");

if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}

$date = mysqli_real_escape_string($connect, $_POST['date']); 
 
 
$query = "UPDATE `ordermaster` SET `OrderStatus`='1', `toDate`='$date' WHERE `orderId`='$id'";
$result = mysqli_query($connect, $query);

if ($result) {
  
    $qry = "SELECT products.productsId, products.limit 
            FROM `ordermaster` 
            INNER JOIN wishlist ON wishlist.wishlistId = ordermaster.wishlistId
            INNER JOIN products ON products.productsId = wishlist.ProductId
            WHERE ordermaster.orderId = '$id'";

    $result2 = mysqli_query($connect, $qry);

    if ($row = mysqli_fetch_assoc($result2)) {  
        $limit = $row['limit'] - 1;   
        $prID = $row['productsId'];

      
        $query2 = "UPDATE `products` SET `limit`='$limit' WHERE `productsId`='$prID'";
        $result3 = mysqli_query($connect, $query2);

        if ($result3) {
            echo "<script>
                alert('Order Approved successfully');
                window.location.href = 'orderDetils.php';
            </script>";
        } else {
            echo "<script>
                alert('Error updating product stock');
                window.location.href = 'orderDetils.php';
            </script>";
        }
    } else {
        echo "<script>
            alert('Product not found in order');
            window.location.href = 'orderDetails.php';
        </script>";
    }
} else {
    echo "<script>
        alert('Error updating order status');
        window.location.href = 'orderDetails.php';
    </script>";
}

mysqli_close($connect);
?>

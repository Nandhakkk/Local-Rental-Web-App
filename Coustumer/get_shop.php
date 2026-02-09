<?php
if (isset($_GET['district_id']) && is_numeric($_GET['district_id'])) {
    $districtid = $_GET['district_id'];

    $connect = mysqli_connect('localhost', 'root', '', 'rent_kart');
    if ($connect === false) {
        die("ERROR: Could not connect to the database.");
    }

    $query = "SELECT shop.shopDetails,shop.address, shop.shopId,district.DistrictName,place.placeName,products.rentAmount,products.productsId,products.productName FROM products INNER JOIN shop ON shop.shopId = products.fkShopId 
    INNER JOIN place ON place.placeId = shop.placeId 
    INNER JOIN district ON district.DisId = place.disId 
    WHERE products.catId = '$districtid'
    and products.limit!=0";
    $result = mysqli_query($connect, $query);

    $places = [];
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $places[] = $row;
        }
    }
    echo json_encode($places);

    mysqli_close($connect);
} else {
    echo json_encode([]); 
}
?>

<?php
include("../Connection/Connection.php");

    if (isset($_GET["action"])) {

        $sqlQry = "SELECT * from tbl_product p inner join tbl_category c on c.category_id=p.category_id where true ";
       
        if ($_GET["category"]!=null) {

            $category = $_GET["category"];

            $sqlQry = $sqlQry." AND c.category_id IN(".$category.")";
        }
        // if ($_GET["subcategory"]!=null) {

        //     $subcategory = $_GET["subcategory"];

        //     $sqlQry = $sqlQry." AND sc.subcategory_id IN(".$subcategory.")";
        // }
		
		if ($_GET["name"]!=null) {

            $name = $_GET["name"];

            $sqlQry = $sqlQry." AND product_name LIKE '".$name."%'";
        }
        $resultS = $Con->query($sqlQry);
        
       

        if ($resultS->num_rows > 0) {
            while ($rowS = $resultS->fetch_assoc()) {
?>

<div class="col-md-3 mb-2">
                            <div class="card-deck">
                                <div class="card border-secondary">
                                    <img src="../Assets/Files/Product/<?php echo $rowS["product_photo"]; ?>" class="card-img-top" height="250">
                                    <div class="card-img-secondary">
                                        <h6  class="text-light bg-info text-center rounded p-1"><?php echo $rowS["product_name"]; ?></h6>
                                    </div>
                                    <div class="card-body">
                                        <h4 class="card-title text-danger" align="center">
                                            Price : <?php echo $rowS["product_price"]; ?>/-
                                        </h4>
                                        <p align="center">
                                            <?php echo $rowS["category_name"]; ?><br>
                                        </p>
                                       <?php
$average_rating = 0;
$total_review = 0;
$five_star_review = 0;
$four_star_review = 0;
$three_star_review = 0;
$two_star_review = 0;
$one_star_review = 0;
$total_rating_value = 0;
$review_content = array();

$query = "SELECT * FROM tbl_rating WHERE product_id = '" . $rowS["product_id"] . "' ORDER BY rating_id DESC";

$result = $Con->query($query);

while ($row = $result->fetch_assoc()) {
    if ($row["rating_value"] == '5') {
        $five_star_review++;
    }
    if ($row["rating_value"] == '4') {
        $four_star_review++;
    }
    if ($row["rating_value"] == '3') {
        $three_star_review++;
    }
    if ($row["rating_value"] == '2') {
        $two_star_review++;
    }
    if ($row["rating_value"] == '1') {
        $one_star_review++;
    }

    $total_review++;
    $total_rating_value += $row["rating_value"];
}

if ($total_review == 0 || $total_rating_value == 0) {
    $average_rating = 0;
} else {
    $average_rating = $total_rating_value / $total_review;
    $average_rating = round($average_rating, 1); // Round to 1 decimal place to avoid floating-point issues
}

// Debugging: Output the average rating to verify its value
echo "<!-- Debug: Average Rating = $average_rating -->";
?>

<p align="center" style="color:#F96;font-size:20px">
<?php
if ($average_rating == 5.0) {
    ?>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <?php
} elseif ($average_rating == 4.5) {
    ?>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star-half-alt star-light mr-1 main_star" style="color:#FC3"></i>
    <?php
} elseif ($average_rating == 4.0) {
    ?>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
    <?php
} elseif ($average_rating == 3.5) {
    ?>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star-half-alt star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
    <?php
} elseif ($average_rating == 3.0) {
    ?>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
    <?php
} elseif ($average_rating == 2.5) {
    ?>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star-half-alt star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
    <?php
} elseif ($average_rating == 2.0) {
    ?>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
    <?php
} elseif ($average_rating == 1.5) {
    ?>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star-half-alt star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
    <?php
} elseif ($average_rating == 1.0) {
    ?>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
    <?php
} else {
    ?>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
    <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
    <?php
}
?>
  <p align="center" style="color:black;font-size:20px">
                                            <?php echo "(". $total_review.")"; ?> 
                                        </p>
                                        <?php
?>
                                        
                                       
                                      

</p>
                                            <?php
										
											$output = array(
												'average_rating'	=>	number_format($average_rating, 1),
												'total_review'		=>	$total_review,
												'five_star_review'	=>	$five_star_review,
												'four_star_review'	=>	$four_star_review,
												'three_star_review'	=>	$three_star_review,
												'two_star_review'	=>	$two_star_review,
												'one_star_review'	=>	$one_star_review,
												'review_data'		=>	$review_content
											);
										
											
									
                                            $stock = "select sum(stock_quantity) as stock from tbl_stock where product_id = '" . $rowS["product_id"] . "'";
											$result2 = $Con->query($stock);
                            				$row2=$result2->fetch_assoc();
											
											$stocka = "select sum(cart_quantity) as stock from tbl_cart where product_id = '" . $rowS["product_id"] . "'";
											$result2a = $Con->query($stocka);
                            				$row2a=$result2a->fetch_assoc();
											
											$stock = $row2["stock"] - $row2a["stock"];
											?>
                                            <p align="center" style="color:#F96;font-size:20px">Qty <?php echo $stock; ?>-Left</p>
                                            <?php
											
                                                if ($stock > 0) {
                                        ?>
                                        <a href="javascript:void(0)" onclick="addCart('<?php echo $rowS["product_id"]; ?>')" class="btn btn-success btn-block">Add to Cart</a>
                                        <?php
                                        } else if ($stock == 0) {
                                        ?>
                                        <a href="javascript:void(0)" class="btn btn-danger btn-block">Out of Stock</a>
                                        <?php
                                            }
                                         else {
                                        ?>
                                        <a href="javascript:void(0)" class="btn btn-warning btn-block">Stock Not Found</a>
                                        <?php
                                            }
                                        ?>
                                        <a href="ViewMore.php?id=<?php echo $rowS["product_id"]; ?>" class="btn btn-warning btn-block">View More</a>
                                    </div>
                                </div>
                            </div>
                        </div>

<?php
            }
        } else {
             echo "<h4 align='center'>Products Not Found!!!!</h4>";
        }
    }

?>
<?php
include("../Assets/Connection/connection.php");

if (isset($_POST['btn_Submit'])) {
    $productName = $_POST['txt_ProductName'];
    $productDetails = $_POST['txt_ProductDetails'];
    $productPrice = $_POST['txt_ProductPrice'];
    $productSpecification = $_POST['txt_ProductSpecification'];
    $categoryId = $_POST['select_Category'];
    $brandId = $_POST['select_Brand'];

    $productPhoto = $_FILES['file_Photo']['name'];
$path=$_FILES['file_Photo']['tmp_name'];
move_uploaded_file($path, "../Assets/Files/Product/".$productPhoto);
    
        $insQry = "INSERT INTO tbl_product (product_name, product_details, product_price, product_photo, product_specification, category_id, brand_id) 
                   VALUES ('$productName', '$productDetails', $productPrice, '$productPhoto', '$productSpecification', $categoryId, $brandId)";
        if ($Con->query($insQry)) {
          ?>
            <script>
                alert("Product added successfully");
                window.location = "Product.php";
            </script>
          <?php
        } 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
</head>
<body>
    <form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
        <table border="1">
            <tr>
                <td>Product Name</td>
                <td><input type="text" name="txt_ProductName" id="txt_ProductName" required></td>
            </tr>
            <tr>
                <td>Product Details</td>
                <td><input type="text" name="txt_ProductDetails" id="txt_ProductDetails" required></td>
            </tr>
            <tr>
                <td>Product Price</td>
                <td><input type="number" name="txt_ProductPrice" id="txt_ProductPrice" required></td>
            </tr>
            <tr>
                <td>Product Photo</td>
                <td><input type="file" name="file_Photo" id="file_Photo" accept="image/*" required></td>
            </tr>
            <tr>
                <td>Product Specification</td>
                <td><input type="text" name="txt_ProductSpecification" id="txt_ProductSpecification" required></td>
            </tr>
            <tr>
                <td>Category</td>
                <td>
                    <select name="select_Category" id="select_Category" required>
                        <option value="">--select--</option>
                        <?php 
                        $selQry = "SELECT * FROM tbl_category";
                        $result = $Con->query($selQry);
                        while ($data = $result->fetch_assoc()) {
                            ?>
                            <option value="<?php echo $data['category_id']; ?>"><?php echo $data['category_name']; ?></option>
                            <?php
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Brand</td>
                <td>
                    <select name="select_Brand" id="select_Brand" required>
                        <option value="">--select--</option>
                        <?php 
                        $selQry = "SELECT * FROM tbl_brand";
                        $result = $Con->query($selQry);
                        while ($data = $result->fetch_assoc()) {
                            ?>
                            <option value="<?php echo $data['brand_id']; ?>"><?php echo $data['brand_name']; ?></option>
                            <?php
                        }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" name="btn_Submit" id="btn_Submit" value="Submit">
                </td>
            </tr>
        </table>
    </form>
</body>
<table border="1">
    
  <tr>
    <td>S.No</td>
    <td>Product Name</td>
    <td>Product Details</td>
    <td>Product Price</td>
    <td>Product Photo</td>
    <td>Product Specification</td>
    <td>Category</td>
    <td>Brand</td>
    <td>Action</td>

                      </tr>
<?php
$selQry = "SELECT * FROM tbl_product p
           INNER JOIN tbl_category c ON p.category_id = c.category_id
           INNER JOIN tbl_brand b ON p.brand_id = b.brand_id";
$result = $Con->query($selQry);
$i = 0;
while ($data = $result->fetch_assoc()) {
  $i++;                      
  ?>
  <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $data['product_name']; ?></td>
    <td><?php echo $data['product_details']; ?></td>
    <td><?php echo $data['product_price']; ?></td>
    <td><img src="../Assets/Files/Product/<?php echo $data['product_photo']; ?>" width="100" height="100"></td>
    <td><?php echo $data['product_specification']; ?></td>
    <td><?php echo $data['category_name']; ?></td>
    <td><?php echo $data['brand_name']; ?></td>
    <td> <a href="Gallery.php?productid=<?php echo $data['product_id']?>">Add Images</a>
    <a href="Stock.php?pid=<?php echo $data['product_id']?>">Add Stock</a>
</td>

                      </tr>
                      <?php
}
?>
                      </table>
</html>
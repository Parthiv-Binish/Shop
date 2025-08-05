<?php
include("../Assets/Connection/connection.php");

if (isset($_POST['btn_Submit'])) {
    $brand = $_POST['txt_BrandName'];
    $logo = $_FILES['file_BrandLogo']['name'];

  $logo=$_FILES['file_BrandLogo']['name'];
  $path=$_FILES['file_BrandLogo']['tmp_name'];
  move_uploaded_file($path, "../Assets/Files/Brand/".$logo);
        $insQry = "INSERT INTO tbl_brand (brand_name, brand_logo) VALUES ('$brand', '$logo')";
        if ($Con->query($insQry)) {
            ?>
            <script>
                alert("Brand added successfully");
                window.location = "Brand.php";
            </script>
            <?php
        } 
}

if(isset($_GET['did']))
{
  $delQry="delete from tbl_brand where brand_id='".$_GET['did']."'";
  if($Con->query($delQry))
  {
    ?>
    <script>
      alert("brand deleted successfully");
      window.location="Brand.php";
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
    <title>Add Brand</title>
</head>
<body>
    <form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
        <table border="1">
            <tr>
                <td>Brand Name</td>
                <td><input type="text" name="txt_BrandName" id="txt_BrandName" required></td>
            </tr>
            <tr>
                <td>Brand Logo</td>
                <td><input type="file" name="file_BrandLogo" id="file_BrandLogo" accept="image/*" required></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" name="btn_Submit" id="btn_Submit" value="Submit">
                </td>
            </tr>
        </table>
    </form>

    <table border="1">
        <tr>
            <td>S.No</td>
            <td>Brand</td>
            <td>Brand Logo</td>
            <td>Action</td>
        </tr>
        <?php
       // Fetch brands for display
$selQry = "SELECT * FROM tbl_brand";
$result = $Con->query($selQry);
$i=0;
            while ($row = $result->fetch_assoc()) {
              $i++;
                ?>
                <tr>
                    <td><?php echo $i ?></td>
                    <td><?php echo $row['brand_name']; ?></td>
                    <td><img src="../Assets/Files/Brand/<?php echo $row['brand_logo']; ?>" alt="Brand Logo" width="100"></td>
                    <td>
                        <a href="Brand.php?did=<?php echo $row['brand_id']; ?>" onclick="return confirm('Are you sure you want to delete this brand?');">Delete</a>
                </tr>
                <?php
            }
      
            ?>
          
    </table>
</body>
</html>
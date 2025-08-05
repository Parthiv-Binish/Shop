<?php
include("../Assets/Connection/connection.php");

if (isset($_POST['btn_Submit'])) {
    $galleryFile = $_FILES['file_GalleryFile']['name'];
    $path = $_FILES['file_GalleryFile']['tmp_name'];
    move_uploaded_file($path, "../Assets/Files/Gallery/" . $galleryFile);
    $productId = $_GET['productid']; 

   
    
        $insQry = "INSERT INTO tbL_gallery (gallery_file, product_id) VALUES ('$galleryFile', $productId)";
        if ($Con->query($insQry)) {
            ?>
            <script>
                alert("Gallery file added successfully");
                window.location = "Gallery.php?product_id=<?php echo $_GET['productId'] ?>";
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
    <title>Add Gallery File</title>
</head>
<body>
    <form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
     
        <table border="1">
            <tr>
                <td>Gallery File</td>
                <td><input type="file" name="file_GalleryFile" id="file_GalleryFile" accept="image/*" required></td>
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
            <td>Gallery File</td>
        </tr>
        <?php
        $selQry = "SELECT * FROM tbl_gallery WHERE product_id = $_GET[productid]";
        $result = $Con->query($selQry);
        
            $i = 0;
            while ($data = $result->fetch_assoc()) {
                $i++;
                ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><img src="../Assets/Files/Gallery/<?php echo $data['gallery_file']; ?>" width="100" height="100"></td>
                </tr>
                <?php
            }
        ?>
    </table>
</body>
</html>
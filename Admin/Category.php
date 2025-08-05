<?php
include("../Assets/Connection/connection.php");
if(isset($_POST['btn_Submit']))
{
	$category=$_POST['txt_Category'];

	$insQry="insert  tbl_category(category_name)value('".$category."')";
	if($Con->query($insQry))
	{
		?>
        <script>
		alert("Data inserted");
		window.location="Category.php";
		</script>
		
		<?php
	}
}
if(isset($_GET["ctr"]))
{
	$DelQry="delete from tbl_category where category_id='".$_GET['ctr']."'";
	if($Con->query($DelQry))
	{
		

?>
     <script>
	 alert ("data Delete")
	 window.location="Category.php";
	 </script>
<?php
	}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Category Name</td>
      <td><label for="txt_Category"></label>
      <input type="text" name="txt_Category" id="txt_Category" /></td>
    </tr>
    <tr>
      <td colspan="2"align="center"><input type="submit" name="btn_Submit" id="btn_Submit" value="Submit" /></td>
    </tr>
  </table>
  <table width="206" border="1">
    <tr>
      <td width="28">SI NO</td>
      <td width="71">Category</td>
      <td width="85">Action</td>
    </tr>
    <?php
	$i=0;
	$selQry="select *from tbl_Category";
	$result=$Con->query($selQry);
	while($data=$result->fetch_assoc())
	{
		$i++;
		?>       
   <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data["category_name"] ?> </td>
      <td><a href="Category.php?ctr=<?php echo $data['category_id']?>"> Delete</a></td>
    </tr>
    <?php
	}
	?>
	
  </table> 
</form>

</body>
</html>










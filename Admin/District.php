<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_Submit']))
{
	$district=$_POST['txt_DistrictName'];
	$insQry="insert into tbl_district(district_name) values('".$district."')";
	if($Con->query($insQry))
	{
		?>
        <script>
		alert("Data Inserted");
		window.location="District.php";
		</script>
        <?php
	}
}

if(isset($_GET["did"]))
{
	$DelQry="delete from tbl_district where district_id='".$_GET['did']."'";

if($Con->query($DelQry))
	{
		?>
        <script>
		alert("Data Deleted");
		window.location="District.php";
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
      <td>District Name</td>
      <td><label for="txt_District Name"></label>
      <input type="text" name="txt_DistrictName" id="txt_DistrictName" /></td>
    </tr>
    <tr>
      <td colspan="2"align="center"><input type="submit" name="btn_Submit" id="btn_Submit" value="Submit" /></td>
    </tr>
  </table>
  <div align="center"></div>
</form>
<table width="200" border="1">
  <tr>
    <td>SI NO</td>
    <td>District</td>
    <td>Action</td>
  </tr>
  <?php
  $i=0;
  $selQry="select * from tbl_district";
  $result=$Con->query($selQry);

  while( $data=$result->fetch_assoc())
  {
	  $i++;
  ?>
  <tr>
    <td><?php echo $i ?></td>
    <td><?php echo $data['district_name']?></td>
    <td><a href="District.php?did=<?php echo $data['district_id']?>">Delete</a>
    
    
    </td>
  </tr>
  <?php
  }
  ?>
</table>

</body>
</html>
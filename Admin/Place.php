<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_Submit']))
{
	$District =$_POST['select_District'];
	$Placename=$_POST['txt_PlaceName'];
	$insQry="insert into tbl_place(district_id,place_Name)value('".$District."','".$Placename."')";
	if($Con->query($insQry))
	{
		?>
		<script>
		alert("Data inserted");
		window.location="Place.php";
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
      <td>District</td>
      <td><label for="txt_District"></label>
        <label for="select_District"></label>
      <select name="select_District" id="select_District">
      <option value="">--select--</option>
       <?php
  
  $selQry="select * from tbl_district";
  $result=$Con->query($selQry);

  while( $data=$result->fetch_assoc())
  {
	
  ?>
  <option value="<?php echo $data['district_id']?>"><?php echo $data['district_name']?></option>
  <?php
  }
  ?>
      </select></td>
    </tr>
    <tr>
      <td>Place Name</td>
      <td><label for="txt_Place Name"></label>
      <input type="text" name="txt_PlaceName" id="txt_PlaceName" /></td>
    </tr>
    <tr>
      <td colspan="2"align="center"><input type="submit" name="btn_Submit" id="btn_Submit" value="Submit" /></td>
    </tr>
  </table>
  <table width="200" border="1">
    <tr>
      <td>SINO</td>
      <td>District</td>
      <td>Place Name</td>
      <td>Value</td>
    </tr>
    <tr>
    <?php
	$i=0;
	$selQry="select * from tbl_place p inner join tbl_district d on d.district_id = p.district_id";
	$result=$Con->query($selQry);
	while($data=$result->fetch_assoc())
	{
		$i++
		?>
    <tr>
      <td><?php echo $i?></td>
      <td><?php echo $data['district_name'] ?></td>
      <td><?php echo $data['place_name']?></td>
      <td>&nbsp;</td>
	  
	
    <?php
	}
	?>
    </tr>
  </table>
</form>





</body>
</html>
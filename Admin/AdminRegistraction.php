<?php
include("../assets/connection/connection.php");
if(isset($_POST['btn_Submit']))
{
	$Admin=$_POST['txt_Admin'];
	$Email=$_POST['txt_Email'];
	$Password=$_POST['txt_Adminpassword'];
	$insQry="insert into tbl_admin(Admin_Name,admin_email,admin_password)value('".$Admin."','".$Email."','".$Password."')";
	if($Con->query($insQry))
{
	?>
    <script>
	alert("Data inserted");
	window.location="AdminRegistraction.php";
	</script>
    <?php
}


else
{
	echo "error";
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
<div align="center">
<form id="form1" name="form1" method="post" action="">
<h3>AdminRegistration</h3>
  <table width="200" border="1">
    <tr>
      <td>Admin Name</td>
      <td><label for="txt_Admin Name"></label>
      <input type="text" name="txt_Admin" id="txt_Admin" /></td>
    </tr>
    <tr>
      <td>Admin Email</td>
      <td><label for="Admin_Email"></label>
      <input type="text" name="txt_Email" id="Admin_Email" /></td>
    </tr>
    <tr>
      <td>Admin Password</td>
      <td><label for="txt.Admin password"></label>
      <input type="text" name="txt_Adminpassword" id="txt_Adminpassword" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_Submit" id="btn_Submit" value="Submit" /></td>
    </tr>
    </table>
  <p>&nbsp;</p>
    <h3>list</h3>
  <table width="200" border="1">
    <tr></tr>
</table>
  <table width="200" border="1">
    <tr>
      <td>SI NO</td>
      <td>Admin Name</td>
      <td>Admin Email</td>
      <td>Admin Password</td>
      <td>Value</td>
    </tr>
    <?php
	$i=0;
	$selQry="select * from tbl_admin";
	$result=$Con->query($selQry);
	while($data=$result->fetch_assoc())
	{
		$i++
		?>
    <tr>
      <td><?php echo $i?></td>
      <td><?php echo $data['admin_name'] ?></td>
      <td><?php echo $data['admin_email']?></td>
      <td><?php echo $data['admin_password']?></td>
	  <td>&nbsp;</td>
	<?php
	}
	?>
	
	
    </tr>
  </table>
</form>
</div>
</body>
</html>
<?php
include("../Assets/Connection/Connection.php");
session_start();
if(isset($_POST['btn_Submit']))
{
	$email=$_POST['txt_Email'];
	$Password=$_POST['txt_Password'];
	
	$seluser="select * from tbl_user where user_email='".$email."' and user_password='".$Password."'";
	$userres=$Con->query($seluser);
	
	$seladmin="select * from tbl_admin where admin_email='".$email."' and admin_password='".$Password."'";
	$adminres=$Con->query($seladmin);
	
	
	if($userdata=$userres->fetch_assoc())
	{
		$_SESSION['uid']=$userdata['user_id'];
		header("location:../User/Homepage.php");
		
	}
	elseif($admindata=$adminres->fetch_assoc())
	{
		$_SESSION['aid']=$admindata['admin_id'];
		header("location:../Admin/Homepage.php");
	}
	else
	{
		?>
        <script>
		alert("Invalid Login");
		window.location="Login.php";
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
      <td width="87">Email</td>
      <td width="97"><label for="txt_Email"></label>
      <input type="text" name="txt_Email" id="txt_Email" /></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_Password"></label>
      <input type="text" name="txt_Password" id="txt_Password" /></td>
    </tr>
    <tr>
      <td colspan="2"align="center"><input type="submit" name="btn_Submit" id="btn_Submit" value="Submit" /></td>
    </tr>
  </table>
</form>
</body>
</html>
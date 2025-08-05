<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_submit']))
{
	$Name=$_POST['txt_Name'];
	$Email=$_POST['txt_Email'];
	$Address=$_POST['txt_Address'];
	$Contact=$_POST['txt_Contact'];
	
	$Photo=$_FILES['file_photo']['name'];
	$path=$_FILES['file_photo']['tmp_name'];
	move_uploaded_file($path,'../Assets/Files/User/'.$Photo);
	
	$Place=$_POST['select_Place'];
	$Password=$_POST['txt_Password'];
	$insQry="insert into tbl_user(user_name,user_Email,user_Address,user_Contact,user_Photo,place_id,user_Password)value('".$Name."','".$Email."','".$Address."','".$Contact."','".$Photo."','".$Place."','".$Password."')";
	if($Con->query($insQry))
	{
		?>
        <script>
		alert("Data inserted");
		window.location="User Registraction.php";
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
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <table width="200" border="1">
    <tr>
      <td width="70">Name</td>
      <td width="114"><label for="txt_Name"></label>
      <input type="text" name="txt_Name" id="txt_Name" /></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_Email"></label>
      <input type="text" name="txt_Email" id="txt_Email" /></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><label for="txt_Address"></label>
      <input type="text" name="txt_Address" id="txt_Address" /></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><label for="txt_Contact"></label>
      <input type="text" name="txt_Contact" id="txt_Contact" /></td>
    </tr>
    <tr>
      <td>Photo</td>
      <td><label for="file_photo"></label>
      <input type="file" name="file_photo" id="file_photo" /></td>
    </tr>
    <tr>
      <td>District</td>
      <td><label for="txt_District"></label>
        <label for="Select_District"></label>
        <select name="Select_District" id="Select_District" onChange="getPlace(this.value)">
        <option value="">--select--</option>
        <?php
		$selQry="select * from tbl_District";
		$result=$Con->query($selQry);
		while($data=$result->fetch_assoc())
		{
			?>
            <option value="<?php echo $data['district_id']?>"><?php echo $data['district_name']?></option>
    <?php
		}
		?>
      </select></td>
    </tr>
    <tr>
      <td>Place</td>
      <td><label for="txt_Place"></label>
        <label for="select_Place"></label>
        <select name="select_Place" id="select_Place">
        <option value="">--select--</option>
      
        
        
      </select></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_Password"></label>
      <input type="text" name="txt_Password" id="txt_Password" /></td>
    </tr>
    <tr>
      <td>Re-Type Password</td>
      <td><label for="txt_Re-Type Password"></label>
      <input type="text" name="txt_Re-Type Password" id="txt_Re-Type Password" /></td>
    </tr>
    <tr>
      <td colspan="2"align="center"><input type="submit" name="btn_submit" id="btn_Submit" value="Submit" /></td>
    </tr>
  </table>
 
</form>
</body>
</html>



<script src="../Assets/JQ/jQuery.js"></script> 


<script>
    function getPlace(did) 
    {

        $.ajax({
        url:"../Assets/AjaxPages/AjaxPlace.php?did="+did,
        success: function(html){
            $("#select_Place").html(html);
        }
        });
    }
</script>
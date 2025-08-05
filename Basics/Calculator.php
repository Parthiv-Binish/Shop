<?php
$result="";
if(isset($_POST['btn_add']))
{
	$n1=$_POST['txt_Number1'];
	$n2=$_POST['txt_Number2'];
	$result=$n1+$n2;
}
	if(isset($_POST['btn_substract']))
	{
		$n1=$_POST['txt_Number1'];
		$n2=$_POST['txt_Number2'];
		$result=$n1-$n2;
	}
	if(isset($_POST['btn_multiple']))
	{
		$n1=$_POST['txt_Number1'];
		$n2=$_POST['txt_Number2'];
		$result=$n1*$n2;
	}
	if(isset($_POST['btn_division']))
	{
		$n1=$_POST['txt_Number1'];
		$n2=$_POST['txt_Number2'];
		$result=$n1/$n2;
	}
	?>

PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Number1</td>
      <td><label for="txt_Number1"></label>
      <input type="text" name="txt_Number1" id="txt_Number1" /></td>
    </tr>
    <tr>
      <td>Number2</td>
      <td><label for="txt_Number2"></label>
      <input type="text" name="txt_Number2" id="txt_Number2" /></td>
    </tr>
    <tr>
      <td colspan="2"><input type="submit" name="btn_add" id="btn_add" value="+" />
      <input type="submit" name="btn_substract" id="btn_substract" value="-" />
      <input type="submit" name="btn_multiple" id="btn_multiple" value="*" />
      <input type="submit" name="btn_division" id="btn_division" value="/" /></td>
    </tr>
    <tr>
      <td>Result</td>
      <td><?php echo $result
      ?> </td>
    </tr>
  </table>
</form>
</body>
</html>
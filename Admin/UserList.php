<?php
include("../Assets/Connection/connection.php");
?>
 <table width="691" border="1">
    <tr>
      <td width="45">SINO</td>
      <td width="46">Name</td>
      <td width="47">Email</td>
      <td width="66">Address</td>
      <td width="60">Contact</td>
      <td width="45">Photo</td>
      <td width="60">District</td>
      <td width="44">Place</td>
      
    </tr>
    <?php
	$i=0;
	$selQry="select *from tbl_user u
  inner join tbl_place p on u.place_id=p.place_id
   inner join tbl_district d on p.district_id=d.district_id ";
	$result=$Con->query($selQry);
	while($data=$result->fetch_assoc())
	{
		$i++;
		?>    
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['user_name']?></td>
      <td><?php echo $data['user_email']?></td>
      <td><?php echo $data['user_address']?></td>
      <td><?php echo $data['user_contact']?></td>
      <td><img src="../Assets/Files/User/<?php echo $data['user_photo']?>" width="100" height="100"></td>
      <td><?php echo $data['district_name']?></td>
      <td><?php echo $data['place_name']?></td>
   <?php
	}
	?>
    </tr>
  </table>
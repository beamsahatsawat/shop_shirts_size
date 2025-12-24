<?
	session_start();
	header('Content-Type: text/html; charset=UTF-8');
	include "../connectDb.php"; 

		$sql = "UPDATE tb_member SET line = '".$_POST['line']."', full_name = '".$_POST['full_name']."', mobile = '".$_POST['mobile']."', address = '".$_POST['address']."', provinces = '".$_POST['provinces']."', amphures = '".$_POST['amphures']."', districts = '".$_POST['districts']."', zipcode = '".$_POST['zipcodes']."' WHERE email = '".$_POST['email']."' ";		
		$objQuery = mysql_query($sql);	
		if (!$objQuery) {
			die('Invalid query: ' . mysql_error());
		}
		if($_SESSION["emp_position"] != ''){
?>
		<script>
			alert("แก้ไขข้อมูลเรียบร้อยเรียบร้อยแล้ว");
			window.location.href = "list_member.php";
        </script>
<?
		}else{
?>
    	<script>
			alert("แก้ไขข้อมูลเรียบร้อยเรียบร้อยแล้ว");
			window.location.href = "profile_member.php";
        </script>
<?
		}
?>
<?
		session_start();
		header('Content-Type: text/html; charset=UTF-8');
		include "connectDb.php"; 
		
		$sql = "DELETE FROM policy WHERE policy_id = '$_POST[policy_id]'";
		$obj = mysql_query($sql);
		
		for($i=1;$i<$_POST[num];$i++){
			$strSQL = "INSERT INTO policy (policy_id, order_id, policy_date, policy_detail) VALUES ('$_POST[policy_id]', '".$_POST["order_id".$i]."',  NOW(), '".$_POST["policy_detail".$i]."')";  							
			$objQuery = mysql_query($strSQL);	
			if (!$objQuery) {
				die('Invalid query: ' . mysql_error());
			}
			//echo $strSQL;
		}
?>
    	<script>
			alert("บันทึกการแจ้งเคลมเรียบร้อยแล้ว");
			window.location.href = "form_add_policy.php?search_type=0&policy_id=<?=$_POST[policy_id];?>";
        </script>

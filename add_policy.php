<?
		session_start();
		header('Content-Type: text/html; charset=UTF-8');
		include "connectDb.php"; 
		
		/*$new_id =mysql_result(mysql_query("Select Max(substr(policy_id,-4))+1 as MaxID from  policy"),0,"MaxID");
		 if($new_id==''){ // ถ้าได้เป็นค่าว่าง หรือ null ก็แสดงว่ายังไม่มีข้อมูลในฐานข้อมูล
			$std_id="SK0001";
		}else{
			$std_id="SK".sprintf("%04d",$new_id);//ถ้าไม่ใช่ค่าว่าง
		}*/
		function random_char($len){
		  $chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
		  $ret_char = "";
		  $num = strlen($chars);
		  for($i = 0; $i < $len; $i++) {
			  $ret_char.= $chars[rand()%$num];
			  $ret_char.=""; 
		  }
		  return $ret_char; 
		}
		$std_id = 'KL'.random_char(4); 
		
		for($i=1;$i<$_POST[num];$i++){
			$strSQL = "INSERT INTO policy (policy_id, order_id, policy_date, policy_detail) VALUES ('$std_id', '".$_POST["order_id".$i]."',  NOW(), '".$_POST["policy_detail".$i]."')";  							
			$objQuery = mysql_query($strSQL);	
			if (!$objQuery) {
				die('Invalid query: ' . mysql_error());
			}
			//echo $strSQL;
		}
		
		$sql_data = "SELECT * FROM policy ORDER BY po_id DESC LIMIT 0 , 1 ";
		$stmt_data =  mysql_query($sql_data);
		$row_data = mysql_fetch_array($stmt_data);

?>
    	<script>
			alert("บันทึกการแจ้งเคลมเรียบร้อยแล้ว");
			window.location.href = "form_add_policy.php?search_type=0&policy_id=<?=$row_data['policy_id'];?>";
        </script>

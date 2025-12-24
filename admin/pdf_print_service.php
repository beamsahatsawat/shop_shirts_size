<?php
ob_start();
session_start();
include '../connectDb.php';
$sql_log = "INSERT INTO log (id, name_member, date_log, detail_log) VALUES (NULL, '".$_SESSION["fname"]."', NOW(), '".พิมพ์ใบซ่อมเลขที่.$_GET["service_id"]."')";  							
$obj_log = mysql_query($sql_log);

require('fpdf.php');
	
	define('FPDF_FONTPATH','font/');
	
	$pdf=new FPDF();	
	$pdf=new FPDF( 'L' , 'mm' , 'A5' );
	$pdf->SetAutoPageBreak(false);	
	$pdf->AddPage();
	$pdf->SetMargins(6,5,5);
	$pdf->AddFont('THSarabun','','THSarabun.php');
	$pdf->AddFont('THSarabun','B','THSarabun Bold.php');
		
	$new_Y = 21;
	$num = 1;
	
	$strSQL = "SELECT * FROM send_order 
		inner join tb_invoice on tb_invoice.id_invoice = send_order.id_invoice
		WHERE send_order.id_invoice = '".$_GET['id_invoice']."' ";
	$stmt =  mysql_query($strSQL);
	$row = mysql_fetch_array($stmt);
	
	$sql_data = "SELECT * FROM tb_member WHERE id = '".$row['id_member']."' ";
	$stmt_data =  mysql_query($sql_data);
	$row_data = mysql_fetch_array($stmt_data);
	
	$sql_1 = "SELECT * FROM provinces WHERE PROVINCE_ID = '".$row_data['provinces']."' ";
	$result_1 = mysql_query($sql_1);
	$row_1 = mysql_fetch_array($result_1);
	$province_name = $row_1['PROVINCE_NAME'];

	$sql_2 = "SELECT * FROM amphures WHERE AMPHUR_ID =  '".$row_data['amphures']."'  ";
	$result_2 = mysql_query($sql_2);
	$row_2 = mysql_fetch_array($result_2);
	$amphur_name = $row_2['AMPHUR_NAME'];

	$sql_3 = "SELECT * FROM districts WHERE DISTRICT_CODE =  '".$row_data['districts']."'  ";
	$result_3 = mysql_query($sql_3);
	$row_3 = mysql_fetch_array($result_3);
	$district_name = $row_3['DISTRICT_NAME'];
	
	$text_add =  $row_data['address'];
	$text_add2 =  'แขวง/ตำบล '.$district_name.'เขต/อำเภอ '.$amphur_name.' '.$province_name.' '.$row_data['zipcode'];
	
			
			if($new_Y>200 or $new_Y == 21)
			{			
				if($new_Y>200)
				{
					$pdf->AddPage();
					$new_Y=21;
				}
				
				// header
				//$pic = "'".$row['pic']."'";
				$pdf->SetFont('THSarabun','B',20);
				$pdf->Image('../img/logow.jpg',15,10,35,20);
				
				$pdf->SetFont('THSarabun','B',20);
				$pdf->SetY(13);
				$pdf->SetX(55);
				$pdf->Cell(100,0,iconv('UTF-8','TIS-620',"CHATA จำหน่ายเครื่องประดับ"),0,0,"L");
				
				$pdf->SetFont('THSarabun','',14);
				$pdf->SetY(20);
				$pdf->SetX(55);
				$pdf->Cell(100,0,iconv('UTF-8','TIS-620',"414 ซอยสีลม 36 ถ.สีลม แขวงสุรยวงศ์ เขตบางรัก กรุงเทพฯ 10500"),0,0,"L");
				$pdf->SetY(27);
				$pdf->SetX(55);
				$pdf->Cell(100,0,iconv('UTF-8','TIS-620',"เบอร์โทรศัพท์ 080-963-1548, 081-493-3899"),0,0,"L");
				
				$pdf->SetY(40);
				//$pdf->SetX(15);
				$pdf->SetFont('THSarabun','B',18);
				$pdf->Cell(0,0,iconv('UTF-8','TIS-620',"ใบส่งสินค้า"),0,0,"C");

				$pdf->SetFont('THSarabun','',14);
				$pdf->SetY(50);
				$pdf->SetX(15);
				$pdf->Cell(100,0,iconv('UTF-8','TIS-620',"ชื่อ-นามสกุล : "),0,0,"L");
				$pdf->SetX(40);
				$pdf->Cell(100,0,iconv('UTF-8','TIS-620',$row_data[full_name]),0,0,"L");
				
				$pdf->SetY(57);
				$pdf->SetX(15);
				$pdf->Cell(100,0,iconv('UTF-8','TIS-620',"เบอร์โทร : "),0,0,"L");
				$pdf->SetX(40);
				$pdf->Cell(100,0,iconv('UTF-8','TIS-620',$row_data[mobile]),0,0,"L");
				
				$pdf->SetY(64);
				$pdf->SetX(15);
				$pdf->Cell(100,0,iconv('UTF-8','TIS-620',"ที่อยู่ : "),0,0,"L");
				$pdf->SetX(40);
				$pdf->Cell(100,0,iconv('UTF-8','TIS-620',$text_add),0,0,"L");
				$pdf->SetY(71);
				$pdf->SetX(40);
				$pdf->Cell(100,0,iconv('UTF-8','TIS-620',$text_add2),0,0,"L");
				
				$pdf->SetY(78);
				$pdf->SetX(15);
				$pdf->Cell(100,0,iconv('UTF-8','TIS-620',"รายละเอียด : "),0,0,"L");
				$pdf->SetX(40);
				$pdf->Cell(100,0,iconv('UTF-8','TIS-620',$row[send_number]),0,0,"L");

				$pdf->SetFont('THSarabun','B',14);
				$pdf->SetY(36);
				$pdf->SetX(156);
				$pdf->Cell(100,0,iconv('UTF-8','TIS-620',"วันที่"),0,0,"L");
				$pdf->SetFont('THSarabun','',14);
				$pdf->SetY(36);
				$pdf->SetX(165);
				$pdf->Cell(100,0,iconv('UTF-8','TIS-620',date('d/m/Y', strtotime($row[date_send]))),0,0,"L");

				$pdf->SetY(127);
				$pdf->SetX(15);
				$pdf->SetFont('THSarabun','',14);
				$pdf->Cell(100,0,iconv('UTF-8','TIS-620','ลงชื่อผู้รับสินค้า .................................................................'),0,0,"L");
				$pdf->SetY(134);
				$pdf->SetX(30);
				$pdf->SetFont('THSarabun','',14);
				$pdf->Cell(100,0,iconv('UTF-8','TIS-620','(........................................................)'),0,0,"L");
				$pdf->SetY(141);
				$pdf->SetX(40);
				$pdf->SetFont('THSarabun','',16);
				$pdf->Cell(100,0,iconv('UTF-8','TIS-620','......./........../......'),0,0,"L");
				
				}
	
	// footer
	$pdf->SetFont('THSarabun','',10);
	$pdf->SetY('207');
	//$pdf->Cell(0,0,iconv( 'UTF-8','TIS-620','รายงาน'),0,0,"R");
	///////////////////////////////	
	$pdf->Output();
?> 
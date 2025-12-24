<? 
session_start();
include 'connectDb.php';
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">    
    <title><?=$_SESSION["title"];?></title>
    
    <!-- Font awesome -->
    <link href="css/font-awesome.css" rel="stylesheet">
    <!-- Bootstrap -->
    <link href="css/bootstrap.css" rel="stylesheet">   
    <!-- SmartMenus jQuery Bootstrap Addon CSS -->
    <link href="css/jquery.smartmenus.bootstrap.css" rel="stylesheet">
    <!-- Product view slider -->
    <link rel="stylesheet" type="text/css" href="css/jquery.simpleLens.css">    
    <!-- slick slider -->
    <link rel="stylesheet" type="text/css" href="css/slick.css">
    <!-- price picker slider -->
    <link rel="stylesheet" type="text/css" href="css/nouislider.css">
    <!-- Theme color -->
    <link id="switcher" href="css/theme-color/dark-red-theme.css" rel="stylesheet">
    

    <!-- Main style sheet -->
    <link href="css/style.css" rel="stylesheet">    

    <!-- Google Font -->
    <link href="css/fontcss.css" rel="stylesheet">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
<script language="javascript">
	function show_table(id) {
		if(id == 0) { 
			document.getElementById("OrderID").style.display = "";
			document.getElementById("fname").style.display = "none";
			document.getElementById("lname").style.display = "none";
		} else if(id == 1) { 
			document.getElementById("OrderID").style.display = "none";
			document.getElementById("fname").style.display = "";
			document.getElementById("lname").style.display = "";
		} 
	}
  </script>
  <script type="text/javascript"> 
            function printTable(tableprint) { 
                var printContents = document.getElementById(tableprint).innerHTML; 
                var originalContents = document.body.innerHTML; 
                document.body.innerHTML = printContents; 
                window.print(); 
                document.body.innerHTML = originalContents; 
            } 
        </script>
        
        <script type="text/javascript">
		function sendIDInvoice(invoice) {
			 var SInvoice = document.getElementById(invoice).innerHTML; 
			 
			 
			function getUrlVars() {
    var vars = {};
    var parts = window.location.href.replace(/[?&]+([^=&]+)=([^&]*)/gi,function(m,key,value) {
        vars[key] = value;
    });
    return vars;
}
//var IDOrder = {"id":getUrlVars()["OrderID"],"email":document.getElementById('email').value,"Invoice": SInvoice };
var IDOrder = {"id":getUrlVars()["OrderID"],"Invoice": SInvoice };

       $.ajax({
		   type:"post",
		   url:"send_email.php",
		   data:IDOrder,
		   success: function(result){
			   alert(result);
			   }
			
	   });
}
		</script>
        
        
  </head>
  <body>
   
   <!-- wpf loader Two -->
    <div id="wpf-loader-two">          
      <div class="wpf-loader-two-inner">
        <span>Loading</span>
      </div>
    </div> 
    <!-- / wpf loader Two -->       
 <!-- SCROLL TOP BUTTON -->
    <a class="scrollToTop" href="#"><i class="fa fa-chevron-up"></i></a>
  <!-- END SCROLL TOP BUTTON -->


  <!-- Start header section -->
  <? include 'top_menu.php'; ?>
  <!-- / header section -->
  <!-- menu -->
  <? include 'bar_menu.php'; ?>
  <!-- / menu -->  
 

 <!-- Cart view section -->
 <section id="cart-view">
   <div class="container">
     <div class="row">
       <div class="col-md-12">
         <div class="cart-view-area">
           <div class="cart-view-table">
			<h2>ตรวจสอบสถานะสินค้า</h2>
             <form action="<?=$_SERVER['SCRIPT_NAME'];?>" class="form-inline">
             		
               <div class="table-responsive">
               		<div class="col-md-12">
                	  <div class="form-group">
                          <label>ค้นหาจาก</label>
                          <select class="form-control" name="search_type" onChange="show_table(this.value);">
                            <option value="0">เลขที่ใบสั่งซื้อ</option>
                            <option value="1">ชื่อ-นามสกุล</option>
                          </select>
                      </div>
                   	  <div class="form-group">
                          <input type="text" class="form-control" placeholder="เลขที่ใบสั่งซื้อ" name="OrderID" id="OrderID" value="<?=$_GET["OrderID"];?>" width="50">
                          <input type="text" class="form-control" placeholder="ชื่อ" name="fname" id="fname" value="<?=$_GET["fname"];?>" width="50" style="display:none;">
                          <input type="text" class="form-control" placeholder="นามสกุล" name="lname" id="lname" value="<?=$_GET["lname"];?>" width="50" style="display:none;">
                      </div>
                      <div class="form-group">
                          <button class="btn btn-default btn-primary" type="submit">ค้นหา</button>
                      </div>
                   </div>
                   <br><br><br><br>
                   <?
				   		if($_GET[can] == 'cancel' && $_GET["fname"] == ''){
                              $sq = "UPDATE tb_orders SET status_pay = 'C' WHERE OrderID = '".$_GET[OrderID]."'";
                              $r = mysql_query($sq);
                          }
						  
						  if($_GET["search_type"] == 0 ){
							$search = " AND tb_orders.OrderID = '".$_GET["OrderID"]."' ";
						  }else if($_GET["search_type"] == 1){
							$search = " AND tb_member.fname = '".$_GET["fname"]."' AND tb_member.lname = '".$_GET["lname"]."' ";
						  }
                          
                          $sumtotal = 0;
						  $sumqty =0;
                          $sql_order = "SELECT * FROM tb_orders
						  	inner join tb_member on (tb_member.id = tb_orders.id_member)
						  	WHERE tb_orders.id != '' $search GROUP by tb_orders.OrderID  ";
                          $st_order = mysql_query($sql_order);
						  $numrow = mysql_num_rows($st_order);
						 // echo $numrow;
						  if($numrow != ''){
				   ?>
                   
                  <table class="table table-striped table-bordered table-hover">
                      <thead>
                          <tr>
                              <th class="center" style="width:10%;">เลขที่สั่งซื้อ</th>
                              <th class="center" style="width:25%;">ชื่อ-นามสกุล</th>
                              <th class="center" style="width:10%;">วันที่สั่งซื้อ</th>
                              <!--<th class="center" style="width:10%;">จำนวนรายการ</th>
                              <th class="center" style="width:10%;">จำนวนสินค้า</th>-->
                              <th class="center" style="width:10%;">ราคารวม</th>
                              <th class="center" style="width:10%;">สถานะสินค้า</th>
                              <th class="center" style="width:10%;">หมายเหตุ</th>
                          </tr>
                      </thead>

                      <tbody>
                          <? 
						  	  $num=1;
                              while($row_order = mysql_fetch_array($st_order)){ 
                              
                              $sql_product = "SELECT id,name_product FROM  product_detail WHERE id = '".$row_order[id_product]."' ";
                              $st_product = mysql_query($sql_product);
                              $row_product = mysql_fetch_array($st_product);
                              
							  $sql_sumorder = "SELECT * FROM tb_orders where OrderID = '$row_order[OrderID]'  ";
                              $st_sumorder = mysql_query($sql_sumorder);
							  $rownum = mysql_num_rows($st_sumorder);
                              while($row_sumorder = mysql_fetch_array($st_sumorder)){
                              	$sumtotal += $row_sumorder[price];
								$sumqty += $row_sumorder[Qty];
								if($row_sumorder[send_product] == 1 && $sumtotal < 1000){
									$sumtotal = $sumtotal+50;
								}
							  }
							  
                              $sql_invoice = "SELECT * FROM tb_invoice where id_order = '$row_order[OrderID]'  ";
                              $st_invoice = mysql_query($sql_invoice);
                              $row_invoice = mysql_fetch_array($st_invoice);
							  
							  $sql_send = "SELECT * FROM send_order where id_invoice = '$row_invoice[id_invoice]'  ";
                              $st_send = mysql_query($sql_send);
                              $row_send = mysql_fetch_array($st_send);
                      ?>

                          <tr>
                              <td class="center"><!--<a href="admin/invoice.php?OrderID=<?=base64_encode($row_order[OrderID]);?>"><font color="#0033CC"><?=$row_order[OrderID];?></font></a>-->
                              <button OnClick="printTable('print_table');" class="btn btn-primary btn-sm"><i class="glyphicon glyphicon-print"></i> พิมพ์ใบสั่งซื้อ <?=$row_order[OrderID];?></button>
							  <br>
							<br>
							  
							  
							  
							   <button OnClick=  "sendIDInvoice('print_table');" class="btn btn-primary btn-sm"><i class="glyphicon glyphicon-envelope"></i> ส่งใบสั่งซื้อเข้าอีเมลล์ </button>
							  </td>
                              <td style="text-align:left;"><?=$row_order[fname];?> <?=$row_order[lname];?></td>
                              <td class="center"><?=date('d/m', strtotime($row_order[OrderDate]));?>/<?=date('Y', strtotime($row_order[OrderDate]))+543; ?></td>
                              </td>
                              
                            
							  <!--<td style="text-align:center;"><?=$rownum;?></td>
                              <td style="text-align:center;"><?=$sumqty;?></td>-->
                              <td style="text-align:right;"><?=number_format($sumtotal,2);?></td>

                              <td style="text-align:center;">
                              <?
                                  if($row_order[status_pay] == 'W'){
                                      $status_pay = 'รอการชำระเงิน';
                              ?>
                                  <span class="label label-warning arrowed-in"><?=$status_pay;?></span>
                              <?
                                  }else if($row_order[status_pay] == 'C'){
                                      $status_pay = 'ยกเลิกสินค้า';
                              ?>
                                  <span class="label label-danger arrowed-in"><?=$status_pay;?></span>
                              <?
                                  }else if($row_order[status_pay] == 'S'){
                                      $status_pay = 'รอตรวจสอบยอดชำระ';
                              ?>
                                  <span class="label label-warning arrowed-in"><?=$status_pay;?></span>
                              <?  }else if($row_invoice[status_send] == ''){
                                      $status_pay = 'กำลังจัดเตรียมสินค้า';
                              ?>
                                  <span class="label label-warning arrowed-in"><?=$status_pay;?></span>
                              <?
                                  }else{
                                      $status_pay = 'จัดส่งสินค้าเรียบร้อย';
                              ?>
                                  <span class="label label-info arrowed-in"><?=$status_pay;?></span>
                                  <br><br><?=$row_send[send_number];?>
                                  
                              <?
                                  }
                              ?>
                              </td>
                              <td style="text-align:center;">
                                  <?
                                  if($row_order[status_pay] == 'W'){
                                  ?>
                                      <!--<a href="form_add_invoice.php?OrderID=<?=$row_order[OrderID];?>">
                                      <button type="button" class="btn btn-xs btn-success">
                                          <i class="ace-icon glyphicon glyphicon-ok bigger-110"></i>
                                          ยืนยันการชำระเงิน
                                      </button>
                                      </a>-->
                                      <a href="JavaScript:if(confirm('ยืนยันการยกเลิกการสั่งซื้อ?')==true){window.location='<?=$_SERVER["PHP_SELF"];?>?can=cancel&OrderID=<?=$_GET["OrderID"];?>';}">
                                      <button type="button" class="btn btn-xs btn-danger">
                                          <i class="ace-icon glyphicon glyphicon-remove bigger-110"></i>
                                          ยกเลิกการสั่งซื้อ
                                      </button>
                                      </a>
                                   <? 
                                      }else if($row_order[status_pay] == 'C'){ 
                                  ?>
                                      <span class="label label-danger arrowed-in"><?=$status_pay;?></span>
                                  <?
                                      }else if($row_order[status_pay] == 'S'){
                                  ?>
                                      <a href="<?=$row_invoice[file_invoice];?>" target="_blank"><img src="admin/<?=$row_invoice[file_invoice];?>" width="200"></a><br><br>
                                      <!--<a href="edit_invoice.php?id_invoice=<?=$row_invoice[id_invoice];?>">
                                      <button class="btn btn-xs btn-warning">
                                          <i class="ace-icon glyphicon glyphicon-pencil bigger-110"></i>
                                          แก้ไขการชำระ
                                      </button>
                                      </a> -->
                                  <?  }else if($row_order[status_pay] == 'Y'){
                                  ?>
                                      <a href="<?=$row_invoice[file_invoice];?>" target="_blank"><img src="admin/<?=$row_invoice[file_invoice];?>" width="200"></a> 
                                  <? } ?>
                              </td>

                          </tr>
                          
                         
                           
               
                
                
                           
                         
                  
                         
                          <? $num++; } ?>
                  </tbody>
                  
              </table>
             
              <? }else{ ?>
              		<? if($_GET["search_type"] != ''){ ?>
              			<div align="center"><h3>-- ไม่มีรายการสั่งซื้อ --</h3></div>
                    <? } ?>
              <? } ?>
                </div>
             </form>
			
            
            <div id="print_table" style="display:none;">

					<div class="page-content">
						<div class="row">
							<div class="col-xs-12">
								<!-- PAGE CONTENT BEGINS -->
								<div class="space-6"></div>
                                <?
									$sql_order = "SELECT * FROM tb_orders inner join tb_member on (tb_member.id = tb_orders.id_member)
						  	WHERE tb_orders.id != '' $search GROUP by tb_orders.OrderID  ";
									$st_order = mysql_query($sql_order);
									$row_order = mysql_fetch_assoc($st_order);
														
									$sql_member = "SELECT * FROM tb_member WHERE id = '".$row_order[id_member]."' ";
									$st_member = mysql_query($sql_member);
									$row_member = mysql_fetch_array($st_member);
								?>

								<div class="row">
									<div class="col-sm-10 col-sm-offset-1">
										<div class="widget-box transparent">
											<div class="widget-header widget-header-large">
                                            	
												<h3 class="widget-title grey lighter">
													<!--<a href="#"><i class="ace-icon fa fa-print"></i></a>-->
                                                    <img src="img/logow.jpg" width="150">
                                                        
												</h3>
												<div align="center"><h3>ใบสั่งซื้อสินค้า</h3></div>
												<div class="widget-toolbar no-border invoice-info">
													<br>
                                                    
												</div>
											</div>
                                            <div align="right">
                                                            <span class="invoice-info-label">วันที่ทำการสั่งซื้อ:</span>
													<span class="red"><?=date('d/m', strtotime($row_order[OrderDate]));?>/<?=date('Y', strtotime($row_order[OrderDate]))+543; ?></span><br>
                                                            เลขที่ใบสั่งซื้อ : <?=$row_order[OrderID];?>
                                                        </div>

											<div class="widget-body">
												<div class="widget-main padding-24">
													<div class="row">
														<div class="col-sm-8">

															<div>
																<ul class="list-unstyled spaced">
																	<li>
																		ชื่อลูกค้า : <?=$row_member[fname].' '.$row_member[lname];?>
																	</li>

																	<li>
																		
                                                                        <?
																			$sql_1 = "SELECT * FROM provinces WHERE PROVINCE_ID = '".$row_member['provinces']."' ";
																			$result_1 = mysql_query($sql_1);
																			$row_1 = mysql_fetch_array($result_1);
																			$province_name = $row_1['PROVINCE_NAME'];
																		
																			$sql_2 = "SELECT * FROM amphures WHERE AMPHUR_ID =  '".$row_member['amphures']."'  ";
																			$result_2 = mysql_query($sql_2);
																			$row_2 = mysql_fetch_array($result_2);
																			$amphur_name = $row_2['AMPHUR_NAME'];
																		
																			$sql_3 = "SELECT * FROM districts WHERE DISTRICT_CODE =  '".$row_member['districts']."'  ";
																			$result_3 = mysql_query($sql_3);
																			$row_3 = mysql_fetch_array($result_3);
																			$district_name = $row_3['DISTRICT_NAME'];
																			
																			echo 'ที่อยู่ : '.$row_member[address].' ต.'.$district_name.' อ.'.$amphur_name.' จ.'.$province_name.' '.$row_member['zipcode'];
																		?>
																	</li>

																</ul>
															</div>
														</div><!-- /.col -->

														<div class="col-sm-4">
															<div>
																<ul class="list-unstyled  spaced">
																	<li>
																		เบอร์มือถือ : <?=$row_member[mobile];?>
																	</li>
																</ul>
															</div>
														</div><!-- /.col -->
													</div><!-- /.row --><br>

													<div class="space"></div>

													<div>
														<table class="table table-bordered">
															<thead>
																<tr>
																	<td style="text-align:center;">ลำดับ</td>
																	<td style="text-align:center;">รายการสินค้า</td>
                                                                    <td style="text-align:center;">จำนวนสินค้า:ชิ้น</td>
                                                                    <td style="text-align:center;">ราคา:หน่วย</td>
																	<td style="text-align:center;">ราคารวม</td>
																</tr>
															</thead>

															<tbody>
                                                            <?
																$num=1;
																$sumtotal = 0;
																$total = 0 ;
																$sumdisk=0;
																$sumram=0;
																$qty=0;
																$sql_order_list = "SELECT * FROM tb_orders 
																	inner join tb_member on (tb_member.id = tb_orders.id_member)
						  											WHERE tb_orders.id != '' $search  ";
																$st_order_list = mysql_query($sql_order_list);
																$numrow_show = mysql_num_rows($st_order_list);
																while($row_order_list = mysql_fetch_array($st_order_list)){
																	if($row_order_list[pro_main] == 'SP'){
																		$tb = 'product_detail';
																	}else{
																		$tb = 'product_detail_pc';
																	}
																	$sql_product = "SELECT id,name_product FROM  $tb WHERE id = '".$row_order_list[id_product]."' ";
																	$st_product = mysql_query($sql_product);
																	$row_product = mysql_fetch_array($st_product);
																	
																	$sumtotal = $row_order_list[price];
																	if($row_order_list[send_product] == 1){
																		$total = $total+$sumtotal;
																		if($total < 1000){
																			$net = $total+50;
																		}else{
																			$net = $total;
																		}
																	}else{
																		$total = $total+$sumtotal;
																		$net = $total;
																	}
																	
																	$Qtytotal = $sumtotal/$row_order_list[Qty];
																	$send_product = $row_order_list[send_product];
																	$qty += $row_order_list[Qty];
															?>
																<tr>
																	<td style="text-align:center;"><?=$num ;?></td>
                                                                    <td>
																		<?=$row_product[name_product];?><br>
                                                                        <?
																			if($row_order_list["ram"] == 1){
																				echo '+ Ram 4G<br>';
																			}else if($row_order_list["ram"] == 2){
																				echo '+ Ram 8G<br>';
																			}else if($row_order_list["ram"] == 3){
																				echo '+ Ram 16G<br>';
																			}else if($row_order_list["ram"] == 4){
																				echo '+ Ram 32G<br>';
																			}
																			
																		?>
																		<?	
																			
																			if($row_order_list["disk"] == 1){
																				echo '+ Harddisk 500GB<br>';
																			}else if($row_order_list["disk"] == 2){
																				echo '+ Harddisk 1TB<br>';
																			}else if($row_order_list["disk"] == 3){
																				echo '+ Harddisk 2TB<br>';
																			}else if($row_order_list["disk"] == 4){
																				echo '+ Harddisk 3TB<br>';
																			}
																			
																				
																		?>
                                                                    </td>
                                                                    <td style="text-align:center;"><?=$row_order_list[Qty];?></td>
                                                                    <td style="text-align:right;"><?=number_format($Qtytotal,2);?></td>

																	<td style="text-align:right;"><div align="right"><?=number_format($sumtotal,2);?></div></td>
																</tr>
                                                             <?
																$num++; }
															 ?>
                                                             	<? if($send_product == 1 && $total < 1000){ ?>
                                                                <tr>
                                                                    <td colspan="4" style="text-align:right;">ค่าขนส่ง</td>
																	<td style="text-align:right;"><div align="right"><?=number_format(50,2);?></div></td>
																</tr>
                                                                <? } ?>
                                                                <tr>
                                                                	<td colspan="3" style="text-align:center;" bgcolor="#E2E2E2">
                                                                    <?PHP
												 
																	class hk_baht{
																		public $result;
																		public function __construct( $num ){
																			$this->result=$this->toBaht( $num , true );
																		}
																		public function toBaht($number ){
																			if( !preg_match( '/^[0-9]+(?:\.[0-9]{2}){0,1}$/' , $number=str_replace(',', '', $number) )){
																				return 'This is not currency format';
																				
																		}
																		$num = explode(".", $number);
																		$convert = $this->cv( $num[0]) . 'บาท' . ( $st = $this->cv( $num[1]) ) . ($st>''? 'สตางค์' : '');
																		return $convert;
																		}
																		private function cv( $num ){
																			$th_num = array('', array('หนึ่ง', 'เอ็ด'), array('สอง', 'ยี่'),'สาม','สี่','ห้า','หก','เจ็ด','แปด','เก้า','สิบ');
																		$th_digit = array('','สิบ','ร้อย','พัน','หมื่น','แสน','ล้าน');
																		$ln=strlen($num);
																		$t='';
																		for($i=$ln; $i>0;$i--){
																			$x=$i-1;
																			$n = substr($num, $ln-$i,1);
																			$digit=$x % 6;
																		if($n!=0){
																		if( $n==1 ){ $t .= $digit==1? '' : $th_num[1][$digit==0? 1 : 0]; }
																		elseif( $n==2 ){  $t .= $th_num[2][$digit==1? 1 : 0]; }
																		else{ $t .= $th_num[$n]; }
																		$t .= $th_digit[($digit==0 && $x>0 ? 6 : $digit )];
																	}else{
																		$t .= $th_digit[ $digit==0 && $x>0 ? 6 : 0 ];
																	}
																	
																		}
																	return $t;
																		}
																		
																	}
																	## วิธีใช้งาน
																	
																	$a=number_format($net,2);
																	
																	$x = new hk_baht( $y );
																	echo '(';
																	echo  $x->toBaht( $a );
																	echo 'ถ้วน';
																	echo ')';
																	?>
                                                                    
                                                                    </td>
                                                                    <td style="text-align:right;">ราคาสุทธิ (รวม VAT) : </td>
																	<td style="text-align:right;"><div align="right"><?=number_format($net,2);?></div></td>
																</tr>
                                                                <tr>
                                                                    <td colspan="5">
                                                                    จำนวนรายการที่สั่งซื้อ <?=$numrow_show;?> รายการ<br>
                                                                    จำนวนสินค้า <?=$qty;?> ชิ้น
                                                                    </td>
																</tr>
															</tbody>
														</table>
													</div>

													<div class="hr hr8 hr-double hr-dotted"></div>

																											
                                                        <div class="row">
														<!--<div class="col-sm-6 pull-right">
															<h4 class="pull-right">
																ราคาสุทธิ (รวม VAT) : 
																<span class="red"><?=number_format($net,2);?> บาท<br>
                                                                
                                                 
                                                                </span>
															</h4>
														</div>-->
													</div>

													<div class="space-6"></div>
                                                    
													<div class="well">
															โอนเงินมาที่บัญชี บริษัท เพลิน คอมพิวเตอร์ จำกัด<br><br>
                                                        		<img src="img/logo_kbank.png" width="25"> ธนาคารกสิกรไทย 	หมายเลขบัญชี 001-2-34567-8<br>
                                                                <img src="img/bbl.png" width="25"> ธนาคารกรุงเทพ  	หมายเลขบัญชี 987-6-54321-0<br>
                                                                <img src="img/SCB.png" width="25"> ธนาคารไทยพาณิชย์	 หมายเลขบัญชี 112-3-45678-9<br><br>
                                                                <div align="center">
                                                                <? $pay_date = date('Y-m-d',strtotime("+3 day",strtotime($row_order[OrderDate]))); ?>
                                                                <? if($send_product == 1){ ?>
                                                                 
                                                                --- สินค้าจะถูกจัดส่งหลังการชำระเงิน ---<br>
                                                                <div style="font-size:12px">*<u>หมายเหตุ</u> กรุณาชำระเงินหลังจากสั่งซื้อภายในวันที่ <?=date('d/m/Y', strtotime($pay_date));?> หากไม่ชำระภายในระยะเวลาที่กำหนดการสั่งซื้อจะถูกยกเลิก</div>
                                                                <? }else{ ?>
                                                                กรุณาชำระเงินจำนวน   <?=number_format($total/2,2);?> บาท<br>
<div style="font-size:12px">*<u>หมายเหตุ</u> กรุณาชำระเงินหลังจากสั่งซื้อภายในวันที่ <?=date('d/m/Y', strtotime($pay_date));?> หากไม่ชำระภายในระยะเวลาที่กำหนดการสั่งซื้อจะถูกยกเลิก</div>
																<? } ?>

                                                                </div>
                                                                
                                                                  
													</div>
                                                   
                                                    
                                                    <div class="col-sm-6 pull-right">
															<h5 class="pull-right aa-footer-bottom">
																หากมีข้อสงสัยหรือสอบถามติดต่อเบอร์ : 089-4498900 คุณ เพลิน</h5>
                                                                
                                                                </div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<!-- PAGE CONTENT ENDS -->
							</div><!-- /.col -->
						</div><!-- /.row -->
					</div><!-- /.page-content -->
                    </div>
            
            
            
            
            
           </div>
         </div>
       </div>
     </div>
   </div>
 </section>
 <!-- / Cart view section -->



  <!-- footer -->  
  <? include 'footer.php'; ?>
  <!-- / footer -->
  <!-- Login Modal -->  
  <div class="modal fade" id="login-modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">                      
        <div class="modal-body">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
          <h4>Login or Register</h4>
          <form class="aa-login-form" action="">
            <label for="">Username or Email address<span>*</span></label>
            <input type="text" placeholder="Username or email">
            <label for="">Password<span>*</span></label>
            <input type="password" placeholder="Password">
            <button class="aa-browse-btn" type="submit">Login</button>
            <label for="rememberme" class="rememberme"><input type="checkbox" id="rememberme"> Remember me </label>
            <p class="aa-lost-password"><a href="#">Lost your password?</a></p>
            <div class="aa-register-now">
              Don't have an account?<a href="account.html">Register now!</a>
            </div>
          </form>
        </div>                        
      </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
  </div>

<div id="editor"></div>
    
	<!-- jQuery library -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
	<!-- Include all compiled plugins (below), or include individual files as needed -->
	<script src="js/bootstrap.js"></script>  
	<!-- SmartMenus jQuery plugin -->
	<script type="text/javascript" src="js/jquery.smartmenus.js"></script>
	<!-- SmartMenus jQuery Bootstrap Addon -->
	<script type="text/javascript" src="js/jquery.smartmenus.bootstrap.js"></script>  
	<!-- Product view slider -->
	<script type="text/javascript" src="js/jquery.simpleGallery.js"></script>
	<script type="text/javascript" src="js/jquery.simpleLens.js"></script>
	<!-- slick slider -->
	<script type="text/javascript" src="js/slick.js"></script>
	<!-- Price picker slider -->
	<script type="text/javascript" src="js/nouislider.js"></script>
	
	<!-- Custom js -->
	<script src="js/custom.js"></script> 

  </body>
</html>
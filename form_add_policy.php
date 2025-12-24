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
			document.getElementById("policy_id").style.display = "";
			document.getElementById("full_name").style.display = "none";
		} else if(id == 1) { 
			document.getElementById("policy_id").style.display = "none";
			document.getElementById("full_name").style.display = "";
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
			<h2>ตรวจสอบสถานะการเคลมสินค้า <div align="right"><a href="form_policy.php" class="btn btn-info"><i class="fa fa-cogs"></i> ตรวจสอบอายุการรับประกัน</a></div></h2>
             <form action="<?=$_SERVER['SCRIPT_NAME'];?>" class="form-inline">
             		
               <div class="table-responsive">
               		<div class="col-md-12">
                	  <div class="form-group">
                          <label>ค้นหาจาก</label>
                          <select class="form-control" name="search_type" onChange="show_table(this.value);">
                            <option value="0">เลขที่ใบเคลมสินค้า</option>
                            <option value="1">ชื่อ-นามสกุล</option>
                          </select>
                      </div>
                   	  <div class="form-group">
                          <input type="text" class="form-control" placeholder="เลขที่ใบเคลมสินค้า" name="policy_id" id="policy_id" value="<?=$_GET["policy_id"];?>" width="50">
                          <input type="text" class="form-control" placeholder="ชื่อ-นามสกุล" name="full_name" id="full_name" value="<?=$_GET["full_name"];?>" width="100" style="display:none;">
                      </div>
                      <div class="form-group">
                          <button class="btn btn-default btn-primary" type="submit">ค้นหา</button>
                      </div>
                   </div>
                   <br><br><br><br>
                   <?
				   		  if($_GET["Action"] == "Del")
						  {
							  $strSQL = "update policy set policy.policy_status = 'C' WHERE policy.policy_id = '".$_GET["policy_id"]."' ";
							  $stmt = mysql_query($strSQL);
						  }
						  
						  if($_GET["search_type"] == 0 ){
							$search = " AND policy.policy_id = '".$_GET["policy_id"]."' ";
						  }else if($_GET["search_type"] == 1){
							$search = " AND tb_member.fname LIKE '%".$_GET["fname"]."%' ";
						  }
                          
                          $sql_policy = "SELECT * FROM policy 
						  	inner join tb_orders on tb_orders.id = policy.order_id
							inner join tb_invoice on tb_invoice.id_order = tb_orders.OrderID
							inner join tb_member on tb_member.id = tb_orders.id_member
						  	WHERE policy_id != '' $search group by policy_id";
                          $st_policy = mysql_query($sql_policy);
						  $numrow = mysql_num_rows($st_policy);
						 // echo $numrow;
						  if($numrow != ''){
				   ?>
                   
                  <table class="table table-striped table-bordered table-hover">
                      <thead>
                          <tr>
                              <th class="center" style="width:10%;">เลขที่ใบเคลมสินค้า</th>
                              <th class="center" style="width:10%;">วันที่ส่งเคลม</th>
                              <th class="center" style="width:15%;">ชื่อ-นามสกุล</th>
                              <th class="center" style="width:35%;">รายการสินค้า</th>
                              <th class="center" style="width:10%;">สถานะสินค้า</th>
                              <th class="center" style="width:15%;"></th>
                          </tr>
                      </thead>

                      <tbody>
                          <? 
						  	  $num=1;
                              while($row_policy = mysql_fetch_array($st_policy)){ 
                      ?>

                          <tr>
                              <td class="center"><!--<a href="admin/invoice.php?OrderID=<?=base64_encode($row_order[OrderID]);?>"><font color="#0033CC"><?=$row_policy[policy_id];?></font></a>-->
                              <a href="pdf_print_policy.php?policy_id=<?=$row_policy[policy_id];?>" target="_blank">
                              <button type="button" class="btn btn-primary btn-sm"><i class="glyphicon glyphicon-print"></i> พิมพ์ใบส่งเคลม <?=$row_policy[policy_id];?></button></a>
                              </td>
                              <td class="center"><?=date('d/m', strtotime($row_policy[policy_date]));?>/<?=date('Y', strtotime($row_policy[policy_date]))+543; ?></td>
                              <td style="text-align:left;"><?=$row_policy[fname];?> <?=$row_policy[lname];?></td>
                              </td>

                              <td style="text-align:left;">
							  <?
							  	$sql_ser = "SELECT * FROM policy 
									inner join tb_orders on tb_orders.id = policy.order_id
									WHERE policy.policy_id = '".$row_policy['policy_id']."' and policy.policy_status != 'C' ";
								$stmt_ser =  mysql_query($sql_ser);
								while($row_ser = mysql_fetch_array($stmt_ser)){
									if($row_ser[pro_main] == 'SP'){
											$tb = 'product_detail';
										}else{
											$tb = 'product_detail_pc';
										}
									$sql_product = "SELECT * FROM  $tb WHERE id = '".$row_ser[id_product]."' ";
									$st_product = mysql_query($sql_product);
									$row_product = mysql_fetch_array($st_product);
									echo $row_product[name_product].'<br>';
								}
							  ?>
                              
                              </td>

                              <td style="text-align:center;">
								  <?
                                      if($row_policy[policy_status] == ''){
                                  ?>
                                      <span class="label label-default arrowed-in">ส่งเคลม</span>
                                  <?  }else if($row_policy[policy_status] == 'R'){ ?>
                                      <span class="label label-warning arrowed-in">กำลังเคลมสินค้า</span>
                                  <? 	}else if($row_policy[policy_status] == 'Y'){ ?>
                                      <span class="label label-info arrowed-in">ส่งคืนสินค้าแล้ว</span>
                                  <? 	} ?>
                              </td>
                              <td style="text-align:center;">
                                  <?
									  if($row_policy[policy_status] == ''){
								  ?>
                                
								  <a href="edit_policy.php?policy_id=<?=$row_policy[policy_id];?>&id_invoice=<?=$row_policy[id_invoice];?>">
								  <button type="button" class="btn btn-xs btn-warning">
									  <i class="ace-icon fa fa-pencil-square-o bigger-110"></i>
									  แก้ไข
								  </button>
								  </a>
								  <a href="JavaScript:if(confirm('คุณต้องการลบรายการส่งเคลม ?')==true){window.location='<?=$_SERVER["PHP_SELF"];?>?Action=Del&policy_id=<?=$row_policy["policy_id"];?>';}" class="btn btn-danger btn-xs"><i class="glyphicon glyphicon-trash"></i> ลบ</a>
								  <?  }else{ ?>
								  -
								  <? 	} ?>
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
			
            <p>
            <div align="center"><h3>เงื่อนไขการรับประกันสินค้า</h3></div><br>
            <h4>สินค้าชำรุดภายใน 7 วัน นับจากวันที่ซื้อ</h4>
สินค้าที่ลูกค้าซื้อไปแล้วพบว่าพบปัญหาที่เกิดจากการใช้งานปกติ ภายใน 7 วัน (นับจากวันที่ซื้อสินค้า) โดยที่สภาพสินค้าใหม่ไม่มีร่องรอย รวมถึง อยู่ในเงื่อนไขการรับประกัน สินค้าตามผู้ผลิตได้ ระบุไว้ ในบัตรรับประกัน ฯลฯ ซึ่งทางบริษัทยินดีเปลี่ยนตัวใหม่ / คืนเงินให้ทันที (ตามเงื่อนไขของสินค้าฯ) โดยที่ลูกค้าต้องนำ สินค้า พร้อมอุปกรณ์เสริม (Accessories) ครบตามที่ซื้อออกไป เช่น กล่อง โฟม ถุง คู่มือ แผ่นไดร์เวอร์ สายไฟ และ adaptor รวมถึงของแถมต่างๆ เป็นต้น พร้อมทั้งแนบใบกำกับภาษีที่ทางบริษัทออก ให้มาด้วยทุกครั้ง โดยสินค้าที่สามารถเคลมภายใน 7 วัน (ไม่รวมระยะเวลาขนส่ง) เป็นสินค้าประเภท Notebook, Tablet, DIY, Smartphone, Network, IT Accessories, Hard disk Drive, สินค้าประเภท CCTV, Printer และ Memory card เป็นต้น
<br>
<h4>บริษัท ไม่รับเปลี่ยนหรือคืนเงิน ที่สินค้ามีสภาพผิดปกติ ดังต่อไปนี้</h4>
<ol>
  <li>มีสภาพผิดปกติ ได้แก่ ไหม้, แตก, หัก, บิ่น, งอ, ยุบ, เบี้ยว, ร้าว, ทะลุ หรือ มีรอยขูดถลอก เป็นต้น</li>
  <li>มีสภาพที่เกิดจากการเก็บรักษาที่ไม่ถูกต้อง เช่น รอยคราบสนิม, คราบอ๊อกไซด์, คราบน้ำ เป็นต้น</li>
  <li>สินค้าเสียหายเนื่องจากปัจจัยภายนอก เช่น ไฟตก, ไฟเกิน, ฟ้าผ่า เป็นต้น</li>
  <li>การใช้สินค้าผิดวิธี มีการแก้ไขก่อนได้รับอนุญาต เกิดอุบัติเหตุกับตัวสินค้า มีร่องรอยการเปิดแกะ หรือร่องรอยการซ่อมที่ไม่ได้รับการแต่งตั้งจากแบรนด์</li>
  <li>ทางบริษัทฯ ไม่ให้การรับประกันสินค้าที่มีรอยปากกาใดๆ เขียนลงบนตัวสินค้า และไม่สามารถลบออกโดยไม่ส่งผลต่อสาระสำคัญบนตัวสติ๊กเกอร์ หรือสินค้า</li>
  <li>ความเสียหายหรือการสูญเสีย โดยมีสาเหตุจากหีบห่อที่ใช้บรรจุไม่แข็งแรงมั่นคงเพียงพอ หรือไม่เหมาะสมกับสินค้า</li>
  <li>ไม่มีหมายเลขประจำตัวสินค้า (Serial Number) สำหรับสินค้าที่ปกติต้องมี</li>
  <li>ปัญหาที่เกิดขึ้นอันเกี่ยวเนื่องมาจากซอฟต์แวร์ ไวรัส หรือระบบปฏิบัติการ ที่ติดตั้งโดยผู้ซื้อ</li>
  <li>สินค้าที่หมดอายุการรับประกัน หรือสินค้าที่ตรวจไม่พบอาการเสีย จะต้องเสียค่าบริการขั้นต่ำในการตกลงซ่อม หรือไม่ตกลงซ่อม</li>
</ol>
<br>
<h4>สินค้าชำรุดเกิน 7 วัน นับจากวันที่ซื้อ แต่อยู่ในระยะเวลารับประกัน</h4>
    สินค้าที่ลูกค้าซื้อไปแล้วพบว่าพบปัญหาที่เกิดจากการใช้งาน แต่ไม่อยู่ในระยะเวลารับประกัน ภายใน 7 วัน ซึ่งสินค้าเหล่านี้จะเข้าเงื่อนไขการซ่อม ตามเงื่อนไข ประกันสินค้า หลังการขาย ซึ่งระยะเวลาการรับประกันสินค้า ขึ้นอยู่กับประเภทของสินค้าและการรับประกันของแต่ละผู้ผลิตฯ เช่น สินค้ารับประกัน 1 ปี,สินค้ารับประกัน 2 ปี หรือ สินค้า รับประกัน 3 ปี ทั้งนี้สินค้าเหล่านี้จะต้องอยู่ในสภาพที่ไม่แตกหัก หรือเกิดจากการใช้งานผิดประเภท ตามเงื่อนไขของแบรนด์ผู้ผลิตกำหนดไว้ ซึ่งทางบริษัทยินดีดำเนินการ ส่งซ่อม/เปลี่ยนสินค้า (ตามเงื่อนไขของสินค้า แต่ละประเภท แต่ละแบรนด์)
<br> 
<h4>บริษัท จะตรวจสอบสินค้าในประกันที่มีสภาพผิดปกติ เพื่อแจ้งให้ลูกค้าทราบและยอมรับเงื่อนไข สินค้ากลายเป็นสินค้านอกประกัน สำหรับ กรณีดังต่อไปนี้</h4>
<ol>   
    <li>มีสภาพผิดปกติ ได้แก่ ไหม้, แตก, หัก, บิ่น, งอ, ยุบ, เบี้ยว, ร้าว, ทะลุ หรือ มีรอยขูดถลอก เป็นต้น</li>
    <li>มีสภาพที่เกิดจากการเก็บรักษาที่ไม่ถูกต้อง เช่น รอยคราบสนิม, คราบอ๊อกไซด์, คราบน้ำ เป็นต้น</li>
    <li>สินค้าเสียหายเนื่องจากปัจจัยภายนอก เช่น ไฟตก, ไฟเกิน, ฟ้าผ่า เป็นต้น</li>
    <li>การใช้สินค้าผิดวิธี มีการแก้ไขก่อนได้รับอนุญาต เกิดอุบัติเหตุกับตัวสินค้า มีร่องรอยการเปิดแกะ หรือร่องรอยการซ่อมที่ไม่ได้รับการแต่งตั้งจากแบรนด์</li>
    <li>ไม่มีหมายเลขประจำตัวสินค้า (Serial Number) สำหรับสินค้าที่ปกติต้องมี</li>
    <li>สินค้าที่หมดอายุการรับประกัน หรือสินค้าที่ตรวจไม่พบอาการเสีย จะต้องเสียค่าบริการขั้นต่ำในการตกลงซ่อม หรือไม่ตกลงซ่อม</li>
</ol>
<br>
<h4>เงื่อนไขสินค้า EOL (ลูกค้าทั่วไป)</h4>
    
    เงื่อนไขการรับประกันแบบ Limited Life Time คือการรับประกันสินค้า ตลอดอายุการใช้งานหรือจนกว่าจะมีการแจ้งมีการประกาศหยุดผลิต(EOL) อย่างเป็นทางการจาก ผู้ผลิต โดยมีเงื่อนไขรับประกันสินค้าที่เกิดจากความบกพร่องจาก การผลิตหรือชิ้นส่วน ภายใต้เงื่อนไขการใช้งานปกติ ซึ่งจะให้การรับประกันตลอดระยะเวลา และเมื่อมีการ ประกาศหยุดผลิต(EOL) อย่างเป็นทางการจากผู้ผลิต จะให้การรับประกันต่อไปอีก 1 ปี นับจากวันที่ประกาศฯ ทั้งนี้ ลูกค้าสามารถ ตรวจสอบสินค้าที่ประกาศหยุดผลิต (EOL) ได้ตามที่ทางบริษัทฯ ระบุไว้
    </p>
    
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
													หมายเลขคำสั่งซื้อ <?=$row_order[OrderID];?>
												</h3>

												<div class="widget-toolbar no-border invoice-info">
													<br>
                                                    <span class="invoice-info-label">วันที่:</span>
													<span class="red"><?=date('d/m', strtotime($row_order[OrderDate]));?>/<?=date('Y', strtotime($row_order[OrderDate]))+543; ?></span>
												</div>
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
													</div><!-- /.row -->

													<div class="space"></div>

													<div>
														<table class="table table-bordered">
															<thead>
																<tr>
																	<td style="text-align:center;">ลำดับ</td>
																	<td style="text-align:center;">รายการสินค้า</td>
                                                                    <td style="text-align:center;">จำนวน</td>
																	<td style="text-align:center;">ราคารวม</td>
																</tr>
															</thead>

															<tbody>
                                                            <?
																$num=1;
																$sumtotal = 0;
																$total = 0 ;
																$sql_order_list = "SELECT * FROM tb_orders 
																	inner join tb_member on (tb_member.id = tb_orders.id_member)
						  											WHERE tb_orders.id != '' $search  ";
																$st_order_list = mysql_query($sql_order_list);
																while($row_order_list = mysql_fetch_array($st_order_list)){
																	if($row_order_list[pro_main] == 'SP'){
																		$tb = 'product_detail';
																	}else{
																		$tb = 'product_detail_pc';
																	}
																	$sql_product = "SELECT id,name_product FROM  $tb WHERE id = '".$row_order_list[id_product]."' ";
																	$st_product = mysql_query($sql_product);
																	$row_product = mysql_fetch_array($st_product);
																	
																	$sumtotal = $row_order_list[price]*$row_order_list[Qty];
																	$total = $total+$sumtotal;
															?>
																<tr>
																	<td style="text-align:center;"><?=$num ;?></td>
                                                                    <td>
																		<?=$row_product[name_product];?>
                                                                    </td>
                                                                    <td style="text-align:center;"><?=$row_order_list[Qty];?></td>
																	<td><div align="right"><?=number_format($sumtotal,2);?></div></td>
																</tr>
                                                             <?
																$num++; }
															 ?>
															</tbody>
														</table>
													</div>

													<div class="hr hr8 hr-double hr-dotted"></div>

													<div class="row">
														<div class="col-sm-6 pull-right">
															<h4 class="pull-right">
																ราคาสุทธิ (รวม VAT) :
																<span class="red"><?=number_format($total,2);?></span>
															</h4>
														</div>
													</div>

													<div class="space-6"></div>
                                                    
													<!--<div class="well">
														Thank you for choosing Ace Company products.
				We believe you will be satisfied by our policys.
													</div>-->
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
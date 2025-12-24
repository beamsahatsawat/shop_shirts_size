<?
	session_start();
	include "../connectDb.php"; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
		<meta charset="utf-8" />
		<title><?=$_SESSION["title"];?></title>
        

		<meta name="description" content="Static &amp; Dynamic Tables" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />

		<!-- bootstrap & fontawesome -->
		<link rel="stylesheet" href="assets/css/bootstrap.min.css" />
		<link rel="stylesheet" href="assets/font-awesome/4.2.0/css/font-awesome.min.css" />

		<!-- page specific plugin styles -->

		<!-- text fonts -->
		<link rel="stylesheet" href="assets/fonts/fonts.googleapis.com.css" />

		<!-- ace styles -->
		<link rel="stylesheet" href="assets/css/ace.min.css" class="ace-main-stylesheet" id="main-ace-style" />

		<!--[if lte IE 9]>
			<link rel="stylesheet" href="assets/css/ace-part2.min.css" class="ace-main-stylesheet" />
		<![endif]-->

		<!--[if lte IE 9]>
		  <link rel="stylesheet" href="assets/css/ace-ie.min.css" />
		<![endif]-->

		<!-- inline styles related to this page -->

		<!-- ace settings handler -->
		<script src="assets/js/ace-extra.min.js"></script>

		<!-- HTML5shiv and Respond.js for IE8 to support HTML5 elements and media queries -->

		<!--[if lte IE 8]>
		<script src="assets/js/html5shiv.min.js"></script>
		<script src="assets/js/respond.min.js"></script>
		<![endif]-->
<!--<style type="text/css" media="print">
  @page { size: landscape; }
</style>-->
<style>
@media screen {
  div.divFooter {
    display: none;
  }
}
@media print {
  div.divFooter {
    position: fixed;
    bottom: 0;
  }
}
</style>
</head>
<body onLoad="window.print()">

  <div class="main-content">
				<div class="main-content-inner">
                    <table width="100%" border="0">
                      <tr>
                        <td rowspan="3" style="width:20%;"><img src="../img/logow.jpg" width="100"></td>
                        <td><font size="4">ร้านเสื้อผ้าออนไลน์</font></td>
                      </tr>
                    </table>

					<br>
						<!--<div class="page-header">
							<h3>
								รายงานยอดขายประจำวันที่ 
								<small>
									<i class="ace-icon fa fa-angle-double-right"></i>
									<?=date('d/m/Y', strtotime($_GET[start_date]));?> ถึง <?=date('d/m/Y', strtotime($_GET[end_date]));?>
								</small>
							</h3>
						</div>-->
                        

						<div class="row">
							<div class="col-xs-12">
								<!-- PAGE CONTENT BEGINS -->
								<div class="row">
                                		
									<div class="col-xs-12">
										<table class="table table-striped table-bordered">
												<thead>
													<tr>
                                                    	<th class="center">ลำดับ</th>
                                                        <th class="center">เลขที่ใบเสร็จ</th>
                                                        <th class="center">รายการสินค้าที่ขาย</th>
                                                    	<th class="center">จำนวน:ชิ้น</th>
                                                        <th class="center">ราคารวม</th>
													</tr>
												</thead>
                                                <?
													$num=1;
													if($_POST[id_product1] != ''){
														$ss = " and tb_orders.id_product = '$_POST[id_product1]' ";
													}
													if($_POST[id_product] != ''){
														$ss = " and tb_orders.id_product = '$_POST[id_product]' ";
													}
													$sql_invoice = "SELECT * FROM tb_invoice 
														inner join orders on(orders.OrderID = tb_invoice.id_order)
														where orders.status_pay = 'Y' AND tb_invoice.date_invoice BETWEEN '".$_GET[start_date]."' and '".$_GET[end_date]."' $ss ORDER BY  tb_invoice.date_invoice DESC ";
													$st_invoice = mysql_query($sql_invoice);
													$numrow = mysql_num_rows($st_invoice);
													//echo $_POST[id_product];
												?>

												<tbody>
                                                	<? 
														$total=0;
														$qty=0;
														$sum_discount=0;
														while($row_invoice = mysql_fetch_array($st_invoice)){ 
															
														$sum_discount += $row_invoice['discount'];	
														
														$sumtotal = 0;	
														$sumQty = 0;
														$sql_member = "SELECT * FROM tb_member WHERE id = '".$row_invoice[id_member]."' ";
														$st_member = mysql_query($sql_member);
														$row_member = mysql_fetch_array($st_member);
														
														$sql_order = "SELECT * FROM  tb_orders WHERE OrderID = '".$row_invoice[id_order]."' ";
														$st_order = mysql_query($sql_order);
														while($row_order = mysql_fetch_array($st_order)){
															$sumtotal += $row_order[price];
															$sumQty += $row_order[Qty];
														}
															
														$net_total += $sumtotal;
														$net_qty += $sumQty;

														$sql_product = "SELECT * FROM  product_detail_pc WHERE id = '".$row_order[id_product]."' ";
														$st_product = mysql_query($sql_product);
														$row_product = mysql_fetch_array($st_product);
													?>
													<tr>
                                                    	<td class="center"><? echo $num; ?></td>
                                                        <td class="center">IV<? echo $row_invoice["id_invoice"];?></td>
                                                        <td>
                                                        	<?
																$sql_order = "SELECT * FROM  tb_orders WHERE OrderID = '".$row_invoice[id_order]."' ";
																$st_order = mysql_query($sql_order);
																
																while($row_order = mysql_fetch_array($st_order)){
																
																$sql_product = "SELECT * FROM  product_detail_pc WHERE id = '".$row_order[id_product]."' ";
																$st_product = mysql_query($sql_product);
																$row_product = mysql_fetch_array($st_product);
															?>
															<?=$row_product[name_product];?><br>
                                                            <? } ?>
                                                        </td>
                                                    	<td class="center">
                                                        <?
																echo $sumQty;
													    ?>
                                                        </td>
														<td style="text-align:right;">
														<?
																echo number_format($sumtotal);
													    ?>
                                                        </td>

													</tr>
													
                                                    <? $num++; } ?>
                                                    <tr>
													  <td colspan="3" style="text-align:right;"><strong>ยอดขายรวมทั้งหมด <?=$numrow;?> รายการ</strong></td>
                                                      <td style="text-align:center;"><strong><?=number_format($net_qty);?></strong></td>
													  <td style="text-align:right;"><strong><?=number_format($net_total);?></strong></td>
												  </tr>
													
													<tr>
														<td colspan="4" style="text-align: right; color: #FF0004;"><strong>ส่วนลด</strong></td>
														<td style="text-align: right; color: #FF0004;"><?=$sum_discount;?></td>
													</tr>
													<tr>
														<td colspan="4" style="text-align: right;"><strong>รวมทั้งหมด</strong></td>
														<td style="text-align: right;"><strong><?=number_format($net_total-$sum_discount);?></strong></td>
													</tr>
                                                  
											</tbody>
										</table>
                                        <div class="divFooter">
                                       		รายงานยอดขายประจำวันที่ <?=date('d/m/Y', strtotime($_GET[start_date]));?> ถึง <?=date('d/m/Y', strtotime($_GET[end_date]));?>
                                        </div>
									</div><!-- /.span -->
								</div><!-- /.row -->

							</div>
						</div>
					</div><!-- /.page-content -->
				</div>
			</div><!-- /.main-content -->
</body>
</html>
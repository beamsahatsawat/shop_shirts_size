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
                        <td><font size="4">ร้านรองเท้าแฟชั่น Vrgirl Shop </font></td>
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
                                                        <th class="center">ราคาต้นทุนรวม</th>
                                                        <th class="center">ราคาขายรวม</th>
													</tr>
												</thead>
                                                <?
													$num=1;
													if($_GET[id_product1] != ''){
														$ss = " and tb_orders.id_product = '$_GET[id_product1]' ";
													}
													if($_GET[id_product] != ''){
														$ss = " and tb_orders.id_product = '$_GET[id_product]' ";
													}
													$sql_invoice = "SELECT * FROM tb_invoice 
														inner join tb_orders on(tb_orders.OrderID = tb_invoice.id_order)
														where tb_orders.status_pay = 'Y' AND tb_invoice.date_invoice BETWEEN '".$_GET[start_date]."' and '".$_GET[end_date]."' $ss group by tb_orders.OrderID ORDER BY  tb_invoice.date_invoice DESC ";
													$st_invoice = mysql_query($sql_invoice);
													$numrow = mysql_num_rows($st_invoice);
													//echo $_GET[id_product];
												?>

												<tbody>
                                                	<? 
														$total=0;
														$sumtotal=0;
														$qty=0;
														while($row_invoice = mysql_fetch_array($st_invoice)){ 
														
														
														
														$sql_member = "SELECT * FROM tb_member WHERE id = '".$row_invoice[id_member]."' ";
														$st_member = mysql_query($sql_member);
														$row_member = mysql_fetch_array($st_member);
														
														$sql_order = "SELECT * FROM  tb_orders WHERE OrderID = '".$row_invoice[id_order]."' ";
														$st_order = mysql_query($sql_order);
														$row_order = mysql_fetch_array($st_order);

														$sql_product = "SELECT * FROM  product_detail_pc WHERE id = '".$row_order[id_product]."' ";
														$st_product = mysql_query($sql_product);
														$row_product = mysql_fetch_array($st_product);
														
														
															
														$sql_order_qty = "SELECT * FROM  tb_orders WHERE OrderID = '".$row_invoice[id_order]."' ";
														$st_order_qty = mysql_query($sql_order_qty);
														while($row_order_qty = mysql_fetch_array($st_order_qty)){
															$qty += $row_order_qty[Qty];
															$sumtotal = $row_order_qty[price]*$row_order_qty[Qty];
															$total += $sumtotal;
														}
														
													?>
													<tr>
                                                    	<td class="center"><? echo $num; ?></td>
                                                        <td class="center"><? echo $row_invoice["id_invoice"];?></td>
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
																$sql_order2 = "SELECT * FROM  tb_orders WHERE OrderID = '".$row_invoice[id_order]."' ";
																$st_order2 = mysql_query($sql_order2);
																while($row_order2 = mysql_fetch_array($st_order2)){
																	echo $row_order2[Qty].'<br>';
																}
													    ?>
                                                        </td>
                                                        <td style="text-align:right;">
														<?
																$total_net = 0;
																$sql_order_net = "SELECT * FROM  tb_orders WHERE OrderID = '".$row_invoice[id_order]."' ";
																$st_order_net = mysql_query($sql_order_net);
																while($row_order_net = mysql_fetch_array($st_order_net)){
																$sql_product_net = "SELECT * FROM  buy_detail WHERE pro_name = '".$row_order_net[id_product]."' ";
																$st_product_net = mysql_query($sql_product_net);
																$row_product_net = mysql_fetch_array($st_product_net);
																
																	$sumtotal_net = $row_product_net[price]*$row_order_net[Qty];
																	$total_net += $sumtotal_net;
																	echo number_format($sumtotal_net,2).'<br>';
																}
													    ?>
                                                        </td>
														<td style="text-align:right;">
														<?
																$sql_order3 = "SELECT * FROM  tb_orders WHERE OrderID = '".$row_invoice[id_order]."' ";
																$st_order3 = mysql_query($sql_order3);
																while($row_order3 = mysql_fetch_array($st_order3)){
																$sql_product3 = "SELECT * FROM  product_detail_pc WHERE id = '".$row_order3[id_product]."' ";
																$st_product3 = mysql_query($sql_product3);
																$row_product3 = mysql_fetch_array($st_product3);
																
																	$sumtotal3 = $row_order3[price]*$row_order3[Qty];
																	echo number_format($sumtotal3,2).'<br>';
																}
													    ?>
                                                        </td>
                                                        

													</tr>
													
                                                    <? $num++; } ?>
                                                    <tr>
													  <td colspan="4" style="text-align:right;"></td>
                                                      <td style="text-align:right;"><strong><?=number_format($total_net,2);?></strong></td>
													  <td style="text-align:right;"><strong><?=number_format($total,2);?></strong></td>
                                                      
												  </tr>
                                                  <tr>
													  <td colspan="5" style="text-align:right;"><strong>กำไรสุทธิ</strong></td>
                                                      <td style="text-align:right;"><strong><?=number_format($total-$total_net,2);?></strong></td>
												  </tr>
                                                  
											</tbody>
										</table>
                                        <div class="divFooter">
                                       		รายงานกำไร/ขาดทุน ประจำวันที่ <?=date('d/m/Y', strtotime($_GET[start_date]));?> ถึง <?=date('d/m/Y', strtotime($_GET[end_date]));?>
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
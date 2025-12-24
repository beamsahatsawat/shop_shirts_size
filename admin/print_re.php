<?
	session_start();
	include "connectDb.php"; 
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
                                <?
										$sql_buy = "SELECT * FROM  buy 
											inner join buy_detail on buy_detail.buy_id = buy.buy_id
											where buy.buy_status = 'Y' AND buy.buy_date BETWEEN '".$_GET[start_date]."' and '".$_GET[end_date]."' ";
										$st_buy = mysql_query($sql_buy);
									?>
                                		
									<div class="col-xs-12">
										<table class="table table-striped table-bordered ">
												<thead>
													<tr>
                                                    	<th class="center">ลำดับ</th>
                                                        <th class="center">วันที่รับ</th>
                                                        <th class="center">รหัสสินค้า</th>
														<th class="center">ชื่อสินค้า</th>
                                                        <th class="center">ราคาซื้อ:หน่วย</th>
														<th class="center">จำนวน</th>
                                                        <th class="center">รวมยอด</th>
													</tr>
												</thead>
												<tbody>
                                                	<? 
														$num=1;
														$sumtotal=0;
														while($row_buy = mysql_fetch_array($st_buy)){
															
															$total = $row_buy[price]*$row_buy[qty_box];
															$sumtotal = $sumtotal+$total;
															
															$qty_box += $row_buy[qty_box];
															
															$sql_pro = "SELECT * FROM  product_detail_pc where id = '".$row_buy[pro_name]."' ";
															$st_pro = mysql_query($sql_pro);
															$row_pro = mysql_fetch_array($st_pro);
													?>
                                                    	
													<tr>
                                                    	<td class="center"><?=$num;?></td>
                                                        <td class="center"><?=date('d/m/Y', strtotime($row_buy[date_box]));?></td>
														<td class="center"><?=$row_buy[pro_name];?></td>
														<td><?=$row_pro[name_product];?></td>
                                                        <td style="text-align:right;"><?=number_format($row_buy[price]);?></td>
                                                        <td class="center"><?=$row_buy[qty_box];?></td>
                                                        <td style="text-align:right;"><?=number_format($row_buy[price]*$row_buy[qty_box]);?></td>
													</tr>
													
                                                    <? $num++; } ?>
                                                    <tr>
													  <td colspan="5" style="text-align:right;"><strong>ยอดการรับสินค้ารวม</strong></td>
                                                      <td style="text-align:center;"><strong><?=number_format($qty_box);?></strong></td>
													  <td style="text-align:right;"><strong><?=number_format($sumtotal);?></strong></td>
												  </tr>
											</tbody>
										</table>
                                        
                                        <div class="divFooter">
                                       		รายงานการรับสินค้าประจำวันที่ <?=date('d/m/Y', strtotime($_GET[start_date]));?> ถึง <?=date('d/m/Y', strtotime($_GET[end_date]));?>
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
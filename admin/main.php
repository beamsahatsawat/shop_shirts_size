<? 
session_start();
include '../connectDb.php';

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
        <!--<script src="http://static.ak.fbcdn.net/connect.php/js/FB.Loader" type="text/javascript"></script>  
<script src="http://static.ak.fbcdn.net/connect.php/js/FB.Share" type="text/javascript"></script> -->
		<style>
		* {
    font-family:
        -apple-system,
        BlinkMacSystemFont,
        "Segoe UI",
        Roboto,
        Helvetica,
        Arial,
        "Apple Color Emoji",
        "Segoe UI Emoji",
        "Segoe UI Symbol",
        sans-serif;
}

.highcharts-figure,
.highcharts-data-table table {
    min-width: 360px;
    max-width: 800px;
    margin: 1em auto;
}

.highcharts-data-table table {
    font-family: Verdana, sans-serif;
    border-collapse: collapse;
    border: 1px solid var(--highcharts-neutral-color-10, #e6e6e6);
    margin: 10px auto;
    text-align: center;
    width: 100%;
    max-width: 500px;
}

.highcharts-data-table caption {
    padding: 1em 0;
    font-size: 1.2em;
    color: var(--highcharts-neutral-color-60, #666);
}

.highcharts-data-table th {
    font-weight: 600;
    padding: 0.5em;
}

.highcharts-data-table td,
.highcharts-data-table th,
.highcharts-data-table caption {
    padding: 0.5em;
}

.highcharts-data-table thead tr,
.highcharts-data-table tbody tr:nth-child(even) {
    background: var(--highcharts-neutral-color-3, #f7f7f7);
}

.highcharts-description {
    margin: 0.3rem 10px;
}


@media (prefers-color-scheme: dark) {
    body {
        background-color: #141414;
        color: #ffffff;
    }
}
		</style>
	</head>

	<body class="no-skin">
    
    
    
    
		<div id="navbar" class="navbar navbar-default">
			<script type="text/javascript">
				try{ace.settings.check('navbar' , 'fixed')}catch(e){}
			</script>

			<div class="navbar-container" id="navbar-container">
				<button type="button" class="navbar-toggle menu-toggler pull-left" id="menu-toggler" data-target="#sidebar">
					<span class="sr-only">Toggle sidebar</span>

					<span class="icon-bar"></span>

					<span class="icon-bar"></span>

					<span class="icon-bar"></span>
				</button>
			<? include 'top_menu.php'; ?>
		</div>

		<div class="main-container" id="main-container">
			<script type="text/javascript">
				try{ace.settings.check('main-container' , 'fixed')}catch(e){}
			</script>

			<div id="sidebar" class="sidebar                  responsive">
				<script type="text/javascript">
					try{ace.settings.check('sidebar' , 'fixed')}catch(e){}
				</script>

				<? include 'left_menu.php'; ?>
				<div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
					<i class="ace-icon fa fa-angle-double-left" data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
				</div>

				<script type="text/javascript">
					try{ace.settings.check('sidebar' , 'collapsed')}catch(e){}
				</script>
			</div>

			<div class="main-content">
				<div class="main-content-inner">
					

					<div class="page-content">
						<div class="row">
							<div class="col-xs-12">
								<!-- PAGE CONTENT BEGINS -->
								<div class="row">
                                		
									<div class="col-xs-12">

											<div align="center">
											<h2>
												สรุปยอดขายทั้งหมด
												<br><br>
											</h2>
											</div>
										
										<?

											$strSQL_count1 = "SELECT *, SUM(tb_orders.price) as s_price FROM orders 
													inner join tb_orders on tb_orders.OrderID = orders.OrderID
													where orders.status_pay = 'Y'
													GROUP by orders.OrderDate ";
											$stmt_count1 = mysql_query($strSQL_count1);
											$numrow1 = mysql_num_rows($stmt_count1);
											while($row_count1 = mysql_fetch_array($stmt_count1)){

											$sumtotal1 = $row_count1['s_price'];
											$total1 += $sumtotal1;
											}

											$strSQL_count2 = "SELECT *, SUM(tb_orders.price) as s_price FROM orders 
													inner join tb_orders on tb_orders.OrderID = orders.OrderID
													where orders.OrderDate = '".date('Y-m-d')."' and orders.status_pay = 'Y'
													GROUP by orders.OrderDate  ";
											$stmt_count2  = mysql_query($strSQL_count2);
											$numrow2  = mysql_num_rows($stmt_count2);
											while($row_count2 = mysql_fetch_array($stmt_count2)){

											$sumtotal2 = $row_count2['s_price'];
											$total2 += $sumtotal2;
											}

											$strSQL_count3 = "SELECT *, SUM(tb_orders.price) as s_price FROM orders 
													inner join tb_orders on tb_orders.OrderID = orders.OrderID
													where MONTH(orders.OrderDate) = '".date('m')."' and YEAR(orders.OrderDate) = '".date('Y')."' and orders.status_pay = 'Y'
													GROUP by orders.OrderDate  ";
											$stmt_count3  = mysql_query($strSQL_count3);
											$numrow3  = mysql_num_rows($stmt_count3);
											while($row_count3 = mysql_fetch_array($stmt_count3)){

											$sumtotal3 = $row_count3['s_price'];
											$total3 += $sumtotal3;
											}	

											$strSQL_count4 = "SELECT *, SUM(tb_orders.price) as s_price FROM orders 
													inner join tb_orders on tb_orders.OrderID = orders.OrderID
													where YEAR(orders.OrderDate) = '".date('Y')."' and orders.status_pay = 'Y'
													GROUP by orders.OrderDate  ";
											$stmt_count4  = mysql_query($strSQL_count4);
											$numrow4  = mysql_num_rows($stmt_count4);
											while($row_count4 = mysql_fetch_array($stmt_count4)){

												$sumtotal4 = $row_count4['s_price'];
												$total4 += $sumtotal4;
											}
										?>
										
										<div>
										  <div class="col-sm-12 infobox-container">
										<div class="infobox infobox-green">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-database"></i>
											</div>
											<div class="infobox-data">
												<span class="infobox-data-number"><?=number_format($total1,2);?>฿</span>
												<div class="infobox-content">ยอดขายรวมทั้งหมด</div>
											</div>

										</div>

										<div class="infobox infobox-blue">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-line-chart"></i>
											</div>
											<div class="infobox-data">
												<span class="infobox-data-number"><?=number_format($total2,2);?>฿</span>
												<div class="infobox-content">ยอดขายวันนี้</div>
											</div>
										</div>

										<div class="infobox infobox-red">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-gift"></i>
											</div>
											<div class="infobox-data">
												<span class="infobox-data-number"><?=number_format($total3,2);?>฿</span>
												<div class="infobox-content">ยอดขายเดือนนี้</div>
											</div>
										</div>
                                        <div class="infobox infobox-orange">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-money"></i>
											</div>
											<div class="infobox-data">
												<span class="infobox-data-number"><?=number_format($total4,2);?>฿</span>
												<div class="infobox-content">ยอดขายปีนี้</div>
											</div>
										</div>
											  
										</div><!-- /.span -->
								</div><!-- /.row -->
											  
									
											<div align="center">
											<h2>
												<br><br><br><br>
												สรุปจำนวนและรายการขายทั้งหมด
												<br><br>
											</h2>
											</div>
										
										<?

											$strSQL_count_num1 = "SELECT *, SUM(tb_orders.Qty) as s_price FROM orders 
													inner join tb_orders on tb_orders.OrderID = orders.OrderID 
													GROUP by tb_orders.Qty ";
											$stmt_count_num1 = mysql_query($strSQL_count_num1);
											$numrow_num1 = mysql_num_rows($stmt_count_num1);
											while($row_count_num1 = mysql_fetch_array($stmt_count_num1)){

											$sumtotal_num1 = $row_count_num1['s_price'];
											$total_num1 += $sumtotal_num1;
											}

											$strSQL_count_listy = "SELECT * FROM orders where orders.status_pay = 'Y' ";
											$stmt_count_listy = mysql_query($strSQL_count_listy);
											$numrow_listy = mysql_num_rows($stmt_count_listy);
											$row_count_listy = mysql_fetch_array($stmt_count_listy);

											$strSQL_count_listw = "SELECT * FROM orders where orders.status_pay = 'W' ";
											$stmt_count_listw = mysql_query($strSQL_count_listw);
											$numrow_listw = mysql_num_rows($stmt_count_listw);
											$row_count_listw = mysql_fetch_array($stmt_count_listw);
										?>
										
										<div>
										  <div class="col-sm-12 infobox-container">
										<div class="infobox infobox-green">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-shopping-cart"></i>
											</div>
											<div class="infobox-data">
												<span class="infobox-data-number"><?=number_format($total_num1);?> ชิ้น</span>
												<div class="infobox-content">จำนวนที่ขายได้ทั้งหมด</div>
											</div>

										</div>

										<div class="infobox infobox-blue">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-btc"></i>
											</div>
											<div class="infobox-data">
												<span class="infobox-data-number"><?=number_format($numrow_listy);?> รายการ</span>
												<div class="infobox-content">รายการที่ชำระแล้ว</div>
											</div>
										</div>

										<div class="infobox infobox-red">
											<div class="infobox-icon">
												<i class="ace-icon fa fa-credit-card"></i>
											</div>
											<div class="infobox-data">
												<span class="infobox-data-number"><?=number_format($numrow_listw);?> รายการ</span>
												<div class="infobox-content">รายการที่รอการชำระ</div>
											</div>
										</div>
											  
									
										</div><!-- /.span -->
								</div><!-- /.row -->
											  
									
											<div align="center">
											<h2>
												<br><br><br><br>
											</h2>
											</div>	 
											
											<?
												$c=1;
												if($_GET[yy] != ''){
													for($i=1;$i<=12;$i++){
														$query_age = "SELECT *, SUM(tb_orders.price) as s_price FROM orders 
															inner join tb_orders on tb_orders.OrderID = orders.OrderID
															where MONTH(orders.OrderDate) = '".$i."' and  YEAR(orders.OrderDate) = '".$_GET[yy]."' and orders.status_pay = 'Y'
															GROUP by MONTH(orders.OrderDate) ";
														$que_age = mysql_query($query_age);
														$num_age = mysql_num_rows($que_age);
														$row_age = mysql_fetch_array($que_age);

														if($i < 12){
															if($row_age['s_price'] == ''){
																$price .= '0'.', ';
															}else{
																$price .= $row_age['s_price'].', ';
															}
														}else{
															if($row_age['s_price'] == ''){
																$price .= '0';
															}else{
																$price .= $row_age['s_price'];
															}
														}
													}
												}else{
													for($i=1;$i<=12;$i++){
														$query_age = "SELECT *, SUM(tb_orders.price) as s_price FROM orders 
															inner join tb_orders on tb_orders.OrderID = orders.OrderID
															where MONTH(orders.OrderDate) = '".$i."' and YEAR(orders.OrderDate) = '".date('Y')."' and orders.status_pay = 'Y'
															GROUP by MONTH(orders.OrderDate) ";
														$que_age = mysql_query($query_age);
														$num_age = mysql_num_rows($que_age);
														$row_age = mysql_fetch_array($que_age);

														if($i < 12){
															if($row_age['s_price'] == ''){
																$price .= '0'.', ';
															}else{
																$price .= $row_age['s_price'].', ';
															}
														}else{
															if($row_age['s_price'] == ''){
																$price .= '0';
															}else{
																$price .= $row_age['s_price'];
															}
														}
													}
												}
											?>

										<div align="right">
											<!--<script src="gp/jquery.min.js"></script>-->
											<form action="#" name="inbox" method="get" class="form-horizontal">	
												<div class="control-group">
												<div class="span12">


														<label class="control-label">ประจำปี : </label>
															<?
																$strSQL_yy = "SELECT * FROM orders group by YEAR(OrderDate) ";
																$objQuery_yy = mysql_query($strSQL_yy) or die ("Error Query [".$strSQL_yy."]");
															?>
														<select name="yy" class="span6" onchange="window.location='?y='+this.value" required> 
														  <option value="">เลือกปี</option> 
														  <? while($row_yy = mysql_fetch_array($objQuery_yy)){ ?>
														  <option value="<?=date('Y', strtotime($row_yy[OrderDate]));?>" <?=(date('Y', strtotime($row_yy[OrderDate])) == $_GET['yy']) ? 'selected="selected"' : '' ?>><?=date('Y', strtotime($row_yy[OrderDate]))+543;?></option> 
														  <? } ?>
														</select>
														</div>
														</div>
												</div>
											  </div>
											</form>
									
									</div>
										<?
											if($_GET[yy] != ''){
												$year = $_GET[yy]+543;
											}else{
												$year = date('Y')+543;
											}
										?>
											<script src="gp/highcharts.js"></script>
										<div id="container" style="width: 80%; height: 400px; margin: 0 auto"></div>
										
											<script language="JavaScript">
											Highcharts.chart('container', {
													title: {
														text: 'ข้อมูลยอดขายประจำปี <?=$year;?>'
													},

													accessibility: {
														point: {
															valueDescriptionFormat:
																'{xDescription}{separator}{value}'
														}
													},

													xAxis: {
														title: {
															/*text: 'เดือน'*/
														},
														categories: ["มกราคม", "กุมภาพันธ์", "มีนาคม", "เมษายน", "พฤษภาคม", "มิถุนายน", "กรกฎาคม", "สิงหาคม", "กันยายน", "ตุลาคม", "พฤศจิกายน", "ธันวาคม"]
													},

													yAxis: {
														type: 'logarithmic',
														title: {
															text: 'ราคา/บาท'
														}
													},

													tooltip: {
														headerFormat: '<b>{series.name}</b><br />',
														pointFormat: '{point.y} ฿'
													},

													series: [{
														name: 'ยอดขาย:เดือน',
														data: [<?=$price;?>],
														color: 'var(--highcharts-color-1, #2caffe)'
													}]
												});

											</script>
										
										<?
											$c=1;
											$query_type = "SELECT  *, SUM(tb_orders.Qty) as s_Qty FROM orders 
														inner join tb_orders on tb_orders.OrderID = orders.OrderID
														inner join product_detail_pc on product_detail_pc.id = tb_orders.id_product
														inner join product_type_pc on product_type_pc.protype_id = product_detail_pc.protype_id
														where orders.status_pay = 'Y'
														GROUP by product_detail_pc.protype_id ";
											$que_type = mysql_query($query_type);
											$num_type = mysql_num_rows($que_age);

											while($row_type = mysql_fetch_array($que_type)){
												if($num_type == $c){
													$count_type .= $row_type['s_Qty'];
													$txt_type .= "'".$row_type['protype_name']."'";
												}else{
													$count_type .= $row_type['s_Qty'].', ';
													$txt_type .= "'".$row_type['protype_name']."'".', ';
												}
												$c++;
											}
										?>
										<div id="container2" style="width: 80%; height: 400px; margin: 0 auto"></div>
										
											<script language="JavaScript">
											Highcharts.chart('container2', {
													chart: {
														type: 'bar'
													},
													title: {
														text: 'สรุปยอดจำนวนสินค้าแต่ละประเภท'
													},
													/*subtitle: {
														text: 'Source: <a ' +
															'href="https://en.wikipedia.org/wiki/List_of_continents_and_continental_subregions_by_population"' +
															'target="_blank">Wikipedia.org</a>'
													},*/
													xAxis: {
														categories: [<?=$txt_type;?>],
														title: {
															text: null
														},
														gridLineWidth: 1,
														lineWidth: 0
													},
													yAxis: {
														min: 0,
														title: {
															text: 'จำนวนสั่งซื้อ',
															align: 'high'
														},
														labels: {
															overflow: 'justify'
														},
														gridLineWidth: 0
													},
													tooltip: {
														valueSuffix: ' ชิ้น'
													},
													plotOptions: {
														bar: {
															borderRadius: '50%',
															dataLabels: {
																enabled: true
															},
															groupPadding: 0.3
														}
													},
													legend: {
														layout: 'vertical',
														align: 'right',
														verticalAlign: 'top',
														x: -40,
														y: 80,
														floating: true,
														borderWidth: 1,
														backgroundColor: 'var(--highcharts-background-color, #ffffff)',
														shadow: true
													},
													credits: {
														enabled: false
													},
													series: [{
														name: 'จำนวน',
														data: [<?=$count_type;?>]
													}]
												});
											</script>
											  
											  
									</div><!-- /.span -->
								</div><!-- /.row -->

							</div>
						</div>
					</div><!-- /.page-content -->
				</div>
			</div><!-- /.main-content -->

			<? include 'footer.php'; ?>
			<a href="#" id="btn-scroll-up" class="btn-scroll-up btn btn-sm btn-inverse">
				<i class="ace-icon fa fa-angle-double-up icon-only bigger-110"></i>
			</a>
		</div><!-- /.main-container -->

		<!-- basic scripts -->

		<!--[if !IE]> -->
		<script src="assets/js/jquery.2.1.1.min.js"></script>

		<!-- <![endif]-->

		<!--[if IE]>
<script src="assets/js/jquery.1.11.1.min.js"></script>
<![endif]-->

		<!--[if !IE]> -->
		<script type="text/javascript">
			window.jQuery || document.write("<script src='assets/js/jquery.min.js'>"+"<"+"/script>");
		</script>

		<!-- <![endif]-->

		<!--[if IE]>
<script type="text/javascript">
 window.jQuery || document.write("<script src='assets/js/jquery1x.min.js'>"+"<"+"/script>");
</script>
<![endif]-->
		<script type="text/javascript">
			if('ontouchstart' in document.documentElement) document.write("<script src='assets/js/jquery.mobile.custom.min.js'>"+"<"+"/script>");
		</script>
		<script src="assets/js/bootstrap.min.js"></script>

		<!-- page specific plugin scripts -->
		<script src="assets/js/jquery.dataTables.min.js"></script>
		<script src="assets/js/jquery.dataTables.bootstrap.min.js"></script>
		<script src="assets/js/dataTables.tableTools.min.js"></script>
		<script src="assets/js/dataTables.colVis.min.js"></script>

		<!-- ace scripts -->
		<script src="assets/js/ace-elements.min.js"></script>
		<script src="assets/js/ace.min.js"></script>

		<!-- inline scripts related to this page -->
		<script type="text/javascript">
			jQuery(function($) {
				//initiate dataTables plugin
				var oTable1 = 
				$('#dynamic-table')
				//.wrap("<div class='dataTables_borderWrap' />")   //if you are applying horizontal scrolling (sScrollX)
				.dataTable( {
					bAutoWidth: false,
					
					"aaSorting": [],
			
					//,
					//"sScrollY": "200px",
					//"bPaginate": false,
			
					//"sScrollX": "100%",
					//"sScrollXInner": "120%",
					//"bScrollCollapse": true,
					//Note: if you are applying horizontal scrolling (sScrollX) on a ".table-bordered"
					//you may want to wrap the table inside a "div.dataTables_borderWrap" element
			
					//"iDisplayLength": 50
			    } );
				//oTable1.fnAdjustColumnSizing();
			
			
				//TableTools settings
				TableTools.classes.container = "btn-group btn-overlap";
				TableTools.classes.print = {
					"body": "DTTT_Print",
					"info": "tableTools-alert gritter-item-wrapper gritter-info gritter-center white",
					"message": "tableTools-print-navbar"
				}
			
				//initiate TableTools extension
				var tableTools_obj = new $.fn.dataTable.TableTools( oTable1, {
					"sSwfPath": "assets/swf/copy_csv_xls_pdf.swf",
					
					"sRowSelector": "td:not(:last-child)",
					"sRowSelect": "multi",
					"fnRowSelected": function(row) {
						//check checkbox when row is selected
						try { $(row).find('input[type=checkbox]').get(0).checked = true }
						catch(e) {}
					},
					"fnRowDeselected": function(row) {
						//uncheck checkbox
						try { $(row).find('input[type=checkbox]').get(0).checked = false }
						catch(e) {}
					},
			
					"sSelectedClass": "success",
			        "aButtons": [
						{
							"sExtends": "copy",
							"sToolTip": "Copy to clipboard",
							"sButtonClass": "btn btn-white btn-primary btn-bold",
							"sButtonText": "<i class='fa fa-copy bigger-110 pink'></i>",
							"fnComplete": function() {
								this.fnInfo( '<h3 class="no-margin-top smaller">Table copied</h3>\
									<p>Copied '+(oTable1.fnSettings().fnRecordsTotal())+' row(s) to the clipboard.</p>',
									1500
								);
							}
						},
						
						{
							"sExtends": "csv",
							"sToolTip": "Export to CSV",
							"sButtonClass": "btn btn-white btn-primary  btn-bold",
							"sButtonText": "<i class='fa fa-file-excel-o bigger-110 green'></i>"
						},
						
						{
							"sExtends": "pdf",
							"sToolTip": "Export to PDF",
							"sButtonClass": "btn btn-white btn-primary  btn-bold",
							"sButtonText": "<i class='fa fa-file-pdf-o bigger-110 red'></i>"
						},
						
						{
							"sExtends": "print",
							"sToolTip": "Print view",
							"sButtonClass": "btn btn-white btn-primary  btn-bold",
							"sButtonText": "<i class='fa fa-print bigger-110 grey'></i>",
							
							"sMessage": "<div class='navbar navbar-default'><div class='navbar-header pull-left'><a class='navbar-brand' href='#'><small>Optional Navbar &amp; Text</small></a></div></div>",
							
							"sInfo": "<h3 class='no-margin-top'>Print view</h3>\
									  <p>Please use your browser's print function to\
									  print this table.\
									  <br />Press <b>escape</b> when finished.</p>",
						}
			        ]
			    } );
				//we put a container before our table and append TableTools element to it
			    $(tableTools_obj.fnContainer()).appendTo($('.tableTools-container'));
				
				//also add tooltips to table tools buttons
				//addding tooltips directly to "A" buttons results in buttons disappearing (weired! don't know why!)
				//so we add tooltips to the "DIV" child after it becomes inserted
				//flash objects inside table tools buttons are inserted with some delay (100ms) (for some reason)
				setTimeout(function() {
					$(tableTools_obj.fnContainer()).find('a.DTTT_button').each(function() {
						var div = $(this).find('> div');
						if(div.length > 0) div.tooltip({container: 'body'});
						else $(this).tooltip({container: 'body'});
					});
				}, 200);
				
				
				
				//ColVis extension
				var colvis = new $.fn.dataTable.ColVis( oTable1, {
					"buttonText": "<i class='fa fa-search'></i>",
					"aiExclude": [0, 6],
					"bShowAll": true,
					//"bRestore": true,
					"sAlign": "right",
					"fnLabel": function(i, title, th) {
						return $(th).text();//remove icons, etc
					}
					
				}); 
				
				//style it
				$(colvis.button()).addClass('btn-group').find('button').addClass('btn btn-white btn-info btn-bold')
				
				//and append it to our table tools btn-group, also add tooltip
				$(colvis.button())
				.prependTo('.tableTools-container .btn-group')
				.attr('title', 'Show/hide columns').tooltip({container: 'body'});
				
				//and make the list, buttons and checkboxed Ace-like
				$(colvis.dom.collection)
				.addClass('dropdown-menu dropdown-light dropdown-caret dropdown-caret-right')
				.find('li').wrapInner('<a href="javascript:void(0)" />') //'A' tag is required for better styling
				.find('input[type=checkbox]').addClass('ace').next().addClass('lbl padding-8');
			
			
				
				/////////////////////////////////
				//table checkboxes
				$('th input[type=checkbox], td input[type=checkbox]').prop('checked', false);
				
				//select/deselect all rows according to table header checkbox
				$('#dynamic-table > thead > tr > th input[type=checkbox]').eq(0).on('click', function(){
					var th_checked = this.checked;//checkbox inside "TH" table header
					
					$(this).closest('table').find('tbody > tr').each(function(){
						var row = this;
						if(th_checked) tableTools_obj.fnSelect(row);
						else tableTools_obj.fnDeselect(row);
					});
				});
				
				//select/deselect a row when the checkbox is checked/unchecked
				$('#dynamic-table').on('click', 'td input[type=checkbox]' , function(){
					var row = $(this).closest('tr').get(0);
					if(!this.checked) tableTools_obj.fnSelect(row);
					else tableTools_obj.fnDeselect($(this).closest('tr').get(0));
				});
				
			
				
				
					$(document).on('click', '#dynamic-table .dropdown-toggle', function(e) {
					e.stopImmediatePropagation();
					e.stopPropagation();
					e.preventDefault();
				});
				
				
				//And for the first simple table, which doesn't have TableTools or dataTables
				//select/deselect all rows according to table header checkbox
				var active_class = 'active';
				$('#simple-table > thead > tr > th input[type=checkbox]').eq(0).on('click', function(){
					var th_checked = this.checked;//checkbox inside "TH" table header
					
					$(this).closest('table').find('tbody > tr').each(function(){
						var row = this;
						if(th_checked) $(row).addClass(active_class).find('input[type=checkbox]').eq(0).prop('checked', true);
						else $(row).removeClass(active_class).find('input[type=checkbox]').eq(0).prop('checked', false);
					});
				});
				
				//select/deselect a row when the checkbox is checked/unchecked
				$('#simple-table').on('click', 'td input[type=checkbox]' , function(){
					var $row = $(this).closest('tr');
					if(this.checked) $row.addClass(active_class);
					else $row.removeClass(active_class);
				});
			
				
			
				/********************************/
				//add tooltip for small view action buttons in dropdown menu
				$('[data-rel="tooltip"]').tooltip({placement: tooltip_placement});
				
				//tooltip placement on right or left
				function tooltip_placement(context, source) {
					var $source = $(source);
					var $parent = $source.closest('table')
					var off1 = $parent.offset();
					var w1 = $parent.width();
			
					var off2 = $source.offset();
					//var w2 = $source.width();
			
					if( parseInt(off2.left) < parseInt(off1.left) + parseInt(w1 / 2) ) return 'right';
					return 'left';
				}
			
			})
		</script>
	</body>
</html>

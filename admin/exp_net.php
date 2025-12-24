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
        <script src="http://static.ak.fbcdn.net/connect.php/js/FB.Loader" type="text/javascript"></script>  
<script src="http://static.ak.fbcdn.net/connect.php/js/FB.Share" type="text/javascript"></script> 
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

						<div class="page-header">
							<h1>
								รายงานกำไร/ขาดทุน ประจำวันที่ 
								<small>
									<i class="ace-icon fa fa-angle-double-right"></i>
									<?=date('d/m/Y', strtotime($_POST[start_date]));?> ถึง <?=date('d/m/Y', strtotime($_POST[end_date]));?>
								</small>
							</h1>
						</div><!-- /.page-header -->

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
													if($_POST[id_product1] != ''){
														$ss = " and tb_orders.id_product = '$_POST[id_product1]' ";
													}
													if($_POST[id_product] != ''){
														$ss = " and tb_orders.id_product = '$_POST[id_product]' ";
													}
													$sql_invoice = "SELECT * FROM tb_invoice 
														inner join tb_orders on(tb_orders.OrderID = tb_invoice.id_order)
														where tb_orders.status_pay = 'Y' AND tb_invoice.date_invoice BETWEEN '".$_POST[start_date]."' and '".$_POST[end_date]."' $ss group by tb_orders.OrderID ORDER BY  tb_invoice.date_invoice DESC ";
													$st_invoice = mysql_query($sql_invoice);
													$numrow = mysql_num_rows($st_invoice);
													//echo $_POST[id_product];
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
                                        											
										<div class="clearfix form-actions">
                                            <div class="col-md-offset-3 col-md-9">
                                                <a href="print_net.php?start_date=<?=$_POST[start_date];?>&end_date=<?=$_POST[end_date];?>&id_product=<?=$_POST[id_product];?>&id_product1=<?=$_POST[id_product1];?>" target="_blank"><input type="button" name="save" class="btn btn-lg btn-success" value="พิมพ์รายงาน"></a>				
                                                <a href="report_net.php"><input type="button" name="can" class="btn btn-lg btn-danger" value="ย้อนกลับ"></a>
                                            </div>
                                        </div>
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

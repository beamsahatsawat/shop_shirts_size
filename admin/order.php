<?
session_start();
include '../connectDb.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
	<meta charset="utf-8" />
	<title><?= $_SESSION["title"]; ?></title>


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
			try {
				ace.settings.check('navbar', 'fixed')
			} catch (e) {}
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
				try {
					ace.settings.check('main-container', 'fixed')
				} catch (e) {}
			</script>

			<div id="sidebar" class="sidebar                  responsive">
				<script type="text/javascript">
					try {
						ace.settings.check('sidebar', 'fixed')
					} catch (e) {}
				</script>

				<? include 'left_menu.php'; ?>
				<div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
					<i class="ace-icon fa fa-angle-double-left" data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
				</div>

				<script type="text/javascript">
					try {
						ace.settings.check('sidebar', 'collapsed')
					} catch (e) {}
				</script>
			</div>

			<div class="main-content">
				<div class="main-content-inner">


					<div class="page-content">

						<div class="page-header">
							<h1>
								การขายสินค้าและบริการ
								<small>
									<i class="ace-icon fa fa-angle-double-right"></i>
									ข้อมูลการสั่งซื้อสินค้า
								</small>
							</h1>
						</div><!-- /.page-header -->

						<div class="row">
							<div class="col-xs-12">
								<!-- PAGE CONTENT BEGINS -->
								<div class="row">

									<div class="col-xs-12">
										<?
										$sql_member = "SELECT * FROM member_add 
											inner join provinces on provinces.PROVINCE_ID = member_add.provinces
											inner join districts on districts.DISTRICT_CODE = member_add.districts
											inner join amphures on amphures.AMPHUR_ID = member_add.amphures
											WHERE member_add.id_member = '" . $_SESSION["id_member"] . "' ";
										$st_member = mysql_query($sql_member);
										$row_member = mysql_fetch_array($st_member);

										?>
										<table id="dynamic-table" class="table table-striped table-bordered table-hover">
											<thead>
												<tr>
													<th class="center" style="width:8%;">เลขที่สั่งซื้อ</th>
													<th class="center" style="width:8%;">วันที่สั่งซื้อ</th>
													<th class="center" style="width:8%;">ราคารวม</th>
													<th class="center" style="width:8%;">ส่วนลด</th>
													<th class="center" style="width:8%;">ยอดชำระ</th>
													<th class="center" style="width:15%;">สถานที่จัดส่ง</th>
													<th class="center" style="width:8%;">สถานะสินค้า</th>
													<th class="center" style="width:15%;">การชำระ</th>
												</tr>
											</thead>
											<?
											// Handle cancel action from customer: update the orders table and reload
											if (isset($_GET['can']) && $_GET['can'] == 'cancel' && isset($_GET['id'])) {
												$id_cancel = mysql_real_escape_string($_GET['id']);
												// mark order as cancelled
												$sq = "UPDATE orders SET status_pay = 'C' WHERE id = '" . $id_cancel . "'";
												$r = mysql_query($sq);
												// redirect back to avoid duplicate actions on refresh
												echo "<script>window.location='" . $_SERVER['PHP_SELF'] . "';</script>";
												exit;
											}




											$sql_order = "SELECT * FROM orders WHERE id_member = '" . $_SESSION["id_member"] . "' ORDER by OrderDate DESC  ";
											$st_order = mysql_query($sql_order);
											//echo $sql_order;
											$num = 1;
											?>

											<tbody>
												<?
												while ($row_order = mysql_fetch_array($st_order)) {
													$sumtotal = 0;
													$sql_or = "SELECT * FROM tb_orders WHERE OrderID = '" . $row_order["OrderID"] . "' ";
													$st_or = mysql_query($sql_or);
													while ($row_or = mysql_fetch_array($st_or)) {
														$sumtotal += $row_or[price];
													}


													$sql_product = "SELECT id,name_product FROM  product_detail_pc WHERE id = '" . $row_order[id_product] . "' ";
													$st_product = mysql_query($sql_product);
													$row_product = mysql_fetch_array($st_product);

													$sql_invoice = "SELECT * FROM tb_invoice where id_order = '$row_order[OrderID]'  ";
													$st_invoice = mysql_query($sql_invoice);
													$row_invoice = mysql_fetch_array($st_invoice);
												?>

													<tr>
														<td class="center"><a href="invoice.php?OrderID=<?= base64_encode($row_order[OrderID]); ?>"><?= $row_order[OrderID]; ?></a></td>
														<td class="center"><?= date('d/m', strtotime($row_order[OrderDate])); ?>/<?= date('Y', strtotime($row_order[OrderDate])) + 543; ?></td>
														</td>
														<td style="text-align:right;"><?= number_format($sumtotal); ?></td>
														<td style="text-align:right;"><?= number_format($row_order[discount]); ?></td>
														<td style="text-align:right;"><strong><?= number_format($sumtotal - $row_order[discount]); ?></strong></td>
														<td>
															<?= $row_member[address]; ?><br>
															<?
															if ($row_member[PROVINCE_ID] == 1) {
																$text_d = "แขวง";
																$text_a = "เขต";
															} else {
																$text_d = "ตำบล";
																$text_a = "อำเภอ";
															}
															?>
															<? echo $text_d . $row_member[DISTRICT_NAME] . '<br>' . $text_a . $row_member[AMPHUR_NAME] . ' ' . $row_member[PROVINCE_NAME] . ' ' . $row_member['zipcode']; ?>
														</td>

														<td style="text-align:center;">
															<?
															if ($row_order[status_pay] == 'W') {
																$status_pay = 'รอการชำระเงิน';
															?>
																<span class="label label-warning arrowed-in"><?= $status_pay; ?></span>
															<?
															} else if ($row_order[status_pay] == 'C') {
																$status_pay = 'ยกเลิกสินค้า';
															?>
																<span class="label label-danger arrowed-in"><?= $status_pay; ?></span>
															<?
															} else if ($row_order[status_pay] == 'S') {
																$status_pay = 'รอตรวจสอบยอดชำระ';
															?>
																<span class="label label-warning arrowed-in"><?= $status_pay; ?></span>
															<?  } else if ($row_invoice[status_send] == '') {
																$status_pay = 'สินค้ากำลังส่ง';
															?>
																<span class="label label-warning arrowed-in"><?= $status_pay; ?></span>
															<?
															} else {
																$status_pay = 'จัดส่งสินค้าเรียบร้อย';
															?>
																<span class="label label-info arrowed-in"><?= $status_pay; ?></span>
															<?
															}
															?>
														</td>
														<td style="text-align:center;">
															<?
															if ($row_order[status_pay] == 'W') {
															?>
																<a href="form_add_invoice.php?OrderID=<?= $row_order[OrderID]; ?>">
																	<button class="btn btn-xs btn-success">
																		<i class="ace-icon glyphicon glyphicon-ok bigger-110"></i>
																		ชำระเงิน
																	</button>
																</a>
																<a href="JavaScript:if(confirm('ยืนยันการยกเลิกการสั่งซื้อ?')==true){window.location='<?= $_SERVER["PHP_SELF"]; ?>?can=cancel&id=<?= $row_order["id"]; ?>';}">
																	<button class="btn btn-xs btn-danger">
																		<i class="ace-icon glyphicon glyphicon-remove bigger-110"></i>
																		ยกเลิก
																	</button>
																</a>
															<?
															} else if ($row_order[status_pay] == 'C') {
															?>
																<span class="label label-danger arrowed-in"><?= $status_pay; ?></span>
															<?
															} else if ($row_order[status_pay] == 'S') {
															?>
																<a href="<?= $row_invoice[file_invoice]; ?>" target="_blank"><img src="<?= $row_invoice[file_invoice]; ?>" width="50"></a><br><br>
																<a href="edit_invoice.php?id_invoice=<?= $row_invoice[id_invoice]; ?>">
																	<button class="btn btn-xs btn-warning">
																		<i class="ace-icon glyphicon glyphicon-pencil bigger-110"></i>
																		แก้ไขการชำระ
																	</button>
																</a>
															<?  } else if ($row_order[status_pay] == 'Y') {
															?>
																<a href="<?= $row_invoice[file_invoice]; ?>" target="_blank"><img src="<?= $row_invoice[file_invoice]; ?>" width="50"></a>
															<? } ?>
														</td>

														<!--<td>
                                                        	<button class="btn btn-xs">
                                                                <i class="ace-icon fa fa-truck bigger-110"></i>
                
                                                                ดูการส่งสินค้า
                                                            </button>

															<div class="hidden-md hidden-lg">
																<div class="inline pos-rel">
																	<button class="btn btn-minier btn-yellow dropdown-toggle" data-toggle="dropdown" data-position="auto">
																		<i class="ace-icon fa fa-caret-down icon-only bigger-120"></i>
																	</button>

																	<ul class="dropdown-menu dropdown-only-icon dropdown-yellow dropdown-menu-right dropdown-caret dropdown-close">
																		<li>
																			<a href="#" class="tooltip-info" data-rel="tooltip" title="View">
																				<span class="blue">
																					<i class="ace-icon fa fa-search-plus bigger-120"></i>
																				</span>
																			</a>
																		</li>

																		<li>
																			<a href="#" class="tooltip-success" data-rel="tooltip" title="Edit">
																				<span class="green">
																					<i class="ace-icon fa fa-pencil-square-o bigger-120"></i>
																				</span>
																			</a>
																		</li>

																		<li>
																			<a href="#" class="tooltip-error" data-rel="tooltip" title="Delete">
																				<span class="red">
																					<i class="ace-icon fa fa-trash-o bigger-120"></i>
																				</span>
																			</a>
																		</li>
																	</ul>
																</div>
															</div>
														</td>-->
													</tr>
												<? $num++;
												} ?>
											</tbody>
										</table>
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
			window.jQuery || document.write("<script src='assets/js/jquery.min.js'>" + "<" + "/script>");
		</script>

		<!-- <![endif]-->

		<!--[if IE]>
<script type="text/javascript">
 window.jQuery || document.write("<script src='assets/js/jquery1x.min.js'>"+"<"+"/script>");
</script>
<![endif]-->
		<script type="text/javascript">
			if ('ontouchstart' in document.documentElement) document.write("<script src='assets/js/jquery.mobile.custom.min.js'>" + "<" + "/script>");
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
					.dataTable({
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
					});
				//oTable1.fnAdjustColumnSizing();


				//TableTools settings
				TableTools.classes.container = "btn-group btn-overlap";
				TableTools.classes.print = {
					"body": "DTTT_Print",
					"info": "tableTools-alert gritter-item-wrapper gritter-info gritter-center white",
					"message": "tableTools-print-navbar"
				}

				//initiate TableTools extension
				var tableTools_obj = new $.fn.dataTable.TableTools(oTable1, {
					"sSwfPath": "assets/swf/copy_csv_xls_pdf.swf",

					"sRowSelector": "td:not(:last-child)",
					"sRowSelect": "multi",
					"fnRowSelected": function(row) {
						//check checkbox when row is selected
						try {
							$(row).find('input[type=checkbox]').get(0).checked = true
						} catch (e) {}
					},
					"fnRowDeselected": function(row) {
						//uncheck checkbox
						try {
							$(row).find('input[type=checkbox]').get(0).checked = false
						} catch (e) {}
					},

					"sSelectedClass": "success",
					"aButtons": [{
							"sExtends": "copy",
							"sToolTip": "Copy to clipboard",
							"sButtonClass": "btn btn-white btn-primary btn-bold",
							"sButtonText": "<i class='fa fa-copy bigger-110 pink'></i>",
							"fnComplete": function() {
								this.fnInfo('<h3 class="no-margin-top smaller">Table copied</h3>\
									<p>Copied ' + (oTable1.fnSettings().fnRecordsTotal()) + ' row(s) to the clipboard.</p>',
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
				});
				//we put a container before our table and append TableTools element to it
				$(tableTools_obj.fnContainer()).appendTo($('.tableTools-container'));

				//also add tooltips to table tools buttons
				//addding tooltips directly to "A" buttons results in buttons disappearing (weired! don't know why!)
				//so we add tooltips to the "DIV" child after it becomes inserted
				//flash objects inside table tools buttons are inserted with some delay (100ms) (for some reason)
				setTimeout(function() {
					$(tableTools_obj.fnContainer()).find('a.DTTT_button').each(function() {
						var div = $(this).find('> div');
						if (div.length > 0) div.tooltip({
							container: 'body'
						});
						else $(this).tooltip({
							container: 'body'
						});
					});
				}, 200);



				//ColVis extension
				var colvis = new $.fn.dataTable.ColVis(oTable1, {
					"buttonText": "<i class='fa fa-search'></i>",
					"aiExclude": [0, 6],
					"bShowAll": true,
					//"bRestore": true,
					"sAlign": "right",
					"fnLabel": function(i, title, th) {
						return $(th).text(); //remove icons, etc
					}

				});

				//style it
				$(colvis.button()).addClass('btn-group').find('button').addClass('btn btn-white btn-info btn-bold')

				//and append it to our table tools btn-group, also add tooltip
				$(colvis.button())
					.prependTo('.tableTools-container .btn-group')
					.attr('title', 'Show/hide columns').tooltip({
						container: 'body'
					});

				//and make the list, buttons and checkboxed Ace-like
				$(colvis.dom.collection)
					.addClass('dropdown-menu dropdown-light dropdown-caret dropdown-caret-right')
					.find('li').wrapInner('<a href="javascript:void(0)" />') //'A' tag is required for better styling
					.find('input[type=checkbox]').addClass('ace').next().addClass('lbl padding-8');



				/////////////////////////////////
				//table checkboxes
				$('th input[type=checkbox], td input[type=checkbox]').prop('checked', false);

				//select/deselect all rows according to table header checkbox
				$('#dynamic-table > thead > tr > th input[type=checkbox]').eq(0).on('click', function() {
					var th_checked = this.checked; //checkbox inside "TH" table header

					$(this).closest('table').find('tbody > tr').each(function() {
						var row = this;
						if (th_checked) tableTools_obj.fnSelect(row);
						else tableTools_obj.fnDeselect(row);
					});
				});

				//select/deselect a row when the checkbox is checked/unchecked
				$('#dynamic-table').on('click', 'td input[type=checkbox]', function() {
					var row = $(this).closest('tr').get(0);
					if (!this.checked) tableTools_obj.fnSelect(row);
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
				$('#simple-table > thead > tr > th input[type=checkbox]').eq(0).on('click', function() {
					var th_checked = this.checked; //checkbox inside "TH" table header

					$(this).closest('table').find('tbody > tr').each(function() {
						var row = this;
						if (th_checked) $(row).addClass(active_class).find('input[type=checkbox]').eq(0).prop('checked', true);
						else $(row).removeClass(active_class).find('input[type=checkbox]').eq(0).prop('checked', false);
					});
				});

				//select/deselect a row when the checkbox is checked/unchecked
				$('#simple-table').on('click', 'td input[type=checkbox]', function() {
					var $row = $(this).closest('tr');
					if (this.checked) $row.addClass(active_class);
					else $row.removeClass(active_class);
				});



				/********************************/
				//add tooltip for small view action buttons in dropdown menu
				$('[data-rel="tooltip"]').tooltip({
					placement: tooltip_placement
				});

				//tooltip placement on right or left
				function tooltip_placement(context, source) {
					var $source = $(source);
					var $parent = $source.closest('table')
					var off1 = $parent.offset();
					var w1 = $parent.width();

					var off2 = $source.offset();
					//var w2 = $source.width();

					if (parseInt(off2.left) < parseInt(off1.left) + parseInt(w1 / 2)) return 'right';
					return 'left';
				}

			})
		</script>
</body>

</html>
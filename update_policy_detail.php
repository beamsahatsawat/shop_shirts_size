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
<script language=Javascript>
        function Inint_AJAX() {
           try { return new ActiveXObject("Msxml2.XMLHTTP");  } catch(e) {} //IE
           try { return new ActiveXObject("Microsoft.XMLHTTP"); } catch(e) {} //IE
           try { return new XMLHttpRequest();          } catch(e) {} //Native Javascript
           alert("XMLHttpRequest not supported");
           return null;
        };

        function dochange(src, val) {
             var req = Inint_AJAX();
             req.onreadystatechange = function () { 
                  if (req.readyState==4) {
                       if (req.status==200) {
                            document.getElementById(src).innerHTML=req.responseText; //รับค่ากลับมา
                       } 
                  }
             };
             req.open("GET", "localtionbuy.php?data="+src+"&val="+val); //สร้าง connection
             req.setRequestHeader("Content-Type", "application/x-www-form-urlencoded;charset=utf-8"); // set Header
             req.send(null); //ส่งค่า
        }

        window.onLoad=dochange('provinces', -1);     
    </script>
    
    <script language="JavaScript">
		function chkNumber(ele)
		{
			var vchar = String.fromCharCode(event.keyCode);
			if ((vchar<'0' || vchar>'9')){
				 alert("กรอกเฉพาะตัวเลขเท่านั้น !!");
				 document.policy.mobile.focus();
				 return false;
			}else{
				ele.onKeyPress=vchar;
			}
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
			<h2>กรอกรายละเอียดแจ้งเคลมสินค้า</h2>
			  <form action="update_policy.php" class="form-horizontal" name="policy" role="form" method="post"  enctype="multipart/form-data">
                  <table class="table table-striped table-bordered table-hover">
                      <thead>
                          <tr>
                              <th class="center" style="width:10%;">ลำดับ</th>
                              <th class="center" style="width:80%;">รายการสินค้า</th>
                              <th class="center" style="width:10%;">วันที่หมดอายุ</th>
                          </tr>
                      </thead>

                      <tbody>
                          <? 
						  $num=1;
						    for($i=0;$i<count($_POST[check_policy]);$i++){
								$sql_policy = "SELECT *, tb_orders.date_exp as exp FROM tb_orders 
								  inner join tb_member on tb_member.id = tb_orders.id_member
								  inner join tb_invoice on tb_invoice.id_order = tb_orders.OrderID
								  WHERE tb_orders.id = '".$_POST[check_policy][$i]."' ";
								$st_policy = mysql_query($sql_policy);
								$row_policy = mysql_fetch_array($st_policy);
										if($row_policy[pro_main] == 'SP'){
											$tb = 'product_detail';
										}else{
											$tb = 'product_detail_pc';
										}
									$sql_product = "SELECT * FROM  $tb WHERE id = '".$row_policy[id_product]."' ";
									$st_product = mysql_query($sql_product);
									$row_product = mysql_fetch_array($st_product);
									
									$sql_po = "SELECT * FROM  policy WHERE order_id = '".$_POST[check_policy][$i]."' ";
							  		$st_po= mysql_query($sql_po);
							  		$row_po = mysql_fetch_array($st_po);
								  
                      ?>

                          <tr>
                              <td class="center" style="vertical-align:text-top;"><?=$num;?></td>
                              <td style="text-align:left;">
							  <?=$row_product[name_product];?><br>
                              <input name="policy_id" type="hidden" value="<?=$row_po[policy_id];?>">
                              <input name="order_id<?=$num;?>" type="hidden" value="<?=$_POST[check_policy][$i];?>">
                              <textarea name="policy_detail<?=$num;?>" cols="" rows="5" class="form-control" placeholder="รายละเอียดอาการ" required><?=$row_po[policy_detail];?></textarea>
                               </td>
                              <td class="center" style="vertical-align:text-top;">
							  	<? if($row_policy[exp] > date('Y-m-d')){ 
                              			echo date('d/m', strtotime($row_policy[exp]));?>/<?=date('Y', strtotime($row_policy[exp]))+543;
                               
									}else{
										echo '<div align="center"><span class="label label-danger">หมดประกัน</span></div>';
									}
								?>
                                
							  </td>
                              
                          </tr>
                          <? $num++; }  ?>
                          <input name="num" type="hidden" value="<?=$num;?>">
                  </tbody>
              </table>
              
              		<div class="clearfix form-actions">
                      <div class="col-md-offset-5 col-md-9">
                          <button class="btn btn-success" type="submit">
                              <i class="ace-icon fa fa-check bigger-110"></i>
                              บันทึกเคลม
                          </button>
                          <button class="btn btn-danger" type="button" onClick="window.history.back();">
                              <i class="ace-icon fa fa-undo bigger-110"></i>
                              ยกเลิก
                          </button>
                      </div>
                  </div>
             </form>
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
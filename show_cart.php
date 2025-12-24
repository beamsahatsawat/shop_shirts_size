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

    <script src="http://code.jquery.com/jquery-1.11.1.js"></script>
	<script language="JavaScript">
		  
		function intOnly(input){
			var regExp = /^[0-9]*$/;
			if(!regExp.test(input.value)){
			input.value = "";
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
			<h2>รายการการสั่งซื้อ</h2>
             <form action="update.php" method="post" name="myform1" id="myform1">
               <div class="table-responsive">
                  <table class="table">
                    <thead>
                      <tr>
                      	<th>ลำดับ</th>
                        <th width="20%">รูป</th>
                        <th width="20%">สินค้า</th>
                        <th width="10%">ไซค์</th>
                        <th width="10%">สี</th>
                        <th width="10%">ราคา:หน่วย</th>
                        <th width="10%">จำนวน</th>
                        <th width="10%">ราคารวม</th>
                        <th width="5%">ยกเลิก</th>
                      </tr>
                    </thead>
                    <tbody>
                    <?
						  $intRows = 0;
						  $Total = 0;
						  $SumTotal = 0;
						  $sumram =0;
						  $sumdisk=0;
						  $totalqty=0;
						  $_SESSION["numProduct"]=0;
						  for($i=0;$i<=(int)$_SESSION["intLine"];$i++)
						  {
							  
							  if($_SESSION["strProductID"][$i] != "")
							  {
								$_SESSION["numProduct"] = $_SESSION["numProduct"]+1;
								  
								$strSQL = "SELECT * FROM product_detail_pc WHERE id = '".$_SESSION["strProductID"][$i]."' ";
								$objQuery = mysql_query($strSQL)  or die(mysql_error());
								$objResult = mysql_fetch_array($objQuery);
								
								$Total = $_SESSION["strQty"][$i]*$objResult["price"];
								$SumTotal = $SumTotal + $Total;
								
								$totalqty +=$_SESSION["strQty"][$i];
					?>
                     <?
					
						$intRows ++;
	
                    ?>
                      <tr>
                        <td align="center" width="1"> <? echo $intRows; ?> </td>
<!-- title="<?=str_replace("picture/editor/","admin/picture/editor/",$objResult['detail_product']);?>"-->
                       <td style="text-align:center;">
                        	<a href="#"><img src="admin/<?=$objResult[pic];?>" alt="img"><br></a>
                        </td>
                        <td style="text-align:left;"><a class="aa-cart-title" href="#"><?=$objResult[name_product];?></a></td>
                        <td style="text-align:center;"><?=$_SESSION["list_size"][$i];?></td>
                        <td style="text-align:center;"><?=$_SESSION["list_color"][$i];?></td>
                        <td style="text-align:right;"><?=number_format($objResult["price"],2);?></td>
                        <td>
                        	<input type="hidden" name="txtProductID<?=$i;?>" value="<?=$_SESSION["strProductID"][$i];?>">
                        	<input type="number" onchange='this.form.submit()' onkeyup="javascript:intOnly(this);" class="aa-cart-quantity" name="txtQty<?=$i;?>" id="txtQty<?=$i;?>" value="<?=$_SESSION["strQty"][$i];?>" min="1" >
                                                        
                        	<!--<input class="aa-cart-quantity" type="number" name="txtQty<?=$i;?>" value="<?=$_SESSION["strQty"][$i];?>">-->
                        </td>
                        <td style="text-align:right;"><?=number_format($Total,2);?></td>
                        <td><a class="remove" href="delete.php?Line=<?=$i;?>"><i class="fa fa-trash fa-2x"></i></a></td>
                      </tr>
                      <? ////////////////////////////////////////////////////// ?>
                      <? 
							  }
						  }
					  ?>
                      <tr>
                        <td colspan="9" class="aa-cart-view-bottom">
                          <!--<div class="aa-cart-coupon">
                            <input class="aa-coupon-code" type="text" placeholder="Coupon">
                            <input class="aa-cart-view-btn" type="submit" value="Apply Coupon">
                          </div>-->
                          <a href="product_all.php" class="aa-cart-view-btn"><< เลือกซื้อสินค้าต่อ </a>
                        </td>
                        
                      </tr>
                      </tbody>
                  </table>
                </div>
             </form>
             <!-- Cart Total view -->
             <div class="cart-view-total">
               <div align="left">
               <h5>จำนวนรายการที่สั่งซื้อ <?=$_SESSION["numProduct"];?> รายการ</h5>
               <h5>จำนวนสินค้า <?=$totalqty;?> ชิ้น</h5>
               </div>
               <table class="aa-totals-table">
                 <tbody>
                   <tr>
                     <th style="text-align:right;">รวมทั้งหมด</th>
                     <td style="text-align:right;">
                     	<b><?=number_format($SumTotal+$sumram+$sumdisk,2);?> บาท</b>
                     </td>
                   </tr>
                 </tbody>
               </table>
               
               <a href="checkout_product.php?id_mem=<?=$_SESSION["id_member"];?>" class="aa-cart-view-btn">ดำเนินการสั่งซื้อ</a>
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


    
	<!-- jQuery library -->
    
	<!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>-->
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
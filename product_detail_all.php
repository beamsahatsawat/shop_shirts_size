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
    <link href="https://fonts.googleapis.com/css?family=Prompt" rel="stylesheet">
    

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
    <!-- / header top  -->
  <!-- / header section -->
  <!-- menu -->
	<? include 'bar_menu.php'; ?>
  <!-- / menu -->  
 
  <!-- catg header banner section -->
  <section id="aa-catg-head-banner">
   <div class="aa-catg-head-banner-area">
   </div>
  </section>
  <!-- / catg header banner section -->

  <!-- product category -->
  <?

	  $sql_product = "SELECT * FROM product_detail_pc WHERE id = '".$_GET[id_product]."' ";
	  $st_product = mysql_query($sql_product);
	  $row_product = mysql_fetch_array($st_product);
  ?>

  <section id="aa-product-details">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="aa-product-details-area">
            <div class="aa-product-details-content">
              <div class="row">
                <!-- Modal view slider -->
                <div class="col-md-5 col-sm-5 col-xs-12">                              
                  <div class="aa-product-view-slider">                                
                    <div id="demo-1" class="simpleLens-gallery-container">
                      <div class="simpleLens-container">
                        <div class="simpleLens-big-image-container"><a data-lens-image="admin/<?=$row_product[pic];?>" class="simpleLens-lens-image"><img src="admin/<?=$row_product[pic];?>" class="simpleLens-big-image"></a></div>
                      </div>
                      <div class="simpleLens-thumbnails-container">
                          <a data-big-image="admin/<?=$row_product[pic];?>" data-lens-image="admin/<?=$row_product[pic];?>" class="simpleLens-thumbnail-wrapper" href="#">
                          	<img src="admin/<?=$row_product[pic];?>" width="50">
                          </a>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- Modal view content -->
                <div class="col-md-7 col-sm-7 col-xs-12">
                  <div class="aa-product-view-content">
                    <h3><?=$row_product[name_product];?></h3>
                    <div class="aa-price-block">
                      <!--<span class="aa-product-view-price"><font color="#970001" size="+2"><strong>200 บาท</strong></font></span>-->
                    </div>
                    <p>
                    <table class="table table-responsive" align="center" bordercolor="#EFEFEF"><div align="center">
  <tbody>
    <tr> 
    <td width="auto"  bgcolor="#EFEFEF"><div align="center"><strong><font size="2">ราคา</font></strong></div></td>
  </tr>
  <tr> 
    <td><div align="center"><font size="2"><?=number_format($row_product[price],2);?> บาท</font></div></td>
  </tr>
</tbody></table>
                    </p>
                    <br>
                    <form action="order.php" method="post">
                    	
                        <div class="row">
                    	<div class="form-group">
                        <label class="col-sm-1 no-padding-right">สี: </label>

                        <div class="col-sm-3">
                            <select class="form-control" id="form-field-select-1" name="list_color" required="required" onchange="window.location='?id_product=<?=$_GET[id_product];?>&list_color='+this.value">		
                            <option value="" selected="selected">--เลือกสี--</option>
                            <?
                                $sql_color = "SELECT * FROM product_list where pro_id = '".$_GET[id_product]."' group by list_color  ";
                                $st_color = mysql_query($sql_color);
                            ?>
                            
                            <? while($row_color = mysql_fetch_array($st_color)){ ?>
                            <option value="<?=$row_color[list_color];?>" <? if($row_color[list_color] == $_GET[list_color]){echo 'selected';} ?>><?=$row_color[list_color];?></option>
                            <? } ?>
                            </select>
                        </div>

                        <div class="form-group">
                        <label class="col-sm-1 no-padding-right">SIZE: </label>

                        <div class="col-sm-3">
                        
                            <select class="form-control" id="form-field-select-1" name="list_size" required="required" onchange="window.location='?id_product=<?=$_GET[id_product];?>&list_color=<?=$_GET[list_color];?>&list_size='+this.value">		
                            <option value="" selected="selected">--SIZE--</option>
                            <?
                                $sql_size = "SELECT * FROM product_list where pro_id = '".$_GET[id_product]."' and list_color = '".$_GET[list_color]."' group by list_size ";
                                $st_size = mysql_query($sql_size);
                            ?>
                            
                            <? while($row_size = mysql_fetch_array($st_size)){ ?>
                            <option value="<?=$row_size[list_size];?>" <? if($row_size[list_size] == $_GET[list_size]){echo 'selected';} ?>><?=$row_size[list_size];?></option>
                            <? } ?>
                            </select>
                        </div>
                        </div>
						<br><br>
                        <div class="aa-prod-quantity">
                        <?
							$sql_num = "SELECT * FROM product_list where pro_id = '".$_GET[id_product]."' and list_color = '".$_GET[list_color]."' and list_size = '".$_GET[list_size]."' ";
                            $st_num = mysql_query($sql_num);
							$row_num = mysql_fetch_array($st_num);
						?>
                          <input type="hidden" name="txtProductID" value="<?=$row_product["id"];?>">
                          <label class="col-sm-2 no-padding-right">จำนวน : </label>
                          <input class="form-control" min="1" type="number" name="txtQty" value="1" style="width:80px;" max="<?=$row_num[list_amount];?>" onkeyup="javascript:intOnly(this);">
                          <br><br>
                          <p class="aa-prod-category">
                            <font color="#990000">มีสินค้าทั้งหมด : <?=$row_num[list_amount];?> ชิ้น</font>
                          </p>
                        </div>
                        <div class="aa-prod-view-bottom">
                          <input type="submit" class="aa-add-to-cart-btn" value="สั่งซื้อสินค้า">
                        </div>
                    </form>
                    <br><br>
                  </div>
                </div>
              </div>
            </div>

            
            <div style="text-align:center; margin:15px 0;">
              <img src="img/ไซส์เสื้อ.jpeg" alt="ตารางไซส์" style="max-width:60%; height:auto; display:inline-block;">
            </div>

            <div class="aa-product-details-bottom">
              <ul class="nav nav-tabs" id="myTab2">
                <li><a href="#description" data-toggle="tab"><font color="#FFFFFF">รายละเอียดสินค้า</font></a></li>
                <!--<li><a href="#review" data-toggle="tab">Reviews</a></li> -->               
              </ul>

              <!-- Tab panes -->
              <div class="tab-content">
                <div class="tab-pane fade in active" id="description">
                
                <table class="table table-bordered">
                  <tr>
                    <th style="width:30%; text-align:center;">SIZE</th>
                    <th style="width:30%; text-align:center;">COLOR</th>
                    <th style="width:30%; text-align:center;">AMOUNT</th>
                  </tr>
                <?
					$sql_num_list = "SELECT * FROM product_list where pro_id = '".$_GET[id_product]."' ";
                    $st_num_list = mysql_query($sql_num_list);
					while($row_num_list = mysql_fetch_array($st_num_list)){
				?>  
                      <tr>
                        <td style="text-align:center;"><?=$row_num_list[list_size];?></td>
                        <td style="text-align:center;"><?=$row_num_list[list_color];?></td>
                        <td style="text-align:center;"><?=$row_num_list[list_amount];?></td>
                      </tr>
                <?
					}
				?>
                </table>

                  <?=str_replace("picture/editor/","admin/picture/editor/",$row_product['detail_product']);?>

                </div>
                <br><br>
                <div class="tab-pane fade " id="review">
                 <div class="aa-product-review-area">
                   <h4>2 Reviews for T-Shirt</h4> 
                   <ul class="aa-review-nav">
                     <li>
                        <div class="media">
                          <div class="media-left">
                            <a href="#">
                              <img class="media-object" src="img/testimonial-img-3.jpg" alt="girl image">
                            </a>
                          </div>
                          <div class="media-body">
                            <h4 class="media-heading"><strong>Marla Jobs</strong> - <span>March 26, 2016</span></h4>
                            <div class="aa-product-rating">
                              <span class="fa fa-star"></span>
                              <span class="fa fa-star"></span>
                              <span class="fa fa-star"></span>
                              <span class="fa fa-star"></span>
                              <span class="fa fa-star-o"></span>
                            </div>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>
                          </div>
                        </div>
                      </li>
                      <li>
                        <div class="media">
                          <div class="media-left">
                            <a href="#">
                              <img class="media-object" src="img/testimonial-img-3.jpg" alt="girl image">
                            </a>
                          </div>
                          <div class="media-body">
                            <h4 class="media-heading"><strong>Marla Jobs</strong> - <span>March 26, 2016</span></h4>
                            <div class="aa-product-rating">
                              <span class="fa fa-star"></span>
                              <span class="fa fa-star"></span>
                              <span class="fa fa-star"></span>
                              <span class="fa fa-star"></span>
                              <span class="fa fa-star-o"></span>
                            </div>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>
                          </div>
                        </div>
                      </li>
                   </ul>
                   <h4>Add a review</h4>
                   <div class="aa-your-rating">
                     <p>Your Rating</p>
                     <a href="#"><span class="fa fa-star-o"></span></a>
                     <a href="#"><span class="fa fa-star-o"></span></a>
                     <a href="#"><span class="fa fa-star-o"></span></a>
                     <a href="#"><span class="fa fa-star-o"></span></a>
                     <a href="#"><span class="fa fa-star-o"></span></a>
                   </div>
                   <!-- review form -->
                   <form action="" class="aa-review-form">
                      <div class="form-group">
                        <label for="message">Your Review</label>
                        <textarea class="form-control" rows="3" id="message"></textarea>
                      </div>
                      <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" id="name" placeholder="Name">
                      </div>  
                      <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" placeholder="example@gmail.com">
                      </div>

                      <button type="submit" class="btn btn-default aa-review-submit">Submit</button>
                   </form>
                 </div>
                </div>            
              </div>
            </div>
            <!-- Related product -->
              <!-- quick view modal -->                  
              <div class="modal fade" id="quick-view-modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">                      
                    <div class="modal-body">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                      <div class="row">
                        <!-- Modal view slider -->
                        <div class="col-md-6 col-sm-6 col-xs-12">                              
                          <div class="aa-product-view-slider">                                
                            <div class="simpleLens-gallery-container" id="demo-1">
                              <div class="simpleLens-container">
                                  <div class="simpleLens-big-image-container">
                                      <a class="simpleLens-lens-image" data-lens-image="img/view-slider/large/polo-shirt-1.png">
                                          <img src="img/view-slider/medium/polo-shirt-1.png" class="simpleLens-big-image">
                                      </a>
                                  </div>
                              </div>
                              <div class="simpleLens-thumbnails-container">
                                  <a href="#" class="simpleLens-thumbnail-wrapper"
                                     data-lens-image="img/view-slider/large/polo-shirt-1.png"
                                     data-big-image="img/view-slider/medium/polo-shirt-1.png">
                                      <img src="img/view-slider/thumbnail/polo-shirt-1.png">
                                  </a>                                    
                                  <a href="#" class="simpleLens-thumbnail-wrapper"
                                     data-lens-image="img/view-slider/large/polo-shirt-3.png"
                                     data-big-image="img/view-slider/medium/polo-shirt-3.png">
                                      <img src="img/view-slider/thumbnail/polo-shirt-3.png">
                                  </a>

                                  <a href="#" class="simpleLens-thumbnail-wrapper"
                                     data-lens-image="img/view-slider/large/polo-shirt-4.png"
                                     data-big-image="img/view-slider/medium/polo-shirt-4.png">
                                      <img src="img/view-slider/thumbnail/polo-shirt-4.png">
                                  </a>
                              </div>
                            </div>
                          </div>
                        </div>
                        <!-- Modal view content -->
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <div class="aa-product-view-content">
                            <h3>T-Shirt</h3>
                            <div class="aa-price-block">
                              <span class="aa-product-view-price">$34.99</span>
                              <p class="aa-product-avilability">Avilability: <span>In stock</span></p>
                            </div>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Officiis animi, veritatis quae repudiandae quod nulla porro quidem, itaque quis quaerat!</p>
                            <h4>Size</h4>
                            <div class="aa-prod-view-size">
                              <a href="#">S</a>
                              <a href="#">M</a>
                              <a href="#">L</a>
                              <a href="#">XL</a>
                            </div>
                            <div class="aa-prod-quantity">
                              <form action="">
                                <select name="" id="">
                                  <option value="0" selected="1">1</option>
                                  <option value="1">2</option>
                                  <option value="2">3</option>
                                  <option value="3">4</option>
                                  <option value="4">5</option>
                                  <option value="5">6</option>
                                </select>
                              </form>
                              <p class="aa-prod-category">
                                Category: <a href="#">Polo T-Shirt</a>
                              </p>
                            </div>
                            <div class="aa-prod-view-bottom">
                              <a href="#" class="aa-add-to-cart-btn"><span class="fa fa-shopping-cart"></span>ช้อปเลย</a>
                              <a href="#" class="aa-add-to-cart-btn">View Details</a>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>                        
                  </div><!-- /.modal-content -->
                </div><!-- /.modal-dialog -->
              </div>
              <!-- / quick view modal -->   
            </div>  
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- / product category -->


  <!-- Subscribe section -->
  <!-- / Subscribe section -->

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
  <script src="js/jquery.min.js"></script>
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
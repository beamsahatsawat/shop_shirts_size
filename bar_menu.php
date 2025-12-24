<? 
@session_start();
include 'connectDb.php';

 ?>
<section id="menu">
    <div class="container">
      <div class="menu-area">
        <!-- Navbar -->
        <div class="navbar navbar-default" role="navigation">
          <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
              <span class="sr-only">เมนู</span>
              <span class="icon-bar"></span>
              <span class="icon-bar"></span>
              <span class="icon-bar"></span>
            </button>          
          </div>
          <div class="navbar-collapse collapse">
            <!-- Left nav -->
            <ul class="nav navbar-nav">
              <li><a href="index.php">หน้าแรก</a></li>
              <?
			  	$sql_type = "SELECT * FROM product_type_pc where protype_status != 'C' ";
				$st_type = mysql_query($sql_type);
				while($row_type = mysql_fetch_array($st_type)){
			  ?>
              <li><a href="product_all.php?menu=<?=$row_type[protype_id];?>"><?=$row_type[protype_name];?></a></li>
              <? } ?>
            </ul>
          </div><!--/.nav-collapse -->
        </div>
      </div>       
    </div>
  </section>
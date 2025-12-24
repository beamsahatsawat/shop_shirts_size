<div class="navbar-header pull-left">
					<a href="#" class="navbar-brand">
						<small>
							<h1>ร้านเสื้อผ้าออนไลน์</h1>
						</small>
					</a>
				</div>

				<div class="navbar-buttons navbar-header pull-right" role="navigation">
					<ul class="nav ace-nav">
						<li class="light-blue">
							<a data-toggle="dropdown" href="#" class="dropdown-toggle">
								<i class="ace-icon fa fa-user"></i>
								<span class="user-info">
									<?=$_SESSION[fname];?>
								</span>

								<i class="ace-icon fa fa-caret-down"></i>
							</a>

							<ul class="user-menu dropdown-menu-right dropdown-menu dropdown-yellow dropdown-caret dropdown-close">
                            <? if($_SESSION["fname"] != 'ADMIN'){ ?>
								<li>
									<a href="profile_emp.php">
										<i class="ace-icon fa fa-cog"></i>
										จัดการข้อมูลส่วนตัว
									</a>
								</li>
                            <?	} ?>
								<li class="divider"></li>

								<li>
									<a href="../logout.php">
										<i class="ace-icon fa fa-power-off"></i>
										ออกจากระบบ
									</a>
								</li>
							</ul>
						</li>
					</ul>
				</div>
			</div><!-- /.navbar-container -->
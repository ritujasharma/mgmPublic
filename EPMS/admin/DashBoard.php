<?php
require_once("../shared/config.php");
require_once("../shared/shared_files.php");
require_once("../shared/ParamConfig.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$CgCode=$_SESSION['CgCode'];
$UsrName=$_SESSION['UsrName'];
$login_id=$_SESSION['login_id'];
$Uname=get_val("SELECT  uname FROM `CtLogin` WHERE `login_id` = '$login_id' limit 1","uname");
$FcId=get_val("SELECT FcId FROM `CtUserInfo` WHERE `UsrName`='$Uname' limit 1","FcId");
if ($_SESSION['uname']) 
{
    $unmae=$_SESSION['uname'];
}elseif ($_SESSION['login_id']) 
{
    $logId=$_SESSION['login_id'];
    $unmae=get_val("select uname from CtLogin where login_id='$logId' limit 1","uname");
}
if($_SESSION['sturoleid'])
{
    $check_login=$_SESSION['sturoleid'];
}elseif ($_SESSION['UsrRoleId']) {
    $check_login=$_SESSION['UsrRoleId'];
}

function array_chunk_vertical($data, $columns) 
{
    $n = count($data) ;
    $per_column = floor($n / $columns) ;
    $rest = $n % $columns ;

    // The map
    $per_columns = array( ) ;
    for ( $i = 0 ; $i < $columns ; $i++ ) {
        $per_columns[$i] = $per_column + ($i < $rest ? 1 : 0) ;
    }

    $tabular = array( ) ;
    foreach ( $per_columns as $rows ) {
        for ( $i = 0 ; $i < $rows ; $i++ ) {
            $tabular[$i][ ] = array_shift($data) ;
        }
    }

    return $tabular ;
}

$SqlHeadMenu="select menu_id, menu_caption from menu where is_heading=0 and menu_stat=1  order by heading_order";
$ResHeadMenu=fexecute($SqlHeadMenu);
while($GetHeadMenu=mysqli_fetch_array($ResHeadMenu))
{
    extract($GetHeadMenu);
	//echo $menu_caption;
    $ArrMenuCaption[]=$menu_caption;
    $ArrMenuId[]=$menu_id;
}

$SqlQuickaccess="select menu_id, menu_caption,menu_action from menu where menu_stat=1 and Quick_access='1' order by heading_order";
$ResQuickaccess=fexecute($SqlQuickaccess);
while($GetQuickaccess=mysqli_fetch_array($ResQuickaccess))
{
	extract($GetQuickaccess);
	$ArrMenuid[]=$menu_id;
	$ArrMenuAction[]=$menu_action;
    $ArrMenuCaption2[]=$menu_caption;
}
//print_r($ArrMenuAction);

/*menu ends here*/
$CasteSql = "select * from CtCatMaster where PCatId='0' and IsActive='1'";
$ResCaste = fexecute($CasteSql);
while ($GetCaste=mysqli_fetch_array($ResCaste)) {
	extract($GetCaste);
	$ArrCasteId[]=$CatId;
	$ArrCasteName[]=$CatCode;
	//$SqlGetCaste = get_val("select count(*) as num from icrregnforms  where Caste='$CatId'","num");
	//echo $test = $SqlGetCaste . " - " . $CatCode ."<br>";
}
//print_r($ArrCasteName);
unset($ArrCasteIdCnt);
foreach($ArrCasteId as $Index => $SingleCasteId)
{
	$SqlGetCasteCount = get_val("select count(*) as num from icrregnforms  where Caste='$SingleCasteId'","num");
	$ArrCasteIdCnt[]=$SqlGetCasteCount;
	?>
	<!-- <input type="hidden" name="CasteCount[]" value="<? echo  $SqlGetCasteCount; ?>" > -->
	<?
}
//print_r($ArrCasteIdCnt);
$Count=sizeof($ArrCasteIdCnt);
foreach($ArrCasteName as $Index2 => $SingleCasteName){
	 $SqlCasteName =get_val("select CatCode from CtCatMaster where CatCode='$SingleCasteName'","CatCode"); 
	$ArrCastenameCnt[]=$SqlCasteName;
}
/*----------------caste chart ends here-------------------------------------*/

$FacultySql= "select CfFacId, FcDesc from Faculty";
$FacultyRes=fexecute($FacultySql);
while ($GetFaculty=mysqli_fetch_array($FacultyRes)) {
	extract($GetFaculty);
	$ArrFacultyId[]=$CfFacId;
	$ArrFacultyName[]=$FcDesc;	
}
//print_r($ArrFacultyId);
//print_r($ArrFacultyName);
unset($ArrFacultyCount);
foreach ($ArrFacultyId as $key1 => $SingleFacId) {
	$FacultyCount=get_val("select count(CoName) as num from Courses where CfFcId='$SingleFacId'","num");
	$ArrFacultyCount[]=$FacultyCount;
}

//print_r($ArrFacultyCount);
$FacCnt=sizeof($ArrFacultyCount);
unset($ArrFacNameCnt);
foreach ($ArrFacultyName as $key2 => $SingleFacName) {
	$FacultyNameCount =get_val("select FcDesc from Faculty where FcDesc='$SingleFacName'","FcDesc"); 
	$ArrFacNameCnt[]=$FacultyNameCount;
}
//print_r($ArrFacNameCnt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>EDPS</title>
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/MaterialDesign-Webfont/3.5.95/css/materialdesignicons.css"> -->
    <link rel="stylesheet" href="../DashCss/materialdesignicons.min.css">
    <link rel="stylesheet" href="../DashCss/vendor.bundle.base.css">
    <link rel="stylesheet" href="../DashCss/vendor.bundle.addons.css">
    <link rel="stylesheet" href="../DashCss/style.css">
    <link rel="shortcut icon" href="../../images/favicon.png" />
    <script src="https://cdn.zingchart.com/zingchart.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.0/jquery.min.js"></script>

	<style type="text/css">
		.menu-body
		{
			color: #405189;
			font-weight: bold;
			/*-webkit-box-shadow: 0 19px 34px -15px #d2d2f2;*/
		}
		.CardBody
		{	
			-webkit-box-shadow: 0 19px 34px -15px #d2d2f2;
		}
		.NotActive
		{
			opacity: 0.5;
		}
		p.indent{  line-height: 1.8; }
		zing-grid[loading]{height:800px;}
	    canvas {
	        -moz-user-select: none;
	        -webkit-user-select: none;
	        -ms-user-select: none;
	    }
	    .menu-link
	    {
	        display: block!important;
	        font-size: 0.875rem!important;
	        margin-bottom: .5rem!important;
	        line-height: 1.5rem!important;
	        color: #000!important;
	        text-decoration: none!important;
	    }
	    .quick-access
	    {
		    color: #9b9b9b;
		    text-decoration: none!important;
		    background-color: transparent;
            font-size: 14px;
	    }
	    a:hover{ color: #405189;}

	</style>
<script type="text/javascript">
	/*function myFunction() {
	//alert("pooja");
	var hidden = document.getElementsByName("hid[]");
	var x = hidden.length;
	for(var i=0;i<x; i++)
	{
	 //alert(hidden[i].value);
	}
	}*/
</script>
</head>
<body>
	<form name="myform" id="myform">
    <div class="container-scroller">
        <!-- partial:partials/_horizontal-navbar.html -->
        <div class="horizontal-menu">
            <nav class="navbar top-navbar sticky-top col-lg-12 col-12 p-0">
            <div class="container">
                <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
                <a class="navbar-brand brand-logo" href="index.html"><img src="../shared/images/Muhs_Logo.png" alt="logo"/></a>
                <a class="navbar-brand brand-logo-mini" href="index.html"><img src="../shared/images/Muhs_Logo.png" alt="logo"/></a>
                </div>
                <div class="navbar-menu-wrapper d-flex align-items-center">
                    <ul class="navbar-nav mr-lg-2">
                        <li class="nav-item nav-search d-none d-lg-block">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    
                                </div>
                            </div>
                        </li>
                    </ul>
                    <ul class="navbar-nav navbar-nav-right">
                       <!--  <li class="nav-item dropdown mr-4">
                            <a class="nav-link count-indicator dropdown-toggle d-flex align-items-center justify-content-center" id="notificationDropdown" href="#" data-toggle="dropdown">
                                <i class="mdi mdi-bell mx-0"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="notificationDropdown">
                                <p class="mb-0 font-weight-normal float-left dropdown-header">Notifications</p>
                                <a class="dropdown-item preview-item">
                                <div class="preview-thumbnail">
                                    <div class="preview-icon bg-success">
                                    <i class="mdi mdi-information mx-0"></i>
                                    </div>
                                </div>
                                <div class="preview-item-content">
                                    <h6 class="preview-subject font-weight-normal">Application Error</h6>
                                    <p class="font-weight-light small-text mb-0 text-muted">
                                    Just now
                                    </p>
                                </div>
                                </a>
                                <a class="dropdown-item preview-item">
                                <div class="preview-thumbnail">
                                    <div class="preview-icon bg-warning">
                                    <i class="mdi mdi-settings mx-0"></i>
                                    </div>
                                </div>
                                <div class="preview-item-content">
                                    <h6 class="preview-subject font-weight-normal">Settings</h6>
                                    <p class="font-weight-light small-text mb-0 text-muted">
                                    Private message
                                    </p>
                                </div>
                                </a>
                                <a class="dropdown-item preview-item">
                                <div class="preview-thumbnail">
                                    <div class="preview-icon bg-info">
                                    <i class="mdi mdi-account-box mx-0"></i>
                                    </div>
                                </div>
                                <div class="preview-item-content">
                                    <h6 class="preview-subject font-weight-normal">New user registration</h6>
                                    <p class="font-weight-light small-text mb-0 text-muted">
                                    2 days ago
                                    </p>
                                </div>
                                </a>
                            </div>
                        </li> -->
                        <li class="nav-item nav-profile dropdown mr-0 mr-sm-2">
                            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
                                <!-- <img src="../../images/faces/face28.jpg" alt="profile"/> -->
                                <span class="nav-profile-name"><span class="mdi mdi-account"></span>&nbsp;&nbsp;<?echo $Uname;?></span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
                                <a class="dropdown-item" href="../shared/logout.php">
                                <i class="mdi mdi-logout text-primary"></i>
                                Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                    <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="horizontal-menu-toggle">
                        <span class="mdi mdi-menu"></span>
                    </button>
                </div>
            </div>
            </nav>
            <nav class="bottom-navbar">
            <div class="container-fluid">
	                <ul class="nav page-navigation">
	            		<? foreach($ArrMenuId as $Index => $MenuId) 
	            		{
							$MenuCaption=$ArrMenuCaption[$Index];
							$CardPosition=$Index+1;
                            $HMenuIdIndex=$i-1;
                            $HMenuId=$ArrMenuId[$HMenuIdIndex];
                            $IconArr = array( "mdi mdi-cube-outline", "mdi mdi-calendar-text", "mdi mdi-layers", "mdi mdi-checkbox-marked", "mdi mdi-account-check", "mdi mdi-swap-horizontal", "mdi mdi-chart-bar"); 
                            $ArrIcon=$IconArr[$Index];
							$count=get_val("select count(menu_id) as count from menu where is_heading='$HMenuId' order by menu_order","count");
                            $classNav='';
                            if($count >= 7){$classNav = "mega-menu";}?>
		               		<li class="nav-item <?echo $classNav;?>">
			                    <a href="#" class="nav-link">
			                    <i class="<?echo $ArrIcon;?>"></i>&nbsp;&nbsp;
			                    <span class="menu-title"><?echo $MenuCaption; ?></span>
			                    <i class="menu-arrow"></i></a>
				                 <div class="submenu row">
				                    <?for ($i=$CardPosition; $i<=$CardPosition; $i++)
										{ ?>
					                    <!-- <ul class="submenu-item" style="padding: 12px;">
					                        <li class="nav-item"> -->
					                        	<?$HMenuIdIndex=$i-1;
												$HMenuId=$ArrMenuId[$HMenuIdIndex];
												$SqlChildMenu="select menu_caption, menu_id, is_heading, menu_action from menu where is_heading='$HMenuId' order by menu_order";
												$ResChildMenu=fexecute($SqlChildMenu);
												unset($InpArr);
												while ($GetChildMenu=mysqli_fetch_array($ResChildMenu))
												{
													extract($GetChildMenu);
                                                    $InpArr[] = array('caption'=>$menu_caption, 'action'=> $menu_action);
                                                  ?>
					                        	<!-- <a href="<?php echo $menu_action;?>"><?echo $menu_caption; ?></a> -->

					                          <?}
                                                $data = array_chunk_vertical($InpArr, 2);
                                                echo  "<div class='row' style='display: flex;flex-wrap: wrap;margin-right: 15px;margin-left: 15px;'>";
                                                foreach ( $data as $row ) 
                                                {
                                                    if($classNav){echo "<div class='col-md-3'>";}else{echo "<div class='col-md-12'>";}
                                                   // echo "<div class='col-md-3'>";
                                                    foreach($row as $value) 
                                                    {
                                                        echo  "<a class='menu-link' href='".$value['action']."'>".$value['caption']."</a>";
                                                    }
                                                    echo "</div>\r\n" ;
                                                }
                                                echo  "</div>";
                                              ?>
					                       <!--  </li>  
					                    </ul> -->
					                  <?}?>
				                 </div>
		               		 </li>   
	                 <? }?>
	             </ul>
            </div>
           </nav>
        </div>

        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <div class="main-panel">
	            <div class="content-wrapper">
	    			<div class="row">
				<? 
					$SplitPosition=4;
					$ArrMenuSize=sizeof($ArrMenuid);
					foreach($ArrMenuid as $Index => $Menuid) 
					{
						$MenuAction=$ArrMenuAction[$Index];
                        $MenuCaption2=$ArrMenuCaption2[$Index];
						$CardPosition=$Index+1;
				?>
						<div class="col-md-3">
							<div class="menu-body">
								<div class="grid-margin stretch-card" >
									<div class="card border-0" id="CardHead<?echo $CardPosition; ?>">
										<div class="card-body" style="cursor: pointer; padding: 17px;
">
											<div class="d-flex flex-md-column flex-xl-row flex-wrap  align-items-center">
												<div class="icon-rounded-inverse icon-rounded-lg menu-body">
												</div>
												<a class="quick-access" href="<?echo $MenuAction;?>"><? echo $MenuCaption2; ?></a>
											</div>
										</div>  
									</div>
								</div>
							</div>
						</div>
						<script>
							$('#CardHead<? echo $CardPosition; ?>').click(function() {
								// $('#CardBody<? //echo $Index; ?>').slideToggle("slow");
								ShowHideCards(<?echo $CardPosition;?>, <?echo $ArrMenuSize;?>);
							});
						</script>
				<?
					}
				?>
	               </div>
                   <div class="container-fluid" style="margin-left: 15%;">
                    <div class="row">
                        <div id="canvas-holder" class="col-md-8" style="background-color: #FFF;">
                        <canvas id="chart-area"></canvas>
                        </div>
                    </div>  
                    <div class="row">
                        <div id="canvas-holder" class="col-md-8" style="background-color: #FFF;">
                        <canvas id="chart-area2"></canvas>
                        </div>
                    </div>
                    </div> 
        
                    <script type="text/javascript">
                        var randomScalingFactor = function() {
                            return Math.round(Math.random() * 100);
                        };

                        var config = {
                            type: 'doughnut',
                            data: {
                                datasets: [{
                                    data: [
                                        <?for ($i=0; $i<$Count;$i++){ ?>

                                            <?echo $ArrCasteIdCnt[$i]; ?>,
                                        <? } ?>
                                    ],
                                    backgroundColor: [
                                        "#53e2a0", "#dcddc1", "#af342d", "#54120e", "#ed9268", "#e5e1a5", "#7842a5" ,"#b5a7a1", "#ff021b", "#14e0e0","#d2f2f2"
                                        
                                    ],
                                    label: 'Dataset 1'
                                }],
                                labels: [<? $Comma=",";
                                    for ($i=0; $i<$Count;$i++){
                                 ?>
                                    '<?echo $ArrCastenameCnt[$i];?>',
                                <?} ?>]
                            },
                            options: {
                                responsive: true,
                                legend: {
                                    position: 'right',
                                },
                                title: {
                                    display: true,
                                    text: 'Caste'
                                },
                                animation: {
                                    animateScale: true,
                                    animateRotate: true
                                }
                            }
                        };
                         var fac = {
                            type: 'doughnut',
                            data: {
                                datasets: [{
                                    data: [
                                        <?for ($i=0; $i<$FacCnt;$i++){ ?>

                                            <?echo $ArrFacultyCount[$i]; ?>,
                                        <? } ?>
                                    ],
                                    backgroundColor: [
                                        "#53e2a0", "#dcddc1", "#af342d", "#54120e", "#ed9268", "#e5e1a5", "#7842a5" ,"#b5a7a1", "#ff021b", "#14e0e0","#d2f2f2","#46c35f","#E91E63","#6610f2"
                                        
                                    ],
                                    label: 'Dataset 1'
                                }],
                                labels: [<? $Comma=",";
                                    for ($i=0; $i<$FacCnt;$i++){
                                 ?>
                                    '<?echo $ArrFacNameCnt[$i];?>',
                                <?} ?>]
                            },
                            options: {
                                responsive: true,
                                legend: {
                                    position: 'left',
                                },
                                title: {
                                    display: true,
                                    text: 'Faculty'
                                },
                                animation: {
                                    animateScale: true,
                                    animateRotate: true
                                }
                            }
                        };

                        window.onload = function() {
                            var ctx = document.getElementById('chart-area').getContext('2d');
                            var ctxf = document.getElementById('chart-area2').getContext('2d');
                            window.myDoughnut = new Chart(ctx, config);
                            window.myDoughnut = new Chart(ctxf, fac);
                        };
                        var colorNames = Object.keys(window.chartColors);
                  </script>
	             </form>
	            </div>
            <!-- content-wrapper ends -->
                <!-- partial:partials/_footer.html -->
                <footer class="footer">
                    <div class="w-100 clearfix">
                    <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">Powered by SMB Systems Pvt. Ltd.(SMB Group)</span>
                    <!-- <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center"><i class="mdi mdi-heart-outline text-danger"></i></span> -->
                    </div>
                </footer>
            <!-- partial -->
            </div>
            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->

    <!-- plugins:js -->
    <script src="../DashJs/vendor.bundle.base.js"></script>
    <script src="../DashJs/vendor.bundle.addons.js"></script>
    <script src="../DashJs/off-canvas.js"></script>
    <script src="../DashJs/hoverable-collapse.js"></script>
    <script src="../DashJs/template.js"></script>
    <script src="../DashJs/settings.js"></script>
    <script src="../DashJs/todolist.js"></script>
    <script src="../DashJs/dashboard.js"></script>
    <script src="../DashJs/Charts.min.js"></script>
    <script src="../DashJs/utils.js"></script>
    <script src="../DashJs/rocket-loader.min.js"></script>
    <!-- End custom js for this page-->
	<script>
		function ShowHideCards(CardPosition, ArrMenuSize)
		{
			for (var i=0; i<=ArrMenuSize; i++) {
				if(CardPosition!=i)
				{
					$('#CardBody'+i).slideUp("slow");
					$('#CardHead'+i).addClass("NotActive");
				}
			}
			$('#CardHead'+CardPosition).removeClass("NotActive");
			setTimeout(function() { 
				$('#CardBody'+CardPosition).slideToggle("slow", function () {
					if($('#CardBody'+CardPosition).is(':hidden'))
					{
						$('.NotActive').removeClass("NotActive");
					}
				}); 
			}, 500);
		}
	</script>

<!-- <script src="https://ajax.cloudflare.com/cdn-cgi/scripts/a2bd7673/cloudflare-static/rocket-loader.min.js" data-cf-settings="817b45f173c2eb666c514818-|49" defer=""></script> -->

</body>
</html>
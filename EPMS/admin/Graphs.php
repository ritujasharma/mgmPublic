<?php
require_once("../shared/config.php");
require_once("../shared/shared_files.php");

$SqlHeadMenu="select menu_id, menu_caption from menu where is_heading=0 and menu_stat=1  order by heading_order";
$ResHeadMenu=fexecute($SqlHeadMenu);
while($GetHeadMenu=mysqli_fetch_array($ResHeadMenu))
{
    extract($GetHeadMenu);
    $ArrMenuCaption[]=$menu_caption;
    $ArrMenuId[]=$menu_id;
}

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
	</style>
</head>
<body>
	<form name="myform" id="myform">
    <div class="container-scroller">
        <div class="horizontal-menu">
            <nav class="navbar top-navbar col-lg-12 col-12 p-0">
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
                        <li class="nav-item dropdown mr-4">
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
                        </li>
                        <li class="nav-item nav-profile dropdown mr-0 mr-sm-2">
                            <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
                                <span class="nav-profile-name">Don Richards</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
                                <a class="dropdown-item">
                                <i class="mdi mdi-settings text-primary"></i>
                                Settings
                                </a>
                                <a class="dropdown-item">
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
            <div class="container">
            	 <ul class="nav page-navigation">
            	 	<? foreach($ArrMenuId as $Index => $MenuId) 
	            		{
							$MenuCaption=$ArrMenuCaption[$Index];
							 $CardPosition=$Index+1;?>
		            	 	<li class="nav-item">
		            	 		
									 <a href="#" class="nav-link">
				                    <i class="mdi mdi-file-document-box-outline menu-icon"></i>
				                    <span class="menu-title"><?echo $MenuCaption; ?></span>
				                    <i class="menu-arrow"></i></a>
				                     <div class="submenu">
				                     	<?for ($i=$CardPosition; $i<=$CardPosition; $i++)
										{ ?>
				                     	 <ul class="submenu-item">
				                     	 	   <li class="nav-item">
					                     	 		<?$HMenuIdIndex=$i-1;
													$HMenuId=$ArrMenuId[$HMenuIdIndex];
													$SqlChildMenu="select menu_caption, menu_id, is_heading, menu_action from menu where is_heading='$HMenuId' order by menu_order";
													$ResChildMenu=fexecute($SqlChildMenu);
													while ($GetChildMenu=mysqli_fetch_array($ResChildMenu))
													{
														extract($GetChildMenu);
														 ?><a href="#"><?echo $menu_caption; ?></a>
													<? } ?>
				                     	 	   </li>
				                     	 </ul>
			                     	   <?}?>
				                   </div>
		            	 	</li>
            	 	  <? } ?>
            	 </ul>
            </div>
            </nav>
        </div>
 </form>
<br><br><br><br><br><br><br><br><br><br><br>
<br><br><br><br><br><br><br><br><br><br><br>
<br><br><br><br><br><br><br><br><br><br><br>
<footer class="footer">
<div class="w-100 clearfix">
<span class="text-muted d-block text-center text-sm-left d-sm-inline-block">Copyright © 2018 <a href="http://www.urbanui.com/" target="_blank">Urbanui</a>. All rights reserved.</span>
<span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Hand-crafted & made with <i class="mdi mdi-heart-outline text-danger"></i></span>
</div>
</footer>
     
 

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
</body>
</html>
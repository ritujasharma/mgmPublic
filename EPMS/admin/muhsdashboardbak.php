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
echo "<br>";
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
                                <!-- <img src="../../images/faces/face28.jpg" alt="profile"/> -->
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
                <li class="nav-item">
                    <a class="nav-link" href="index.html">
                    <i class="mdi mdi-home-outline menu-icon"></i>
                    <span class="menu-title">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="pages/widgets/widgets.html">
                    <i class="mdi mdi-airplay menu-icon"></i>
                    <span class="menu-title">Widgets</span>
                    </a>
                </li>
                <li class="nav-item mega-menu">
                    <a href="#" class="nav-link">
                    <i class="mdi mdi-puzzle-outline menu-icon"></i>
                    <span class="menu-title">UI Elements</span>
                    <i class="menu-arrow"></i>
                    </a>
                    <div class="submenu">
	                    <div class="col-group-wrapper row">
	                        <div class="col-group col-md-4">
		                        <div class="row">
		                            <div class="col-12">
			                            <p class="category-heading">Basic Elements</p>
			                            <div class="submenu-item">
			                                <div class="row">
				                                <div class="col-md-6">
				                                    <ul>
				                                    <li class="nav-item"><a class="nav-link" href="pages/ui-features/accordions.html">Accordion</a></li>
				                                    <li class="nav-item"><a class="nav-link" href="pages/ui-features/buttons.html">Buttons</a></li>
				                                    <li class="nav-item"><a class="nav-link" href="pages/ui-features/badges.html">Badges</a></li>
				                                    <li class="nav-item"><a class="nav-link" href="pages/ui-features/breadcrumbs.html">Breadcrumbs</a></li>
				                                    <li class="nav-item"><a class="nav-link" href="pages/ui-features/dropdowns.html">Dropdown</a></li>
				                                    <li class="nav-item"><a class="nav-link" href="pages/ui-features/modals.html">Modals</a></li>
				                                    </ul>
				                                </div>
				                                <div class="col-md-6">
				                                    <ul>
				                                    <li class="nav-item"><a class="nav-link" href="pages/ui-features/progress.html">Progress bar</a></li>
				                                    <li class="nav-item"><a class="nav-link" href="pages/ui-features/pagination.html">Pagination</a></li>
				                                    <li class="nav-item"><a class="nav-link" href="pages/ui-features/tabs.html">Tabs</a></li>
				                                    <li class="nav-item"><a class="nav-link" href="pages/ui-features/typography.html">Typography</a></li>
				                                    <li class="nav-item"><a class="nav-link" href="pages/ui-features/tooltips.html">Tooltip</a></li>
				                                    </ul>
				                                </div>
			                                </div>
			                            </div>
		                            </div>
		                        </div>
	                        </div>
	                        <div class="col-group col-md-4">
		                        <div class="row">
		                            <div class="col-12">
			                            <p class="category-heading">Advanced Elements</p>
				                            <div class="submenu-item">
				                                <div class="row">
					                                <div class="col-md-6">
					                                    <ul>
						                                    <li class="nav-item"><a class="nav-link" href="pages/ui-features/dragula.html">Dragula</a></li>
						                                    <li class="nav-item"><a class="nav-link" href="pages/ui-features/carousel.html">Carousel</a></li>
						                                    <li class="nav-item"><a class="nav-link" href="pages/ui-features/clipboard.html">Clipboard</a></li>
						                                    <li class="nav-item"><a class="nav-link" href="pages/ui-features/context-menu.html">Context Menu</a></li>
						                                    <li class="nav-item"><a class="nav-link" href="pages/ui-features/loaders.html">Loader</a></li>
						                                    <li class="nav-item"><a class="nav-link" href="pages/ui-features/slider.html">Slider</a></li>
					                                    </ul>
					                                </div>
					                                <div class="col-md-6">
					                                    <ul>
						                                    <li class="nav-item"><a class="nav-link" href="pages/ui-features/popups.html">Popup</a></li>
						                                    <li class="nav-item"><a class="nav-link" href="pages/ui-features/notifications.html">Notification</a></li>
					                                    </ul>
					                                </div>
				                                </div>
				                          </div>
		                           	</div>
		                       	</div>
                        	</div>
	                        <div class="col-group col-md-4">
		                        <p class="category-heading">Icons</p>
		                        <ul class="submenu-item">
		                            <li class="nav-item"><a class="nav-link" href="pages/icons/flag-icons.html">Flag Icons</a></li>
		                            <li class="nav-item"> <a class="nav-link" href="pages/icons/mdi.html">Mdi icons</a></li>
		                            <li class="nav-item"><a class="nav-link" href="pages/icons/font-awesome.html">Font Awesome</a></li>
		                            <li class="nav-item"><a class="nav-link" href="pages/icons/simple-line-icon.html">Simple Line Icons</a></li>
		                            <li class="nav-item"><a class="nav-link" href="pages/icons/themify.html">Themify Icons</a></li>
		                        </ul>
	                        </div>
                    	</div>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                    <i class="mdi mdi-file-document-box-outline menu-icon"></i>
                    <span class="menu-title">Forms</span>
                    <i class="menu-arrow"></i></a>
                    <div class="submenu">
	                    <ul class="submenu-item">
	                        <li class="nav-item"><a class="nav-link" href="pages/forms/basic_elements.html">Basic Elements</a></li>
	                        <li class="nav-item"><a class="nav-link" href="pages/forms/advanced_elements.html">Advanced Elements</a></li>
	                        <li class="nav-item"><a class="nav-link" href="pages/forms/validation.html">Validation</a></li>
	                        <li class="nav-item"><a class="nav-link" href="pages/forms/wizard.html">Wizard</a></li>
	                        <li class="nav-item"><a class="nav-link" href="pages/forms/text_editor.html">Text Editor</a></li>
	                        <li class="nav-item"><a class="nav-link" href="pages/forms/code_editor.html">Code Editor</a></li>
	                    </ul>
                    </div>
                </li>
                <li class="nav-item mega-menu">
                    <a href="#" class="nav-link">
                    <i class="mdi mdi-finance menu-icon"></i>
                    <span class="menu-title">Data</span>
                    <i class="menu-arrow"></i></a>
                    <div class="submenu">
	                    <div class="col-group-wrapper row">
	                        <div class="col-group col-md-6">
		                       		 <p class="category-heading">Charts</p>
		                        <div class="submenu-item">
		                            <div class="row">
			                            <div class="col-md-6">
			                                <ul>
				                                <li class="nav-item"><a class="nav-link" href="pages/charts/chartjs.html">Chart Js</a></li>
				                                <li class="nav-item"><a class="nav-link" href="pages/charts/morris.html">Morris</a></li>
				                                <li class="nav-item"><a class="nav-link" href="pages/charts/flot-chart.html">Flot</a></li>
				                                <li class="nav-item"><a class="nav-link" href="pages/charts/google-charts.html">Google Chart</a></li>
			                                </ul>
			                            </div>
			                            <div class="col-md-6">
			                                <ul>
				                                <li class="nav-item"><a class="nav-link" href="pages/charts/sparkline.html">Sparkline</a></li>
				                                <li class="nav-item"><a class="nav-link" href="pages/charts/c3.html">C3 Chart</a></li>
				                                <li class="nav-item"><a class="nav-link" href="pages/charts/chartist.html">Chartist</a></li>
				                                <li class="nav-item"><a class="nav-link" href="pages/charts/justGage.html">JustGage</a></li>
			                                </ul>
			                            </div>
		                            </div>
		                        </div>
	                        </div>
	                        <div class="col-group col-md-3">
		                        <p class="category-heading">Table</p>
		                        <ul class="submenu-item">
		                            <li class="nav-item"><a class="nav-link" href="pages/tables/basic-table.html">Basic Table</a></li>
		                            <li class="nav-item"><a class="nav-link" href="pages/tables/data-table.html">Data Table</a></li>
		                            <li class="nav-item"><a class="nav-link" href="pages/tables/js-grid.html">Js-grid</a></li>
		                            <li class="nav-item"><a class="nav-link" href="pages/tables/sortable-table.html">Sortable Table</a></li>
		                        </ul>
	                        </div>
	                        <div class="col-group col-md-3">
		                        <p class="category-heading">Maps</p>
		                        <ul class="submenu-item">
		                            <li class="nav-item"><a class="nav-link" href="pages/maps/mapael.html">Mapael</a></li>
		                            <li class="nav-item"><a class="nav-link" href="pages/maps/vector-map.html">Vector Map</a></li>
		                            <li class="nav-item"><a class="nav-link" href="pages/maps/google-maps.html">Google Map</a></li>
		                        </ul>
	                        </div>
	                    </div>
                    </div>
                </li>
                <li class="nav-item mega-menu">
                    <a href="#" class="nav-link">
                    <i class="mdi mdi-codepen menu-icon"></i>
                    <span class="menu-title">Sample Pages</span>
                    <i class="menu-arrow"></i></a>
                    <div class="submenu">
	                    <div class="col-group-wrapper row">
	                        <div class="col-group col-md-3">
	                        <p class="category-heading">User Pages</p>
	                        <ul class="submenu-item">
	                            <li class="nav-item"><a class="nav-link" href="pages/samples/login.html">Login</a></li>
	                            <li class="nav-item"><a class="nav-link" href="pages/samples/login-2.html">Login 2</a></li>
	                            <li class="nav-item"><a class="nav-link" href="pages/samples/register.html">Register</a></li>
	                            <li class="nav-item"><a class="nav-link" href="pages/samples/register-2.html">Register 2</a></li>
	                            <li class="nav-item"><a class="nav-link" href="pages/samples/lock-screen.html">Lockscreen</a></li>
	                        </ul>
	                        </div>
	                        <div class="col-group col-md-3">
		                        <p class="category-heading">Error Pages</p>
		                        <ul class="submenu-item">
		                            <li class="nav-item"><a class="nav-link" href="pages/samples/error-400.html">400</a></li>
		                            <li class="nav-item"><a class="nav-link" href="pages/samples/error-404.html">404</a></li>
		                            <li class="nav-item"><a class="nav-link" href="pages/samples/error-500.html">500</a></li>
		                            <li class="nav-item"><a class="nav-link" href="pages/samples/error-505.html">505</a></li>
		                        </ul>
	                        </div>
	                        <div class="col-group col-md-3">
		                        <p class="category-heading">E-commerce</p>
		                        <ul class="submenu-item">
		                            <li class="nav-item"><a class="nav-link" href="pages/samples/invoice.html">Invoice</a></li>
		                            <li class="nav-item"><a class="nav-link" href="pages/samples/pricing-table.html">Pricing Table</a></li>
		                            <li class="nav-item"><a class="nav-link" href="pages/samples/orders.html">Orders</a></li>
		                        </ul>
	                        </div>
	                        <div class="col-group col-md-3">
		                        <p class="category-heading">General</p>
		                        <ul class="submenu-item">
		                            <li class="nav-item"><a class="nav-link" href="pages/samples/search-results.html">Search Results</a></li>
		                            <li class="nav-item"><a class="nav-link" href="pages/samples/profile.html">Profile</a></li>
		                            <li class="nav-item"><a class="nav-link" href="pages/samples/timeline.html">Timeline</a></li>
		                            <li class="nav-item"><a class="nav-link" href="pages/samples/news-grid.html">News grid</a></li>
		                            <li class="nav-item"><a class="nav-link" href="pages/samples/portfolio.html">Portfolio</a></li>
		                            <li class="nav-item"><a class="nav-link" href="pages/samples/faq.html">FAQ</a></li>
		                        </ul>
	                        </div>
	                    </div>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                    <i class="mdi mdi-image-filter menu-icon"></i>
                    <span class="menu-title">Apps</span>
                    <i class="menu-arrow"></i></a>
                    <div class="submenu">
	                    <ul class="submenu-item">
	                        <li class="nav-item"><a class="nav-link" href="pages/apps/email.html">Email</a></li>
	                        <li class="nav-item"><a class="nav-link" href="pages/apps/calendar.html">Calendar</a></li>
	                        <li class="nav-item"><a class="nav-link" href="pages/apps/todo.html">Todo List</a></li>
	                        <li class="nav-item"><a class="nav-link" href="pages/apps/gallery.html">Gallery</a></li>
	                    </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="pages/documentation/documentation.html" class="nav-link">
                    <i class="mdi mdi-file-document-box-outline menu-icon"></i>
                    <span class="menu-title">Documentation</span></a>
                </li>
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
					$ArrMenuSize=sizeof($ArrMenuId);
					foreach($ArrMenuId as $Index => $MenuId) 
					{
						$MenuCaption=$ArrMenuCaption[$Index];
						$CardPosition=$Index+1;
				?>
						<div class="col-md-3">
							<div class="menu-body">
								<div class="grid-margin stretch-card" >
									<div class="card border-0" id="CardHead<?echo $CardPosition; ?>">
										<div class="card-body" style="cursor: pointer;">
											<div class="d-flex flex-md-column flex-xl-row flex-wrap  align-items-center justify-content-between ">
												<div class="icon-rounded-inverse icon-rounded-lg menu-body">
													<i class="mdi mdi-arrow-top-right"></i>
												</div>
												<? echo $MenuCaption; ?>
											</div>
										</div>  
									</div>
								</div>
							</div>
						</div>
				<?
						if($CardPosition%$SplitPosition==0)
						{
							for ($i=$CardPosition-3; $i<=$CardPosition; $i++)
							{ 
						?>
								<div class="col-md-12 grid-margin stretch-card" style="display: none;" id="CardBody<? echo $i; ?>">
									<div class="card CardBody ">
										<div class="card-body col-md-12" >
										<p  class="indent"><?
											$HMenuIdIndex=$i-1;
											$HMenuId=$ArrMenuId[$HMenuIdIndex];
											echo $SqlChildMenu="select menu_caption, menu_id, is_heading, menu_action from menu where is_heading='$HMenuId' order by menu_order";
											$ResChildMenu=fexecute($SqlChildMenu);
											while ($GetChildMenu=mysqli_fetch_array($ResChildMenu))
											{
												extract($GetChildMenu);
										?>
												
												<!-- <td style="vertical-align: top;"><p class="card-title"><? echo $menu_caption ;  ?></p></td>	 -->	
												<span class="mdi mdi-chevron-right"></span><? echo $menu_caption. "&nbsp;&nbsp;" ; ?>	
										<?
											}
										?>
											</p>
										</div>
									</div>
								</div>
						<?
							}		
						}
				?>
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
                    <div class="container-fluid">
                    <div class="row">
                        <div id="canvas-holder" class="col-md-6" style="width:40%; background-color: #FFF;">
                        <canvas id="chart-area"></canvas>
                        </div>
                        <div id="canvas-holder" class="col-md-6" style="width:50%; background-color: #FFF;">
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
                                    position: 'top',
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
                                    position: 'bottom',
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
	                 <!-- <div id='CasteChart'></div>
	                <div id='FacultyChart'></div> 
	                <script>
							var myConfig = {
								"type":"ring",
								"title":{
							    	"text":"Caste",
							    	"font-size":12
							  	},

							  	"plot":{
							    	//Use the "slice" attribute to adjust the size of the donut ring.
							    	   "value-box":{
								      "text":"%v",
								      "font-size":10,
								      "font-family":"Georgia",
								      "font-weight":"normal",
								      "rules":[
								        {
								          "rule":"%v > 50",
								          "placement":"in",
								          "offset-r":"50%",
								          "font-color":"white",
								        },
								        {
								          "rule":"%v <= 50",
								          "placement":"out",
								          "font-color":"gray",
								        }
								      ]
							  	},
							  },
							  "tooltip":{
								       "text": "%t: %v (%npv%)",
					                    "font-color": "black",
					                    "font-family": "Georgia",
					                    "text-alpha": 1,
					                    "background-color": "white",
					                    "alpha": 0.7,
					                    "border-width": 1,
					                    "border-color": "#cccccc",
					                    "line-style": "dotted",
					                    "border-radius": "10px",
					                    "padding": "10%",
					                    "placement": "node:out"
								    },
									/*"type": "ring",
						            "title": {
						                "text": "Caste"
						            },
						            "subtitle": {
						                "text": "with placement set to 'center' to show the total pie value",
						                "font-weight": "normal"
						            },
						            "plot": {
						                "value-box": {
						                    "text": "",
						                    "placement": "center",
						                    "font-color": "black",
						                    "font-size": 35,
						                    "font-family": "Georgia",
						                    "font-weight": "normal",
						                    "rules": [{
						                        "rule": "%p != 0",
						                        "visible": false
						                    }]
						                },
						                "tooltip": {
						                    "text": "%t: %v (%npv%)",
						                    "font-color": "black",
						                    "font-family": "Georgia",
						                    "text-alpha": 1,
						                    "background-color": "white",
						                    "alpha": 0.7,
						                    "border-width": 1,
						                    "border-color": "#cccccc",
						                    "line-style": "dotted",
						                    "border-radius": "10px",
						                    "padding": "10%",
						                    "placement": "node:center"
						                },
						                "slice": "50%",
						                "border-width": 1,
						                "border-color": "#cccccc",
						                "line-style": "dotted"
						            },
						            "plotarea": {
						                "margin-top": "12%"
						            },*/
							  	"series":
							  	[
						  		<?
						  			$Comma=",";
							  		for ($i=0; $i<$Count;$i++){
					  					if($i==$Count-1){ $Comma=''; }
					  			?>
										{ values:[<?echo $ArrCasteIdCnt[$i];?>],
											"text":"<? echo $ArrCastenameCnt[$i]; ?>"		
										}
										 <?echo $Comma;?>
							  		<?php } ?>
						  	 	]
							};
							zingchart.render({ 
								id : 'CasteChart', 
								data : myConfig, 
								height: 300, 
								width: "100%" 
							});
					</script>
					<script>
							var myFaculty = {
								"type":"ring",
								"title":{
							    	"text":"Faculty",
							    	"font-size":12
							  	},

							  	"plot":{
							    	//Use the "slice" attribute to adjust the size of the donut ring.
							    	   "value-box":{
								      "text":"%v",
								      "font-size":10,
								      "font-family":"Georgia",
								      "font-weight":"normal",
								      "rules":[
								        {
								          "rule":"%v > 50",
								          "placement":"in",
								          "offset-r":"50%",
								          "font-color":"white",
								        },
								        {
								          "rule":"%v <= 50",
								          "placement":"out",
								          "font-color":"gray",
								        }
								      ]
							  	},
							  },
							  "tooltip":{
								       "text": "%t: %v (%npv%)",
					                    "font-color": "black",
					                    "font-family": "Georgia",
					                    "text-alpha": 1,
					                    "background-color": "white",
					                    "alpha": 0.7,
					                    "border-width": 1,
					                    "border-color": "#cccccc",
					                    "line-style": "dotted",
					                    "border-radius": "10px",
					                    "padding": "10%",
					                    "placement": "node:out"
								    },
								
							  	"series":
							  	[
						  		<?
						  			$Comma=",";
							  		for ($i=0; $i<$FacCnt;$i++){
					  					if($i==$FacCnt-1){ $Comma=''; }
					  			?>
										{ values:[<?echo $ArrFacultyCount[$i];?>],
											"text":"<? echo $ArrFacNameCnt[$i]; ?>"		
										}
										 <?echo $Comma;?>
							  		<?php } ?>
							  		
						  	 	]
							};
							zingchart.render({ 
								id : 'FacultyChart', 
								data : myFaculty, 
								height: 300, 
								width: "100%" 
							});
					</script> -->
	                </form>
	            </div>
            <!-- content-wrapper ends -->
                <!-- partial:partials/_footer.html -->
                <footer class="footer">
                    <div class="w-100 clearfix">
                    <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">Copyright © 2018 <a href="http://www.urbanui.com/" target="_blank">Urbanui</a>. All rights reserved.</span>
                    <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Hand-crafted & made with <i class="mdi mdi-heart-outline text-danger"></i></span>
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
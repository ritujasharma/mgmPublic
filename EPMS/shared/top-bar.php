<!-- Sidebar page start -->
<style type="text/css">
.blink_me 
{
    animation: blinker 1s linear infinite;
    -webkit-animation:  blinker 1s linear infinite;
    -moz-animation:  blinker 1s linear infinite;
    -ms-animation:  blinker 1s linear infinite;
}

@keyframes blinker {
  50% {
    opacity: 0;
  }
}
#notification111 li {
    list-style: square;
    margin-bottom: 2px;
    margin-left: 15px;
    color: #00AAA9 !important;
}
</style>
<link rel="stylesheet" href="../sidebar/css/font-awesome.css"> 
<span class="mobile-right-content"><i class="fa fa-ellipsis-v"></i></span>

<div class="top-bar">
  <div class="logo" style="padding: 0px; width: 55%;" >
    <div class="col-md-2" style="padding-right: 0px;"><img src="<?echo UNIVERSITY_LOGO;?>" class="img-responsive" style="height: 60px; "></div>
    <div class="col-md-10" style="padding-left: 10px;"><h3><?echo UNIVERSITY_NAME;?></h3></div>
  </div>
  <div class="right-content">
    <nav class="my-css navbar-expand-lg navbar-light bg-light">
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">
		
		  <?
		  if($ApiArrOfIndexUrl1[0]=='1')
			{
				?>
				<li class="nav-item dropdown"> 
					<a class="nav-link" href="../shared/logout.php?MODE=Dashboard" id="navbarDropdown" data-placement="bottom" title="Back To IUMS">
					  <i class="fa fa-home"></i>
					</a>
				  </li>
				<?
			}
		  ?>
          <li class="nav-item dropdown "> 
            <span class="nav-link" id="navbarDropdown">
              <span onclick="zoom1" id="zoom1"><a href="" style="color: #00AAA9 !important;"> A </a></span>
              <span onclick="zoom2" id="zoom2"><a href="" style="color: #00AAA9 !important;"> A </a></span>
              <span onclick="zoom3" id="zoom3"><a href="" style="color: #00AAA9 !important;"> A </a></span> 
            </span>
          </li>
          <li class="nav-item dropdown "> 
            <a class="nav-link dropdown-toggle top-noti" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="fa fa-bell"></i>
            </a>
              <!-- mamta -->
            <span id="notificationspan" class="blink_me"></span>
            <div class="dropdown-menu notifications profile-dropdown" aria-labelledby="navbarDropdown">
              <div class="card">
                <div class="card-header">
                  <h4><b>Notifications</b></h4>
                </div>
                <div class="card-body" id="notification111">
                  <ul>
                  <?
                  $NotiDocPath = '../NotificationMaster/';
                  $TodaysDate=date("Y-m-d");
                    $urole=get_val("select role_id from RoleMaster where role_type='LOGIN' and role_id='$check_login' limit 1","role_id");
                    $SqlFetch="select NotifyId, NotiTitle, ReadStat, NotifyFilePath from NotificationMaster where NotifyStat='1' and UsrRole like '%|$urole|%' and ToDate >='$TodaysDate' ORDER BY NotifyId DESC";
                    $ResFetch=fexecute($SqlFetch);
                    $NumCount=fnum_rows($ResFetch);
                    while($GetFetch=farray_fetch($ResFetch))
                    {
                      extract($GetFetch);
                      $ArrNotiId[] = $NotifyId;
                      $ArrReadStat[] = $ReadStat;
                      if (!empty($NotifyFilePath)) { $DocPath = $NotiDocPath.$NotifyFilePath; 
                      $TargetLink = "_BLANK"; }
                      else{ $DocPath = "javascript:void(0)"; $TargetLink = ""; }
                      ?>
                        <li>
                          <a href="<?php echo $DocPath; ?>" target="<?php echo $TargetLink; ?>"><? echo $NotiTitle; ?>
                          </a>
                        </li>
                      <?php
                    }
                    $NotiIds = implode(',', $ArrNotiId);
                    $ReadStats = implode(',', $ArrReadStat);
                  ?>
                  </ul>
                </div>
              </div>
            </div>
          </li>
          <li class="nav-item dropdown "> 
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-globe"></i></a>
            <div class="dropdown-menu notifications profile-dropdown" aria-labelledby="navbarDropdown" id="languages">
              <div class="card">
                <div class="card-header">
                  <h4><b>Languages</b></h4>
                </div>
                <div class="card-body">
					<a href="#en" data-reload onclick="onloadEn()">English</a>
					<br><br>
					<a href="#hin" data-reload onclick="onloadMr()">Marathi</a>
                </div>
              </div>
            </div>
          </li>
          <li class="nav-item dropdown"> 
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-th"></i></a>
            <div class="dropdown-menu notifications profile-dropdown" aria-labelledby="navbarDropdown" id="application">
              <div class="card">
                <div class="card-header">
                  <h4><b>Application</b></h4>
                </div>
                <div class="card-body">
                  <div class="row">
                    <?php
                      //Columns must be a factor of 12 (1,2,3,4,6,12)
                      $numOfCols = 2;
                      $rowCount = 0;
                      $bootstrapColWidth = 12 / $numOfCols;
                    ?>
                    <?
                    for($i=0; $i<sizeof($ArrayOfMenuAutoIds); $i++)
                      {
                        $HeadMenuCaption=$ArrayOfMenuCaption[$i];
                        $HeadMenuAutoIds=$ArrayOfMenuAutoIds[$i];
                        ?>
                        <div class="col-md-<?php echo $bootstrapColWidth; ?>" style="padding-left: 5px; padding-right: 5px;">
                          <div style="clear: both;"></div>
                          <p><b><i class="fa fa fa-folder-open-o"></i> <?php echo $HeadMenuCaption;?></b></p>
                           
                          <?
                          for($k=0; $k<sizeof($ArrayOfChildMenuAutoIds); $k++)
                          {
                            if($HeadMenuAutoIds==$ArrayOfChildMenuHeadIds[$k])
                            {
                              $ChildMenuCaption=$ArrayOfChildMenuCaption[$k];
                              $ChildMenuActions=$ArrayOfChildMenuActions[$k];
                              ?>
                                <p><a href="<?php echo $ChildMenuActions;?>"  style="padding-left: 15px;"><?php echo $ChildMenuCaption;?></a></p>
                              <?
                            } 
                          } 
                          ?>
                          </div>
                        <?
                        $rowCount++;
                        if($rowCount % $numOfCols == 0) echo '</div><div class="row">';
                      }
                    ?>
                    
                  </div>
                </div>
              </div>
            </div>
          </li>
          <li class="nav-item dropdown "> 
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-user"></i></a>
            <div class="dropdown-menu notifications profile-dropdown" aria-labelledby="navbarDropdown">
              <div class="card">
                <div class="card-header">
                  <div class="user-pic col-sm-2 " style="padding-left:0px; float: left;">
                    <span>
                      <i class="fa fa-user"></i>
                    </span>
                  </div>
                  <div class="user-name col-sm-10" style="padding-left:0px;" >
                    <center><h4 style="font-size: 15px; font-weight:bold"><?php echo $unmae;?></h4></center>
                  </div>
                </div>
                <div style="clear: both;"></div>
                <div class="card-body">
                  <ul>
                    <!-- <li><span><i class="fa fa-user"></i></span> My Profile</li>
                    <li><span><i class="fa fa-lock"></i></span> Change Password</li>
                    <li><span><i class="fa fa-question-circle"></i></span> Help </li> -->
					<?php
					if($ApiArrOfDashboardUrl1[0]!='1')
					{
						$LogoutCaption=" Logout";
						$LogoutUrl="../shared/logout.php?LoginType=".$check_login;
					}
					else
					{
						$LogoutCaption=" Go to IUMS";
						$LogoutUrl="../shared/logout.php?MODE=Dashboard";
					}
					?>
                    <li><a href='<? echo $LogoutUrl; ?>'><span><i class="fa fa-sign-out"></i></span><?php echo $LogoutCaption; ?></a></li>
                  </ul>
                </div>
              </div>
            </div>
          </li>
        </ul>
      </div>
    </nav>
  </div>
</div>
<?php 
if (isset($_SESSION['UsrRoleId'])) { $RoleId = $_SESSION['UsrRoleId']; }
elseif (isset($_SESSION['UserRole'])) { $RoleId = $_SESSION['UserRole']; }
?>
<form name="notiForm" id="notiForm" method="POST">
  <input type="hidden" name="notiId" id="notiId" value="<?php echo $NotiIds; ?>" >
  <input type="hidden" name="UserRole" id="UserRole" value="<?php echo $RoleId; ?>" >
</form>

<script type="text/javascript">
  // var nnn = $("#notification111 p").length;
  <?php 
    // $NumCount = 0;
    if ($NumCount > 0) 
    { 
        ?>$("#notificationspan").addClass("blink_me");<?php
    }
    else
    {
        ?>$("#notificationspan").removeClass("blink_me");<?php
    } 
  ?>
  $("#notificationspan").text('<?php echo $NumCount; ?>');
</script>
<script type="text/javascript">
  $(".mobile-right-content").click(function(){
    $(".right-content").addClass("right-content-mobile");
    $(".right-content-mobile").toggleClass("right-content-mobile11");
  });

  $(".top-noti").focusout(function()
  {
    ajax_combo3("../shared/shared_files.php","#notiForm","#notiRead","","","ReadNoti");
    // $(this).css("background-color", "red");
  });
</script>
<?php
// if notification is read then stop blinking
if (!empty(strpos($ReadStats,$_SESSION['UserRole'])) OR !empty(strpos($ReadStats,$_SESSION['UsrRoleId'])))
{
    ?>
    <script type="text/javascript">
        $("#notificationspan").removeClass('blink_me');
        $("#notificationspan").text('0');
    </script>
    <?php
}
?>
<div style="clear: both;"></div>
<div id="notiRead"></div>

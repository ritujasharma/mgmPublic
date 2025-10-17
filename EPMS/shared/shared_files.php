<?php
header("X-Frame-Options: DENY"); //Clickjacking Protection
header("X-XSS-Protection: 1; mode=block"); //Cross Server Scripting Prevention
header('X-Content-Type-Options: nosniff'); //Phishing Prevention

require_once("../shared/config.php");

//Arrays Of Condition Id and their respective Condition Php Pages (For Work Flow Eligibility)
$CondIdsArrr=$_SESSION['CondIdsArrr'];
$CondPhpArrr=$_SESSION['CondPhpArrr'];

require_once("../shared/funclib/func_fetch.php");
require_once("../shared/ParamConfig.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/combo.php");
require_once("../shared/table_config.php");
require_once("../shared/CustomFunctions.php");
require_once("../shared/ResProFunctions.php");
require_once("../shared/BarcodeFunctions.php");
require_once("../shared/ApiFunctions.php");
require_once("../admin/form_post.php");
if($ShowHeader=='1')
{
    require_once("../shared/header_menu2.php");
    if(!$_SESSION['login_id'])
    {
        $message="Kindly Login Again, Session Timeout...!";
        alert_fail('../shared/logout.php', $message);
        exit();
    }
}

if($ShowPagination=='1')
{
	require_once("../shared/pagination.class.php");
}

$CourseCaption="Course";
$CollegeCaption="College";
$FacTitle = "Faculty";
$CoLevelTitle = "Course Level";
if(COURSE_CAPTION!='' and COURSE_CAPTION!='COURSE_CAPTION'){ $CourseCaption=COURSE_CAPTION; }
if(COLLEGE_CAPTION!='' and COLLEGE_CAPTION!='COLLEGE_CAPTION'){ $CollegeCaption=COLLEGE_CAPTION; }
if(FACULTY_CAPTION!='' and FACULTY_CAPTION!='FACULTY_CAPTION'){ $FacTitle=FACULTY_CAPTION; }
if(CO_LVL_CAPTION!='' and CO_LVL_CAPTION!='CO_LVL_CAPTION'){ $CoLevelTitle=CO_LVL_CAPTION; }

// To show college code with college in combo for batu instance
// show only those branches that is assigned to that particular college
if($_SESSION['CgId']!='')
{ 
    $CollegeCondi = " and CfCgId='".$_SESSION['CgId']."'"; // For College Login...

    // For BATU Only
    if (PARAM_CONFIG_MODE == 'BATU') 
    {
        $HideElementsBATU = "hideEle";
        $HideElementsForOther = "";
    }
    else{ $HideElementsBATU = ''; $HideElementsForOther = "hideEle"; }
}
else
{
    if (!empty($sel_college)) 
    {
        // if in college combo all is selected
        if (sizeof(explode('|', $sel_college)) > 1) { $CollegeCondi = ''; }
        else{ $CollegeCondi = " and CfCgId='$sel_college'"; }
    }
    if (!empty($NewCollege)) 
    {
        $CollegeCondi = " and CfCgId='$NewCollege'";
    }
}


if (PARAM_CONFIG_MODE == 'BATU') 
{ 
    $ShowClgCode = '1';
    $SeatNoTitle = 'Unique no.';
    
    $PrnRgTitle = 'PR No.';
    $BranchCondition=" and CfBrId in (select CfBrId from cocolleges where SnNo='$sel_session' $CollegeCondi and CfCoId='$sel_course' and EntryStat='1')";
}
elseif (PARAM_CONFIG_MODE == 'MUHS') 
{ 
    $ShowClgCode = '1';
    
    $SeatNoTitle = 'Seat no.';
    $PrnRgTitle = 'PR No.';
}
elseif (PARAM_CONFIG_MODE == 'SSUHS') 
{ 
    $SeatNoTitle = 'Roll No.';
    $PrnRgTitle = 'Reg No./PRN';
}
else
{ 
    $ShowClgCode = '';
    $SeatNoTitle = 'Seat no.';
    $PrnRgTitle = 'PR No.';
}

if($DisableSqlCheckInjection!='1')
{
    $ArrOfPostVariables=$_POST;
    SqlInjectionChk($ArrOfPostVariables,$ArrOfPostAlerts,'2');
}


if($ShowFooter=='1')
{
?>
<footer id="main">
    <?php require_once("../shared/footer.php"); ?>
</footer>
<?php
}

// Notification check ajax call from top-bar.php
if ($_REQUEST['spcl_value'] == 'ReadNoti') 
{
    $ArrNotiIds = explode(',', $notiId);

    $CheckReadStatus = get_val("SELECT ReadStat FROM `NotificationMaster` WHERE NotifyId IN ( '" . implode($ArrNotiIds, "', '") . "' )", "ReadStat");
    if (empty($CheckReadStatus)) 
    {
        // if no one read
        $ReadBy = "|".$UserRole."|";
    }
    else
    {
        // if read by more than one
        $ReadBy = $CheckReadStatus.$UserRole."|";
    }

    $AlreadyReadBy = array_filter(explode('|', $CheckReadStatus));
    if (!in_array($UserRole,$AlreadyReadBy))
    {
        echo $SqlUpdate = "UPDATE NotificationMaster SET ReadStat = '$ReadBy' WHERE NotifyId IN ( '" . implode($ArrNotiIds, "', '") . "' )";
        $ResUpdate = fexecute($SqlUpdate);
        if ($ResUpdate) 
        {
            ?>
            <script type="text/javascript">
                $("#notificationspan").removeClass('blink_me');
                $("#notificationspan").text('0');
            </script>
            <?php
        }
    }
}
?>
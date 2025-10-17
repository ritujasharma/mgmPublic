<?
session_start();
$CgId=$_SESSION['CgId'];
$login_id=$_SESSION['login_id'];
$CfFcId=$_SESSION['CfFcId'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
?><script>$("#Entpdf").prop("disabled", true);</script><?
$ShowStudListFunc='ajax_combo3("AdmissionConfirmSave.php","#AdmissionConfirm","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $sel_college=$CgId;
    $ShowStudListFunc='ajax_combo3("AdmissionConfirmSave.php","#AdmissionConfirm","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='AdmMode')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_session","sel_faculty","sel_course","sel_branch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AdmissionConfirmSave.php","#AdmissionConfirm","#TdCourse","",".body_overlay","Faculty")');
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_course","sel_branch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course(" and CoAdmMode='$AdmMode'","1","0","","form-control input-sm chosen",$disabled,$ShowStudListFunc);
}
elseif($_REQUEST['spcl_value']=='Course1')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_college","sel_branch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$sel_session')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$sel_session')";

    }
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("AdmissionConfirmSave.php","#AdmissionConfirm","#TdBranch","",".body_overlay","Course2")');
    ?>
		<script type="text/javascript">
            $("<option value='All'>All Colleges</option>").insertAfter("#sel_college option:first");
            $(".chosen").chosen();
		</script>
	<?
}
elseif($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_branch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AdmissionConfirmSave.php","#AdmissionConfirm","#AdmissionConfirmList","",".body_overlay","AdmissionConfirmList")');
}
elseif($_REQUEST['spcl_value']=='AdmissionConfirmList')
{
    ?><script>$(".abc").hide();$("#Entpdf").prop("disabled", false);</script><?
    if($sel_branch!='')
    {
        ?><script>$(".abc").show();$("#Entpdf").prop("disabled", false);</script><?
        include("AdmissionConfirmTbl.php");
    }
}
elseif($_REQUEST['spcl_value']=='Save')
{
    foreach($ArrAllColleges as $AKey => $SingleCgId)
    {
        unset($AllStudentList);
        unset($AllStudentUniqueId);
        unset($AllStudentMobileNo);
        unset($StudentList);

        $AllStudentList=$_REQUEST['AllStudentList'.$SingleCgId];
        $AllStudentUniqueId=$_REQUEST['AllStudentUniqueId'.$SingleCgId];
        $AllStudentMobileNo=$_REQUEST['AllStudentMobileNo'.$SingleCgId];
        $StudentList=$_REQUEST['StudentList'.$SingleCgId];
        foreach($AllStudentList as $Key => $SingleStud)
        {
            $StuUniqId=$AllStudentUniqueId[$Key];
            $StuMobNo=$AllStudentMobileNo[$Key];
            if(in_array($SingleStud,$StudentList)) 
            {
				$EmId=get_val("select EmId from Exams where CfBrId='$sel_branch' and CfCoId='$sel_course' and EmSrNo='1' limit 1","EmId");
				if($EmId==0 or $EmId=='')
				{
					?><script>ajax_combo3("AdmissionConfirmSave.php","#AdmissionConfirm","#AdmissionConfirmList","",".body_overlay","AdmissionConfirmList");</script><?
					new_alert('fa fa-warning', 'WARNING', 'Please Define Exam Master...!', 'Red', 'close','','','');
					exit();
				}
				
				$CfLevelId=get_val("select CfLevelId from Courses where CfCoId='$sel_course' limit 1","CfLevelId");
				
				$SqlAcad="INSERT INTO `TabStuAcademic`(`StuUniqId`, `StuAdmType`, `StuAcadFacId`, `StuAcadCoLvl`, `StuAcadCoId`, `StuAcadBrId`, `StuAcadEmId`, `StuAcadCgId`, `StuStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$StuUniqId', '1', '$sel_faculty', '$CfLevelId', '$sel_course', '$sel_branch', '$EmId', '$SingleCgId', '1', 'E', '$login_id', '$CurrentTime')";
				$ResAcad=fexecute($SqlAcad);
				
				// Transfer Student From Pre Admission Approval To Post Admission Approval...
				$UWrkFlwPId=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='2' and WrkFlwOrder='2' limit 1","WrkFlwPId");
				$UpdTabStuPersonal="UPDATE `TabStuPersonal` SET `StuWrkFlwMode` = '2', `EntryRemark` = '', `EntryStat` = '$UWrkFlwPId', `RejectStat` = 'N' WHERE `StuUniqId` = '$StuUniqId' LIMIT 1";
				$ResTabStuPersonal=fexecute($UpdTabStuPersonal);
                
                if($ResAcad)
                {
                    if($AdmMode==2)
                    {
                        $Upd="update CtMeritPrefMaster set AllotIcr='2' where MeritPrefId='$SingleStud' limit 1";
                    }
                    elseif($AdmMode==3)
                    {
                        $Upd="update CtCetAllotMaster set AllotIcr='2' where AllotId='$SingleStud' limit 1";
                    }
                    $ResUpd=fexecute($Upd);
                    
					$CgName=get_val("select CgName from Colleges where CgId='$SingleCgId' limit 1","CgName");
                    
					// Format Of Text Message...
                    $TextMessage=rawurlencode("Dear Candidate, Your Admission Is Confirmed In ".$CgName." College. From: ". MSG_SENDER .".");
					TEXT_MSG($StuMobNo, $TextMessage);
    
                    // Format Of Email Message...
                    /* $Subject="Merit Based Admission";
                    $EmailMessage=
                    "Dear Candidate,
    
                    Greetings From ". UNIVERSITY_TITLE .".
                    Your Admission Is Confirmed In ".$CgName." College.
    
                    From,
                    ". EMAIL_SENDER ."."; */
    
                    // EMAIL_MSG($StuEmailId,$SenderEmail,$SenderName,$Subject,$EmailMessage,$Path,$FileName);
                }
            }
        }
    }
    
    ?><script>ajax_combo3("AdmissionConfirmSave.php","#AdmissionConfirm","#AdmissionConfirmList","",".body_overlay","AdmissionConfirmList");</script><?

   
    if($ResAcad)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Student Admission Confirmed Successfully In Alloted College...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Confirm Student Admission...!', 'Red', 'close','','','');
        exit();
    }
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
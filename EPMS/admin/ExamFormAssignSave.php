<!-- ExamFormAssignSave.php -->
<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
?><script>$(".abc").hide();</script><?php

// if not college login then show college combo after course 
$ShowStudListFunc='ajax_combo3("ExamFormAssignSave.php","#ExamFormAssign","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
	// if college login then donot show college combo after course show branch 
    $ShowStudListFunc='ajax_combo3("ExamFormAssignSave.php","#ExamFormAssign","#TdCollegeUser","",".body_overlay","Course2")';
}
elseif($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty","sel_course","UserId"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element){ ?><script>$("#<?echo $Element;?>").val("");</script><?php }

    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExamFormAssignSave.php","#ExamFormAssign","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}
elseif($_REQUEST['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty","sel_course","UserId"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element){ ?><script>$("#<?echo $Element;?>").val("");</script><?php }

    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ExamFormAssignSave.php","#ExamFormAssign","#TdCourse","",".body_overlay","Faculty")');
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course","UserId"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element){ ?><script>$("#<?echo $Element;?>").val("");</script><?php }

    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc);
}
elseif($_REQUEST['spcl_value']=='Course1')
{
    $ArrBlank=["UserId"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element){ ?><script>$("#<?echo $Element;?>").val("");</script><?php }

    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("ExamFormAssignSave.php","#ExamFormAssign","#TdCollegeUser","",".body_overlay","Course2")');
    ?>
		<script type="text/javascript">
			$(".chosen").chosen();
		</script>
	<?php
}
elseif($_REQUEST['spcl_value']=='Course2')
{
    $ArrBlank=["UserId"];
    foreach($ArrBlank as $Element){ ?><script>$("#<?echo $Element;?>").val("");</script><?php }
    // a.UsrRole='R1' or ( R77 -- mark entry user )
    SelectUser(" and ( a.UsrRole='R77' ) and a.CgId='$sel_college'","1","form-control input-sm",'UserId','ajax_combo3("ExamFormAssignSave.php","#ExamFormAssign","#StudentList","",".body_overlay","User")',$compl,"User",$disabled);
}
elseif($_REQUEST['spcl_value']=='User')
{
    $ArrCompulsory=["sel_session","ExmId","sel_faculty","sel_course","UserId"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }

    foreach ($ArrCompulsory as $ComIndex => $HtmlElement) 
    {
    	if ($$HtmlElement == '')
    	{
    		new_alert('fa fa-warning', 'WARNING', 'Please Select All Fields...!', 'Red', 'close');
        	exit();
    	}
    }
    ?><script>$(".abc").show();</script><?php
    include("ExamFormAssignTbl.php");
}
elseif($_REQUEST['spcl_value']=='SaveEmFormAssignment')
{
    $ArrUserIdLogId=array_filter(explode("-",$UserId));
    $CtUserInfoAutoId = $ArrUserIdLogId[0];
    $UserLoginId = $ArrUserIdLogId[1];

    foreach($ArrEmIds as $Index => $SingleEmId)
    {
    	$BrId = $ArrBrIds[$Index];
    	// Get already checked
		$CheckAssigned = get_val("SELECT EfaEmId FROM CtExamFormAssign WHERE EfaUserId = '$CtUserInfoAutoId' AND EfaLoginId = '$UserLoginId' AND EfaSnNo = '$sel_session' AND EfaExmId = '$ExmId' AND EfaBrId = '$BrId' AND EfaEmId = '$SingleEmId' AND EfaCgId ='$sel_college' LIMIT 1","EfaEmId");
		if ($CheckAssigned != '')
		{
			// if checked value get un-checked then set state = 0 otherwise 1
			if (!in_array($SingleEmId, $EmFormAssign)){ $State = 0; }
			else{ $State = 1; }

            // if assigned right un-assigned then check if that user hase approve any student or not
            if ($State == 0) 
            {
                $GetApprovedCnt = get_val("SELECT ApprovedCount FROM CtExamFormAssign WHERE EfaUserId = '$CtUserInfoAutoId' AND EfaLoginId = '$UserLoginId' AND EfaSnNo = '$sel_session' AND EfaExmId = '$ExmId' AND EfaBrId = '$BrId' AND EfaEmId = '$SingleEmId' AND EfaCgId ='$sel_college' LIMIT 1","ApprovedCount");
                if ($GetApprovedCnt != 0) 
                {
                    $UserCondi = " and a.CgId='$sel_college'";
                    $SqlUserName = "SELECT concat(a.Fname,' ',a.Mname,' ',a.Lname) as UserFullName, a.Id as CtUserId FROM `CtUserInfo` as a inner join CtLogin as b on a.UsrName=b.uname where a.IsActive='1' $UserCondi and a.id = '$CtUserInfoAutoId'";
                    $UserNm = get_val($SqlUserName,"UserFullName");
                    $ShowMsg = "Selected user ". $UserNm ." has approved students, please un-approve students to un-assign right...!";
                   new_alert('fa fa-warning', 'Warning', $ShowMsg, 'Red', 'close','','','','');
                    ?>
                    <script>
                        ajax_combo3("ExamFormAssignSave.php","#ExamFormAssign","#StudentList","",".body_overlay","User")
                    </script>
                    <?php
                   exit;
                }
            }
			$SqlUpdateMarksEntryUser="UPDATE CtExamFormAssign SET EfaStat=$State WHERE EfaExmId='$ExmId' AND EfaBrId = '$BrId' AND EfaEmId='$SingleEmId' AND EfaUserId='$CtUserInfoAutoId' AND EfaLoginId='$UserLoginId' LIMIT 1";
			    $ResUpdateMarksEntryUser=fexecute($SqlUpdateMarksEntryUser);
		}
		else
		{
			// if check box is checked then insert
			if (in_array($SingleEmId, $EmFormAssign)) 
			{
	        	$SqlExamFormAssign = "INSERT INTO `CtExamFormAssign` (`EfaSnNo`, `EfaExmId`, `EfaBrId`, `EfaEmId`, `EfaCgId`, `EfaUserId`, `EfaLoginId`, `EfaStat`, `EntryStat`, `EntryTime`, `EntryBy`) VALUES ('$sel_session', '$ExmId', '$BrId', '$SingleEmId', '$sel_college', '$CtUserInfoAutoId', '$UserLoginId', '1', 'E', '$CurrentTime', '$login_id')";
	        	$ResExamFormAssign=fexecute($SqlExamFormAssign);
        	}
		}
    }

    ?><script>ajax_combo3("ExamFormAssignSave.php","#ExamFormAssign","#StudentList","",".body_overlay","ShowSubjectMaster");</script><?
    if($ResExamFormAssign OR $ResUpdateMarksEntryUser)
    {
        new_alert('fa fa-check', 'Success', 'Exam Form Assignement Done Successfully...!', 'Green', 'close','','','','');
    	?>
    	<script>
    		ajax_combo3("ExamFormAssignSave.php","#ExamFormAssign","#StudentList","",".body_overlay","User")
    	</script>
    	<?php
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Marks Entry User Assignement Failed...!', 'Red', 'close','','','','');
    	?>
    	<script>
    		ajax_combo3("ExamFormAssignSave.php","#ExamFormAssign","#StudentList","",".body_overlay","User")
    	</script>
    	<?php
        exit();
    }
}
?>
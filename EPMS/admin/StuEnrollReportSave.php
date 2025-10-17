<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclValue=$_REQUEST['spcl_value'];
if($_SESSION['CgId']!='')
{ 
	$sel_college=$_SESSION['CgId']; // For College Login...
}

?><script>$("#Entpdf").hide();$(".abc").hide();</script><?php

if($SpclValue=="Session")
{
    $ArrBlank=["FacId", "sel_level", "sel_course", "sel_branch", "EmId"];
    if ($Mode == 'transfer') { array_push($ArrBlank,"NewCollege", "NewBranch", "NewExam"); }

    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><?php }
}
elseif($SpclValue=="Faculty")
{
    $ArrBlank=["sel_level", "sel_course", "sel_branch", "EmId"];
    if ($Mode == 'transfer') { array_push($ArrBlank,"NewCollege", "NewBranch", "NewExam"); }
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><?php }
}
elseif($SpclValue=="CoLevel")
{
    $ArrBlank=["sel_course", "sel_branch", "EmId"];
    if ($Mode == 'transfer') { array_push($ArrBlank,"NewCollege", "NewBranch", "NewExam"); }
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><?php }

    $condition="where CfLevelId='$sel_level' and CfFcId='$FacId'";
    if($_SESSION['CgId']!='')
    {
       $condition=$condition." and CfCoId in (select CfCoId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCgId='$sel_college' and EntryStat='1')";
    }
    if($_SESSION['CgId']=='')
    { 
        select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#DivCollege","",".body_overlay","ShowCollege");',"","","","",$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive);
        $condition="";
        }
    else
    {
        select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#DivBranch","",".body_overlay","College");',"","","","",$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive);
    }
}
elseif($SpclValue=="College")
{
    $ArrBlank=["sel_branch", "EmId"];
    if ($Mode == 'transfer') { array_push($ArrBlank,"NewCollege", "NewBranch", "NewExam"); }

    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><?php }
    
    // BranchCondition defined in shared_files.php 
    // echo $BranchCondition;
    select_branch("1","","","form-control input-sm",$disabled,$BranchCondition,'ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#DivExam","",".body_overlay","Branch")',"",'',"1","");

}
elseif($SpclValue=="Branch")
{
    $ArrBlank=["EmId"];
    if ($Mode == 'transfer') { array_push($ArrBlank,"NewCollege", "NewBranch", "NewExam"); }

    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><?php }
    if(!empty($SpclId) and  $SpclId!='undefined'){ $Condition="and CfBrId='$SpclId'"; }
    $Condition=$Condition." and (EmSrNo='1' or EmLatEntry='Y')";
    select_exam("1","","","form-control input-sm",$disabled,$Condition,'ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#SaveMessage","",".body_overlay","Exam");',$label,"","0","");
}
elseif($SpclValue=="Exam")
{
    $ArrBlank=[];
    if ($Mode == 'transfer') { array_push($ArrBlank,"NewCollege", "NewBranch", "NewExam"); }
    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><?php }

    if($_SESSION['CgId']=='')
    {
        ?>
        <!-- <script>ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#ShowStudList","",".body_overlay","ShowStudList");</script> -->
        <?
    }
    elseif($_SESSION['CgId']!='')
    {
        ?>
        <!-- <script>ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#ShowStudList","",".body_overlay","ShowStudList");</script> -->
        <?
    }
}
elseif($SpclValue=="ShowCollege")
{
    $ArrBlank=["sel_college","sel_branch", "EmId"];
    if ($Mode == 'transfer') { array_push($ArrBlank,"NewCollege", "NewBranch", "NewExam"); }

    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><?php }
    $SnSrNo=GetSnSrNo($sel_session);
	$GetRecentSnNo=get_val("SELECT SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnSrNo<='$SnSrNo' and EntryStat='1' order by id desc limit 1","SnNo");
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $Condition=" where CfFcId='$FacId' and CgId In (SELECT CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo' and EntryStat='1')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $Condition=" where CfFcId like '%|$FacId|%' and CgId in (SELECT CfCgId from cocolleges where SnNo='$GetRecentSnNo' and CfIntkLvl='2' and CfCoId='$sel_course' and CfLevelId='$sel_level' and EntryStat='1')";
    }
    // ShowClgCode defined in shared_files.php 
    select_college("1","","","form-control input-sm chosen",$disabled,$Condition,"",'ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#DivBranch","",".body_overlay","College")','',$AllId,$AllLabel,$ShowClgCode,"","");
    $Condition="";

    ?>
    <!-- If faculty login then after course selection show that course branch only -->
    <script type="text/javascript">
        ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#DivBranch","",".body_overlay","College");
        // Ajax call for transfer student college combo
        ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#TransferDivCollege","",".body_overlay","TransferCollege");
    </script>
    <?php
}
elseif($SpclValue=="TransferExam")
{
    if ($sel_branch == $NewBranch) 
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Different Branch...!', 'Red', 'close');
        ?><script>$("#NewBranch").val("");</script><?php
        die();
    }
    $ArrBlank=["NewExam"];
    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><?php }
    $sel_branch = '';
    $ExamCondi = "  and CfBrId='$NewBranch' and (EmSrNo='1' or EmLatEntry='Y')";
    select_exam("1","","","form-control input-sm",$disabled,$ExamCondi,'ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#TransferStuMessage","",".body_overlay","NewExam")',$label,"NewExam","0","");
    ?>
    <!-- <script>ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#ShowStudList","",".body_overlay","ShowStudList");
    </script> -->
    <?php
}
elseif($SpclValue=="NewExam")
{
    ?>
    <script>ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#ShowStudList","",".body_overlay","ShowStudList");</script>
    <?php
}
elseif($SpclValue=="TransferBranch")
{
    $ArrBlank=["NewBranch", "NewExam"];
    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><?php }
    
    // BranchCondition defined in shared_files.php 
    // echo $BranchCondition;
    select_branch("1","","","form-control input-sm",$disabled,$BranchCondition,'ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#TransferDivExam","",".body_overlay","TransferExam")',"",'',"1","NewBranch");
    ?>
    <!-- <script>ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#ShowStudList","",".body_overlay","ShowStudList");</script> -->
    <?php
}
elseif($SpclValue=="TransferCollege")
{
    $SnSrNo=GetSnSrNo($sel_session);
    $GetRecentSnNo=get_val("SELECT SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnSrNo<='$SnSrNo' and EntryStat='1' order by id desc limit 1","SnNo");
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $Condition=" where CfFcId='$FacId' and CgId In (SELECT CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo' and EntryStat='1')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $Condition=" where CfFcId like '%|$FacId|%' and CgId in (SELECT CfCgId from cocolleges where SnNo='$GetRecentSnNo' and CfIntkLvl='2' and CfCoId='$sel_course' and CfLevelId='$sel_level' and EntryStat='1')";
    }
    // ShowClgCode defined in shared_files.php 
    select_college("1","","","form-control input-sm chosen",$disabled,$Condition,"",'ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#TransferDivBranch","",".body_overlay","TransferBranch")','',$AllId,$AllLabel,$ShowClgCode,"NewCollege","");
    $Condition="";
}
elseif($SpclValue=="ShowStudList")
{
    if ($sel_session == '' OR $FacId == '' OR $sel_level == '') 
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Academic Year, Faculty & Course Level...!', 'Red', 'close');
        exit();
    }
    ?><script>$("#Entpdf").show(); $(".abc").show(); </script> <?php require("StuEnrollReportTbl.php"); 
}
elseif ($SpclValue == "TransferStudents") 
{
    // echo "<pre>"; print_r($_POST);echo "</pre>";
    $ArrBlank=["NewCollege", "NewBranch", "NewExam"];
    $ArrBlankMag=["College To Transfer Student", "Branch To Transfer Student", "Exam To Transfer Student"];
    foreach($ArrBlank as $key => $Element) 
    {
        if ($$Element == '') 
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select '.$ArrBlankMag[$key].'...!', 'Red', 'close','','','',$Element);
            ?>
            <script>ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#ShowStudList","",".body_overlay","ShowStudList");</script>
            <?php
            exit();
        }
    }
    if (sizeof($Transfer) < 1) 
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Students...!', 'Red', 'close','','','',$Element);
        ?>
        <script>ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#ShowStudList","",".body_overlay","ShowStudList");</script>
        <?php
        exit();
    }

    // To empty Student details
    $ArrTabTable = ['TabStuPersonal','TabStuAddress','TabStuReservation','TabStuQualification','TabStuAcademic','TabStuBank','TabStuDocument','TabStuExpDetails','TabStuExtraInfo','TabStuGuardInfo','TabStuProfSign','TabStuPubDetails'];
    // To empty Student details

    $ChangeStudentDetail = "SELECT StuId AS TabPerStuId, StuRgNo FROM TabStuPersonal WHERE StuSnNo = '$sel_session' AND StuStat = 1 AND StuId IN ( '" . implode($Transfer, "', '") . "' )";
    $ResStudentDetail=fexecute($ChangeStudentDetail);
    while($RowStudentDetail=farray_fetch($ResStudentDetail))
    {
        extract($RowStudentDetail);
        $ArrStuIds[] = $TabPerStuId;
        $ArrStudentRgNos[$TabPerStuId] = $StuRgNo;
    }

    foreach ($ArrStuIds as $IndexStu => $StudentIdSingle) 
    {
        $UpdateTabStuAcadDetail = "UPDATE TabStuAcademic SET StuAcadBrId='$NewBranch', StuAcadEmId='$NewExam', StuAcadCgId='$NewCollege' WHERE StuId='$StudentIdSingle' AND StuStat='1' AND EntryStat='E' LIMIT 1";
        $ResUpdateTabStuAcadDetail = fexecute($UpdateTabStuAcadDetail);

        if ($ResUpdateTabStuAcadDetail) 
        {
            // Flush Rg/PRN number
            $IsExistStuRgNo = get_val("SELECT StuRgNo FROM TabStuPersonal WHERE StuId='$StudentIdSingle' LIMIT 1","StuRgNo");
            if ($IsExistStuRgNo != '') 
            {
                foreach ($ArrTabTable as $TabIndex => $Table)
                {
                    $UpdateTabTable = "UPDATE ". $Table ." SET StuRgNo='' WHERE StuId='$StudentIdSingle'";
                    $ResUpdateTabTable = fexecute($UpdateTabTable);
                }
                $UpdateIcrTable = "UPDATE icrregnforms SET RgNo='' WHERE StuId='$StudentIdSingle'";
                $ResUpdateIcrTable = fexecute($UpdateIcrTable);
            }
            // Flush Rg/PRN number

            // Fees Related Tables
            $SqlFeesParent = "SELECT StuAdmFeesId FROM StuAdmFeesParent WHERE StuAdmFeesSnNo = '$sel_session' AND StuAdmFeesCoId = '$sel_course' AND StuAdmFeesEmId = '$EmId' AND StuAdmFeesCgId = '$sel_college' AND StuAdmFeesStuId = '$StudentIdSingle' AND EntryStat = 'E' AND StuAdmFeesStat = '1'";
            $ResFeesParent=fexecute($SqlFeesParent);
            while($RowFeesParent=farray_fetch($ResFeesParent))
            {
                extract($RowFeesParent);
                $ResUpdateFeesParent = fexecute("UPDATE StuAdmFeesParent SET StuAdmFeesEmId = '$NewExam', StuAdmFeesCgId = '$NewCollege' WHERE StuAdmFeesId = '$StuAdmFeesId' LIMIT 1");
                if ($ResUpdateFeesParent) 
                {
                    $UpdatePaymentDetails = fexecute("UPDATE StuAdmPaymentDetails SET StuAdmPayEmId = '$NewExam', StuAdmPayCgId = '$NewCollege' WHERE StuAdmFeesId = '$StuAdmFeesId' LIMIT 1");
                    $UpdatePaymentResponse = fexecute("UPDATE PaymentResponse SET EmId = '$NewExam', CgId = '$NewCollege' WHERE PaymentStat = 1 AND SnNo = '$sel_session' AND Module = 'AF' AND StuId = '$StudentIdSingle' LIMIT 1");
                    $FeesDetail[] = $StuAdmFeesId;
                }
            }
            // Fees Related Tables

            // Log Changes
            $OldRgNo = $ArrStudentRgNos[$StudentIdSingle];
            $OldData = json_encode(array("StudentId"=>$StudentIdSingle, "OldRg" =>$OldRgNo, "FeesParentTblId" =>$FeesDetail, "Old Academic Detail" => array("session"=>$sel_session,"faculty"=>$FacId,"level"=>$sel_level,"course"=>$sel_course,"branch"=>$sel_branch,"exam"=>$EmId,"college"=>$sel_college)));
            $NewData = json_encode(array("StudentId"=>$StudentIdSingle, "New Academic Detail" => array("branch"=>$NewBranch,"exam"=>$NewExam,"college"=>$NewCollege)));

            change_log($login_id,$OldData,$NewData,"CHANGE_STU_ACAD_INTERNAL");
            // Log Changes

            new_alert('fa fa-warning', 'SUCCESS', 'Students Transferred Successfully...!', 'green', 'close');
            $ArrBlank=["NewCollege", "NewBranch", "NewExam"];
            foreach($ArrBlank as $Element) { ?>
                <script>$("#<?php echo $Element;?>").val("");</script>
            <?php } ?>
            <script>
                ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#ShowStudList","",".body_overlay","ShowStudList");
            </script>
            <?php
        }
    }
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
<?php 
session_start();
$login_id=$_SESSION['login_id'];
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);

if($HidCgId!='')
{
    $sel_college=$HidCgId;
}

if($_REQUEST['spcl_value']=='ShowAdmModeTyp')
{
	?><script type="text/javascript">$(".abc").hide(); $("#print").attr("disabled",true); $("#rowcount").val('0'); </script><?php 
    $ArrBlank=["AdmModeId","sel_state","sel_district","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?php echo $Element;?>").val("");</script><?php 
    }
    
    if($HidCgId!='')
    {
        SelectAdmModeType(" and AdmModeType='3' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='$sel_session' and CShStatus='5') ",'1',"form-control input-sm",'AdmModeId','ajax_combo3("PreAdmExamAttendSave.php","#PreAdmExamAttend","#ShowStudList","",".body_overlay","ShowStudData")','1',"Admission Mode Child");
    }
    else 
    {
        SelectAdmModeType(" and AdmModeType='3' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='$sel_session' and CShStatus='5') ",'1',"form-control input-sm",'AdmModeId','ajax_combo3("PreAdmExamAttendSave.php","#PreAdmExamAttend","#Res","",".body_overlay","FlushVar2")','1',"Admission Mode Child");
    }
}
elseif($_REQUEST['spcl_value']=='FlushVar2')
{
	?><script type="text/javascript">$(".abc").hide(); $("#print").attr("disabled",true); $("#rowcount").val('0'); </script><?php 
    $ArrBlank=['sel_state','sel_district',"sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?php  echo $Element;?>").val("");
		</script><?php 
    }
}
elseif($_GET['spcl_value']=='state')
{
	?><script type="text/javascript">$(".abc").hide(); $("#print").attr("disabled",true); $("#rowcount").val('0'); </script><?php 
	$ValidArray=['sel_district',"sel_college"];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<?php  echo $HtmlEle;?>").val("");</script><?php 
    } 
	select_state("1","1","","",$disabled,"",'ajax_combo3("PreAdmExamAttendSave.php","#PreAdmExamAttend","#Division","",".body_overlay","Division")',"","",'1');
}

elseif($_GET['spcl_value']=='Division')
{
    ?><script type="text/javascript">$(".abc").hide(); $("#print").attr("disabled",true); $("#rowcount").val('0'); </script><?php 
    $ValidArray=['sel_district',"sel_college"];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<?php  echo $HtmlEle;?>").val("");</script><?php 
    }
	select_district("1","1","","form-control input-sm chosen",$disabled,"1",'ajax_combo3("PreAdmExamAttendSave.php","#PreAdmExamAttend","#TdCollege","",".body_overlay","Centers")',"1","","",$sel_state,"",'1');
}
elseif($_GET['spcl_value']=='Centers')
{
    ?><script type="text/javascript">$(".abc").hide(); $("#print").attr("disabled",true); $("#rowcount").val('0'); </script><?php 
    select_college("1","","","form-control input-sm chosen",$disabled," where CgId IN (select CtCgId from CtCetCentMaster where SnNo='$sel_session' and AdmModeId='$AdmModeId' and EntryStat='1' and CtDisId='$sel_district')","Exam Center",'ajax_combo3("PreAdmExamAttendSave.php","#PreAdmExamAttend","#ShowStudList","",".body_overlay","ShowStudData")','1');
}
elseif($_GET['spcl_value']=='ShowStudData')
{
    ?><script type="text/javascript">$(".abc").show(); $("#print").attr("disabled",false); $("#rowcount").val('0'); </script><?php 
    include("PreAdmExamAttendTbl.php");
}
elseif($_GET['spcl_value']=='SaveAttendance')
{
    echo "<br>";
    foreach($HidArrOfStudReqId  as $MyIndex1 => $StudReqId)
    {
        $StuId=$HidArrOfStudReqStuId[$MyIndex1];
        $StudRollNo=$HidArrOfStudReqRollNo[$MyIndex1];
        $StudStatus=$_REQUEST["StudStat_".$StuId];

        if(!in_array($StuId,$EarlierArrOfStatusStuId))
        {
            $SqlInsert="insert into PreAdmAttendMarks (`Id`, `StuSnNo`, `StudReqId`, `AdmModeId`, `StuId`, `StudRollNo`, `StudStatus`, `IsActive`, `CreatedAt`, `UpdatedAt`, `CreatedUserId`, `UpdatedUserId`) values ('', '$sel_session', '$StudReqId', '$AdmModeId', '$StuId', '$StudRollNo', '$StudStatus', '1', '$CurrentTime', `UpdatedAt`,'$login_id','')";
            $ResInsert=fexecute($SqlInsert);
        }
        elseif(in_array($StuId,$EarlierArrOfStatusStuId))
        {
            $IndexOfStuId=array_search($StuId,$EarlierArrOfStatusStuId);
            $Id=$EarlierArrOfStatusAutoId[$IndexOfStuId];
            if($StudStatus!=$EarlierArrOfStatusValu[$IndexOfStuId])
            {
                $SqlInsert="update PreAdmAttendMarks set StudStatus='$StudStatus' where Id='$Id' limit 1";
                $ResInsert=fexecute($SqlInsert);
            }
        }
    }
    ?><script>
    var complex = <?php  echo ($page_href); ?>;
    getresult('PreAdmExamAttendTbl.php?page='+complex,'#PreAdmExamAttend','#ShowStudList','.body_overlay');
    </script>
    <?php
    if($ResInsert)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Candidate Absent / Present Status Saved Successfully...!', 'Green', 'close');
		exit();
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'No Change Found In Data...!', 'Red', 'close');
		exit();
    }
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
<?php
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $sel_college=$CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }
?><script>$("#StudentList").hide();</script><?php
$ShowStudListFunc='ajax_combo3("ElectiveSubjectGroupSave.php","#ElectiveSubGrpSelection","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("ElectiveSubjectGroupSave.php","#ElectiveSubGrpSelection","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_college","sel_branch","EmId","EsOpCode"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ElectiveSubjectGroupSave.php","#ElectiveSubGrpSelection","#TdFaculty","",".body_overlay","ExamName")','','1');
    exit();
}
elseif($_REQUEST['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","EsOpCode"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ElectiveSubjectGroupSave.php","#ElectiveSubGrpSelection","#TdCourse","",".body_overlay","Faculty")','','','','1');
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course","sel_branch","EmId","EsOpCode"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1');
}
elseif($_REQUEST['spcl_value']=='Course1')
{
    $ArrBlank=["sel_college","sel_branch","EmId","EsOpCode"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    // ShowClgCode defined in shared_files.php
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("ElectiveSubjectGroupSave.php","#ElectiveSubGrpSelection","#TdBranch","",".body_overlay","Course2")','1','','',$ShowClgCode);
    ?>
		<script type="text/javascript">
            $(".chosen").chosen();
		</script>
	<?
}
elseif($_REQUEST['spcl_value']=='Course2')
{
    $ArrBlank=["sel_branch","EmId","EsOpCode"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    // BranchCondition defined in shared_files.php 
    select_branch("1","0","","form-control input-sm",$disabled,$BranchCondition,'ajax_combo3("ElectiveSubjectGroupSave.php","#ElectiveSubGrpSelection","#TdExam","",".body_overlay","Branch")',"","1");
}
elseif($_REQUEST['spcl_value']=='Branch')
{
    $ArrBlank=["EmId","EsOpCode"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ElectiveSubjectGroupSave.php","#ElectiveSubGrpSelection","#TdGrp","",".body_overlay","ElectiveGroup")',"","","","1");
}
elseif($_REQUEST['spcl_value']=='ElectiveGroup')
{
    $ArrBlank=["EsOpCode"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_op_code("","1",$required,$size,"form-control input-sm",$disabled,'ajax_combo3("ElectiveSubjectGroupSave.php","#ElectiveSubGrpSelection","#StudentList","",".body_overlay","StudentList")',"1");
}
elseif($_REQUEST['spcl_value']=='StudentList' and $EsOpCode!='')
{
    ?><script>$("#StudentList").show();</script><?php
    include("ElectiveSubjectGroupTbl.php");
}
elseif($_REQUEST['spcl_value']=='ApplyGroup')
{
    $SqlExamMaster="select CfCmpGrpCnt from Exams where EmId=$EmId and EntryStat=1 limit 1";
    $ResExamMaster=fexecute($SqlExamMaster);
    $GetExamMaster=farray_fetch($ResExamMaster);
    extract($GetExamMaster);

    $SqlExamSub="select EsId, EsOpCode as SubMastEsOpCode from ExamSub where EsEmId=$EmId and EsType='S' and EntryStat=1";
    $ResExamSub=fexecute($SqlExamSub);
    while($GetExamSub=farray_fetch($ResExamSub))
    {
        extract($GetExamSub);
        if($SubMastEsOpCode==''){ $SubMastEsOpCode='|-11|'; }
        $ArrOfSubMaster[$EsId]=array('EsId'=>$EsId,'SubMastEsOpCode'=>$SubMastEsOpCode);
    }
	
    foreach($HidAfId as $AfIdIndex => $SingleAfId)
    {
        $ExistingGroup=$HidAdmEsOpCode[$AfIdIndex];
        $ElgId=$HidElgId[$AfIdIndex];
        $AfId=$HidAfId[$AfIdIndex];
        
        if(in_array($SingleAfId,$SelectAllStudent))
        {
            $FinalSubjectEsOpCodes="|-11|".$ExistingGroup."|".$EsOpCode."|";
        }
        else{
            $ArrOfExistingGroup=explode("|",$ExistingGroup);
            unset($ArrOfExistingGroup[array_search($EsOpCode,$ArrOfExistingGroup)]);
            $ExistingGroup="|".implode("|",$ArrOfExistingGroup)."|";
            $FinalSubjectEsOpCodes="|-11|".$ExistingGroup."|";
        }

        $ArrOfFinalSubjectEsOpCodes=array_unique(array_filter(explode("|",$FinalSubjectEsOpCodes)));

        $ToCheckCmplsryRule=$ArrOfFinalSubjectEsOpCodes;
        unset($ToCheckCmplsryRule[array_search('-11',$ToCheckCmplsryRule)]);
        if(sizeof($ToCheckCmplsryRule)<=$CfCmpGrpCnt)
        {
            unset($ArrOfStudentEsId);
            unset($ArrOfStudentEsOpCode);

            foreach($ArrOfFinalSubjectEsOpCodes as $SingleFinalSubjectEsOpCodes)
            {
                foreach($ArrOfSubMaster as $SingleSubMaster)
                {
                    if(strpos($SingleSubMaster['SubMastEsOpCode'], '|'.$SingleFinalSubjectEsOpCodes.'|') !== false)
                    {
                        if(!in_array($SingleSubMaster['EsId'],$ArrOfStudentEsId))
                        {
                            $ArrOfStudentEsId[]=$SingleSubMaster['EsId'];
                            $ArrOfStudentEsOpCode[]=$SingleFinalSubjectEsOpCodes;
                        }
                    }
                }
            }
            
            $PipeStudentEsId="|".implode("|",$ArrOfStudentEsId)."|";
            $PipeStudentEsOpCode="|".implode("|",$ArrOfStudentEsOpCode)."|";

            $SqlUpdateAdmsnForm="update CtAdmsnForm set AdmEsId='$PipeStudentEsId', AtndEsId='$PipeStudentEsId', ExmEsId='$PipeStudentEsId', AdmEsOpCode='$PipeStudentEsOpCode' where AfId=$SingleAfId limit 1";
            $ResUpdateAdmsnForm=fexecute($SqlUpdateAdmsnForm);

            $SqlUpdateWorkFlow="update CtStuWrkFlwElgMaster set Extra1='$PipeStudentEsId' where ElgId=$ElgId and ElgStat='1' limit 1";
            $ResUpdateWorkFlow=fexecute($SqlUpdateWorkFlow);
            $ReturnArray=$SqlUpdateAdmsnForm;
            $LogString=array("Table"=>"CtAdmsnForm",$ReturnArray);
            $LogFileName="ElectiveGroupSelectionLogs.txt";
            $Module="ElectiveGroupSelection";
            CreateErrorLog($LogFileName,$Module,$LogString);
            ?><input type='hidden' name='Message[<?php echo $SingleAfId; ?>]' value="Success"><?php
        }
        else{
            ?><input type='hidden' name='Message[<?php echo $SingleAfId; ?>]' value="Failed : only <?php echo $CfCmpGrpCnt; ?> group is compulsory"><?php
            $ReturnArray=$SingleAfId." : Failed : only ".$CfCmpGrpCnt." group is compulsory";
            $LogString=array("Table"=>"CtAdmsnForm",$ReturnArray);
            $LogFileName="ElectiveGroupSelectionLogs.txt";
            $Module="ElectiveGroupSelection";
            CreateErrorLog($LogFileName,$Module,$LogString);
        }
    }
    
    ?><script>ajax_combo3("ElectiveSubjectGroupSave.php","#ElectiveSubGrpSelection","#StudentList","",".body_overlay","StudentList")</script><?php

    new_alert('fa fa-check', 'SUCCESS', 'Group Selection Completed...!', 'Green', 'close');
    exit();
}
?>
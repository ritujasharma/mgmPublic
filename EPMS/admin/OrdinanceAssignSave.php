<?php
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

$MasterId='';
if($ActionTyp=='1')  
{
    $MasterId="|".$sel_faculty."|-11|-11|-11|-11|";
}
elseif($ActionTyp=='2')  
{
    $MasterId="|".$sel_faculty."|".$sel_level."|".$sel_course."|-11|-11|";
}
elseif($ActionTyp=='3')  
{ 
    $MasterId="|".$sel_faculty."|".$sel_level."|".$sel_course."|".$sel_branch."|-11|";
}
elseif($ActionTyp=='4')  
{ 
    $MasterId="|".$sel_faculty."|".$sel_level."|".$sel_course."|".$sel_branch."|".$EmId."|";
}
elseif($ActionTyp=='5')  
{ 
    $MasterId="|".$sel_faculty."|".$sel_level."|-11|-11|-11|";
}

if($_GET['spcl_value']=='ActionTyp')
{
    $ArrBlank=["sel_session","ExmId","sel_faculty", "sel_level", "sel_course", "sel_branch", "EmId","OrdinanceId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if($ActionTyp=='1')
    { ?>
        <script>
        $('#sel_level').prop('disabled', true);
        $('#sel_course').prop('disabled', true).trigger("chosen:updated");
        $('#sel_branch').prop('disabled', true);
        $('#EmId').prop('disabled', true);$( "#res" ).empty();
        </script><? 
    }
    elseif($ActionTyp=='2')
    { ?>
        <script>
        $('#sel_level').prop('disabled', false);
        $('#sel_course').prop('disabled', false).trigger("chosen:updated");
        $('#sel_branch').prop('disabled', true);
        $('#EmId').prop('disabled', true);$( "#res" ).empty();
        </script><? 
    }
    elseif($ActionTyp=='3')
    { ?>
        <script>
        $('#sel_level').prop('disabled', false);
        $('#sel_course').prop('disabled', false).trigger("chosen:updated");
        $('#sel_branch').prop('disabled', false);
        $('#EmId').prop('disabled', true);$( "#res" ).empty();
        </script><? 
    }
    elseif($ActionTyp=='4')
    { ?>
        <script>
        $('#sel_level').prop('disabled', false);
        $('#sel_course').prop('disabled', false).trigger("chosen:updated");
        $('#sel_branch').prop('disabled', false);
        $('#EmId').prop('disabled', false);$( "#res" ).empty();
        </script><? 
    }
    elseif($ActionTyp=='5')
    { ?>
        <script>
        $('#sel_level').prop('disabled', false);
        $('#sel_course').prop('disabled', true).trigger("chosen:updated");
        $('#sel_branch').prop('disabled', true);
        $('#EmId').prop('disabled', true);$( "#res" ).empty();
        </script><? 
    }
    else
    { ?>
        <script>
        $('#sel_level').prop('disabled', false);
        $('#sel_course').prop('disabled', false).trigger("chosen:updated");
        $('#sel_branch').prop('disabled', false);
        $('#EmId').prop('disabled', false);
        $( "#res" ).empty();
        </script><? 
    }
}
elseif($_GET['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty", "sel_level", "sel_course", "sel_branch", "EmId","OrdinanceId"];
    foreach($ArrBlank as $Element) {?><script>$("#<?echo $Element;?>").val("");$( "#res" ).empty();</script><?}?>

    <script>$( "#res" ).empty();</script><?
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("OrdinanceAssignSave.php","#OrdiAssign","#SaveMsg","",".body_overlay","ExamName")');
}
elseif($_GET['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty", "sel_level", "sel_course", "sel_branch", "EmId","OrdinanceId"];
    foreach($ArrBlank as $Element){?><script>$("#<?echo $Element;?>").val("");</script><? }?>
    <script>$( "#res" ).empty();</script><?
}
elseif($_GET['spcl_value']=='Faculty')
{
    $ArrBlank=[ "sel_level", "sel_course", "sel_branch", "EmId","OrdinanceId"];
    foreach($ArrBlank as $Element){?><script>$("#<?echo $Element;?>").val("");</script><?}

    if($ActionTyp=='1' and !empty($sel_faculty))
    {
        ?><script>ajax_combo3("OrdinanceAssignSave.php","#OrdiAssign","#res","",".body_overlay","ShowTbl")</script><?
    }
    else{?><script>$( "#res" ).empty();</script><?}
}
elseif($_GET['spcl_value']=='CourseLvl')
{
    
    $ArrBlank=["sel_course", "sel_branch", "EmId","OrdinanceId"];
    foreach($ArrBlank as $Element){?><script>$("#<?echo $Element;?>").val("");</script><? }

    select_course("and CfLevelId='$sel_level'","1","0","","form-control input-sm chosen",$disabled,'ajax_combo3("OrdinanceAssignSave.php","#OrdiAssign","#TdBranch","",".body_overlay","Course")');
    if($ActionTyp=='5')
    { 
        ?><script> $('#sel_course').prop('disabled', true).trigger("chosen:updated");</script><?
        if(!empty($sel_level))
        {
            ?><script>ajax_combo3("OrdinanceAssignSave.php","#OrdiAssign","#res","",".body_overlay","ShowTbl")</script><?
        }
        else{?><script>$( "#res" ).empty();</script><?}
    }
    else{?><script>$( "#res" ).empty();</script><?}

}
elseif($_GET['spcl_value']=='Course')
{
    
    $ArrBlank=["sel_branch", "EmId","OrdinanceId"];
    foreach($ArrBlank as $Element){ ?><script>$("#<?echo $Element;?>").val("");</script><?}
    
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("OrdinanceAssignSave.php","#OrdiAssign","#TdExam","",".body_overlay","Branch")');
    if($ActionTyp=='2')
    {
        ?><script>$('#sel_branch').prop('disabled', true);</script><?
        if(!empty($sel_course))
        {
            ?><script>ajax_combo3("OrdinanceAssignSave.php","#OrdiAssign","#res","",".body_overlay","ShowTbl") </script><?
        }
        else{?><script>$( "#res" ).empty();</script><?} 
    }
    else{?><script>$( "#res" ).empty();</script><?}
    
}
elseif($_GET['spcl_value']=='Branch')
{
    $ArrBlank=["EmId","OrdinanceId"];
    foreach($ArrBlank as $Element){?><script>$("#<?echo $Element;?>").val("");</script><?}

    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("OrdinanceAssignSave.php","#OrdiAssign","#res","",".body_overlay","Exam")'); 
    if($ActionTyp=='3')
    {
        ?><script> $('#EmId').prop('disabled', true);</script><?
        if(!empty($sel_branch))
        { 
            ?><script>ajax_combo3("OrdinanceAssignSave.php","#OrdiAssign","#res","",".body_overlay","ShowTbl")</script><?
        }
        else{?><script>$("#res").empty();</script><?}
    }
    else{?><script>$( "#res" ).empty();</script><?}
}
elseif($_GET['spcl_value']=='Exam' and !empty($EmId))
{
    ?><script>
    $('#BtnPrint').prop('disabled', false);
    ajax_combo3("OrdinanceAssignSave.php","#OrdiAssign","#res","",".body_overlay","ShowTbl")
    </script><?
    $IsResultProcess=get_val("SELECT Id FROM `CtExmWrkFlwTrack` WHERE `WrkFlwId` = '7' and ExmId='$ExmId' and EmId='$EmId' order by Id desc limit 1","Id");
    if(!empty($IsResultProcess))
    {
        ?><script>$('#btn_save').prop('disabled', false);
         $('#btn_save').attr('onclick','return ajax_combo3("OrdinanceAssignSave.php","#OrdiAssign","#SaveMsg","",".body_overlay","AssignOrdinance");');</script><?
    }
    else{
        ?><script>$('#btn_save').prop('disabled', false);
         $('#btn_save').attr('onclick','return ajax_combo3("OrdinanceAssignSave.php","#OrdiAssign","#SaveMsg","",".body_overlay","AssignOrdinance");');</script><?
    }
}
elseif($_GET['spcl_value']=='ShowTbl')
{
    $SnSrNO= GetSnSrNo($sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);
    include "OrdinanceAssignTbl.php";
}

elseif($_GET['spcl_value']=='AssignOrdinance')
{
    $ValidArray=["sel_session","ExmId"];

    if($ActionTyp=='1')  {     array_push($ValidArray,"sel_faculty"); 
    }
    elseif($ActionTyp=='2')  
    { 
        array_push($ValidArray,"sel_faculty", "sel_level", "sel_course");
    }
    elseif($ActionTyp=='3')  
    { 
        array_push($ValidArray,"sel_faculty", "sel_level", "sel_course","sel_branch");
    }
    elseif($ActionTyp=='4')  
    { 
        array_push($ValidArray,"sel_faculty", "sel_level", "sel_course","sel_branch","EmId");
    }
    elseif($ActionTyp=='5')  
    { 
        array_push($ValidArray,"sel_faculty", "sel_level");
    }
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }

    //$IndiviValidArr=['OrdiSequence','OrdiSymbol','OrdiSubCou','OrdiHeadCou'];
    $IndiviValidArr=['OrdiSequence','OrdiSymbol'];
    $IndiviValidArrMsg=['Sequence Number','Symbol'];
    foreach($IndiviValidArr as $key => $InValid)
    {
        if(count($OrdinanceId)!= count(array_filter($$InValid)) and !empty($OrdinanceId))
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Add '. $IndiviValidArrMsg[$key] .' For Selected Ordinance...!', 'Red', 'close','','','',$Element);exit();
        }
    }
    
    if(count(array_filter($OrdiSequence))!= count(array_unique(array_filter($OrdiSequence))) and !empty($OrdinanceId))
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Remove the Duplicate Sequence Number...!', 'Red', 'close','','','',$Element);exit();
    }
    // if(count(array_filter($OrdiSymbol))!= count(array_unique(array_filter($OrdiSymbol))) and !empty($OrdinanceId))
    // {
    //     new_alert('fa fa-warning', 'WARNING', 'Ordinance Symbol Should Not Duplicate...!', 'Red', 'close','','','',$Element);exit();
    // }
    $ArrForDisplay=array("TotMks"=>" Total Marks","PlusSym"=>" + Symbol ","GraceSym"=>" Grace Symbol ","GraceMks"=>" Grace Marks","TotMksWithGrace"=>" Combine Grace Marks With Total Marks");
    foreach($OrdinanceId as $KeyOrdId => $OrdId)
    {
        $ArrDisplayFrmt=array_filter($_REQUEST['DisplayFrmt'.$OrdId]);
        $ArrDisplayFrmtSeq=array_filter($_REQUEST['DisplayFrmtSeq'.$OrdId]);
        
        if(count(array_filter($ArrDisplayFrmt)) != count(array_filter($ArrDisplayFrmtSeq)))
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Add Sequence Number For Marks Display...!', 'Red', 'close','','','',$Element);exit();
        }
        if(count(array_filter($ArrDisplayFrmt)) != count(array_unique(array_filter($ArrDisplayFrmtSeq))))
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Remove the Duplicate Sequence Number For Marks Display...!', 'Red', 'close','','','',$Element);exit();
        }
        if(in_array("TotMks",$ArrDisplayFrmt) and in_array("TotMksWithGrace",$ArrDisplayFrmt))
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select `Total Marks` or `Combine Grace Marks With Total Marks` Not Both ...!', 'Red', 'close','','','',$Element);exit();
        }
    }
    $SnSrNO= GetSnSrNo($sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);
    
    $UpdateOrdinanceAssign="update OrdinanceAssign set OrAsStat='0' where SnNo='$sel_session' and SnSrNo='$SnSrNO' and ExmId='$ExmId' and ExmSrNo='$ExmSrNo'and MasterId='$MasterId' and OrAsStat='1'";
    $ResUpdateOrdinanceAssign=fexecute($UpdateOrdinanceAssign);
    
    foreach($OrdinanceId as $KeyOrdId => $OrdId)
    {
        $MaksDisplay='|';
        $ArrDisplayFrmt=$_REQUEST['DisplayFrmt'.$OrdId];
        $ArrDisplayFrmtSeq=$_REQUEST['DisplayFrmtSeq'.$OrdId];
        foreach($ArrForDisplay as $indexForDis =>$DisPara)
        {
            if(in_array($indexForDis,$ArrDisplayFrmt))
            {
                $MaksDisplay=$MaksDisplay."*".$indexForDis."*".$ArrDisplayFrmtSeq[array_search($indexForDis,$ArrDisplayFrmt)]."|";
            }
            else{
                $MaksDisplay=$MaksDisplay."*".$indexForDis."*-11|";
            }
        }
        $Index=array_search($OrdId,$AllOrdinance);
        $SqlInsOrdinanceAssign="INSERT INTO `OrdinanceAssign`(`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `MasterId`, `OrAsOrdId`, `OrAsSymbol`, `OrAsSeq`, `OrAsSubCount`,`OrAsHeadCount`,`OrAsStat`, `EntryStat`, `EntryBy`, `EntryTime`,`OrAsDisplay`) VALUES ('$sel_session','$SnSrNO','$ExmId','$ExmSrNo','$MasterId','$OrdId','$OrdiSymbol[$KeyOrdId]','$OrdiSequence[$KeyOrdId]','$OrdiSubCou[$Index]','$OrdiHeadCou[$Index]','1','E','$login_id','$TimeStamp','$MaksDisplay')";
        $ResInsOrdinanceAssign=fexecute($SqlInsOrdinanceAssign);
    }
    ?><script>ajax_combo3("OrdinanceAssignSave.php","#OrdiAssign","#res","",".body_overlay","ShowTbl")</script><?
    if($ResInsOrdinanceAssign and $ResUpdateOrdinanceAssign)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Ordinance Assignment Done Successfully...!', 'Green', 'close','','','');
        exit();
    }
    elseif($ResUpdateOrdinanceAssign)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Ordinance Assignment Removed Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Assign  Ordinance Details...!', 'Red', 'close','','','');
        exit();
    }


    
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
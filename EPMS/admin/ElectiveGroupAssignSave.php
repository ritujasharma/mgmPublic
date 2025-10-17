<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
?>
<script>$("#ShowStudList").hide();$("#ExcelReport").hide();</script>
<?php
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}

if($SpclValue=="Session")
{
    $ArrBlank=["sel_faculty", "sel_course", "sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($SpclValue=="Faculty")
{
    $ArrBlank=["sel_course", "sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    if($_SESSION['CgId']!=''){
        select_course("","1","","","form-control input-sm","",'ajax_combo3("ElectiveGroupAssignSave.php","#ElectiveGroupSelection","#ShowStudList","",".body_overlay","ShowData");',$label,$name,$value,'1',$IsAcad,$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,$IsLabel,$selectAllActive,$multicheckbox);
    }
    else{
        select_course("","1","","","form-control input-sm","",'ajax_combo3("ElectiveGroupAssignSave.php","#ElectiveGroupSelection","#td_college","",".body_overlay","Course");',$label,$name,$value,'1',$IsAcad,$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,$IsLabel,$selectAllActive,$multicheckbox);
    }
}
elseif($SpclValue=="Course"){
    ?><script>$("#ExcelReport").show();</script><?php
    $ArrBlank=["sel_college"];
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
    select_college("1","","","form-control input-sm",$disabled," $condition ","",'ajax_combo3("ElectiveGroupAssignSave.php","#ElectiveGroupSelection","#ShowStudList","",".body_overlay","ShowData");','1','','',$ShowClgCode);
}
elseif($SpclValue=="ShowData" and $sel_college!=''){
    ?><script>$("#ShowStudList").show();$("#ExcelReport").show();</script><?php
    include('ElectiveGroupAssignTbl.php');
}
elseif($SpclValue=="BtnSave"){
    $ArrBlank=['sel_session','sel_faculty','sel_course','sel_college'];
    foreach($ArrBlank as $SingleHtml)
    {
        if($$SingleHtml=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select All Fields With <font color="red"><b>*</b></font> Mark...!', 'Red', 'close','','','');
            exit();
        }
    }

    $SnSrNo=GetSnSrNo($sel_session);
    // All EmId Array
    foreach($ArrOfHidEmId as $SingleHidEmId)
    {
        if(!in_array($SingleHidEmId,$HidDisEmId))
        {
            unset($ArrOfInsertion);
            $InsideTheLoop=false;
            foreach($ArrOfCgCoBrEmOpCode as $SingleCgCoBrEmOpCode)
            {
                $ArrSingleCgCoBrEmOpCode=explode('-',$SingleCgCoBrEmOpCode);
                
                if($ArrSingleCgCoBrEmOpCode[0]==$SingleHidEmId)
                {
                    $ArrOfInsertion[]=$ArrSingleCgCoBrEmOpCode[1];
                    $InsideTheLoop=true;
                }
            }

            $SqlUpdate="update EsColleges set EntryStat=0 where Mode=2 and SnNo=$sel_session and EmId=$SingleHidEmId and CgId=$sel_college and EntryStat=1 order by EsCgId desc limit 1";
            $ResUpdate=fexecute($SqlUpdate);

            if($InsideTheLoop)
            {
                $JsonObject=json_encode($ArrOfInsertion);

                $SqlInsert="INSERT INTO `EsColleges`(`Mode`, `SnNo`, `SnSrNo`, `AcadEsId`, `CgId`, `EntryBy`, `EntryStat`, `EntryTime`, `EmId`) VALUES ('2', '$sel_session', '$SnSrNo', '$JsonObject', '$sel_college', '$login_id', '1', '$CurrentTime', '$SingleHidEmId')";
                $ResInsert=fexecute($SqlInsert);
            }
        }
    }

    ?><script>ajax_combo3("ElectiveGroupAssignSave.php","#ElectiveGroupSelection","#ShowStudList","",".body_overlay","ShowData");</script><?php
    new_alert('fa fa-check', 'Success', 'Elective Group Assignment Done Successfully...!', 'green', 'close','','','');
    exit();
}
?>
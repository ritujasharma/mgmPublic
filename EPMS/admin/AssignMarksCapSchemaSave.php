<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

?><script>$(".abc").hide();</script><?
if($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_faculty","MCaptSchmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AssignMarksCapSchemaSave.php","#AssignMarksCapSchema","#SaveMsg","",".body_overlay","Scheme")','','','','1');
}

elseif($_REQUEST['spcl_value']=='Scheme')
{
    $ArrBlank=["MCaptSchmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}

elseif($_REQUEST['spcl_value']=='ShowTbl' and $MCaptSchmId!='')
{
    ?><script>$(".abc").show();</script><?
    include("AssignMarksCapSchemaTbl.php");
}

elseif($_REQUEST['spcl_value']=='SaveScheme')
{
    $SnSrNo=GetSnSrNO($sel_session);

    foreach($ArrCoBrId as $SingleAutoId)
    {
        $SqlDel="update MarkCaptSchmAssign set AsgnSchmStat='0' where AsgnSchmId='$SingleAutoId' order by AsgnSchmId desc limit 1";
        $ResDel=fexecute($SqlDel);
    }

    foreach($ArrAsgnSchm as $SingleCombination)
    {
        unset($ArrOfCombination);
        $ArrOfCombination=explode("_",$SingleCombination);

        $SqlInsert="INSERT INTO `MarkCaptSchmAssign`(`AsgnSchmId`, `SnNo`, `SnSrNo`, `FcId`, `CfCoId`, `CfBrId`, `MCaptSchmId`, `AsgnSchmStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('', '$sel_session', '$SnSrNo', '$sel_faculty', '$ArrOfCombination[0]', '$ArrOfCombination[1]', '$MCaptSchmId', '1', 'E', '$login_id', '$CurrentTime')";
        $ResInsert=fexecute($SqlInsert);
    }

    ?><script>
        ajax_combo3("AssignMarksCapSchemaSave.php","#AssignMarksCapSchema","#SubjectList","",".body_overlay","ShowTbl");
    </script><?

    if($ResInsert)
    {
        new_alert('fa fa-success', 'Success', 'Marks Capturing Schema Assigned Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Assign Marks Capturing Schema...!', 'Red', 'close','','','','');
        exit();
    }
}
?>
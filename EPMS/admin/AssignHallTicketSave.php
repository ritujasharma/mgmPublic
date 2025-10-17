<?
require_once("../shared/shared_files.php");
extract($_POST);
session_start();
$login_id=$_SESSION['login_id'];
?><script>$("#ShowList").hide();</script><?

if($_GET['spcl_value']=='cts_session')
{
    $ValidArray=['ExmId','sel_faculty','sel_course','HallticketId','sel_college','ExamType'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AssignHallTicketSave.php","#AssignHallticket","#td_faculty","",".body_overlay","cts_esession")');
}
elseif($_GET['spcl_value']=='cts_esession')
{
    $ValidArray=['sel_faculty','sel_course','HallticketId','sel_college','ExamType'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AssignHallTicketSave.php","#AssignHallticket","#td_course","",".body_overlay","cts_faculty")');
}
elseif($_GET['spcl_value']=='cts_faculty')
{
    $ValidArray=['sel_course','HallticketId','sel_college','ExamType'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val(""); </script><?
    }
    
    select_course("","1","0","","form-control input-sm chosen",$disabled,'ajax_combo3("AssignHallTicketSave.php","#AssignHallticket","#WrkFlwStage","",".body_overlay","cts_course")');
}
elseif($_GET['spcl_value']=='cts_course')
{
    $ValidArray=['HallticketId','sel_college','ExamType'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val(""); </script><?
    }
    
    ?><script> ajax_combo3("AssignHallTicketSave.php","#AssignHallticket","#TdCollege","",".body_overlay","TdCollege");</script><?
	select_Hallticket('','1','0','',"form-control input-sm",$disabled,'HallticketId','ajax_combo3("AssignHallTicketSave.php","#AssignHallticket","#ShowList","",".body_overlay","ShowList")',$compl);   
}
elseif($_GET['spcl_value']=='ShowList' and $HallticketId!='')
{
    ?><script>$("#ShowList").show();</script><?
    include("AssignHallTicketTbl.php");
}
elseif($_GET['spcl_value']=='AssignHallticket')
{
    ?><script>$("#ShowList").show();</script><?

    $HtmlArray=['sel_session','ExmId','sel_faculty','sel_course','HallticketId'];
    $AlertArray=['Session','Examination','Faculty','Course','Marksheet'];
    foreach($HtmlArray as $Index => $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter '.$AlertArray[$Index].'...!', 'Red', 'close','','','',$HtmlEle);
			exit();
		}
	}

    $SnSrNo=GetSnSrNo($sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);
    if (sizeof($ChkEmId)!=0) 
    {
        $EmIdCond=$ChkEmId;
    }elseif (sizeof($ChkEmId)==0) 
    {
        $EmIdCond=$HidArrayOfEmId;
    }
    $SqlDelete="update AssignHallticket set EntryStat='0' where ExmId='$ExmId' and HallticketId='$HallticketId' and EntryStat='1' and EmId in ( '" . implode($EmIdCond, "', '") . "' ) ";
    $ResDelete=fexecute($SqlDelete);
    foreach($ChkEmId as $IndexEmId => $EmId)
    {
        $SqlMarkSheetAsgn="insert into AssignHallticket (`Id`, `SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `HallticketId`, `EntryStat`, `EntryBy`, `EntryTime`) value ('', '$sel_session', '$SnSrNo', '$ExmId', '$ExmSrNo', '$EmId', '$HallticketId', '1', '$login_id', '$CurrentTime')";
        $ResMarkSheetAsgn=fexecute($SqlMarkSheetAsgn);
    }
    ?><script>ajax_combo3("AssignHallTicketSave.php","#AssignHallticket","#ShowList","",".body_overlay","ShowList");</script><?
    if($ResMarkSheetAsgn)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Hallticket Assignment Done Successfully...!', 'Green', 'close','','','');
        exit();
    }
    elseif($ResDelete)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Hallticket Assignment Deleted Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Assign Hallticket...!', 'Red', 'close','','','');
        exit();
    }
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
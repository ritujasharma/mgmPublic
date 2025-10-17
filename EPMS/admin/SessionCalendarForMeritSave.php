<?
require_once("../shared/shared_files.php");
extract($_POST);
session_start();
$LoginId=$_SESSION['login_id'];
$SnSrNo=GetSnSrNo($sel_session);
if($_GET['spcl_value']=='cts_session')
{
    $ValidArray=['sel_faculty'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
     ?><script>$("#abc").hide();</script><?
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("SessionCalendarForMeritSave.php","#SessionCalendarForMerit","#ShowTbl","",".body_overlay","ShowTbl")');
}

if($_GET['spcl_value']=='ShowTbl')
{
    ?><script>$("#abc").show();</script><?
    include("SessionCalendarForMeritTbl.php");
}

if($_GET['spcl_value']=='SaveCalender')
{
    $ValidArray=['sel_session','sel_faculty'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    foreach($HidArrayCdId as $CdIds)
    {  
        $UpdateSessionCalendar="update CtMeritSessionCalendar set EntryStat='0' where  CfCoId='$CdIds' and SnNo='$sel_session' and FacId='$sel_faculty'";
        $ResultSessionCalendar=fexecute($UpdateSessionCalendar);
        $CfBrId=get_val("select CfBrId from branch where CfCoId='$CdIds' limit 1","CfBrId");
        foreach($HidArrayOfCdId as $Index => $CdId)
        {
            $StartDate=$_POST["SD_".$CdId."_".$CdIds];
            $EndDate=$_POST["ED_".$CdId."_".$CdIds];
            //if ($StartDate!="0000-00-00" and  $EndDate!="0000-00-00" and !empty($StartDate) and !empty($EndDate)) 
            {
	            $SqlInsertDate="INSERT INTO `CtMeritSessionCalendar`(`SnNo`, `FacId`, `CfCoId`, `CfBrId`, `SnDtType`, `StartDate`, `EndDate`, `EntryFlag`, `EntryUser`, `EntryTime`, `EntryStat`) VALUES ('$sel_session','$sel_faculty','$CdIds','$CfBrId','$CdId', '$StartDate', '$EndDate', 'E', '$LoginId','$CurrentTime','1')";
	            $ReSInsert=fexecute($SqlInsertDate);
            }
        }
    }
    include("SessionCalendarForMeritTbl.php");
    if($ReSInsert)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Session Calendar Dates Saved Successfully...!', 'Green', 'close');
		exit();
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Session Calendar Dates ...!', 'Red', 'close');
		exit();
    }
}
?>
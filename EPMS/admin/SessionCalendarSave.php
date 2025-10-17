<?
require_once("../shared/shared_files.php");
extract($_POST);
session_start();
$LoginId=$_SESSION['login_id'];
?><script>$("#abc").hide();</script><?php

// Session
if($_GET['spcl_value']=='cts_session')
{
    $ValidArray=['ExmId','sel_faculty','CourseLevel','SnCalendar'];
    foreach($ValidArray as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><? }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("SessionCalendarSave.php","#SessionCalendar","#td_faculty","",".body_overlay","cts_esession")','','1');
} // Examination
elseif($_GET['spcl_value']=='cts_esession')
{
    $ValidArray=['sel_faculty','CourseLevel','SnCalendar'];
    foreach($ValidArray as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><? }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("SessionCalendarSave.php","#SessionCalendar","#DivCoLvl","",".body_overlay","CourseLevel")','','','','1');
}
elseif($_GET['spcl_value']=='CourseLevel')
{
    $ValidArray=['CourseLevel','SnCalendar'];
    foreach($ValidArray as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><? }
    select_level("","1",$required,$size,"form-control input-sm",'','','CourseLevel','','ajax_combo3("SessionCalendarSave.php","#SessionCalendar","#ShowTbl","",".body_overlay","SnCalFor");','1');
}
elseif($_GET['spcl_value']=='SnCalFor')
{
    $ValidArray=['SnCalendar'];
    foreach($ValidArray as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><? }
}
elseif($_GET['spcl_value']=='ShowTbl' and $SnCalendar!='')
{
    ?><script>$("#abc").show();</script><?
    include("SessionCalendarTbl.php");
}
if($_GET['spcl_value']=='SaveCalender')
{
    $ValidArray=['SnCalendar','sel_session','ExmId','sel_faculty'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    foreach($HidArrayOfEmId as $Index => $STblEmId)
    {
        $UpdateSessionCalendar="update CtSessionCalendar set EntryStat='0' where SnCalType='$SnCalendar' and SnNo='$sel_session' and ExmId='$ExmId' and EmId='$STblEmId'";
        $ResultSessionCalendar=fexecute($UpdateSessionCalendar);
        
        foreach($HidArrayOfCdId as $Index => $CdId)
        {
            $StartDate=$_POST["SD_".$STblEmId."_".$CdId];
            $EndDate=$_POST["ED_".$STblEmId."_".$CdId];
            
            if($StartDate!='' and  $EndDate!='')
            {
               $SqlInsertDate="insert into `CtSessionCalendar`(`SnNo`, `ExmId`, `EmId`, `SnCalType`, `SnDtType`, `StartDate`, `EndDate`, `EntryFlag`, `EntryUser`, `EntryTime`) VALUES ('$sel_session', '$ExmId', '$STblEmId', '$SnCalendar', '$CdId', '$StartDate', '$EndDate', 'E', '$LoginId', '$CurrentTime')";
                $ReSInsert=fexecute($SqlInsertDate);
            }
            
        }
    }
    ?><script>ajax_combo3("SessionCalendarSave.php","#SessionCalendar","#ShowTbl","",".body_overlay","ShowTbl");</script><?php
    if($ReSInsert and $ResultSessionCalendar)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Form Filling Dates Saved Successfully...!', 'Green', 'close');
		exit();
    }
    elseif(!$ReSInsert and $ResultSessionCalendar and !empty($IsData))
    {
        new_alert('fa fa-check', 'SUCCESS', 'Form Filling Dates Removed Successfully...!', 'Green', 'close');
		exit();
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Form Feeling Dates...!', 'Red', 'close');
		exit();
    }
}
?>
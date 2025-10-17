<?
require_once("../shared/shared_files.php");
extract($_POST);
session_start();
$LoginId=$_SESSION['login_id'];
$SnSrNo=GetSnSrNo($sel_session);
if($_GET['spcl_value']=='cts_session')
{
    $ValidArray=['sel_faculty','sel_course'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc").hide();$("#Print").prop("disabled", true);$("#BtnSave").attr('onclick','ajax_combo3("SessionCalendarForAdvtSave.php","#SessionCalendar","#SaveMsg","",".body_overlay","SaveCalender")'); $("#EditRemark").attr("disabled",true);$("#EditRemark").val("");</script><?
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("SessionCalendarForAdvtSave.php","#SessionCalendar","#td_course","",".body_overlay","CourseCombo")');
}
if($_GET['spcl_value']=='CourseCombo')
{
    $ValidArray=['sel_course'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc").hide();$("#Print").prop("disabled", true);$("#BtnSave").attr('onclick','ajax_combo3("SessionCalendarForAdvtSave.php","#SessionCalendar","#SaveMsg","",".body_overlay","SaveCalender")');$("#EditRemark").attr("disabled",true);$("#EditRemark").val("");</script><?
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("SessionCalendarForAdvtSave.php","#SessionCalendar","#ShowTbl","",".body_overlay","ShowTbl")');
}
if($_GET['spcl_value']=='ShowTbl')
{
    if ($_GET['del_id']!='Edit') 
    {
        ?><script>$("#BtnSave").attr('onclick','ajax_combo3("SessionCalendarForAdvtSave.php","#SessionCalendar","#SaveMsg","",".body_overlay","SaveCalender")');$("#EditRemark").attr("disabled",true);$("#EditRemark").val("");</script><?
    }
    if ($sel_session!='' and $sel_course!='' and $sel_faculty!='') 
    {
       ?><script>$("#abc").show();$("#Print").prop("disabled", true);</script><?
        include("SessionCalendarForAdvtTbl.php");
    }
    else{?><script>$("#abc").hide();$("#Print").prop("disabled", true);</script><?}
}

if($_GET['spcl_value']=='SaveCalender')
{
    if ($_GET['del_id']=='RemarkAdd') 
    {
        $ValidArray=['sel_session','sel_faculty','sel_course','EditRemark'];
    }
    else
    {
        $ValidArray=['sel_session','sel_faculty','sel_course'];
    }
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    if ($_GET['del_id']!='RemarkAdd') 
    {
        $GetMaxNo=get_val("select MAX(AdvtNo) as MaxAdvtNo from CtCetAdvtCalendar where  SnNo='$sel_session' and FacId='$sel_faculty' and CoId='$sel_course' and EntryStat='1' ","MaxAdvtNo");
        $AdvtNo=$GetMaxNo+1;
    }
    else
    {
        $GetMaxNo=get_val("select MAX(AdvtNo) as MaxAdvtNo from CtCetAdvtCalendar where  SnNo='$sel_session' and FacId='$sel_faculty' and CoId='$sel_course' and EntryStat='1' ","MaxAdvtNo");
         $AdvtNo=$GetMaxNo;
    }
    $UpdateSessionCalendar="update CtCetAdvtCalendar set EntryStat='0',EntryUser='$login_id',EntryTime='$CurrentTime' where  SnNo='$sel_session' and FacId='$sel_faculty' and CoId='$sel_course'";
    $ResultSessionCalendar=fexecute($UpdateSessionCalendar);

    foreach($HidArrayOfCdId as $Index => $CdId)
    {
        $StartDate=$_POST["SD_".$CdId];
        $EndDate=$_POST["ED_".$CdId];
        
        $SqlInsertDate="insert into `CtCetAdvtCalendar`(`SnNo`, `FacId`,`CoId`, `AdvtType`, `StartDate`, `EndDate`, `EntryFlag`, `EntryUser`, `EntryTime`,`EntryStat`,`IsApprove`,`ApprovedBy`,`ApprovedOn`,`EditRemark`,`AdvtNo`) VALUES ('$sel_session', '$sel_faculty','$sel_course', '$CdId', '$StartDate', '$EndDate', 'E', '$LoginId', '$CurrentTime','1','N','','','$EditRemark','$AdvtNo')";
        $ReSInsert=fexecute($SqlInsertDate);
        
    }
    if($ReSInsert)
    {
        ?><script type="text/javascript">ajax_combo3("SessionCalendarForAdvtSave.php","#SessionCalendar","#ShowTbl","",".body_overlay","ShowTbl");</script><?
        new_alert('fa fa-check', 'SUCCESS', 'Session Calendar Dates Saved Successfully...!', 'Green', 'close');
		exit();
    }
    else 
    {
        ?><script type="text/javascript">ajax_combo3("SessionCalendarForAdvtSave.php","#SessionCalendar","#ShowTbl","",".body_overlay","ShowTbl");</script><?
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Session Calendar Dates ...!', 'Red', 'close');
		exit();
    }
}
if ($_GET['spcl_value']=='EditCalender') 
{
    $GetRemark=get_val("select EditRemark from CtCetAdvtCalendar where SnNo='$sel_session' and FacId='$sel_faculty' and CoId='$sel_course' and EntryStat='1' order by Id DESC limit 1","EditRemark");
    ?>
    <script type="text/javascript">$("#BtnSave").attr("disabled",false);$("#BtnSave").attr('onclick','ajax_combo3("SessionCalendarForAdvtSave.php","#SessionCalendar","#SaveMsg","",".body_overlay","SaveCalender","RemarkAdd")');
    $("#BtnEdit").attr("disabled",true);$("#EditRemark").attr("disabled",false);$("#EditRemark").val("<? echo $GetRemark; ?>");ajax_combo3("SessionCalendarForAdvtSave.php","#SessionCalendar","#ShowTbl","",".body_overlay","ShowTbl","Edit");
    </script>
    <?
}
?>
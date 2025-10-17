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
    ?><script>$("#abc").hide();$("#Print").prop("disabled", true);</script><?
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("CourseAdvtAprovalSave.php","#CourseApproval","#td_course","",".body_overlay","CourseCombo")');
}
if($_GET['spcl_value']=='CourseCombo')
{
    $ValidArray=['sel_course'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#abc").hide();$("#Print").prop("disabled", true);</script><?
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("CourseAdvtAprovalSave.php","#CourseApproval","#ShowTbl","",".body_overlay","ShowTbl")');
}
if($_GET['spcl_value']=='ShowTbl')
{
    if ($sel_session!='' and $sel_course!='' and $sel_faculty!='') 
    {
       ?><script>$("#abc").show();$("#Print").prop("disabled", false);</script><?
        include("CourseAdvtAprovalTbl.php");
    }
    else{?><script>$("#abc").hide();$("#Print").prop("disabled", true);</script><?}
}

if($_GET['spcl_value']=='SaveApprove')
{
    $ValidArray=['sel_session','sel_faculty','sel_course'];
   
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    
    foreach ($ArrOfAdvtNo as $key => $value) 
    {
        $ApprovStat=$_POST['Approv_'.$value];
        $UpdateSessionCalendar="update CtCetAdvtCalendar set IsApprove='$ApprovStat',ApprovedBy='$login_id',ApprovedOn='$CurrentTime' where  SnNo='$sel_session' and FacId='$sel_faculty' and CoId='$sel_course' and AdvtNo='$value' and EntryStat='1' ";
        $ResultSessionCalendar=fexecute($UpdateSessionCalendar);
    }

    if($ResultSessionCalendar)
    {
        ?><script type="text/javascript">ajax_combo3("CourseAdvtAprovalSave.php","#CourseApproval","#ShowTbl","",".body_overlay","ShowTbl");</script><?
        new_alert('fa fa-check', 'SUCCESS', 'Advertise Approved Successfully...!', 'Green', 'close');
        exit();
    }
    else 
    {
        ?><script type="text/javascript">ajax_combo3("CourseAdvtAprovalSave.php","#CourseApproval","#ShowTbl","",".body_overlay","ShowTbl");</script><?
        new_alert('fa fa-warning', 'WARNING', 'Failed To Approved Advertise...!', 'Red', 'close');
        exit();
    }
    
}
?>
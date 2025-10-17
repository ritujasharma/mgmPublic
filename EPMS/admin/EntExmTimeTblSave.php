<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='Session')
{
	?><script type="text/javascript">$(".abc").hide(); $("#print").attr("disabled",true); </script>  <?
    $ArrBlank=["AdmModeType"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($_REQUEST['spcl_value']=='FlushTextBoxes1')
{
	?><script type="text/javascript">$(".abc").hide(); $("#print").attr("disabled",true); 
    ajax_combo3("EntExmTimeTblSave.php","#ExamTimeTable","#ShowList","",".body_overlay","ShowList")</script>  <?
    
}
elseif($_REQUEST['spcl_value']=='ShowDays')
{
    $del_id=$_REQUEST['del_id'];
    echo date("l",strtotime($del_id));
}
elseif($_GET['spcl_value']=='ShowList')
{
	?><script type="text/javascript">$(".abc").show(); $("#print").attr("disabled",false); </script>  <?
    if(!empty($AdmModeType)){include('EntExmTimeTblList.php');}
}
elseif($_GET['spcl_value']=='SaveTimeTbl')
{
	$ArrBlank=['sel_session',"AdmModeType"];
    foreach($ArrBlank as $Element)
    {
        if(empty($$Element))
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select All Fields ...!', 'Red', 'close','','','','',$Element); exit();
        }
    }
    
	unset($ArrExmDt); unset($ArrFrmTym); unset($ArrToTym);
    foreach($ArrAdmModeId as $AdmKey => $AdmModeId)
    {
        $ArrExmDt[]=$ExmDt=$_REQUEST['ExmDt'. $AdmModeId];
        $ArrFrmTym[]=$FrmTym=$_REQUEST['FrmTym'. $AdmModeId];
        $ArrToTym[]=$ToTym=$_REQUEST['ToTym'. $AdmModeId];

        if(!empty($ExmDt) or !empty($FrmTym) or !empty($ToTym))
        {
            $ArrCheck=[$ExmDt,$FrmTym,$ToTym];
            $ArrCheckMsg=["Date of Examination",'From Time','To Time'];
            foreach($ArrCheck as $Key => $Chk)
            {
                if(empty($Chk))
                {
                    new_alert('fa fa-warning', 'WARNING', 'Please Select '.$ArrCheckMsg[$Key].' For '. $ArrAdmModeName[$AdmKey].' ...!', 'Red', 'close','','','','',$Element); exit();
                }
            }
        }
        if(!empty($FrmTym) and  !empty($ToTym) and strtotime($FrmTym) > strtotime($ToTym))
        {
            new_alert('fa fa-warning', 'WARNING', 'From Time Should Not Be Greater Than  To Time...!', 'Red', 'close','','','','',$Element); exit();
        }
    }
    $ArrExmDt=array_filter($ArrExmDt);
    $ArrFrmTym=array_filter($ArrFrmTym);
    $ArrToTym=array_filter($ArrToTym);
    if($mode=='fresh' and empty($ArrExmDt) and empty($ArrFrmTym) and empty($ArrToTym))
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Add Atleast One Time Table Details...!', 'Red', 'close','','','','',$Element); exit();
	}

    foreach($ArrAdmModeId as $AdmKey => $AdmModeId)
    {
        $ExmDt=$_REQUEST['ExmDt'. $AdmModeId];
        $FrmTym=$_REQUEST['FrmTym'. $AdmModeId];
        $ToTym=$_REQUEST['ToTym'. $AdmModeId];

        $HidExmDt=$_REQUEST['HidExmDt'. $AdmModeId];
        $HidFrmTym=$_REQUEST['HidFrmTym'. $AdmModeId];
        $HidToTym=$_REQUEST['HidToTym'. $AdmModeId];

        if($ExmDt!=$HidExmDt or $FrmTym!=$HidFrmTym or $ToTym!=$HidToTym)
        {
            $UpdateCtCetTimeTable="update CtCetTimeTable set EntryStat='0' where SnNo='$sel_session' and EntId='$AdmModeId' and EntryStat='1' ";
            $ResCtCetTimeTable=fexecute($UpdateCtCetTimeTable);

            if(!empty($FrmTym) and  !empty($ToTym) and !empty($ToTym))
            {
                $SqlInsert="INSERT INTO `CtCetTimeTable`(`SnNo`, `EntId`, `EntDate`, `EntStartTime`, `EntEndTime`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$sel_session','$AdmModeId','$ExmDt','$FrmTym','$ToTym','1','$login_id','$TimeStamp')";
                $ResInsert=fexecute($SqlInsert);
            }
        }
    }
    ?><script>ajax_combo3("EntExmTimeTblSave.php","#ExamTimeTable","#ShowList","",".body_overlay","ShowList")</script><?
    if($ResCtCetTimeTable and $ResInsert)
    {
        new_alert('fa fa-check', 'Success', 'Exam Time Table Added Successfully...!', 'Green', 'close','','','','',''); exit(); 
    }
    elseif($ResCtCetTimeTable and !$ResInsert)
    {
        new_alert('fa fa-check', 'Success', 'Exam Time Table Removed Successfully...!', 'Green', 'close','','','','',''); exit(); 
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong Please Try Again...!', 'Red', 'close','','','','',''); exit(); 
    }
}
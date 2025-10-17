<?
session_start();
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='Req_Type')
{
    $ArrBlank=["sel_session","sel_faculty","sel_level","sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["sel_faculty","sel_level","sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?><script>$(".abc").hide();</script><?
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_level","sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?><script>$(".abc").hide();</script><?
}
elseif($_REQUEST['spcl_value']=='CoLevel')
{
	$ArrBlank=["sel_course"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","","","form-control input-sm",$disabled,'ajax_combo3("DupCertiPaySave.php","#PayApprv","#SaveMessage","",".body_overlay","Course");',"","","",$compl,$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive);
	?><script>$(".abc").hide();</script><?
}
elseif($_REQUEST['spcl_value']=='Course')
{
    ?><script>ajax_combo3("DupCertiPaySave.php","#PayApprv","#ShowStudList","",".body_overlay","ShowStudList");</script><?
    ?><script>$(".abc").hide();</script><?
}
elseif($_REQUEST['spcl_value']=='ShowStudList')
{
    ?><script>$(".abc").hide();</script><?
	if($sel_session!='' and $sel_faculty!='' and $sel_level!='' and $sel_course!='')
    {
		?><script>$(".abc").show();</script><?
        require("DuplicertiPayApprvTbl.php");
    }
}
if($_REQUEST['spcl_value']=="ApprvPayment")
{
    foreach ($AllStudentList as $key => $StuId)
    {
        $PrevChkBxVal=$AllOldChkBx[$Key];
        $StuUniqId = $AllStudentUniqueId[$key];
        $TcLcGenStat = $ArrTcLcGenStat[$key];
       
       	if($TcLcGenStat!=1)
       	{
			if(in_array($StuId,$StuPayStat) and $PrevChkBxVal!='3')
	        {
	           $UpdSql = "UPDATE TcLcMaster set StuPayStat='3' , EntryBy='$login_id', EntryTime ='$TimeStamp' where StuUniqId ='$StuUniqId' and TcLcId ='$StuId' and TcLcStat='1' limit 1";
	        }
	        elseif(!in_array($StuId,$StuPayStat) and $PrevChkBxVal!='2')
	        {
	            $UpdSql = "UPDATE TcLcMaster set StuPayStat='2', EntryBy='$login_id', EntryTime ='$TimeStamp' where StuUniqId ='$StuUniqId' and TcLcId ='$StuId' and TcLcStat='1' limit 1";
	        }
	        $ResSql=fexecute($UpdSql);
       	}
    }
    if ($ResSql) 
    {
        ?><script>ajax_combo3("DupCertiPaySave.php","#PayApprv","#ShowStudList","",".body_overlay","ShowStudList");</script><?
        new_alert('fa fa-check', 'SUCCESS',' Details Update Successfully...!', 'green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Save Details...!', 'Red', 'close','','','');
        exit();
    } 
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
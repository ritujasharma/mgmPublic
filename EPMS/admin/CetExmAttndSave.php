<?
$ShowHeader='0';
$ShowFooter='0';
require_once("../shared/shared_files.php");
extract($_POST);
if($_REQUEST['spcl_value']=='td_faculty')
{
	$HtmlArray=['sel_faculty','EntId','District','sel_college'];
	foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
   select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("CetExmAttndSave.php","#Cetexmattnd","#td_CetType","",".body_overlay","td_CetType")');
}
elseif($_REQUEST['spcl_value']=='td_CetType')
{
	$HtmlArray=['EntId','District','sel_college'];
	foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    SelectCetType(" FacId='$sel_faculty'","1","form-control input-sm","EntId",'ajax_combo3("CetExmAttndSave.php","#Cetexmattnd","#td_District","",".body_overlay","td_District")',$compl,"CET Type");
}
elseif($_REQUEST['spcl_value']=='td_District')
{
	$HtmlArray=['District','sel_college'];
	foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    select_district("1",$required,$size,"form-control input-sm chosen",$disabled,"1",'ajax_combo3("CetExmAttndSave.php","#Cetexmattnd","#td_college","",".body_overlay","td_college")',"1","District","","27","District");
}
elseif($_REQUEST['spcl_value']=='td_college')
{
	$HtmlArray=['sel_college'];
	foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
     $condition=" where CfDsId='$District'";
    select_college("1","","","form-control input-sm chosen",$disabled,$condition,"",'ajax_combo3("CetExmAttndSave.php","#Cetexmattnd","#ShowStudList","",".body_overlay","ShowStudList")');
}
elseif ($_REQUEST['spcl_value']=='ShowStudList') 
{
	include("CetExmAttndTbl.php");
}
elseif($_REQUEST['spcl_value']=='SaveAttnd')
{
	 foreach($ArrStuCetId as $SingleStuCetId => $Value)
	 {
	 	  $StuAttStatUpd=$_POST['StuAttendStat_'.$Value];
	 	  $RemarkSave=$_POST['remarks_'.$Value];
		  
	 	  if($StuAttStatUpd!='')
	 	  {
			$SqlUpdStudAtt="update CtCetStuRequest set StuAttendStat='$StuAttStatUpd', StuAttendRmk='$RemarkSave' where StuCetId='$Value'" ;
	 	  
			$ResUpdStudAtt=fexecute($SqlUpdStudAtt);
	 	  }
	 }
	 ?><script>ajax_combo3("CetExmAttndSave.php","#Cetexmattnd","#ShowStudList","",".body_overlay","ShowStudList");</script><?
	 if($ResUpdStudAtt)
	 {
	 	 new_alert('fa fa-check', 'SUCCESS', 'Attendance Status Details Updated Successfully...!', 'Green', 'close','','','');
        exit();
	 }
	 else
	 {
	 	new_alert('fa fa-warning', 'WARNING', 'Failed To Update Attendance Details...!', 'Red', 'close','','','');
        exit();
	 }
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
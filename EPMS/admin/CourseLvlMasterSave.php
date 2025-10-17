<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='SaveCoLvl')
{
	 $ValidArray=['LevelCode','LevelName','LevelDesc','LevelSeq','AlwCrntAcadOdr','AlwCrntAcad','AlwCrntAcadCompl'];
	 foreach($ValidArray as $HtmlEle)
	 {
		 if($$HtmlEle=='')
		 {
			 	new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
				$SaveDetails="False";
				include("CourseLvlMasterSaveTbl.php");
				exit();
		 }
	 }
	 if($SaveDetails!="False")
	 {
	 	$chkDup=get_val("select LevelCode from CtCourseLevel where LevelCode='$LevelCode' limit 1","LevelCode");
	 	$chkSeq=get_val("select LevelSeq from CtCourseLevel where LevelSeq='$LevelSeq' limit 1","LevelSeq");
	 	if($chkDup!='' or $chkSeq!='')
	 	{
	 		$ValidArray=['LevelCode','LevelSeq'];
			foreach($ValidArray as $HtmlEle)
	        {
	            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	        } 
			include("CourseLvlMasterSaveTbl.php");
	        new_alert('fa fa-warning', 'WARNING', 'Level Code or Sequence Already In Use...!', 'Red', 'close','','','','');
	        exit();
	 	}
	 	else
	 	{
	 		$SqlCoLvl="INSERT INTO CtCourseLevel(LevelId, LevelCode, LevelName, LevelDesc, LevelSeq, Eligibility, AlwCrntAcad, AlwCrntAcadCompl, AlwCrntAcadOdr, EntryStat, EntryBy, EntryTime) VALUES ('','$LevelCode','$LevelName','$LevelDesc','$LevelSeq','$Eligibility','$AlwCrntAcad','$AlwCrntAcadCompl','$AlwCrntAcadOdr','E','$login_id','$TimeStamp')";
	 		$ResCoLvl=fexecute($SqlCoLvl);
			$LastInsId = $conn->insert_id;
			$ValidArray=['LevelCode','LevelName','LevelDesc','LevelSeq','AlwCrntAcadOdr','AlwCrntAcad','AlwCrntAcadCompl'];
			foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}
		   if($ResCoLvl)
			{
				$Master="CourseLevel";
				$Data=array('Mode'=>'I', 'SmbId' =>$LastInsId, 'LevelCode'=>$LevelCode, 'LevelName'=>$LevelName, 'LevelDesc'=>$LevelDesc, 'LevelSeq'=>$LevelSeq);
				WebApi(WEB_API_MODE, $Master, $Data);
				
				include("CourseLvlMasterSaveTbl.php");
				new_alert('fa fa-success', 'Success', 'Course Level Details Saved Successfully...!', 'Green', 'close','','','','');
				exit();
			}
			else {
			   include("CourseLvlMasterSaveTbl.php");
				new_alert('fa fa-warning', 'WARNING', 'Unable To Save Course Level Details...!', 'Red', 'close','','','','');
				exit();
			}
	 	}
	 }
}
if($_REQUEST['spcl_value']=='dlt_colvl')
{
	$del_id=$_REQUEST['del_id'];
	$DltCoLvl = "DELETE FROM CtCourseLevel WHERE LevelId='$del_id'";
	$ResDel=fexecute($DltCoLvl);
	$ValidArray=['LevelId','LevelCode','LevelName','LevelDesc','LevelSeq','AlwCrntAcadOdr','AlwCrntAcad','AlwCrntAcadCompl'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("CourseLvlMasterSave.php","#CoLvlfrm","#CoLvl_display","",".body_overlay","SaveCoLvl");');
	</script><?
	if($ResDel)
    {
		$Master="CourseLevel";
		$Data=array('Mode'=>'D', 'SmbId' =>$del_id);
		WebApi(WEB_API_MODE, $Master, $Data);
        include("CourseLvlMasterSaveTbl.php");
        new_alert('fa fa-success', 'WARNING', 'Course Level Details Deleted Successfully...!', 'Red', 'close','','','','');
        exit();
    }
    else {
        include("CourseLvlMasterSaveTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Course Level Details...!', 'Red', 'close','','','','');
        exit();
    }
}
if($_REQUEST['spcl_value']=='edit_colvl')
{
	$del_id=$_REQUEST['del_id'];
	$SqlEdit="select * from CtCourseLevel where LevelId='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);
	$ValidArray=['LevelId','LevelCode','LevelName','LevelDesc','LevelSeq','AlwCrntAcadOdr','AlwCrntAcad','AlwCrntAcadCompl'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
    ?><script>$("#btn_save").val("Update");
	$('#btn_save').attr('onclick','return ajax_combo3("CourseLvlMasterSave.php","#CoLvlfrm","#CoLvl_display","",".body_overlay","update_lvl","<? echo $LevelId; ?>");');
	</script><?
	include("CourseLvlMasterSaveTbl.php");
    exit(); 
}
if($_REQUEST['spcl_value']=='update_lvl')
{
	$ValidArray=['LevelCode','LevelName','LevelDesc','LevelSeq','AlwCrntAcadOdr','AlwCrntAcad','AlwCrntAcadCompl'];
	foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			include("CourseLvlMasterSaveTbl.php");
			exit();
		}
    }
    $del_id=$_REQUEST['del_id'];
    $SqlUpdate="UPDATE CtCourseLevel SET LevelCode='$LevelCode',LevelName='$LevelName',LevelDesc='$LevelDesc',LevelSeq='$LevelSeq',AlwCrntAcad='$AlwCrntAcad',AlwCrntAcadCompl='$AlwCrntAcadCompl',AlwCrntAcadOdr='$AlwCrntAcadOdr',EntryBy='$login_id',EntryTime='$TimeStamp' WHERE  LevelId='$del_id' limit 1";
   $ResUpdate=fexecute($SqlUpdate);
   $ValidArray=['LevelId','LevelCode','LevelName','LevelDesc','LevelSeq','AlwCrntAcadOdr','AlwCrntAcad','AlwCrntAcadCompl'];
   foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("CourseLvlMasterSave.php","#CoLvlfrm","#CoLvl_display","",".body_overlay","SaveCoLvl");');
	</script><?
	if($ResUpdate)
    {
		$Master="CourseLevel";
		$Data=array('Mode'=>'U', 'SmbId' =>$del_id, 'LevelCode'=>$LevelCode, 'LevelName'=>$LevelName, 'LevelDesc'=>$LevelDesc, 'LevelSeq'=>$LevelSeq);
		WebApi(WEB_API_MODE, $Master, $Data);
		
        include("CourseLvlMasterSaveTbl.php");
        new_alert('fa fa-success', 'Success', 'Course Level Updated Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else {
        include("CourseLvlMasterSaveTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update Course Level Details...!', 'Red', 'close','','','','');
        exit();
    }
}
?>
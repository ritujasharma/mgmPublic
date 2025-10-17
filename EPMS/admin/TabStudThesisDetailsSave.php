<?
require_once("../shared/shared_files.php");
extract($_POST);

$spcl_value=$_GET['spcl_value'];
date_default_timezone_set('Asia/Kolkata');
$date=date('Y-m-d h:i:s');
$Pay_Stat=get_val("select Pay_Stat from  ".TABLE_THESIS." where `AfId`='$AfId' and App_Stat!=''","Pay_Stat");
//validation of session calendar for documents//

if($_REQUEST['spcl_value']=='chk')
{
	if(SESSION_CALENDAR=="True")
	{
		//$sql="select ExmId,SnSrNo,EfEmId from ExamForms   where EfId='$EfId'  and EfRollNo!='' and EfPayStat='E' ";
		$sql="select ExmId,SnSrNo,EmId from CtAdmsnForm   where AfId='$AfId' ";
		$res=fexecute($sql);
		$count=0;
		while($data=farray_fetch($res))
		{
			extract($data);
		}
		$sel_doc='31';
		$SnDtType=DataEntryStat($ExmId, $EmId, $sel_doc, $CurrentDate, $ExtraParam, "1", "Exam Form Filling Date Is Closed...!");
		if($SnDtType=="")
		{
			if($Pay_Stat!='1')
			{
				?><script>
				$('#pid').html('Session is Closed...!');
				</script><?
				?><script>$("#Topic").prop("disabled",true);</script><?	
				?><script>$("#sel_dissertation").prop("disabled",true);</script><?	
				?><script>$("#BtnPersDetsSaveC").prop("disabled",true);</script><?	
				
			}
		}
		else
		{
			$app_stat=get_val("select App_Stat from " . TABLE_THESIS . " where 	`Mobile`='$Uname'limit 1","App_Stat");
			$app=['Y','G','E'];
			if(!in_array($app_stat,$app) && $Pay_Stat!='1')
			{
				?><script>$("#Topic").prop("disabled",false);</script><?	
				?><script>$("#sel_dissertation").prop("disabled",false);</script><?	
				?><script>$("#BtnPersDetsSaveC").prop("disabled",false);</script><?	
			} 
		}
	}
	if($Pay_Stat=='1')
	{
		?><script>
		$('#pid').html('Payment Done...!');
		</script><?
		?><script>$("#Topic").prop("disabled",true);</script><?	
		?><script>$("#sel_dissertation").prop("disabled",true);</script><?	
		?><script>$("#BtnPersDetsSaveC").prop("disabled",true);</script><?	
	}
}

if($_REQUEST['spcl_value']=='SavePersonalDetails')
{

	$Chk_Dup=get_val("select count(*) as cnt from " . TABLE_THESIS . " where `AfId`='$AfId'","cnt");
	if($Chk_Dup=='0')
	{
		$sql="select RgNo,SnSrNo,EmId from CtAdmsnForm   where AfId='$AfId'  ";
		$res=fexecute($sql);
		$count=0;
		while($data=farray_fetch($res))
		{
			extract($data);
		}
		$SqlPersonalDetails="INSERT INTO ".TABLE_THESIS."( `RgNo`, `StuSnNo`, `TeacherId`,`AfId`,`EfId`, `EmId`, `Topic`, `TypOfDissertation`, `EntryStat`, `EntryTime`) VALUES ('$RgNo','$SnSrNo','','$AfId','$EfId','$EmId','$Topic','$sel_dissertation','1','$date')";
		$ResPersonalDetails=fexecute($SqlPersonalDetails);
		$LastInsIdPers=$LastInsId=$conn->insert_id;
		
		$SuccessMessage="Student Details Saved Successfully...!";
		$FailureMessage="Unable To Save Student  Details...!";
						
		if($ResPersonalDetails)
		{
			new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close','','','','');
			exit();
		}
		else
		{
			new_alert('fa fa-warning', 'Warning', $FailureMessage, 'Red', 'close','','','','');
			exit();
		}
	}
}


?>


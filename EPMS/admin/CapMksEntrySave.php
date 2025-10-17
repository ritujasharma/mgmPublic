<?php
require_once("../shared/shared_files.php");
extract($_POST);
$Id=$_GET['del_id'];
$login_id=$_SESSION['login_id'];
$TimeStamp=date('Y-m-d h:i:sa');
$SpclValue=$_REQUEST['spcl_value'];
$sel_college=$_SESSION['CgId'];
$UniqBCode=trim(substr($TxtBatchOrBNo,1));
$ArrExmnr=['1','2','3'];

if($SpclValue=="SaveMarks" and !empty($TxtBatchOrBNo))
{
	if($Remark!='')
	{
		$TxtMks=$Remark;
	}

	$ValidArray=['TxtBatchOrBNo','TxtMks','Exminr'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
			new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element); exit();
        }
	}
	$SqlAnsExmPrintMaster="SELECT * FROM `AnsExmPrintMaster` where ( AnsBNo='$TxtBatchOrBNo' or AnsExmBarcode='$UniqBCode') and CapCentId='$sel_college' and AnsStat='1' and EntryStat='1' and AnsBundleNo!='0' limit 1";
	$ResAnsExmPrintMaster=fexecute($SqlAnsExmPrintMaster);
	$CountAnsExmPrintMaster=mysqli_num_rows($ResAnsExmPrintMaster);
	if($CountAnsExmPrintMaster > 0)
	{
		$GetAnsExmPrintMaster=farray_fetch($ResAnsExmPrintMaster);
		extract($GetAnsExmPrintMaster);
		$ExplodeChildEsId=array_filter(explode("|", $ChildEsId));
		$LastChildEsIdKey= end(array_keys($ExplodeChildEsId));
		$LastChildEsId=$ExplodeChildEsId[$LastChildEsIdKey];

		$ArrayChildEsId=array_filter(explode('|',$ChildEsId));
		$Index=sizeof($ArrayChildEsId);
		$EndOfSeq=$ArrayChildEsId[$Index];
		
		$SnSrNo=GetSnSrNo($sel_session);
		$ExmSrNo=GetExmSrNo($ExmId);
		
		$AfId=get_val("SELECT AfId FROM `ExamForms` where EfId='$EfId' limit 1","AfId");
		
		if($HidMarksChildEsId!=$ChildEsId)
		{
			$SqlExams="SELECT EmVal, EmValDev FROM `Exams` where EmId='$EmId' limit 1";
			$ResExams=fexecute($SqlExams);
			$GetExams=farray_fetch($ResExams);
			extract($GetExams);

			if($EmVal=='' or $EmVal=='0')
			{
				new_alert('fa fa-close', 'WARNING', 'Please Define Evaluation Criteria First In Exam Master...!', 'Red', 'close','','','',"TxtMks","TxtMks");
				exit();
			}

			$SqlExamSub="select EsPassMarks, EsMaxMarks from ExamSub where EsId='$EndOfSeq' limit 1";
			$ResExamSub=fexecute($SqlExamSub);
			$GetExamSub=farray_fetch($ResExamSub);
			extract($GetExamSub);

			$GetMarksId=get_val("select MarksId from CtStuMarkMaster where SnNo='$sel_session' and SnSrNo='$SnSrNo' and ExmId='$ExmId' and ExmSrNo='$ExmSrNo' and EmId='$EmId' and EsId='$EsId' and ChildEsId='$ChildEsId' limit 1","MarksId");
			if(empty($GetMarksId))
			{
				$SqlCtStuMarkMaster="INSERT INTO `CtStuMarkMaster`(`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `ChildEsId`, `ChildSeq`, `MaxMarks`) VALUES ('$sel_session','$SnSrNo','$ExmId','$ExmSrNo','$EmId','$EsId','$ChildEsId','','$EsMaxMarks')";
				$ResSqlCtStuMarkMaster=fexecute($SqlCtStuMarkMaster);
				$GetMarksId = $conn->insert_id;
			}
		}
		elseif($HidMarksChildEsId==$ChildEsId)
		{
			$GetMarksId=$HidGetAutoMarksId;
			$EmVal=$HidGetEmVal;
			$EsPassMarks=$HidGetEsPassMarks;
			$EsMaxMarks=$HidGetEsMaxMarks;
			$EmValDev=$HidGetEmValDev;
		}
		?>
		<script>
			$("#HidMarksChildEsId").val('<?php echo $ChildEsId; ?>');
			$("#HidGetAutoMarksId").val('<?php echo $GetMarksId; ?>');
			$("#HidGetEmVal").val('<?php echo $EmVal; ?>');
			$("#HidGetEsPassMarks").val('<?php echo $EsPassMarks; ?>');
			$("#HidGetEsMaxMarks").val('<?php echo $EsMaxMarks; ?>');
			$("#HidGetEmValDev").val('<?php echo $EmValDev; ?>');
		</script>
		<?php
		if($TxtMks > $EsMaxMarks and $TxtMks!='AB' and $Remark=='')
		{
			new_alert('fa fa-close', 'WARNING', 'Entered Marks Should Not Be Greater Than '.$EsMaxMarks.'...!', 'Red', 'close','','','',"TxtMks","TxtMks");
			exit();
		}
		elseif(!is_numeric($TxtMks) and $Remark=='')
		{
			new_alert('fa fa-close', 'WARNING', 'Entered Marks Should Be Numeric...!', 'Red', 'close','','','',"TxtMks","TxtMks");
			exit();
		}
		else
		{
			if(PARAM_CONFIG_MODE=='MUHS' and $EsPassMarks>0)
            {
                //$TxtMks=round($TxtMks);
                $TxtMks=($TxtMks);
			}
			
			if($EsPassMarks>$TxtMks) 
			{ 
				$PassFailStat='0'; 
			}
			else 
			{ 
				$PassFailStat='1'; 
			}
			$ExaminerName="E".$Exminr;
			
			//function to check marks entry flag to allow entry of marks. Only one time marks entry is allowed for cap marks entry user
			$ArrOfStatus=CapMarksEntry($GetMarksId,$CollegeId,$AfId,$EfId,$EfRgId,$TxtMks,'0',$PassFailStat,$ExaminerName,'V',$login_id,$CurrentTime,$AnsExmBarcode,$Remark);

			if($ArrOfStatus[0]=='1' and ($ExaminerName=='E1' or $ExaminerName=='E2'))
			{
				$ArrOfResult=ChkEvaluationCriteria($EmVal,$EmValDev,$EsPassMarks,$EsMaxMarks,$GetMarksId,$AfId,$EfId);
				if($ArrOfResult[0]=='1')
				{
					CapMarksEntry($GetMarksId,$CollegeId,$AfId,$EfId,$EfRgId,'0','0','0',$ArrOfResult[2],'N',$login_id,$CurrentTime,$AnsExmBarcode);
				}
			}
			
			?><script>$("#ShowAnsDetails").hide();</script><?
			?><script>$("#SaveMks").attr('disabled',true);</script><?
			?><script>$("#Search").attr('disabled',false);</script><?
			?><script>$("#TxtMks").attr('disabled',false);</script><?
			?><script>$("#TxtMks").val('');</script><?
			?><script>$("#Exminr").val('');</script><?
			?><script>$("#TxtBatchOrBNo").val('');</script><?
			new_alert($ArrOfStatus[4], $ArrOfStatus[2], $ArrOfResult[1].$ArrOfStatus[1], $ArrOfStatus[3], 'close','','','',$Element,'TxtMks'); exit();
		}
	}
	else 
	{
		?><script>$("#ShowAnsDetails").hide();</script><?
		?><script>$("#SaveMks").attr('disabled',true);</script><?
		?><script>$("#Search").attr('disabled',false);</script><?
		?><script>$("#TxtMks").attr('disabled',false);</script><?
		new_alert($ArrOfStatus[4], 'WARNING', 'Please Register The Answersheet First...!', 'Red', 'close','','','',$Element,'TxtMks'); exit();
	}


}
elseif($SpclValue=="ShowAnsDetails" and !empty($TxtBatchOrBNo))
{
	?><script>$("#ShowAnsDetails").show(); $("#Search").attr('disabled',true);</script><?
	$ValidArray=['TxtBatchOrBNo'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
			new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element); exit();
        }
	}?>
	<script>$('#SaveMks').attr('disabled', false); $("#Exminr").val('');</script><?
    include("CapMksEntryTbl.php");
}
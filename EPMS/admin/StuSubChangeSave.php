<?php
session_start();
$login_id=$_SESSION['login_id'];
$SpclValue=$_REQUEST['spcl_value'];
require_once("../shared/shared_files.php");
extract($_POST); 

if($_REQUEST['spcl_value']=='Exam')
{
	$HtmlArray=['StuEmId','StubrId'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	?>
	<select class="form-control input-sm" name="StuEmId" id="StuEmId" onchange='ajax_combo3("StuSubChangeSave.php","#StuSubChangeForm", "#DivBranch", "", ".body_overlay", "Branch");'>
	<option value="">Select</option>
	<? 
	$GetPRN=get_val("select StuRgNo from TabStuPersonal where StuId='$StuId' and StuStat='1'","StuRgNo");
	$SqlExam="select * From CtAdmsnForm where RgNo='$GetPRN' and CfCoId='$StuCoId' and PassFailStat='0'";//change PassFailStat=0
	$ResExam=fexecute($SqlExam);
	while ($DataExam=farray_fetch($ResExam)) 
	{
		extract($DataExam);
		$ExamName=get_val("select EmName from Exams where EmId='$EmId' ","EmName");
		?>
		<option value="<?= $EmId ?>"><?= $ExamName ?></option>
		<?
	}
	?>
	</select>
	<?
}
if($_REQUEST['spcl_value']=='Branch')
{
	$HtmlArray=['StubrId'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	?>
	<select class="form-control input-sm" name="StubrId" id="StubrId" onchange='ajax_combo3("StuSubChangeSave.php","#StuSubChangeForm", "#DivSubject", "", ".body_overlay", "Subject");'>
	<option value="">Select</option>
	<? 
	$SqlBranch="select * From TabStuAcademic where StuId='$StuId' and StuAcadCoId='$StuCoId' and StuAcadEmId='$StuEmId' and StuStat='1'";
	$ResBranch=fexecute($SqlBranch);
		while ($DataBranch=farray_fetch($ResBranch)) 
		{
			extract($DataBranch);
			$BranchName=get_val("select branch_name from branch where CfBrId='$StuAcadBrId' ","branch_name");
			?>
			<option value="<?= $StuAcadBrId ?>"><?= $BranchName ?></option>
			<?
		}
	?>
	</select>
	<?
}
if($_REQUEST['spcl_value']=='Subject')
{
	$GetPRN=get_val("select StuRgNo from TabStuPersonal where StuId='$StuId' and StuStat='1'","StuRgNo");
	$SqlFetchPRN="select * From CtAdmsnForm where RgNo='$GetPRN' and CfCoId='$StuCoId' limit 1";
	$ResFetchPRN=fexecute($SqlFetchPRN);
	while ($DataFetchPRN=farray_fetch($ResFetchPRN)) 
	{
		extract($DataFetchPRN);
		unset($PipeArrayEsId);
		$PipeArrayEsId= array_filter(explode("|", $AdmEsId));
        foreach($PipeArrayEsId as $SingleEsId) {
            //print_r($SingleEsId);
			$ArrOfSingleesId[]=$SingleEsId;
        }
		$PipeArrOfesId[]="|".implode("|",$PipeArrayEsId)."|";	
	}
	?>
	<select class="form-control input-sm" name="OldData" id="OldData" onchange='ajax_combo3("StuSubChangeSave.php","#StuSubChangeForm", "#DivOpSubject", "", ".body_overlay", "OpSubject");'>
	<option value="">Select</option>
	<?
	foreach($ArrOfSingleesId as $ArraySingleEsId) {
		$SqlSingleEsId="select * From ExamSub where EsId='$ArraySingleEsId' and EsOpCode !=' ' and EntryStat='1'";
		$ResSingleEsId=fexecute($SqlSingleEsId);
		while ($DataSingleEsId=farray_fetch($ResSingleEsId)) 
		{
			extract($DataSingleEsId);
			//echo $EsName."<br>";
			?>
			<option value="<?= $EsId; ?>"><?= $EsName; ?></option>
			<?
		}
    }
	?>
	</select>
	<?
}
if($_REQUEST['spcl_value']=='OpSubject')
{
	$GetOpCode=get_val("select EsOpCode from ExamSub where EsId='$OldData'","EsOpCode");
	$GetPRN=get_val("select StuRgNo from TabStuPersonal where StuId='$StuId' and StuStat='1'","StuRgNo");
	$SqlFetchPRN="select * From CtAdmsnForm where RgNo='$GetPRN' and CfCoId='$StuCoId' limit 1";
	$ResFetchPRN=fexecute($SqlFetchPRN);
	while ($DataFetchPRN=farray_fetch($ResFetchPRN)) 
	{
		extract($DataFetchPRN);
		unset($PipeArrayEsId);
		$PipeArrayEsId= array_filter(explode("|", $AdmEsId));
	}
	$SqlSingleOpEsId="select * From ExamSub where EsEmId='$StuEmId' and EsStrId='StuBrId' and EsOpCode='$GetOpCode' and EntryStat='1'";//EsEmId='17' and EsStrId='$22'
	$ResSingleOpEsId=fexecute($SqlSingleOpEsId);
	while ($DataSingleOpEsId=farray_fetch($ResSingleOpEsId)) 
	{
		extract($DataSingleOpEsId);
		$ArrOpSubjectId[] = $EsId;
		$ArrOpSubjectName[] = $EsName;
	}
	?>
	<select class="form-control input-sm" name="NewData" id="NewData">
	<option value="">Select</option>
	<?
	foreach ($ArrOpSubjectId as $key => $value) {
		if (!in_array($value, $PipeArrayEsId)) {
			?>
			<option value="<?= $ArrOpSubjectId[$key]; ?>"><?= $ArrOpSubjectName[$key] ?></option>
			<?
		}
	}
	?>
	</select>
	<?
}

if($_SESSION['uniq_id']==""){
	$ReqMode='1';
}else{
	$ReqMode='2';
}

if($_REQUEST['spcl_value']=='SaveRequest')
{
	$GetPRN=get_val("select StuRgNo from TabStuPersonal where StuId='$StuId' limit 1","StuRgNo");

	//check empty fields
	$ValidArray=['NewData','ReasonForCorr'];
	foreach($ValidArray as $Element)
	{
		if($$Element=='')
		{
		  	new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		  	exit();
		}
	}

	// //check if student is applicable or not for change
	$ChkApplicable=get_val("SELECT ElgId from CtStuWrkFlwElgMaster WHERE RgNo='$GetPRN' and WrkFlwId='3' and EmId='$StuEmId' and ElgStat='1' limit 1","ElgId");
	if ($ChkApplicable != '')
    {
        new_alert('fa fa-warning', 'Warning', 'Exam form is Generated, Not able to change subject ...!', 'red', 'close','','','','');
        exit();
    }

	//check without any chaneg if user save data 
	$ValidOldArray=['OldData'];
	$ValidNewArray=['NewData'];
	foreach($ValidOldArray as $OldElement)
	{
		$OldDataArr[]=$$OldElement;
	}
	foreach($ValidNewArray as $NewElement)
	{
		$NewDataArr[]=$$NewElement;
	}
	$result=array_diff($OldDataArr,$NewDataArr);
	if(!$result){
		new_alert('fa fa-warning', 'WARNING', 'Changes Not Found...!', 'Red', 'close','','','',$Element);
		exit();
	}

    $FinalReqChangeDoc = '';

	//check duplicate 
	$ChkDup=get_val("SELECT ReqId from CorrectionRequest WHERE StuId='$StuId' and ReqType='3' and ApproveStat!='A' limit 1","ReqId");
	if ($ChkDup != '')
    {
        new_alert('fa fa-warning', 'Warning', 'Correction Request Already In Process...!', 'red', 'close','','','','');
        exit();
    }
    //
	$OldData= $OldData;
	$NewData= $NewData;
	$GetWrkFlwId=get_val("Select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='8' and WrkFlwOrder='1' limit 1","WrkFlwPId");
	$SqlRequest="INSERT INTO CorrectionRequest (StuSnNo, ReqMode, StuId, StuPRN, ReqType, EsCoId, EsEmId, EsBrId, OldData, NewData, ReqChangeDoc, ReasonForCorr,  PayStatus, EntryStat, EntryBy, EntryTime, ApproveStat)
		VALUES('$SnNo', '$ReqMode', '$StuId', '$GetPRN', '3', '$StuCoId', '$StubrId', '$StuEmId', '$OldData', '$NewData', '$FinalReqChangeDoc', '$ReasonForCorr', 'N', 'E', '$login_id', '$CurrentTime', '$GetWrkFlwId')";
	$ResRequest=fexecute($SqlRequest);
	$StuLoginId = $conn->insert_id;
	if($ResRequest)
    {
        new_alert('fa fa-check', 'Success', 'Subject Correction Request Saved Successfully...!', 'Green', 'close','','','','');
        $BtnReqMode = 'UpdateRequest';
        ?>
		<script>
			$("#PatBtn").removeAttr("disabled");
			$("#BtnSaveReq").val("Update");
			$("#ReqId").val("<?= $StuLoginId ;?>");
		</script>
        <?
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Save Request ....!', 'Red', 'close','','','','');
        exit();
    }
}


if($_REQUEST['spcl_value']=='UpdateRequest')
{
	//$ReqId=$_REQUEST['del_id'];
	//check empty fields
	$ValidArray=['NewData','ReasonForCorr'];
	foreach($ValidArray as $Element)
	{
		if($$Element=='')
		{
		  	new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		  	exit();
		}
	}

    $GetReqId=get_val("select ReqId from CorrectionRequest where StuId='$StuId' and ReqType='3' and RejectRemark!='-11' and PayStatus='Y' limit 1","ReqId");

    if ($GetReqId == '') {
		$SqlRequest="UPDATE CorrectionRequest SET EntryTime='$CurrentTime', NewData='$NewData', ReasonForCorr='$ReasonForCorr' WHERE ReqId='$ReqId' and ReqType='3' limit 1";
    }else{
		$GetWrkFlwId=get_val("Select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='8' and WrkFlwOrder='2' limit 1","WrkFlwPId");
    	$SqlRequest="UPDATE CorrectionRequest SET EntryTime='$CurrentTime', NewData='$NewData', ReasonForCorr='$ReasonForCorr', RejectRemark='-11', `ApproveStat`='$GetWrkFlwId' WHERE ReqId='$ReqId' and ReqType='3' and RejectRemark!='-11' and PayStatus='Y' limit 1";
    }
	$ResRequest=fexecute($SqlRequest);
	if($ResRequest)
    {
        new_alert('fa fa-check', 'Success', 'Subject Correction Request Updated Successfully...!', 'Green', 'close','','','','');
        if ($GetReqId == '') {
        ?>
        <script type="text/javascript">
			$("#BtnSaveReq").attr("disabled","disabled");
        </script>
        <?
    	}
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Update Request ....!', 'Red', 'close','','','','');
        exit();
    }
}

if($_REQUEST['spcl_value']=='PayNow')
{
	//$StuId=$_REQUEST['del_id'];
	$GetWrkFlwId=get_val("Select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='8' and WrkFlwOrder='2' limit 1","WrkFlwPId");
	$SqlRequest="UPDATE CorrectionRequest SET PayStatus='Y', `ApproveStat`='$GetWrkFlwId', `ApproveBy`='$login_id' WHERE ReqId='$ReqId' and ReqType='3' and PayStatus='N' limit 1";
	$ResRequest=fexecute($SqlRequest);
	if($ResRequest)
    {
        new_alert('fa fa-check', 'Success', 'Payment Save Successfully...!', 'Green', 'close','','','','');
        ?>
        <script type="text/javascript">
			$("#PatBtn").attr("disabled","disabled");
			$("#BtnSaveReq").attr("disabled","disabled");
		</script>
        <?
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Save Payment ....!', 'Red', 'close','','','','');
        exit();
    }
}

if($_REQUEST['spcl_value']=='ApproveRequest')
{
	//$ReqId = $_REQUEST['del_id'];
	$SqlWrkFlwData="SELECT WrkFlwPId,WrkFlwOrder,WrkFlwStatus,WrkFlwRole From CtWrkFlwProcess where WrkFlwId='8'";
	$ResWrkFlwData=fexecute($SqlWrkFlwData);
	while ($DataWrkFlwData=farray_fetch($ResWrkFlwData))
	{
		extract($DataWrkFlwData);
		$ArrWrkFlwPId[]=$WrkFlwPId;
		$ArrWrkFlwStatus[]=$WrkFlwStatus;
		$ArrWrkFlwRole[]=$WrkFlwRole;
	}
	$UsrRoleId=$_SESSION['UsrRoleId'];
	$UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
	foreach ($ArrWrkFlwRole as $key => $value) {
		if ($value == $UsrRoleAutoId) {
			if ($ArrWrkFlwStatus[$key] !='E') {
				$NewApproveStat = $ArrWrkFlwPId[$key]+1;
				$SqlApprRequest="UPDATE CorrectionRequest SET `ApproveStat`='$NewApproveStat', `ApproveBy`='$login_id', `ApproveTime`='$CurrentTime', RejectRemark='-11' WHERE ReqId='$ReqId' and ReqType='3' and ApproveStat!='A' order by `EntryTime` DESC limit 1";
			}
			else{
				$SqlApprRequest="UPDATE CorrectionRequest SET `ApproveStat`='A', `ApproveBy`='$login_id', `ApproveTime`='$CurrentTime', RejectRemark='-11' WHERE ReqId='$ReqId' and ReqType='3' and ApproveStat!='A' order by `EntryTime` DESC limit 1";
				//final approval
				$SqlFetchPRN="SELECT * FROM CorrectionRequest WHERE ReqId='$ReqId' and ReqType='3' limit 1";
				$ResFetchPRN=fexecute($SqlFetchPRN);
				while ($DataFetchPRN=farray_fetch($ResFetchPRN))
				{
					extract($DataFetchPRN);
					$EsSubIds = get_val("SELECT AdmEsId from CtAdmsnForm where RgNo='$StuPRN' and EmId='$StuEmId' limit 1","AdmEsId");
					$EsSubIdArr[]=$EsSubIds;
					$OldData[] = $OldData;
					$NewData = $NewData;
					foreach ($OldData as $val) {
						$asting = str_replace($val, $NewData, $EsSubIdArr);
					}
					$UpdatedSub = implode("", $asting);
					$EsSubOpIds = get_val("SELECT AdmEsOpCode from CtAdmsnForm where RgNo='$StuPRN' and EmId='$StuEmId' limit 1","AdmEsOpCode");
					$EsSubOpIdArr[]=$EsSubOpIds;
					$OldEsOpCd = get_val("SELECT EsOpCode from ExamSub where EsId='$OldData'","EsOpCode");
					$OldDataOp[] = $OldEsOpCd;
					$NewEsOpCd = get_val("SELECT EsOpCode from ExamSub where EsId='$NewData'","EsOpCode");
					$NewDataOp = $NewEsOpCd;
					foreach ($OldDataOp as $val) {
						$Opsting = str_replace($val, $NewDataOp, $EsSubOpIdArr);
					}
					$UpdatedOpSub = implode("", $Opsting);
					$SqlFinalRequest="UPDATE `TabStuAcademic` SET `StuAcadEsId`='$UpdatedSub',`StuAcadOpCode`='$UpdatedOpSub' WHERE StuId='$StuId'";
					$ResFinalRequest=fexecute($SqlFinalRequest);
					$SqlFinalRequest2="UPDATE `CtStuWrkFlwElgMaster` SET `Extra1`='$UpdatedSub' WHERE StuId='$StuId'";
					$ResFinalRequest2=fexecute($SqlFinalRequest2);
					$SqlFinalRequest3="UPDATE `CtAdmsnForm` SET `AdmEsId`='$UpdatedSub',`AdmEsOpCode`='$UpdatedOpSub' ,`ExmEsId`='$UpdatedSub' WHERE StuId='$StuId'";
					$ResFinalRequest3=fexecute($SqlFinalRequest3);

				}
			}
		}
	}
	$ResApprRequest=fexecute($SqlApprRequest);
	if($ResApprRequest)
    {
        new_alert('fa fa-check', 'Success', 'Request Approved Successfully...!', 'Green', 'close','','','','');
        ?>
        <script type="text/javascript">
			$("#BtnApproveReq").attr("disabled","disabled");
		</script>
        <?
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Approve Request Payment ....!', 'Red', 'close','','','','');
        exit();
    }
}

if($_REQUEST['spcl_value']=='RejectRequest')
{
	//$ReqId=$_REQUEST['del_id'];

	//check empty fields
	$ValidArray=['RejectRemark'];
	foreach($ValidArray as $Element)
	{
		if($$Element=='')
		{
		  	new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		  	exit();
		}
	}

	$GetWrkFlwId=get_val("Select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='8' and WrkFlwOrder='1' limit 1","WrkFlwPId");
	$SqlRequest="UPDATE CorrectionRequest SET RejectRemark='$RejectRemark', ApproveStat='$GetWrkFlwId' WHERE ReqId='$ReqId' and ApproveStat !='A' limit 1";
	$ResRequest=fexecute($SqlRequest);
	if($ResRequest)
    {
        new_alert('fa fa-check', 'Success', 'Request Rejeceted Successfully...!', 'Green', 'close','','','','');
        ?>
        <script type="text/javascript">
			$("#PatBtn").attr("disabled","disabled");
			$("#BtnSaveReq").attr("disabled","disabled");
		</script>
        <?
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Save  ....!', 'Red', 'close','','','','');
        exit();
    }
}
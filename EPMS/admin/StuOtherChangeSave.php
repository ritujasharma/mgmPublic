<?php
//ReqMode  1=college login; 2=student login
//ReqType  1=name; 2=address; 3=subject
session_start();
$login_id=$_SESSION['login_id'];
$SpclValue=$_REQUEST['spcl_value'];
require_once("../shared/shared_files.php");
extract($_POST); 
$WrkFlwId=get_val("SELECT WrkFlwId from CtWrkFlwMaster WHERE WrkFlwName='Approval For Profile Correction' limit 1","WrkFlwId");

if($_SESSION['uniq_id']==""){
	$ReqMode='1';
}else{
	$ReqMode='2';
}

if($_REQUEST['spcl_value']=='SaveRequest')
{
	//check without any chaneg if user save data 
	$ValidOldArray=['OldDOB','OldMaritalStatus','OldMotherTongue','OldGender','OldBloodGrp'];
	$ValidNewArray=['StuBirthDate','StuMaritalStat','StuMotherTongue','StuGender','StuBloodGroup'];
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

	//check empty fields
	$ValidArray=['StuBirthDate','ReasonForCorr'];
	foreach($ValidArray as $Element)
	{
		if($$Element=='')
		{
		  	new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		  	exit();
		}
	}

	//validate document
	/*$path="../uploads/RequestProfileChange/".$StuId;
	if(!file_exists($path))
	{
		mkdir($path,0777);
	}
    $DocStuQualFile=$_FILES['ReqChangeDoc']['name'];
    if(!empty($DocStuQualFile))
    {
        $file_extension = pathinfo($_FILES["ReqChangeDoc"]["name"], PATHINFO_EXTENSION);
        if (($_FILES["ReqChangeDoc"]["size"] > 104857600)) 
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Upload Softcopy  Less Than 100 MB...!', 'Red', 'close','','','','');
            exit();
        }
        $Rand=rand(10,100);
        $FileName="IdendityProof_".$StuId."_".$Rand.".".$file_extension;
        $FileName_Final="../uploads/RequestProfileChange/".$StuId."/".$FileName;
        move_uploaded_file($_FILES['ReqChangeDoc']['tmp_name'], $FileName_Final);
        $FinalReqChangeDoc=$FileName;
    }
    elseif(empty($DocStuQualFile))
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Upload Idendity Document...!', 'Red', 'close','','','',''); exit();
    }*/
    $FinalReqChangeDoc = '';

	//check duplicate 
	$ChkDup=get_val("SELECT ReqId from CorrectionRequest WHERE StuId='$StuId' and ReqType='4' and ApproveStat!='A' limit 1","ReqId");
	if ($ChkDup != '')
    {
        new_alert('fa fa-warning', 'Warning', 'Correction Request Already In Process...!', 'red', 'close','','','','');
        exit();
    }
    //
	$GetPRN=get_val("select StuRgNo from TabStuPersonal where StuId='$StuId' limit 1","StuRgNo");
	$GetCoId=get_val("select StuAcadCoId from TabStuAcademic where StuId='$StuId' limit 1","StuAcadCoId");
	$GetBrId=get_val("select StuAcadBrId from TabStuAcademic where StuId='$StuId' limit 1","StuAcadBrId");
	$GetEmId=get_val("select StuAcadEmId from TabStuAcademic where StuId='$StuId' limit 1","StuAcadEmId");

	$OldData= $OldDOB."|".$OldMaritalStatus."|".$OldMotherTongue."|".$OldGender."|".$OldBloodGrp;
	$NewData= $StuBirthDate."|".$StuAge."|".$StuMaritalStat."|".$StuMotherTongue."|".$StuGender."|".$StuBloodGroup;
	$GetWrkFlwId=get_val("Select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwOrder='2' limit 1","WrkFlwPId");//WrkFlwOrder='1' if payment method is there
	$SqlRequest="INSERT INTO CorrectionRequest (StuSnNo, ReqMode, StuId, StuPRN, ReqType, EsCoId, EsEmId, EsBrId, OldData, NewData, ReqChangeDoc, ReasonForCorr,  PayStatus, EntryStat, EntryBy, EntryTime, ApproveStat)
		VALUES('$SnNo', '$ReqMode', '$StuId', '$GetPRN', '4', '$GetCoId', '$GetBrId', '$GetEmId', '$OldData', '$NewData', '$FinalReqChangeDoc', '$ReasonForCorr', 'Y', 'E', '$login_id', '$CurrentTime', '$GetWrkFlwId')";//PayStatus='N'  if payment method is there
	$ResRequest=fexecute($SqlRequest);
	$StuLoginId = $conn->insert_id;
	if($ResRequest)
    {
        new_alert('fa fa-check', 'Success', 'DOB Correction Request Saved Successfully...!', 'Green', 'close','','','','');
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
	$ValidArray=['StuBirthDate'];
	foreach($ValidArray as $Element)
	{
		if($$Element=='')
		{
		  	new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		  	exit();
		}
	}
	
	//validate document
	$path="../uploads/RequestProfileChange/".$StuId;
	if(!file_exists($path))
	{
		mkdir($path,0777);
	}
    $DocStuQualFile=$_FILES['ReqChangeDoc']['name'];
    if(!empty($DocStuQualFile))
    {
        $file_extension = pathinfo($_FILES["ReqChangeDoc"]["name"], PATHINFO_EXTENSION);
        if (($_FILES["ReqChangeDoc"]["size"] > 104857600)) 
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Upload Softcopy  Less Than 100 MB...!', 'Red', 'close','','','','');
            exit();
        }
        $Rand=rand(10,100);
        $FileName="IdendityProof_".$StuId."_".$Rand.".".$file_extension;
        $FileName_Final="../uploads/RequestProfileChange/".$StuId."/".$FileName;
        move_uploaded_file($_FILES['ReqChangeDoc']['tmp_name'], $FileName_Final);
        $FinalReqChangeDoc=$FileName;
    }
    
    if(empty($DocStuQualFile))
    {
        $Condition = '';
    }else{
    	$Condition = ", ReqChangeDoc='$FinalReqChangeDoc'";
    }

	$NewData= $StuBirthDate."|".$StuAge."|".$StuMaritalStat."|".$StuMotherTongue."|".$StuGender."|".$StuBloodGroup;

    $GetReqId=get_val("select ReqId from CorrectionRequest where StuId='$StuId' and ReqType='4' and RejectRemark!='-11' and PayStatus='Y' limit 1","ReqId");

    if ($GetReqId == '') {
		$SqlRequest="UPDATE CorrectionRequest SET EntryTime='$CurrentTime', NewData='$NewData', ReasonForCorr='$ReasonForCorr' $Condition WHERE ReqId='$ReqId' and ReqType='4' limit 1";
    }else{
		$GetWrkFlwId=get_val("Select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwOrder='2' limit 1","WrkFlwPId");
    	$SqlRequest="UPDATE CorrectionRequest SET EntryTime='$CurrentTime', NewData='$NewData', ReasonForCorr='$ReasonForCorr' $Condition, RejectRemark='-11', `ApproveStat`='$GetWrkFlwId' WHERE ReqId='$ReqId' and ReqType='4' and RejectRemark!='-11' and PayStatus='Y' limit 1";
    }
	$ResRequest=fexecute($SqlRequest);
	if($ResRequest)
    {
        new_alert('fa fa-check', 'Success', 'DOB Correction Request Updated Successfully...!', 'Green', 'close','','','','');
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
	$GetWrkFlwId=get_val("Select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwOrder='2' limit 1","WrkFlwPId");
	$SqlRequest="UPDATE CorrectionRequest SET PayStatus='Y', `ApproveStat`='$GetWrkFlwId', `ApproveBy`='$login_id' WHERE ReqId='$ReqId' and ReqType='4' and PayStatus='N' limit 1";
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
	$SqlWrkFlwData="SELECT WrkFlwPId,WrkFlwOrder,WrkFlwStatus,WrkFlwRole From CtWrkFlwProcess where WrkFlwId='$WrkFlwId'";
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
				$SqlApprRequest="UPDATE CorrectionRequest SET `ApproveStat`='$NewApproveStat', `ApproveBy`='$login_id', `ApproveTime`='$CurrentTime', RejectRemark='-11' WHERE ReqId='$ReqId' and ReqType='4' and ApproveStat!='A' order by `EntryTime` DESC limit 1";
			}
			else{
				$SqlApprRequest="UPDATE CorrectionRequest SET `ApproveStat`='A', `ApproveBy`='$login_id', `ApproveTime`='$CurrentTime', RejectRemark='-11' WHERE ReqId='$ReqId' and ReqType='4' and ApproveStat!='A' order by `EntryTime` DESC limit 1";
				//final approval
				$SqlFetchPRN="SELECT * FROM CorrectionRequest WHERE ReqId='$ReqId' and ReqType='4' limit 1";
				$ResFetchPRN=fexecute($SqlFetchPRN);
				while ($DataFetchPRN=farray_fetch($ResFetchPRN))
				{
					extract($DataFetchPRN);
					unset($PipeArrayEsId);
					$PipeArrayEsId= array_filter(explode("|", $NewData));
					$SqlFinalRequest="UPDATE `TabStuPersonal` SET `StuBirthDate`='$PipeArrayEsId[0]', `StuAge`='$PipeArrayEsId[1]', `StuMaritalStat`='$PipeArrayEsId[2]', `StuMotherTongue`='$PipeArrayEsId[3]', `StuGender`='$PipeArrayEsId[4]', `StuBloodGroup`='$PipeArrayEsId[5]' WHERE StuId='$StuId'";
					$ResFinalRequest=fexecute($SqlFinalRequest);
					$SqlFinalRequest2="UPDATE `icrregnforms` SET `BirthDate`='$PipeArrayEsId[0]', `Marital`='$PipeArrayEsId[2]', `LangId`='$PipeArrayEsId[3]', `Sex`='$PipeArrayEsId[4]', `BldGrp`='$PipeArrayEsId[5]' WHERE StuId='$StuId'";
					$ResFinalRequest2=fexecute($SqlFinalRequest2);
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

	$GetWrkFlwId=get_val("Select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwOrder='1' limit 1","WrkFlwPId");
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
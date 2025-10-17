<?php
//hbsu data base login : S7506261915 / 539B0K
//prn no  2019000211

session_start();
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
extract($_POST); 

if($_REQUEST['spcl_value']=='ShowList')
{
	$phparray=array('#CorrReqMode','#ApproveStatMode');Valuesflush($phparray);
}
elseif($_REQUEST['spcl_value']=='RqstFor')
{
	$ChkCdCode = get_val("SELECT CdId FROM codes WHERE CdCode = 'CHBR'","CdId");
	if ($ChkCdCode == $CorrReqMode) 
	{
		// if branch change show this combo
		SelectCodes("","1","form-control input-sm","ApproveStatMode",'ajax_combo3("StuCorrReqApproveSave.php","#CorrFormAppr","#ShowList","",".body_overlay","ShowReq");',"1","Approve Status","BrChgAppr");
		?><script>$('#ApproveStatMode').prop('disabled', false);$("#DivBrApp").show();</script><?php
	}
	else
	{
		SelectCodes("","1","form-control input-sm","ApproveStatMode",'ajax_combo3("StuCorrReqApproveSave.php","#CorrFormAppr","#ShowList","",".body_overlay","ShowReq");',"1","Approve Status","StudAppr");
		?><script>$('#ApproveStatMode').prop('disabled', false);$("#DivBrApp").hide();</script><?php
	}
	
}
// Branch change Rqst
if($_REQUEST['spcl_value']=='ApproveBranchChange')
{
	if (empty($studentListIn) && empty($studentListOther) && empty($studentList)) 
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Select Approve/Reject Student Request...!', 'Red', 'close');
		require("StuCorrReqApproveTbl.php");
		exit();
	}

	// In college or other college branch change code
	$OtherClgBrChgId = get_val("SELECT CdId AS ClgTypCdId FROM `codes` WHERE `CdType` = 'CHG_CLG_TY' AND CdCode = 'OTHR_CLG' limit 1","ClgTypCdId");
	$SameClgBrChgId = get_val("SELECT CdId AS ClgTypCdId FROM `codes` WHERE `CdType` = 'CHG_CLG_TY' AND CdCode = 'INCLG' limit 1","ClgTypCdId");
	// In college or other college branch change code

	// Get Open schm id (After Branch Change Scheme id for student will be open quota compulsory )
	$StuOpenCatAdmScheme = get_val("SELECT QuotaId from CtQuotaType where QuotaCode='ACap' and QuotaStat='1' and EntryStat='E' limit 1","QuotaId");
	// Late Entry Student Code Id
	$LateStuCdId = get_val("SELECT CdId FROM `codes` WHERE `CdType` = 'DAdmTyp' AND CdCode = 'LAT' LIMIT 1","CdId");
	// To empty Student Rg No if already created
	$ArrTabTable = ['TabStuPersonal','TabStuAddress','TabStuReservation','TabStuQualification','TabStuAcademic','TabStuBank','TabStuDocument','TabStuExpDetails','TabStuExtraInfo','TabStuGuardInfo','TabStuProfSign','TabStuPubDetails'];
	// To empty Student Rg No if already created

	// In College Loop
	foreach ($studentListIn as $StuIndex => $StuId)
	{
		$State = $StuApprRejIn[$StuIndex];
		if ($State != '') 
		{
			if ($State == '-1')
			{
				$UpdateBrRqst = "UPDATE CorrectionRequest SET ApproveStat='$State', ApproveBy='$login_id', ApproveTime='$CurrentTime' WHERE StuId='$StuId' AND StuSnNo='$sel_session' AND ReqType='$CorrReqMode' AND EntryStat='E' LIMIT 1";
				$LogQuery = "Request Rejected";
			}
			else
			{
				$StuData = $studentListDataIn[$StuIndex];
				$Data = array_filter(explode('|', $StuData));
				$Branch = $Data[1]; $Exam = $Data[2]; $College = $Data[3];

				$StuBcReqData = array_filter(explode('_', $ArrStuBcReqDataIn[$StuIndex])); 

				$MastCombination = array_filter(explode('|', $StuBcReqData[0]));
				$OldBranch = $MastCombination[1]; $OldExam = $MastCombination[2]; 
				$OldCollege = $MastCombination[3]; $IcrAutoId = $MastCombination[4]; 
				$WrkFlwElgMastAutoId = $MastCombination[5];

				$StudentPRN = $StuBcReqData[1];
				$StuBrChgClgMode = $StuBcReqData[2];

				$BranchCode = get_val("SELECT branch_code FROM `branch` WHERE CfBrId='$Branch'","branch_code");
				// echo "<pre>"; print_r($ArrStuBcReqDataIn);
				// exit;

				include('StuCorrReqInsPayment.php');
				if(in_array($AdmSchemeNm,$ArrOfAdmScheme) and $StudentCategory==$OpenCateId and $StudCollegeStatus==$UnivDeptStatId) // NotAppli AdmScheme + OPEN Cast + UnivDeprt 
				{
					$StudPayStatus = get_val("SELECT PaymentStat from PaymentResponse where Module='AF' and SnNo='$sel_session' and CgId='$StuCgId' and CoId='$StuCoId' and EmId='$StuEmId' and StuId='$StuId' and PaymentStat='1'","PaymentStat");
					if ($StudPayStatus==1) 
					{
						$UpdateBrRqst = "UPDATE CorrectionRequest SET ApproveStat='$State', ApproveBy='$login_id', ApproveTime='$CurrentTime' WHERE StuId='$StuId' AND StuSnNo='$sel_session' AND ReqType='$CorrReqMode' AND EntryStat='E' LIMIT 1";
					}
				}
				else
				{
					$UpdateBrRqst = "UPDATE CorrectionRequest SET ApproveStat='$State', ApproveBy='$login_id', ApproveTime='$CurrentTime' WHERE StuId='$StuId' AND StuSnNo='$sel_session' AND ReqType='$CorrReqMode' AND EntryStat='E' LIMIT 1";
				}
				$LogQuery = $UpdateBrRqst;
				if ($State == '7') 
				{
					// If Branch Change in other than first sem
					$GetExamSrNo = GetEmSrNo($Exam);
					$GetStuAdmType = get_val("SELECT StuAdmType FROM TabStuAcademic WHERE StuId = '$StuId' LIMIT 1","StuAdmType"); // Regular Or Lateral admission id

					if ($GetExamSrNo != 1  AND $GetStuAdmType != $LateStuCdId) 
					{
						$SqlCurrentExamMaster="select EmId, EmSrNo from Exams where CfBrId='$OldBranch' and EntryStat='1'";
		                $ResCurrentExamMaster=fexecute($SqlCurrentExamMaster);
		                while($GetCurrentExamMaster=farray_fetch($ResCurrentExamMaster))
		                {
		                    extract($GetCurrentExamMaster);
		                    $ArrOfCurrentEmId[]=$EmId;
		                    $ArrOfCurrentEmSrNo[]=$EmSrNo;
		                }

		                $SqlCurrentExamMaster="select EmId, EmSrNo from Exams where CfBrId='$Branch' and EntryStat='1'";
		                $ResCurrentExamMaster=fexecute($SqlCurrentExamMaster);
		                while($GetCurrentExamMaster=farray_fetch($ResCurrentExamMaster))
		                {
		                    extract($GetCurrentExamMaster);
		                    $ArrOfAppledEmId[]=$EmId;
		                    $ArrOfAppledEmSrNo[]=$EmSrNo;
		                }
		                
		                $ClgCode = get_val("SELECT CgCode FROM Colleges WHERE CgId = '$College' LIMIT 1","CgCode");
		                foreach($ArrOfCurrentEmId as $SingleCurrentIndex => $SingleCurrentEmId)
		                {
		                    $CurrentEmSrNo=$ArrOfCurrentEmSrNo[$SingleCurrentIndex];
		                    $IndexOfAppliedEmSrNo=array_search($CurrentEmSrNo,$ArrOfAppledEmSrNo);
		                    $AppliedEmId=$ArrOfAppledEmId[$IndexOfAppliedEmSrNo];

		                    $UpdateAdmsnForm="UPDATE CtAdmsnForm set NewCfBrId='$Branch', NewEmId='$AppliedEmId', NewCgId = '$College' where FormNo='$IcrAutoId' and RgNo='$StudentPRN' and EmId='$SingleCurrentEmId' and PassFailStat='1'";
		                    $ResultAdmsnForm=fexecute($UpdateAdmsnForm);

		                    $UpdateExamForm="UPDATE ExamForms set EfStrIdNew='$Branch', EfEmIdNew='$AppliedEmId', EfCgIdNew = '$College' where EfFormNo='$IcrAutoId' and EfRgId='$StudentPRN' and EfEmId='$SingleCurrentEmId' and EfResult='P'";
		                    $ResultExamForm=fexecute($UpdateExamForm);

		                    $UpdateIcrRegnForms="UPDATE icrregnforms set CgId='$College', CgCode='$ClgCode', Branch='$BranchCode', EmId='$AppliedEmId', Batch = 'BR_CHG' where FormNo='$IcrAutoId' and EmId='$SingleCurrentEmId' limit 1";
		                    $ResUpdateIcr = fexecute($UpdateIcrRegnForms);
		                }

		                if ($StuBrChgClgMode == $SameClgBrChgId) 
		                {
	                    	$UpdateWrkFlwMast = "UPDATE `CtStuWrkFlwElgMaster` SET EmId = '$Exam', CgId = '$College' WHERE `WrkFlwId` = 2 AND ElgId = '$WrkFlwElgMastAutoId' LIMIT 1";
		                }
		                elseif($StuBrChgClgMode == $OtherClgBrChgId)
		                {
	                    	$UpdateWrkFlwMast = "UPDATE `CtStuWrkFlwElgMaster` SET EmId = '-11', CgId = '-11', FormStat = '-11' WHERE `WrkFlwId` = 2 AND ElgId = '$WrkFlwElgMastAutoId' LIMIT 1";
		                }
	                    $ResWrkFlwMast = fexecute($UpdateWrkFlwMast);
	                    $LogQuery = $UpdateWrkFlwMast;
					}
					else
					{
						$UpdateTabStuAcadDetail = "UPDATE TabStuAcademic SET StuAcadBrId='$Branch', StuAcadEmId='$Exam', StuAcadCgId='$College' WHERE StuId='$StuId' AND StuStat='1' AND EntryStat='E' LIMIT 1";
						$UpdateResTab = "UPDATE TabStuReservation SET StuAdmScheme='$StuOpenCatAdmScheme' WHERE StuId='$StuId' AND StuStat='1' AND EntryStat='E' LIMIT 1";

						// Flush Rg/PRN number
						$StuRgNo = get_val("SELECT StuRgNo FROM TabStuPersonal WHERE StuId='$StuId' LIMIT 1","StuRgNo");
						if ($StuRgNo != '') 
						{
							foreach ($ArrTabTable as $TabIndex => $Table)
							{
								$UpdateTabTable = "UPDATE ". $Table ." SET StuRgNo='' WHERE StuId='$StuId'";
								$ResUpdateTabTable = fexecute($UpdateTabTable);
							}
						}
						// Flush Rg/PRN number
						$ChkIcrEntry = get_val("SELECT FormNo FROM icrregnforms WHERE StuId='$StuId'","FormNo");
						if ($ChkIcrEntry != '') 
						{
							$ClgCode = get_val("SELECT CgCode FROM Colleges WHERE CgId = '$College' LIMIT 1","CgCode");
							$UpdateIcrRegnForms = "UPDATE icrregnforms SET CgId='$College', CgCode='$ClgCode', Branch='$BranchCode', EmId='$Exam', Batch = 'BR_CHG' WHERE StuId='$StuId' LIMIT 1";
							$ResUpdateIcr = fexecute($UpdateIcrRegnForms);
						}
						$LogQuery = $UpdateTabStuAcadDetail;
					}
				}
			}
			$ResUpdateBrRqst = fexecute($UpdateBrRqst);
			$ResUpdateTabStuAcadDetail = fexecute($UpdateTabStuAcadDetail);
			$ResUpdateReservationTab = fexecute($UpdateResTab);

			// Change Log Entry
			$ChgLogJson = json_encode(array('ApprovBy'=>$login_id, 'BrancgChangeState'=>$State));
			change_log($StuId,$LogQuery,$ChgLogJson,"BranchChage");
			// Change Log Entry
		}
	}
	// In College Loop

	// Other College Loop
	foreach ($studentListOther as $StuIndex => $StuId)
	{
		$State = $StuApprRejOther[$StuIndex];
		if ($State != '') 
		{
			if ($State == '-2')
			{
				$UpdateBrRqst = "UPDATE CorrectionRequest SET ApproveStat='$State', ApproveBy='$login_id', ApproveTime='$CurrentTime' WHERE StuId='$StuId' AND StuSnNo='$sel_session' AND ReqType='$CorrReqMode' AND EntryStat='E' LIMIT 1";
			}
			else
			{
				$UpdateBrRqst = "UPDATE CorrectionRequest SET ApproveStat='$State', ApproveBy='$login_id', ApproveTime='$CurrentTime' WHERE StuId='$StuId' AND StuSnNo='$sel_session' AND ReqType='$CorrReqMode' AND EntryStat='E' LIMIT 1";
			}
			$ResUpdateBrRqst = fexecute($UpdateBrRqst);
		}
	}
	// Other College Loop

	// Other College To In College approve/Reject Loop
	foreach ($studentList as $StuIndex => $StuId)
	{
		$State = $StuApprRej[$StuIndex];
		if ($State != '') 
		{
			if ($State == '-3')
			{
				$UpdateBrRqst = "UPDATE CorrectionRequest SET ApproveStat='$State', ApproveBy='$login_id', ApproveTime='$CurrentTime' WHERE StuId='$StuId' AND StuSnNo='$sel_session' AND ReqType='$CorrReqMode' AND EntryStat='E' LIMIT 1";
				$LogQuery = "Request Rejected";
			}
			else
			{
				$StuData = $studentListData[$StuIndex]; // Applied Data
				$Data = array_filter(explode('|', $StuData));
				$Branch = $Data[1]; $Exam = $Data[2]; $College = $Data[3];

				$StuBcReqData = array_filter(explode('_', $ArrStuBcReqData[$StuIndex])); 

				$MastCombination = array_filter(explode('|', $StuBcReqData[0]));
				$OldBranch = $MastCombination[1]; $OldExam = $MastCombination[2]; 
				$OldCollege = $MastCombination[3]; $IcrAutoId = $MastCombination[4];
				$WrkFlwElgMastAutoId = $MastCombination[5];

				$StudentPRN = $StuBcReqData[1];
				$StuBrChgClgMode = $StuBcReqData[2];

				// echo "<pre>"; print_r($StuBcReqData);
				// exit;
				$BranchCode = get_val("SELECT branch_code FROM `branch` WHERE CfBrId='$Branch' LIMIT 1","branch_code");

				$UpdateBrRqst = "UPDATE CorrectionRequest SET ApproveStat='$State', ApproveBy='$login_id', ApproveTime='$CurrentTime' WHERE StuId='$StuId' AND StuSnNo='$sel_session' AND ReqType='$CorrReqMode' AND EntryStat='E' LIMIT 1";
				$LogQuery = $UpdateBrRqst;
				if ($State == '9') 
				{
					// If Branch Change in other than first
					$GetExamSrNo = GetEmSrNo($Exam);
					$GetStuAdmType = get_val("SELECT StuAdmType FROM TabStuAcademic WHERE StuId = '$StuId' LIMIT 1","StuAdmType"); // Regular Or Lateral admission id
					
					if ($GetExamSrNo != 1 AND $GetStuAdmType != $LateStuCdId) 
					{
						$SqlCurrentExamMaster="select EmId, EmSrNo from Exams where CfBrId='$OldBranch' and EntryStat='1'";
		                $ResCurrentExamMaster=fexecute($SqlCurrentExamMaster);
		                while($GetCurrentExamMaster=farray_fetch($ResCurrentExamMaster))
		                {
		                    extract($GetCurrentExamMaster);
		                    $ArrOfCurrentEmId[]=$EmId;
		                    $ArrOfCurrentEmSrNo[]=$EmSrNo;
		                }

		                $SqlCurrentExamMaster="select EmId, EmSrNo from Exams where CfBrId='$Branch' and EntryStat='1'";
		                $ResCurrentExamMaster=fexecute($SqlCurrentExamMaster);
		                while($GetCurrentExamMaster=farray_fetch($ResCurrentExamMaster))
		                {
		                    extract($GetCurrentExamMaster);
		                    $ArrOfAppledEmId[]=$EmId;
		                    $ArrOfAppledEmSrNo[]=$EmSrNo;
		                }
		                $ClgCode = get_val("SELECT CgCode FROM Colleges WHERE CgId = '$College' LIMIT 1","CgCode");
		                foreach($ArrOfCurrentEmId as $SingleCurrentIndex => $SingleCurrentEmId)
		                {
		                    $CurrentEmSrNo=$ArrOfCurrentEmSrNo[$SingleCurrentIndex];
		                    $IndexOfAppliedEmSrNo=array_search($CurrentEmSrNo,$ArrOfAppledEmSrNo);
		                    $AppliedEmId=$ArrOfAppledEmId[$IndexOfAppliedEmSrNo];

		                    $UpdateAdmsnForm="update CtAdmsnForm set NewCfBrId='$Branch', NewEmId='$AppliedEmId', NewCgId = '$College' where FormNo='$IcrAutoId' and RgNo='$StudentPRN' and EmId='$SingleCurrentEmId' and PassFailStat='1'";
		                    $ResultAdmsnForm=fexecute($UpdateAdmsnForm);

		                    $UpdateExamForm="update ExamForms set EfStrIdNew='$Branch', EfEmIdNew='$AppliedEmId', EfCgIdNew = '$College' where EfFormNo='$IcrAutoId' and EfRgId='$StudentPRN' and EfEmId='$SingleCurrentEmId' and EfResult='P'";
		                    $ResultExamForm=fexecute($UpdateExamForm);

		                    $UpdateIcrRegnForms="update icrregnforms set CgId='$College', CgCode='$ClgCode', Branch='$BranchCode', EmId='$AppliedEmId', Batch = 'BR_CHG' where FormNo='$IcrAutoId' and EmId='$SingleCurrentEmId' limit 1";
		                    $ResUpdateIcr = fexecute($UpdateIcrRegnForms);
		                }

		                if ($StuBrChgClgMode == $SameClgBrChgId) 
		                {
	                    	$UpdateWrkFlwMast = "UPDATE `CtStuWrkFlwElgMaster` SET EmId = '$Exam', CgId = '$College' WHERE `WrkFlwId` = 2 AND ElgId = '$WrkFlwElgMastAutoId' LIMIT 1";
		                }
		                elseif($StuBrChgClgMode == $OtherClgBrChgId)
		                {
	                    	$UpdateWrkFlwMast = "UPDATE `CtStuWrkFlwElgMaster` SET EmId = '-11', CgId = '-11', FormStat = '-11' WHERE `WrkFlwId` = 2 AND ElgId = '$WrkFlwElgMastAutoId' LIMIT 1";
		                }
	                    $ResWrkFlwMast = fexecute($UpdateWrkFlwMast);
	                    $LogQuery = $UpdateWrkFlwMast;
					}
					else
					{
						// if first year
						$UpdateTabStuAcadDetail = "UPDATE TabStuAcademic SET StuAcadBrId='$Branch', StuAcadEmId='$Exam', StuAcadCgId='$College' WHERE StuId='$StuId' AND StuStat='1' AND EntryStat='E' LIMIT 1";
						$UpdateResTab = "UPDATE TabStuReservation SET StuAdmScheme='$StuOpenCatAdmScheme' WHERE StuId='$StuId' AND StuStat='1' AND EntryStat='E' LIMIT 1";

						// Flush Rg/PRN number
						$StuRgNo = get_val("SELECT StuRgNo FROM TabStuPersonal WHERE StuId='$StuId' LIMIT 1","StuRgNo");
						if ($StuRgNo != '') 
						{
							foreach ($ArrTabTable as $TabIndex => $Table)
							{
								$UpdateTabTable = "UPDATE ". $Table ." SET StuRgNo='' WHERE StuId='$StuId'";
								$ResUpdateTabTable = fexecute($UpdateTabTable);
							}
						}
						// Flush Rg/PRN number
						$ChkIcrEntry = get_val("SELECT FormNo FROM icrregnforms WHERE StuId='$StuId'","FormNo");
						if ($ChkIcrEntry != '') 
						{
							$ClgCode = get_val("SELECT CgCode FROM Colleges WHERE CgId = '$College' LIMIT 1","CgCode");
							$UpdateIcrRegnForms = "UPDATE icrregnforms SET CgId='$College', CgCode='$ClgCode', Branch='$BranchCode', EmId='$Exam', Batch = 'BR_CHG' WHERE StuId='$StuId' LIMIT 1";
							$ResUpdateIcr = fexecute($UpdateIcrRegnForms);
						}
						$LogQuery = $UpdateTabStuAcadDetail;
					}
				}
			}
			$ResUpdateBrRqst = fexecute($UpdateBrRqst);
			$ResUpdateTabStuAcadDetail = fexecute($UpdateTabStuAcadDetail);
			$ResUpdateReservationTab = fexecute($UpdateResTab);

			// Change Log Entry
			$ChgLogJson = json_encode(array('ApprovBy'=>$login_id, 'BrancgChangeState'=>$State));
			change_log($StuId,$LogQuery,$ChgLogJson,"BranchChage");
			// Change Log Entry
		}
	}
	// Other College Loop

	if ($ResUpdateBrRqst || $ResUpdateTabStuAcadDetail || $ResUpdateReservationTab) 
	{
		new_alert('fa fa-check', 'SUCCESS', 'Data Saved Successfully...!', 'Green', 'close');
		$phparray=array('#sel_session','#CorrReqMode','#ApproveStatMode');Valuesflush($phparray);
		?><script>$("#DivBrApp").hide();</script><?php
		// require("StuCorrReqApproveTbl.php");
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'OOPS, Something Went Wrong...!', 'Red', 'close');
		$phparray=array('#sel_session','#CorrReqMode','#ApproveStatMode');Valuesflush($phparray);
		?><script>$("#DivBrApp").hide();</script><?php
		exit();
	}
}
if($_REQUEST['spcl_value']=='ShowReq')
{
	if($sel_session != '' ) { require("StuCorrReqApproveTbl.php"); }
}
if($_REQUEST['spcl_value']=="BtnSave")
{
    foreach($Approve as $value)
    {
		$SqlFetchPRN="select * From CorrectionRequest where ReqId='$value'";
		$ResFetchPRN=fexecute($SqlFetchPRN);
		while ($DataFetchPRN=farray_fetch($ResFetchPRN)) 
		{
			extract($DataFetchPRN);
			unset($PipeArrayEsId);
			$PipeArrayEsId= array_filter(explode("|", $NewData));	
			
			$GetStuId=get_val("select StuId from TabStuAcademic where StuUniqId='$StuUniqId' and StuAcadCoId='$EsCoId'","StuId");
			if($ReqType==1){
				//$FullNameEng = $PipeArrayEsId[1]." ".$PipeArrayEsId[2]." ".$PipeArrayEsId[0];
				//$FullNameMar = $PipeArrayEsId[5]." ".$PipeArrayEsId[6]." ".$PipeArrayEsId[4];
				$SqlRequest="UPDATE `TabStuPersonal` SET `StuFirstNameEng`='$PipeArrayEsId[1]', `StuMidNameEng`='$PipeArrayEsId[2]', `StuLastNameEng`='$PipeArrayEsId[0]', `StuFullNameEng`='$PipeArrayEsId[8]', `StuFirstNameMar`='$PipeArrayEsId[5]', `StuMidNameMar`='$PipeArrayEsId[6]', `StuLastNameMar`='$PipeArrayEsId[4]', `StuFullNameMar`='$PipeArrayEsId[9]', `StuMothNameEng`='$PipeArrayEsId[3]', `StuMothNameMar`='$PipeArrayEsId[7]' WHERE StuUniqId='$StuUniqId' and StuId='$GetStuId'";
			}
			if($ReqType==2){
				$SqlRequest="UPDATE `TabStuAddress` SET `StuNationality`='$PipeArrayEsId[0]', `StuDomicile`='$PipeArrayEsId[1]', `StuRegion`='$PipeArrayEsId[2]', `StuAddrC`='$PipeArrayEsId[3]', `StuCountryC`='$PipeArrayEsId[4]', `StuStateC`='$PipeArrayEsId[5]', `StuDistrictC`='$PipeArrayEsId[6]', `StuTehsilC`='$PipeArrayEsId[7]', `StuCityC`='$PipeArrayEsId[8]', `StuPinC`='$PipeArrayEsId[9]' WHERE StuUniqId='$StuUniqId' and StuId='$GetStuId'";
			}
			if($ReqType==4){
				$SqlRequest="UPDATE `TabStuPersonal` SET `StuBirthDate`='$PipeArrayEsId[0]', `StuAge`='$PipeArrayEsId[1]' WHERE StuUniqId='$StuUniqId' and StuId='$GetStuId'";
			}
			/*
			if($ReqType==3){
				echo $GetEsIds=get_val("select StuAcadEsId from TabStuAcademic WHERE StuUniqId='$StuUniqId' and StuAcadCoId='$EsCoId' and StuAcadBrId='$EsBrId' and StuAcadEmId='$EsEmId'","StuAcadEsId");
				echo "<br>";
				unset($PipeArrayEsId);
				$PipeArrayEsId= array_filter(explode("|", $GetEsIds));	
				
				foreach($PipeArrayEsId as $i => $Pipevalue)
				{
					if($OldData == $Pipevalue){
						$Pipevalue."-".$i."<br>";
						array_splice($PipeArrayEsId,$i,$NewData);
					}
				}
				print_r($PipeArrayEsId);
				echo "<br>";
				
				echo implode("|",$PipeArrayEsId);
				echo "<br>";
				
				echo $SqlRequest="UPDATE `TabStuAcademic` SET `StuAcadEsId`='$PipeArrayEsId[0]' WHERE StuUniqId='$StuUniqId' and StuAcadCoId='$EsCoId' and StuAcadBrId='$EsBrId' and StuAcadEmId='$EsEmId'";
			}
			*/
			$ResCtAssignRight=fexecute($SqlRequest);
			
			$SqlStuId="select StuId from TabStuPersonal where StuUniqId='$StuUniqId' and StuStat='1'";
			$ResStuId=fexecute($SqlStuId);
			while ($DataStuId=farray_fetch($ResStuId)) 
			{
				extract($DataStuId);
				if($ReqType==1){
					$FullNameEng = $PipeArrayEsId[0]." ".$PipeArrayEsId[1]." ".$PipeArrayEsId[2];
					$SqlRequest2="UPDATE `icrregnforms` SET `Name`='$PipeArrayEsId[1]', `Father`='$PipeArrayEsId[2]', `FullName`='$FullNameEng', `Mother`='$PipeArrayEsId[3]', `CfLastName`='$PipeArrayEsId[0]', `CfFnameMar`='$PipeArrayEsId[5]', `CfMnameMar`='$PipeArrayEsId[6]', `CfLnameMar`='$PipeArrayEsId[4]', `CfMotherMar`='$PipeArrayEsId[7]' WHERE RgNo='$StuRgNo' and StuId='$GetStuId'";
				}
				if($ReqType==2){
					$SqlRequest2="UPDATE `icrregnforms` SET `Nation`='$PipeArrayEsId[0]', `Addr1`='$PipeArrayEsId[3]', `Country`='$PipeArrayEsId[4]', `Pin`='$PipeArrayEsId[9]' WHERE RgNo='$StuRgNo' and StuId='$GetStuId'";
				}
				if($ReqType==4){
					$SqlRequest2="UPDATE `icrregnforms` SET `BirthDate`='$PipeArrayEsId[0]' WHERE RgNo='$StuRgNo' and StuId='$GetStuId'";
				}
			}
			$ResCtAssignRight2=fexecute($SqlRequest2);
		}
		
			//die();
		if($ResCtAssignRight && $ResCtAssignRight2){
			$SqlUpdateAppr="UPDATE `CorrectionRequest` SET `ApproveStat`='1', `ApproveTime`='$CurrentTime', `ApproveBy`='$login_id'  WHERE ReqId='$value'";
			$ResUpdateAppr=fexecute($SqlUpdateAppr);
		}
    }
	
	if($ResUpdateAppr)
	{
		new_alert('fa fa-check', 'SUCCESS', 'Approve Successfully...!', 'Green', 'close');
		require("StuCorrReqApproveTbl.php");
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'OOPS, Something Went Wrong...!', 'Red', 'close');
		exit();
	}
}
if ($_REQUEST['spcl_value']=="UpdatePrn") 
{
	// Mamta
}
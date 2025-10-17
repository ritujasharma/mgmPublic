<?php
ini_set('display_errors', '1');
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
// echo "<pre>"; print_r($_SESSION); echo "</pre>";
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$uniq_id=$_SESSION['uniq_id'];
$condition = "";
if ($uniq_id!="") 
{
	$ArrOfStuId=$_SESSION['ArrOfStuId'];
	$ArrOfStuRgNo=$_SESSION['ArrOfStuRgNo']; 
	$ArrOfStuAcadFacId=$_SESSION['ArrOfStuAcadFacId'];
	$ArrOfStuAcadCgId=$_SESSION['ArrOfStuAcadCgId'];
	$ArrOfStuAcadEmId=$_SESSION['ArrOfStuAcadEmId'];
	// Mamta
	$ArrOfStuAcadCoId=$_SESSION['ArrOfStuAcadCoId'];
	$ArrOfStuAcadBrId=$_SESSION['ArrOfStuAcadBrId'];
	// Mamta
	
	$condition = " and `StuUniqId`='$uniq_id'";
	$BackUrl = "stu_home.php";

	$ImplodeStuRgNo= "'".implode("','",$ArrOfStuRgNo)."'";
	$ImplodeStuEmId= "'".implode("','",$ArrOfStuAcadEmId)."'";
	$ImplodeBranchId= "'".implode("','",$ArrOfStuAcadBrId)."'";
	$ImplodeCourseId= "'".implode("','",$ArrOfStuAcadCoId)."'";
	$LoginCondition = " and RgNo IN ($ImplodeStuRgNo) ";
}
elseif($uniq_id=="")
{	
	if($CgId==''){
		echo "<h3><font color='red'>This module is not available for University Login.</font></h3>";
		die();
	}
	//$ImplodeCfFcId=implode(",",$CfFcId);
	$SqlStudDetails1="SELECT * from ".TABLE_TABACAD." WHERE StuAcadCgId='$CgId' and StuId!='' and StuStat='1' order by StuAcadEmId"; // and EntryBy = '$login_id' 
	
	$ResStudDetails1 = fexecute($SqlStudDetails1);
	while($RowStudDetails1 = farray_fetch($ResStudDetails1))
	{
		$ArrOfStuId[]=$RowStudDetails1['StuId'];
		$ArrOfStuRgNo[]=$RowStudDetails1['StuRgNo'];
		$ArrOfStuAcadCgId[]=$RowStudDetails1['StuAcadCgId'];
		$ArrOfStuAcadEmId[]=$RowStudDetails1['StuAcadEmId'];
		// Mamta
		$ArrOfStuAcadCoId=$RowStudDetails1['StuAcadCoId'];
		$ArrOfStuAcadBrId=$RowStudDetails1['StuAcadBrId'];
		// Mamta
	}
	$BackUrl = "univ_home.php";

	$ImplodeStuRgNo= "'".implode("','",$ArrOfStuRgNo)."'";
	$ImplodeStuEmId= "'".implode("','",$ArrOfStuAcadEmId)."'";
	$ImplodeBranchId= "'".implode("','",$ArrOfStuAcadBrId)."'";
	$ImplodeCourseId= "'".implode("','",$ArrOfStuAcadCoId)."'";
	$LoginCondition = " and RgNo IN ($ImplodeStuRgNo) and CgId='$CgId'";
}

$ImplodeArrOfStuIds = "'".implode("','",$ArrOfStuId)."'";
// echo $ImplodeStuRgNo;

// Get Branch change req id
$RequestTyp = get_val("SELECT CdId FROM `codes` WHERE `CdType` = 'CORR_REQ' AND CdCode = 'CHBR' LIMIT 1","CdId");
$RepeatYearReqTyp = get_val("SELECT CdId FROM `codes` WHERE `CdType` = 'CORR_REQ' AND CdCode = 'RY' LIMIT 1","CdId");
?>
<html>
<head>
<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<form method="post" name="PayAdmFeeOnlineList" id="PayAdmFeeOnlineList" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Admission Fees Online</strong></div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                	<div class="col-md-12">
                		<table id="myTable" class="table table-hover">
					    <thead>
					        <tr>
					            <th style="text-align:center">Sr No.</th>
					            <th style="text-align:center">Academic Year</th>
					            <th style="text-align:left">College Name</th>
					            <th style="text-align:left">Course Name</th>
					            <th style="text-align:left">Branch Name</th>
					     		<th style="text-align:left">Exam</th>
					     		<th style="text-align:center">Form No</th>
					     		<?php if($uniq_id==""){?>
					     		<th style="text-align:left">Student Name</th>
					     		<?}?>
					            <th style="text-align:center">Action</th>
					        </tr>
					    </thead>
					    <tbody>
	                	<?php
	                	//echo "<br>".$SqlStudDetails="SELECT * from `TabStuPersonal` as pers join `TabStuAcademic` as acad  on pers.`StuUniqId`= acad.`StuUniqId` WHERE pers.`StuUniqId`='$uniq_id'";
						$DirectSecYrAdmFlag = get_val("SELECT CdId FROM `codes` WHERE `CdType` = 'DAdmTyp' AND CdCode = 'LAT' LIMIT 1","CdId");

	                	foreach ($ArrOfStuId as $key => $SingleStuId) 
	                	{
							$ADM_MODE = get_val("SELECT StuAdmMode from TabStuPersonal where StuId='$SingleStuId' and StuUniqId='$uniq_id' limit 1","StuAdmMode");
	                		if(PARAM_CONFIG_MODE=="HBSU" AND $ADM_MODE=="2")
							{	
								$TABLE_TABACAD = "TabStuAcademicTemp";
							}
							else
							{
								$TABLE_TABACAD = "TabStuAcademic";
							}
							
							$SingleEmId = $ArrOfStuAcadEmId[$key];
							$SingleCgId = $ArrOfStuAcadCgId[$key];
	                		$SqlStudDetails="SELECT StuUniqId,StuAcadFacId,StuAcadCoId,StuAcadBrId,StuAcadEmId,StuAcadCgId,StuAdmType from $TABLE_TABACAD  WHERE StuId ='$SingleStuId' and StuAcadEmId!='' and StuStat='1' and  StuAcadEmId='$SingleEmId' and StuAcadCgId='$SingleCgId' ".$condition;
	                		$ResStudDetails = fexecute($SqlStudDetails);
	                		++$Count;
	                		//while($RowStudDetails = farray_fetch($ResStudDetails))
	                		$RowStudDetails = farray_fetch($ResStudDetails);
	                		{
					            extract($RowStudDetails);
					            $StuSnNo = get_val("SELECT StuSnNo from TabStuPersonal where StuId='$SingleStuId' and StuStat='1' limit 1","StuSnNo");
					            $SnSrNo=GetSnSrNo($StuSnNo);
					            $StuName = get_val("SELECT concat(StuFirstNameEng,'  ',StuMidNameEng,'  ',StuLastNameEng) as StuName from TabStuPersonal where StuId='$SingleStuId' and StuStat='1' limit 1","StuName"); 
					            $StuAppNo = get_val("SELECT StuAppNo from TabStuPersonal where StuId='$SingleStuId' and StuStat='1' limit 1","StuAppNo");
					            $SnName=GetSnName($StuSnNo);
					            $CgName=GetMasterName("Colleges",$StuAcadCgId);
					            $CoName=GetMasterName("Courses",$StuAcadCoId);

					            $CfLevelId = get_val("SELECT CfLevelId FROM `Courses` where CfCoId='$StuAcadCoId' and CoStat='1' and EntryStat='1'","CfLevelId");
					            $StuClgType = get_val("select CfCgType from Colleges where CgId='$StuAcadCgId' limit 1","CfCgType");
					          
					            /*$ExpldStuClgType = array_filter(explode("|", $StuClgType));
					            $ImpldStuclgType = "'".implode("','", $ExpldStuClgType)."'";*/

					            $BrName=GetMasterName("branch",$StuAcadBrId);
					            $EmName=GetEmName($StuAcadEmId);
					            $FullName = $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;

					            $StuClgStat = get_val("select CfCgStat from Colleges where CgId='$StuAcadCgId' limit 1","CfCgStat");
					  			$ExplodeStuClgStat = array_filter(explode('|', $StuClgStat));
					            //$ImplodeStuClgStat = "'".implode("','", $ExplodeStuClgStat)."'";

					            $EmSrNo=GetEmSrNo($StuAcadEmId);
					            $EmYrSrNo = get_val("select EmYrSrNo from Exams where EmId='$StuAcadEmId' and EntryStat='1'","EmYrSrNo");
					            
					            if (ADM_FEES_BASED_ON_CLG_STATUS=="True") 
							    {
							        if($StuClgStat!="")
							        {
							            $ExpldClgStat = array_filter(explode("|", $StuClgStat));
							            $ColgStatus = $ExpldClgStat[1];
							            $ClgStatCondi = " and ClgStat='$ColgStatus'";
							        }
							    }
					            $GetSchemeId=get_val("SELECT FeeSchmId FROM `AdmFeeMaster` WHERE `SnSrNo`>='$SnSrNo' AND `FcId`='$StuAcadFacId' AND `CfCoId`='$StuAcadCoId' AND `CfBrId`='$StuAcadBrId' AND `EmId`='$StuAcadEmId' AND `AdmFeeStat`='1' AND `EntryStat`='1' $ClgStatCondi","FeeSchmId");
		                		?>
			                	<tr>
						    		<td align="center"><?echo $Count?></td>
						    		<td align="center"><?echo $SnName;?></td>
						    		<td align="left"><?echo $CgName;?></td>
						    		<td align="left"><?echo $CoName;?></td>
						    		<td align="left"><?echo $BrName;?></td>
						    		<td align="left"><?echo $EmName;?></td>
						    		<td align="center"><?echo $StuAppNo;?></td>
						    		<?php 
									if($uniq_id=="")
									{
										?>
						    			<td align="left"><?echo $StuName;?></td>
						    			<?php
									}
									if (PARAM_CONFIG_MODE == 'SSUHS') 
									{
										?>
										<td align="center"><a href='https://www.onlinesbi.com/sbicollect/icollecthome.htm?corpID=862884' target="blank">Pay Exam Fees</a></td>
										<?php
									}
									else 
									{
										?>
										<td align="center">
											<?php
											if ($ADM_MODE=="1") //direct mode 
											{
												$SnCalForId = get_val("SELECT CdId  FROM `codes` WHERE `CdType` = 'SNCAL' and CdCode='ADMFS' limit 1","CdId");
											}
											else
											{
												$SnCalForId = "0";
											}
											$IsSessionActive = CheckSessionForPayment($ADM_MODE,$SnCalForId,$StuSnNo,$StuAcadCoId,$StuClgType,$StuAcadCgId,$CfLevelId,$StuAcadEmId);

											// Check Fees Paid
											$StudPaidFeesSql = "SELECT PaymentAmnt from PaymentResponse where Module='AF' and PaymentStat='1' and  SnNo='$StuSnNo' and EmId='$StuAcadEmId' and CoId = '$StuAcadCoId' and CgId = '$StuAcadCgId' and StuId='$SingleStuId'";
											$StudPaidFees = get_val($StudPaidFeesSql,"PaymentAmnt");
											// Check Fees Paid

											//To Control Access Link Based On Session 
											$ErrMsg="Session has been closed for payment....!";
											
											if($IsSessionActive=="True") //Is session active/Not
											{
												$ErrMsg="Your Application Eligibility Is Not Yet Approved By College. You Can Pay Fees After College Approves Your Application..!";
												
												$IsEligible = CheckEligibilityForPayment($ADM_MODE,$StuUniqId,$SingleStuId,$StuAcadCoId,$StuAcadBrId,$StuAcadCgId);
											
												if ($IsEligible=="True") 
												{
													$ErrMsg="Intake Capacity Full..!";

													$IsIntakeAvailable = CheckIntakeForPayment($ADM_MODE,$StuSnNo,$StuAcadFacId,$StuAcadCoId,$CfLevelId,$StuAcadBrId,$StuAcadEmId,$StuAcadCgId,$SingleStuId);

													if($IsIntakeAvailable=="True")
													{
														$ErrMsg = 'Payment Link Has Been Closed Till Further Instructions.';
														// If we check for EmSrno=3 and EmYrSrno=2 clgstatus=1 or 4 then we set $IsEligible=false
														/*
														$IsUnivDept = in_array("1", $ExplodeStuClgStat);
														$IsAffilate = in_array("4", $ExplodeStuClgStat);

														if($EmSrNo=="3" and $EmYrSrNo=="2" and ($IsUnivDept or $IsAffilate))
														{
															$IsExmLvlSessActive = "False";	
														}
														else
														{
															$IsExmLvlSessActive = "True";	
														}*/
														$ArrOfCollegeStatus = array('1','4');/// 1:University Department, 4:Affiliated
														// Mumu
														if ($DirectSecYrAdmFlag != $StuAdmType) 
														{
															$EmSrNo="3";
															$EmYrSrNo="2";
															$IsExmLvlSessActive =  CheckExmLevelSessionForPayment($ArrOfCollegeStatus,$EmSrNo,$EmYrSrNo);
														}
														else {
															$IsExmLvlSessActive = 'True';
														}

														if($IsExmLvlSessActive == "True")
														{
															$ErrMsg="Fee Scheme Not Defined..!";

															if($GetSchemeId and $StuAppNo!="")
															{
																?>
																<a href="PayAdmFeeOnlineDetails.php?A=<?echo base64_encode($StuUniqId)?>&B=<?echo base64_encode($StuAcadFacId);?>&C=<?echo base64_encode($StuAcadCoId);?>&D=<?echo base64_encode($StuAcadBrId);?>&E=<?echo base64_encode($StuAcadEmId);?>&F=<?echo base64_encode($SingleStuId);?>&G=<?echo base64_encode($StuAcadCgId);?>&XYZ=<?php echo base64_encode('LAT')?>">
																<i class="fa fa-eye" style="color:#000;">
																</i> View Fee Details
																</a>
																<?php
																// Fees PDF
															}
															else{ echo $ErrMsg; }
														}
														else{ echo $ErrMsg; }	
													}
													else{ echo $ErrMsg; }	
												}
												else{ echo $ErrMsg; }
											}
											else{ echo $ErrMsg; } // Is session active/Not
											?>
											<!-- Fees PDF -->
											<?php if ($StudPaidFees!='') { ?>
											| <a href="stu_FeeRecieptPdf.php?A=<?echo base64_encode($StuUniqId)?>&B=<?echo base64_encode($StuAcadFacId);?>&C=<?echo base64_encode($StuAcadCoId);?>&D=<?echo base64_encode($StuAcadBrId);?>&E=<?echo base64_encode($StuAcadEmId);?>&F=<?echo base64_encode($SingleStuId);?>&G=<?echo base64_encode($StuAcadCgId);?>&XYZ=<?php echo base64_encode('LAT')?>" target="_blank"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 15px;"></i>
											</a>
											<?php } ?>
										</td>
										<?php 
									}
									?>
						    	</tr>
								<?
	                		}
	                	}

	                	/*
	                	------------------------------------------------
							Other semester records from CtStuWrkFlwElgMaster table
	                	------------------------------------------------
	                	*/
	                	// Mamta
	                	$ArrOddSem = array(1,3,5,7);
	                	$GetChangedEmId = get_val("SELECT NewData FROM `CorrectionRequest` where StuId IN ($ImplodeArrOfStuIds) AND ReqType = '$RequestTyp'","NewData");
	                	$ExtractData = array_filter(explode('|', $GetChangedEmId));
	                	$ChangedEmId = $ExtractData[2]; // print_r($ExtractData);

	                	// Get New Branch detail after branch change
	                	$ChkIfBrChg = get_val("SELECT Branch FROM `icrregnforms` WHERE Batch LIKE '%BR_CHG%' AND StuId IN ($ImplodeArrOfStuIds) LIMIT 1","Branch");
	                	$BrIdFromBrCode = get_val("SELECT CfBrId FROM `branch` WHERE `branch_code`='$ChkIfBrChg' LIMIT 1","CfBrId");
	                	if (!empty($BrIdFromBrCode)) 
	                	{
	                		$ImplodeBranchId = $BrIdFromBrCode;
	                		$BranchChangeFlag = 1;
	                	}
	                	// Get New Branch detail after branch change
	                	
						// Repeat Year Data
						$ArrForRepeatYearEm = array();
						$ArrRyOddSem = array();
						$SqlRepeatYear = "SELECT NewData AS RepeatYearData FROM `CorrectionRequest` where StuPRN IN ($ImplodeStuRgNo) AND ReqType = '$RepeatYearReqTyp'";
						$ResRepeatYear=fexecute($SqlRepeatYear);
			            while($GetRepeatYear=farray_fetch($ResRepeatYear))
			            {
							extract($GetRepeatYear);
							$RepeatYearDataJson = json_decode($RepeatYearData,true);
							$RyArrEmId = explode('|', $RepeatYearDataJson['RepeatEmId']);
							$ArrRyOddSem[] = $RyArrEmId[0];
						}
						// Repeat Year Data 

	                	$SqlExamMast="SELECT EmId AS ExamMastEmId from Exams where CfBrId IN ($ImplodeBranchId) AND CfCoId IN ($ImplodeCourseId) AND EntryStat = 1";
			            $ResExamMast=fexecute($SqlExamMast);
			            while($GetExamMast=farray_fetch($ResExamMast))
			            {
			                extract($GetExamMast);
			                $ExamSrNo = GetEmSrNo($ExamMastEmId);
			                if (in_array($ExamSrNo,$ArrOddSem)) 
			                {
			                	// All Odd semester ExamId array for admission
			                	$ArrOfExamMstIds[] = $ExamMastEmId;
			                }
							if (in_array($ExamMastEmId,$ArrRyOddSem))
							{
								$ArrForRepeatYearEm[] = $ExamMastEmId;
							}
			            }
			            // echo "<pre>";print_r($ArrOfExamMstIds);echo "</pre>";
			            
			            foreach ($ArrOfExamMstIds as $IndexEmId => $SingleEmId) 
			            {
							$RyTitle = '';
							if (in_array($SingleEmId,$ArrForRepeatYearEm)) 
							{
								$RyTitle = " <b>( Repeat Year )</b>";
							}
		                	$SqlCtStuWrkFlwElgMaster = "SELECT EmId AS ElgEmId, SnNo AS ElgSnNo, RgNo AS ElgStuRg FROM `CtStuWrkFlwElgMaster` WHERE WrkFlwId = 2 AND EmId = $SingleEmId AND ElgStat = 1 AND RgNo IN ($ImplodeStuRgNo) LIMIT 1";
		                	$ResCtStuWrkFlwElgMaster=fexecute($SqlCtStuWrkFlwElgMaster);
				            while($GetCtStuWrkFlwElgMaster=farray_fetch($ResCtStuWrkFlwElgMaster))
				            {
				                extract($GetCtStuWrkFlwElgMaster);
			                    $SqlStuDetail = "SELECT CONCAT(CfLastName, ' ' ,Name, ' ' ,Father, ' ' ,Mother) AS StuFullName, FormNo, StuId AS IcrStuId, RgNo AS IcrRgNo, CgId AS IcrCgId, Branch AS IcrBrCode, EmId AS IcrEmId, uniq_id AS IcrUniId, CfFcId AS IcrFacId, CfCoId AS IcrCoId from icrregnforms where RgNo = '$ElgStuRg' AND RgNo != '' LIMIT 1";
					            $ResStuDetail=fexecute($SqlStuDetail);
					            while($GetStuDetail=farray_fetch($ResStuDetail))
					            {
					                extract($GetStuDetail);
					                $StuAppNo = get_val("SELECT StuAppNo from TabStuPersonal where StuId='$IcrStuId' and StuStat='1' limit 1","StuAppNo");
					                $StuSnSrNo=GetSnSrNo($ElgSnNo);
	                				$StuSnName=GetSnName($ElgSnNo);
	                				$StuCgName=GetMasterName("Colleges",$IcrCgId);
				            		$StuCoName=GetMasterName("Courses",$IcrCoId);
				            		$StuCfLevelId = get_val("SELECT CfLevelId FROM `Courses` where CfCoId='$IcrCoId' and CoStat='1' and EntryStat='1'","CfLevelId");
									$IcrBrCode = trim($IcrBrCode);
					                $GetBrId = get_val("SELECT CfBrId FROM `branch` WHERE `branch_code`='$IcrBrCode' LIMIT 1","CfBrId");

					                $StuBrName=GetMasterName("branch",$GetBrId);
						            $StuEmName=GetEmName($ElgEmId);
						            $EmSrNo=GetEmSrNo($ElgEmId);
						            $EmYrSrNo = get_val("select EmYrSrNo from Exams where EmId='$ElgEmId' and EntryStat='1'","EmYrSrNo");

						            $StuCgTyp = get_val("select CfCgType from Colleges where CgId='$IcrCgId' limit 1","CfCgType");
						            $StuClgStat = get_val("select CfCgStat from Colleges where CgId='$IcrCgId' limit 1","CfCgStat");
						  			$ExplodeStuClgStat = array_filter(explode('|', $StuClgStat));
						            //$ImplodeStuClgStat = "'".implode("','", $ExplodeStuClgStat)."'";
						            
						            if (ADM_FEES_BASED_ON_CLG_STATUS=="True") 
								    {
								        if($StuClgStat!="")
								        {
								            $ExpldClgStat = array_filter(explode("|", $StuClgStat));
								            $ColgStatus = $ExpldClgStat[1];
								            $ClgStatCondi = " and ClgStat='$ColgStatus'";
								        }
								    }

							        $GetSchemeId=get_val("SELECT FeeSchmId FROM `AdmFeeMaster` WHERE `SnSrNo`>='$ElgSnNo'  AND `CfCoId`='$IcrCoId' AND `CfBrId`='$GetBrId' AND `EmId`='$ElgEmId' AND `AdmFeeStat`='1' AND `EntryStat`='1' $ClgStatCondi","FeeSchmId");

					    			// echo $ADM_MODE.' <br> session: '.$ElgSnNo.' <br> course '.$IcrCoId.' <br> College typ '.$StuCgTyp.' <br> college '.$IcrCgId.' <br> level '.$StuCfLevelId.' <br> exam '.$ElgEmId;
					    			// $ADM_MODE = 1;

					    			$ADM_MODE = get_val("SELECT StuAdmMode from TabStuPersonal where StuId='$IcrStuId' limit 1","StuAdmMode");
					    			if ($ADM_MODE=="1") //direct mode 
					    			{
					    				$SnCalForId = get_val("SELECT CdId  FROM `codes` WHERE `CdType` = 'SNCAL' and CdCode='ADMFS' limit 1","CdId");
					    			}
					    			else
					    			{
					    				$SnCalForId = "0";
					    			}
					    			/*echo "admission mode --> $ADM_MODE,<br>session cal for --> $SnCalForId,<br> session --> $ElgSnNo,<br> course --> $IcrCoId,<br> clg type $StuCgTyp, <br> clg id --> $IcrCgId,<br> level id --> $StuCfLevelId,<br> exam id -->$ElgEmId";*/

					    			//To Access Payment Link Based On Session
					    			$IsSessionActive = CheckSessionForPayment($ADM_MODE,$SnCalForId,$ElgSnNo,$IcrCoId,$StuCgTyp,$IcrCgId,$StuCfLevelId,$ElgEmId);

					    			$IsEligible = CheckEligibilityForPayment($ADM_MODE,$IcrUniId,$IcrStuId,$IcrCoId,$GetBrId,$IcrCgId);

					    			$IsIntakeAvailable = CheckIntakeForPayment($ADM_MODE,$StuSnNo,$IcrFacId,$IcrCoId,$StuCfLevelId,$GetBrId,$ElgEmId,$IcrCgId,$IcrStuId);

					    			$ArrOfCollegeStatus = array('1','4');
					    			$IsExmLvlSessActive =  CheckExmLevelSessionForPayment($ArrOfCollegeStatus,$EmSrNo,$EmYrSrNo);
					    			// Check Fees Paid
					    			$StudPaidFeesSql = "SELECT PaymentAmnt from PaymentResponse where Module='AF' and PaymentStat='1' and  SnNo='$ElgSnNo' and EmId='$ElgEmId' and CoId = '$IcrCoId' and CgId = '$IcrCgId' and StuId='$IcrStuId'";
									$StudPaidFees = get_val($StudPaidFeesSql,"PaymentAmnt");
					    			// Check Fees Paid
				                    ?>
						           	<tr>
							    		<td align="center"><?php echo ++$Count; ?></td>
							    		<td align="center"><?php echo $StuSnName; ?></td>
							    		<td align="left"><?php echo $CgName; ?></td>
							    		<td align="left"><?php echo $CoName; ?></td>
							    		<td align="left"><?php echo $StuBrName; ?></td>
							    		<td align="left"><?php echo $StuEmName; echo $RyTitle; ?></td>
							    		<td align="center"><?php echo $StuAppNo; ?></td>
							    		<?php 
							    		if($IcrUniId=="")
							    		{ 
							    			?>
							    			<td align="left"><? echo $StuName;?></td>
							    			<?php
							    		}
							    		?>
									    <td align="center">
							    			<?php
							    			if ($IsSessionActive!="True") 
									        {
									        	echo $ErrMsg="Session has been closed for payment...!";
									        }
									        elseif($IsEligible!="True")
									        {
									        	echo $ErrMsg="Your Application Eligibility Is Not Yet Approved By College. You Can Pay Fees After College Approves Your Application..!";
									        }
									        elseif($IsIntakeAvailable!="True")
							    			{
							    				echo $ErrMsg="Intake Capacity Full..!";
							    			}
							    			elseif($IsExmLvlSessActive!="True")
											{
												echo $ErrMsg = 'Payment Link Has Been Closed Till Further Instructions.';
											}
											elseif($GetSchemeId=="")
											{
												echo $ErrMsg="Fee Scheme Not Defined..!";
											}
											else
											{
												if ($BranchChangeFlag == 1) 
												{ 
													// to show changed branch fees flag
													if ($ChangedEmId == $SingleEmId) 
													{
														$Pass = "BR_CHNGED";
													}
													else{ $Pass = ''; }
												}
												?>
							    				<a href="PayAdmFeeOnlineDetails.php?A=<?echo base64_encode($IcrUniId)?>&S=<?echo base64_encode($ElgSnNo)?>&B=<?echo base64_encode($IcrFacId);?>&C=<?echo base64_encode($IcrCoId);?>&D=<?echo base64_encode($GetBrId);?>&E=<?echo base64_encode($ElgEmId);?>&F=<?echo base64_encode($IcrStuId);?>&G=<?echo base64_encode($IcrCgId);?>&XYZ=<?php echo base64_encode($Pass);?>"><i class="fa fa-eye" style="color:#000;"></i> View Fee Details</a>
                								<?php } 
                								// Fees PDF
											}
							    			?>

						    				<!-- Fees PDF -->
							    			<?php if ($StudPaidFees!='') { ?>
							    			| <a href="stu_FeeRecieptPdf.php?A=<?echo base64_encode($IcrUniId)?>&B=<?echo base64_encode($IcrFacId);?>&C=<?echo base64_encode($IcrCoId);?>&D=<?echo base64_encode($GetBrId);?>&E=<?echo base64_encode($ElgEmId);?>&F=<?echo base64_encode($IcrStuId);?>&G=<?echo base64_encode($IcrCgId);?>&S=<?echo base64_encode($ElgSnNo)?>" target="_blank"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 15px;"></i>
            								</a>
            								<?php } ?>
							    		</td>
							    	</tr>
							    <?php	
				            }
			            }
	                	// Mamta
                		/*
	                	------------------------------------------------
							Other semester records from ctadmsn table
	                	------------------------------------------------
	                	*/
	                	?>
                		</tbody>
						</table>
						<!--
	                	--------------------------------------------------------------------------
								Branch Change Students records from CorrectionRequest table
	                	--------------------------------------------------------------------------
	                	-->
						<?php
			            $ApprvCondition = " and ApproveStat IN ('IA','A','7','8','9')";
						foreach ($ArrOfStuId as $key => $EachStuId) 
		                {
							$ChkIfBrChgRequested = get_val("SELECT ReqId FROM `CorrectionRequest` where StuId ='$EachStuId' AND ReqType = '$RequestTyp' $ApprvCondition","ReqId");
							if ($ChkIfBrChgRequested) 
							{
								$ArrChkBrReq[] = $ChkIfBrChgRequested;
							}
							
						}
						if (sizeof($ArrChkBrReq) > 0) 
						{
						?>
						<table id="myTable" class="table table-hover">
							<caption>Branch Change Detail</caption>
						    <thead>
						    	<!-- <tr>
						    		<th style="text-align:center">Branch Change</th>
						    	</tr> -->
						        <tr>
						            <th style="text-align:center">Sr No.</th>
						            <th style="text-align:center">Academic Year</th>
						            <th style="text-align:left">Course Name</th>
						            <th style="text-align:left">Request From</th>
						            <th style="text-align:left">Request To</th>
						     		<th style="text-align:center">Form No</th>
						     		<?php if($uniq_id==""){?>
						     		<th style="text-align:left">Student Name</th>
						     		<?}?>
						            <th style="text-align:center">Action</th>
						        </tr>
						    </thead>
						    <tbody>
						    	<?php
			                	foreach ($ArrOfStuId as $key => $EachStuId) 
		                		{
		                			$ADM_MODE = get_val("SELECT StuAdmMode from TabStuPersonal where StuId='$EachStuId' and StuUniqId='$uniq_id' limit 1","StuAdmMode");
				                	$SqlStudReqDetails="SELECT * FROM `CorrectionRequest` where StuId ='$EachStuId' AND ReqType = '$RequestTyp'".$ApprvCondition ;
			                		$ResStudReqDetails = fexecute($SqlStudReqDetails);
			                		$GetStudReqDetails = farray_fetch($ResStudReqDetails);
			                		$NoOfStudReqDetails = mysqli_num_rows($ResStudReqDetails);
			                		$ReqCount=0;
			                		
			                		if($NoOfStudReqDetails>0)
			                		{
				                		extract($GetStudReqDetails);
				                		// echo "<pre>"; print_r($GetStudReqDetails);
				                		$StuReqSnSrNo=GetSnSrNo($StuSnNo);
			                			$StuReqSnName=GetSnName($StuSnNo);
			                			$StuReqCoName=GetMasterName("Courses",$EsCoId);
			                			$StuReqEmName=GetEmName($EsEmId);

			                			$ExplodeOldData = array_filter(explode('|', $OldData));
			                			
			                			$StuOldBrId = $ExplodeOldData[1];
			                			$StuOldEmId = $ExplodeOldData[2];
			                			$StuOldCgId = $ExplodeOldData[3];
			                			$StuOldBrName=GetMasterName("branch",$StuOldBrId);
						            	$StuOldEmName=GetEmName($StuOldEmId);
						            	$StuOldCgName=GetMasterName("Colleges",$StuOldCgId);

			                			$ExplodeNewData = array_filter(explode('|', $NewData));
			                			
			                			$StuReqBrId = $ExplodeNewData[1];
			                			$StuReqEmId = $ExplodeNewData[2];
			                			$StuReqCgId = $ExplodeNewData[3];
			                			$StuReqBrName=GetMasterName("branch",$StuReqBrId);
						            	$StuReqEmName=GetEmName($StuReqEmId);
						            	$StuReqCgName=GetMasterName("Colleges",$StuReqCgId);

						            	$StuReqFacId = get_val("SELECT CfFcId FROM `Courses` where CfCoId='$EsCoId' and CoStat='1' and EntryStat='1'","CfFcId");
						            	$StuReqCfLevelId = get_val("SELECT CfLevelId FROM `Courses` where CfCoId='$EsCoId' and CoStat='1' and EntryStat='1'","CfLevelId");
						            	$StuReqClgType = get_val("select CfCgType from Colleges where CgId='$StuReqCgId' limit 1","CfCgType");

						            	$StuReqClgStat = get_val("select CfCgStat from Colleges where CgId='$StuReqCgId' limit 1","CfCgStat");
						  				$ExplodeStuClgStat = array_filter(explode('|', $StuReqClgStat));

						            	$EmSrNo=GetEmSrNo($EsEmId);
							            $EmYrSrNo = get_val("select EmYrSrNo from Exams where EmId='$EsEmId' and EntryStat='1'","EmYrSrNo");
								            
							            if (ADM_FEES_BASED_ON_CLG_STATUS=="True") 
									    {
									        if($StuReqClgStat!="")
									        {
									            $ExpldReqClgStat = array_filter(explode("|", $StuReqClgStat));
									            $ReqColgStatus = $ExpldReqClgStat[1];
									            $ReqClgStatCondi = " and ClgStat='$ReqColgStatus'";
									        }
									    }

								        $GetReqSchemeId=get_val("SELECT FeeSchmId FROM `AdmFeeMaster` WHERE `SnSrNo`>='$StuReqSnSrNo'  AND `CfCoId`='$EsCoId' AND `CfBrId`='$StuReqBrId' AND `EmId`='$StuReqEmId' AND `AdmFeeStat`='1' AND `EntryStat`='1'  $ReqClgStatCondi","FeeSchmId");
								        // Check Fees Paid
						    			$StudPaidFeesSql = "SELECT PaymentAmnt from PaymentResponse where Module='AF' and PaymentStat='1' and  SnNo='$StuSnNo' and EmId='$StuReqEmId' and CoId = '$EsCoId' and CgId = '$StuReqCgId' and StuId='$StuId'";
										$StudPaidFeesBc = get_val($StudPaidFeesSql,"PaymentAmnt");
		                				?>
			                			<tr>
								    		<td align="center"><?echo ++$ReqCount;?></td>
								    		<td align="center"><?echo $StuReqSnName;?></td>
								    		<td align="left"><?echo $StuReqCoName;?></td>
								    		<td>
												<?php echo '<b>College:</b> '.$StuOldCgName; ?><br>
												<?php echo '<b>Branch:</b> '.$StuOldBrName; ?><br>
												<?php echo '<b>Exam:</b> '.$StuOldEmName; ?>
											</td>
											<td>
												<?php echo '<b>College:</b> '.$StuReqCgName; ?><br>
												<?php echo '<b>Branch:</b> '.$StuReqBrName; ?><br>
												<?php echo '<b>Exam:</b> '.$StuReqEmName; ?>
											</td>
								    		<td align="center"><?echo $StuAppNo;?></td>
								    		<?php if($uniq_id==""){?>
								    			<td align="left"><?echo $StuName;?></td>
								    		<?}?>
								    		<td align="center">
								    			<?php
								    			if ($ADM_MODE=="1")//direct mode 
								    			{
								    				$SnCalForId = get_val("SELECT CdId  FROM `codes` WHERE `CdType` = 'SNCAL' and CdCode='BRCHF' limit 1","CdId");
								    			}
								    			else
								    			{
								    				$SnCalForId = "0";
								    			}
							    				$IsSessionActive = CheckSessionForPayment($ADM_MODE,$SnCalForId,$StuSnNo,$EsCoId,$StuReqClgType,$StuReqCgId,$StuReqCfLevelId,$StuReqEmId);
							    				//To Control Access Link Based On Session 
									    		$ErrMsg="Session has been closed for payment....!";
										        if ($IsSessionActive=="True") 
										        {
										        	$ErrMsg="Your Application Eligibility Is Not Yet Approved By College. You Can Pay Fees After College Approves Your Application..!";

									    			$IsEligible = CheckEligibilityForPayment($ADM_MODE,$StuUniqId,$EachStuId,$EsCoId,$StuReqBrId,$StuReqCgId);
									    			
									    			if ($IsEligible=="True") 
									    			{
									    				$ErrMsg="Intake Capacity Full..!";

								    					$IsIntakeAvailable = CheckIntakeForPayment($ADM_MODE,$StuReqSnSrNo,$StuReqFacId,$EsCoId,$StuReqCfLevelId,$StuReqBrId,$StuReqEmId,$StuReqCgId,$EachStuId);

								    					if($IsIntakeAvailable=="True")
								    					{
								    						$ErrMsg="Fee Scheme Not Defined..!";
											    			if($GetReqSchemeId and $StuAppNo!="")
											    			{
											    				?>
											    				<a href="PayAdmFeeOnlineDetails.php?E=<?echo base64_encode($StuReqEmId);?>&F=<?echo base64_encode($EachStuId);?>&XYZ=<?php echo base64_encode('BR_CHNG');?>&S=<?echo base64_encode($StuSnNo);?>&BcId=<?echo base64_encode($ReqType);?>"><i class="fa fa-eye" style="color:#000;"></i> View Fee Details</a>
												    			<?
											    			}
											    			else{ echo $ErrMsg; }
											    		}
											    		else{ echo $ErrMsg; }
									    			}
									    			else{ echo $ErrMsg; }
								    			}
								    			else{ echo $ErrMsg; } //Is session active/Not
								    			?>

								    			<!-- Fees PDF -->
								    			<?php if ($StudPaidFeesBc!='') { ?>
								    			| <a href="stu_FeeRecieptPdf.php?A=<?echo base64_encode($IcrUniId)?>&B=<?echo base64_encode($IcrFacId);?>&C=<?echo base64_encode($IcrCoId);?>&D=<?echo base64_encode($GetBrId);?>&E=<?echo base64_encode($ElgEmId);?>&F=<?echo base64_encode($IcrStuId);?>&G=<?echo base64_encode($IcrCgId);?>&S=<?echo base64_encode($ElgSnNo)?>" target="_blank"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 15px;"></i>
	            								</a>
	            								<?php } ?>
								    		</td>
								    	</tr>
	                					<?php
	                				}
	                			}	 

			                	if ($ReqCount==0)
		                		{
		                			?>
		                			<tr>
					                    <td style="text-align:center;color:red" colspan="7">No Records Found...!</td>
					                </tr>
		                			<?
		                		}
		                		?>
						    </tbody>
						</table>
						<?php
						}
						?>
						<!--
	                	--------------------------------------------------------------------------
								Branch Change Students records from CorrectionRequest table
	                	--------------------------------------------------------------------------
	                	-->	
                	</div>
                	<div class="form-group col-md-1">
		                <div style="margin-top:25px;">
		                    <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('<?php echo $BackUrl;?>');">Back</button>
		                </div>
		            </div>
                </div>
            </div>
        </div>
    </div>
</form>
</body>
</html>
<?php 
die();
// Rupali's Code for other year adm fee payment
$TemDontShow = 1;
if ($TemDontShow != 1) 
{
	$SqlCoDetails="SELECT CfCoId, CfBrId from Exams where EmId IN ($ImplodeStuEmId)  and EntryStat='1'";
    $ResCoDetails=fexecute($SqlCoDetails);
    while($GetCoDetails=farray_fetch($ResCoDetails))
    {
        extract($GetCoDetails);
        ///$SqlEmId="SELECT EmId from Exams where CfCoId='$CfCoId' and CfBrId='$CfBrId' and EntryStat='1' and EmSrNo>1 order by EmSrNo";
        $SqlEmId="SELECT EmId from Exams where CfCoId='$CfCoId' and CfBrId='$CfBrId' and EntryStat='1' and EmSrNo>1 and EmId IN(SELECT MAX(EmId) FROM `CtAdmsnForm` where CfCoId='$CfCoId' and CfBrId='$CfBrId') order by EmSrNo";
        $ResEmId=fexecute($SqlEmId);
        while($GetEmId=farray_fetch($ResEmId))
        {
            extract($GetEmId);
            $EmIdArray[]=$EmId;
        }
    }

    $SqlStudEmDetails="SELECT * FROM `CtAdmsnForm` where EmId IN ('".implode("','",$EmIdArray)."')".$LoginCondition ;
	$ResStudEmDetails = fexecute($SqlStudEmDetails);
	while($GetStudEmDetails = farray_fetch($ResStudEmDetails))
	{
		++$Count;
		$StuSnNo = $GetStudEmDetails['SnNo'];
		$StuAcadCgId = $GetStudEmDetails['CgId'];
		$StuAcadCoId = $GetStudEmDetails['CfCoId'];
		$StuAcadBrId = $GetStudEmDetails['CfBrId'];
		$StuAcadEmId = $GetStudEmDetails['EmId'];
		$StuRgNo = $GetStudEmDetails['RgNo'];
		$StuFormNo = $GetStudEmDetails['FormNo'];

		$SingleStuId = get_val("SELECT StuId from icrregnforms where FormNo='$StuFormNo' limit 1","StuId");

		$StuUniqId = get_val("SELECT uniq_id from icrregnforms where FormNo='$StuFormNo' limit 1","uniq_id");

		$StuName = get_val("SELECT concat(Name,Father,CfLastName,'') as FullName from icrregnforms where FormNo='$StuFormNo' limit 1","FullName");

		$StuAppNo = get_val("SELECT StuAppNo from TabStuPersonal where StuId='$SingleStuId' and StuStat='1' limit 1","StuAppNo");

		$SnSrNo=GetSnSrNo($StuSnNo);
		$SnName=GetSnName($StuSnNo);
        $CgName=GetMasterName("Colleges",$StuAcadCgId);
        $CoName=GetMasterName("Courses",$StuAcadCoId);

        $CfLevelId = get_val("SELECT CfLevelId FROM `Courses` where CfCoId='$StuAcadCoId' and CoStat='1' and EntryStat='1'","CfLevelId");
        $StuClgType = get_val("select CfCgType from Colleges where CgId='$StuAcadCgId' limit 1","CfCgType");
          
        /*$ExpldStuClgType = array_filter(explode("|", $StuClgType));
        $ImpldStuclgType = "'".implode("','", $ExpldStuClgType)."'";*/
        
        $BrName=GetMasterName("branch",$StuAcadBrId);
        $EmName=GetEmName($StuAcadEmId);

        $StuClgStat = get_val("select CfCgStat from Colleges where CgId='$StuAcadCgId' limit 1","CfCgStat");
			$ExplodeStuClgStat = array_filter(explode('|', $StuClgStat));
        //$ImplodeStuClgStat = "'".implode("','", $ExplodeStuClgStat)."'";

        $EmSrNo=GetEmSrNo($StuAcadEmId);
        $EmYrSrNo = get_val("select EmYrSrNo from Exams where EmId='$StuAcadEmId' and EntryStat='1'","EmYrSrNo");
            
        if (ADM_FEES_BASED_ON_CLG_STATUS=="True") 
	    {
	        if($StuClgStat!="")
	        {
	            $ExpldClgStat = array_filter(explode("|", $StuClgStat));
	            $ColgStatus = $ExpldClgStat[1];
	            $ClgStatCondi = " and ClgStat='$ColgStatus'";
	        }
	    }
	   	// this id will not get for next sem because data is coming from admsnform for testing i hard coaded value
        $GetSchemeId=get_val("SELECT FeeSchmId FROM `AdmFeeMaster` WHERE `SnSrNo`>='$SnSrNo'  AND `CfCoId`='$StuAcadCoId' AND `CfBrId`='$StuAcadBrId' AND `EmId`='$StuAcadEmId' AND `AdmFeeStat`='1' AND `EntryStat`='1'  $ClgStatCondi","FeeSchmId");
        $GetSchemeId = 12;
       	?>
       	<tr>
    		<td align="center"><?echo $Count;?></td>
    		<td align="center"><?echo $SnName;?></td>
    		<td align="left"><?echo $CgName;?></td>
    		<td align="left"><?echo $CoName;?></td>
    		<td align="left"><?echo $BrName;?></td>
    		<td align="left"><?echo $EmName;?></td>
    		<td align="center"><?echo $StuAppNo;?></td>
    		<?php if($uniq_id==""){?>
    			<td align="left"><? echo $StuName;?></td>
    		<?}?>
    		<td align="center">
    			<?php
    			// echo $ADM_MODE.' <br> session: '.$StuSnNo.' <br> course '.$StuAcadCoId.' <br> College typ '.$StuClgType.' <br> college '.$StuAcadCgId.' <br> level '.$CfLevelId.' <br> exam '.$StuAcadEmId;
    			$ADM_MODE = 1;
    			if ($ADM_MODE=="1") //direct mode 
    			{
    				$SnCalForId = get_val("SELECT CdId  FROM `codes` WHERE `CdType` = 'SNCAL' and CdCode='ADMFS' limit 1","CdId");
    			}
    			else
    			{
    				$SnCalForId = "0";
    			}
    			$IsSessionActive = CheckSessionForPayment($ADM_MODE,$SnCalForId,$StuSnNo,$StuAcadCoId,$StuClgType,$StuAcadCgId,$CfLevelId,$StuAcadEmId);

    			//To Control Access Link Based On Session 
	    		$ErrMsg="Session has been closed for payment....!";
	    		// For temp open link
	    		$IsSessionActive = "True";
		        if ($IsSessionActive=="True") 
		        {
		        	$ErrMsg="Your Application Eligibility Is Not Yet Approved By College. You Can Pay Fees After College Approves Your Application..!";

	    			$IsEligible = CheckEligibilityForPayment($ADM_MODE,$StuUniqId,$SingleStuId,$StuAcadCoId,$StuAcadBrId,$StuAcadCgId);

	    			if ($IsEligible=="True") 
	    			{
	    				$ErrMsg="Intake Capacity Full..!";

    					$IsIntakeAvailable = CheckIntakeForPayment($ADM_MODE,$StuSnNo,$StuAcadFacId,$StuAcadCoId,$CfLevelId,$StuAcadBrId,$StuAcadEmId,$StuAcadCgId,$StuId);
    					$IsIntakeAvailable = "True";
    					if($IsIntakeAvailable=="True")
    					{
    						$ErrMsg = 'Payment Link Has Been Closed Till Further Instructions.';
	    					// If we check for EmSrno=3 and EmYrSrno=2 clgstatus=1 or 4 then we set $IsEligible=false
							/*$IsUnivDept = in_array("1", $ExplodeStuClgStat);
							$IsAffilate = in_array("4", $ExplodeStuClgStat);

							if($EmSrNo=="3" and $EmYrSrNo=="2" and ($IsUnivDept or $IsAffilate))
							{
								$IsExmLvlSessActive = "False";
							}
							else
							{
								$IsExmLvlSessActive = "True";
							}*/

							$ArrOfCollegeStatus = array('1','4');/// 1:University Department, 4:Affiliated
							$EmSrNo="3";
							$EmYrSrNo="2";
							$IsExmLvlSessActive =  CheckExmLevelSessionForPayment($ArrOfCollegeStatus,$EmSrNo,$EmYrSrNo);
							$IsExmLvlSessActive = "True";
							if($IsExmLvlSessActive == "True")
							{
								$ErrMsg="Fee Scheme Not Defined..!";

								if($GetSchemeId and $StuAppNo!="")
				    			{
				    				?>
					    			<!-- <a href="PayAdmFeeOnlineDetails.php?A=<?//echo base64_encode($StuUniqId)?>&B=<?//echo base64_encode($StuAcadFacId);?>&C=<?//echo base64_encode($StuAcadCoId);?>&D=<?//echo base64_encode($StuAcadBrId);?>&E=<?//echo base64_encode($StuAcadEmId);?>&F=<?//echo base64_encode($SingleStuId);?>&G=<?//echo base64_encode($StuAcadCgId);?>"><i class="fa fa-eye" style="color:#000;"></i> View Fee Details</a> -->

					    			<a href="PayAdmFeeOnlineDetails.php?E=<?echo base64_encode($StuAcadEmId);?>&F=<?echo base64_encode($SingleStuId);?>"><i class="fa fa-eye" style="color:#000;"></i> View Fee Details</a>
					    			<?
				    			}
				    			else
				    			{
				    				echo"-";
				    				alert_fail("stu_home.php",$ErrMsg);
									exit();
				    			}
				    		}
				    		else
			    			{
			    				echo"-";
			    				alert_fail("stu_home.php",$ErrMsg);
								exit();
			    			}
	    				}
	    				else
	    				{
	    					alert_fail("stu_home.php",$ErrMsg);
							exit();
	    				}
	    			}
	    			else
	    			{
	    				alert_fail("stu_home.php",$ErrMsg);
						exit();
	    			}
		        }
    			else
                {
					alert_fail("stu_home.php",$ErrMsg);
					exit();
				}//Is session active/Not
    			?>
    		</td>
    	</tr>
   		<?php
	}
    if ($Count==0)
	{
		?>
		<tr>
            <td style="text-align:center;color:red" colspan="4">No Records Found...!</td>
        </tr>
		<?
	}
}
// Rupali's Code for other year adm fee payment


// Other Sem My Code backup


//To Control Access Link Based On Session 
$IsSessionActive = CheckSessionForPayment($ADM_MODE,$SnCalForId,$ElgSnNo,$IcrCoId,$StuCgTyp,$IcrCgId,$StuCfLevelId,$ElgEmId);
$ErrMsg="Session has been closed for payment....!";
if ($IsSessionActive=="True") 
{
	$ErrMsg="Your Application Eligibility Is Not Yet Approved By College. You Can Pay Fees After College Approves Your Application..!";

	$IsEligible = CheckEligibilityForPayment($ADM_MODE,$IcrUniId,$IcrStuId,$IcrCoId,$GetBrId,$IcrCgId);

	if ($IsEligible=="True") 
	{
		$ErrMsg="Intake Capacity Full..!";
		// $StuSnNo -- first year session id
		$IsIntakeAvailable = CheckIntakeForPayment($ADM_MODE,$StuSnNo,$IcrFacId,$IcrCoId,$StuCfLevelId,$GetBrId,$ElgEmId,$IcrCgId,$IcrStuId);
		// $IsIntakeAvailable = "True";
		if($IsIntakeAvailable=="True")
		{
			$ErrMsg = 'Payment Link Has Been Closed Till Further Instructions.';

			$ArrOfCollegeStatus = array('1','4');
			// 1:University Department, 4:Affiliated
			// $EmSrNo="3";
			// $EmYrSrNo="2";
			$IsExmLvlSessActive =  CheckExmLevelSessionForPayment($ArrOfCollegeStatus,$EmSrNo,$EmYrSrNo);
			// $IsExmLvlSessActive = "True";
			if($IsExmLvlSessActive == "True")
			{
				$ErrMsg="Fee Scheme Not Defined..!";

				if($GetSchemeId and $StuAppNo!="")
    			{
    				?>
    				<a href="PayAdmFeeOnlineDetails.php?A=<?echo base64_encode($IcrUniId)?>&S=<?echo base64_encode($ElgSnNo)?>&B=<?echo base64_encode($IcrFacId);?>&C=<?echo base64_encode($IcrCoId);?>&D=<?echo base64_encode($GetBrId);?>&E=<?echo base64_encode($ElgEmId);?>&F=<?echo base64_encode($IcrStuId);?>&G=<?echo base64_encode($IcrCgId);?>"><i class="fa fa-eye" style="color:#000;"></i> View Fee Details</a>
	    			<?php
    			}
    			else
    			{
    				echo $ErrMsg;
    				/*alert_fail("stu_home.php",$ErrMsg);
					exit();*/
    			}
    		}
    		else
			{
				echo $ErrMsg;
				/*alert_fail("stu_home.php",$ErrMsg);
				exit();*/
			}
		}
		else
		{
			echo $ErrMsg;
			/*alert_fail("stu_home.php",$ErrMsg);
			exit();*/
		}
	}
	else
	{
		echo $ErrMsg;
		/*alert_fail("stu_home.php",$ErrMsg);
		exit();*/
	}
}
else
{
	echo $ErrMsg;
	/*alert_fail("stu_home.php",$ErrMsg);
	exit();*/
	//Is session active/Not
}

// Other Sem My Code 
?>
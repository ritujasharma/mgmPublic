<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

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
	
	$condition = " and `StuUniqId`='$uniq_id'";
	$BackUrl = "stu_home.php";

	$ImplodeStuRgNo= "'".implode("','",$ArrOfStuRgNo)."'";
	$ImplodeStuEmId= "'".implode("','",$ArrOfStuAcadEmId)."'";
	$LoginCondition = " and RgNo IN ($ImplodeStuRgNo) ";
}
elseif($uniq_id=="")
{	
	//$ImplodeCfFcId=implode(",",$CfFcId);
	$SqlStudDetails1="SELECT * from ".TABLE_TABACAD." WHERE StuAcadCgId='$CgId' and StuId!='' and StuStat='1' and EntryBy = '$login_id'  order by StuAcadEmId";
	
	$ResStudDetails1 = fexecute($SqlStudDetails1);
	while($RowStudDetails1 = farray_fetch($ResStudDetails1))
	{
		$ArrOfStuId[]=$RowStudDetails1['StuId'];
		$ArrOfStuRgNo[]=$RowStudDetails1['StuRgNo'];
		$ArrOfStuAcadCgId[]=$RowStudDetails1['StuAcadCgId'];
		$ArrOfStuAcadEmId[]=$RowStudDetails1['StuAcadEmId'];
	}
	$BackUrl = "univ_home.php";

	$ImplodeStuRgNo= "'".implode("','",$ArrOfStuRgNo)."'";
	$ImplodeStuEmId= "'".implode("','",$ArrOfStuAcadEmId)."'";
	$LoginCondition = " and RgNo IN ($ImplodeStuRgNo) and CgId='$CgId'";
}
//$ImplodeStuId=implode(",",$ArrOfStuId);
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
	                		$SqlStudDetails="SELECT StuUniqId,StuAcadFacId,StuAcadCoId,StuAcadBrId,StuAcadEmId,StuAcadCgId from $TABLE_TABACAD  WHERE StuId ='$SingleStuId' and StuAcadEmId!='' and StuStat='1' and  StuAcadEmId='$SingleEmId' and StuAcadCgId='$SingleCgId' ".$condition;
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
					            $ImplodeStuClgStat = "'".implode("','", $ExplodeStuClgStat)."'";
					            $EmSrNo=GetEmSrNo($StuAcadEmId);
					            $EmYrSrNo = get_val("select EmYrSrNo from Exams where EmId='$StuAcadEmId' and EntryStat='1'","EmYrSrNo");
					            
					            $GetSchemeId=get_val("SELECT FeeSchmId FROM `AdmFeeMaster` WHERE `SnSrNo`>='$SnSrNo' AND `FcId`='$StuAcadFacId' AND `CfCoId`='$StuAcadCoId' AND `CfBrId`='$StuAcadBrId' AND `EmId`='$StuAcadEmId' AND `AdmFeeStat`='1' AND `EntryStat`='1'","FeeSchmId");
		                ?>
			                	<tr>
						    		<td align="center"><?echo $Count?></td>
						    		<td align="center"><?echo $SnName;?></td>
						    		<td align="left"><?echo $CgName;?></td>
						    		<td align="left"><?echo $CoName;?></td>
						    		<td align="left"><?echo $BrName;?></td>
						    		<td align="left"><?echo $EmName;?></td>
						    		<td align="center"><?echo $StuAppNo;?></td>
						    		<?php if($uniq_id==""){?>
						    			<td align="left"><?echo $StuName;?></td>
						    		<?}?>
						    		<td align="center">
						    			<?php

						    			$CutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$StuSnNo' and CoId='$StuAcadCoId' and CTypeId='0' and CfCgId='0' and LevelId='$CfLevelId'  and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");

										///$CutOffDate = date("d-m-Y", strtotime($CutOffDate));

								        //college type level cut off date

								        $ClgTypCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$StuSnNo' and CoId='$StuAcadCoId'  and CTypeId='$StuClgType' and CfCgId='0' and LevelId='$CfLevelId'  and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");
								        if($ClgTypCutOffDate!='')
								        {
								            ///$CutOffDate = date("d-m-Y", strtotime($ClgTypCutOffDate));
                            				$CutOffDate =$ClgTypCutOffDate;
								        }

								        //college level cut off date
								        $ClgCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$StuSnNo' and CoId='$StuAcadCoId'  and CTypeId='$StuClgType' and CfCgId='$StuAcadCgId' and LevelId='$CfLevelId'  and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");
								        if($ClgCutOffDate!='')
								        {
								            ///$CutOffDate = date("d-m-Y", strtotime($ClgCutOffDate));
                            				$CutOffDate = $ClgCutOffDate;
								        }
								        

								        if($CutOffDate!="" and $CurrentDate<=$CutOffDate)
								        {
								        	$IsSessionActive = "True";
								        }
								        else
								        {
								        	$IsSessionActive = "False";
								        }

						    			//To Control Access Link Based On Session 

						    			if($IsSessionActive=="True") //Is session active/Not
						    			{
						    			/*$StuSnNo=CheckSessCal($ADM_MODE,'6');
					                    if ($StuSnNo!="")
					                    {
					                    	$StuMeritAllotment = "";
					                    	if(PARAM_CONFIG_MODE=="HBSU" AND $ADM_MODE=="2")//Merit Admission
											{*/
								    			$MeritList = "2";
								    			$CheckMeritWiseAllotment = get_val("SELECT count(StuId) as StuIdCnt from TempAllotMaster where MeritListNo='$MeritList' and CoId='$StuAcadCoId' and BrId='$StuAcadBrId' and CgId='$StuAcadCgId' and StuId='$SingleStuId'","StuIdCnt");
								    			if ($CheckMeritWiseAllotment>0) 
								    			{
								    				$StuMeritAllotment = "True"; //Student Is Alloted
								    			}
								    			else
								    			{
								    				$StuMeritAllotment = "False";
								    			}
								    		/*}
								    		else
											{
												$StuMeritAllotment = "True"; //Student Is Alloted
											}*/

											$GetAdmModeId = get_val("SELECT StudPrefAdmModeId from PreAdmStudPref where StudPrefSnNo='$StuSnNo' and  StudPrefAdmMode='2' and StudPrefCoId='$StuAcadCoId' and StudPrefBrId='$StuAcadBrId' and StudPrefCgId='$SingleCgId' and StudPreStudId='$SingleStuId' and StudPrefStat='1' limit 1","StudPrefAdmModeId");

							    			$PrefAdmIntake=get_val("SELECT PrefAdmIntake FROM `AdmModePref` where PrefSnNo='$StuSnNo' and PrefAdmMode='2' and PrefAdmModeId='$GetAdmModeId' and PrefAdmFacId='$StuAcadFacId' and PrefAdmCoId='$StuAcadCoId' and PrefAdmBrId='$StuAcadBrId' and PrefAdmCgId='$SingleCgId' and PrefAdmEmSrNo='1' and PrefAdmStat='1' limit 1","PrefAdmIntake");
							    			$CancelAdmStud = "SELECT StudPreStudId from PreAdmStudPref where StudPrefSnNo='$StuSnNo' and  StudPrefAdmMode='2' and StudPrefAdmModeId='$GetAdmModeId' and StudPrefCoId='$StuAcadCoId' and StudPrefBrId='$StuAcadBrId' and StudPrefCgId='$SingleCgId' and StudPrefStat='1' and StuPrefAllotStat='6'";

							    			//$ConfirmAdmStud = "SELECT StudPreStudId from PreAdmStudPref where StudPrefSnNo='$StuSnNo' and  StudPrefAdmMode='2' and StudPrefAdmModeId='$GetAdmModeId' and StudPrefCoId='$StuAcadCoId' and StudPrefBrId='$StuAcadBrId' and StudPrefCgId='$SingleCgId' and StudPrefStat='1' and StuPrefAllotStat='1'";

							    			///$StuPaidCount = get_val("SELECT count(StuId) as PaidCnt from PaymentResponse join StuAdmPaymentDetails on StuId=StuAdmPayStuId and PaymentId=StuAdmPayResId where Module='AF' and EmId='$StuAcadEmId' and PaymentStat='1' and StuAdmPayModule='AF' and StuAdmPayCoId='$StuAcadCoId' and StuAdmPayEmId='$StuAcadEmId' and StuAdmPayCgId='$StuAcadCgId' and StuAdmPaidStat='1' and StuAdmPayStat='1' and StuId NOT IN($CancelAdmStud)","PaidCnt");

							    			$NotSameCoCgIdStud = "SELECT StudPreStudId from PreAdmStudPref where StudPrefSnNo='$StuSnNo' and  StudPrefAdmMode='2' and StudPrefAdmModeId='$GetAdmModeId' and StudPrefCoId!='$StuAcadCoId' and StudPrefBrId!='$StuAcadBrId' and StudPrefCgId!='$SingleCgId' and StudPrefStat='1' and StuPrefAllotStat='1'";

							    			$NotSameCgIdStud = "SELECT StudPreStudId from PreAdmStudPref where StudPrefSnNo='$StuSnNo' and  StudPrefAdmMode='2' and StudPrefAdmModeId='$GetAdmModeId' and StudPrefCoId='$StuAcadCoId' and StudPrefBrId='$StuAcadBrId' and StudPrefCgId!='$SingleCgId' and StudPrefStat='1' and StuPrefAllotStat='1'";

							    			$StuPaidCount = get_val("SELECT count(StuId) as PaidCnt from PaymentResponse join StuAdmPaymentDetails on StuId=StuAdmPayStuId and PaymentId=StuAdmPayResId where Module='AF' and EmId='$StuAcadEmId' and PaymentStat='1' and StuAdmPayModule='AF' and StuAdmPayCoId='$StuAcadCoId' and StuAdmPayEmId='$StuAcadEmId' and StuAdmPayCgId='$StuAcadCgId' and StuAdmPaidStat='1' and StuAdmPayStat='1' and StuId NOT IN($CancelAdmStud)and StuId NOT IN($NotSameCoCgIdStud)and StuId NOT IN($NotSameCgIdStud)","PaidCnt");

							    			$ShowMenu ="";
											if(PARAM_CONFIG_MODE=="BATU")
											{
												$WrkFlwId='2';//Workflow Id Of Post Admission Approval
												$UsrRoleId='R1';//College Login Role
												$UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
												$WrkFlwOrderid=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwRole='$UsrRoleAutoId' limit 1","WrkFlwOrder");
												///$NextWrkFlwOrderid = $WrkFlwOrderid + 1;

												$SqlNextWrkFlwPId = "select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwOrder > '$WrkFlwOrderid'";
												$ResNextWrkFlwPId=$conn->query($SqlNextWrkFlwPId);
												while($GetNextWrkFlwPId=mysqli_fetch_array($ResNextWrkFlwPId))
												{
													$ArrNextWrkFlwPId[] = $GetNextWrkFlwPId['WrkFlwPId'];
												}

												$StuEntryStat = get_val("select EntryStat from TabStuPersonal where StuUniqId ='$StuUniqId' limit 1","EntryStat");

												if(in_array($StuEntryStat, $ArrNextWrkFlwPId) OR $StuEntryStat=="A")
												{
													$ShowMenu = "True";
												}
												else
												{
													$ShowMenu = "False";
													$ErrMsg = 'Your Application Eligibility Is Not Yet Approved By College. You Can Pay Fees After College Approves Your Application..!';
												}
											}
											else
											{
												$ShowMenu = "True";
											}
											
											// If we check for EmSrno=3 and EmYrSrno=2 clgstatus=1 or 4 then we set $ShowMenu=false
											$IsUnivDept = in_array("1", $ExplodeStuClgStat);
											$IsAffilate = in_array("4", $ExplodeStuClgStat);

											if($EmSrNo=="3" and $EmYrSrNo=="2" and ($IsUnivDept or $IsAffilate))
											{
												$ShowMenu = "False";
												$ErrMsg = 'Payment Link Has Been Closed Till Further Instructions.';
											}
											// checkExamPaymentLink - For eg close link for 2nd year
											// global $ExplodeStuClgStat;   
											// $ErrMsg="Session is closed";
											// If (IsSessionActive)
											// $ErrMsg=Eligibility not satisfied";
											/* if($PrefAdmIntake > $StuPaidCount)
								    		{*/      //ErrMsg="Intake capacity exhausted";
									    			//if ($StuMeritAllotment=="True") 
									    			{   //ErrMsg="Fee Schema Not defined";
									    				if($GetSchemeId and $StuAppNo!="" and $ShowMenu=="True")
										    			{
										    				?>
											    			<a href="PayAdmFeeOnlineDetails.php?A=<?echo base64_encode($StuUniqId)?>&B=<?echo base64_encode($StuAcadFacId);?>&C=<?echo base64_encode($StuAcadCoId);?>&D=<?echo base64_encode($StuAcadBrId);?>&E=<?echo base64_encode($StuAcadEmId);?>&F=<?echo base64_encode($SingleStuId);?>&G=<?echo base64_encode($StuAcadCgId);?>&XYZ=<?php echo base64_encode('LAT')?>"><i class="fa fa-eye" style="color:#000;"></i> View Fee Details</a>
											    			<?
										    			}
										    			else
										    			{
										    				/*echo"-";
										    				alert_fail("stu_home.php",$ErrMsg);
															exit();*/
										    			}
									    			}
									    			// else
									    			// {
									    			// 	echo"-";
									    			// }
								    		/*}
								    		else
								    		{
								    			echo "<span style='color:red';>Course Intake Full</span>";
								    		}*/	
									    /*}
					                    else
					                    {
					                        echo "Payment Date Closed.";
					                    }*/
					                    }
					                    else
					                 	{
											alert_fail("stu_home.php",'Session has been closed for payment....!');
											exit();
										}//Is session active/Not
						    			?>
						    		</td>
						    	</tr>
						<?
	                		}

	                	}

	                	// Other semester records from ctadmsn table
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

				            $GetSchemeId=get_val("SELECT FeeSchmId FROM `AdmFeeMaster` WHERE `SnSrNo`>='$SnSrNo'  AND `CfCoId`='$StuAcadCoId' AND `CfBrId`='$StuAcadBrId' AND `EmId`='$StuAcadEmId' AND `AdmFeeStat`='1' AND `EntryStat`='1'","FeeSchmId");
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
					    			$CutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$StuSnNo' and CoId='$StuAcadCoId' and CTypeId='0' and CfCgId='0' and LevelId='$CfLevelId'  and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");

									///$CutOffDate = date("d-m-Y", strtotime($CutOffDate));

							        //college type level cut off date

							        $ClgTypCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$StuSnNo' and CoId='$StuAcadCoId'  and CTypeId='$StuClgType' and CfCgId='0' and LevelId='$CfLevelId'  and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");
							        if($ClgTypCutOffDate!='')
							        {
							            ///$CutOffDate = date("d-m-Y", strtotime($ClgTypCutOffDate));
                        				$CutOffDate =$ClgTypCutOffDate;
							        }

							        //college level cut off date
							        $ClgCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$StuSnNo' and CoId='$StuAcadCoId'  and CTypeId='$StuClgType' and CfCgId='$StuAcadCgId' and LevelId='$CfLevelId'  and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");
							        if($ClgCutOffDate!='')
							        {
							            ///$CutOffDate = date("d-m-Y", strtotime($ClgCutOffDate));
                        				$CutOffDate = $ClgCutOffDate;
							        }
							        

							        if($CutOffDate!="" and $CurrentDate<=$CutOffDate)
							        {
							        	$IsSessionActive = "True";
							        }
							        else
							        {
							        	$IsSessionActive = "False";
							        }

							        if ($IsSessionActive=="True") 
							        {
							        	$ShowMenu ="";
										if(PARAM_CONFIG_MODE=="BATU")
										{
											$WrkFlwId='2';//Workflow Id Of Post Admission Approval
											$UsrRoleId='R1';//College Login Role
											$UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");
											$WrkFlwOrderid=get_val("select WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwRole='$UsrRoleAutoId' limit 1","WrkFlwOrder");
											///$NextWrkFlwOrderid = $WrkFlwOrderid + 1;

											$SqlNextWrkFlwPId = "select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='$WrkFlwId' and WrkFlwOrder > '$WrkFlwOrderid'";
											$ResNextWrkFlwPId=$conn->query($SqlNextWrkFlwPId);
											while($GetNextWrkFlwPId=mysqli_fetch_array($ResNextWrkFlwPId))
											{
												$ArrNextWrkFlwPId[] = $GetNextWrkFlwPId['WrkFlwPId'];
											}

											$StuEntryStat = get_val("select EntryStat from TabStuPersonal where StuUniqId ='$StuUniqId' limit 1","EntryStat");

											if(in_array($StuEntryStat, $ArrNextWrkFlwPId) OR $StuEntryStat=="A")
											{
												$ShowMenu = "True";
											}
											else
											{
												$ShowMenu = "False";
											}
										}
										else
										{
											$ShowMenu = "True";
										}
						    			if($GetSchemeId and $StuAppNo!="" and $ShowMenu=="True")
						    			{
						    				?>
							    			<!-- <a href="PayAdmFeeOnlineDetails.php?A=<?echo base64_encode($StuUniqId)?>&B=<?echo base64_encode($StuAcadFacId);?>&C=<?echo base64_encode($StuAcadCoId);?>&D=<?echo base64_encode($StuAcadBrId);?>&E=<?echo base64_encode($StuAcadEmId);?>&F=<?echo base64_encode($SingleStuId);?>&G=<?echo base64_encode($StuAcadCgId);?>"><i class="fa fa-eye" style="color:#000;"></i> View Fee Details</a> -->

							    			<a href="PayAdmFeeOnlineDetails.php?E=<?echo base64_encode($StuAcadEmId);?>&F=<?echo base64_encode($SingleStuId);?>"><i class="fa fa-eye" style="color:#000;"></i> View Fee Details</a>
							    			<?
						    			}
						    			else
						    			{
						    				echo"-";
						    				alert_fail("stu_home.php",'Your Application Eligibility Is Not Yet Approved By College. You Can Pay Fees After College Approves Your Application..!!');
											exit();
						    			}
							        }
					    			else
				                    {
										alert_fail("stu_home.php",'Session has been closed for payment....!');
										exit();
									}//Is session active/Not
					    			?>
					    		</td>
					    	</tr>
			           	<?php
                		}
	            		// Other semester records from ctadmsn table
			            	
			            if ($Count=0)
	                		{
	                	?>
	                			<tr>
				                    <td style="text-align:center;color:red" colspan="4">No Records Found...!</td>
				                </tr>
	                	<?
	                		}
	                	?>
                		</tbody>
						</table>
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
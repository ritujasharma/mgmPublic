<?php
ini_set('display_errors', '1');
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
						    		<?php if($uniq_id==""){?>
						    			<td align="left"><?echo $StuName;?></td>
						    		<?}?>
						    		<td align="center">
						    			<?php
						    			if ($ADM_MODE=="1")//direct mode 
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
						    			
						    			if($IsSessionActive=="True") //Is session active/Not
						    			{
						    				$ErrMsg="Your Application Eligibility Is Not Yet Approved By College. You Can Pay Fees After College Approves Your Application..!";

						    				$IsEligible = CheckEligibilityForPayment($ADM_MODE,$StuUniqId,$SingleStuId,$StuAcadCoId,$StuAcadBrId,$StuAcadCgId);
						    			
						    				if ($IsEligible=="True") 
						    				{
						    					$ErrMsg="Intake Capacity Full..!";

						    					$IsIntakeAvailable = CheckIntakeForPayment($ADM_MODE,$StuSnNo,$StuAcadFacId,$StuAcadCoId,$CfLevelId,$StuAcadBrId,$StuAcadEmId,$StuAcadCgId,$StuId);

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

													if($IsExmLvlSessActive == "True")
													{
														$ErrMsg="Fee Scheme Not Defined..!";

														if($GetSchemeId and $StuAppNo!="")
										    			{
										    				?>
											    			<a href="PayAdmFeeOnlineDetails.php?A=<?echo base64_encode($StuUniqId)?>&B=<?echo base64_encode($StuAcadFacId);?>&C=<?echo base64_encode($StuAcadCoId);?>&D=<?echo base64_encode($StuAcadBrId);?>&E=<?echo base64_encode($StuAcadEmId);?>&F=<?echo base64_encode($SingleStuId);?>&G=<?echo base64_encode($StuAcadCgId);?>&XYZ=<?php echo base64_encode('LAT')?>"><i class="fa fa-eye" style="color:#000;"></i> View Fee Details</a>
											    			<?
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
										}//Is session active/Not
						    			?>
						    		</td>
						    	</tr>
						<?
	                		}

	                	}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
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

					        $GetSchemeId=get_val("SELECT FeeSchmId FROM `AdmFeeMaster` WHERE `SnSrNo`>='$SnSrNo'  AND `CfCoId`='$StuAcadCoId' AND `CfBrId`='$StuAcadBrId' AND `EmId`='$StuAcadEmId' AND `AdmFeeStat`='1' AND `EntryStat`='1'  $ClgStatCondi","FeeSchmId");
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
					    			$ADM_MODE = 0;
					    			$IsSessionActive = CheckSessionForPayment($ADM_MODE,0,$StuSnNo,$StuAcadCoId,$StuClgType,$StuAcadCgId,$CfLevelId,$StuAcadEmId);

					    			//To Control Access Link Based On Session 
						    		$ErrMsg="Session has been closed for payment....!";

							        if ($IsSessionActive=="True") 
							        {
							        	$ErrMsg="Your Application Eligibility Is Not Yet Approved By College. You Can Pay Fees After College Approves Your Application..!";

						    			$IsEligible = CheckEligibilityForPayment($ADM_MODE,$StuUniqId,$SingleStuId,$StuAcadCoId,$StuAcadBrId,$StuAcadCgId);

						    			if ($IsEligible=="True") 
						    			{
						    				$ErrMsg="Intake Capacity Full..!";

					    					$IsIntakeAvailable = CheckIntakeForPayment($ADM_MODE,$StuSnNo,$StuAcadFacId,$StuAcadCoId,$CfLevelId,$StuAcadBrId,$StuAcadEmId,$StuAcadCgId,$StuId);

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
	            		// Other semester records from ctadmsn table
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	                		            	
			            if ($Count==0)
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
						<!--// Branch Change Students records from CorrectionRequest table-->
						<table id="myTable" class="table table-hover">
					    <thead>
					    	<tr>
					    		<th style="text-align:center">Branch Change</th>
					    	</tr>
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
		                	$ApprvCondition = " and ApproveStat IN ('IA','A','7','8','9')";	
		                	foreach ($ArrOfStuId as $key => $EachStuId) 
	                		{
	                			$ADM_MODE = get_val("SELECT StuAdmMode from TabStuPersonal where StuId='$EachStuId' and StuUniqId='$uniq_id' limit 1","StuAdmMode");
			                	$SqlStudReqDetails="SELECT * FROM `CorrectionRequest` where StuId ='$EachStuId'".$ApprvCondition ;
		                		$ResStudReqDetails = fexecute($SqlStudReqDetails);
		                		$GetStudReqDetails = farray_fetch($ResStudReqDetails);
		                		$NoOfStudReqDetails = mysqli_num_rows($ResStudReqDetails);
		                		$ReqCount=0;
		                		
		                		if($NoOfStudReqDetails>0)
		                		{

			                		extract($GetStudReqDetails);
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
	                			?>
	                			<tr>
						    		<td align="center"><?echo $ReqCount++;?></td>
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
					    				$IsSessionActive = CheckSessionForPayment($ADM_MODE,$SnCalForId,$StuReqSnSrNo,$EsCoId,$StuReqClgType,$StuReqCgId,$StuReqCfLevelId,$StuReqEmId);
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
									    			if($GetReqSchemeId and $StuAppNo!="")
									    			{
									    				?>
									    				<a href="PayAdmFeeOnlineDetails.php?E=<?echo base64_encode($StuReqEmId);?>&F=<?echo base64_encode($EachStuId);?>&XYZ=<?php echo base64_encode('BR_CHNG');?>"><i class="fa fa-eye" style="color:#000;"></i> View Fee Details</a>
										    			<?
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
										}//Is session active/Not
						    			?>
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
						<!--// Branch Change Students records from CorrectionRequest table-->		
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
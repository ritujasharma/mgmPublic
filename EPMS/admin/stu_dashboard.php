<style>
	h4{
		font-size: 16px;
		margin-bottom: 10px;
		margin-top: 0px;
	}
	<?php
	if (PARAM_CONFIG_MODE == 'SSUHS') 
	{
		?>
		.HideTabStatus
		{
			display:none;
		}
		<?php
	}
	?>
</style>
<?
$StuUniqId=$uniq_id=$_SESSION['uniq_id'];

$sel_session=get_val("SELECT SnNo FROM `Sessions` WHERE `SnStatus`='O'","SnNo");

// $sel_session = '2';

$SqlTabStuPersonal="select StuId,EntryStat from TabStuPersonal where StuUniqId='$StuUniqId' and StuStat='1' ";
$ResSqlTabStuPersonal=fexecute($SqlTabStuPersonal);
$CountOfForm=mysqli_num_rows($ResSqlTabStuPersonal);
$DataResSqlTabStuPersonal=farray_fetch($ResSqlTabStuPersonal);
$PercStuId=$DataResSqlTabStuPersonal['StuId'];
$EntryStat=$DataResSqlTabStuPersonal['EntryStat']; 

$SqlStudInfo="select StuId, StuRgNo, StuAdmDate, StuAppNo from TabStuPersonal where StuUniqId='$StuUniqId' and StuStat='1' order by StuId";
$ResStudInfo=fexecute($SqlStudInfo);
 
?>
<div class="col-sm-12">
<?php
	if(PRN_DUAL_FORM!='3')
	{ 
		?>
		<input type="button" name="BtnDualApp" id="BtnDualApp" value="Apply For Dual Admission" class="btn btn-primary" onclick="window.location.href='TabStudRegForm.php?DPA=<? echo base64_encode("DUALFORM");?>'">
		<a href="stu_dashboardPdf.php" target="_blank"><input type="button" name="PdfBtn" id="PdfBtn" value="Download Application" class="btn btn-primary"></a>
		<? 
	}
	$StuId=get_val("SELECT StuId FROM `TabStuPersonal` WHERE `StuUniqId`='$StuUniqId' limit 1","StuId");
	$ChkReceipt = get_val("select PaymentId from PaymentResponse where SnNo='$sel_session' and Module='AF' and PaymentStat='1' and StuId='$StuId'","PaymentId");
	if ($ChkReceipt != '') {
		?>
		<!-- <a href="stu_FeeRecieptPdf.php" target="_blank">
		<input type="button" name="PdfBtn2" id="PdfBtn2" value="Fee Receipt" class="btn btn-primary">
		</a> -->
		<a href="PayAdmFeeOnline.php" id="PdfBtn2" class="btn btn-primary" style="border-radius:0px;">Fees Receipt</a>
		<?
	}
?>
</div>
<br><br>
<div class="col-sm-12" style="margin-bottom: 50;">
	<?
		while($GetStudInfo=farray_fetch($ResStudInfo))
		{
			extract($GetStudInfo);
			$SqlStudAcad="select StuAcadCoId, StuAcadBrId, StuAcadCgId from TabStuAcademic as a where StuId='$StuId' and StuStat='1'";
			$ResStudAcad=fexecute($SqlStudAcad);
			$GetStudAcad=farray_fetch($ResStudAcad);
			extract($GetStudAcad);
			$CoName = GetMasterName('Courses',$StuAcadCoId);
			$ClgName = GetMasterName('Colleges',$StuAcadCgId);
			$BranchName = GetMasterName('branch',$StuAcadBrId);
			//$GetFormNo=get_val("select StuAppNo from TabStuPersonal where StuId='$StuId' limit 1","StuAppNo");

			$StuAdmDate = date("d-m-Y", strtotime($StuAdmDate));
			if($CoName==''){ $CoName='NA'; }
			if($ClgName==''){ $ClgName='NA'; }
			
			$TabStuProfilePic=get_val("select StuProfFile from TabStuProfSign where StuId='$StuId' and StuStat='1' ","StuProfFile");
			
			//
			$PersonalCont=get_val("select count(StuId) as PCount from TabStuPersonal where StuId='$StuId' and StuStat='1' ","PCount");
			if ($PersonalCont > 0) 
			{
				$CheckIcon='<i class="fa fa-check" aria-hidden="true"></i>';
				$Color="text-align: center;color: green;font-size: 15px;";
			}
			elseif ($PersonalCont == 0) 
			{
				$CheckIcon='<i class="fa fa-close" aria-hidden="true"></i>';
				$Color="text-align: center;color: red;font-size: 15px;";
			}
			$StuAddressCont=get_val("select count(StuId) as ACount from TabStuAddress where StuId='$StuId' and StuStat='1' ","ACount");
			if ($StuAddressCont > 0) 
			{
				$AddCheckIcon='<i class="fa fa-check" aria-hidden="true"></i>';
				$AColor="text-align: center;color: green;font-size: 15px;";
			}
			elseif ($StuAddressCont == 0) 
			{
				$AddCheckIcon='<i class="fa fa-close" aria-hidden="true"></i>';
				$AColor="text-align: center;color: red;font-size: 15px;";
			}
			$TabStuAcademicCont=get_val("select count(StuId) as AcCount from TabStuAcademic where StuId='$StuId' and StuStat='1' ","AcCount");
			if ($TabStuAcademicCont > 0) 
			{
				$AcadmicCheckIcon='<i class="fa fa-check" aria-hidden="true"></i>';
				$AcadColor="text-align: center;color: green;font-size: 15px;";
			}
			elseif ($TabStuAcademicCont == 0) 
			{
				$AcadmicCheckIcon='<i class="fa fa-close" aria-hidden="true"></i>';
				$AcadColor="text-align: center;color: red;font-size: 15px;";
			}
			$TabStuReservationCont=get_val("select count(StuId) as ResCount from TabStuReservation where StuId='$StuId' and StuStat='1' ","ResCount");
			if ($TabStuReservationCont > 0) 
			{
				$ReserCheckIcon='<i class="fa fa-check" aria-hidden="true"></i>';
				$ReserColor="text-align: center;color: green;font-size: 15px;";
			}
			elseif ($TabStuReservationCont == 0) 
			{
				$ReserCheckIcon='<i class="fa fa-close" aria-hidden="true"></i>';
				$ReserColor="text-align: center;color: red;font-size: 15px;";
			}
			$TabStuExtraInfoCont=get_val("select count(StuId) as ExtCount from TabStuExtraInfo where StuId='$StuId' and StuStat='1' ","ExtCount");
			if ($TabStuExtraInfoCont > 0) 
			{
				$ExtraCheckIcon='<i class="fa fa-check" aria-hidden="true"></i>';
				$ExtraColor="text-align: center;color: green;font-size: 15px;";
			}
			elseif ($TabStuExtraInfoCont == 0) 
			{
				$ExtraCheckIcon='<i class="fa fa-close" aria-hidden="true"></i>';
				$ExtraColor="text-align: center;color: red;font-size: 15px;";
			}
			$TabStuProfSignCont=get_val("select count(StuId) as ProfCount from TabStuProfSign where StuId='$StuId' and StuStat='1' ","ProfCount");
			if ($TabStuProfSignCont > 0) 
			{
				$ProfCheckIcon='<i class="fa fa-check" aria-hidden="true"></i>';
				$ProfColor="text-align: center;color: green;font-size: 15px;";
			}
			elseif ($TabStuProfSignCont == 0) 
			{
				$ProfCheckIcon='<i class="fa fa-close" aria-hidden="true"></i>';
				$ProfColor="text-align: center;color: red;font-size: 15px;";
			}
			$TabStuDocumentCont=get_val("select count(StuId) as DocCount from TabStuDocument where StuId='$StuId' and StuStat='1' ","DocCount");
			if ($TabStuDocumentCont > 0) 
			{
				$DocCheckIcon='<i class="fa fa-check" aria-hidden="true"></i>';
				$DocColor="text-align: center;color: green;font-size: 15px;";
			}
			elseif ($TabStuDocumentCont == 0) 
			{
				$DocCheckIcon='<i class="fa fa-close" aria-hidden="true"></i>';
				$DocColor="text-align: center;color: red;font-size: 15px;";
			}
			$TabStuQualificationCont=get_val("select count(StuId) as QaulCount from TabStuQualification where StuId='$StuId' and StuStat='1' ","QaulCount");
			if ($TabStuQualificationCont > 0) 
			{
				$QaulCheckIcon='<i class="fa fa-check" aria-hidden="true"></i>';
				$QualColor="text-align: center;color: green;font-size: 15px;";
			}
			elseif ($TabStuQualificationCont == 0) 
			{
				$QaulCheckIcon='<i class="fa fa-close" aria-hidden="true"></i>';
				$QualColor="text-align: center;color: red;font-size: 15px;";
			}

		?>
			<div class="col-sm-12" style="margin-bottom: 20px; box-shadow: 0 3px 6px rgba(0,0,0,0.16), 0 3px 6px rgba(0,0,0,0.23); padding: 10px;">
				<div style="">
				<div class="col-sm-2">
					<center>
						<? if($TabStuProfilePic==''){?>
							<img src="../images/noimage.jpg" width="100" height='100'>
						<? } else{ ?> 
							<img src="../uploads/<?= $StuUniqId.'/'.$TabStuProfilePic;?>" width="100" height='100'>
						<?} ?><br><br>
						<a href='TabStudRegForm.php?DD=<? echo base64_encode($StuId);?>' style="color: blue; font-size: 17px;">Fill Form</a>
					</center>
					<br>
				</div>
				<div class="col-sm-10" style="padding: 0px; margin-bottom: 10px;">
					<div class="col-sm-12" style="padding: 0px;">
						<h4>College Name: <b><?= $ClgName; ?></b></h4>
					</div>
					<div class="col-sm-12" style="padding: 0px;">
						<h4>Course Name: <b><?= $CoName; ?></b></h4>
					</div>
					<div class="col-sm-12" style="padding: 0px;">
						<h4>Branch Name: <b><?= $BranchName; ?></b></h4>
					</div>
					<div class="col-sm-4" style="padding: 0px;">
						<h4>Form No.: <b><?= $StuAppNo; ?></b></h4>
					</div>
					<div class="col-sm-4">
						<h4>PR No.: <b><?= $StuRgNo; ?></b></h4>
					</div>
					<div class="col-sm-4">
						<h4>Application Date: <b><?= $StuAdmDate; ?></b></h4>
					</div>
					<!-- Mamta 17/6/20 -->
					<div class="col-sm-12" style="padding: 0px;">
						<h4>Enrollement Form: 
							&nbsp;&nbsp;
						<?php 

						if (PARAM_CONFIG_MODE == "GU") 
                        { ?>
                           <a style="text-decoration:none;" href="gondwanaUnivForm.php?A=<? echo base64_encode($StuUniqId); ?>&DD=<? echo base64_encode($StuId);?>" id="RegFormHTML" target="_blank">
                            	<i class="fa fa-eye" aria-hidden="true" 
                            	 style="color:green;font-size:18px;"></i>
                            </a>|
                            <a style="color:green; text-decoration:none;" href="gondwanaUnivPdf.php?A=<? echo base64_encode($StuUniqId); ?>&DD=<? echo base64_encode($StuId);?>" 
                             id="RegFormPdf" target="_blank">
                             <i class="fa fa-file-pdf-o" aria-hidden="true" 
                             style="color:red;font-size:18px;"></i>
                         	</a>
                            <? 
                        }
                        else
                        { 
							?>
                            <!-- <a style="color:green; text-decoration:none;" 
                             href="RegFormHTML.php?A=<? //echo base64_encode($StuUniqId); ?>&DD=<? //echo base64_encode($StuId);?>" id="RegFormHTML" target="_blank">
                               <i class="fa fa-eye" aria-hidden="true" 
                            	 style="color:green;font-size:18px;"></i>
                            </a> -->
                            <a style="color:green; text-decoration:none;" 
                             href="TabStudRegFormPdf.php?A=<? echo base64_encode($StuUniqId); ?>&DD=<? echo base64_encode($StuId);?>&PrintMode=html" id="RegFormHTML" target="_blank">
                               <i class="fa fa-eye" aria-hidden="true" 
                            	 style="color:green;font-size:18px;"></i>
                            </a>
							|
                            <a style="color:green; text-decoration:none;" href="TabStudRegFormPdf.php?A=<? echo base64_encode($StuUniqId); ?>&DD=<? echo base64_encode($StuId);?>" id="RegFormPdf" 
                            	target="_blank">
                            	<i class="fa fa-file-pdf-o" aria-hidden="true" 
                             style="color:red;font-size:18px;"></i>
                         	</a>
                            <? 
                        } 
						?>
						</h4>
					</div>
					<!-- Mamta 17/6/20 -->

					
				<br><h4><b><u>Profile Status: </u></b></h4>
				<div class="row">
					<div class="col-sm-2" style="border-right: 1px solid gray; padding-left: 0px;">
						<span>Personal Details</span>
						<span style="float: right;<? echo $Color; ?>"><?= $CheckIcon; ?></span>
					</div>
					<div class="col-sm-2" style="border-right: 1px solid gray;">
						<span>Contact Details</span>
						<span style="float: right;<? echo $AColor; ?>"><?= $AddCheckIcon; ?></span>
					</div>
					<div class="col-sm-2 HideTabStatus" style="border-right: 1px solid gray;">
						<span>Reservation Details</span>
						<span style="float: right;<? echo $ReserColor; ?>"><?= $ReserCheckIcon; ?></span>
					</div>
					<div class="col-sm-2" style="border-right: 1px solid gray;">
						<span>Qualification Details</span>
						<span style="float: right;<? echo $QualColor; ?>"><?= $QaulCheckIcon; ?></span>
					</div>
					<div class="col-sm-2 HideTabStatus" style="border-right: 1px solid gray;">
						<span>Additional Details</span>
						<span style="float: right;<? echo $ExtraColor; ?>"><?= $ExtraCheckIcon; ?></span>
					</div>
					<div style="clear: both;"></div>
					<div class="col-sm-2" style="border-right: 1px solid gray; margin-top: 5px; padding-left: 0px; ">
						<span>Photo & Signature</span>
						<span style="float: right;<? echo $ProfColor; ?>"><?= $ProfCheckIcon; ?></span>
					</div>
					<div class="col-sm-2" style="border-right: 1px solid gray; margin-top: 5px;  ">
						<span>Admission Details</span>
						<span style="float: right;<? echo $AcadColor; ?>"><?= $AcadmicCheckIcon; ?></span>
					</div>
					<div class="col-sm-2 HideTabStatus" style="border-right: 1px solid gray; margin-top: 5px;  ">
						<span>Document Upload</span>
						<span style="float: right;<? echo $DocColor; ?>"><?= $DocCheckIcon; ?></span>
					</div>
				</div>
				</div>
				</div>
			</div>
		<?
		}
		?>
</div>


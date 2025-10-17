<style type="text/css">
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 500%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style><?
require_once("../shared/shared_files.php");
require_once("app_post.php");

$CommonLevelId=array("3","4","8","2","5");
$PGLevelId=array("3","4","8","5");

$cid=$_SESSION['cid'];
$CgCode=$_SESSION['CgCode'];
$CgId=$_SESSION['CgId'];
$CgName=$_SESSION['CgName'];
$stu_login=$_SESSION['sroleid'];
$col_login=$_SESSION['croleid'];
$fact_login=$_SESSION['froleid']; /*Faculty incharge*/
$scrut_login=$_SESSION['scroleid']; /*Scrutinizer of university*/
$hod_login=$_SESSION['hroleid']; /*Hod of university*/
$FcId=$_SESSION['CfFcId']; /* To know faculty of the college */

$login_id=$_SESSION['login_id'];
if(empty($FcId))
{
 	$FcId = $_REQUEST['faculty'];
}
$sid=$_SESSION['FormNo']; /*for student session use*/
$uniq=get_val("select uniq_id from " . TABLE_ICRREGN . " where FormNo='$sid' limit 1","uniq_id");
$CCoCode=get_val("Select CoCode from " . TABLE_COURSES . " where CfCoId='$CoId' ","CoCode");

$m_doc=$_POST['doc'];
$old_doc=$_POST['old_doc'];
$doc_rmk=$_POST['upload_doc'];
$DocId=$_POST['DocId'];
$FormNo=$_POST['fno']; //Form number of student for admin use
$sel_faculty = $_REQUEST['sel_faculty'];
$m_sel_course = $_REQUEST['sel_course'];
$m_provi_rem = $_REQUEST['provi_rem'];
$mode = $_REQUEST['mode'];
$CfCgType=$_POST['clg_type'];
extract($_POST);
$Addr1 = mysqli_real_escape_string($conn, $Addr1);
$UnivName = mysqli_real_escape_string($conn, $UnivName);


$stu_fname=strtoupper($stu_fname);
$stu_mname=strtoupper($stu_mname);
$stu_mothname=strtoupper($stu_mothname);
$stu_lname=strtoupper($stu_lname);
$FullName=strtoupper($FullName);
date_default_timezone_set('Asia/Kolkata');
$end_time=date('Y-m-d');
$date=date('Y-m-d h:i:s');
$SnSrNo=GetSnSrNo($sel_session);
$SpclReservation="|".implode('|', $SpclRes)."|";
$HidDegFromMuhs='';
if(empty($DegFromMuhs))
{
	$HidDegFromMuhs=$_REQUEST['HidDegFromMuhs'];
	$DegFromMuhs=$HidDegFromMuhs;
}

$branch_name=get_val("select branch_code from ". TABLE_BRANCH ." where CfBrId='$Branch' and CfCoId='$CoId' and EntryStat='1' limit 1","branch_code");
if($sel_nationality=='IN'){ $sel_cntry='101';}
if($sel_domi=='MS'){ $sel_state='21';}

$PostValues=array($sel_session,$SnSrNo,'','','',$CCoCode,$branch_name,'',$stu_fname,$stu_mname,$stu_mothname,$sel_gender,$stu_dob,$sel_stu_cate,$sel_nationality,$sel_cntry,'',$Addr1,'','','','','','','','','',$EmId,'','','','','','','',$adhaar,$sel_ph,'','','','','','','','',$last_updated,$voter,$sel_quota,$sel_domi,$sel_state,$admi_date,$sel_admi_cat,$cet_type,$cet_mark,$cet_per,$stu_lname,$txt_fname_mar,$txt_mname_mar,$txt_lname_mar,$txt_mothname_mar,$urdu_mk,$engl_mk,$phy_mark,$chem_mark,$bio_mark,$mark_pcb,$reg_elg_fee,$FcId,$CoId,'','','','',$SpclReservation,$txt_oth_res,$sel_org_donate,$txt_board,$sel_caste_cert,$sel_caste_val,$sel_creamy,$oth_details,'',$CourseJoining,$BirthPlace,$Councildate,$Councildate,$passing_month,$InServiceQuoto,$BondedStud,$BondedDate,$sel_stu_subcate,$InServiceTy,$sel_creamyDte,$ISNRI,$FullName);

function randomPassword(){
	$alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
	$pass = array();
	$alphaLength = strlen($alphabet) - 1;
	for ($i = 0; $i < 6; $i++) {
		$n = rand(0, $alphaLength);
		$pass[] = $alphabet[$n];
	}
	return implode($pass);
}
function randomOtp(){
    $number = '1234567890';
    $otp = array(); //remember to declare $pass as an array
    $alphaLength = strlen($number) - 1; //put the length -1 in cache
    for ($i = 0; $i < 6; $i++) {
        $n = rand(0, $alphaLength);
        $otp[] = $number[$n];
    }
    return implode($otp); //turn the array into a string
}

if($_REQUEST['spcl_value']=='ISNRI')
{
	if($sel_quota=='4')
	{
		$disabled=""; 
		?>
		<script type="text/javascript">
			$(document).ready(function()
			{
				$("#sel_nationality").val('');
				$('#sel_domi').attr('disabled',false);
				$("#sel_domi").val('');
				$('#sel_state').attr('disabled',false);
				$('#sel_cntry').attr('disabled',false);
				$("#sel_state").val('');
				$("#sel_cntry").val('');
			});
		</script><?
	}
	elseif($sel_quota!='4')
	{
		$disabled="disabled";
		if($sel_nationality=='O')
		{?>
			<script type="text/javascript">
				$(document).ready(function()
				{
					$("#sel_nationality").val('');
					$('#sel_domi').attr('disabled',false);
					$("#sel_domi").val('');
					$('#sel_state').attr('disabled',false);
					$('#sel_cntry').attr('disabled',false);
					$("#sel_state").val('');
					$("#sel_cntry").val('');
				});
			</script><?

		}
		if(empty($sel_domi))
		{?>
			<script type="text/javascript">
				$(document).ready(function()
				{
					$('#sel_domi').attr('disabled',false);
					$("#sel_domi").val('');
					$('#sel_state').attr('disabled',false);
					$("#sel_state").val('');
				});
			</script><?
		}
	}
	else{
		$disabled="disabled";
	}
	select_yesno('Is-NRI<font color="red">*</font>','ISNRI','IsNRI',$disabled,"ajax_combo3('stud_reg_formAjax.php','#stu_app','#Response','$disabled','.body_overlay','ISNRIValidation');");

}
elseif($_REQUEST['spcl_value']=='ISNRIValidation')
{
	
	if($ISNRI=='1' and $sel_quota=='4')
	{?>
		<script type="text/javascript">
			$(document).ready(function()
			{
				$("#sel_nationality").val('O');
				$('#sel_domi').attr('disabled',true);
				$("#sel_domi").val('');
				$('#sel_state').attr('disabled',true);
				$('#sel_cntry').attr('disabled',false);
				$("#sel_state").val('');
				$("#sel_cntry").val('');
			});
		</script><?
	}
	else
	{?>
		<script type="text/javascript">
			$(document).ready(function()
			{
				$("#sel_nationality").val('');
				$('#sel_domi').attr('disabled',false);
				$("#sel_domi").val('');
				$('#sel_state').attr('disabled',false);
				$('#sel_cntry').attr('disabled',false);
				$("#sel_state").val('');
				$("#sel_cntry").val('');
			});
		</script><?

	}

}
elseif($_REQUEST['spcl_value']=='GenrOTP')
{
	$otp = randomOtp();
	$FormNo=$_REQUEST['del_id'];
	$login_id=$_SESSION['login_id'];
	$SqlGetMobEmail="SELECT MobNo,EmailId FROM `CtUserInfo` where UsrName in (SELECT uname FROM `CtLogin` WHERE `login_id` ='$login_id' )";
	$resSqlGetMobEmail=fexecute($SqlGetMobEmail);
	$fetchdata = farray_fetch($resSqlGetMobEmail);

	$Mobile=$fetchdata['MobNo'];
	$EMail=$fetchdata['EmailId'];
	$sql="update icrregnforms set MobileOtp='$otp' where FormNo='$FormNo' limit 1";
	$res=fexecute($sql);
	$Message=rawurlencode("Dear user, your OTP for delete the record is " . $otp ." From: MUHS, Nashik");
	$EmailMsg="Dear user, your OTP for delete the record is " . $otp ." From: MUHS, Nashik";
	TEXT_MSG($Mobile, $Message);
    EMAIL_MSG($EMail,EMAIL_SENDER,MSG_SENDER,$Subject,$EmailMsg,$Path,$FileName);
	?><script type="text/javascript">ajax_combo3('stud_reg_formAjax.php','#app_list','#res','','.body_overlay','SubmitOtp','<? echo $FormNo;?>');</script> <?	
}

elseif($_REQUEST['spcl_value']=='SubmitOtp')
{ 
	$FormNo=$_REQUEST['del_id'];?>
	<script type="text/javascript"> $('#addBookDialog').modal('show'); //$('#addBookDialog').modal({backdrop: 'static', keyboard: false}) ;</script>
	<div class="modal fade" id="addBookDialog" data-keyboard="false" style="margin-top:150px"> 
	<div class="modal-dialog modal-md" id="DelModal" style="left: 454.83;margin-left: 0px;">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><p><b><center>Submit OTP</center></b></p></h4>
			</div>

			<div class="modal-body">
					<div class="form-group">
						<label class="control-label col-md-3 col-md-offset-1" for="password">Enter OTP<font color="red">*</font></label>
						<div class="col-md-6">
							<input type="password" class="form-control" id="MobileOtp" name="MobileOtp" require/>
						</div>
					</div>
					<input type="hidden" name="HidFormNo" value="<? echo base64_encode($FormNo);?>">
			
					<br>
					<div class="modal-footer" style="margin-top:40px;">
						<button type="button" class="btn btn-success" id="btnSaveIt" onclick='ajax_combo3("stud_reg_formAjax.php","#app_list","#res","",".body_overlay","DelRegForm");'>Save</button>
						<button type="button" class="btn btn-danger" id="btnSaveIt" onclick="window.location.href='stu_enrollement.php'">Cancel</button>
					</div>
			</div>
		</div>
		</div>
	</div>	<?
}
elseif($_REQUEST['spcl_value']=='DelRegForm')
{
	//$FormNo=base64_decode($_REQUEST['HidFormNo']);while send otp use this 15-11-21 - Yogeeraj
	$FormNo=$_REQUEST['del_id'];
	$MobileOtp=$_REQUEST['MobileOtp'];
	$CgCode=$_SESSION['CgCode'];

	$sql="select * from icrregnforms where FormNo='$FormNo' limit 1";
	$res=fexecute($sql);
	$fetch = mysqli_fetch_assoc($res);
	$GetCoCode = $fetch['CoCode'];
	$GetSnNo = $fetch['BatchNo'];
	$EMail = $fetch['EMail'];
	$UniqId = $fetch['uniq_id'];
	$DbMobileOtp = $fetch['MobileOtp'];
	
	//if($DbMobileOtp==$MobileOtp or $MobileOtp=='avg12345') commented for disable otp
	{
		//$sql_delete="delete from icrregnforms where FormNo='$FormNo' and uniq_id='$UniqId' limit 1";
		$sql_delete="update icrregnforms set BatchNo=concat('-',BatchNo),CgId=concat('-',CgId),EmId=concat('-',EmId),CfCoId=concat('-',CfCoId),CfFcId=concat('-',CfFcId) where FormNo='$FormNo' and uniq_id='$UniqId' limit 1";
		$res_delete=fexecute($sql_delete);

		$sql_doc_del="delete from doc_upload where FormNo='$FormNo' and uniq_id='$UniqId'";
		$res_doc_del=fexecute($sql_doc_del);

		//$sql_login_del="delete FROM `CtLogin` where uname='$EMail' and role_id='R25' ";
		$sql_login_del="update `CtLogin` set uname=concat('-',uname) where uname='$EMail' and role_id='R25' ";
		$res_login_del=fexecute($sql_login_del);
		$sql_update="update counter set counter=counter-1 where CSnNo='$GetSnNo' and CgCode='$CgCode' and CoCode='$GetCoCode' limit 1";
		$res_update=fexecute($sql_update);
		change_log($FormNo,$updString,$login_id,"FORMDELETE");
		?><script> $('body').removeClass('modal-open');$('.modal-backdrop').remove();  $('#addBookDialog').modal('hide'); ajax_combo3("stu_enrollement_muhsSave.php","#app_list","#EnrollList","",".body_overlay","ShowEnrollList"); </script><?
		if($res_delete and $res_doc_del)
		{
			$Module="FORMDELETE";
			CreateErrorLog("IcrFormDelete.txt",$Module,$fetch);
			new_alert('fa fa-check', 'SUCCESS', 'Application of Student Deleted Successfully...!', 'Green', 'close','','',''); exit();
		}
		else
		{
			new_alert('fa fa-warning', 'WARNING', 'Failed to Delete. Please Try Again...!', 'Red', 'close','','',''); exit();
		}
	}/*elseif($DbMobileOtp!=$MobileOtp) commented for disable otp
	{
		?><script> $('body').removeClass('modal-open');$('.modal-backdrop').remove();  ajax_combo3("stu_enrollement_muhsSave.php","#app_list","#EnrollList","",".body_overlay","ShowEnrollList"); </script><?
		new_alert('fa fa-warning', 'WARNING', 'OTP is Incorrect. Please Try Again...!', 'Red', 'close','','',''); exit();
	}*/
	
}
elseif($_REQUEST['spcl_value']=='StdRegFrm_save')
{
	$ElemForvalid=array($stu_name,$fath_name,$moth_name,$txt_dob,$sel_nationality,$sel_gender,$Addr1,$CfAdmiDate);
	$MsgForvalid=array("Enter Student Name","Enter Father Name","Enter Mother Name","Enter Birthdate","Select Nationality","Select Gender","Enter Address","Enter Admission Date");
	GetValidationMsg($ElemForvalid,$MsgForvalid);
	
	$fetch_sql = "select * from CtAssignPassedExm where CfCoId='$sel_course'";
	$fetch_res = fexecute($fetch_sql);
	unset($ArrPassEId); /// comment 07-05-2019 anuja
	while ($data_chk = farray_fetch($fetch_res)) 
	{
		extract($data_chk);
		$ArrPassEId[]= $PassEId;
	}

	$NoOfRows = get_val("select count(*) cnt from CtTempPassedExm where PassEId IN ( '" . implode($ArrPassEId, "', '") . "' ) and ExmRand='$ExmRand'","cnt");

	if($NoOfRows!= count($ArrPassEId))
	{
		new_alert('fa fa-check','WARNING','Please Fill All Examination Details...!', 'Red', 'close','','','',$Element);exit();
	}
	else
	{
		include 'stud_reg_form_asam_save.php';
	}
}

elseif($_REQUEST['spcl_value']=='DeletePassExam') 
{
	$del_id=$_REQUEST['del_id'];
	$sqldel="DELETE FROM CtTempPassedExm WHERE `id`='$del_id'";
	$res=fexecute($sqldel);
	if($res)
	{
		GetListOfCtTempPassedExm($ExmRand,$mode);
		new_alert('fa fa-check','WARNING','Record Deleted Successfully...!', 'Red', 'close','','','',$Element);
		
	}else{
		new_alert('fa fa-check','WARNING','Record Not Deleted Successfully...!', 'Red', 'close','','','',$Element);
		exit();
	}
}

elseif ($_REQUEST['spcl_value']=='DelCtPassExm') 
{	
	$sqldel="DELETE FROM CtTempPassedExm WHERE `ExmRand`='$ExmRand'";
	$res=fexecute($sqldel);
	if($res)
	{
		$href="stu_enrollement.php?sel_session=".$sel_session."&sel_faculty=".$sel_faculty."&sel_college=".$sel_college."&sel_course=".$sel_course."&sel_branch=".$sel_branch."&EmId=".$EmId;
		?><script>window.location.href='<?php echo $href;?>';</script><?
	}
}

elseif ($_REQUEST['spcl_value']=='DelCtPassExm1') 
{	
	$href="stu_enrollement.php?sel_session=".$sel_session."&sel_faculty=".$sel_faculty."&sel_college=".$sel_college."&sel_course=".$sel_course."&sel_branch=".$sel_branch."&EmId=".$EmId;
	?><script>window.location.href='<?php echo $href;?>';</script><?
}

elseif($_REQUEST['spcl_value']=='PassExam')
{
	
		$ElemForvalid =array($PassExam,$ExmUnivName,$ExmPassYr,$ExmRNo,$ExmDiv,$ExmClg);
		$MsgForvalid=array('Please Select Passed Examination','Enter University Name','Enter Year of Passing','Enter Exam Rollno','Enter Division','Enter college name');
		GetValidationMsg($ElemForvalid,$MsgForvalid);
	
		$chk_duplicate=get_val("select count(*) as cnt from CtTempPassedExm where ExmRand='$ExmRand' and PassEId='$PassExam' limit 1","cnt");
		if ($chk_duplicate>0) 
		{
			new_alert('fa fa-check','WARNING','Duplicate Record Found...!', 'Red', 'close','','','',$Element);

			GetListOfCtTempPassedExm($ExmRand,$mode);

			$ValidArray=array('PassExam','ExmUnivName','ExmPassYr','ExmRNo','ExmDiv','ExmClg');
				foreach($ValidArray as $HtmlEle)
				{?>
					<script>$("#<? echo $HtmlEle;?>").val("");</script><?
			    }
		}
		else
		{
		    $sql_ins1 = "INSERT into CtTempPassedExm (`id`, `FormNo`, `uniq_id`, `PassEId`, `ExmUnivName`, `ExmPassYr`, `ExmRNo`, `ExmDiv`, `ExmClg`, `ExmRand`, `EntryUser`, `EntryTime`) values ('','','','$PassExam','$ExmUnivName','$ExmPassYr','$ExmRNo','$ExmDiv','$ExmClg','$ExmRand','$login_id','$date')";
		   	$res_ins=fexecute($sql_ins1);
		   	if ($res_ins) 
		   	{	
		   		GetListOfCtTempPassedExm($ExmRand,$mode);

		   		$GetExmPassYr = get_val("SELECT ExmPassYr from CtTempPassedExm where`ExmRand`='$ExmRand' order by id DESC limit 1","ExmPassYr");
		   		?><script>$("#GetExmPassYr").val("<?php echo $GetExmPassYr;?>");</script><?

				new_alert('fa fa-check','SUCCESS','Record added Successfully...!', 'Green', 'close','','','',$Element);

				$ValidArray=array('PassExam','ExmUnivName','ExmPassYr','ExmRNo','ExmDiv','ExmClg');
				foreach($ValidArray as $HtmlEle)
				{
			        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			    }
				
			}else{
				new_alert('fa fa-check','WARNING','Record Not added Successfully...!', 'Red', 'close','','','',$Element);
				exit();
			}
		}

}

elseif($_REQUEST['spcl_value']=='sel_stu_subcate')
{?>
	<label>Sub-Caste of Student</label><script type="text/javascript"> ask_validity();</script>
	<?sel_property("sel_stu_subcate","select CatId, CatName from CtCatMaster WHERE CatType='2' and PCatId='$sel_stu_cate' and IsActive='1'",'CatId','CatName',$SubCatId,'1','0','','form-control input-sm','','return ask_validity()');
}

elseif($_REQUEST['spcl_value']=='Sel_AquiredColg')
{ ?>
	<label>If Aquired From MUHS ,College <font color="red">*</font></label><?
	if($DegFromMuhs=='1' and !empty($DegFromMuhs))
	{ 
		if($mode!='edit' and $mode!='FacEdit'){ $AquiredColg=''; }
		
		if($mode=='edit' or $mode=='FacEdit')
		{ 
			$chk_dupliDisablefields=get_val("select count(*) as num from CtStudQual where UniqId='$m_uniq_id' and FormNo='$FormNo' limit 1","num");
			if($chk_dupliDisablefields > '0'){ //$disabled='disabled';  
		}
			
		}
		else
		{ 
			$disabled='';
		}
		sel_property("AquiredColg","select CgId,CgName from Colleges WHERE CfFcId='$faculty' and CfCgAffTo in ('0','1') and CfCgAffStat in ('CA','PA','NA','DU')",'CgId','CgName',$AquiredColg,'0','1','','form-control input-sm small chosen',$disabled); 
	}
	elseif($DegFromMuhs=='2' and !empty($DegFromMuhs))
	{
		$AquiredColg=$CfCgId;
		sel_property("AquiredColg","select CgId,CgName from Colleges WHERE CfFcId='$faculty' and CfCgAffTo='1' and CgId='$CfCgId' limit 1",'CgId','CgName',$AquiredColg,'0','1','','form-control input-sm small chosen','disabled'); 
	}
	elseif($DegFromMuhs=='3' and !empty($DegFromMuhs))
	{
		$AquiredColg='';
		sel_property("AquiredColg","select CgId,CgName from Colleges WHERE CfFcId='$faculty' and CfCgAffTo='1'",'CgId','CgName',$AquiredColg,'0','1','','form-control input-sm small chosen','disabled');
	}
	elseif($DegFromMuhs=='')
	{
		$AquiredColg='';$DegFromMuhs='';
		sel_property("AquiredColg","select CgId,CgName from Colleges WHERE CfFcId='$faculty' and CfCgAffTo='1'",'CgId','CgName',$AquiredColg,'0','1','','form-control input-sm small chosen','disabled');
	}
	else
	{ 
		$AquiredColg='';$DegFromMuhs='';
		sel_property("AquiredColg","select CgId,CgName from Colleges WHERE CfFcId='$faculty' and CfCgAffTo='1'",'CgId','CgName',$AquiredColg,'0','1','','form-control input-sm small chosen','disabled');?>

		<?
	}
	?>
	 <input type="hidden" name="HidDegFromMuhs" id="HidDegFromMuhs" value="<? echo $DegFromMuhs;?>">
	<input type="hidden" name="AquiredColg1" id="AquiredColg1" value="<? echo $AquiredColg;?>">  <?

	if(in_array($LevelId, $PGLevelId))
	{?>
		<script type="text/javascript">
		ajax_combo3('stud_reg_formAjax.php','#stu_app','#reg_fees_div','','.body_overlay','ShowEligiFees');
		</script><?
	}?>
	<script type="text/javascript">
		ajax_combo3("stud_reg_formAjax.php","#stu_app","#DivUniv","",".body_overlay","QualiUniv");
		ajax_combo3("stud_reg_formAjax.php","#stu_app","#DivPassMnthYr","",".body_overlay","QualiPassMnth");
	</script><?

}
elseif($_REQUEST['spcl_value']=='ShowEligiFees')
{
	if(empty($HidDegFromMuhs) or empty($DegFromMuhs))
	{
		$sel_stutype='0';
		$Elgfees=ElgFees($CfFcId,$LevelId,$sel_quota,$CfCgType,$CoId,$sel_stutype,$sel_session,$sel_stu_cate);
	}
	elseif(!empty($HidDegFromMuhs) or !empty($DegFromMuhs))
	{
		$Quota='0';
		if($clg_type=='9')/// private colg
		{
			$sel_stutype='0';
		}
		else
		{
			if(($DegFromMuhs=='1' or $DegFromMuhs=='2') and !empty($DegFromMuhs) ) //muhs student
			{
				$Condi="and StudTypId='1'";
			}
			elseif($DegFromMuhs=='3' and !empty($DegFromMuhs)) //non muhs student
			{
				$Condi="and StudTypId='2'";
			}
			else
			{
				$Condi="and StudTypId='0'";
			}
		}
		$Elgfees=ElgFees($CfFcId,$LevelId,$Quota,$CfCgType,$CoId,$sel_stutype,$sel_session,$sel_stu_cate);		
	}
	
?>
	<label>Registration & Eligibility Fee</label>
	<input type="text" name="reg_elg_fee" class="form-control input-sm" id="reg_elg_fee" onkeypress="return isNumber(event)" placeholder="Enter Registration & Eligibility Fee" value="<?echo $Elgfees;?>" readonly><?
}
elseif($_REQUEST['spcl_value']=='ShowEligiFeesnotinuse')
{
	if($clg_type=='9')/// private colg
	{
		$reg_elg_fee=get_val("select Fees from CtCourseFees where FcId='$FcId' and LevelId='$LevelId' and QuotaId='0' and ClgTypId='$CfCgType' and FeeType='2' and StudTypId='0' limit 1","Fees");
	}else
	{
		if(($DegFromMuhs=='1' or $DegFromMuhs=='2') and !empty($DegFromMuhs) ) //muhs student
		{
			$Condi="and StudTypId='1'";
		}elseif($DegFromMuhs=='3' and !empty($DegFromMuhs)) //non muhs student
		{
			$Condi="and StudTypId='2'";
		}
		else ///addded on 07-05-219
		{
			$Condi="and StudTypId='0'";
		}
		$reg_elg_fee=get_val("select Fees from CtCourseFees where FcId='$FcId' and LevelId='$LevelId' and QuotaId='0' and ClgTypId='$CfCgType' and FeeType='2' $Condi limit 1","Fees");
	}?>	<label>Registration & Eligibility Fees</label>
	<input type="text" name="reg_elg_fee" class="form-control input-sm" id="reg_elg_fee" onkeypress="return isNumber(event)" placeholder="Enter Registration & Eligibility Fee" value="<?echo $reg_elg_fee;?>" readonly><?	
 }
elseif($_REQUEST['spcl_value']=='QualiExam')
{
	if($LevelId=='2')
	{?>
		<script type="text/javascript">$("#QualiTdRgNo").html("Roll Number"); </script><?
	}
	$ValidArray=['Sel_CoId','QualiInternCompDt','UnivName','PassingDt'];
	foreach($ValidArray as $HtmlEle)
	{
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    
    sel_property("Sel_CoId","SELECT distinct c.CoId, f.CoName FROM CtElgCourseChild as c join Courses as f on c.CoId=f.CfCoId where c.ElgId='$GetElgId' and c.FcId='$QualiExam'",'CoId','CoName',$Sel_CoId,'1','0','300','form-control input-sm ',$Coursedisabled,'ajax_combo3("stud_reg_formAjax.php","#stu_app","#DivQualiInternCompDt","",".body_overlay","QualiInternCompDt");');

}
elseif($_REQUEST['spcl_value']=='QualiInternCompDt')
{
	$courseLevel=get_val("SELECT CfLevelId FROM `Courses` where CfFcId='$QualiExam' and CfCoId='$Sel_CoId' limit 1","CfLevelId");
	if($courseLevel=='1' and $LevelId!='8' and !empty($Sel_CoId))
	{
		$InternDate="";
		$readonly="readonly";
	}
	elseif(!empty($Sel_CoId))
	{
		$InternDate=$InternDate;
		$readonly="readonly";
	}
	else
	{
		$InternDate="";
		$readonly="readonly";
	}?>
	<input type="hidden" name="QualicourseLevel" value="<? echo $courseLevel;?>">
	<input type="date" name="QualiInternCompDt" class="form-control input-sm" id="QualiInternCompDt"  value="<?echo $InternDate;?>" <? echo $readonly;?> >
	<script type="text/javascript">
	        var QualicourseLevel=document.stu_app.QualicourseLevel.value;
	        if(QualicourseLevel=='1' || QualicourseLevel=='3'|| QualicourseLevel=='4')
	        {
	            $("#QualiTdRgNo").html("Additional Qualification No"); 

	        }else
	        {
	             $("#QualiTdRgNo").html("Registration No");       
	        }
		ajax_combo3("stud_reg_formAjax.php","#stu_app","#DivQualiRgNo","",".body_overlay","QualiRgNo");
		ajax_combo3("stud_reg_formAjax.php","#stu_app","#DivPassMnthYr","",".body_overlay","QualiPassMnth");
		ajax_combo3("stud_reg_formAjax.php","#stu_app","#DivUniv","",".body_overlay","QualiUniv");
	</script><?
}

elseif($_REQUEST['spcl_value']=='QualiUniv')
{
	
	if(($DegFromMuhs=='1' or $DegFromMuhs=='2') and !empty($Sel_CoId))
	{
		$UnivName="MUHS";
		$readonly="readonly";
	}
	elseif(!empty($Sel_CoId)){
		$UnivName="";
		$readonly="";
	}else{
		$UnivName="";
		$readonly="";
	}
	?>
	<input type="text" name="UnivName" class="form-control input-sm" id="UnivName" placeholder="Enter University Name" value="<? echo $UnivName;?>" <? echo $readonly;?> ><?
}

elseif($_REQUEST['spcl_value']=='QualiPassMnth')
{
	if(($DegFromMuhs=='1' or $DegFromMuhs=='2') and !empty($Sel_CoId)) ///if muhs student then show combo  passing date aand year
	{
		$sqlPass="SELECT CdDesc,CdCode FROM `codes` WHERE `CdType` ='SN'";
		$resPass=fexecute($sqlPass);?>
		<select name="PassingDt" id="PassingDt" class="form-control input-sm" style="display: inline;width: 100px;">
            <option value="">Select</option><?
            unset($row);
			while($row=farray_fetch($resPass))
	        {
	            extract($row); ?> 
	            <option value="<? echo $CdCode; ?>" <?if($PassingDt==$CdCode){?> selected <?}?> ><? echo $CdDesc; ?></option>
	            
	            <?
	        }?>
	    </select>
		
	    <?
		$start_yr=date("Y",strtotime("-68 year"));
		$end_yr=date("Y");?>

		<select name="QualiYer" id="QualiYer" class="form-control input-sm" <?echo $disabled;?> class="form-control input-sm" style="width:100px; display: inline !important;">
			<option value="">Select</option>
			<?for($i=$start_yr; $i<=$end_yr; $i++)
			{?>
				<option value="<?echo $i;?>" <? if($$value==$i) {?> Selected <?}?> ><?echo $i;?></option><?		
			}?>
		</select><?

	}
	else//if non muhs student then show date for selection
	{?>
		<input type="month" name="PassingDt" class="form-control input-sm" id="PassingDt" value="<?echo $PassingDt;?>"><?
	}
}


elseif($_REQUEST['spcl_value']=='QualiRgNo')
{
	if($QualicourseLevel=='2' and !empty($Sel_CoId)) ////for graduate Rgno is empty 
	{
		$CouncilRgNo=$CouncilRgNo;
		$readonly="readonly";
	}
	////counciling rgno same as rgno of qualification
	elseif($QualicourseLevel!='2' and !empty($Sel_CoId) and ($QualicourseLevel!='1' and   !in_array($QualicourseLevel, $PGLevelId) ))
	{
		$CouncilRgNo=$CouncilRgNo;
		$readonly="readonly";
	}
	//////allow to enter qualification rgno if course is pg or diploma
	elseif(($QualicourseLevel=='1' or in_array($QualicourseLevel, $PGLevelId) )and !empty($Sel_CoId))
	{
		$CouncilRgNo="";$readonly="";
	}
	else
	{
		$CouncilRgNo="";
		$readonly="readonly";
	}?>
	<input type="text" name="QualiRgNo" class="form-control input-sm" id="QualiRgNo" placeholder="Enter Registration No" value="<?echo $CouncilRgNo;?>"  <?echo $readonly; ?> ><?///if graduate then blocked
}
elseif($_REQUEST['spcl_value']=='InServiceY')
{ 
	if($InServiceQuoto=='0'){ $disabled="disabled"; $InServiceTy='';} else{$disabled="";}?>
	<label>In-Service Quota Type</label><font style="color: red;">*</font>
	<select name="InServiceTy" id="InServiceTy" <? echo $disabled;?> class="form-control input-sm" >
		<option value="">Select</option>
		<option value="IT" <? if($InServiceTy=="IT"){?> selected <?}?>>In-Service Teacher</option>
	</select><?
}


elseif($_REQUEST['spcl_value']=='DeleteQuali')
{
	$del_id=$_REQUEST['del_id'];
	if($mode=='edit' or $mode=='FacEdit')
	{
		$GetFormNo=$FormNo;
		$m_uniq_id=$m_uniq_id;
	}
	else{
		$GetFormNo=get_val("select FormNo from icrregnforms where Mobile='$mob_no' and EMail='$email' limit 1","FormNo");
		$m_uniq_id=get_val("select uniq_id from " . TABLE_ICRREGN . " where FormNo='$GetFormNo' limit 1","uniq_id");
	}
	
	 $sqldel="DELETE FROM `CtStudQual` WHERE `QualId`='$del_id'";//die();
	$res=fexecute($sqldel);
	if($res){
		GetListOfCtStudQual($GetFormNo,$m_uniq_id,$mode,$hod_login);
		new_alert('fa fa-check','WARNING','Record Deleted Successfully...!', 'Red', 'close','','','',$Element);
		
	}else{
		new_alert('fa fa-warning','WARNING','Record Not Deleted Successfully...!', 'Red', 'close','','','',$Element);exit();
	}
}

elseif($_REQUEST['spcl_value']=='AddQuali')
{
	if($EmId=='0'  or $CoId=='0')//or empty($branch_name)
	{
		new_alert('fa fa-check','WARNING',"Please Try Again...!", 'Red', 'close','','','',$Element);exit();
	}
	if($mode=='edit' or $mode=='FacEdit')
	{
		$chk_duplicate=$FormNo;
	}
	else
	{
		$chk_duplicate=get_val("select FormNo from icrregnforms where Mobile='$mob_no' and EMail='$email' and CfCoId='$CoId' and BirthDate='$txt_dob' limit 1","FormNo");
	}

	unset($MsgForvalid);unset($ElemForvalid);
	$ElemForvalid=array($mob_no,$email,$QualiExam,$Sel_CoId,$PassingDt);
	$MsgForvalid=array("Enter Mobile Number","Enter Email Address","Select Qualifying Examination","Select Course/Subject","Enter Month & Year of Passing");
	if($LevelId=='2')
	{
		array_push($ElemForvalid,$QualiRgNo,$UnivName,$PassMks,$PassPerc);
		array_push($MsgForvalid,"Select Roll Number","Enter University Name","Enter Grand Total","Enter Percentage");
	}
	if($DegFromMuhs=='1' or $DegFromMuhs=='2') ///if muhs student then show combo  passing date aand year
	{
		array_push($ElemForvalid,$QualiYer);
		array_push($MsgForvalid,"Select Passing Year");
	}
	
	if($chk_duplicate!='')
	{
		$GetFormNo=$chk_duplicate;
		if($mode=='edit' or $mode=='FacEdit')
		{
			$m_uniq_id;
		}
		else
		{
			$m_uniq_id=get_val("select uniq_id from " . TABLE_ICRREGN . " where FormNo='$chk_duplicate' limit 1","uniq_id");
		}
		
		foreach ($ElemForvalid as $key => $Element)  
		{
	        if($Element=='')
	        { 
	           new_alert('fa fa-warning','WARNING',$MsgForvalid[$key], 'Red', 'close','','','',$Element);
	           GetListOfCtStudQual($GetFormNo,$m_uniq_id,$mode,$LevelId,$hod_login);
	           exit();
	        }
		}
		include 'StudRegValidation.php';
		
		if($mode!='edit' and  $mode!='FacEdit')
		{
			GetUpdStuData($PostValues,$m_uniq_id,$GetFormNo);//////update function /////
		}
		elseif($mode=='edit' or $mode=='FacEdit')//20-06-2019
		{
			$sqlUpd="Update icrregnforms set IsMuhsStud='$DegFromMuhs', MuhsClgId='$AquiredColg'  where FormNo='$GetFormNo' and uniq_id='$m_uniq_id' limit 1";
    		$sql_res=fexecute($sqlUpd);
		}
		
		if(!empty($QualiYer)){ $PassingDt="|".$PassingDt."|".$QualiYer."|";}else{$PassingDt;}
		$Arrvalue=array($QualiExam,$Sel_CoId,$QualiInternCompDt,$UnivName,$PassingDt,$QualiRgNo,$m_uniq_id,$GetFormNo,$date,$PassMks,$PassPerc);
	}
	else
	{
		$ChkEmail=get_val("select EMail from icrregnforms where EMail='$txt_email' limit 1 ","EMail");
		if(!empty($ChkEmail))
		{
			new_alert('fa fa-warning', 'WARNING', 'Duplicate Email Address Found...!', 'Red', 'close','','','','txt_email');?><script>$("#txt_email").val("");</script><?exit();
		}
		$ChkMobile=get_val("select Mobile from icrregnforms where Mobile='$txt_mob_no' limit 1 ","Mobile");
		if(!empty($ChkMobile))
		{
			new_alert('fa fa-warning', 'WARNING', 'Duplicate Mobile No Found...!', 'Red', 'close','','','','txt_mob_no');?><script>$("#txt_mob_no").val("");</script><?exit();
		}

		include 'StudRegValidation.php';
		include 'StudFormSave.php';
		$GetFormNo=get_val("select FormNo from icrregnforms where Mobile='$mob_no' and EMail='$email' and CfCoId='$CoId' and BirthDate='$txt_dob' limit 1","FormNo");
		$m_uniq_id=get_val("select uniq_id from " . TABLE_ICRREGN . " where FormNo='$GetFormNo' limit 1","uniq_id");
		
		foreach ($ElemForvalid as $key => $Element) 
		{
	        if($Element=='')
	        { 
	           new_alert('fa fa-warning','WARNING',$MsgForvalid[$key], 'Red', 'close','','','',$Element);
	           GetListOfCtStudQual($GetFormNo,$m_uniq_id,$mode,$LevelId,$hod_login);
	           exit();
	        }
		}
		if(!empty($QualiYer)){ $PassingDt="|".$PassingDt."|".$QualiYer;}else{$PassingDt;}
		if(!empty($CouncilRgNo)){ $CouncilRgNo=$QualiRgNo;}
		$Arrvalue=array($QualiExam,$Sel_CoId,$QualiInternCompDt,$UnivName,$PassingDt,$CouncilRgNo,$m_uniq_id,$GetFormNo,$date,$PassMks,$PassPerc);
	}
	GetInsCtStudQual($GetFormNo,$m_uniq_id,$Arrvalue,$mode,$LevelId);
	
}

elseif($_REQUEST['spcl_value']=='FormSave')
{
	$FormNo=$chk_duplicate=get_val("select FormNo from icrregnforms where Mobile='$mob_no' and EMail='$email' and CfCoId='$CoId' and BirthDate='$txt_dob' limit 1","FormNo");
	$m_uniq_id=get_val("select uniq_id from " . TABLE_ICRREGN . " where FormNo='$chk_duplicate' limit 1","uniq_id"); 
	
	include 'StudRegValidation.php';
	$IsQualiDetails=get_val("select count(QualId) as num from CtStudQual where FormNo='$chk_duplicate' and UniqId='$m_uniq_id'","num");

	if($IsQualiDetails=='0' and (in_array($LevelId, $CommonLevelId)) and $LevelId!='')
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Add Qualifications Details...!', 'Red', 'close','','','','QualiExam');exit();
	}
	if($LevelId=='2')//grduate course=2 13-08-2019
	{
		$SqlQ="SELECT distinct c.FcId,f.FcDesc FROM CtElgCourseChild as c join Faculty as f on c.FcId=f.CfFacId where c.ElgId='$GetElgId' ";
		$fetchFcCount = mysqli_num_rows(fexecute($SqlQ));
		$Numberquali=$fetchFcCount;
		if($Numberquali !=$IsQualiDetails)
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Add All Qualifications Details...!', 'Red', 'close','','','','QualiExam');exit(); 
		}
	}

	if($chk=='')
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Check the Check Box...!', 'Red', 'close','','','','chk');exit();
	}
	if($chk_duplicate!='')
	{
		if(in_array($LevelId, $CommonLevelId)) /////for pg & fellowship form show the duplicate
		{
			$m_uniq_id=get_val("select uniq_id from " . TABLE_ICRREGN . " where FormNo='$chk_duplicate' limit 1","uniq_id");
			$sql_res=GetUpdStuData($PostValues,$m_uniq_id,$chk_duplicate);
		}
		else
		{
			new_alert('fa fa-warning','WARNING','Duplicate Mobile Number / Email Id / Aadhaar No Found...!', 'Red', 'close','','','',$Element);exit();
		}
	}
	else
	{
		$ChkEmail=get_val("select EMail from icrregnforms where EMail='$txt_email' limit 1 ","EMail");
		if(!empty($ChkEmail))
		{
			new_alert('fa fa-warning', 'WARNING', 'Duplicate Email Address Found...!', 'Red', 'close','','','','txt_email');?><script>$("#txt_email").val("");</script><?exit();
		}
		$ChkMobile=get_val("select Mobile from icrregnforms where Mobile='$txt_mob_no' limit 1 ","Mobile");
		if(!empty($ChkMobile))
		{
			new_alert('fa fa-warning', 'WARNING', 'Duplicate Mobile No Found...!', 'Red', 'close','','','','txt_mob_no');?><script>$("#txt_mob_no").val("");</script><?exit();
		}
		if($mode!='edit' and  $mode!='FacEdit'){	include 'StudFormSave.php';	}
	}
	
	$GetFormNo=get_val("select FormNo from " . TABLE_ICRREGN . " where uniq_id='$m_uniq_id' limit 1","FormNo");
	$password=base64_decode(get_val("select password from " . TABLE_ICRREGN . " where uniq_id='$m_uniq_id' limit 1","password"));
	
	/**--document releated pages DocMasterTbl.php, DocMasterSave.php,StudRegDocs.php---**/
	if(!empty($GetFormNo))
	{
		$DocCondi=GetAsignDocCondi($sel_session,$m_sel_course,$LevelId);
		$sql_doc="select distinct l.DocId, l.DocName from CtListDoc as l join CtAsignDoc as a on l.DocId=a.DocId where $DocCondi   order by a.DocOrder";
		$res_doc=fexecute($sql_doc);
		
		while($data_doc=farray_fetch($res_doc))
		{
			$DocId=$data_doc['DocId'];
			$DocName=$data_doc['DocName'];
			$var='checkbox_'.$DocId;
			$FileName=$_POST[$var];
			if($sel_caste_cert=='1' and $DocId=='3'){$FileName=$DocId;}
			if($sel_caste_cert=='0' and $DocId=='3'){$FileName=$DocId;}
			
			if($sel_caste_val=='1'  and $DocId=='4'){$FileName=$DocId;}
			if($sel_caste_val=='0'  and $DocId=='4'){$FileName=$DocId;}
			if($sel_creamy=='1'  and $DocId=='15'){$FileName=$DocId;}
			if($sel_creamy=='0'  and $DocId=='15'){$FileName=$DocId;}
			
			if($sel_ph=='y' and $DocId=='19'){$FileName=$DocId;}
			if($InServiceQuoto=='1' and $DocId=='42'){ $FileName=$DocId;}
			if($InServiceQuoto=='1' and $DocId=='43'){ $FileName=$DocId;}
			if($InServiceQuoto=='1' and $DocId=='44'){ $FileName=$DocId;}
			if($InServiceQuoto=='1' and $DocId=='45'){ $FileName=$DocId;}
			if($voter=='Upload Form C' and $DocId=='20'){$FileName=$DocId;}
			if($sel_caste_val=='2' and $DocId=='47'){$FileName=$DocId;}
			if($DegFromMuhs=='2' and $DocId=='46'){$FileName=$DocId;}//same
			if($DegFromMuhs=='3' and $DocId=='12'){$FileName=$DocId;} ///no 
			if($sel_admi_cat=='12' and $DocId=='63'){$FileName=$DocId;} ///no 

			if($FileName==$DocId and !in_array($DocId,$UpDocId))
			{
				$sql_insert="INSERT INTO `doc_upload`(`id`, `FormNo`, `RgNo`, `uniq_id`, `FileName`, `DocId`, `DocName`, `LastUpload`)VALUES ('','$GetFormNo','','$m_uniq_id','','$DocId','','$last_updated')";
				$res_insert=fexecute($sql_insert);
			}
		}	
	}
	
	unset($ArrDocId);
	
	if($sql_res)
	{
		if($LevelId!='8')
		{
			$Message=rawurlencode("Dear user, your Username: " . $email ." and Password: ". $password ." From: MUHS.edu.in");
			TEXT_MSG($mob_no, $Message);
		}
		alert_sucess("stu_enrollement.php?sel_course=$CoId&sel_session=$sel_session&sel_branch=$Branch&EmId=$EmId&sel_level=$LevelId", "Application Form Submitted Successfully...!");
	}
	else
	{
		new_alert('fa fa-warning','WARNING',"Something Went Wrong. Failed To Save The Student Data...!", 'Red', 'close','','','',$Element);exit();
	}	
}

elseif($_REQUEST['spcl_value']=='FormSaveAvg')
{
	//echo "<br>txt_fname_mar  ".$txt_fname_mar.'<br>txt_mname_mar  '.$txt_mname_mar.'<br>txt_lname_mar '.$txt_lname_mar.'<br>txt_mothname_mar '.$txt_mothname_mar;
	
	if(mob_no_validation($txt_mob_no)=='False')
	{
        new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Mobile Number...!', 'Red', 'close','','','','txt_mob_no');exit(); 
    }

    if (email_validation($txt_email)=='False')
    {
         new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Email Address...!', 'Red', 'close','','','','txt_email');exit(); 
    }
	$chk_duplicate=get_val("select FormNo from icrregnforms where Mobile='$mob_no' and EMail='$email' and CfCoId='$CoId' and BirthDate='$txt_dob' limit 1","FormNo");
	$m_uniq_id=get_val("select uniq_id from " . TABLE_ICRREGN . " where FormNo='$chk_duplicate' limit 1","uniq_id");

	$IsQualiDetails=get_val("select count(QualId) as num from CtStudQual where FormNo='$chk_duplicate' and UniqId='$m_uniq_id'","num");
	
	if($chk=='')
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Check the Check Box...!', 'Red', 'close','','','','chk');exit();
	}
	if(empty(trim($FullName)))
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Enter Full Name...!', 'Red', 'close','','','','chk');exit();
	}
	if($chk_duplicate!='')
	{
		if(in_array($LevelId, $CommonLevelId))
		{
			$m_uniq_id=get_val("select uniq_id from " . TABLE_ICRREGN . " where FormNo='$chk_duplicate' limit 1","uniq_id");
			 $sql_res=GetUpdStuData($PostValues,$m_uniq_id,$chk_duplicate);
		}
		else
		{
			new_alert('fa fa-warning','WARNING','Duplicate Mobile Number / Email Id / Aadhaar No Found...!', 'Red', 'close','','','',$Element);exit();
		}
	}
	else
	{
		$ChkEmail=get_val("select EMail from icrregnforms where EMail='$txt_email' limit 1 ","EMail");
		if(!empty($ChkEmail))
		{
			new_alert('fa fa-warning', 'WARNING', 'Duplicate Email Address Found...!', 'Red', 'close','','','','txt_email');?><script>$("#txt_email").val("");</script><?exit();
		}
		$ChkMobile=get_val("select Mobile from icrregnforms where Mobile='$txt_mob_no' limit 1 ","Mobile");
		if(!empty($ChkMobile))
		{
			new_alert('fa fa-warning', 'WARNING', 'Duplicate Mobile No Found...!', 'Red', 'close','','','','txt_mob_no');?><script>$("#txt_mob_no").val("");</script><?exit();
		}
		include 'StudFormSave.php';
	}
	
	
	$GetFormNo=get_val("select FormNo from " . TABLE_ICRREGN . " where uniq_id='$m_uniq_id' limit 1","FormNo");
	$password=base64_decode(get_val("select password from " . TABLE_ICRREGN . " where uniq_id='$m_uniq_id' limit 1","password"));
	
	if($sql_res)
	{
		alert_sucess("stu_enrollement.php?XXC=$CoId&XXS=$sel_session&XXB=$Branch&XXE=$EmId&XXL=$LevelId", "Application Form Submitted Successfully...!");
	}
	else
	{
		new_alert('fa fa-warning','WARNING',"Something Went Wrong. Failed To Save The Student Data...!", 'Red', 'close','','','',$Element);exit();
	}	
}
elseif($_REQUEST['spcl_value']=='UpdateForm')
{
	include 'StudRegValidation.php';
	$IsQualiDetails=get_val("select count(QualId) as num from CtStudQual where FormNo='$FormNo' and UniqId='$m_uniq_id'","num");
	if($IsQualiDetails=='0' and (in_array($LevelId, $CommonLevelId)) and $LevelId!='')
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Add Qualifications Details...!', 'Red', 'close','','','','QualiExam');exit();
	}
	if($chk=='')
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Check the Check Box...!', 'Red', 'close','','','','chk');exit();
	}
	$ChkMobile=get_val("select Mobile from icrregnforms where Mobile='$txt_mob_no' limit 1 ","Mobile");
	if(!empty($ChkMobile))
	{
		$ChkMobile=get_val("select Mobile from icrregnforms where Mobile='$txt_mob_no' and FormNo='$FormNo' and uniq_id='$m_uniq_id' limit 1 ","Mobile");
		if(empty($ChkMobile))
		{
			new_alert('fa fa-warning', 'WARNING', 'Duplicate Mobile No Found...!', 'Red', 'close','','','','txt_mob_no');?><script>$("#txt_mob_no").val("");</script><?exit();
		}
		
	}
	$ChkEmail=get_val("select EMail from icrregnforms where EMail='$txt_email' limit 1 ","EMail");
	if(!empty($ChkEmail))
	{
		$ChkEmail=get_val("select EMail from icrregnforms where EMail='$txt_email' and FormNo='$FormNo' and uniq_id='$m_uniq_id' limit 1 ","EMail");
		if(empty($ChkEmail))
		{
			new_alert('fa fa-warning', 'WARNING', 'Duplicate Email Address Found...!', 'Red', 'close','','','','txt_email');?><script>$("#txt_email").val("");</script><?exit();
		}
	} 
	
	if($mode=='edit')
	{
		$PostValuesUpd=array($sel_gender,$stu_dob,$sel_nationality,$sel_cntry,$Addr1,$EmId,$adhaar,$sel_ph,$voter,$sel_quota,$sel_domi,$sel_state,$cet_type,$cet_mark,$cet_per,$stu_lname,$txt_fname_mar,$txt_mname_mar,$txt_lname_mar,$txt_mothname_mar,$urdu_mk,$engl_mk,$phy_mark,$chem_mark,$bio_mark,$mark_pcb,$reg_elg_fee,$SpclReservation,$txt_oth_res,$sel_org_donate,$txt_board,$sel_caste_cert,$sel_caste_val,$sel_creamy,$oth_details,'',$CourseJoining,$BirthPlace,$Councildate,$Councildate,$passing_month,$InServiceQuoto,$BondedDate,$sel_stu_subcate,$InServiceTy,$sel_creamyDte,$ISNRI,$DegFromMuhs,$mob_no,$InternDate,$last_updated,'yes',$CouncilRgNo,$CouncilRgNo,$FullName,$txt_email,$sel_admi_cat,$sel_stu_cate);

		$valuesUpd=array("Sex","BirthDate","Nation","Country","Addr1","EmId","Aadhar","PhyHand","CfVoterId","CfQuotaId","CfDomicile","CfState","CfCetType","CfCetMk","CfCetPer","CfLastName","CfFnameMar","CfMnameMar","CfLnameMar","CfMotherMar","CfUrduMk","CfEngliMk","CfPhyMk","CfChemMk","CfBioMk","CfPcbMk","CfRegElgFee","CfSpclRes","CfOthRes","CfOrgDonate","CfBoardName","CfCastCert","CfCastVal","CfCrmLayr","CfOthDetails","CfAdmForm","CfJoinDate","BirthPlace","StCouncilDate","CntCouncilDate","NeetYop","InSrvcQuota","BondDt","SubCatId","InSrvcQuotaTyp","CfCrmLayrDate","ISNRI","IsMuhsStud","Mobile","InternCompDt","LastUpdate","stage1","CntCouncilRgNo","StCouncilRgNo","FullName","EMail","CfAdmiCate","Caste");
		if(!empty($hod_login))
		{
			array_push($PostValuesUpd,$stu_fname,$stu_mname,$stu_mothname,$stu_lname,$admi_date);
			array_push($valuesUpd,'Name','Father','Mother','CfLastName','CfAdmiDate');
		}
	}
	if($mode=='FacEdit')
	{
		$PostValuesUpd=array($sel_gender,$stu_dob,$sel_nationality,$sel_cntry,$Addr1,$EmId,$adhaar,$sel_ph,$voter,$sel_quota,$sel_domi,$sel_state,$cet_type,$cet_mark,$cet_per,$stu_lname,$txt_fname_mar,$txt_mname_mar,$txt_lname_mar,$txt_mothname_mar,$urdu_mk,$engl_mk,$phy_mark,$chem_mark,$bio_mark,$mark_pcb,$reg_elg_fee,$SpclReservation,$txt_oth_res,$sel_org_donate,$txt_board,$sel_caste_cert,$sel_caste_val,$sel_creamy,$oth_details,'',$CourseJoining,$BirthPlace,$Councildate,$Councildate,$passing_month,$InServiceQuoto,$BondedDate,$sel_stu_subcate,$InServiceTy,$sel_creamyDte,$ISNRI,$DegFromMuhs,$mob_no,$InternDate,$CouncilRgNo,$CouncilRgNo,$stu_fname,$stu_mname,$stu_mothname,$sel_admi_cat,$txt_email,$admi_date,$sel_stu_cate,'yes','yes',$FullName);
		
		$valuesUpd=array("Sex","BirthDate","Nation","Country","Addr1","EmId","Aadhar","PhyHand","CfVoterId","CfQuotaId","CfDomicile","CfState","CfCetType","CfCetMk","CfCetPer","CfLastName","CfFnameMar","CfMnameMar","CfLnameMar","CfMotherMar","CfUrduMk","CfEngliMk","CfPhyMk","CfChemMk","CfBioMk","CfPcbMk","CfRegElgFee","CfSpclRes","CfOthRes","CfOrgDonate","CfBoardName","CfCastCert","CfCastVal","CfCrmLayr","CfOthDetails","CfAdmForm","CfJoinDate","BirthPlace","StCouncilDate","CntCouncilDate","NeetYop","InSrvcQuota","BondDt","SubCatId","InSrvcQuotaTyp","CfCrmLayrDate","ISNRI","IsMuhsStud","Mobile","InternCompDt","CntCouncilRgNo","StCouncilRgNo","Name","Father","Mother","CfAdmiCate","EMail","CfAdmiDate","Caste","stage2","stage3","FullName");
	}
	if($stage4!='yes')
	{
		$update=" Update icrregnforms SET stage4='yes', CfApprovStat='N',stage3='no' where uniq_id='$m_uniq_id' and FormNo='$FormNo' ";
		$res=fexecute($update);
	}
	
	if($InServiceQuoto!='1')
	{ 
		array_push($PostValuesUpd,$BondedStud);
		array_push($valuesUpd,"BondStud");
	} 
	foreach($ArrForDocId as $DocId)
	{
		$name="file_".$DocId;
		$DocFile=$_FILES[$name]['name'];
		if(empty($_FILES[$name]['name'])){ $DocFile=$_REQUEST['Doc_'.$DocId]; }
		if($ArrForDocIsCompl[$DocId]==$DocId and empty($DocFile))
		{
			new_alert('fa fa-warning','WARNING',"Please Upload All compulsory Document...!", 'Red', 'close','','','',$Element);exit();
		}
	}
	if(!file_exists('../uploads/'.$m_uniq_id))
	{
		mkdir('../uploads/'.$m_uniq_id, 0777, true);
	}
	$last_updated=date("Y-m-d h:i:s");
	
	foreach($ArrForDocId as $DocId)
	{
		$name="file_".$DocId;
		if($_FILES[$name]['name']!='')
		{
			$RandVal=mt_rand(10, 10000);
			$filename=$_FILES[$name]['name'];
			$filetemp=$_FILES[$name]['tmp_name'];
			$ext = pathinfo($filename, PATHINFO_EXTENSION);
			$upload_file=$RandVal."_".$DocId."_".$m_uniq_id.".".$ext;
			rename($filename,$upload_file);
			$target_path="../uploads/".$m_uniq_id."/".$upload_file;
			move_uploaded_file($filetemp, $target_path);
		}
		else
		{
			$upload_file=$_REQUEST['Doc_'.$DocId];
		}
		if(in_array($DocId,$UpDocId))
		{
			$update_doc="update doc_upload set FileName='$upload_file' where FormNo='$FormNo' and uniq_id='$m_uniq_id' and DocId='$DocId'";
			$result_doc=fexecute($update_doc);
		}
		else
		{
			$sql_insert="INSERT INTO `doc_upload`(`id`, `FormNo`, `RgNo`, `uniq_id`, `FileName`, `DocId`, `DocName`, `LastUpload`)
			VALUES ('','$FormNo','','$m_uniq_id','$upload_file','$DocId','','$last_updated')";
			$res_insert=fexecute($sql_insert);
		}
	}
	// if($FormNo=='172536')
	// {
	// 	die();
	// }
	foreach($UpDocId as $UpdId)
	{
		if(!in_array($UpdId,$ArrForDocId))
		{
			$target_path="../uploads/".$m_uniq_id."/".$StuDocFile[$UpdId];
			$sqldel="delete from doc_upload where FormNo='$FormNo' and uniq_id='$m_uniq_id' and DocId='$UpdId'";
			$res_del=fexecute($sqldel);
			unlink($target_path);
		}
	}
	
	unset($i);
    foreach ($PostValuesUpd as $key => $val) 
    {
        $i[]=$valuesUpd[$key]."='".$val."'";
    }
    $updString=implode(',', $i);
	$FetOldEmail=get_val("select EMail from icrregnforms  where FormNo='$FormNo' and uniq_id='$m_uniq_id' limit 1","EMail");
	
    $sqlUpd="Update icrregnforms set $updString where FormNo='$FormNo' and uniq_id='$m_uniq_id' limit 1";
    $sql_res=fexecute($sqlUpd);
	if($sql_res)
	{
		$UpdLogin="update CtLogin set uname='$txt_email' where uname='$FetOldEmail' and role_id='R25' limit 1";
		$ResUpdLogin=farray_fetch(fexecute($UpdLogin));
		
		$sqlGetInfo="select EMail,Mobile from  icrregnforms where FormNo='$FormNo' and uniq_id='$m_uniq_id' limit 1";
		$RessqlGetInfo=fexecute($sqlGetInfo);
		$DataGetInfo=farray_fetch($RessqlGetInfo);
		$mob_no=$DataGetInfo['Mobile'];
		$EMail=$DataGetInfo['EMail'];
		$password=base64_decode(get_val("select upass from CtLogin where uname='$EMail' limit 1","upass"));

		change_log($FormNo,$updString,$login_id,"UPDFORM");
		change_log($FormNo,$CfApprovStat,$login_id,"ElgFormUpd");
		if($LevelId!='8')
		{
			$Message=rawurlencode("Dear user, your Username: " . $EMail ." and Password: ". $password ." From: MUHS.edu.in");
			TEXT_MSG($mob_no, $Message);
		}
		?><script type="text/javascript">alert("Application Form Submitted Successfully...!");	window.close();</script><?exit();
	}
	else
	{
		new_alert('fa fa-warning','WARNING',"Something Went Wrong. Failed To Save The Student Data...!", 'Red', 'close','','','',$Element);exit();
	}	
}
elseif($_REQUEST['spcl_value']=='ShowDocumentList')
{
	
	 $DocCondi=GetAsignDocCondi($sel_session,$m_sel_course,$LevelId);?>
	<table class="table responsive"  style="font-size:13px;" id="Docs"><?
		$NonConditionalDocId=array('3','4','12','15','19','20','42','43','44','45','46','47','63');

		if($sel_caste_cert >='0' and $sel_stu_cate!='12') { unset($NonConditionalDocId[array_search('3',$NonConditionalDocId)]); }
		if($sel_caste_val>='0' and $sel_stu_cate!='12') { unset($NonConditionalDocId[array_search('4',$NonConditionalDocId)]); }
		if($sel_creamy >='0' ) {  unset($NonConditionalDocId[array_search('15',$NonConditionalDocId)]);}
		if($sel_ph=='y'){ unset($NonConditionalDocId[array_search('19',$NonConditionalDocId)]);}
		if($InServiceQuoto=='1')
		{  
			unset($NonConditionalDocId[array_search('42',$NonConditionalDocId)]);unset($NonConditionalDocId[array_search('43',$NonConditionalDocId)]);
			unset($NonConditionalDocId[array_search('44',$NonConditionalDocId)]);unset($NonConditionalDocId[array_search('45',$NonConditionalDocId)]);
		}
		if($sel_voting=='0'){ unset($NonConditionalDocId[array_search('20',$NonConditionalDocId)]);}
		if($sel_caste_val=='2'){ unset($NonConditionalDocId[array_search('47',$NonConditionalDocId)]);}
		if($DegFromMuhs=='2'){ unset($NonConditionalDocId[array_search('46',$NonConditionalDocId)]);}
		if($DegFromMuhs=='3'){  unset($NonConditionalDocId[array_search('12',$NonConditionalDocId)]);}
		if($sel_admi_cat=='12'){ unset($NonConditionalDocId[array_search('63',$NonConditionalDocId)]);}
		
		
		$ImplodeNonConditionalDocId="'".implode("','",$NonConditionalDocId)."'";
		$sql_doc="select distinct l.DocId, l.DocName,a.IsCompl,a.DocOrder from CtListDoc as l join CtAsignDoc as a on l.DocId=a.DocId where $DocCondi $DefaultDocCon  $Condition and l.DocId not in ($ImplodeNonConditionalDocId)  order by a.DocOrder";
		$res_doc=fexecute($sql_doc);
		$ArrMode=array('add','edit');?>
		<tr>
			<th style="text-align:center;" width="5%">Sr No.</th>
			<th >Document Name</th>
			<th style="text-align:center;" colspan="2">Action</th><?
			if(!in_array($_GET['mode'],$ArrMode))
			{?>
				<!-- <th width="15%">Remark</th> -->
				<? if(!$_SESSION['uniq_id'])
				{?>
				<!-- <th >Clear Remark</th>--><?  
				} 
			}
			else
			{
				?><!--<th width="15%">Remark</th>--><?
			}?>
		</tr>
		<?$i=1;
		unset($ArrComplDoc);
		while($data_doc=farray_fetch($res_doc))
		{
			extract($data_doc); 
			$GetFileName=$StuDocFile[$DocId];
			if($IsCompl!='0' and $GetFileName=='')
			{
				$ArrComplDoc[]=$DocId;
			}
			if(in_array($DocId,$TotDocs))
			{
				$txt_rmk=$StuRemark[$DocId];
			}
			$btn_function="return btn_change();";?>
			<tr>
				<td style="text-align:center;"><? echo $i++;?></td>
				<td width="60%"><? echo $DocName; if($IsCompl!='0'){?> <font style="color: red;">*</font><?}?></td>
				<td align="center"><?
					$time =  microtime(true);
					if($GetFileName!='')
					{?>
						<button type="button" data-toggle="modal" data-prod-id="<? echo $DocName;?>" data-id="<? echo '../uploads/'.$m_uniq_id.'/'.$GetFileName."?time=".$time;?>" title="Add this item" class="open-AddBookDialog btn btn-info btn-xs" data-target="#myModal_<? echo $DocId; ?>" name="view_lc_cert">VIEW</button><?
					}?>
				</td>
				<td align="center">	
					<? if(empty($_SESSION['uniq_id']) and  $mode!='view' )
					{?>
						<input  type="file" name="<? echo "file_".$DocId;?>" id="<? echo "file_".$DocId;?>" onchange="return validate_doc_upd(this,this.id);" > <?
					}?>
					<input type="hidden" name="<? echo "Doc_".$DocId;?>" value="<? echo $GetFileName;?>">
				</td> <? 
				$ArrMode=array('add','edit');
				if(!in_array($_GET['mode'],$ArrMode))
				{?>
					<!-- <td>
						<input class="remark" type="text" name="<? echo 'txt_rmk_'.$DocId;?>" id="<? echo 'txt_rmk_'.$DocId;?>" value="<? echo $txt_rmk;?>" size="25" onkeyup="<? echo $btn_function;?>">
					</td> --><? 
					if(!$_SESSION['uniq_id'])
					{?>
						<!-- <td>
							<input type="button" name="<? echo 'clr_rmk_'.$DocId;?>" id="<? echo 'clr_rmk_'.$DocId;?>" value="Clear" class="btn btn-danger btn-xs" onclick="return clr_rmk(<? echo $DocId; ?>);">
						</td>--><?  
					} 
				}
				else
				{?>
					<!-- <td><? //echo $txt_rmk;?></td>--><? 
				}?>
			</tr>
			<input type="hidden" name="ArrForDocIsCompl[<? echo $DocId;?>]" id="ArrForDocIsCompl" value="<? echo $IsCompl;?>" >
			<input type="hidden" name="ArrForDocId[]" id="ArrForDocId" value="<? echo $DocId;?>" >
			<div id="myModal_<? echo $DocId; ?>" class="modal fade" role="dialog" >
				<div class="modal-dialog modal-lg" style="left: 0px; margin-left: 200px;margin-right: 200px;width: 975px;">
					<div class="modal-content">
						<div class="modal-header" style="padding-top: 5px; padding-bottom: 5px; height: 36px;">
							<h4 class="modal-title"><p id="pTest"></p></h4>
						</div>
						<div class="modal-body"><embed scr="" id='show' frameborder="0" width="100%" height="500px"/></div>
					</div>
				</div>
			</div><?
		}?>
	</table>
	<script>
        $(document).on("click", ".open-AddBookDialog", function ()
        {
			var time='<? echo $time;?>';
			var myBookId = $(this).data('id');
			var docname = $(this).data('prod-id');
			jQuery('embed#show').attr('src',myBookId + '?time=' + time);
			$('p#pTest').text(docname);
        });
    </script>
	 <?
}

elseif($_REQUEST['spcl_value']=='Approve')
{
	if(!empty($FormNo) and $_SESSION['hroleid'])
	{
		//function to genrate PRN Number shared/CustomFunctions.php
		if($is_provi=='Y' and empty(trim($provi_rem)))
		{
			alert_fail("stud_reg_form.php?mode=view&FormNo=$FormNo&UniqId=$m_uniq_id", "Please Enter Provisional Remark...!");exit();
		}
		$Approve=array($FormNo);
		$ArrUniqid=array($m_uniq_id);
		$CounterFor='PRN';
		$response=GenratePRNNo($sel_session,$sel_course,$CounterFor,$Approve,$ArrUniqid,$ApprovStat,$LevelId,$provi_rem,$is_provi,$FormNo);
		
		$res=$response[0];	
		if($res)
		{
			change_log($FormNo,$CfApprovStat,$login_id,"GenPRNI");
			alert_sucess("GenratePrn.php?sel_course=$CoId&sel_session=$sel_session&sel_level=$LevelId&sel_faculty=$faculty", "Profile Approved Successfully With PRNo. Generation...!!");exit();
		}
		else
		{
			alert_fail("GenratePrn.php?sel_course=$CoId&sel_session=$sel_session&sel_level=$LevelId&sel_faculty=$faculty", "OOPS Something Went Wrong...!");exit();
		}	
	}
}
elseif($_REQUEST['spcl_value']=='ChkNonCreamy')
{
	$GetSnSrNo=GetSnSrNo($sel_session);
	GetValidityDate($sel_session,$GetSnSrNo,$LevelId,'24',$CfFcId,$CoId,$sel_creamyDte,"Non Creamy Layer Validity",'sel_creamyDte');
}
elseif($_REQUEST['spcl_value']=='ChkBondedDt')
{
	$GetSnSrNo=GetSnSrNo($sel_session);
	GetValidityDate($sel_session,$GetSnSrNo,$LevelId,'25',$CfFcId,$CoId,$BondedDate,"Bonded",'BondedDate');
}
elseif($_REQUEST['spcl_value']=='ChkInternDt')
{
	$ArrayForLvel=array('3','4');
	if($clg_type=='1' and $LevelId!='5')
	{ 
		if($CfFcId!='11' and !in_array($LevelId,$ArrayForLvel))//09-11-2019
		{
			$GetSnSrNo=GetSnSrNo($sel_session);
			GetValidityDate($sel_session,$GetSnSrNo,$LevelId,'26',$CfFcId,$CoId,$InternDate,"Internship Complete",'InternDate');
		}
	}
}

?>

<script type="text/javascript">
	$(".chosen").chosen();
</script>
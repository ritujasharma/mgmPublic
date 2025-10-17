<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 500%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<!-- <script src="../js/choosen.js"></script> -->
<?

require_once("../shared/shared_files.php");
require_once("app_post.php");

$CommonLevelId=array("3","4","8");
$PGLevelId=array("3","4","8");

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
$stu_fname=strtoupper($stu_fname);
$stu_mname=strtoupper($stu_mname);
$stu_mothname=strtoupper($stu_mothname);
$stu_lname=strtoupper($stu_lname);
//$sel_session = get_val("select SnNo from Sessions where SnStatus='O' limit 1","SnNo");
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

$branch_name=get_val("select branch_name from ". TABLE_BRANCH ." where CfBrId='$Branch' and CfCoId='$CoId' limit 1","branch_name");
if($sel_nationality=='IN'){ $sel_cntry='101';}
if($sel_domi=='MS'){ $sel_state='21';}
////////for update icrregn table POST value Stored in array
//$PostValues=array($sel_session,$SnSrNo,'','','',$CgCode,$CgId,$CCoCode,$branch_name,'',$stu_fname,$stu_mname,$stu_mothname,$sel_gender,$stu_dob,$sel_stu_cate,$sel_nationality,$sel_cntry,'',$Addr1,'','','','','','','','','',$EmId,'','','','','','','',$adhaar,$sel_ph,'','','','','','','','',$last_updated,$voter,$sel_quota,$sel_domi,$sel_state,$admi_date,$sel_admi_cat,$cet_type,$cet_mark,$cet_per,$stu_lname,$txt_fname_mar,$txt_mname_mar,$txt_lname_mar,$txt_mothname_mar,$urdu_mk,$engl_mk,$phy_mark,$chem_mark,$bio_mark,$mark_pcb,$reg_elg_fee,$FcId,$CoId,'','','','',$SpclReservation,$txt_oth_res,$sel_org_donate,$txt_board,$sel_caste_cert,$sel_caste_val,$sel_creamy,$oth_details,'',$CourseJoining,$BirthPlace,$CouncilRgNo,$CouncilRgNo,$Councildate,$Councildate,$passing_month,$InServiceQuoto,$DegFromMuhs,$AquiredColg,$InternDate,$BondedStud,$BondedDate,$sel_stu_subcate,$InServiceTy,$sel_creamyDte);
$PostValues=array($sel_session,$SnSrNo,'','','',$CgCode,$CgId,$CCoCode,$branch_name,'',$stu_fname,$stu_mname,$stu_mothname,$sel_gender,$stu_dob,$sel_stu_cate,$sel_nationality,$sel_cntry,'',$Addr1,'','','','','','','','','',$EmId,'','','','','','','',$adhaar,$sel_ph,'','','','','','','','',$last_updated,$voter,$sel_quota,$sel_domi,$sel_state,$admi_date,$sel_admi_cat,$cet_type,$cet_mark,$cet_per,$stu_lname,$txt_fname_mar,$txt_mname_mar,$txt_lname_mar,$txt_mothname_mar,$urdu_mk,$engl_mk,$phy_mark,$chem_mark,$bio_mark,$mark_pcb,$reg_elg_fee,$FcId,$CoId,'','','','',$SpclReservation,$txt_oth_res,$sel_org_donate,$txt_board,$sel_caste_cert,$sel_caste_val,$sel_creamy,$oth_details,'',$CourseJoining,$BirthPlace,$Councildate,$Councildate,$passing_month,$InServiceQuoto,$BondedStud,$BondedDate,$sel_stu_subcate,$InServiceTy,$sel_creamyDte,$ISNRI);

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
	$FormNo=$_REQUEST['del_id'];//die();
	$login_id=$_SESSION['login_id'];
	$SqlGetMob="SELECT MobNo FROM `CtUserInfo` where UsrName in (SELECT uname FROM `CtLogin` WHERE `login_id` ='$login_id' )";
	$Mobile=get_val($SqlGetMob,"MobNo");
	$sql="update icrregnforms set MobileOtp='$otp' where FormNo='$FormNo' limit 1";
	$res=fexecute($sql);
	$fetch = farray_fetch($res);
	
		$Message=rawurlencode("Dear user, your OTP for delete the record is " . $otp ." From: MUHS, Nashik");
		TEXT_MSG($Mobile, $Message);?>

		<script type="text/javascript">
			ajax_combo3('stud_reg_formAjax.php','#app_list','#res','','.body_overlay','SubmitOtp','<? echo $FormNo;?>');
		</script> <?	
}

elseif($_REQUEST['spcl_value']=='SubmitOtp')
{ 
	$FormNo=$_REQUEST['del_id'];?>
	<script type="text/javascript"> $('#addBookDialog').modal('show'); //$('#addBookDialog').modal({backdrop: 'static', keyboard: false}) ;</script>
	<div class="modal fade" id="addBookDialog" data-keyboard="false" style="margin-top:150px"> 
	<div class="modal-dialog" id="DelModal" style="left:auto !important; width:80% !important; height:80% !important;">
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
	$FormNo=base64_decode($_REQUEST['HidFormNo']);
	$MobileOtp=$_REQUEST['MobileOtp'];
	$CgCode=$_SESSION['CgCode'];

	$sql="select CoCode,BatchNo,EMail,MobileOtp,uniq_id from icrregnforms where FormNo='$FormNo' limit 1";
	$res=fexecute($sql);
	$fetch = farray_fetch($res);
	$GetCoCode = $fetch['CoCode'];
	$GetSnNo = $fetch['BatchNo'];
	$EMail = $fetch['EMail'];
	$UniqId = $fetch['uniq_id'];
	$DbMobileOtp = $fetch['MobileOtp'];
	$querystring="sel_session=$sel_session&sel_level=$sel_level&sel_course=$sel_course&sel_branch=$sel_branch&EmId=$EmId";
	if($DbMobileOtp==$MobileOtp)
	{
		$sql_delete="delete from icrregnforms where FormNo='$FormNo' and uniq_id='$UniqId' limit 1";
		$res_delete=fexecute($sql_delete);

		$sql_doc_del="delete from doc_upload where FormNo='$FormNo' and uniq_id='$UniqId'";
		$res_doc_del=fexecute($sql_doc_del);

		$sql_login_del="delete FROM `CtLogin` where uname='$EMail' and role_id='R25' ";$res_login_del=fexecute($sql_login_del);
		$sql_update="update counter set counter=counter-1 where CSnNo='$GetSnNo' and CgCode='$CgCode' and CoCode='$GetCoCode' limit 1";
		$res_update=fexecute($sql_update);

		if($res_delete and $res_doc_del)
		{
			alert_sucess("stu_enrollement.php?$querystring", "Application of Student Deleted Successfully...!");exit();
		}
		else
		{
			alert_fail("stu_enrollement.php?$querystring", "Failed to Delete. Please Try Again...!!");exit();
		}
	}elseif($DbMobileOtp!=$MobileOtp)
	{
		alert_fail("stu_enrollement.php?$querystring", "OTP is Incorrect. Please Try Again...!");exit();
	}
	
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
	<label>If Aquired From MUHS ,College</label><?
		//echo $DegFromMuhs;die();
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
		sel_property("AquiredColg","select CgId,CgName from Colleges WHERE CfFcId='$faculty' and CfCgAffTo in ('0','1') and CfCgAffStat in ('CA','PA','NA','DU')",'CgId','CgName',$AquiredColg,'0','1','','form-control input-sm small chosen',$disabled); ?>
		<!-- <input type="hidden" name="HidDegFromMuhs" id="HidDegFromMuhs" value="<? echo $DegFromMuhs;?>">
		<input type="hidden" name="AquiredColg" id="AquiredColg" value="<? echo $AquiredColg;?>"> -->
		<?
	}
	elseif($DegFromMuhs=='2' and !empty($DegFromMuhs))
	{
		$AquiredColg=$CfCgId;
		sel_property("AquiredColg","select CgId,CgName from Colleges WHERE CfFcId='$faculty' and CfCgAffTo='1' and CgId='$CfCgId' limit 1",'CgId','CgName',$AquiredColg,'0','1','','form-control input-sm small chosen','disabled'); ?>
		<!-- <input type="hidden" name="HidDegFromMuhs" id="HidDegFromMuhs" value="<? echo $DegFromMuhs;?>">
		<input type="hidden" name="AquiredColg" id="AquiredColg" value="<? echo $CfCgId;?>"> --><?
	}
	elseif($DegFromMuhs=='3' and !empty($DegFromMuhs))
	{
		$AquiredColg='';
		sel_property("AquiredColg","select CgId,CgName from Colleges WHERE CfFcId='$faculty' and CfCgAffTo='1'",'CgId','CgName',$AquiredColg,'0','1','','form-control input-sm small chosen','disabled'); ?>
		<!-- <input type="hidden" name="HidDegFromMuhs" id="HidDegFromMuhs" value="<? echo $DegFromMuhs;?>">
		<input type="hidden" name="AquiredColg" id="AquiredColg" value="<? echo $AquiredColg;?>"> -->
		<?
	}
	elseif($DegFromMuhs=='')
	{
		$AquiredColg='';$DegFromMuhs='';
		sel_property("AquiredColg","select CgId,CgName from Colleges WHERE CfFcId='$faculty' and CfCgAffTo='1'",'CgId','CgName',$AquiredColg,'0','1','','form-control input-sm small chosen','disabled');?>
		<!-- <input type="hidden" name="HidDegFromMuhs" id="HidDegFromMuhs" value="">
		<input type="hidden" name="AquiredColg" id="AquiredColg" value=""> --><?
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
	//if($LevelId=='3')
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
{//echo $clg_type;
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
	}?>
	<label>Registration & Eligibility Fees</label>
	<input type="text" name="reg_elg_fee" class="form-control input-sm" id="reg_elg_fee" onkeypress="return isNumber(event)" placeholder="Enter Registration & Eligibility Fee" value="<?echo $reg_elg_fee;?>" readonly><?	
}
elseif($_REQUEST['spcl_value']=='QualiExam')
{
	$ValidArray=['Sel_CoId','QualiInternCompDt','UnivName','PassingDt'];
	foreach($ValidArray as $HtmlEle)
	{
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    sel_property("Sel_CoId","SELECT distinct c.CoId, f.CoName FROM CtElgCourseChild as c join Courses as f on c.CoId=f.CfCoId where c.ElgId='$GetElgId' and c.FcId='$QualiExam'",'CoId','CoName',$Sel_CoId,'1','0','350','form-control input-sm ','','ajax_combo3("stud_reg_formAjax.php","#stu_app","#DivQualiInternCompDt","",".body_overlay","QualiInternCompDt");');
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
	//echo $QualicourseLevel;
	if($QualicourseLevel=='2' and !empty($Sel_CoId)) ////for graduate Rgno is empty 
	{
		//$CouncilRgNo=""; comment 03-05-2019
		$CouncilRgNo=$CouncilRgNo;
		$readonly="readonly";
	}
	////counciling rgno same as rgno of qualification
	//elseif($QualicourseLevel!='2' and !empty($Sel_CoId) and ($QualicourseLevel!='1' and  $QualicourseLevel!='3' ))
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
		GetListOfCtStudQual($GetFormNo,$m_uniq_id,$mode);
		new_alert('fa fa-check','WARNING','Record Deleted Successfully...!', 'Red', 'close','','','',$Element);
		
	}else{
		new_alert('fa fa-warning','WARNING','Record Not Deleted Successfully...!', 'Red', 'close','','','',$Element);exit();
	}
}

elseif($_REQUEST['spcl_value']=='AddQuali')
{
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
	           GetListOfCtStudQual($GetFormNo,$m_uniq_id,$mode,$LevelId);
	           exit();
	        }
		}
		if(PARAM_CONFIG_MODE=="MUHS")
		{
			include 'StudRegValidation.php';
		}
		if($mode!='edit' and  $mode!='FacEdit')
		{
			//echo "string";
			GetUpdStuData($PostValues,$m_uniq_id,$GetFormNo);//////update function /////
		}
		elseif($mode=='edit' or $mode=='FacEdit')//20-06-2019
		{
			$sqlUpd="Update icrregnforms set IsMuhsStud='$DegFromMuhs', MuhsClgId='$AquiredColg'  where FormNo='$GetFormNo' and uniq_id='$m_uniq_id' limit 1";
    		$sql_res=fexecute($sqlUpd);
		}
		
		if(!empty($QualiYer)){ $PassingDt="|".$PassingDt."|".$QualiYer."|";}else{$PassingDt;}
		$Arrvalue=array('',$QualiExam,$Sel_CoId,$QualiInternCompDt,$UnivName,$PassingDt,$QualiRgNo,$m_uniq_id,$GetFormNo,$date);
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
	           GetListOfCtStudQual($GetFormNo,$m_uniq_id,$mode,$LevelId);
	           exit();
	        }
		}
		if(!empty($QualiYer)){ $PassingDt="|".$PassingDt."|".$QualiYer;}else{$PassingDt;}
		$Arrvalue=array('',$QualiExam,$Sel_CoId,$QualiInternCompDt,$UnivName,$PassingDt,$CouncilRgNo,$m_uniq_id,$GetFormNo,$date);
	}
	GetInsCtStudQual($GetFormNo,$m_uniq_id,$Arrvalue,$mode,$LevelId);
	
}

elseif($_REQUEST['spcl_value']=='FormSave')
{
	$FormNo=$chk_duplicate=get_val("select FormNo from icrregnforms where Mobile='$mob_no' and EMail='$email' and CfCoId='$CoId' and BirthDate='$txt_dob' limit 1","FormNo");
	$m_uniq_id=get_val("select uniq_id from " . TABLE_ICRREGN . " where FormNo='$chk_duplicate' limit 1","uniq_id"); 
	
	if(PARAM_CONFIG_MODE=="MUHS")
	{
		include 'StudRegValidation.php';
		$IsQualiDetails=get_val("select count(QualId) as num from CtStudQual where FormNo='$chk_duplicate' and UniqId='$m_uniq_id'","num");

		if($IsQualiDetails=='0' and (in_array($LevelId, $CommonLevelId)) and $LevelId!='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Add Qualifications Details...!', 'Red', 'close','','','','QualiExam');exit();
		}
	}
	if(PARAM_CONFIG_MODE=="DACSTU")
	{
		include 'FormValidation.php';
	}
	/////////////////////////////////Registration Form Validation End///////////////////////////////////////////
	
	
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
	//$sql_doc="select DocId, DocName from CtListDoc order by DocOrder";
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
			//if($voter=='Not Issued' and $DocId=='20'){$FileName=$DocId;}
			if($voter=='Upload Form C' and $DocId=='20'){$FileName=$DocId;}
			if($sel_caste_val=='2' and $DocId=='47'){$FileName=$DocId;}
			if($DegFromMuhs=='2' and $DocId=='46'){$FileName=$DocId;}//same
			if($DegFromMuhs=='3' and $DocId=='12'){$FileName=$DocId;} ///no 
			if($sel_admi_cat=='12' and $DocId=='63'){$FileName=$DocId;} ///no 

			if($FileName==$DocId)
			{
					$sql_insert="INSERT INTO `doc_upload`(`id`, `FormNo`, `RgNo`, `uniq_id`, `FileName`, `DocId`, `DocName`, `LastUpload`)
					VALUES ('','$GetFormNo','','$m_uniq_id','','$DocId','','$last_updated')";
					$res_insert=fexecute($sql_insert);
			}
		}	
	}
	
	
	unset($ArrDocId);
	
	if($sql_res)
	{
		/*$intake_cap_count=$intake_cap_count+1;
		$sql_counter="update counter set Counter='$intake_cap_count', CounterLock='0' where CSnNo='$sel_session' and CgCode='$CgCode' and CoCode='$CCoCode' and CounterFor='CAP' and CounterLock='$m_uniq_id' limit 1";
		$res_counter=fexecute($sql_counter);*/
		
		//Format Of Text Message...
		if($LevelId!='8')
		{
			$Message=rawurlencode("Dear user, your Username: " . $email ." and Password: ". $password ." From: Gondwana University, Gadchiroli");
			TEXT_MSG($mob_no, $Message);
		}
		alert_sucess("stu_enrollement.php?sel_course=$CoId&sel_session=$sel_session&sel_branch=$Branch&EmId=$EmId&sel_level=$LevelId", "Application Form Submitted Successfully...!");
	}
	else
	{
		/*$sql_lock1="update counter set CounterLock='0' where CSnNo='$sel_session' and CgCode='$CgCode' and CoCode='$CCoCode' and CounterFor='CAP' and CounterLock='$m_uniq_id' limit 1";
		$res_lock1=fexecute($sql_lock1);*/
		new_alert('fa fa-warning','WARNING',"Something Went Wrong. Failed To Save The Student Data...!", 'Red', 'close','','','',$Element);exit();
	}	
}

elseif($_REQUEST['spcl_value']=='FormSaveAvg')
{
	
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
		alert_sucess("stu_enrollement.php?sel_course=$CoId&sel_session=$sel_session&sel_branch=$Branch&EmId=$EmId&sel_level=$LevelId", "Application Form Submitted Successfully...!");
	}
	else
	{
		new_alert('fa fa-warning','WARNING',"Something Went Wrong. Failed To Save The Student Data...!", 'Red', 'close','','','',$Element);exit();
	}	
}
elseif($_REQUEST['spcl_value']=='UpdateForm')
{
	if(PARAM_CONFIG_MODE=="MUHS")
	{
		include 'StudRegValidation.php';
		$IsQualiDetails=get_val("select count(QualId) as num from CtStudQual where FormNo='$FormNo' and UniqId='$m_uniq_id'","num");

		if($IsQualiDetails=='0' and (in_array($LevelId, $CommonLevelId)) and $LevelId!='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Add Qualifications Details...!', 'Red', 'close','','','','QualiExam');exit();
		}
	}
	if(PARAM_CONFIG_MODE=="DACSTU")
	{
		include 'FormValidation.php';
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
	
	if($SameAddr=="Y")
	{
		$sel_cntry_p=$sel_cntry;
		$Addr1P=$Addr1;
		$Addr2P=$Addr2;
		$Addr3P=$Addr3;
		$PlaceP=$Place;
		$PinP=$Pin;
	}
	
	if($mode=='edit')
	{
		$PostValuesUpd=array($sel_session,$SnSrNo,$sel_gender,$stu_dob,$sel_nationality,$sel_cntry,$Addr1,$EmId,$adhaar,$sel_ph,$voter,$sel_quota,$sel_domi,$sel_state,$cet_type,$cet_mark,$cet_per,$stu_lname,$txt_fname_mar,$txt_mname_mar,$txt_lname_mar,$txt_mothname_mar,$urdu_mk,$engl_mk,$phy_mark,$chem_mark,$bio_mark,$mark_pcb,$reg_elg_fee,'','','',$SpclReservation,$txt_oth_res,$sel_org_donate,$txt_board,$sel_caste_cert,$sel_caste_val,$sel_creamy,$oth_details,'',$CourseJoining,$BirthPlace,$Councildate,$Councildate,$passing_month,$InServiceQuoto,$BondedDate,$sel_stu_subcate,$InServiceTy,$sel_creamyDte,$ISNRI,$DegFromMuhs,$mob_no,$InternDate,$last_updated,'yes',$CouncilRgNo,$CouncilRgNo,$PhyHandTyp,$LangId,$BldGrp,$sel_cntry_p,$SameAddr,$Addr2,$Addr3,$Place,$Pin,$Addr1P,$Addr2P,$Addr3P,$PlaceP,$PinP,$Marital);
	
		$valuesUpd=array("BatchNo","CfSnSrNo","Sex","BirthDate","Nation","Country","Addr1","EmId","Aadhar","PhyHand","CfVoterId","CfQuotaId","CfDomicile","CfState","CfCetType","CfCetMk","CfCetPer","CfLastName","CfFnameMar","CfMnameMar","CfLnameMar","CfMotherMar","CfUrduMk","CfEngliMk","CfPhyMk","CfChemMk","CfBioMk","CfPcbMk","CfRegElgFee","CfIsProv","CfEligiDate","CfProvPrnRmk","CfSpclRes","CfOthRes","CfOrgDonate","CfBoardName","CfCastCert","CfCastVal","CfCrmLayr","CfOthDetails","CfAdmForm","CfJoinDate","BirthPlace","StCouncilDate","CntCouncilDate","NeetYop","InSrvcQuota","BondDt","SubCatId","InSrvcQuotaTyp","CfCrmLayrDate","ISNRI","IsMuhsStud","Mobile","InternCompDt","LastUpdate","stage1","CntCouncilRgNo","StCouncilRgNo","PhyHandTyp","LangId","BldGrp","CountryP","SameAddr","Addr2","Addr3","Place","Pin", "Addr1P", "Addr2P", "Addr3P", "PlaceP", "PinP","Marital");
	}
	if($mode=='FacEdit')
	{
		$PostValuesUpd=array($sel_session,$SnSrNo,$sel_gender,$stu_dob,$sel_nationality,$sel_cntry,$Addr1,$EmId,$adhaar,$sel_ph,$voter,$sel_quota,$sel_domi,$sel_state,$cet_type,$cet_mark,$cet_per,$stu_lname,$txt_fname_mar,$txt_mname_mar,$txt_lname_mar,$txt_mothname_mar,$urdu_mk,$engl_mk,$phy_mark,$chem_mark,$bio_mark,$mark_pcb,$reg_elg_fee,'','','',$SpclReservation,$txt_oth_res,$sel_org_donate,$txt_board,$sel_caste_cert,$sel_caste_val,$sel_creamy,$oth_details,'',$CourseJoining,$BirthPlace,$Councildate,$Councildate,$passing_month,$InServiceQuoto,$BondedDate,$sel_stu_subcate,$InServiceTy,$sel_creamyDte,$ISNRI,$DegFromMuhs,$mob_no,$InternDate,$CouncilRgNo,$CouncilRgNo,$stu_fname,$stu_mname,$stu_mothname,$sel_admi_cat,$txt_email,$admi_date,$sel_stu_cate,'yes','yes',$PhyHandTyp,$LangId,$BldGrp,$sel_cntry_p,$SameAddr,$Addr2,$Addr3,$Place,$Pin,$Addr1P,$Addr2P,$Addr3P,$PlaceP,$PinP,$Marital);
		
		$valuesUpd=array("BatchNo","CfSnSrNo","Sex","BirthDate","Nation","Country","Addr1","EmId","Aadhar","PhyHand","CfVoterId","CfQuotaId","CfDomicile","CfState","CfCetType","CfCetMk","CfCetPer","CfLastName","CfFnameMar","CfMnameMar","CfLnameMar","CfMotherMar","CfUrduMk","CfEngliMk","CfPhyMk","CfChemMk","CfBioMk","CfPcbMk","CfRegElgFee","CfIsProv","CfEligiDate","CfProvPrnRmk","CfSpclRes","CfOthRes","CfOrgDonate","CfBoardName","CfCastCert","CfCastVal","CfCrmLayr","CfOthDetails","CfAdmForm","CfJoinDate","BirthPlace","StCouncilDate","CntCouncilDate","NeetYop","InSrvcQuota","BondDt","SubCatId","InSrvcQuotaTyp","CfCrmLayrDate","ISNRI","IsMuhsStud","Mobile","InternCompDt","CntCouncilRgNo","StCouncilRgNo","Name","Father","Mother","CfAdmiCate","EMail","CfAdmiDate","Caste","stage2","stage3","PhyHandTyp","LangId","BldGrp","CountryP","SameAddr","Addr2","Addr3","Place","Pin", "Addr1P", "Addr2P", "Addr3P", "PlaceP", "PinP","Marital");
	}
	



	if($InServiceQuoto!='1')
	{ 
		array_push($PostValuesUpd,$BondedStud);
		array_push($valuesUpd,"BondStud");
	} 

	//if($DegFromMuhs=='1')
	//{
		//array_push($PostValues,$AquiredColg);
		//array_push($values1,"MuhsClgId");
	//}

	$DocCondi=GetAsignDocCondi($sel_session,$CoId,$LevelId);
	$sql_Compdoc="select distinct l.DocId, l.DocName from CtListDoc as l join CtAsignDoc as a on l.DocId=a.DocId where $DocCondi  and DocIsDel='1'  order by a.DocOrder";
	$res_Compdoc=fexecute($sql_Compdoc);
	unset($data_Compdoc);
	unset($CompuDocId);
	while($data_Compdoc=farray_fetch($res_Compdoc))
	{
		$CompuDocId[]=$data_Compdoc['DocId'];
	}

	
	$sql_doc="select distinct l.DocId, l.DocName from CtListDoc as l join CtAsignDoc as a on l.DocId=a.DocId where $DocCondi   order by a.DocOrder";
	$res_doc=fexecute($sql_doc);
	unset($data_doc);
	while($data_doc=farray_fetch($res_doc))
	{
		$DocId=$data_doc['DocId'];
		$DocName=$data_doc['DocName'];
		
		$last_updated=date("Y-m-d h:i:s");
		//$ChkDupli=get_val("select count(*) as num from doc_upload where FormNo='$FormNo' and uniq_id='$m_uniq_id' and DocId='$DocId' and FileName='' limit 1","num");
		$ChkDupli=get_val("select count(*) as num from doc_upload where FormNo='$FormNo' and uniq_id='$m_uniq_id' and DocId='$DocId' limit 1","num");
		if($ChkDupli =='0')
		{
			if($sel_caste_cert=='1' and $DocId=='3'){$FileName=$DocId;}
			if($sel_caste_cert=='0' and $DocId=='3'){$FileName=$DocId;}
			if($sel_caste_val=='1'  and $DocId=='4'){$FileName=$DocId;}
			if($sel_caste_val=='0'  and $DocId=='4'){$FileName=$DocId;}
			if($sel_creamy=='1'  and $DocId=='15'){$FileName=$DocId;}
			if($sel_creamy=='0'  and $DocId=='15'){$FileName=$DocId;}
			
			if($sel_ph=='y' and $DocId=='19'){  	$FileName=$DocId;}
			

			if($InServiceQuoto=='1' and $DocId=='42'){  $FileName=$DocId;}
			if($InServiceQuoto=='1' and $DocId=='43'){ $FileName=$DocId;}
			if($InServiceQuoto=='1' and $DocId=='44'){ $FileName=$DocId;}
			if($InServiceQuoto=='1' and $DocId=='45'){ $FileName=$DocId;}
			//if($voter=='Not Issued' and $DocId=='20'){$FileName=$DocId;}
			if($voter=='Upload Form C' and $DocId=='20'){$FileName=$DocId;}
			if($sel_caste_val=='2' and $DocId=='47'){$FileName=$DocId;}
			if($DegFromMuhs=='2' and $DocId=='46'){$FileName=$DocId;}
			if($DegFromMuhs=='3' and $DocId=='12'){$FileName=$DocId;}
			if($FileName==$DocId)
			{
				$sql_insert="INSERT INTO `doc_upload`(`id`, `FormNo`, `RgNo`, `uniq_id`, `FileName`, `DocId`, `DocName`, `LastUpload`)
					VALUES ('','$FormNo','','$m_uniq_id','','$DocId','','$last_updated')"; echo "<br>";
					$res_insert=fexecute($sql_insert);
			}
			if(in_array($DocId, $CompuDocId))
			{
				$sql_insert="INSERT INTO `doc_upload`(`id`, `FormNo`, `RgNo`, `uniq_id`, `FileName`, `DocId`, `DocName`, `LastUpload`)
				VALUES ('','$FormNo','','$m_uniq_id','','$DocId','','$last_updated')"; echo "<br>";
				$res_insert=fexecute($sql_insert);
			}
			
		}
		elseif($ChkDupli > '0')
		{
			$FileNameDel='';
			if($sel_ph!='y' and $DocId=='19'){	$FileNameDel=$DocId;	}
			if($InServiceQuoto!='1' and $DocId=='42'){  $FileNameDel=$DocId;}
			if($InServiceQuoto!='1' and $DocId=='43'){ $FileNameDel=$DocId;}
			if($InServiceQuoto!='1' and $DocId=='44'){ $FileNameDel=$DocId;}
			if($InServiceQuoto!='1' and $DocId=='45'){ $FileNameDel=$DocId;}
			//if($voter=='Not Issued' and $DocId=='20'){$FileName=$DocId;}
			if($voter!='Upload Form C' and $DocId=='20'){$FileNameDel=$DocId;}
			if($sel_caste_val!='2' and $DocId=='47'){$FileNameDel=$DocId;}
			if($DegFromMuhs!='2' and $DocId=='46'){$FileNameDel=$DocId;}
			if($DegFromMuhs!='3' and $DocId=='12'){$FileNameDel=$DocId;}

			if(!empty($FileNameDel))
			{
				$sqldel="delete from doc_upload where FormNo='$FormNo' and uniq_id='$m_uniq_id' and DocId='$FileNameDel' and FileName='' limit 1";
				$res_del=fexecute($sqldel);
			}
			
		}
				
	}

    foreach ($PostValuesUpd as $key => $val) 
    {
        $i[]=$valuesUpd[$key]."='".$val."'";
    }
    $updString=implode(',', $i);
    if($mode=='FacEdit')
	{
		$FetOldEmail=get_val("select EMail from icrregnforms  where FormNo='$FormNo' and uniq_id='$m_uniq_id' limit 1","EMail");
	}
    $sqlUpd="Update icrregnforms set $updString where FormNo='$FormNo' and uniq_id='$m_uniq_id' limit 1";
    $sql_res=fexecute($sqlUpd);
	if($sql_res)
	{
		//new_alert('fa fa-Sucess','WARNING',"Application Form Submitted Successfully...!", 'Red', 'close','','','',$Element);
		if($mode=='FacEdit')
		{
			$UpdLogin="update CtLogin set uname='$txt_email' where uname='$FetOldEmail' and role_id='R25' limit 1";
			$ResUpdLogin=farray_fetch(fexecute($UpdLogin));
		}
		$sqlGetInfo="select EMail,Mobile from  icrregnforms where FormNo='$FormNo' and uniq_id='$m_uniq_id' limit 1";
		$RessqlGetInfo=fexecute($sqlGetInfo);
		$DataGetInfo=farray_fetch($RessqlGetInfo);
		$mob_no=$DataGetInfo['Mobile'];
		$EMail=$DataGetInfo['EMail'];
		$password=base64_decode(get_val("select upass from CtLogin where uname='$EMail' limit 1","upass"));


		if($LevelId!='8')
		{
			$Message=rawurlencode("Dear user, your Username: " . $EMail ." and Password: ". $password ." From: MUHS.edu.in");
			//TEXT_MSG($mob_no, $Message);
		}
		?><script type="text/javascript">
			alert("Application Form Submitted Successfully...!");
			window.close();
		</script><?
		//alert_sucess("stu_enrollement.php?sel_course=$CoId&sel_session=$sel_session&sel_branch=$Branch&EmId=$EmId&sel_level=$LevelId", "Application Form Submitted Successfully...!");
		exit();
	}
	else
	{
		new_alert('fa fa-warning','WARNING',"Something Went Wrong. Failed To Save The Student Data...!", 'Red', 'close','','','',$Element);exit();
	}	
}
elseif($_REQUEST['spcl_value']=='UpdPhotoSign')
{
	if($m_uniq_id!='')
	{
		$path="../uploads/".$m_uniq_id;
		if(!file_exists($path))
		{
			mkdir($path,0777);
		}

		$document=$_FILES['ProfImg']['name'];
		$document_sign=$_FILES['SignImg']['name'];
		
		if($document!="")
		{
			$ext=pathinfo($document, PATHINFO_EXTENSION);

			if($ext!='')
			{
				$FileName="PROF_".$m_uniq_id.".".$ext;
			}
			else
			{
				$FileName='';
			}

			$FileName_Final="../uploads/".$m_uniq_id."/".$FileName;
			move_uploaded_file($_FILES['ProfImg']['tmp_name'], $FileName_Final);

			$DocFilePath=$FileName;
		}
		else
		{
			$DocFilePath=get_val("select ProfImg from icrregnforms where uniq_id='$m_uniq_id' limit 1","ProfImg");
		}
		
		if($document_sign!="")
		{
			$ext=pathinfo($document_sign, PATHINFO_EXTENSION);

			if($ext!='')
			{
				$FileName1="SIGN_".$m_uniq_id.".".$ext;
			}
			else
			{
				$FileName1='';
			}

			$FileName_Final1="../uploads/".$m_uniq_id."/".$FileName1;
			move_uploaded_file($_FILES['SignImg']['tmp_name'], $FileName_Final1);

			$DocFilePath1=$FileName1;
		}
		else
		{
			$DocFilePath1=get_val("select SignImg from icrregnforms where uniq_id='$m_uniq_id' limit 1","SignImg");
		}
		
		$UpdIcr="update icrregnforms set ProfImg='$DocFilePath', SignImg='$DocFilePath1' where uniq_id='$m_uniq_id' limit 1";
		$ResUpdIcr=fexecute($UpdIcr);
	}
}
elseif($_REQUEST['spcl_value']=='State')
{
	select_district("1",$required,$size,"form-control input-sm",$disabled,"1",'ajax_combo3("stud_reg_formAjax.php","#stu_app","#DivTown","",".body_overlay","District");',"1","Addr2","",$sel_state);
}
elseif($_REQUEST['spcl_value']=='District')
{
	$condition=" where CfTnDsId='$Addr2'";
	select_town("",$required,$size,"form-control input-sm",$disabled,$condition,$onclick,"Addr3","Tehsil");
}
elseif($_REQUEST['spcl_value']=='StateP')
{
	select_district("1",$required,$size,"form-control input-sm",$disabled,"1",'ajax_combo3("stud_reg_formAjax.php","#stu_app","#DivTownP","",".body_overlay","DistrictP");',"1","Addr2P","",$sel_state_p);
}
elseif($_REQUEST['spcl_value']=='DistrictP')
{
	$conditionp=" where CfTnDsId='$Addr2P'";
	select_town("",$required,$size,"form-control input-sm",$disabled,$conditionp,$onclick,"Addr3P","Tehsil");
}
elseif($_REQUEST['spcl_value']=='District_Spl')
{
	$conditionp=" where CfTnDsId='$Addr2'";
	select_town("",$required,$size,"form-control input-sm",$disabled,$conditionp,$onclick,"Addr3P","Tehsil");
	?><script>$("#Addr3P").val($("#Addr3").val());$("#Addr3P").prop("disabled",true);</script><?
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
		$response=GenratePRNNo($sel_session,$sel_course,$CounterFor,$Approve,$ArrUniqid,$ApprovStat,$LevelId,$provi_rem,$is_provi);
		$res=$response[0];	
		if($res)
		{
			alert_sucess("GenratePrn.php?sel_course=$CoId&sel_session=$sel_session&sel_level=$LevelId&sel_faculty=$faculty", "Profile Approved Successfully With PRNo. Generation...!!");exit();
		}
		else
		{
			alert_fail("GenratePrn.php?sel_course=$CoId&sel_session=$sel_session&sel_level=$LevelId&sel_faculty=$faculty", "OOPS Something Went Wrong...!");exit();
		}
		
	}
}
?>
<script type="text/javascript">
	$(".chosen").chosen();
</script>
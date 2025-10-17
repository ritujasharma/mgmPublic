<?php
require_once("../shared/shared_files.php");
if(PARAM_CONFIG_MODE=='MGM')
{
	include("stud_reg_form_save_mgm.php");
	exit();
}

require_once("app_post.php");
$cid=$_SESSION['cid'];
$CgCode=$_SESSION['CgCode'];
$CgId=$_SESSION['CgId'];
$CgName=$_SESSION['CgName'];
$stu_login=$_SESSION['sroleid'];
$col_login=$_SESSION['croleid'];
$fact_login=$_SESSION['froleid']; /*Faculty incharge*/
$scrut_login=$_SESSION['scroleid']; /*Scrutinizer of university*/
$hod_login=$_SESSION['hroleid']; /*Hod of university*/
$sid=$_SESSION['FormNo']; /*for student session use*/
$uniq=get_val("select uniq_id from " . TABLE_ICRREGN . " where FormNo='$sid' limit 1","uniq_id");
$CCoCode=get_val("Select CoCode from " . TABLE_COURSES . " where CfCoId='$CoId'","CoCode");
$FcId=$_SESSION['CfFcId']; /* To know faculty of the college */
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

$sel_session = get_val("select SnNo from Sessions where SnStatus='O' limit 1","SnNo");
date_default_timezone_set('Asia/Kolkata');
$end_time=date('Y-m-d');

if($mode!="update")
{
	//cuorse level cutoff date
	$CutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$sel_session' and CoId='$CoId' and CTypeId='0' and CfCgId='0' limit 1","CutoffDate");

	//college type level cut off date
	$ClgTypCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$sel_session' and CoId='$CoId'  and CTypeId='$CfCgType' and CfCgId='0' limit 1","CutoffDate");
	if($ClgTypCutOffDate!='')
	{
		$CutOffDate = $ClgTypCutOffDate;
	}

	//college level cut off date
	$ClgCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$sel_session' and CoId='$CoId'  and CTypeId='$CfCgType' and CfCgId='$CgId' limit 1","CutoffDate");
	if($ClgCutOffDate!='')
	{
		$CutOffDate = $ClgCutOffDate;
	}

	if(strtotime($end_time)>strtotime($CutOffDate) and $CutOffDate!="")
	{
		alert_fail("stu_enrollement.php","Form Filling Cutoff Date Is Closed...!!");
		exit();
	}
	elseif($CutOffDate=="")
	{
		alert_fail("stu_enrollement.php","Form Filling Is Not Opened For This Course. Please Contact To MUHS...!!");
		exit();
	}
	
	if($col_login){
		$approval_status='C';
		$rmk='CfClgRmk';
		$rmk_by='C';
	}
	elseif($fact_login){
		$approval_status='CF';
		$rmk='CfFacInchargeRmk';
		$rmk_by='F';
	}
	elseif($scrut_login){
		$approval_status='CFS';
		$rmk='CfScrutRmk';
		$rmk_by='S';
	}
	elseif($hod_login){
		$approval_status='CFSH';
		$rmk='CfHodRmk';
		$rmk_by='H';
	}
}


$SpclRes="ABC";
if($ChkDef!=''){ $SpclRes=$SpclRes."|".$ChkDef;}
if($ChkPwd!=''){ $SpclRes=$SpclRes."|".$ChkPwd;}
if($ChkHa!=''){ $SpclRes=$SpclRes."|".$ChkHa;}
if($ChkMkb!=''){ $SpclRes=$SpclRes."|".$ChkMkb;}
if($ChkOth!=''){ $SpclRes=$SpclRes."|".$ChkOth;}


function randomPassword(){
	$alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
	$pass = array();
	$alphaLength = strlen($alphabet) - 1;
	for ($i = 0; $i < 6; $i++) {
		$n = rand(0, $alphaLength);
		$pass[] = $alphabet[$n];
	}
	return implode($pass);
}

if($_SERVER["REQUEST_METHOD"]=="POST" and $mode=="update")
{
	if($sel_nationality=='IN'){$sel_cntry='101';}
	if($sel_domi=='MS'){$sel_state='21';}
	
	$stu_dob=implode("-", array_reverse(explode("/", $stu_dob)));
	$admi_date=implode("-", array_reverse(explode("/", $admi_date)));
	
	$stu_fname=strtoupper($stu_fname);
	$stu_mname=strtoupper($stu_mname);
	$stu_mothname=strtoupper($stu_mothname);
	$stu_lname=strtoupper($stu_lname);
	if($txt_oth_res==''){$txt_oth_res="Not Mentioned";}

	$Branch=get_val("select CfBrId from branch where CfCoId='$CoId' and IsActive='1' limit 1","CfBrId");
	$EmId=get_val("select EmId from Exams where CfCoId='$CoId' and CfBrId='$Branch' and EmSrNo='1' limit 1","EmId");
	$SnSrNo=GetSnSrNo($sel_session);
	
	$path="../uploads/".$uniq;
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
			$FileName="PROF_".$uniq.".".$ext;
		}
		else
		{
			$FileName='';
		}

		$FileName_Final="../uploads/".$uniq."/".$FileName;
		move_uploaded_file($_FILES['ProfImg']['tmp_name'], $FileName_Final);

		$DocFilePath=$FileName;
	}
	else{
		$DocFilePath=get_val("select ProfImg from icrregnforms where uniq_id='$uniq' limit 1","ProfImg");
	}
	
	if($document_sign!="")
	{
		$ext=pathinfo($document_sign, PATHINFO_EXTENSION);

		if($ext!='')
		{
			$FileName1="SIGN_".$uniq.".".$ext;
		}
		else
		{
			$FileName1='';
		}

		$FileName_Final1="../uploads/".$uniq."/".$FileName1;
		move_uploaded_file($_FILES['SignImg']['tmp_name'], $FileName_Final1);

		$DocFilePath1=$FileName1;
	}
	else{
		$DocFilePath1=get_val("select SignImg from icrregnforms where uniq_id='$uniq' limit 1","SignImg");
	}
	
	
	$UpdIcr="update icrregnforms set Name='$stu_fname', Father='$stu_mname', Mother='$stu_mothname', CfLastName='$stu_lname', Sex='$sel_gender', BirthDate='$stu_dob', app_date='$last_updated', Aadhar='$adhaar', PhyHand='$sel_ph', CfVoterId='$voter', CfQuotaId='$sel_quota', CfDomicile='$sel_domi', CfState='$sel_state', CfAdmiDate='$admi_date', Caste='$sel_stu_cate', CfAdmiCate='$sel_admi_cat', CfCetType='$cet_type', CfCetMk='$cet_mark', CfFnameMar='$txt_fname_mar', CfMnameMar='$txt_mname_mar', CfLnameMar='$txt_lname_mar', CfMotherMar='$txt_mothname_mar', CfUrduMk='$urdu_mk', CfEngliMk='$engl_mk', CfPhyMk='$phy_mark', CfChemMk='$chem_mark', CfBioMk='$bio_mark', CfPcbMk='$mark_pcb', CfRegElgFee='$reg_elg_fee', Nation='$sel_nationality', Country='$sel_cntry', CfSpclRes='$SpclRes', CfOrgDonate='$sel_org_donate', CfBoardName='$txt_board', CfCetPer='$cet_per', CfCastCert='$sel_caste_cert', CfCastVal='$sel_caste_val', CfCrmLayr='$sel_creamy', Addr1='$Addr1', CfOthRes='$txt_oth_res', CfOthDetails='$oth_details', ProfImg='$DocFilePath', SignImg='$DocFilePath1' where FormNo='$sid' limit 1";
	$ResUpdIcr=fexecute($UpdIcr);
	
	if($ResUpdIcr)
	{
		alert_sucess("stud_reg_form.php", "Application Form Updated Successfully...!");
	}
	else
	{
		alert_fail("stud_reg_form.php", "Something Went Wrong. Failed To Update Application Form...!");
	}
}

if($_SERVER["REQUEST_METHOD"]=="POST" and $mode!="update")
//if($_REQUEST['spcl_value']=='save' and $mode!="update")
{
	$chk_duplicate=get_val("select FormNo from icrregnforms where Mobile='$mob_no' or EMail='$email' or Aadhar='$adhaar' limit 1","FormNo");
	if($chk_duplicate!='')
	{
		alert_fail("stud_reg_form.php?mode=add", "Duplicate Mobile Number / Email Id / Aadhaar No Found...!");
		exit();
	}
		
		if($sel_nationality=='IN'){$sel_cntry='101';}
		if($sel_domi=='MS'){$sel_state='21';}
		$password = randomPassword();
		$enc_password = base64_encode($password);
		$m_uniq_id=get_guid(false);
		$stu_dob=implode("-", array_reverse(explode("/", $stu_dob)));
		$admi_date=implode("-", array_reverse(explode("/", $admi_date)));
		
		$loop=1;
		for($z=0; $z < $loop; $z++)
		{
			$sql_lock="update counter set CounterLock='$m_uniq_id' where CSnNo='$sel_session' and CgCode='$CgCode' and CoCode='$CCoCode' and CounterFor='CAP' and CounterLock='0' limit 1";
			$res_lock=fexecute($sql_lock);
			if(mysqli_affected_rows($conn)>0)
			{
				$loop=$z;
			}
			elseif(mysqli_affected_rows($conn)==0)
			{
				$loop++;
			}
		}
		
		//Intake Counter
		$intake_cap_count=get_val("select count(FormNo) as Counter from " . TABLE_ICRREGN . " where CgCode='$CgCode' and CoCode='$CCoCode' and BatchNo='$sel_session' limit 1","Counter");
		
		//Available Intake Assigned...
		$ActIntake=get_val("select Intake from cocolleges where CCgCode='$CgCode' and CCoCode='$CCoCode' and SnNo='$sel_session' limit 1","Intake");
		if($intake_cap_count>=$ActIntake)
		{
			$sql_lock1="update counter set CounterLock='0' where CSnNo='$sel_session' and CgCode='$CgCode' and CoCode='$CCoCode' and CounterFor='CAP' and CounterLock='$m_uniq_id' limit 1";
			$res_lock1=fexecute($sql_lock1);
			alert_fail("stu_enrollement.php", "Sorry, Intake Capacity Over For This Course...!");
			exit();
		}
		
		$stu_fname=strtoupper($stu_fname);
		$stu_mname=strtoupper($stu_mname);
		$stu_mothname=strtoupper($stu_mothname);
		$stu_lname=strtoupper($stu_lname);
		if($txt_oth_res==''){$txt_oth_res="Not Mentioned";}

		$Branch=get_val("select CfBrId from branch where CfCoId='$CoId' and IsActive='1' limit 1","CfBrId");
		$EmId=get_val("select EmId from Exams where CfCoId='$CoId' and CfBrId='$Branch' and EmSrNo='1' limit 1","EmId");
		$SnSrNo=GetSnSrNo($sel_session);

		$sql="insert into " . TABLE_ICRREGN . " (CfSnSrNo,EmId,BatchNo,CgCode,CgId,CoCode,Branch,Name,Father,Mother,CfLastName,Sex,BirthDate,EMail,Mobile,app_date,Aadhar,PhyHand,CfVoterId,CfQuotaId,CfDomicile,CfState,CfAdmiDate,Caste,CfAdmiCate,CfCetType,CfCetMk,CfFnameMar,CfMnameMar,CfLnameMar,CfMotherMar,password,uniq_id,CfUrduMk,CfEngliMk,CfPhyMk,CfChemMk,CfBioMk,CfPcbMk,CfRegElgFee,CfCoId,CfFcId,Nation,Country,CfSpclRes,CfOrgDonate,CfBoardName,CfCetPer,CfCastCert,CfCastVal,CfCrmLayr,Addr1,CfOthRes,CfOthDetails) values ('$SnSrNo','$EmId','$sel_session','$CgCode','$CgId','$CCoCode','$Branch','$stu_fname','$stu_mname','$stu_mothname','$stu_lname','$sel_gender','$stu_dob','$email','$mob_no','$last_updated','$adhaar','$sel_ph','$voter','$sel_quota','$sel_domi','$sel_state','$admi_date','$sel_stu_cate','$sel_admi_cat','$cet_type','$cet_mark','$txt_fname_mar','$txt_mname_mar','$txt_lname_mar','$txt_mothname_mar','$enc_password','$m_uniq_id','$urdu_mk','$engl_mk','$phy_mark','$chem_mark','$bio_mark','$mark_pcb','$reg_elg_fee','$CoId','$FcId','$sel_nationality','$sel_cntry','$SpclRes','$sel_org_donate','$txt_board','$cet_per','$sel_caste_cert','$sel_caste_val','$sel_creamy','$Addr1','$txt_oth_res','$oth_details')";//die();
		$sql_res=fexecute($sql);
		
		$InsLogin="insert into CtLogin (`uname`, `upass`, `role_id`) values ('$email','$enc_password','R25')";
		$ResLogin=fexecute($InsLogin);

		$GetFormNo=get_val("select FormNo from " . TABLE_ICRREGN . " where uniq_id='$m_uniq_id' limit 1","FormNo");
		$sql_doc="select DocId, DocName from CtListDoc order by DocOrder";
		$res_doc=fexecute($sql_doc);
		while($data_doc=farray_fetch($res_doc))
		{
			$DocId=$data_doc['DocId'];
			$DocName=$data_doc['DocName'];
			$var='checkbox_'.$DocId;
			$FileName=$_POST[$var];
			if($sel_caste_cert=='1' and $DocId=='3'){$FileName=$DocId;}
			if($sel_caste_val=='1'  and $DocId=='4'){$FileName=$DocId;}
			if($sel_creamy=='1'  and $DocId=='15'){$FileName=$DocId;}
			if($sel_ph=='y' and $DocId=='19'){$FileName=$DocId;}
			if($voter=='Not Issued' and $DocId=='20'){$FileName=$DocId;}
			if($FileName==$DocId and !in_array($DocId,$UpDocId))
			{
				$sql_insert="INSERT INTO `doc_upload`(`id`, `FormNo`, `RgNo`, `uniq_id`, `FileName`, `DocId`, `DocName`, `LastUpload`)
				VALUES ('','$GetFormNo','','$m_uniq_id','','$DocId','','$last_updated')";
				$res_insert=fexecute($sql_insert);
			}
		}

		if($sql_res)
		{
			$intake_cap_count=$intake_cap_count+1;
			$sql_counter="update counter set Counter='$intake_cap_count', CounterLock='0' where CSnNo='$sel_session' and CgCode='$CgCode' and CoCode='$CCoCode' and CounterFor='CAP' and CounterLock='$m_uniq_id' limit 1";
			$res_counter=fexecute($sql_counter);
			
			//Format Of Text Message...
			$Message=rawurlencode("Congratulations ".$stu_fname." ".$stu_lname.", you have successfully registered. Your username is ". $email ." and password is: ". $password .". Keep this information for further reference or login. From: ". MSG_SENDER .".");
			//Function To Send Text Message...
			TEXT_MSG($mob_no, $Message);
			
			alert_sucess("stu_enrollement.php?sel_course=$CoId&sel_session=$sel_session", "Application Form Submitted Successfully...!");
		}
		else
		{
			$sql_lock1="update counter set CounterLock='0' where CSnNo='$sel_session' and CgCode='$CgCode' and CoCode='$CCoCode' and CounterFor='CAP' and CounterLock='$m_uniq_id' limit 1";
			$res_lock1=fexecute($sql_lock1);
			alert_fail("stu_enrollement.php", "Something Went Wrong. Failed To Save The Student Data...!");
		}
}
F_db_close($conn);?>
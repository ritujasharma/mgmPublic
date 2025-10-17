<?php
extract($_POST);
require_once("../shared/shared_files.php");

date_default_timezone_set('Asia/Kolkata');
$end_time=date('Y-m-d');
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }
$ArrOfPostVariables=$_POST;
$sql_keywords=array("SELECT","INSERT","UPDATE","DELETE","LIKE","OR","=","ALTER","TRUNCATE","ALERT","DROP","CREATE"); 

foreach($ArrOfPostVariables as $SInjElem)
{
	$ChkInjeValue=$SInjElem;
	$ChkInjeUpperValue=strtoupper($ChkInjeValue);
	$message="SQL Injection : Invalid Keyword Found In : ".$SInjElem."";
	$m_pos=strpos($ChkInjeUpperValue,"==");
	$m_pos2=strpos($ChkInjeUpperValue,"=>");
	$m_pos3=strpos($ChkInjeUpperValue,"==");
	if($ChkInjeValue != strip_tags($ChkInjeValue))
	{
		alert_fail("stud_reg_form.php", $message);exit();
	}
	if($m_pos==true and $m_pos2!=true and $m_pos3!=true)
	{
		alert_fail("stud_reg_form.php", $message);exit();
	}
	$string_expld=explode(" ",$ChkInjeUpperValue);
	$result=array_intersect($string_expld,$sql_keywords);
	if(!$result=="")
	{
		alert_fail("stud_reg_form.php", $message);exit();
	}	
}
if($_SERVER["REQUEST_METHOD"]=="POST")
{

	if($sel_nationality=='IN'){$sel_cntry='101';}
	if($sel_domi=='MS'){$sel_state='21';}
	$stu_dob=implode("-", array_reverse(explode("/", $txt_dob)));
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
		$mimeCertificate = ChkFileExt($_FILES['ProfImg']['tmp_name']);
		if(!empty($mimeCertificate))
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
		else
		{
			if($m_mode!='admin')
			{
				alert_sucess("stud_reg_form.php", "Invalid file type...!");die();
			}
			elseif($m_mode=='admin')
			{
				alert_sucess("stud_reg_form.php?A=".base64_encode($FormNo)."&mode=admin", "Invalid file type...!");die();
			}
		}
		
	}
	else
	{
		$DocFilePath=get_val("select ProfImg from icrregnforms where uniq_id='$uniq' limit 1","ProfImg");
	}
	
	if($document_sign!="")
	{
		$mimeCertificate_sign = ChkFileExt($_FILES['SignImg']['tmp_name']);
		if(!empty($mimeCertificate_sign))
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
		else
		{
			if($m_mode!='admin')
			{
				alert_sucess("stud_reg_form.php", "Invalid file type...!");die();
			}
			elseif($m_mode=='admin')
			{
				alert_sucess("stud_reg_form.php?A=".base64_encode($FormNo)."&mode=admin", "Invalid file type...!");die();
			}
		}
		
	}
	else
	{
		$DocFilePath1=get_val("select SignImg from icrregnforms where uniq_id='$uniq' limit 1","SignImg");
	}
	$last_updated = date('Y-m-d h:m:s');
	$MobileUpdate='';
	if(!empty($txt_mob_no))
	{
		$MobileUpdate=",Mobile='$txt_mob_no'";
	}
	$UpdIcr="update icrregnforms set app_date='$last_updated', ProfImg='$DocFilePath', SignImg='$DocFilePath1' $MobileUpdate where FormNo='$FormNo' limit 1";
	if($m_mode=='admin')
	{
		$UpdIcr="update icrregnforms set Name='$stu_fname', Father='$stu_mname', Mother='$stu_mothname', CfLastName='$stu_lname', BirthDate='$stu_dob', Mobile='$txt_mob_no', app_date='$last_updated', ProfImg='$DocFilePath', SignImg='$DocFilePath1' where FormNo='$FormNo' limit 1";
		change_log($login_id,$UpdIcr,$FormNo,'PersonalInfoChange');
	}
	$ResUpdIcr=fexecute($UpdIcr);
	
	if($ResUpdIcr and $m_mode!='admin')
	{
		alert_sucess("stud_reg_form.php", "Application Form Updated Successfully...!");
	}
	elseif($ResUpdIcr and $m_mode=='admin')
	{
		alert_sucess("stud_reg_form.php?A=".base64_encode($FormNo)."&mode=admin", "Application Form Updated Successfully...!");
	}
	else
	{
		alert_fail("stud_reg_form.php", "Something Went Wrong. Failed To Update Application Form...!");
	}
}
F_db_close($conn);?>
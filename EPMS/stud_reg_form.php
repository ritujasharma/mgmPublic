<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$FormNo=$sid=$_SESSION['FormNo'];
$m_uniq_id=$uniq_id=$_SESSION['uniq_id'];
if($_GET['UniqId'])
{
	$m_uniq_id=$_GET['UniqId'];
	$FormNo=$_GET['FormNo'];
}
$CgCode=$_SESSION['CgCode']; //for College login and to know student form fill in which college
$CfCgId=get_val("select CgId from Colleges where CgCode='$CgCode' limit 1","CgId");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$m_mode=$_REQUEST['mode'];
$clg_type=get_val("select CfCgType from " . TABLE_COLLEGE . " where CgCode='$CgCode'","CfCgType");
$sel_faculty = $_REQUEST['sel_faculty'];
$m_sel_course = $_REQUEST['sel_course'];
$FcId=$_SESSION['
']; /* To know faculty of the college */
$CoId = $_REQUEST['CoId'];
$reg_elg_fee = get_val("SELECT TotFees FROM " . TABLE_FEES . " where LevelId='2' and FcId='$FcId' and QuotaId='$sel_quota' and ClgTypId='$clg_type'","TotFees");

if($sid){
	$condition="FormNo='$sid'";
}
elseif($m_mode=='view'){
	$condition="FormNo='$FormNo'";
}
$query="select * from " . TABLE_ICRREGN . " where $condition";
$result=fexecute($query);
$fetch = farray_fetch($result);
$stu_fname = $fetch['Name'];
$stu_mname = $fetch['Father'];
$stu_lname = $fetch['CfLastName'];
$stu_mothname = $fetch['Mother'];
$txt_fname_mar = $fetch['CfFnameMar'];
$txt_mname_mar = $fetch['CfMnameMar'];
$txt_lname_mar = $fetch['CfLnameMar'];
$txt_mothname_mar = $fetch['CfMotherMar'];
$stu_dob = $fetch['BirthDate'];
$Addr1 = $fetch['Addr1'];
$sel_gender = $fetch['Sex'];
$email = $fetch['EMail'];
$mob_no = $fetch['Mobile'];
$sel_quota = $fetch['CfQuotaId'];
$sel_domi = $fetch['CfDomicile'];
$sel_stu_cate = $fetch['Caste'];
$cet_type = $fetch['CfCetType'];
$cet_mark= $fetch['CfCetMk'];
$mark_pcb = $fetch['CfPcbMk'];
$reg_elg_fee = $fetch['CfRegElgFee'];
$admi_date = $fetch['CfAdmiDate'];
$sel_admi_cat = $fetch['CfAdmiCate'];
$sel_state = $fetch['CfState'];
$adhaar = $fetch['Aadhar'];
$voter = $fetch['CfVoterId'];
$sel_ph = $fetch['PhyHand'];
$cet_per = $fetch['CfCetPer'];
$urdu_mk = $fetch['CfUrduMk'];
$engl_mk = $fetch['CfEngliMk'];
$phy_mark = $fetch['CfPhyMk'];
$chem_mark = $fetch['CfChemMk'];
$bio_mark = $fetch['CfBioMk'];
$CfFcId= $fetch['CfFcId'];
$CoId = $fetch['CfCoId'];
$CfCgId = $fetch['CgId'];
$sel_nationality = $fetch['Nation'];
$sel_cntry = $fetch['Country'];
$CfSpRules = $fetch['CfSpclRes'];
$sel_org_donate = $fetch['CfOrgDonate'];
$txt_board = $fetch['CfBoardName'];
$sel_caste_cert= $fetch['CfCastCert'];
$sel_caste_val= $fetch['CfCastVal'];
$sel_creamy= $fetch['CfCrmLayr'];
$txt_oth_res=$fetch['CfOthRes'];
$oth_details=$fetch['CfOthDetails'];
$CfApprovStat=$fetch['CfApprovStat'];
$stage4=$fetch['stage4'];
$CfProvPrnRmk=$fetch['CfProvPrnRmk'];
$CfIsProv=$fetch['CfIsProv'];
$ProfImg=$fetch['ProfImg'];
$SignImg=$fetch['SignImg'];
$sel_voting='1';
if($voter=='Not Issued')
{
	$sel_voting='0';
}

$sel_session = get_val("select SnNo from Sessions where SnStatus='O' limit 1","SnNo");
$Readonly="";
if(STUDENT_REGFORM_STATUS=="ENABLED")
{
	$Readonly="readonly";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<script type="text/javascript" src="../js/jsapi.js"></script>
<script type="text/javascript" src="../js/ajax_js.js"></script>
<script type="text/javascript" src="../js/moment.min.js"></script>
<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
<script>
// Load the Google Transliterate API
google.load("elements", "1", {
	packages: "transliteration"
});

function onLoad() {
var options = {
	sourceLanguage:
		google.elements.transliteration.LanguageCode.ENGLISH,
	destinationLanguage:
		[google.elements.transliteration.LanguageCode.MARATHI],
	shortcutKey: 'ctrl+g',
	transliterationEnabled: true
};

// Create an instance on TransliterationControl with the required options.
var control = new google.elements.transliteration.TransliterationControl(options);
// Enable transliteration in the textbox with id 'transliterateTextarea'.
control.makeTransliteratable(['txt_fname_mar']);
control.makeTransliteratable(['txt_mname_mar']);
control.makeTransliteratable(['txt_lname_mar']);
control.makeTransliteratable(['txt_mothname_mar']);
}
google.setOnLoadCallback(onLoad);

$(document).ready(function()
{
	var mode=document.stu_app.mode.value;
	var faculty=document.stu_app.faculty.value;
	var CfApprovStat=document.stu_app.CfApprovStat.value;
	var stage4=document.stu_app.stage4.value;
	if((CfApprovStat=='' || CfApprovStat=='N') && stage4!='yes')
	{
		$("#approv_prof").hide();
	}
	$("#txt_oth_res").attr('disabled',true);
	$("#txt_oth_res").val('Not Mentioned');
	$("#close_btn").hide();
	if(mode=='view')
	{
		$('select').attr('disabled',true);
		$('input[type="date"]').attr('disabled',true);
		$('input[type="text"]').attr('disabled',true);
		$('input[type="email"]').attr('disabled',true);
		$('input[type="checkbox"]').attr('disabled',true);
		$('.enable').attr('disabled',false);
		$("input.remark").attr("disabled",false);
	}
	
	
	/*This code is write to readyonly field when student log in*/
	var stud=document.stu_app.stu_role.value;
	var StudRegFormStat=document.stu_app.StudRegFormStat.value;
	if(stud!='' && StudRegFormStat=="DISABLED")
	{
		$('input[type="text"]').attr('disabled',true);
		$('input[type="date"]').attr('disabled',true);
		$('input[type="email"]').attr('disabled',true);
		$('input[type="checkbox"]').attr('disabled',true);
		$('select').attr('disabled',true);
		$("#btn_save").hide();
	}
	
	var view=document.stu_app.mode.value;
	if(view=='view')
	{
		$("#btn_upload").hide();
		$("#btn_final").hide();
		$("#btn_save").hide();
		$("#btn_submit").hide();
		$("#close_btn").show();
	}
	
	$("#sel_voting").change(function(){
		var sel_voting=document.stu_app.sel_voting.value;
		if(sel_voting=='1')
		{
			$("#txt_voter").attr('readonly',false);
			$("#txt_voter").val('');
			$("#checkbox_20").prop('checked',false);
		}
		else
		{
			$("#txt_voter").val('Not Issued');
			$("#txt_voter").attr('readonly',true);
			$("#checkbox_20").prop('checked','checked');
			$('#checkbox_20').attr('disabled',true);
		}
	});
	
	$("#sel_stu_cate").change(function(){
		var sel_stu_cate=document.stu_app.sel_stu_cate.value;
		$("#checkbox_3").prop('checked',false);
		$("#checkbox_4").prop('checked',false);
		$("#checkbox_15").prop('checked',false);
		$('#checkbox_3').attr('disabled',false);
		$('#checkbox_4').attr('disabled',false);
		$('#checkbox_15').attr('disabled',false);

		if(sel_stu_cate=='OPEN')
		{
			$('#checkbox_3').attr('disabled',true);
			$('#checkbox_4').attr('disabled',true);
			$('#checkbox_15').attr('disabled',true);
		}
		
		if(sel_stu_cate=='SC' || sel_stu_cate=='ST')
		{
			$('#checkbox_15').attr('disabled',true);
		}
		
	});	
		
	$("#sel_caste_cert").change(function(){
		var sel_caste_cert=document.stu_app.sel_caste_cert.value;
		if(sel_caste_cert=='1')
		{
			$("#checkbox_3").prop('checked','checked');
			$('#checkbox_3').attr('disabled',true);
		}
		else{
			$("#checkbox_3").prop('checked',false);
		}
	});
	 
	$("#sel_caste_val").change(function(){
		var sel_caste_val=document.stu_app.sel_caste_val.value;
		if(sel_caste_val=='1')
		{
			$("#checkbox_4").prop('checked','checked');
			$('#checkbox_4').attr('disabled',true);
		}
		else{
			$("#checkbox_4").prop('checked',false);
		}
	});
	
	$("#sel_creamy").change(function(){
		var sel_creamy=document.stu_app.sel_creamy.value;
		if(sel_creamy=='1')
		{
			$("#checkbox_15").prop('checked','checked');
			$('#checkbox_15').attr('disabled',true);
		}
		else{
			$("#checkbox_15").prop('checked',false);
		}
	});
	
	/*This code is write when user selection of domicile and depending state*/
	$("[name='sel_domi']").change(function(){
	$("[name='sel_state']").val('');
	$("[name='sel_state']").attr('disabled',false);
	var domi=document.stu_app.sel_domi.value;
		if(domi=='MS'){
			$("[name='sel_state']").val('21');
			$("[name='sel_state']").attr('disabled',true);
		}
	});

	/*To show english marks text box only for Bsc.Nursing*/
	$("[name='CoId']").change(function(){
	$("#txt_dob").val('');
	var course=document.stu_app.CoId.value;
		if(course=='334'){
			$("[name='urdu_mk']").attr('disabled',false);
		}
		else{
			$("[name='urdu_mk']").attr('disabled',true);
		}
	});
	
	$("[name='ChkOth']").change(function(){
		var ChkOth=document.getElementById("ChkOth").checked;
		if(ChkOth== true)
		{
			$("#txt_oth_res").attr('disabled',false);
			$("#txt_oth_res").val('');
		}
		else
		{
			$("#txt_oth_res").attr('disabled',true);
			$("#txt_oth_res").val('Not Mentioned');
		}
	});

	$("#sel_stu_cate").change(function(){
		$("#sel_caste_cert").val('');
		$("#sel_caste_val").val('');
		$("#sel_creamy").val('');
		$("#sel_quota").val('');
		$("#reg_elg_fee").val('');
	});
	
	$("#sel_admi_cat").change(function(){
		$("#sel_caste_cert").val('');
		$("#sel_caste_val").val('');
		$("#sel_creamy").val('');
		$("#sel_quota").val('');
		$("#reg_elg_fee").val('');
	});

	$("#sel_ph").change(function(){
		var sel_ph=document.stu_app.sel_ph.value;
		if(sel_ph=='y')
		{
			$("#checkbox_19").prop('checked','checked');
			$('#checkbox_19').attr('disabled',true);
		}
		else{
			$("#checkbox_19").prop('checked',false);
		}
	});

	$("#sel_caste_cert,#sel_caste_val,#sel_creamy").change(function(){
		$("#sel_quota").val('');
		$("#reg_elg_fee").val('');
		ajax_combo("ajax_admin.php","#stu_app","#quota_div","CoId");
	});

});

function final_save()
{
	document.stu_app.action="upload_doc.php";
	return true;
}

function ask_validity()
{
	var sel_stu_cate=document.stu_app.sel_stu_cate.value;
	$("#sel_caste_cert").attr('disabled',true);
	$("#sel_caste_val").attr('disabled',true);
	$("#sel_creamy").attr('disabled',true);
	if(sel_stu_cate!='OPEN' && sel_stu_cate!='SC' && sel_stu_cate!='ST')
	{
		$("#sel_caste_cert").attr('disabled',false);
		$("#sel_caste_val").attr('disabled',false);
		$("#sel_creamy").attr('disabled',false);
	}
	if(sel_stu_cate=='SC' || sel_stu_cate=='ST')
	{
		$("#sel_caste_cert").attr('disabled',false);
		$("#sel_caste_val").attr('disabled',false);
	}
}


function sum1()
{
	var txtengValue = document.getElementById('engl_mk').value;
	var txturduValue = document.getElementById('urdu_mk').value;
	if(parseInt(txtengValue)>100)
	{
	  $("#engl_mk").val("");
	  alert("Marks Should Be Less Than 100...!");
	  return false;
	}
	if(parseInt(txturduValue)>100)
	{
	  $("#urdu_mk").val("");
	  alert("Marks Should Be Less Than 100...!");
	  return false;
	}
	return true;
}

function sum(){ /*To calculate total of pcb based on admission Category*/
  var cate = document.stu_app.sel_admi_cat.value;
  var ph = document.stu_app.sel_ph.value;
  var txtphyValue = document.getElementById('phy_mark').value;
  var txtchemValue = document.getElementById('chem_mark').value;
  var txtbioValue = document.getElementById('bio_mark').value;
  if(parseInt(txtphyValue)>100)
  {
	  $("#phy_mark").val("");
	  alert("Marks Should Be Less Than 100...!");
	  return false;
  }
  
  if(parseInt(txtchemValue)>100)
  {
	  $("#chem_mark").val("");
	  alert("Marks Should Be Less Than 100...!");
	  return false;
  }
  
  if(parseInt(txtbioValue)>100)
  {
	  $("#bio_mark").val("");
	  alert("Marks Should Be Less Than 100...!");
	  return false;
  }
  
  var total = parseInt(txtphyValue) + parseInt(txtchemValue) + parseInt(txtbioValue);
  if(!isNaN(total)){
	 document.getElementById('mark_pcb').value = total;
	 if(total > 300){
		 alert("Total Marks Should Not Be Greater Than 300");
		 $("#mark_pcb").val("");
		 $("#phy_mark").val("");
		 $("#chem_mark").val("");
		 $("#bio_mark").val("");
		 return false;
	 }
	 else if((cate=='OPEN') && (total < 150)){
		 alert("Total Marks Should Not Be Less Than 150");
		 $("#mark_pcb").val("");
		 $("#phy_mark").val("");
		 $("#chem_mark").val("");
		 $("#bio_mark").val("");
		 return false;
	 }
	 else if((cate=='OPEN') && (ph=='y') && (total < 135)){
		 alert("Total Marks Should Not Be Less Than 135");
		 $("#mark_pcb").val("");
		 $("#phy_mark").val("");
		 $("#chem_mark").val("");
		 $("#bio_mark").val("");
		 return false;
	 }
	 else if((cate!='OPEN') && (total < 120)){
		 alert("Total Marks Should Not Be Less Than 120");
		 $("#mark_pcb").val("");
		 $("#phy_mark").val("");
		 $("#chem_mark").val("");
		 $("#bio_mark").val("");
		 return false;
	 }
  }
}

function btn_change()
{
	$("#approv_prof").val("Approve Profile");
	$("#eligibility").show();
	var html_elements = document.stu_app.elements["UpDocId[]"];
	var len = html_elements.length;
	for (var i=0; i<len; i++)
	{
		var db=html_elements[i].value;
		var avg=document.getElementsByName("txt_rmk_"+db)[0].value;
		if(avg!=''){
			$("#approv_prof").val("Update Remark");
			$("#eligibility").hide();
		}
	}
}

function clr_rmk(doc_id)
{
	$("#txt_rmk_"+doc_id).val("");
	$("#approv_prof").val("Approve Profile");
	$("#eligibility").show();
	var html_elements = document.stu_app.elements["UpDocId[]"];
	var len = html_elements.length;
	for (var i=0; i<len; i++)
	{
		var db=html_elements[i].value;
		var avg=document.getElementsByName("txt_rmk_"+db)[0].value;
		if(avg!=''){
			$("#approv_prof").val("Update Remark");
			$("#eligibility").hide();
		}
	}
	var CfApprovStat=document.stu_app.CfApprovStat.value;
	if(CfApprovStat=='CR')
	{
		$("#approv_prof").val("Student Haven't Updated Information Yet...!");
		$("#approv_prof").attr('disabled',true);
	}
}

function app_save(){
	
	document.stu_app.action="stud_reg_form_save.php";
	return true;
}

function doc_save(){
	document.stu_app.action="upload_doc.php";
	return true;
}

function isNumber(evt){
	var iKeyCode = (evt.which) ? evt.which : evt.keyCode
	if (iKeyCode != 46 && iKeyCode > 31 && (iKeyCode < 48 || iKeyCode > 57)){
		alert("Please Enter Numbers Only...!");
		return false;
	}
	return true;
}

function application_save()
{
	var html_elements=['stu_lname', 'stu_fname', 'stu_mname', 'stu_mothname', 'txt_lname_mar', 'txt_fname_mar', 'txt_mname_mar', 'txt_mothname_mar', 'CoId', 'sel_gender', 'txt_dob', 'admi_date', 'txt_email', 'txt_mob_no', 'txt_adhar', 'sel_voting', 'txt_voter', 'Addr1', 'sel_ph', 'sel_org_donate', 'sel_domi', 'sel_nationality', 'sel_stu_cate', 'sel_admi_cat', 'sel_quota', 'txt_board', 'cet_type', 'cet_mark', 'cet_per', 'engl_mk', 'phy_mark', 'chem_mark', 'bio_mark'];

	var html_captions =['Enter Last Name','Enter First Name','Enter Middle Name','Enter Mother Name','Enter Devnagri Last Name','Enter Devnagiri First Name','Enter Devnagri Last Name','Enter Devnagri Mother Name','Select Course','Select Gender','Select Date Of Birth','Select Date Of Admission','Enter Email Id','Enter Mobile No.','Enter Addhaar No.','Select Voting Card Availability','Enter Voter Id','Enter Address For Correspondence','Select Physically Handicapped Status','Select Organ Donation Status','Select Domicile','Select Nationality','Select Category Of Student','Select Admission Category','Select Type Of Quota','Enter Name of HSC / CBSC / ICSE Board','Select CET Type','Enter CET Marks','Enter CET Percentile','Enter Marks in English','Enter Marks in Physics','Enter Marks in Chemistry/Math/Comp. Sci.(BASLP)','Marks in Biology / Maths(BP&O)'];

	for (var i = 0, len = html_elements.length; i < len; i++)
	{
		var html=html_elements[i];
		var spj=html_captions[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			alert("Please " + spj + "...!");
			document.getElementById(html).focus();
			return false;
		}	
	}
	document.stu_app.action="stud_reg_form_save.php";
	return true;
}

function application_upload()
{
	/* var html_elements=['stu_lname', 'stu_fname', 'stu_mname', 'stu_mothname', 'txt_lname_mar', 'txt_fname_mar', 'txt_mname_mar', 'txt_mothname_mar', 'CoId', 'sel_gender', 'txt_dob', 'admi_date', 'txt_email', 'txt_mob_no', 'txt_adhar', 'sel_voting', 'txt_voter', 'Addr1', 'sel_ph', 'sel_org_donate', 'sel_domi', 'sel_nationality', 'sel_stu_cate', 'sel_admi_cat', 'sel_quota', 'txt_board', 'cet_type', 'cet_mark', 'cet_per', 'engl_mk', 'phy_mark', 'chem_mark', 'bio_mark'];

	var html_captions =['Enter Last Name','Enter First Name','Enter Middle Name','Enter Mother Name','Enter Devnagri Last Name','Enter Devnagiri First Name','Enter Devnagri Last Name','Enter Devnagri Mother Name','Select Course','Select Gender','Select Date Of Birth','Select Date Of Admission','Enter Email Id','Enter Mobile No.','Enter Addhaar No.','Select Voting Card Availability','Enter Voter Id','Enter Address For Correspondence','Select Physically Handicapped Status','Select Organ Donation Status','Select Domicile','Select Nationality','Select Category Of Student','Select Admission Category','Select Type Of Quota','Enter Name of HSC / CBSC / ICSE Board','Select CET Type','Enter CET Marks','Enter CET Percentile','Enter Marks in English','Enter Marks in Physics','Enter Marks in Chemistry/Math/Comp. Sci.(BASLP)','Marks in Biology / Maths(BP&O)'];

	for (var i = 0, len = html_elements.length; i < len; i++)
	{
		var html=html_elements[i];
		var spj=html_captions[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			alert("Please " + spj + "...!");
			document.getElementById(html).focus();
			return false;
		}	
	} */
	document.stu_app.action="stud_reg_form_save.php";
	return true;
}

function country(country_name)
{
	$("[name='sel_cntry']").attr('disabled',false);
	$("[name='sel_cntry']").val('');
	if(country_name=='IN')
	{
		$("[name='sel_cntry']").attr('disabled',true);
		$("[name='sel_cntry']").val('101');
	}
}

function dates()
{
	var d = new Date();
	var cur_yr = d.getFullYear();
	var cou=document.stu_app.CoId.value;
	var startDate=document.stu_app.txt_dob.value;
	if((cou=='272') || (cou=='334')){
		var cond_date="01-10-"+cur_yr;
	}
	else{
		var cond_date="31-12-"+cur_yr;
	}
	var endDate = moment(cond_date, "DD-MM-YYYY"); // Conditional Date...
	var result=endDate.diff(startDate, 'years'); //Current Age Of Student
	if(parseInt(result)<17)
	{
		$("#txt_dob").val('');
		alert("Please Select Proper Date Of Birth. You Are Not 17 Years Old On "+ cond_date +"...!");
		return false;
	}
	
}

function check_cutoff(coid)
{
	setInterval(function(){
		var cuttoff=document.getElementById("cuttoff").value;
		var today_dt=document.getElementById("today_dt").value;
		if(today_dt>cuttoff && cuttoff!="")
		{
			alert("Form Filling Cutoff Date Is Closed...!!");
			window.location = "stu_enrollement.php";
		}
	},3000);
}

function approv_profile()
{
	var approv_profile=document.getElementById("approv_prof").value;
	var is_hod=document.getElementById("is_hod").value;
	if(approv_profile=='Approve Profile' && is_hod!='')
	{
		var radios = document.getElementsByName("is_provi");
		var formValid = false;
		var i = 0;
		while (!formValid && i < radios.length)
		{
			if (radios[i].checked) formValid = true;
			i++;        
		}
		if (!formValid) 
		{
			alert("Please Select The Eligibility Type Before Saving...!");
			return false;
		}
	}
	
	document.stu_app.action="upload_doc.php";
	return true;
}

function showRemark(value)
{
	if(value=="Y")
	{
		document.getElementById("provi_rem_div").style.display="initial";
		$("#provi_rem").attr('disabled',false);
	}
	if(value=="N")
	{
		document.getElementById("provi_rem_div").style.display="none";
	}
}

function validate_doc_upd(objFileInput,objFileInputId)
{
	var file_size=objFileInput.files[0].size;
	if(parseInt(file_size)>parseInt('50000'))
	{
		alert("File Size Must Be Less Than 50Kb...!");
		document.getElementById(objFileInputId).value="";
		document.getElementById(objFileInputId).focus();
		return false;
	}
	
	var validFileExtensions = [".jpg", ".jpeg", ".png", ".pdf"];
	var filename=document.getElementById(objFileInputId).value;
	
	if (filename.length > 0) {
		var blnValid = false;
		for (var j = 0; j < validFileExtensions.length; j++) {
			var sCurExtension = validFileExtensions[j];
			if (filename.substr(filename.length - sCurExtension.length, sCurExtension.length).toLowerCase() == sCurExtension.toLowerCase()) {
				blnValid = true;
				break;
			}
		}
		
		if (!blnValid) {
			alert("Invalid File Type...!");
			document.getElementById(objFileInputId).value="";
			document.getElementById(objFileInputId).focus();
			return false;
		}
	}
	
	return true;
}

//To Display Profile Image On Change Of Browse...
function showPreview(objFileInput) {
    if (objFileInput.files[0]) {
        var fileReader = new FileReader();
        fileReader.onload = function (e) {
            $("#targetLayer").html('<img id="profile_img" name="profile_img" src="'+e.target.result+'" width="150px" height="135px" alt="Profile Image" />');
			$("#targetLayer").css('opacity','0.7');
			$(".icon-choose-image").css('opacity','0.5');
        }
		fileReader.readAsDataURL(objFileInput.files[0]);
    }
}

//To Display Signature Image On Change Of Browse...
function showPreviewsign(objFileInput) {
    if (objFileInput.files[0]) {
        var fileReader = new FileReader();
        fileReader.onload = function (e) {
            $("#targetLayer1").html('<img style="margin-bottom:35px;" id="sign_img" name="sign_img" src="'+e.target.result+'" width="190px" height="100px" alt="Signature Image" />');
			$("#targetLayer1").css('opacity','0.7');
			$(".icon-choose-image").css('opacity','0.5');
        }
		fileReader.readAsDataURL(objFileInput.files[0]);
    }
}

//To Validate Profile Photo Type...
function ChkProfPic(file,imgid){
	var fileName = file.files[0].name;
	var filesize = file.files[0].size;
	if(filesize>50000)
	{
		alert("File Size Must Be Less Than 50Kb...!");
		file.value = "";
		file.focus();
		$("#"+imgid).attr("src","");
		return false;
	}
	var fileNameExt = fileName.substr(fileName.lastIndexOf('.') + 1);
	if(fileNameExt !='jpg' || ileNameExt !='png')
	{
		alert("Invalid File Type...!");
		file.value = "";
		file.focus();
		return false;
	}
}
</script>
<style type="text/css">
input[type=text] {
    width: 100%;
    box-sizing: border-box;
    outline: none;
    background-color: white;
    border-radius: 0px;
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
    box-sizing: border-box;
    padding: 0 20px; // Now only left & right padding
}
label {font-size: 13px;}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body onload="return clr_rmk();">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="stu_app" id="stu_app" method="POST" enctype="multipart/form-data" autocomplete="off">
<div class="container-fluid" style="overflow-y:scroll;height:540px;">
<div class="panel panel-default" style="border-color: #9a9190;margin-top:-10px;">
    <div class="panel-heading" style="background-color: #9a9190; border-color: #9a9190;">Student Details</div>
     <div class="panel-body">
		<!--<div class="col-md-12"><div class="col-md-12 form-group" style="margin-bottom:0px;"><p class="text-danger text-bold">Note : Name Should Be As Per 12th Marksheet.</p></div></div>-->
		<div class="row">
			<div class="col-md-3 form-group">
				<label>Last Name<font color='red'>*</font></label>
				<input type="text" name="stu_lname" id="stu_lname" class="form-control input-sm"  placeholder="Last Name" style="text-transform:uppercase" maxlength="20" value="<?echo $stu_lname;?>" <?echo $Readonly;?>>
			</div>
		
			<div class="col-md-3 form-group">
				<label>First Name<font color='red'>*</font></label>
				<input type="text" name="stu_fname" id="stu_fname" class="form-control input-sm" placeholder="First Name" style="text-transform:uppercase" maxlength="20" value="<?echo $stu_fname;?>" <?echo $Readonly;?>>
			</div>
			
			<div class="col-md-3 form-group">
				<label>Middle Name<font color='red'>*</font></label>
				<input type="text" name="stu_mname" id="stu_mname" class="form-control input-sm"  placeholder="Middle Name" style="text-transform:uppercase" maxlength="20" value="<?echo $stu_mname;?>" <?echo $Readonly;?>>
			</div>
			
			<div class="col-md-3 form-group">
				<label>Mother Name<font color='red'>*</font></label>
				<input type="text" name="stu_mothname" id="stu_mothname" class="form-control input-sm"  placeholder="Mother Name" style="text-transform:uppercase" maxlength="20" value="<?echo $stu_mothname;?>" <?echo $Readonly;?>>
			</div>
		</div>
		<div class="row">
			<div class="col-md-3 form-group">
				<input type="text" name="txt_lname_mar" id="txt_lname_mar" value="<? echo $txt_lname_mar;?>" class="form-control input-sm" placeholder="&#2310;&#2337;&#2344;&#2366;&#2357;&#2306;" maxlength="40">
			</div>
			
			<div class="col-md-3 form-group">
				<input type="text" name="txt_fname_mar" id="txt_fname_mar" class="form-control input-sm" value="<? echo $txt_fname_mar;?>" placeholder="&#2357;&#2367;&#2342;&#2381;&#2351;&#2366;&#2352;&#2381;&#2341;&#2381;&#2351;&#2366;&#2306;&#2330;&#2375; &#2344;&#2366;&#2357;&#2306;" maxlength="40">
			</div>
			
			<div class="col-md-3 form-group">
				<input type="text" name="txt_mname_mar" id="txt_mname_mar" class="form-control input-sm" value="<? echo $txt_mname_mar;?>" placeholder="&#2357;&#2337;&#2367;&#2354;&#2366;&#2306;&#2330;&#2375; / &#2346;&#2340;&#2368;&#2330;&#2375; &#2344;&#2366;&#2357;&#2306;" maxlength="40">
			</div>

			<div class="col-md-3 form-group">
				<input type="text" name="txt_mothname_mar" class="form-control input-sm" id="txt_mothname_mar" value="<? echo $txt_mothname_mar;?>" placeholder="&#2310;&#2312;&#2330;&#2375; &#2344;&#2366;&#2357;&#2306;" maxlength="40">
			</div>
		</div>
		<div class="row">
			<div class="col-md-3 form-group">
			<label>Course<font color='red'>*</font></label>
				<?php $sql="SELECT c.CfCoId as CfCoId, n.CoName as CoName FROM " . TABLE_COCOLLEGES . " as c inner join " . TABLE_COURSES . " as n on c.CCoCode=n.CoCode where c.CCgCode='$CgCode' and c.SnNo='$sel_session'"; 
				sel_property("CoId",$sql,"CfCoId","CoName",$CoId,'1','0','','form-control input-sm small','','ajax_combo("ajax_admin.php","#stu_app","#quota_div","CoId"); check_cutoff(this.value);');?>
			</div>
			
			<div class="col-md-2 form-group">
				<label>Gender<font color='red'>*</font></label>
				<? sel_property("sel_gender","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='SX' order by CdSeq",'CdCode','CdDesc',$sel_gender,'0','1','','form-control input-sm small'); ?>
			</div>
			
			<div class="col-md-2 form-group">
				<label>Date of Birth <font style="color:red;">*</font></label>
				<input class="form-control input-sm" type="date" name="txt_dob" id="txt_dob" value="<?echo $stu_dob;?>" placeholder="Click To Select BirthDate" onchange="return dates();" <?echo $Readonly;?>>
			</div>
			
			<div class="col-md-2 form-group">
				<label>Date of Admission<font style="color:red;">*</font></label>
				<input class="form-control input-sm" type="date" name="admi_date" value="<?echo $admi_date;?>" placeholder="Click To Select Admission Date">
			</div>
			
			<div class="col-md-3 form-group">
				<label>Email ID<font color='red'>*</font></label>
				<input type="email" name="txt_email" id="txt_email" class="form-control input-sm" placeholder="Enter Email ID" pattern="[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{1,63}$" value="<?echo $email;?>" <?echo $Readonly;?>>
			</div>
		</div>
		<div class="row">
			<div class="col-md-3 form-group">
				<label>Mobile No.<font color='red'>*</font></label>
				<input type="text" name="txt_mob_no" class="form-control input-sm" id="txt_mob_no" maxlength="10" onkeypress="return isNumber(event)" placeholder="Enter Mobile No." value="<?echo $mob_no;?>" <?echo $Readonly;?>>
			</div>
			<div class="col-md-3 form-group">
				<label>Aadhaar Card Number<font color='red'>*</font></label>
				<input type="text" name="txt_adhar" id="txt_adhar" class="form-control input-sm" placeholder="Enter Aadhaar Card Number" value="<?echo $adhaar;?>" maxlength="15">
			</div>
			<div class="col-md-3 form-group">
				<? select_yesno('Do You Have Voting Card?<font color="red">*</font>','sel_voting','sel_voting','')?>
			</div>
			<div class="col-md-3 form-group">
				<label>Voter ID<font color='red'>*</font></label>
				<input type="text" name="txt_voter" id="txt_voter" class="form-control input-sm" placeholder="Enter Voter ID" value="<?echo $voter;?>" maxlength="20">
			</div>
		</div>
		<div class="row">
			<div class="col-md-6 form-group">
				<label>Address For Correspondence<font color='red'>*</font></label>
				<input type="text" name="Addr1" id="Addr1" class="form-control input-sm" placeholder="Enter Residential Address" value="<?echo $Addr1;?>">
			</div>
			<div class="col-md-3 form-group">
				<label>Physically Handicapped<font color='red'>*</font></label>
				<? sel_property("sel_ph","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='OTHER' order by CdSeq",'CdCode','CdDesc',$sel_ph,'0','','','form-control input-sm')?>
			</div>

			<div class="col-md-3 form-group">
				<? select_yesno('Would You Like To Donate Organ?<font color="red">*</font>','sel_org_donate','sel_org_donate','')?>
			</div>
		
			
		</div>
		<div class="row">
			<div class="col-md-3 form-group">
				<label>Domicile<font color='red'>*</font></label>
				<? sel_property("sel_domi","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='DO' order by CdSeq",'CdCode','CdDesc',$sel_domi,'0','0','','form-control input-sm')?>
			</div>
			
			<div class="col-md-3 form-group">
				<label>State<font color='red'>*</font></label>
				<?php $sql_state="select state_id,state_name from " . TABLE_STATE;
				sel_property("sel_state","select state_id,state_name from " . TABLE_STATE,'state_id','state_name',$sel_state,'0','0','','form-control input-sm','')?>
			</div>
			
			<div class="col-md-3 form-group">
				<label>Nationality<font color='red'>*</font></label>
				<SELECT class="form-control input-sm input-sm" name="sel_nationality" id="sel_nationality" value="<? echo $sel_nationality;?>" onchange="return country(this.value);">
					<option value="">Select</option>
					<option value="IN" <?if($sel_nationality=='IN'){?> selected <?}?>>Indian</option>
					<option value="O"  <?if($sel_nationality=='O'){?> selected <?}?>>Other</option>
				</SELECT>
			</div>

			<div class="col-md-3 form-group">
				<label>Country<font color='red'>*</font></label>
				<?php  select_country($condition,$refresh,$required,$size,"form-control input-sm",$disabled,$label); ?>
			</div>

			
		</div>
		<div class="row">
			<div class="col-md-3 form-group">
				<label>Category of Student<font color='red'>*</font></label>
				<?php sel_property("sel_stu_cate","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='CS' and CdCode not in('GEN','STP','STH','MOBC')",'CdCode','CdDesc',$sel_stu_cate,'1','0','','form-control input-sm','','return ask_validity()')?>
			</div>

			<div class="col-md-3 form-group">
				<label>Admission Category<font color='red'>*</font></label>
				<?php sel_property("sel_admi_cat","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='CS' and CdCode not in('GEN','STP','STH','MOBC')",'CdCode','CdDesc',$sel_admi_cat,'0','0','','form-control input-sm','return ask_validity()');?>
			</div>
			
			<div class="col-md-3 form-group">
				<? select_yesno('Do you have Caste Certificate?<font color="red">*</font>','sel_caste_cert','sel_caste_cert','')?>
			</div>
			<div class="col-md-3 form-group">
				<? select_yesno('Do you have Caste Validity Certificate?<font color="red">*</font>','sel_caste_val','sel_caste_val','')?>
			</div>
		</div>
		<div class="row">
			<div class="col-md-3 form-group">
				<? select_yesno('Do You Have Non Creamy Layer Certificate?<font color="red">*</font>','sel_creamy','sel_creamy','')?>
			</div>
			<div class="col-md-3 form-group">
				<label>Special Reservation<font color='red'>*</font></label><br>
				<span>
					<input type="checkbox" name="ChkDef" id="ChkDef" value="DEF" <? if(strpos($CfSpRules,'DEF')!=false){?>checked<?}?>>DEF&nbsp;&nbsp;
					<input type="checkbox" name="ChkPwd" id="ChkPwd" value="PWD" <? if(strpos($CfSpRules,'PWD')!=false){?>checked<?}?>>PWD&nbsp;&nbsp;
					<input type="checkbox" name="ChkHa" id="ChkHa" value="HA" <? if(strpos($CfSpRules,'HA')!=false){?>checked<?}?>>HA&nbsp;&nbsp;
					<input type="checkbox" name="ChkMkb" id="ChkMkb" value="MKB" <? if(strpos($CfSpRules,'MKB')!=false){?>checked<?}?>>MKB&nbsp;&nbsp;
					<input type="checkbox" name="ChkOth" id="ChkOth" value="OTH" <? if(strpos($CfSpRules,'OTH')!=false){?>checked<?}?>>OTHERS
				</span>
			</div>
			<div class="col-md-3 form-group">
				<label>Other Reservation Details<font color='red'>*</font></label>
				<?if($m_mode=='view'){?>
					<input type="text" value="<? echo $txt_oth_res;?>" class="form-control input-sm" disabled>
				<?}else{?>
					<input type="text" name="txt_oth_res" id="txt_oth_res" value="<? echo $txt_oth_res;?>" class="form-control input-sm" disabled>
				<?}?>
			</div>
			<div class="col-md-3 form-group" id="quota_div">
				<label>Type of Quota<font color='red'>*</font></label>
				<?php $sql="SELECT q.QuotaId as QuotaId, q.QuotaName as QuotaName FROM " . TABLE_QUOTA . " as q inner join " . TABLE_ASSIGN_QUOTA . " as c on q.QuotaId=c.QuotaId where c.CTypeId='$clg_type' and c.CfCoId='$CoId'"; // actually need to use this query 
				sel_property("sel_quota",$sql,'QuotaId','QuotaName',$sel_quota,'1','0','','form-control input-sm','','ajax_combo3("ajax_admin.php","#stu_app","#reg_fees_div","",".body_overlay","sel_quota");');?>
			</div>
		</div>
		<div class="row">
			<div class="col-md-3 form-group">
				<label>Name of HSC / CBSC / ICSE Board<font color='red'>*</font></label>
				<input  type="text" name="txt_board" id="txt_board" value="<? echo $txt_board;?>" class="form-control input-sm">
			</div>
			<div class="col-md-3 form-group">
				<label>CET Type<font color='red'>*</font></label>
				<? sel_property("cet_type","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='CET'",'CdCode','CdDesc',$cet_type,'0',0,'','form-control input-sm small')?>
			</div>
			<div class="col-md-3 form-group">
				<label>CET Marks<font color='red'>*</font></label>
				<input type="text" name="cet_mark" id="cet_mark" value="<?echo $cet_mark;?>" 	class="form-control input-sm" onkeypress="return isNumber(event)" placeholder="Enter CET Marks" maxlength="3">
			</div>
			
			<div class="col-md-3 form-group">
				<label>CET Percentile<font color='red'>*</font></label>
				<input type="text" name="cet_per" id="cet_per" value="<?echo $cet_per;?>" class="form-control input-sm" onkeypress="return isNumber(event)" placeholder="Enter CET Percentile" maxlength="3">
			</div>
		</div>
		<div class="row">
			<div class="col-md-3 form-group">
				<label>Marks in English<font color='red'>*</font></label>
				<input type="text" name="engl_mk" id="engl_mk" value="<?echo $engl_mk;?>" class="form-control input-sm" onkeypress="return isNumber(event)" onblur="sum1();" placeholder="Enter Marks In English" maxlength="3">
			</div>
			<div class="col-md-3 form-group">
				<label>Marks in Urdu / Arebic / Parshian<font color='red'>*</font></label>
				<input type="text" name="urdu_mk" id="urdu_mk" value="<?echo $urdu_mk;?>" class="form-control input-sm" onkeypress="return isNumber(event)" onblur="sum1();" placeholder="Enter Marks In Urdu" maxlength="3">
			</div>
			<div class="col-md-3 form-group">
				<label>Marks in Physics<font color='red'>*</font></label>
				<input type="text" name="phy_mark" id="phy_mark" value="<?echo $phy_mark;?>" class="form-control input-sm"  onblur="sum();" onkeypress="return isNumber(event)" placeholder="Enter Marks In Physics" maxlength="3">
			</div>
			
			<div class="col-md-3 form-group">
				<label>Marks in Chemistry/Math/Comp. Sci.(BASLP)<font color='red'>*</font></label>
				<input type="text" name="chem_mark" id="chem_mark" value="<?echo $chem_mark;?>" class="form-control input-sm"  onblur="sum();" onkeypress="return isNumber(event)" placeholder="Enter Marks In Chemistry" maxlength="3">
			</div>
		</div>
		<div class="row">
			<div class="col-md-3 form-group">
				<label>Marks in Biology / Maths(BP&O)<font color='red'>*</font></label>
				<input type="text" name="bio_mark" id="bio_mark" value="<? echo $bio_mark;?>" class="form-control input-sm" onblur="sum();" onkeypress="return isNumber(event)" placeholder="Enter Marks In Biology" maxlength="3">
			</div>
			<div class="col-md-3 form-group">
				<label>Total Marks<font color='red'>*</font></label>
				<input type="text" name="mark_pcb" class="form-control input-sm" id="mark_pcb" onkeypress="return isNumber(event)" placeholder="Enter Total Marks" value="<?echo $mark_pcb;?>" readonly>
			</div>
			<div class="col-md-3 form-group" id="reg_fees_div">
				<label>Registration & Eligibility Fee<font color='red'>*</font></label>
				<input type="text" name="reg_elg_fee" class="form-control input-sm" id="reg_elg_fee" onkeypress="return isNumber(event)" placeholder="Enter Registration & Eligibility Fee" value="<?echo $reg_elg_fee;?>">
			</div>
			<div class="col-md-3 form-group" id="reg_fees_div">
				<label>Other Details, If Any</label>
				<input type="text" name="oth_details" class="form-control input-sm" id="oth_details" placeholder="Enter Other Details If Any" value="<?echo $oth_details;?>">
			</div>
		</div>
		<?if(STUDENT_REGFORM_STATUS=="ENABLED"){?>
		<div class="row">
			<div class="col-md-3">
				<div class="row">
					<div class="form-group col-md-12 text-center" id="targetLayer">
						<?
							$ProfilePath="../uploads/".$m_uniq_id."/".$ProfImg;
							if(!file_exists($ProfilePath))
							{
								$ProfilePath="../uploads/NoImgProf.jpg";
							}
							$time = date("H:i:s");
						?>
						<img id="profile_img" name="profile_img" src="<?echo $ProfilePath;?>?time=<?=$time;?>" width="150px" height="135px" alt="Profile Image" />
					</div>
				</div>
				<div class="row">
					<div class="form-group col-md-12">
						<? 
							$ImgIdP="'profile_img'";
							input_type('Profile Photo','file','ProfImg','ProfImg',$ProfImg,'form-control input-sm','','','','','','','','onchange="showPreview(this);ChkProfPic(this,'.$ImgIdP.');"','',$style,'',''); ?>
					</div>
				</div>
			</div>
			
			<div class="col-md-3">
				<div class="row">
					<div class="form-group col-md-12 text-center" id="targetLayer1">
						<?
							$SignPath="../uploads/".$m_uniq_id."/".$SignImg;
							if(!file_exists($SignPath))
							{
								$SignPath="../uploads/NoImgProf.jpg";
							}
							$time = date("H:i:s");
						?>
						<img style="margin-bottom:35px;" id="sign_img" name="sign_img" src="<?echo $SignPath;?>?time=<?=$time;?>" width="190px" height="100px" alt="Signature Image" />
					</div>
				</div>
				<div class="row">
					<div class="form-group col-md-12">
						<? 
							$ImgIdS="'sign_img'";
							input_type('Signature Photo','file','SignImg','SignImg',$SignImg,'form-control input-sm','','','','','','','','onchange="showPreviewsign(this);ChkProfPic(this,'.$ImgIdS.');"','',$style,'',''); ?>
					</div>
				</div>
			</div>
		</div>
		<?}?>
<?
	if(STUDENT_REGFORM_STATUS=="DISABLED"){
	require_once("document_first_time.php");

	if($hod_login!="" or $CfApprovStat=='H')
	{
?>
	<div style="height:100px;">
	<div id="eligibility">
	<div class="col-md-3 form-group">
		<label>Regular and Eligibility: <font style="color:red;">*</font></label><br>
	<label class="radio-inline"><input onclick="return showRemark(this.value);" type="radio" value="Y" name="is_provi" id="optradio" <? if($CfIsProv=='Y'){ ?> checked <? } ?>>Provision Permanent</label>
		<label class="radio-inline"><input onclick="return showRemark(this.value);" type="radio" value="N" name="is_provi" id="optradio"  <? if($CfIsProv=='N'){ ?> checked <? } ?>>Grand</label>
	</div>
	<div class="col-md-5 form-group" id="provi_rem_div" <?if($CfIsProv=='N'){?> style="display:none;" <?}?> >
		<label>Provisional Remark:<font style="color:red;">*</font></label><br>
		<input type="text" name="provi_rem" id="provi_rem" class="form-control input-sm" value=" <? echo $CfProvPrnRmk;?>"/>
	</div>
	</div>
	</div>
	<?		
	}
	}
	?>
	<input type="hidden" name="sel_session" id="sel_session" value="<?echo $sel_session;?>" />
	<input type="hidden" name="stu_role" id="stu_role" value="<?echo $sid;?>">
	<input type="hidden" name="StudRegFormStat" id="StudRegFormStat" value="<?echo STUDENT_REGFORM_STATUS;?>">
	<?if(STUDENT_REGFORM_STATUS=="ENABLED"){$m_mode="update";}?>
	<input type="hidden" name="mode" id="mode" value="<?echo $m_mode;?>">
	<input type="hidden" name="sel_faculty" value="<?echo $sel_faculty;?>">
	<input type="hidden" name="sel_course" value="<?echo $CoId;?>">
	<input type="hidden" name="faculty" id="faculty" value="<?echo $CfFcId;?>">
	<input type="hidden" name="voter_id" id="voter_id" value="<?echo $voter;?>">
	<input type="hidden" name="clg_type" id="clg_type" value="<?echo $clg_type;?>">
	<input type="hidden" name="CfCgId" id="CfCgId" value="<?echo $CfCgId;?>">
	<input type="hidden" name="m_uniq_id" id="m_uniq_id" value="<?echo $m_uniq_id;?>">
	<input type="hidden" name="FormNo" id="FormNo" value="<?echo $FormNo;?>">
	<input type="hidden" name="stage4" id="stage4" value="<?echo $stage4;?>">
	<input type="hidden" name="CfApprovStat" id="CfApprovStat" value="<?echo $CfApprovStat;?>">
	<input type="hidden" name="is_hod" id="is_hod" value="<?echo $hod_login;?>">
	<? if($_SESSION['uniq_id'] and STUDENT_REGFORM_STATUS=="DISABLED"){ ?>
	<div align="left"><u><span><font color='red'>Note: Dear Candidate, Submission of Form(By Pressing <b>'Submit Form'</b> Button) Is Necessary After Uploading All Documents.***</font></span></u></div>
	<br>
	<? }
	
	if(STUDENT_REGFORM_STATUS=="DISABLED"){
	?>
	<div class="col-md-5 col-md-offset-5"> 
		<? if($_SESSION['uniq_id']){ ?>
		<input type="<? echo $show_upload_button; ?>" name="<? echo $upload_doc; ?>" id="<? echo $upload_doc; ?>" value="Upload Documents" class="btn btn-primary btn-sm" onclick="return doc_save();">
		<?if($show_final_submit=='hidden')
		{ ?>
		<input type="button" name="" id="" value="Submit Form" class="btn btn-primary btn-sm" disabled title="Please Upload All Documents First">
		<? } ?>
		<input type="<? echo $show_final_submit;?>" name="<? echo $submit_form; ?>" id="<? echo $submit_form; ?>" value="Submit Form" class="btn btn-primary btn-sm" onclick="return final_save();">
		<button type="button" class="btn btn-danger btn-sm" onclick="window.location.href='../student/stu_home.php'";>Back</button>
		<? } 
		elseif(!$_SESSION['uniq_id'] and ($CfApprovStat=='N' or $CfApprovStat=='VCR' or $CfApprovStat=='') and $_SESSION['CgCode'])
		{?>
		<input class="btn btn-primary btn-sm" type="submit" name="btn_save" id="btn_save" value="Save" onClick="return application_save();">
		<input class="btn btn-primary btn-sm" type="submit" name="approv_prof" id="approv_prof" value="Approve Profile" onclick="return approv_profile();">
		<? } 
		elseif(!$_SESSION['uniq_id'] and ($CfApprovStat=='C' or $CfApprovStat=='VFR') and $_SESSION['froleid'])
		{?>
		<input class="btn btn-primary btn-sm" type="submit" name="approv_prof" id="approv_prof" value="Approve Profile" onclick="return approv_profile();">
		<?}
		elseif(!$_SESSION['uniq_id'] and ($CfApprovStat=='F' or $CfApprovStat=='VSR') and $_SESSION['scroleid'])
		{
		?>
		<input class="btn btn-primary btn-sm" type="submit" name="approv_prof" id="approv_prof" value="Approve Profile" onclick="return approv_profile();">
		<?
		}
		elseif(!$_SESSION['uniq_id'] and ($CfApprovStat=='S' or $CfApprovStat=='VHR') and $_SESSION['hroleid'])
		{
		?>
		<input class="btn btn-primary btn-sm" type="submit" name="approv_prof" id="approv_prof" value="Approve Profile" onclick="return approv_profile();">
		<?
		}
		if(!$_SESSION['uniq_id']){
			$href="stu_app_list.php?sel_session=$sel_session&sel_faculty=$CfFcId&sel_course=$CoId&sel_college=$CfCgId";
		if($_GET['page']=='enroll')
		{
			$href="stu_enrollement.php?sel_session=$sel_session&sel_faculty=$CfFcId&sel_course=$CoId&sel_college=$CfCgId";
		}
		?>
		<a id="close_btn" name="close_btn" href="<? echo $href;?>" class="btn btn-danger btn-sm">Close</a>
		<? } ?>
	</div>
	<?}
	elseif(STUDENT_REGFORM_STATUS=="ENABLED")
	{
		if($_SESSION['uniq_id']){
	?>
		<div class="col-md-5 col-md-offset-5">
			<input type="submit" name="UpdateForm" id="UpdateForm" value="Update Form" class="btn btn-primary btn-sm" onclick="return application_upload();">
			<button type="button" class="btn btn-danger btn-sm" onclick="window.location.href='../student/stu_home.php'";>Back</button>
		</div>
	<?
		}
	}
	?>
	</div>
</div>
</div>
</div>
</form>
</body><br>
<script type="text/javascript" src="../js/jquery.min.js"></script>
<link href="../css/bootstrap-datepicker.css" rel="stylesheet">  
<script src="../js/jquery1.9.1.js"></script>
<script src="../js/bootstrap-datepicker.js"></script>

<?php require_once ("../shared/footer.php"); ?>
</html>
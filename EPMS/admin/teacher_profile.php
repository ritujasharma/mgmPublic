<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');

$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$CgCode=$_SESSION['CgCode'];
$_SESSION['troleid']=$check_login;
unset($ArrProfileStat);
$forverify_colg="False";
$forverify_fac="False";
$forverify_hod="False";
$forverify_teacher='False';
if($fact_login){
	$forverify_fac="True";
	$DispMsg="You Are In Faculty Login...!";
	$FacId=$_SESSION['fac_id'];
	$FacCode=$_SESSION['fac_code'];
	$ArrProfileStat=['H','F'];
	?>
		<script>
			$(document).ready(function(){
				//$("#tprofile :input").prop("disabled", true);
				//$("#tprofile :input[type='hidden']").prop("disabled", false);
				$("#final_submit_fac").attr("disabled", false);
				//$("#btn_acad_det").css("display","none");
				//$("#btn_acad_det_univ").css({"display":"initial","float":"right"});
				//$("#btn_acad_det_univ").attr("disabled", false);
				/* $("#ug_appr_ltr").attr("disabled", false);
				$("#pg_recg_ltr").attr("disabled", false);
				$("#sel_curr_desig").attr("disabled", false);
				$("#sel_curr_desigpg").attr("disabled", false);
				$("#muhs_pg_guide").attr("disabled", false);
				$("#muhs_phd_guide").attr("disabled", false);
				$("#muhs_appr_ug").attr("disabled", false);
				$("#muhs_appr_pg").attr("disabled", false); */
			});
		</script>
	<?
}
elseif($hod_login){
	$DispMsg="You Are In HOD Login...!";
	$forverify_hod="True";
	$ArrProfileStat=['H'];
	?>
		<script>
			$(document).ready(function(){
				$("#tprofile :input").prop("disabled", true);
				$("#tprofile :input[type='hidden']").prop("disabled", false);
				$("#final_submit_hod").attr("disabled", false);
			});
		</script>
	<?
}
elseif($CgCode){
	$DispMsg="You Are In College Coordinator Login...!";
	$forverify_colg="True";
	$ArrProfileStat=['H','F','C'];
	?>
		<script>
			$(document).ready(function(){
				//$("#tprofile :input").prop("disabled", true);
				//$("#tprofile :input[type='hidden']").prop("disabled", false);
				$("#final_submit_colg").attr("disabled", false);
			});
		</script>
	<?
}
elseif($_SESSION['troleid'])
{
	/* $MobileVerify=$_SESSION['MobileVerify'];
	$EmailVerify=$_SESSION['EmailVerify'];
	if($MobileVerify=="Y" and $EmailVerify=="Y")
	{
		$module='mt';
	}
	else{ $module='NA'; } */
	$ArrProfileStat=['H','F','C','T'];
?>
	<script>
		$(document).ready(function(){
			$("#sel_college").prop("disabled", false);  //yogeeraj before changes this true --07112020
		});
	</script>
<?
} 
$Rel=$_GET['Rel'];
if($Rel=='1' or $Rel=='2' or $Rel=='3' or $Rel=='4') 
{
	?>
		<style type="text/css">
			a {display: none;}
		</style>
		<script>
			$(document).ready(function(){
				$("#tprofile :input").prop("disabled", true);
				$("#tprofile :input[type='hidden']").prop("disabled", true);
				//$("#tprofile :input[type='text']").attr("disabled", true);
				$("#sel_college").prop("disabled", false); 
				$("#btn_pers_det").prop("disabled", false); 
				$("#Rel").prop("disabled", false); 
				$("#TId").prop("disabled", false); 
				$("#TeacherId").prop("disabled", false); 
			});
		</script>
	<?
}
$teach_login=$_SESSION['troleid'];
$m_mode=$_GET['mode'];
$MType=$_GET['MType'];
$BackUrl="list_teacher.php";
if($MType=="RejectList")
{
	$BackUrl="TeacherRejectList.php";
}
$a=$TeacherId=$_SESSION['TeacherId'];
$b=$TId=$_SESSION['TId'];

if($m_mode=='edit'){
	$b=$TId=base64_decode($_GET['TId']);
	$a=$TeacherId=base64_decode($_GET['TeacherId']);
}

$CfFacId=get_val("select CfFacId from ". TABLE_TPROFILE ." where TId='$TId' and TeacherId='$TeacherId' limit 1","CfFacId");
$ProfileStat=get_val("select ProfileStat from ". TABLE_TPROFILE ." where TId='$TId' and TeacherId='$TeacherId' limit 1","ProfileStat");

$ProfileVerified='False';
if(in_array($ProfileStat,$ArrProfileStat) and $_SESSION['troleid']!='')
{
	$ProfileVerified='True';
}
elseif(in_array($ProfileStat,$ArrProfileStat) and $_SESSION['froleid']!='')
{
	$ProfileVerified='True';
}
elseif(in_array($ProfileStat,$ArrProfileStat) and $_SESSION['hroleid']!='')
{
	$ProfileVerified='True';
}
elseif(in_array($ProfileStat,$ArrProfileStat) and $_SESSION['CgId']!='')
{
	$ProfileVerified='True';
}

if($m_mode=='edit' or $teach_login)
{
	$ArrTeacherProfile=['TId', 'TeacherId', 'TeacherNo', 'Initial', 'FullName', 'MiddleName', 'LastName', 'FullNameF', 'MiddleNameF', 'LastNameF', 'Dob', 'Mobile', 'Aadhaar', 'Gender', 'EmailId', 'PhotoPath', 'Category',  'Pincode', 'Address', 'CgCode', 'CgId'];
	$HtmTeacherProfile=['TId', 'TeacherId', 'TeacherNo', 'sel_initial', 'FullName', 'MiddleName', 'LastName', 'FullNameF', 'MiddleNameF', 'LastNameF', 'tdob', 'tmobile', 'taadhar', 'sel_gender', 'temail', 'prof_img', 'sel_category', 'tpincode', 'tpadd', 'CgCode','sel_college'];
	
	$ArrTeacherAcad=['CrntPost', 'UgApprov', 'PgApprov', 'PgGuide', 'PhdGuide', 'NoRsrchPpr', 'AppointStat', 'AppointDept', 'ApprovLetr', 'ApprovDate', 'RecogLetr', 'RecogDate', 'DebarResn', 'DebarLetr', 'DebarFrm', 'DebarTill', 'RetireDate', 'WrkshopDate', 'TchrCode', 'ApprovStat', 'ApprovTill', 'JoinDate', 'PhdStud','PHDApprovLetr','PHDApprovDate','AcadCourse','AcadDeptLvl','CurrAcadTeachSub','TotBkPub','TotArtPub','FromPostDate','ToPostDate'];
	$HtmTeacherAcad=['curr_post', 'muhs_appr_ug', 'muhs_appr_pg', 'muhs_pg_guide', 'muhs_phd_guide', 'no_res_ppr', 'sel_appt_type', 'sel_acad_dept', 'ug_appr_ltr', 'ug_appr_ltr_dt', 'pg_recg_ltr', 'pg_recg_ltr_dt', 'is_debarred', 'deb_lettno', 'DebarFrm', 'DebarTill', 'do_retire', 'do_workshop', 'cent_co_tcode', 'sel_appr_type', 'temp_appr_date', 'join_date', 'phd_guide_tot_stu','phd_appr_ltr','phd_appr_ltr_dt','AcadCourse','sel_acad_lvl','acad_tch_sub1','TotBkPub','TotArtPub','FromPostDate','ToPostDate'];
	
	$ArrTeacherOthEdu=['CompLitrate','StCouncilRg','StCouncilDate','StCouncilReDate','CtCouncilRg','CtCouncilDate'];
	$HtmTeacherOthEdu=['CompLitrate','StCouncilRg','StCouncilDate','StCouncilReDate','CtCouncilRg','CtCouncilDate'];
	
	$ArrTeacherBank=['BnkAcntTyp', 'BnkAcntNo', 'BnkName', 'BnkBrName', 'BnkBrIfsc', 'BnkMicr', 'PanNo', 'AcntHoldName'];
	$HtmTeacherBank=['sel_acc_type', 'txt_acc_no', 'txt_acc_bnk_name', 'txt_acc_br_name', 'txt_acc_br_ifsc', 'txt_acc_bnk_micr', 'txt_acc_panno', 'txt_acc_hldr_name'];
	
	$ArrTeacherExp=['ExpSub', 'ExpColg', 'ExpUniv', 'ExpDesig', 'ExpAppoint', 'ExpFrom', 'ExpTill', 'ExpTot', 'ExpIsAppr', 'ExpApprovLetr', 'ExpApprovDate','CfFcId','ExpLvl'];
	$HtmTeacherExp=['acad_tch_sub', 'tch_clg', 'oth_univ_name', 'sel_prev_desig', 'sel_prev_apt_type', 'exp_from', 'exp_till', 'exp_tot', 'ExpIsAppr', 'exp_approv_ltr', 'exp_approv_dt','sel_faculty_exp','ExpLvl'];
	
	$ArrTeacherQual=['Qual', 'QualType', 'QualPasYr', 'QualColg', 'QualUniv', 'QualCntry', 'QualRecog','CfFcId'];
	$HtmTeacherQual=['txt_qual', 'sel_level', 'txt_qual_yr', 'txt_clg_name', 'txt_univ_name', 'sel_cntry', 'sel_qual_reg_ct','sel_faculty_qual'];

	$ArrTeacherRsrch=['ResArticleType', 'ResPubTitle', 'ResPubType', 'ResAutbor', 'ResAuthTyp', 'ResPubJrName', 'ResPubVolNo', 'ResPubIssueNo', 'ResPubPgFrom', 'ResPubPgTo', 'ResPubNamePub','ResPubYear','ResPubNo','ResPubDesig'];
	$HtmTeacherRsrch=['sel_pub_art_type', 'txt_pub_title', 'sel_pub_type', 'txt_pub_author', 'sel_pub_auth_type', 'ResPubJrName', 'ResPubVolNo', 'ResPubIssueNo', 'ResPubPgFrom', 'ResPubPgTo', 'ResPubNamePub','txt_pub_date','txt_pub_no','sel_pub_desig'];
	
	$ArrTeacherConf=['ConfLvl','ConfName','ConfDate','ConfVenue','ConfRgNo','ConfRole'];
	$HtmTeacherConf=['ConfLvl','ConfName','ConfDate','ConfVenue','ConfRgNo','ConfRole'];

	$ArrTeacherDoc=['DocType', 'DocIssueDate', 'DocIssuedBy', 'DocFilePath', 'DocStatus'];
	$HtmTeacherDoc=['sel_doc_type', 'DocIssueDate', 'DocIssuedBy', 'DocFilePath', 'DocStatus'];
	
	$ArrTeacherChange=['ReqstNo', 'ReqstFor', 'ReqstChange', 'ReqstTime', 'ReqstBy', 'ReqstStat', 'ReqstRmk'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
<style>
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
</style>
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.5.1/moment.min.js"></script> -->
<script src="../js/moment.min.js"></script>
<script>
//Function To Compare Two Dates...
function CompareDates(date1_id,date2_id,date1_msg,date2_msg)
{
	var Date1=$("#"+date1_id).val();

	if(Date1=="")
	{
		$("#"+date2_id).val("");
		$("#"+date1_id).focus();
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: 'Please Select '+date1_msg+'...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		return false;
	}

	var Date2=$("#"+date2_id).val();

	if(moment(Date2).isBefore(Date1) || moment(Date2).isSame(Date1))
	{
		$("#"+date2_id).val("");
		$("#"+date2_id).focus();
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: date2_msg+' Must Be Greater Than '+date1_msg+'...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		return false;
	}
}

//To Check If User Has Filled Academic Details Before Filling Experience Details...
function FunctionExp()
{
	var IsAcadDet=$("#IsAcadDet").val();
	if(IsAcadDet==0){
		Chk_AcadDet();
	}
	else if(IsAcadDet==1){
		val_exp_det();
	}
}
function Chk_AcadDet()
{
	$.alert({
		icon: 'fa fa-warning',
		title: 'Warning',
		content: 'Please Fill Current Academic Details...!',
		type: 'red',
		typeAnimated: true,
		buttons: {
			close: function () {
			}
		}
	});
	return false;
}
//To Check If Date Is Less Than Todays Date...
function CheckDate(value,id,msg)
{
	var CurDate= moment().format('YYYY-MM-DD');;
	if(moment(value).isAfter(CurDate))
	{
		$("#"+id).val("");
		$("#"+id).focus();
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: msg+' Date Must Be Less Than Today'+"'"+'s Date...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		return false;
	}
}

//To Check If Date Is Greater Than Todays Date...
function CheckDateFuture(value,id,msg)
{
	var CurDate= moment().format('YYYY-MM-DD');;
	if(moment(value).isBefore(CurDate))
	{
		$("#"+id).val("");
		$("#"+id).focus();
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: msg+' Date Must Be Greater Than Today'+"'"+'s Date...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		return false;
	}
}
function CheckRenewalDate()
{
	var RegDate=$("#StCouncilDate").val();
	var RenDate=$("#StCouncilReDate").val();
	if(moment(RenDate).isBefore(RegDate))
	{
		$("#RenDate").val("");
		$("#RenDate").focus();
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: 'Renewal Date Must Be Greater Than Registration Date...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		return false;
	}
}
//To Calculate Total No. Experience On The Basis Of Exp. From & Exp. Till Dates In The Experience Details Tab...
function CalExp()
{
	var ExpFrm=$("#exp_from").val();
	var hid_tdob=$("#hid_tdob").val();
	if(moment(ExpFrm).isBefore(hid_tdob))
	{
		$("#exp_from").val("");
		$("#exp_from").focus();
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: 'Please Enter Valid Experience From Date...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		return false;
	}
	
	$("#till_date").prop("readonly",false);
	var AptDuration=$("#AptDuration").val();
	var AptDurationTyp=$("#AptDurationTyp").val();
	if(AptDuration!="" && AptDurationTyp!="")
	{
		var ToDate = moment(ExpFrm, 'YYYY-MM-DD');
		if(AptDurationTyp=="Y")
		{
			ToDate.add(AptDuration, 'years');
		}
		else if(AptDurationTyp=="M")
		{
			ToDate.add(AptDuration, 'months');
		}
		else if(AptDurationTyp=="D")
		{
			ToDate.add(AptDuration, 'days');
		}
		
		EndDate = moment(ToDate).format('YYYY-MM-DD');
		var CurDate= moment().format('YYYY-MM-DD');;
		if(moment(EndDate).isAfter(CurDate))
		{
			EndDate=CurDate;
		}
		if (document.getElementById("exp_till").value=='') {
			document.getElementById("exp_till").value = EndDate;
		}
		
		document.getElementById("H_exp_till").value = EndDate;
	}

	var H_exp_till=$("#H_exp_till").val();
	var ExpTill=$("#exp_till").val();
	if(moment(ExpTill).isAfter(H_exp_till)){
		$("#exp_till").val("");
		$("#exp_till").focus();
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: 'Invalid Experience Till Date...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		return false;
	}
	if(moment(ExpTill).isBefore(ExpFrm) || moment(ExpTill).isSame(ExpFrm))
	{
		$("#exp_till").val("");
		$("#exp_till").focus();
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: 'Experience Till Date Must Be Greater Than Experience From Date...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		return false;
	}

	var firstDate = moment(ExpFrm, 'YYYY-MM-DD');
	var secondDate = moment(ExpTill, 'YYYY-MM-DD');
	var years = secondDate.diff(firstDate, 'year');
	firstDate.add(years, 'years');
	var months = secondDate.diff(firstDate, 'months');
	firstDate.add(months, 'months');
	var days = secondDate.diff(firstDate, 'days');
	if(isNaN(years)){years=0;}
	if(isNaN(months)){months=0;}
	if(isNaN(days)){days=0;}

	$("#exp_tot").val(years + ' Years, ' + months + ' Months, ' + days + ' Days');
}

//To Check If Number Or Not...!
function IsNumber(evt){
	var iKeyCode = (evt.which) ? evt.which : evt.keyCode
	if (iKeyCode != 46 && iKeyCode > 31 && (iKeyCode < 48 || iKeyCode > 57)){
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: 'Please Enter Numbers Only...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		return false;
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

//To Trigger Modal For Viewing Documents...
$(document).on("click", ".open-AddBookDialog", function () {
     var path = $(this).data('id');
     var docname = $(this).data('prod-id');
	 jQuery('embed#show').attr('src', path);
	 $('p#pTest').text(docname)
});

function update_data()
{
	var CompNoUpld=document.tprofile.elements["CompNoUpld[]"];
	var CompNoUpld_Name=document.tprofile.elements["CompNoUpld_Name[]"];
	
	var len=CompNoUpld.length;
	for (var i=0;i<len;i++)
	{
		var db=CompNoUpld[i].value;
		if(db!="Blank")
		{
			var avg=document.getElementsByName(db)[0].value;
			if(avg=="")
			{
				var db_name=CompNoUpld_Name[i].value;
				document.getElementById(db).focus();
				//alert("Please Upload "+db_name);
				//return false;
			}
		}
	}
	
	document.tprofile.action="teacher_save.php";
	return true;
}

function val_pers_det()
{

	var is_empty=document.getElementById("tp_empty").value;
	var IsProfile=document.getElementById("IsProfile").value;
	var Rel=document.getElementById("Rel").value;
	if(Rel!="1" & Rel!="2" & Rel!="3" & Rel!="4") 
	{
		if(is_empty=="False")
		{
			var Arr_HtmlName_PD = document.tprofile.elements['Arr_HtmlName_PD[]'];
			var Arr_FieldName_PD = document.tprofile.elements['Arr_FieldName_PD[]'];
			for(var i=0; i < Arr_HtmlName_PD.length; i++)
			{
				var html=Arr_HtmlName_PD[i].value;
				
				var caption=Arr_FieldName_PD[i].value;
				var value1=document.getElementById(html).value;
				if(value1=="")
				{
					$("#"+html).focus();
					$.alert({
						icon: 'fa fa-warning',
						title: 'Warning',
						content: 'Please Enter ' + caption + '...!',
						type: 'red',
						typeAnimated: true,
						buttons: {
							close: function () {
							}
						}
					});
					return false;
				}
			}
		}

		var html_elements = ['sel_initial','FullName','LastName','tmobile','sel_category','taadhar','sel_gender','sel_college','prof_img',]; //'MiddleName',
		var html_captions = ['Select Initial','Enter First Name','Enter Last Name','Enter Mobile No','Select Category','Enter Aadhaar No','Select Gender','Select Current Working College','Upload Profile Image']; //'Enter Middle Name',
		
		if(IsProfile!="")
		{
			html_elements.pop();
			html_captions.pop();
		}

		for (var i = 0, len = html_elements.length; i < len; i++)
		{
			var html=html_elements[i];
			var spj=html_captions[i];
			var avg=document.getElementsByName(html)[0].value;
			if(avg=='')
			{
				$("#"+html).focus()
				$.alert({
					icon: 'fa fa-warning',
					title: 'Warning',
					content: 'Please ' + spj + '...!',
					type: 'red',
					typeAnimated: true,
					buttons: {
						close: function () {
						}
					}
				});
				return false;
			}	
		}
	}
	else{
		var html_elements = ['sel_college']; //'MiddleName',
		var html_captions = ['Select Current Working College'];
		for (var i = 0, len = html_elements.length; i < len; i++)
		{
			var html=html_elements[i];
			var spj=html_captions[i];
			var avg=document.getElementsByName(html)[0].value;
			if(avg=='')
			{
				$("#"+html).focus()
				$.alert({
					icon: 'fa fa-warning',
					title: 'Warning',
					content: 'Please ' + spj + '...!',
					type: 'red',
					typeAnimated: true,
					buttons: {
						close: function () {
						}
					}
				});
				return false;
			}	
		}
	}
	
	$.ajax({
		url: "ajax_admin.php?spcl_value=btn_pro_pic",
		type: "POST",
		data:  new FormData(tprofile),
		contentType: false,
		processData:false,
		success: function(response) {
			ajax_combo3('ajax_admin.php','#tprofile','#panel_pers_det','#div_pers_msg','.body_overlay','btn_pers_det');
			ajax_combo3('ajax_admin.php','#tprofile','#panel_acad_det','','.body_overlay','btn_pers_det2');
		}	        
	});
}

function val_othedu_det()
{
	var html_elements = ['StCouncilRg']; //,'StCouncilDate','StCouncilReDate'
	var html_captions = ['Enter State Council Registration No.']; //,'Select Registration Date','Select Renewal Date'
	for (var i = 0, len = html_elements.length; i < len; i++)
	{
		var html=html_elements[i];
		var spj=html_captions[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			$("#"+html).focus();
			$.alert({
				icon: 'fa fa-warning',
				title: 'Warning',
				content: 'Please ' + spj + '...!',
				type: 'red',
				typeAnimated: true,
				buttons: {
					close: function () {
					}
				}
			});
			return false;
		}	
	}
	
	var CtCouncilRg=$("#CtCouncilRg").val();
	var CtCouncilDate=$("#CtCouncilDate").val();
	if(CtCouncilRg!="" && CtCouncilDate=="")
	{
		$("#CtCouncilDate").focus();
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: 'Please Select Date...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		return false;
	}
	
	if(CtCouncilRg=="" && CtCouncilDate!="")
	{
		$("#CtCouncilRg").focus();
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: 'Please Enter Central Council Reg. No...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		return false;
	}
	
	ajax_combo3('ajax_admin.php','#tprofile','#panel_othedu_det','#div_othedu_det','.body_overlay','btn_othedu_det');
}


function val_acad_det()
{
	var is_empty=document.getElementById("ta_empty").value;
	if(is_empty=="False")
	{
		
		var Arr_HtmlName_AD = document.tprofile.elements['Arr_HtmlName_AD[]'];
		var Arr_FieldName_AD = document.tprofile.elements['Arr_FieldName_AD[]'];
		
		// var Arr_HtmlName_AD = Arr_HtmlName_AD1.concat(Arr_HtmlName_AD2);
		// var Arr_FieldName_AD = Arr_FieldName_AD1.concat(Arr_FieldName_AD2);

		for(var i=0; i < Arr_HtmlName_AD.length; i++)
		{
			var html=Arr_HtmlName_AD[i].value;
			var caption=Arr_FieldName_AD[i].value;
			var value1=document.getElementById(html).value;
			if(value1=="")
			{
				/* $("#"+html).focus();
				alert('Please Enter ' + caption + '...!'); */
				$("#"+html).focus()
				$.alert({
					icon: 'fa fa-warning',
					title: 'Warning',
					content: 'Please Enter ' + caption + '...!',
					type: 'red',
					typeAnimated: true,
					buttons: {
						close: function () {
						}
					}
				});
				return false;
			}
		}
	}

	//Validation For List Of Designations...
	var Arr_DesigHtml_AD = document.tprofile.elements['ArrComplDesigHtml[]'];
	var Arr_DesigCap_AD = document.tprofile.elements['ArrComplDesigCaption[]'];
	for(var i=0; i < Arr_DesigHtml_AD.length; i++)
	{
		var html=Arr_DesigHtml_AD[i].value;
		if(html!="Blank")
		{
			var caption=Arr_DesigCap_AD[i].value;
			var value1=document.getElementById(html).value;
			if(value1=="")
			{
				/* $("#"+html).focus();
				alert('Please Enter ' + caption + '...!'); */
				$("#"+html).focus()
				$.alert({
					icon: 'fa fa-warning',
					title: 'Warning',
					content: 'Please Select ' + caption + ' Designation...!',
					type: 'red',
					typeAnimated: true,
					buttons: {
						close: function () {
						}
					}
				});
				return false;
			}
		}
	}

	//Validation For Respective Designation & Date Of Joining...
	var Arr_DesigHtml_All = document.tprofile.elements['ArrAllDesigHtml[]'];
	var Arr_DesigCap_All = document.tprofile.elements['ArrAllDesigCap[]'];
	var Arr_DesigDt_All = document.tprofile.elements['ArrAllDtHtml[]'];
	for(var i=0; i < Arr_DesigHtml_All.length; i++)
	{
		var html=Arr_DesigHtml_All[i].value;
		var htmldate=Arr_DesigDt_All[i].value;
		var caption=Arr_DesigCap_All[i].value;
		var value1=document.getElementById(html).value;
		var valuedate=document.getElementById(htmldate).value;
		if(value1!="" && valuedate=="")
		{
			/* $("#"+html).focus();
			alert('Please Enter ' + caption + '...!'); */
			$("#"+htmldate).focus()
			$.alert({
				icon: 'fa fa-warning',
				title: 'Warning',
				content: 'Please Select ' + caption + ' Date...!',
				type: 'red',
				typeAnimated: true,
				buttons: {
					close: function () {
					}
				}
			});
			return false;
		}
	}

	//Validation For Department & Current Teaching Subject Selection...
	//var AcadCourse=document.getElementById("AcadCourse").value;
	var addpostyn=document.getElementById("addpostyn").value;
	var curr_post=document.getElementById("curr_post").value;
	var FromPostDate=document.getElementById("FromPostDate").value;
	var ToPostDate=document.getElementById("ToPostDate").value;
	var sel_acad_dept=document.getElementById("sel_acad_dept").value;
	var acad_tch_sub1=document.getElementById("acad_tch_sub1").value;
	var msg="";
	var focus="";
	
	//if(AcadCourse!="" && (sel_acad_lvl=="" || sel_acad_dept=="" || acad_tch_sub1==""))
	if(sel_acad_dept=="" || acad_tch_sub1=="")
	{
		//if(sel_acad_lvl==""){msg="Select Department Level"; focus="sel_acad_lvl";}
		if(sel_acad_dept==""){msg="Select Department"; focus="sel_acad_dept";}
		else if(acad_tch_sub1==""){msg="Select Teaching Subject"; focus="acad_tch_sub1";}
		$("#"+focus).focus();
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: 'Please '+msg+'...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		return false;
	}
	if(addpostyn=="")
	{
		$("#addpostyn").focus();
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: 'Please Select Additional Post Held...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		return false;
	}
	else if(addpostyn=="1" && (curr_post=="" || FromPostDate=="" || ToPostDate==""))
	{
		if(curr_post==""){msg="Please Select Additional Post Held"; focus="curr_post";}
		else if (FromPostDate=="") {msg="Please Select From Date"; focus="FromPostDate";} else if(ToPostDate==""){msg="Please Select To Date"; focus="ToPostDate";}
		$("#"+focus).focus();
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: 'Please '+msg+'...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		return false;
	}
	//Validation For If Debarred, Specify...
	var is_debarred=document.getElementById("is_debarred").value;
	var deb_lettno=document.getElementById("deb_lettno").value;
	var DebarFrm=document.getElementById("DebarFrm").value;
	var DebarTill=document.getElementById("DebarTill").value;
	var msg="";
	var focus="";
	if(is_debarred=="1" && (deb_lettno=="" || DebarFrm=="" || DebarTill==""))
	{
		if(deb_lettno==""){msg="Debarred Letter Ref. No"; focus="deb_lettno";}
		else if(DebarFrm==""){msg="Debarred From"; focus="DebarFrm";}
		else if(DebarTill==""){msg="Debarred Till"; focus="DebarTill";}
		$("#"+focus).focus();
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: 'Please Enter '+msg+'...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		return false;
	}

	//Validation For Latest UG Approval Letter & Date, Pg Recognition Letter & Date, PHD Approval Letter & Date...
	var Arr_Letter=["ug_appr_ltr","pg_recg_ltr","phd_appr_ltr"];
	var Arr_Date=["ug_appr_ltr_dt","pg_recg_ltr_dt","phd_appr_ltr_dt"];
	var Arr_Msg_Letter=["UG Approval Letter No","PG Recognition Letter No","PHD Approval Letter No"];
	var Arr_Msg_Date=["UG Approval Letter Date","PG Recognition Letter Date","PHD Approval Letter Date"];

	for(var i=0;i<Arr_Letter.length;i++)
	{
		var CLetter=document.getElementById(Arr_Letter[i]).value;
		var CDate=document.getElementById(Arr_Date[i]).value;

		if(CLetter!="" && CDate=="")
		{
			$("#"+Arr_Date[i]).focus();
			$.alert({
				icon: 'fa fa-warning',
				title: 'Warning',
				content: 'Please Enter Latest MUHS '+ Arr_Msg_Date[i] +'...!',
				type: 'red',
				typeAnimated: true,
				buttons: {
					close: function () {
					}
				}
			});
			return false;
		}
		if(CLetter=="" && CDate!="")
		{
			$("#"+Arr_Letter[i]).focus();
			$.alert({
				icon: 'fa fa-warning',
				title: 'Warning',
				content: 'Please Enter Latest MUHS '+ Arr_Msg_Letter[i] +'...!',
				type: 'red',
				typeAnimated: true,
				buttons: {
					close: function () {
					}
				}
			});
			return false;
		}
	}
	
	ajax_combo3('ajax_admin.php','#tprofile','#panel_acad_det','#div_acad_det','.body_overlay','btn_acad_det');
}

function val_acad_addexp()
{
	ajax_combo3('ajax_admin.php','#tprofile','#panel_acad_det','#div_acad_det','.body_overlay','btn_add_exp');
}

function val_acad_det_univ()
{
	ajax_combo3('ajax_admin.php','#tprofile','#col_acad_msg','#div_acad_det','.body_overlay','btn_acad_det_univ');
}

function IsDebared()
{
	var isdebar=$("#is_debarred").val();
	if(isdebar=='1')
	{
		$("#deb_lettno").attr("disabled", false);
		$("#DebarFrm").attr("disabled", false);
		$("#DebarTill").attr("disabled", false);
	}
	else
	{
		$("#deb_lettno").val("");
		$("#DebarFrm").val("");
		$("#DebarTill").val("");
		$("#deb_lettno").attr("disabled", true);
		$("#DebarFrm").attr("disabled", true);
		$("#DebarTill").attr("disabled", true);
	}
}

function val_exp_det()
{
	var html_elements = ['ExpLvl','sel_faculty_exp','sel_course_exp','sel_prev_desig','tch_clg','sel_prev_apt_type','exp_from','exp_till','ExpIsAppr']; //,'sel_level_exp','sel_dept_exp',
	var html_captions = ['Select Experience Level','Select Faculty','Select Course','Select Experience Designation','Enter Experience Teaching College','Select Appointment Type','Select Experience From','Select Experience Till','Select Approved Experience']; //'Select Department Level','Select Department',
	
	var sel_desig=$("#sel_prev_desig").val();
	if(sel_desig!="12")
	{
		html_elements.push("acad_tch_sub");
		html_captions.push("Enter Experience Teaching Subject");
	}
	
	var CfCgAffTo=$("#CfCgAffTo").val();
	if(CfCgAffTo=="0"){
		html_elements.splice(8, 0, 'oth_univ_name');
		html_captions.splice(8, 0, 'Enter University Name');
	}

	var ApprExp=$("#ExpIsAppr").val();
	if(ApprExp=="1"){
		html_elements.push("exp_approv_ltr", "exp_approv_dt");
		html_captions.push("Enter University Letter No.", "Enter University Letter Date");
	}

	for (var i = 0, len = html_elements.length; i < len; i++)
	{
		var html=html_elements[i];
		var spj=html_captions[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			$("#"+html).focus()
			$.alert({
				icon: 'fa fa-warning',
				title: 'Warning',
				content: 'Please ' + spj + '...!',
				type: 'red',
				typeAnimated: true,
				buttons: {
					close: function () {
					}
				}
			});
			return false;
		}	
	}
	
	ajax_combo3('ajax_admin.php','#tprofile','#panel_exp_det','#div_exp_det','.body_overlay','btn_exp_det');
	ajax_combo3('ajax_admin.php','#tprofile','#panel_pub_det','#div_pub_det','.body_overlay','btn_exp_det2');
}

function del_exp_det(Id)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3('ajax_admin.php','#tprofile','#panel_exp_det','#div_exp_det','.body_overlay','btn_exp_del',Id);
			},
			cancel: function () {
			}
		}
	});
}

//teacher taught subject 

function CheckDate2() {


	$('#taughtsub_till').keyup(function() {
  
	  // If value is not empty
	  if ($(this).val().length == 0) {
	    // Hide the element
		document.getElementById("CheckTill").disabled = false;
	  } else {
	    // Otherwise show it
		document.getElementById("CheckTill").disabled = true;
	  }
	}).keyup();

	if ($('[name="CheckTill"]').is(':checked')) {
		document.getElementById("taughtsub_till").disabled = true;
		document.getElementById("CheckTill").value = "1";
	}
	else{
		document.getElementById("taughtsub_till").disabled = false;
		document.getElementById("CheckTill").value = "0";
	}

	var taughtsub_from=$("#taughtsub_from").val();
	var taughtsub_till=$("#taughtsub_till").val();
	var CheckTill=$("#CheckTill").val();

	if(CheckTill == '1'){
		var taughtsub_tillCh = moment().format('YYYY-MM-DD');
	}else{
		var taughtsub_tillCh = taughtsub_till;
	}

	var firstDate = moment(taughtsub_from, 'YYYY-MM-DD');
	var secondDate = moment(taughtsub_tillCh, 'YYYY-MM-DD');
	var years = secondDate.diff(firstDate, 'year');
	firstDate.add(years, 'years');
	var months = secondDate.diff(firstDate, 'months');
	firstDate.add(months, 'months');
	var days = secondDate.diff(firstDate, 'days');
	if(isNaN(years)){years=0;}
	if(isNaN(months)){months=0;}
	if(isNaN(days)){days=0;}

	$("#taughtsub_tot").val(years + ' Years, ' + months + ' Months, ' + days + ' Days');

}


function FunctionTaughtSub() {

	var sel_facultyTaughtSub=$("#sel_facultyTaughtSub").val();
	var sel_courseTaughtSub=$("#sel_courseTaughtSub").val();
	var sel_courlvlTaughtSub=$("#sel_courlvlTaughtSub").val();
	var sel_deptTaughtSub=$("#sel_deptTaughtSub").val();
	var sel_subTaughtSub=$("#sel_subTaughtSub").val();
	var taughtsub_from=$("#taughtsub_from").val();
	//var taughtsub_till=$("#taughtsub_till").val();
	
	var html_elementss = ['sel_facultyTaughtSub','sel_courseTaughtSub','sel_courlvlTaughtSub','sel_deptTaughtSub','sel_subTaughtSub','taughtsub_from'];
	var html_captionss = ['Select Faculty','Select Course','Select Course Level','Select Department','Select Subject','Enter Date From'];
	for (var i = 0, len = html_elementss.length; i < len; i++)
	{
		var html=html_elementss[i];
		var spj=html_captionss[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			$("#"+html).focus()
			$.alert({
				icon: 'fa fa-warning',
				title: 'Warning',
				content: 'Please ' + spj + '...!',
				type: 'red',
				typeAnimated: true,
				buttons: {
					close: function () {
					}
				}
			});
			return false;
		}	
	}
	ajax_combo3('ajax_admin.php','#tprofile','#panel_teaching_sub','#div_pub_det','.body_overlay','btn_taughtsub_det');
}

function FunctionTaughtSubUpdate(del_id) {

	var sel_facultyTaughtSub=$("#sel_facultyTaughtSub").val();
	var sel_courseTaughtSub=$("#sel_courseTaughtSub").val();
	var sel_courlvlTaughtSub=$("#sel_courlvlTaughtSub").val();
	var sel_deptTaughtSub=$("#sel_deptTaughtSub").val();
	var sel_subTaughtSub=$("#sel_subTaughtSub").val();
	var taughtsub_from=$("#taughtsub_from").val();
	//var taughtsub_till=$("#taughtsub_till").val();
	
	var html_elementss = ['sel_facultyTaughtSub','sel_courseTaughtSub','sel_courlvlTaughtSub','sel_deptTaughtSub','sel_subTaughtSub','taughtsub_from'];
	var html_captionss = ['Select Faculty','Select Course','Select Course Level','Select Department','Select Subject','Enter Date From'];
	for (var i = 0, len = html_elementss.length; i < len; i++)
	{
		var html=html_elementss[i];
		var spj=html_captionss[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			$("#"+html).focus()
			$.alert({
				icon: 'fa fa-warning',
				title: 'Warning',
				content: 'Please ' + spj + '...!',
				type: 'red',
				typeAnimated: true,
				buttons: {
					close: function () {
					}
				}
			});
			return false;
		}	
	}
	ajax_combo3('ajax_admin.php','#tprofile','#panel_teaching_sub','#div_pub_det','.body_overlay','btn_taughtsub_detupdate','del_id');
}

function del_taughtsub_det(Id)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3('ajax_admin.php','#tprofile','#panel_teaching_sub','#div_pub_det','.body_overlay','btn_taughtsub_detete',Id);
			},
			cancel: function () {
				
			}
		}
	});	
}

function edit_taughtsub_det(Id)
{

	ajax_combo3('ajax_admin.php','#tprofile','#panel_teaching_sub','#div_pub_det','.body_overlay','btn_taughtsub_edit',Id);

}

//end

function IsApproveExp()
{
	var isappr=$("#ExpIsAppr").val();
	if(isappr=='1' || isappr=='4')
	{
		$("#exp_approv_ltr").attr("disabled", false);
		$("#exp_approv_dt").attr("disabled", false);
	}
	else
	{
		$("#exp_approv_ltr").val("");
		$("#exp_approv_dt").val("");
		$("#exp_approv_ltr").attr("disabled", true);
		$("#exp_approv_dt").attr("disabled", true);
	}
}

function val_qual_det()
{
	var html_elements = ['sel_faculty_qual','sel_level','txt_qual','txt_qual_yr','txt_clg_name','txt_univ_name','sel_cntry','sel_qual_reg_ct'];
	var html_captions = ['Select Faculty','Select Qualification Type','Select Qualification','Select Qualification Passing Year','Enter College Name','Enter University Name','Select University Country','Select Whether Qualification is Recognized by Central Council or Not'];
	for (var i = 0, len = html_elements.length; i < len; i++)
	{
		var html=html_elements[i];
		var spj=html_captions[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			$("#"+html).focus()
			$.alert({
				icon: 'fa fa-warning',
				title: 'Warning',
				content: 'Please ' + spj + '...!',
				type: 'red',
				typeAnimated: true,
				buttons: {
					close: function () {
					}
				}
			});
			return false;
		}	
	}
	
	ajax_combo3('ajax_admin.php','#tprofile','#panel_qual_det','#div_qual_det','.body_overlay','btn_qual_det');
}

function del_qual_det(Id)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3('ajax_admin.php','#tprofile','#panel_qual_det','#div_qual_det','.body_overlay','btn_qual_del',Id);
			},
			cancel: function () {
				
			}
		}
	});	
}

function val_pub_det()
{
	var CurAcaDet=$('#IsAcademicDet').val();
	if(CurAcaDet<1)
	{
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: 'Please Fill Current Academic Details...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		return false;
	}
	
	var html_elements = ['sel_pub_art_type','txt_pub_title','sel_pub_type','ResPubJrName','ResPubVolNo','ResPubIssueNo','ResPubPgFrom','ResPubPgTo','ResPubNamePub','txt_pub_date','txt_pub_no','sel_pub_desig','NoOfAuth'];

	var html_captions = ['Select Article Type','Enter Title Of Article / Book','Select Article Type','Enter Name Of Journal','Enter Volume No.','Enter Issue No.','Enter Page No. (From)','Enter Page No. (To)','Enter Name Of Publication','Select Year Of Publication','Enter Publication Number (ISSN No. / ISB No.)','Select Designation At Publication','Enter Number Of Authors'];
	for (var i = 0, len = html_elements.length; i < len; i++)
	{
		var html=html_elements[i];
		var spj=html_captions[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			$("#"+html).focus();
			$.alert({
				icon: 'fa fa-warning',
				title: 'Warning',
				content: 'Please ' + spj + '...!',
				type: 'red',
				typeAnimated: true,
				buttons: {
					close: function () {
					}
				}
			});
			return false;
		}	
	}

	var ResPubPgFrom=$("#ResPubPgFrom").val();
	var ResPubPgTo=$("#ResPubPgTo").val();
	if(ResPubPgTo<=ResPubPgFrom)
	{
		$("#ResPubPgTo").val("");
		$("#ResPubPgTo").focus;
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: 'Page No. To Must Be Greater Than Page No. From...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		return false;
	}

	var NoOfAuth=$("#NoOfAuth").val();
	for(var i=1; i<=NoOfAuth; i++)
	{
		var AthName=$("#Auth_"+i).val();
		if(AthName=="")
		{
			$("#Auth_"+i).focus();
			$.alert({
				icon: 'fa fa-warning',
				title: 'Warning',
				content: 'Please Enter Author Name...!',
				type: 'red',
				typeAnimated: true,
				buttons: {
					close: function () {
					}
				}
			});
			return false;
		}
	}
	
	ajax_combo3('ajax_admin.php','#tprofile','#panel_pub_det','#div_pub_det','.body_overlay','btn_publ_det');
}

function del_pub_det(Id)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3('ajax_admin.php','#tprofile','#panel_pub_det','#div_pub_det','.body_overlay','btn_publ_del',Id);
			},
			cancel: function () {
				
			}
		}
	});	
}

function val_conf_det()
{
	var html_elements = ['ConfLvl','ConfName','ConfDate','ConfVenue','ConfRole'];
	var html_captions = ['Select Conference Level','Enter Conference Name','Select Conference Date','Enter Conference Venue','Select Participated As'];
	for (var i = 0, len = html_elements.length; i < len; i++)
	{
		var html=html_elements[i];
		var spj=html_captions[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			$("#"+html).focus()
			$.alert({
				icon: 'fa fa-warning',
				title: 'Warning',
				content: 'Please ' + spj + '...!',
				type: 'red',
				typeAnimated: true,
				buttons: {
					close: function () {
					}
				}
			});
			return false;
		}	
	}

	var ConfDate=$("#ConfDate").val();
	var CurDate= moment().format('YYYY-MM-DD');;
	if(moment(ConfDate).isAfter(CurDate))
	{
		$("#ConfDate").val("");
		$("#ConfDate").focus();
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: 'Conference Date Must Be Less Than Today'+"'"+'s Date...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		return false;
	}
	
	ajax_combo3('ajax_admin.php','#tprofile','#panel_conf_det','#div_conf_det','.body_overlay','btn_conf_det');
}

function del_conf_det(Id)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3('ajax_admin.php','#tprofile','#panel_conf_det','#div_conf_det','.body_overlay','btn_conf_del',Id);
			},
			cancel: function () {
				
			}
		}
	});	
}

function val_bank_det()
{
	<?
	if (PARAM_CONFIG_MODE!='KIMS_KARAD') {
	?>
	var html_elements = ['sel_acc_type','txt_acc_no','txt_acc_bnk_name','txt_acc_br_name','txt_acc_br_ifsc','txt_acc_panno','txt_acc_hldr_name'];
	var html_captions = ['Select Account Type','Enter Account No.','Enter Bank Name','Enter Branch Name','Enter IFSC Code','Enter PAN No.','Enter Account Holder Name'];
	for (var i = 0, len = html_elements.length; i < len; i++)
	{
		var html=html_elements[i];
		var spj=html_captions[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			
			$("#"+html).focus()
			$.alert({
				icon: 'fa fa-warning',
				title: 'Warning',
				content: 'Please ' + spj + '...!',
				type: 'red',
				typeAnimated: true,
				buttons: {
					close: function () {
					}
				}
			});
			return false;
		}	
	}
	<?}?>
	ajax_combo3('ajax_admin.php','#tprofile','#panel_bank_det','#div_bank_det','.body_overlay','btn_bank_det');
}

function del_bank_det(Id)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3('ajax_admin.php','#tprofile','#panel_bank_det','#div_bank_det','.body_overlay','btn_bank_del',Id);
			},
			cancel: function () {
				
			}
		}
	});	
}

function val_doc_upd()
{
	ajax_combo3('ajax_admin.php','#tprofile','#panel_doc_upd','#div_doc_upd','.body_overlay','btn_doc_upd');
}

function del_doc_det(Id)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3('ajax_admin.php','#tprofile','#panel_doc_upd','#div_doc_upd','.body_overlay','btn_doc_del',Id);
			},
			cancel: function () {
				
			}
		}
	});	
}

$(document).ready(function (e) {
	$("#tprofile").on('submit',(function(e) {
		var html_elements = ['sel_doc_type','DocFilePath'];
		var html_captions = ['Select Document Type','Select File To Upload'];
		
		var DocTypeId=$("#sel_doc_type").val();
		if(DocTypeId!='')
		{
			var IssueDt=$("#DocIssueDtCompl").val();
			if(IssueDt=="1")
			{
				html_elements.push("DocIssueDate");
				html_captions.push("Select Date Of Issue");
			}
			var IssueBy=$("#DocIssueByCompl").val();
			if(IssueBy=="1")
			{
				html_elements.push("DocIssuedBy");
				html_captions.push("Enter Issued By Authority");
			}
		}
		
		for (var i = 0, len = html_elements.length; i < len; i++)
		{
			var html=html_elements[i];
			var spj=html_captions[i];
			var avg=document.getElementsByName(html)[0].value;
			if(avg=='')
			{
				$("#"+html).focus()
				$.alert({
					icon: 'fa fa-warning',
					title: 'Warning',
					content: 'Please ' + spj + '...!',
					type: 'red',
					typeAnimated: true,
					buttons: {
						close: function () {
						}
					}
				});
				return false;
			}	
		}

		e.preventDefault();
		$.ajax({
        	url: "ajax_admin.php?spcl_value=btn_doc_upd",
			type: "POST",
			data:  new FormData(this),
			beforeSend: function() {
				$('#div_doc_upd').fadeOut("slow");
				$('.body_overlay').show();
			},
			contentType: false,
    	    processData:false,
			success: function(response) {
				$('#panel_doc_upd').html(response);
				$('.body_overlay').hide();
				setTimeout(function() {
					$('#div_doc_upd').fadeIn("slow");
				}, 3000);
				setTimeout(function() {
					$('#div_doc_upd').fadeOut("slow");
				}, 6000);
			}	        
	   	});
	}));

	//For Common Back Button In College, Faculty & HOD Logins...
	var BackCounter=$('#BackCounter').val();
	//alert(parseInt(BackCounter));
	if(parseInt(BackCounter)==0){
		$("#commom_back").css("display", "block");
	}else{
		$("#commom_back").css("display", "none");
	}
	
	//To Set Retirement Date On The Basis Of BirthDate...
	var date1 = document.getElementById("hid_tdob").value;
	if(date1!="")
	{
		var date = new Date(Date.parse(date1));
		var year = date.getFullYear();

		var ArrYears = [year];
		for(var i=0;i<64;i++)
		{
			year++;
			ArrYears.push(year);
		}
		var Counter=0;
		for(var j=0; j<ArrYears.length; j++)
		{
			if(ArrYears[j]%4==0)
			{
				Counter++;
			}
		}
		
		var TotalDays=23360+Counter;
		
		date.setDate(date.getDate() + TotalDays);
		var RtDate = date.toDateString();
		var RtDate = new Date(Date.parse(RtDate));
		var RtYear = RtDate.getFullYear();
		var RtMnth = RtDate.getMonth() + 1;
		if(RtMnth<10){RtMnth='0'+RtMnth;}
		var RtDays = RtDate.getDate();
		if(RtDays<10){RtDays='0'+RtDays;}
		
		var FinalDate=RtYear+"-"+RtMnth+"-"+RtDays;
		//var MilliSec = Date.parse(RtDate);
		//alert(FinalDate);
		
		//document.getElementById("do_retire").value = FinalDate;
	}
	
	
});

function overlay()
{
	$('.body_overlay').fadeIn();
	setTimeout(function() {
		$('.body_overlay').fadeOut("slow");
	}, 1200);
	$('#body_main').fadeIn("slow");
	/* var ProfileStat=$("#ProfileStat").val();
	if(ProfileStat!="NA" && ProfileStat!="")
	{
		var hid_elements = document.tprofile.elements['Arr_HtmlNameDisbl[]'];
		for(var i=0; i < hid_elements.length; i++)
		{
			var a=hid_elements[i].value;
			$("#"+a).attr("disabled",true);
		}
	} */
}

function submit_profile()
{
	var QualDet=$('#IsQualifyDet').val();
	var CurAcaDet=$('#IsAcademicDet').val();
	var BankDet=$('#IsBankDet').val();
	var DocDet=$('#IsDocDet').val();

	if(QualDet>0 && CurAcaDet>0 && BankDet>0 && DocDet>0){
		ajax_combo3('ajax_admin.php','#tprofile','#final_msg','','.body_overlay','btn_final');
	}else{
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: 'Incomplete Profile, Please Fill Your Profile Information Before Submitting...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		return false;
	}
}
function submit_profile_colg()
{
	ajax_combo3('ajax_admin.php','#tprofile','#final_msg_colg','','.body_overlay','btn_final_colg');
}
function submit_profile_fac()
{
	ajax_combo3('ajax_admin.php','#tprofile','#final_msg_fac','','.body_overlay','btn_final_fac');
}
function reject_profile_fac()
{
	ajax_combo3('ajax_admin.php','#tprofile','#final_msg_fac','','.body_overlay','btn_reject_fac');
}

function submit_profile_hod()
{
	ajax_combo3('ajax_admin.php','#tprofile','#final_msg_hod','','.body_overlay','btn_final_hod');
}

function ChkOthColg()
{
	var ColValue=$("#tch_clg").val();
	$("#oth_colg").val("");
	$("#oth_colg").prop("disabled", true);
	if(ColValue=="OTH")
	{
		$("#oth_colg").prop("disabled", false);
	}
}

//To Validate Profile Photo Type...
function ChkProfPic(file){
	var fileName = file.files[0].name;
	var filesize = file.files[0].size;
	if(filesize>50000)
	{
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: 'File Size Must Be Less Than 50Kb...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
					$("#profile_img").attr("src","../images/noimage.jpg");
					file.value = "";
					file.focus();
				}
			}
		});
		return false;
	}
	var fileNameExt = fileName.substr(fileName.lastIndexOf('.') + 1);
	if(fileNameExt !='jpg' || ileNameExt !='png')
	{
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: 'Invalid File Type...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
					$("#profile_img").attr("src","../images/noimage.jpg");
					file.value = "";
					file.focus();
				}
			}
		});
		return false;
	}
	/* var fileName = file.files[0].name;
	var fileNameExt = fileName.substr(fileName.lastIndexOf('.') + 1);
	if(fileNameExt !='jpg' || ileNameExt !='png')
	{
		$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: 'Invalid File Type...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		file.value = "";
		file.focus();
		return false;
	} */
}

function SubmitTeacher()
{
	if(document.getElementById('CbUndertaking').checked) {
		$("#final_submit").prop("disabled", false);
	} else {
		$("#final_submit").prop("disabled", true);
	}
}
</script>
<style>
.panel-heading
{
	background-color:#d8d6d4 !important;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script src="../js/ajax_js.js"></script>

</head>
<body onload="overlay();">
	<!--<h5 style="color:red;text-align:center;">This Is For Testing Purpose Only...</h5>-->
	<h5 style="color:red;text-align:center;"><?echo $DispMsg;?></h5>
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<div class="container-fluid" id="body_main" style="display: none; padding-bottom:10px;">
		<form name="tprofile" id="tprofile" method="post" enctype="multipart/form-data" class="form-group" style="font-size:12.5px;" autocomplete="off">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Personal Details</strong></div>
				<div class="panel-body" style="background-color:#EEEEEE;" id="panel_pers_det">
				<? require('f_teacherprofile.php');?>
				</div>
			</div>

			<div id="panel_qual_det" style="margin-bottom:20px;">
				<? require('f_teacherqual.php');?>
			</div>
			
			<div style="margin-bottom:20px;">
				<div class="panel panel-default">
					<div class="panel-body" id="panel_othedu_det" style="background-color:#EEEEEE;">
						<? require('f_teacherothedu.php');?>
					</div>
				</div>
			</div>
			
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Current Academic Details</strong></div>
				<div class="panel-body" style="background-color:#EEEEEE;" id="panel_acad_det">
				<? require('f_teacheracad.php');?>	
				</div>
			</div>
			<?if (PARAM_CONFIG_MODE=="KIMS_KARAD") {?>
			<div id="panel_teaching_sub" style="margin-bottom:20px;">
				<? require('f_teachertaught.php');?>
			</div>
			<?}?>
			<?if (PARAM_CONFIG_MODE!="KIMS_KARAD" && $_SESSION['troleid']!="R5") {?>
			<div id="panel_trnsfr_det" style="margin-bottom:20px;">
				<? require('f_teachertransfer.php');?>
			</div>
			<?}?>

			<div id="panel_exp_det" style="margin-bottom:20px;">
				<? require('f_teacherexp.php');?>
			</div>
			
			<div id="panel_exp_sum_final" style="margin-bottom:20px;">
				<? require('f_teacherexpsumfinal.php'); ?>
			</div>
			
			<!--<div id="panel_exp_sum" style="margin-bottom:20px;">
				<?// require('f_teacherexpsum.php'); ?>
			</div>-->

			<div id="panel_pub_det" style="margin-bottom:20px;">
				<? require('f_teacherpub.php');?>
			</div>
			
			<div id="panel_conf_det" style="margin-bottom:20px;">
				<? require('f_teacherconf.php');?>
			</div>

			<div id="panel_bank_det" style="margin-bottom:20px;">
				<? require('f_teacherbank.php');?>
			</div>

			<div id="panel_doc_upd" style="margin-bottom:0px;">
				<? require('f_teacherdoc.php'); ?>
			</div>
			
			<div id="DesignationPatchTutor"></div>
			<div id="DesignationPatchTutor1"></div>
			<input type="hidden" id="TeacherId" name="TeacherId" value="<?php echo $a;?>">
			<input type="hidden" id="TId" name="TId" value="<?echo $b;?>" />
			<?
				$ProfileStat=get_val("select ProfileStat from ". TABLE_TPROFILE ." where TId='$b' and TeacherId='$a' limit 1","ProfileStat");
				if($ProfileStat=="NA" and $forverify_colg!="True" and $forverify_fac!="True" and $forverify_hod!="True"){
			?>
				<div style="margin-top:10px;">
					<b>Note: </b><span style="color:red;">Please Click On Submit Button To Send Your Application For Further Process...! </span>
				</div>
				<div style="margin-top:10px;">
					<input type="checkbox" name="CbUndertaking" id="CbUndertaking" onclick="return SubmitTeacher();" /> I hereby submit an undertaking that all information submitted by me in Academic Online Teachers Database is 100% correct. I am completely responsible for this information. In case, if any information is found incorrect or false in future, I shall be liable for disciplinary action as decided by the University as well as I am also aware that University shall withdraw approval & PG Recognition granted to my appointment.
				</div>
				<div style="margin-top:10px; text-align:center;">
					<input type="button" name="final_submit" id="final_submit" value="Submit Profile" class="btn btn-primary btn-sm" onclick="return submit_profile();" disabled />
					<p id="final_msg"></p>
				</div>
			<?	}
				elseif($ProfileStat=="NA" and ($forverify_colg=="True" or $forverify_fac=="True" or $forverify_hod=="True")){
					new_alert("fa fa-warning", "Warning", "Profile Is Not Submitted By Teacher, Would You Like To View Incomplete Profile?", "red", "View", "", "Cancel", "list_teacher.php");
				}

				$back_counter=0;
				if($ProfileStat=="T" and $forverify_colg=="True")
				{
					$back_counter++;
			?>
					<div style="margin-top:10px; text-align:center;">
						<input type="button" name="final_submit_colg" id="final_submit_colg" value="Verify Profile" class="btn btn-primary btn-sm" onclick="return submit_profile_colg();" />
						<a href="<?echo $BackUrl; ?>" class="btn btn-danger btn-sm">Back</a>
						<p id="final_msg_colg"></p>
					</div>
			<?
				}
				if(($ProfileStat=="T" or $ProfileStat=="C") and $forverify_fac=="True")
				{
					$back_counter++;
					$BtnVal="Verify Profile";
					if($ProfileStat=="T"){
						$BtnVal="College & Faculty Level Verification";
						$SkipVal="True";
					}
			?>
					<div style="margin-top:10px; text-align:center;">
						<input type="button" name="final_submit_fac" id="final_submit_fac" value="<?echo $BtnVal;?>" class="btn btn-primary btn-sm" onclick="return submit_profile_fac();" />
						<input type="button" name="reject_fac" id="reject_fac" value="Reject Profile" class="btn btn-danger btn-sm" onclick="return reject_profile_fac();" />
						<a href="<?echo $BackUrl; ?>" class="btn btn-danger btn-sm">Back</a>
						<a href="TeacherPdf.php?a=<? echo base64_encode($a); ?>&b=<?echo base64_encode($b); ?>" class="btn btn-success btn-sm" target="_blank" >Print</a>
						<p id="final_msg_fac"></p>
					</div>
			<?
				}
				if($ProfileStat=="F" and $forverify_hod=="True")
				{
					$back_counter++;
			?>
					<div style="margin-top:10px; text-align:center;">
						<input type="button" name="final_submit_hod" id="final_submit_hod" value="Verify Profile" class="btn btn-primary btn-sm" onclick="return submit_profile_hod();" />
						<a href="<?echo $BackUrl; ?>" class="btn btn-danger btn-sm">Back</a>
						<p id="final_msg_hod"></p>
					</div>
			<?
				}

				?><input type="hidden" name="BackCounter" id="BackCounter" value="<?echo $back_counter;?>" /><?
				if($forverify_colg=="True" or $forverify_fac=="True" or $forverify_hod=="True")
				{
					if ($Rel=="2") {
						$url="ResignTeacherList.php";
					}elseif ($Rel=="3") {
						$url="DeathTeacherList.php";
					}elseif ($Rel=='4') {
						$url="RetiredTeacherList.php";
					}
					else{
						$url="list_teacher.php";
					}
			?>
					<!--<div style="margin-top:10px; text-align:center;" style="display:none;" id="commom_back">
						<a href="<? echo $url; ?>" class="btn btn-danger btn-sm">Back</a>
						<a href="TeacherPdf.php?a=<? echo base64_encode($a); ?>&b=<?echo base64_encode($b); ?>" class="btn btn-success btn-sm" target="_blank" >Print</a>
					</div>-->
			<?
				}
				if($back_counter==0)
				{
			?>
					<div style="margin-top:10px; text-align:center;">
						<a href="<?echo $BackUrl; ?>" class="btn btn-danger btn-sm">Back</a>&nbsp;&nbsp;
						<a href="TeacherPdf.php?a=<? echo base64_encode($a); ?>&b=<?echo base64_encode($b); ?>" class="btn btn-success btn-sm" target="_blank" >Print</a>
					</div>
			<?
				}
				// style="width:1300px;"  style="padding-top: 3px; padding-bottom: 5px; height: 25px;"
			?>
					<!-- <div style="margin-top:10px; text-align:center;" style="display:none;" id="commom_back"> -->
						<!--<a href="<? echo $url; ?>" class="btn btn-danger btn-sm">Back</a>-->
						<!-- <a href="TeacherPdf.php?a=<? echo base64_encode($a); ?>&b=<?echo base64_encode($b); ?>" class="btn btn-success btn-sm" target="_blank" >Print</a>
					</div> -->
		</form>
	</div>

<?php include ("../shared/footer.php");?>
<script type="text/javascript">$("#body_main").css("display", "block");</script>
<?
if($fact_login){
	?>
		<script>
			$(document).ready(function(){
				/* $("#tprofile :input").prop("disabled", true);
				$("#tprofile :input[type='hidden']").prop("disabled", false); */
				$("#final_submit_fac").attr("disabled", false);
				/* $("#btn_acad_det").css("display","none");
				$("#btn_acad_det_univ").css({"display":"initial","float":"right"});
				$("#btn_acad_det_univ").attr("disabled", false);
				$("#ug_appr_ltr").attr("disabled", false);
				$("#pg_recg_ltr").attr("disabled", false);
				$("#sel_curr_desig").attr("disabled", false);
				$("#sel_curr_desigpg").attr("disabled", false);
				$("#muhs_pg_guide").attr("disabled", false);
				$("#muhs_phd_guide").attr("disabled", false);
				$("#muhs_appr_ug").attr("disabled", false);
				$("#muhs_appr_pg").attr("disabled", false); */
			});
		</script>
	<?
}
?>

</body>
</html>
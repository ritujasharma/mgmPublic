 <?php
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

if($_GET['A']!='')
{
	$sid=base64_decode($_GET['A']);
}

$query="select * from " . TABLE_ICRREGN . " where FormNo='$sid'";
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
$sel_gender = $fetch['Sex'];
$email = $fetch['EMail'];
$mob_no = $fetch['Mobile'];
$ProfImg=$fetch['ProfImg'];
$SignImg=$fetch['SignImg'];
$m_uniq_id=$fetch['uniq_id'];
$Readonly='readonly';
$MobileReadonly='readonly';
if(empty($mob_no))
{
	$MobileReadonly='';
}
if($m_mode=='admin'){ $MobileReadonly=$Readonly=''; }
$sel_session = get_val("select SnNo from Sessions where SnStatus='O' limit 1","SnNo");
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

function final_save()
{
	document.stu_app.action="upload_doc.php";
	return true;
}

function app_save(){
	
	document.stu_app.action="stud_reg_form_save.php";
	return true;
}

function doc_save(){
	document.stu_app.action="upload_doc.php";
	return true;
}

function application_save()
{
	document.stu_app.action="stud_reg_form_save.php";
	return true;
}

function application_upload()
{
	document.stu_app.action="stud_reg_form_save.php";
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
	if(filesize>200000)
	{
		alert("File Size Must Be Less Than 200Kb...!");
		file.value = "";
		file.focus();
		$("#"+imgid).attr("src","");
		return false;
	}
	var fileNameExt = fileName.substr(fileName.lastIndexOf('.') + 1);
	if(fileNameExt !='jpg' && fileNameExt !='png' && fileNameExt !='PNG' && fileNameExt !='JPG')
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
<div class="container-fluid">
<div class="panel panel-default" style="border-color: #9a9190;margin-top:-10px;">
    <div class="panel-heading" style="background-color: #9a9190; border-color: #9a9190;">Student Details</div>
     <div class="panel-body">
		<div class="row">
			<!-- <div class="col-md-3 form-group">
				<label>Last Name<font color='red'>*</font></label>
				<input type="text" name="stu_lname" id="stu_lname" class="form-control input-sm"  placeholder="Last Name" style="text-transform:uppercase" maxlength="20" value="<?echo $stu_lname;?>" <?echo $Readonly;?>>
			</div> -->
		
			<div class="col-md-4 form-group">
				<label>Student Name<font color='red'>*</font></label>
				<input type="text" name="stu_fname" id="stu_fname" class="form-control input-sm" placeholder="First Name" style="text-transform:uppercase" value="<?echo $stu_fname;?>" <?echo $Readonly;?>>
			</div>
			
			<div class="col-md-4 form-group">
				<label>Father Name<font color='red'>*</font></label>
				<input type="text" name="stu_mname" id="stu_mname" class="form-control input-sm"  placeholder="Middle Name" style="text-transform:uppercase" value="<?echo $stu_mname;?>" <?echo $Readonly;?>>
			</div>
			
			<div class="col-md-4 form-group">
				<label>Mother Name<font color='red'>*</font></label>
				<input type="text" name="stu_mothname" id="stu_mothname" class="form-control input-sm"  placeholder="Mother Name" style="text-transform:uppercase" value="<?echo $stu_mothname;?>" <?echo $Readonly;?>>
			</div>
		</div>
		<div class="row">
			<div class="col-md-3 form-group">
				<label>Gender<font color='red'>*</font></label>
				<input type="text" name="sel_gender" id="sel_gender" class="form-control input-sm"  placeholder="Gender" style="text-transform:uppercase" value="<?echo $sel_gender;?>" readonly>
			</div>
			
			<div class="col-md-3 form-group">
				<label>Date of Birth <font style="color:red;">*</font></label>
				<input class="form-control input-sm" type="date" name="txt_dob" id="txt_dob" value="<?echo $stu_dob;?>" <?echo $Readonly;?>>
			</div>
			
			<div class="col-md-3 form-group">
				<label>Email ID<font color='red'>*</font></label>
				<input type="email" name="txt_email" id="txt_email" class="form-control input-sm" placeholder="Enter Email ID" pattern="[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{1,63}$" value="<?echo $email;?>" readonly>
			</div>
		
			<div class="col-md-3 form-group">
				<label>Mobile No.<font color='red'>*</font></label>
				<input type="text" name="txt_mob_no" class="form-control input-sm" id="txt_mob_no" maxlength="10" onkeypress="return isNumber(event)" placeholder="Enter Mobile No." value="<?echo $mob_no;?>" <?echo $MobileReadonly;?>>
			</div>
		</div>
		
		<div class="row">
			<div class="col-md-3">
				<div class="row">
					<div class="form-group col-md-12 text-center" id="targetLayer">
						<?
							$ProfilePath="../uploads/".$m_uniq_id."/".$ProfImg;
							if(!file_exists($ProfilePath))
							{
								$ProfilePath="../uploads/NoImgProf.jpg";
								$RemoveRequire = "required";
							}
							else
							{
								$FoundProfile = 1;
								$RemoveRequire = "";
							}
							$time = date("H:i:s");
						?>
						<img id="profile_img" name="profile_img" src="<?echo $ProfilePath;?>?time=<?=$time;?>" width="150px" height="135px" alt="Profile Image" />
					</div>
				</div>
				<div class="row">
					<div class="form-group col-md-12">
						<? 
							// if($m_mode!="admin")
							// {
								$ImgIdP="'profile_img'";
								input_type('Upload Photo','file','ProfImg','ProfImg',$ProfImg,'form-control input-sm','','','',$RemoveRequire,'','','','onchange="showPreview(this);ChkProfPic(this,'.$ImgIdP.');"','',$style,'','1');
							// }
						?>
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
								$RemoveRequire = "required";
							}
							else
							{
								$FoundSign = 1;
								$RemoveRequire = "";
							}
							$time = date("H:i:s");
						?>
						<img style="margin-bottom:35px;" id="sign_img" name="sign_img" src="<?echo $SignPath;?>?time=<?=$time;?>" width="190px" height="100px" alt="Signature Image" />
					</div>
				</div>
				<div class="row">
					<div class="form-group col-md-12">
						<? 
							// if($m_mode!="admin")
							// {
								$ImgIdS="'sign_img'";
								input_type('Upload Signature','file','SignImg','SignImg',$SignImg,'form-control input-sm','','','',$RemoveRequire,'','','','onchange="showPreviewsign(this);ChkProfPic(this,'.$ImgIdS.');"','',$style,'','1'); 
							// }
						?>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-5 col-md-offset-5">
			<input type="submit" name="SubmitForm" id="SubmitForm" value="Submit Form" class="btn btn-primary btn-sm" onclick='app_save();'>
		</div>
		<input type="hidden" name="m_mode" id="m_mode" value="<?echo $m_mode;?>">
		<input type="hidden" name="FormNo" id="FormNo" value="<?echo $sid;?>">
		<?php 
		if ($uniq_id == '') 
		{
			?>
			<input type="hidden" name="uniq" id="uniq" value="<?php echo $m_uniq_id; ?>">
			<?php
		}
		else
		{
			?>
			<input type="hidden" name="uniq" id="uniq" value="<?echo $uniq_id;?>">
			<?php
		}
		?>
		<input type="hidden" name="DisableSqlCheckInjection" id="DisableSqlCheckInjection" value="1">
	</div>
</div>
</div>
</div>
</form>
</body><br>
<script type="text/javascript" src="../js/jquery.min.js"></script>
<link href="../css/bootstrap-datepicker.css" rel="stylesheet">  
<script src="../js/jquery1.9.1.js"></script>
<script type="text/javascript">
	<?php
	if($m_mode!="admin")
	{
		if ($FoundProfile == 1) 
		{
			?>
			$('#ProfImg').attr('disabled','disabled');
			<?php
		}
		if ($FoundSign == 1) 
		{
			?>
			$('#SignImg').attr('disabled','disabled');
			<?php
		}
	}
	?>
</script>
<?php require_once ("../shared/footer.php"); ?>
</html>
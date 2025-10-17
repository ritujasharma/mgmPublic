<?php 
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/header_menu2.php");
require_once("../shared/table_config.php");
require_once("app_post.php");
$sid=$_SESSION['FormNo'];
$uniq_id=$_SESSION['uniq_id']; //for student
$m_uniq_id=$_GET['uniq_id']; //for university view
$CgCode=$_SESSION['CgCode']; //for College login and to know student form fill in which college
$CfCoId=$_SESSION['CfCoId']; //To know College is belong to the which course(used for college & student)
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$m_mode=$_REQUEST['mode'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<script type="text/javascript" src="../js/jsapi.js"></script>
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
</style>
</head>
<body>
<div class="container">
	<div class="panel panel-default" style="border-color: #9a9190;margin-top:-10px;">
		<form name="stu_reg_from_pg" method="post"> 
	    <div class="panel-heading" style="background-color: #9a9190; border-color: #9a9190;"><b>Personal Details</b></div>
	     <div class="panel-body">
		 <div class="col-md-12"><p class="text-danger text-bold">Note : Name Should Be As per mentioned in last qualifying Degree.</p></div>
		  <div class="col-md-12">
		   <div class="row">
			<div class="col-md-3 form-group">
			 <label>Full Name of the Student in</label>
			 <input type="text" name="stu_fullname" id="stu_lname" class="form-control"  placeholder="Full Name of the Student" maxlength="20" value="">
			</div>
			   
			<div class="col-md-3 form-group">
			 <label>Mother’s Name (First)</label>
			 <input type="text" name="stu_mothname" id="stu_mothname" class="form-control"  placeholder="Mother Name" maxlength="20" value="">
			</div>			
			<div class="col-md-3 form-group">
			 <label>Name of the College</label>
			 <input type="text" name="stu_coname" id="stu_coname" class="form-control" placeholder="Name of the College" maxlength="20" value="" required>
			</div>
			
			<div class="col-md-3 form-group">
			 <label>Date of Admission</label>
			 <input type="date" name="stu_date" id="stu_date" class="form-control"  value="">
			</div>

		   </div>
		  </div>
		  <div class="col-md-12">
		   <div class="row">
			<div class="col-md-3 form-group">
			 <label>Date of Joining to the Course</label>
			 <input type="date" name="stu_doj" id="stu_doj" class="form-control"  placeholder="" value="">
			</div>
			   
			<div class="col-md-3 form-group">
			 <label>E-mail ID</label>
			 <input type="email" name="stu_email" id="stu_email" class="form-control"  placeholder="Email-id"  value="">
			</div>			
			<div class="col-md-3 form-group">
			 <label>Mobile No. of Student</label>
			 <input type="text" name="stu_coname" id="stu_coname" class="form-control" placeholder="Mobile No." maxlength="12" value="" required>
			</div>
			
			<div class="col-md-3 form-group">
			 <label>Gender</label>
		 <? sel_property("sel_gender","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='SX' order by CdSeq",'CdCode','CdDesc',$sel_gender,'0','1','','form-control small'); ?>
			</div>

		   </div>
		  </div>
		  <div class="col-md-12">
		   <div class="row">
			<div class="col-md-3 form-group">
			<label>Date of Birth <font style="color:red;">*</font></label>
			<input class="form-control" type="date" name="txt_dob" value="" placeholder="" id="dob">
			</div>
			   
			<div class="col-md-3 form-group">
			 <label>Birth Place</label>
			 <input type="text" name="stu_birth_place" id="stu_birth_place" class="form-control"  placeholder="Birth Place"  value="">
			</div>			
			<div class="col-md-3 form-group">
			 <label>Nationality</label>
			<select class="form-control" id="stu_gender" name="stu_gender">
			    <option value="">Select</option>
			    <option value="Indian" >Indian</option>
			    <option value="Foreigner">Foreigner</option>
			</select>
			</div>
			
			<div class="col-md-3 form-group">
			 <label>Domicile State if Indian</label>
		 	<? sel_property("sel_domi","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='DO' order by CdSeq",'CdCode','CdDesc',$sel_domi,'0','0','','form-control')?>
			</div>

		   </div>
		  </div>
		  <div class="col-md-12">
		   <div class="row">
			<div class="col-md-3 form-group">
			<label>Aadhar Card No. (For Indian Citizen)</label>
		 	<input type="text" name="txt_adhar" id="txt_adhar" class="form-control" placeholder="Enter Aadhaar Card Number" value="<?echo $adhaar;?>" maxlength="15">
			</div>
			   
			<div class="col-md-3 form-group">
			<label>Voter ID</label>
			 <input type="text" name="txt_voter" id="txt_voter" class="form-control" placeholder="Enter Voter ID" value="<?echo $voter;?>" maxlength="20">
			</div>			
			<div class="col-md-3 form-group">
			 <label>Orgon Donation Willingness</label>
			<select class="form-control" id="stu_gender" name="stu_gender">
			    <option value="">select</option>
			    <option value="Yes" >Yes</option>
			    <option value="No">No</option>
			</select>
			</div>
			
			<div class="col-md-3 form-group">
			 <label>Last Degree Aquried from MUHS</label>
		 	<select class="form-control" id="stu_gender" name="stu_gender">
			    <option value="">Select</option>
			    <option value="Yes" >Yes</option>
			    <option value="No">No</option>
			</select>
			</div>

		   </div>
		  </div>

		  <div class="col-md-12">
		   <div class="row">
			<div class="col-md-3 form-group">
			<label>Constitutional Category of Student</label>
			<? sel_property("sel_stu_cate","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='CS' and CdCode not in('GEN','STP','STH','MOBC')",'CdCode','CdDesc',$sel_stu_cate,'0','0','','form-control')?>
			</div>
			   
			<div class="col-md-3 form-group">
			<label>Sub caste (Mandatory)</label>
			 <input type="text" name="txt_voter" id="txt_voter" class="form-control" placeholder="Sub caste" value="<?echo $voter;?>" maxlength="20">
			</div>			
			<div class="col-md-3 form-group">
			 <label>Constitutional Category of Admission</label>
			<? sel_property("sel_stu_cate","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='CS' and CdCode not in('GEN','STP','STH','MOBC')",'CdCode','CdDesc',$sel_stu_cate,'0','0','','form-control')?>
			</div>
		   </div>
		  </div>

		<div class="col-md-12">
		   <div class="row">
			<div class="col-md-6 form-group">
				 <label>Central / State Council Permanent Registration No. & Issuing Date & Valid Upto</label>
			 	<input type="text" name="" class="form-control">
			</div>
		</div>
		</div>
		<div class="col-md-12">
		   <div class="row">
		   	<div class="panel-heading" style="background-color: #9a9190; border-color: #9a9190;"><b>Details of Entrance Examination</b></div>
	     	<div class="panel-body">
		   		<!-- <div class="col-md-12">
		   			<label><span style="font-weight: 900;">Details of Entrance Examination</span></label>
		   		</div> -->
	   			<div class="col-md-3 form-group">
	   				<label>a) Name of Entrance Examination</label>
	   				<input type="text" name="" class="form-control">
	   			</div>
	   			<div class="col-md-3 form-group">
		   			<label>b) Month & Year of Passing</label>
		   			<input type="text" name="" class="form-control">
		   		</div>
		   		<div class="col-md-3 form-group">
		   			<label>c) Marks obtained</label>
		   			<input type="text" name="" class="form-control">
		   		</div>
		   		<div class="col-md-3 form-group">
		   			<label>d) Percentage of Marks</label>
		   			<input type="text" name="" class="form-control">
		   		</div>	
		   	</div>
		   </div>
		</div>

		<div class="col-md-12">
		   <div class="row">
		   		<div class="panel-heading" style="background-color: #9a9190; border-color: #9a9190;"><b>Qualification</b></div>
	     	<div class="panel-body">
		   		<div class="col-md-12">
		   			<label><span style="font-weight: 900;"></span> Bachelor’s Degree</label>
		   		</div>
	   			<div class="col-md-2 form-group">
	   				<label>Subject / Course</label>
	   				<input type="text" name="" class="form-control">
	   			</div>
	   			<div class="col-md-2 form-group">
		   			<label>ICC Completion Date</label>
		   			<input type="date" name="" class="form-control">
		   		</div>
		   		<div class="col-md-3 form-group">
		   			<label>Name of University</label>
		   			<input type="text" name="" class="form-control">
		   		</div>
		   		<div class="col-md-3 form-group">
		   			<label>Additional Qualification Details</label>
		   			<input type="text" name="" class="form-control">
		   		</div>
		   		<div class="col-md-2 form-group">
		   			<label>Month & Year of passing</label>
		   			<input type="text" name="" class="form-control">
		   		</div>	
		   	</div>
		   </div>
		</div>

		<div class="col-md-12">
		   <div class="row">
		   		<div class="col-md-12">
		   			<label><span style="font-weight: 900;">Diploma</span></label>
		   		</div>
	   			<div class="col-md-2 form-group">
	   				<label>Subject / Course</label>
	   				<input type="text" name="" class="form-control">
	   			</div>
	   			<div class="col-md-2 form-group">
		   			<label>ICC Completion Date</label>
		   			<input type="date" name="" class="form-control">
		   		</div>
		   		<div class="col-md-3 form-group">
		   			<label>Name of University</label>
		   			<input type="text" name="" class="form-control">
		   		</div>
		   		<div class="col-md-3 form-group">
		   			<label>Additional Qualification Details</label>
		   			<input type="text" name="" class="form-control">
		   		</div>
		   		<div class="col-md-2 form-group">
		   			<label>Month & Year of passing</label>
		   			<input type="text" name="" class="form-control">
		   		</div>	
		   </div>
		</div>
		<div class="col-md-12">
		   <div class="row">
		   		<div class="col-md-12">
		   			<label><span style="font-weight: 900;">Postgraduate Degree</span></label>
		   		</div>
	   			<div class="col-md-2 form-group">
	   				<label>Subject / Course</label>
	   				<input type="text" name="" class="form-control">
	   			</div>
	   			<div class="col-md-2 form-group">
		   			<label>ICC Completion Date</label>
		   			<input type="date" name="" class="form-control">
		   		</div>
		   		<div class="col-md-3 form-group">
		   			<label>Name of University</label>
		   			<input type="text" name="" class="form-control">
		   		</div>
		   		<div class="col-md-3 form-group">
		   			<label>Additional Qualification Details</label>
		   			<input type="text" name="" class="form-control">
		   		</div>
		   		<div class="col-md-2 form-group">
		   			<label>Month & Year of passing</label>
		   			<input type="text" name="" class="form-control">
		   		</div>	
		   </div>
		</div>

		<div class="col-md-12">
		   <div class="row">
	   			<div class="col-md-4 form-group">
	   				<label>Internship training completed on (specify date)</label>
	   				<input type="date" name="" class="form-control">
	   			</div>
	   			<div class="col-md-8 form-group">
		   			<label>Student from MUHS Affilated Government / Corporation / Government Aided specify period of Bond</label>
		   			<input type="text" name="" class="form-control">
		   		</div>
		   </div>
		</div>

		<div class="col-md-12">
		   <div class="row">
	   			<div class="col-md-3 form-group">
	   				<label>Special Reservation, if any</label>
		   			<select class="form-control" id="stu_gender" name="stu_gender">
					    <option value="">Select</option>
					    <option value="PH" >PH</option>
					    <option value="HA">HA</option>
					</select>
	   			</div>
	   			<div class="col-md-9 form-group">
		   			<label>Willingness about organ donation after accidental death for transplantation / donor card will be issued </label>
		   			<select class="form-control" id="stu_gender" name="stu_gender">
					    <option value="">Select</option>
					    <option value="yes" >yes</option>
					    <option value="no">no</option>
					</select>
		   		</div>
		   </div>
		</div>

		<div class="col-md-12">
		   <div class="row">
	   			<div class="col-md-3 form-group">
	   				<label>In-Service Quota, if any</label>
		   			<select class="form-control" id="stu_gender" name="stu_gender">
					    <option value="">Select</option>
					    <option value="Medical Officer" onclick="myFunction()">Medical Officer(DHS)</option>
					    <option value="In-Service Medical">In-Service Medical Personnel</option>
					    <option value="In-Service">In-Service Teacher</option>
					</select>
	   			</div>
		   </div>
		</div>

		<div class="col-md-12 text-center">
			<input type="submit" name="btn_sub" value="SAVE" class="btn btn-primary">
		</div>

		</div>
		</form>
	</div>
</div>
</body>
</html>
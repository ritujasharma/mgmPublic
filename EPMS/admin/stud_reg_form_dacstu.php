<?php
$CommonLevelId=array("3","4","8");
$PGLevelId=array("3","4","8");
//in_array($LevelId, $CommonLevelId);
$start_dt = date('Y', strtotime('-100 years'));
extract($_POST);//echo $CutOffDate=;
$m_mode=trim($_REQUEST['mode']); ///don't change the position
$Role=$_SESSION['Role'];
$CoId=$m_sel_course;
if($sel_session=="" and $m_sel_course =="" and $sel_branch =='' and $EmId =='' and $Role!='R25' and $m_mode=='')
{
    alert_fail("stu_enrollement.php", "Something Went Wrong...!");
}


$FormNo=$sid=$_SESSION['FormNo'];
$m_uniq_id=$uniq_id=$_SESSION['uniq_id'];
if($_GET['UniqId'])
{
    $m_uniq_id=$uniq_id=$_GET['UniqId'];
    $FormNo=$sid=$_GET['FormNo'];
}
$CgCode=$_SESSION['CgCode']; //for College login and to know student form fill in which college
 $QueryColg="select CfCgType,CgId,CfFcId from " . TABLE_COLLEGE . " where CgCode='$CgCode'";
$resultColg=fexecute($QueryColg);
extract(farray_fetch($resultColg));
$CfFcId;
$CfFcId=get_val("SELECT CfFcId FROM `Courses`  where CfLevelId='$sel_level' and CfCoId='$m_sel_course' limit 1","CfFcId");
$CfCgId=$CgId;
$clg_type=$CfCgType;

$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];


$sel_faculty = $_REQUEST['sel_faculty'];

if($sid){
    $condition="FormNo='$sid'";
}
elseif($m_mode=='view'){
    $condition="FormNo='$FormNo'";
}
$query="select * from " . TABLE_ICRREGN . " where $condition";
$result=fexecute($query);
$fetch = farray_fetch($result);
$FetchCount = mysqli_num_rows($result);
extract($fetch);
$stu_fname = $fetch['Name'];
$IsNRI = $fetch['IsNRI'];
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
$CntCouncilRgNo = $fetch['CntCouncilRgNo'];
$sel_state_p=get_val("select StateId from CfDivision where DivId=(select CfDivId from Districts where CfDsId='$Addr2P' limit 1) limit 1","StateId");

if($m_mode!='add')
{
    $sel_session= $fetch['BatchNo'];//6/2/19
    $sel_course=$m_sel_course = $fetch['CfCoId'];//01-02-2019
    $CoId = $fetch['CfCoId'];//6/2/19
    $CfFcId= $fetch['CfFcId'];
    //$sel_voting='1';
    $Branch=$fetch['Branch'];

	$sel_branch=get_val("select CfBrId from ". TABLE_BRANCH ." where branch_name='$Branch' and CfCoId='$CoId' limit 1","CfBrId");

}
//$LevelId =get_val("select CfLevelId from Courses where CfCoId='$CoId' limit 1","CfLevelId");
 $LevelId =get_val("select CfLevelId from ". TABLE_COURSES ." where CfCoId='$m_sel_course' limit 1","CfLevelId");

//if($LevelId=='3' or $LevelId=='8')

if(in_array($LevelId, $CommonLevelId))
{
    $note="Note : Name Should Be As Per Last Degree Acquired.";
}
else{
    $note="Note : Name Should Be As Per 12th Marksheet.";
}
?>
<!-- <script> $(document).ready(function() {Check_FormType('<? echo $LevelId;?>','<? echo $clg_type;?>','<? echo $CfFcId;?>');});</script> --><?
//$CfCgId = $fetch['CgId'];
//if(empty($CfCgId)){ $CfCgId = $fetch['CgId'];}

if(empty($_SESSION['CgCode']))
{ 
    
    $CfCgId = $fetch['CgId'];
    $QueryColg="select CfCgType from " . TABLE_COLLEGE . " where CgId='$CfCgId'";
    $resultColg=fexecute($QueryColg);
    extract(farray_fetch($resultColg));
   // $CfFcId;
    //$CfCgId=$CgId;
    $clg_type=$CfCgType;
}
$sel_nationality = $fetch['Nation'];
$sel_cntry = $fetch['Country'];
$sel_cntry_p = $fetch['CountryP'];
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
$stage1=$fetch['stage1'];
$stage2=$fetch['stage2']; ///29-06-2019
$stage3=$fetch['stage3']; ///29-06-2019
$CfProvPrnRmk=$fetch['CfProvPrnRmk'];
$CfIsProv=$fetch['CfIsProv'];
$ProfImg=$fetch['ProfImg'];
$SignImg=$fetch['SignImg'];


if($voter=='Upload Form C')
{
    $sel_voting='0';
}
else{
	 $sel_voting='1';
}

$Readonly="";
if($m_mode=='edit' or $m_mode=='FacEdit')
{  
	define('STUDENT_ElGREGFORM_STATUS','ENABLED');
	$CutOffDate =FunCuttoffDate($sel_session,$m_sel_course,$LevelId,$CfCgType,$CgId);
}
else
{  
	define('STUDENT_ElGREGFORM_STATUS','DISABLED');
	$CutOffDate = date("Y-m-d", strtotime($CutOffDate));
}
//echo STUDENT_ElGREGFORM_STATUS;
$EditDisabled="";
if(STUDENT_ElGREGFORM_STATUS=="ENABLED")
{
   if(empty($fact_login) and  empty($scrut_login))
   {
        $Readonly="readonly";
        $EditDisabled="disabled";
   }
   ?><script type="text/javascript"></script><? 
   
}

$GetSnSrNo=GetSnSrNo($sel_session);
$hrefClg="stu_enrollement.php?sel_session=$sel_session&sel_faculty=$CfFcId&sel_course=$CoId&sel_college=$CfCgId&sel_branch=$sel_branch&EmId=$EmId&sel_level=$LevelId";

$EntranceExmName=get_val("select EntName from ".TABLE_EntranceExm." where SnNo='$sel_session' and SnSrNo='$GetSnSrNo' and CfCoId='$m_sel_course' limit 1","EntName");
if(empty($EntranceExmName))
{
    $PrevSnNo=get_val("select SnNo from ".TABLE_EntranceExm." where SnSrNo < '$GetSnSrNo' and CfCoId='$m_sel_course' order by EntId desc limit 1","SnNo");
    $EntranceExmName=get_val("select EntName from ".TABLE_EntranceExm." where SnNo='$PrevSnNo' and CfCoId='$m_sel_course' limit 1","EntName");
    if(empty($EntranceExmName) and $m_mode=='add')
    {
      //  alert_fail($hrefClg, "Please Assign Entrance Exam ...!");
    }
    else{
        $EntranceCondi="where SnNo='$PrevSnNo' and CfCoId='$m_sel_course'";
    }
}
else{
    $EntranceCondi="where SnNo='$sel_session' and SnSrNo='$GetSnSrNo' and CfCoId='$m_sel_course'";
}

$sql_cet="select EntId,EntShName from ". TABLE_EntranceExm ." $EntranceCondi";
$res_cet=fexecute($sql_cet);
while($cetdata=farray_fetch($res_cet))
{
    $ArrEntId[]=$cetdata['EntId'];
    $ArrEntShName[]=$cetdata['EntShName'];

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<script type="text/javascript" src="../js/jsapi.js"></script>
<script type="text/javascript" src="../js/JsFunctions.js"></script>
<!-- <script type="text/javascript" src="../js/ajax_js.js"></script> -->
<script type="text/javascript" src="../js/moment.min.js"></script>
<!-- <link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script> -->
<script type="text/javascript">
    function paid(){
        document.stu_app.action='../phpToolKit/Sample Project - Standard/meTrnReq.php';
    }
</script>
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

function checkDelete(QualId)
{
      var flag=confirm('Are you sure?');
      if(flag==true)
      {
        ajax_combo3("stud_reg_formAjax.php","#stu_app","#store","",".body_overlay","DeleteQuali",QualId);
      }
      else{
        return false;
      }
}
</script>
<script>
$(function(){
    //ask_validity();
    var mode=$('#mode').val();
    if(mode==''){
        //document.getElementById("Pay").focus();
        //alert($("#upload_doc").length);
        if($("#upload_doc").length !=0)
        {
            document.getElementById("upload_doc").focus();
        }
        if($("#Pay").length !=0)
        {
            document.getElementById("Pay").focus();
        }
        
        
    }
    var dtToday = new Date();
    var month = dtToday.getMonth() - 1 ;
    var day = dtToday.getDate();
    var year = dtToday.getFullYear();
    if(month < 10)
        month = '0' + month.toString();
    if(day < 10)
        day = '0' + day.toString();
    
    var maxDate = year + '-' + month + '-' + day;
   // alert(maxDate);
    $('#admi_date').attr('min', maxDate);
});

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
	if(filesize>100000)
	{
		alert("File Size Must Be Less Than 100Kb...!");
		file.value = "";
		file.focus();
		$("#"+imgid).attr("src","");
		return false;
	}
	
	var validFileExtensions = [".jpg", ".jpeg", ".png", ".pdf"];
	var filename=file.value;
	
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
			file.value = "";
			file.focus();
			return false;
		}
	}
	
	//ajax_combo3("stud_reg_formAjax.php","#stu_app","#Response","",".body_overlay","UpdPhotoSign");
	$.ajax({
		url: "stud_reg_formAjax.php?spcl_value=UpdPhotoSign",
		type: "POST",
		data:  new FormData($('#stu_app')[0]),
		beforeSend: function() {
			$('.body_overlay').show();
		},
		contentType: false,
		processData:false,
		success: function(response) {
			$('#Response').html(response);
			$('.body_overlay').hide();
		}	        
	});
	
	/* var fileNameExt = fileName.substr(fileName.lastIndexOf('.') + 1);
	if(fileNameExt !='jpg' || ileNameExt !='png')
	{
		alert("Invalid File Type...!");
		file.value = "";
		file.focus();
		return false;
	} */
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
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 500%;display: none;}
/*.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}*/
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body onload="return clr_rmk();">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="stu_app" id="stu_app" method="POST" enctype="multipart/form-data" autocomplete="off">
<div class="container-fluid"> <!-- style="overflow-y:scroll;height:540px;" -->
<div class="panel panel-default" style="border-color: #9a9190;margin-top:-10px;">
    <div class="panel-heading" style="background-color: #9a9190; border-color: #9a9190;">Student Details</div>
     <div class="panel-body" style="font-size: 13px;">
        <div class="col-md-12"><div class="col-md-12 form-group" style="margin-bottom:0px;"><p class="text-danger text-bold"><? echo $note;?></p></div></div>
        <div class="row">
            <div class="col-md-3 form-group">
                <label>Last Name<font color='red' id="LNameCompulsory">*</font></label>
                <input type="text" name="stu_lname" id="stu_lname" class="form-control input-sm"  placeholder="Last Name" style="text-transform:uppercase" maxlength="20" value="<?echo $stu_lname;?>" <?echo $Readonly;?>>
            </div>
        
            <div class="col-md-3 form-group">
                <label>First Name<font color='red' id="FNameCompulsory">*</font></label>
                <input type="text" name="stu_fname" id="stu_fname" class="form-control input-sm" placeholder="First Name" style="text-transform:uppercase" maxlength="20" value="<?echo $stu_fname;?>" <?echo $Readonly;?>>
            </div>
            
            <div class="col-md-3 form-group">
                <label>Middle / Husband / Guardian Name<font color='red' id="MNameCompulsory">*</font></label>
                <input type="text" name="stu_mname" id="stu_mname" class="form-control input-sm"  placeholder="Middle Name" style="text-transform:uppercase" maxlength="20" value="<?echo $stu_mname;?>" <?echo $Readonly;?>>
            </div>
            
            <div class="col-md-3 form-group">
                <label>Mother Name<font color='red' id="MotherNameCompulsory">*</font></label>
                <input type="text" name="stu_mothname" id="stu_mothname" class="form-control input-sm"  placeholder="Mother Name" style="text-transform:uppercase" maxlength="20" value="<?echo $stu_mothname;?>" <?echo $Readonly;?>>

            </div>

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
            <div class="col-md-12 form-group" style="padding-bottom: 0px;padding-top: 0px;"><span style="font-size: 12px;color: red;">Note: To Convert English Name into Marathi Type Name And Press SpaceBar</span></div>
            <div class="col-md-6 form-group">
            <label>Name of College</label>
            <?  $sql="SELECT CgName,CgId from ". TABLE_COLLEGE ." where CgId='$CfCgId'"; 
                sel_property("CgCode",$sql,"CgId","CgName",$CfCgId,'1','0','','form-control input-sm small','disabled');?>
            </div>
            <div class="col-md-3 form-group">
            <label>Course<font color='red'>*</font></label>
            <? $sql="SELECT c.CfCoId as CfCoId, n.CoName as CoName FROM " . TABLE_COCOLLEGES . " as c inner join " . TABLE_COURSES . " as n on c.CCoCode=n.CoCode where c.CCgCode='$CgCode' and c.SnNo='$sel_session' and n.CfCoId='$m_sel_course'  order by id desc limit 1"; 
            sel_property("CoId",$sql,"CfCoId","CoName",$CoId,'1','0','','form-control input-sm small','disabled');

            ?><input type="hidden" name="CoId" id="CoId" value="<? echo $m_sel_course;?>">
           
            </div>

            <div class="col-md-3 form-group">
                <label>Date of Admission<font style="color:red;">*</font></label>
                <input class="form-control input-sm" type="date" name="admi_date" id="admi_date" max=<?echo date("Y-m-d");?> value="<?echo $admi_date;?>" placeholder="Click To Select Admission Date"  <?echo $Readonly;?>>
            </div>
			
			<div class="col-md-2 form-group">
                <label>Date of Birth <font style="color:red;">*</font></label>
                <input class="form-control input-sm" type="date" name="txt_dob" id="txt_dob" value="<?echo $stu_dob;?>" placeholder="Click To Select BirthDate" onchange="return dates();" <?//echo $Readonly;?>>
            </div>

            <div class="col-md-2 form-group">
                <label>Birth Place</label>
                <input class="form-control input-sm" type="text" name="BirthPlace" id="BirthPlace" value="<?echo $BirthPlace;?>" placeholder="Enter Birth Place" >
            </div>
			<div class="col-md-2 form-group">
                <label>Gender<font color='red'>*</font></label>
                <? sel_property("sel_gender","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='SX' order by CdSeq",'CdCode','CdDesc',$sel_gender,'0','1','','form-control input-sm small'); ?>
            </div>
			<div class="col-md-2 form-group">
                <? SelectCodes("","","form-control input-sm","BldGrp",$onclick,$compl,"Blood Group","BLD_GRP"); ?>
            </div>
			<div class="col-md-2 form-group">
                <? SelectCodes("","","form-control input-sm","Marital",$onclick,$compl,"Marital Status","RL"); ?>
            </div>
			<div class="col-md-2 form-group">
                <label>Mother Tongue<font color='red'>*</font></label>
                <?php $SqlLang="select LangId, LangName from LanguageMaster where LangStat='1'";
                sel_property("LangId",$SqlLang,'LangId','LangName',$LangId,'0','0','','form-control input-sm','')?>
            </div>
			
            <div class="col-md-3 form-group">
                <label>Email ID<font color='red'>*</font></label>
                <input type="email" name="txt_email" id="txt_email" class="form-control input-sm" placeholder="Enter Email ID" pattern="[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{1,63}$" value="<?echo $email;?>" <?echo $Readonly;?> >
            </div>
            <div class="col-md-3 form-group">
                <label>Mobile No.<font color='red'>*</font></label>
                <input type="text" name="txt_mob_no" class="form-control input-sm" id="txt_mob_no" maxlength="10" onkeypress="return isNumber(event)" placeholder="Enter Mobile No." value="<?echo $mob_no;?>" <?//echo $Readonly;?> >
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
                <label>Domicile<font color='red'>*</font></label>
                <? sel_property("sel_domi","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='DO' order by CdSeq",'CdCode','CdDesc',$sel_domi,'0','0','','form-control input-sm')?>
            </div>
			
			<div class="col-md-12 form-group">
                <label>Address For Correspondence<font color='red' id="AddrCompulsory">*</font></label>
                <input type="text" name="Addr1" id="Addr1" class="form-control input-sm" placeholder="Enter Residential Address" value="<?echo $Addr1;?>">
            </div>
			
			<div class="col-md-2 form-group">
                <label>Country<font color='red'>*</font></label>
                <?php  select_country($condition,$refresh,$required,$size,"form-control input-sm",$disabled,$label); ?>
            </div>
			
			<div class="col-md-2 form-group">
                <label>State<font color='red'>*</font></label>
                <?php  
                sel_property("sel_state","select StateId,StateName from " . TABLE_STATE,'StateId','StateName',$sel_state,'1','0','','form-control input-sm','','ajax_combo3("stud_reg_formAjax.php","#stu_app","#DivDistrict","",".body_overlay","State");')?>
            </div>
            <div class="col-md-2 form-group" id="DivDistrict">
				<? select_district("1",$required,$size,"form-control input-sm",$disabled,"1",'ajax_combo3("stud_reg_formAjax.php","#stu_app","#DivTown","",".body_overlay","District");',"1","Addr2","",$sel_state); ?>
			</div>
			<div class="col-md-2 form-group" id="DivTown">
			<?
				$condition=" where CfTnDsId='$Addr2'";
				select_town("",$required,$size,"form-control input-sm",$disabled,$condition,$onclick,"Addr3","Tehsil");
				$condition="";
			?>
			</div>
			
			<div class="col-md-2 form-group">
                <label>City</label>
                <input type="text" name="Place" id="Place" class="form-control input-sm" placeholder="Enter City" value="<?echo $Place;?>" />
            </div>
			
			<div class="col-md-2 form-group">
                <label>Pincode</label>
                <input type="text" name="Pin" id="Pin" class="form-control input-sm" placeholder="Enter Pincode" value="<?echo $Pin;?>" maxlength="6" onkeypress="return isNumber(event)" >
            </div>
			
			
			<div class="col-md-12 form-group">
                <label>Permanent Address<font color='red' id="AddrCompulsory">*</font></label>
				&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="SameAddr" id="SameAddr" value="Y" onchange="ChkAddress();" /> Same as Correspondence
                <input type="text" name="Addr1P" id="Addr1P" class="form-control input-sm" placeholder="Enter Residential Address" value="<?echo $Addr1P;?>">
            </div>
			
			<div class="col-md-2 form-group">
                <label>Country<font color='red'>*</font></label>
                <?php  select_country($condition,$refresh,$required,$size,"form-control input-sm",$disabled,$label,"","sel_cntry_p"); ?>
            </div>
			
			<div class="col-md-2 form-group">
                <label>State<font color='red'>*</font></label>
                <?php 
                sel_property("sel_state_p","select StateId,StateName from " . TABLE_STATE,'StateId','StateName',$sel_state_p,'1','0','','form-control input-sm','','ajax_combo3("stud_reg_formAjax.php","#stu_app","#DivDistrictP","",".body_overlay","StateP");')?>
            </div>
            <div class="col-md-2 form-group" id="DivDistrictP">
				<? select_district("1",$required,$size,"form-control input-sm",$disabled,"1",'ajax_combo3("stud_reg_formAjax.php","#stu_app","#DivTownP","",".body_overlay","DistrictP");',"","Addr2P"); ?>
			</div>
			<div class="col-md-2 form-group" id="DivTownP">
			<?
				//$condition=" where CfTnDsId='$Addr2P'";
				select_town("",$required,$size,"form-control input-sm",$disabled,$condition,$onclick,"Addr3P","Tehsil");
			?>
			</div>
			
			<div class="col-md-2 form-group">
                <label>City</label>
                <input type="text" name="PlaceP" id="PlaceP" class="form-control input-sm" placeholder="Enter City" value="<?echo $PlaceP;?>" >
            </div>
			
			<div class="col-md-2 form-group">
                <label>Pincode</label>
                <input type="text" name="PinP" id="PinP" class="form-control input-sm" placeholder="Enter Pincode" value="<?echo $PinP;?>" maxlength="6" onkeypress="return isNumber(event)" >
            </div>
			
            <div class="col-md-3 form-group">
                <label>Aadhaar Card Number</label>
                <input type="text" name="txt_adhar" id="txt_adhar" class="form-control input-sm" placeholder="Enter Aadhaar Card Number" value="<?echo $adhaar;?>" maxlength="15" onkeypress="return isNumber(event)" >
            </div>
            
            <div class="col-md-3 form-group">
                <? select_yesno('Do You Have Voting Card?<font color="red">*</font>','sel_voting','sel_voting','','return Voting1();')?>
            </div>
            <div class="col-md-3 form-group">
                <label>Voter ID<font color='red'>*</font></label>
                <input type="text" name="txt_voter" id="txt_voter" class="form-control input-sm" placeholder="Enter Voter ID" value="<?echo $voter;?>"  maxlength="20" >
            </div>
            
            <div class="col-md-3 form-group">
                <label>Physically Handicapped<font color='red'>*</font></label>
                <? sel_property("sel_ph","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='OTHER' order by CdSeq",'CdCode','CdDesc',$sel_ph,'1','','','form-control input-sm','','return IsPhyHand();')?>
            </div>
			<div class="col-md-3 form-group">
                <label>If Physically Handicapped, Specify</label>
                <? 
					$Disable="";
					if($PhyHandTyp==''){$Disable='disabled';}
					sel_property("PhyHandTyp","select PhyHandId,PhyHandName from PhyHandMaster WHERE PhyHandStat='1'",'PhyHandId','PhyHandName',$PhyHandTyp,'0','','','form-control input-sm',$Disable);
					$Disable="";
				?>
            </div>
            <div class="col-md-3 form-group">
                <? select_yesno('Would You Like To Donate Organ?<font color="red">*</font>','sel_org_donate','sel_org_donate','')?>
            </div>
            
            <div class="col-md-3 form-group">
                <label>Constitutional Category of Student<font color='red'>*</font></label>
                <?//'ajax_combo3("stud_reg_formAjax.php","#stu_app","#Divsel_stu_subcate","",".body_overlay","sel_stu_subcate")';
                 sel_property("sel_stu_cate","select CatId,CatName from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatCode not in('GEN','STP','STH','MOBC') and IsActive='1' and IsStuCate='1'",'CatId','CatName',$sel_stu_cate,'1','0','','form-control input-sm',$EditDisabled,'return ask_validity()');
                if($m_mode=='edit'){ ?> <input type="hidden" name="Hidsel_stu_cate" id="Hidsel_stu_cate" value="<? echo $sel_stu_cate;?>"><?} 	
                 ?>
            </div>

            <div class="col-md-3 form-group" id="Divsel_stu_subcate">
                <label>Sub-Caste of Student</label>
                <?php sel_property("sel_stu_subcate","select CatId, CatName from ". TABLE_CATEMASTER ." WHERE CatType='2' and PCatId='$sel_stu_cate' and IsActive='1'",'CatId','CatName',$SubCatId,'1','0','','form-control input-sm',$EditDisabled,'return ask_validity()');
                if($m_mode=='edit'){ ?> <input type="hidden" name="Hidsel_stu_subcate" id="Hidsel_stu_subcate" value="<? echo $SubCatId;?>"><?}
                ?>
            </div>

            <div class="col-md-3 form-group">
                <label>Constitutional Category of Admission <font color='red'>*</font></label>
                <?sel_property("sel_admi_cat","select CatId,CatName from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatCode not in('GEN','STP','STH','MOBC') and IsActive='1'  and IsAdmCate='1'",'CatId','CatName',$sel_admi_cat,'1','0','','form-control input-sm',$EditDisabled,'return ask_validity()');
                if($m_mode=='edit'){ ?> <input type="hidden" name="Hidsel_admi_cat" id="Hidsel_admi_cat" value="<? echo $sel_admi_cat;?>"><?}

                ?>
            </div>
            <div class="col-md-3 form-group">
                <? select_yesno('Do You Have Caste Certificate?<font color="red">*</font>','sel_caste_cert','sel_caste_cert','')?>
            </div>
            
            <div class="col-md-3 form-group">
                <? //select_yesno('Do You Have Caste Validity Certificate?<font color="red">*</font>','sel_caste_val','sel_caste_val','')?>
                <label>Do You Have Caste Validity Certificate?<font color="red">*</font></label>
                <select name="sel_caste_val" id="sel_caste_val" class="form-control input-sm"> 
                    <option value="">Select</option>
                    <option value="1" <? if($sel_caste_val=='1'){?> selected <?}?>>Yes</option>
                    <option value="0" <? if($sel_caste_val=='0'){?> selected <?}?>>No</option>
                    <option value="2" <? if($sel_caste_val=='2'){?> selected <?}?> id="PreFrmt">Prescribed Format</option>
                    
                </select>
            </div>
            <div class="col-md-3 form-group">
                <? select_yesno('Do You Have Non Creamy Layer Certificate?<font color="red">*</font>','sel_creamy','sel_creamy','')?>
            </div>

            <div class="col-md-3 form-group">
               <label>Non Creamy Layer Validity Date</label>
               <? $validDate=GetValidityDate($sel_session,$GetSnSrNo,$LevelId,'24');?>
                <input class="form-control input-sm" type="date" name="sel_creamyDte" id="sel_creamyDte" value="<? echo $CfCrmLayrDate;?>"  onfocusout="return IsDateValid2('sel_creamyDte','<? echo $validDate;?>','Non Creamy Layer Validity Date');" >
            </div>
            
            
            
			<div class="col-md-12 form-group" id="DivSplRes">
                <label>Special Reservation</label>
				<div class="row">
					<div class="col-md-3">
						<input type="checkbox" name="SpclRes[]" id="ChkDef" value="DEF" <? if(strpos($CfSpRules,'DEF')!=false){?>checked<?}?>>&nbsp;&nbsp;Defence
					</div>
					<div class="col-md-3">
						<input type="checkbox" name="SpclRes[]" id="ChkHa" value="HA" <? if(strpos($CfSpRules,'HA')!=false){?>checked<?}?>>&nbsp;&nbsp;Hilly Area
					</div>
					<div class="col-md-3">
						<input type="checkbox" name="SpclRes[]" id="ChkMkb" value="MKB" <? if(strpos($CfSpRules,'MKB')!=false){?>checked<?}?>>&nbsp;&nbsp;Maharashtra Karnataka Border
					</div>
					<div class="col-md-3">
						<input type="checkbox" name="SpclRes[]" id="ChkWid" value="WID" <? if(strpos($CfSpRules,'WID')!=false){?>checked<?}?>>&nbsp;&nbsp;Widow
					</div>
					<div class="col-md-3">
						<input type="checkbox" name="SpclRes[]" id="ChkDa" value="DA" <? if(strpos($CfSpRules,'DA')!=false){?>checked<?}?>>&nbsp;&nbsp;Drought Area
					</div>
					<div class="col-md-3">
						<input type="checkbox" name="SpclRes[]" id="ChkFf" value="FF" <? if(strpos($CfSpRules,'FF')!=false){?>checked<?}?>>&nbsp;&nbsp;Freedom Fighter
					</div>
					<div class="col-md-3">
						<input type="checkbox" name="SpclRes[]" id="ChkPa" value="PA" <? if(strpos($CfSpRules,'PA')!=false){?>checked<?}?>>&nbsp;&nbsp;Project Affected
					</div>
					<div class="col-md-3">
						<input type="checkbox" name="SpclRes[]" id="ChkEa" value="EA" <? if(strpos($CfSpRules,'EA')!=false){?>checked<?}?>>&nbsp;&nbsp;Earthquake Victims
					</div>
					<div class="col-md-3">
						<input type="checkbox" name="SpclRes[]" id="ChkEXS" value="SXS" <? if(strpos($CfSpRules,'SXS')!=false){?>checked<?}?>>&nbsp;&nbsp;Ex-Serviceman
					</div>
					<div class="col-md-3">
						<input type="checkbox" name="SpclRes[]" id="ChkWExS" value="WEXS" <? if(strpos($CfSpRules,'WEXS')!=false){?>checked<?}?>>&nbsp;&nbsp;Ward of Ex-Serviceman
					</div>
					<div class="col-md-3">
						<input type="checkbox" name="SpclRes[]" id="ChkWPT" value="WPT" <? if(strpos($CfSpRules,'WPT')!=false){?>checked<?}?>>&nbsp;&nbsp;Ward of Primary Teacher
					</div>
					<div class="col-md-3">
						<input type="checkbox" name="SpclRes[]" id="ChkWST" value="WST" <? if(strpos($CfSpRules,'WST')!=false){?>checked<?}?>>&nbsp;&nbsp;Ward of Secondary Teacher
					</div>
					<div class="col-md-3">
						<input type="checkbox" name="SpclRes[]" id="ChkTAR" value="TAR" <? if(strpos($CfSpRules,'TAR')!=false){?>checked<?}?>>&nbsp;&nbsp;Tribal Area Resident
					</div>
					<div class="col-md-3">
						<input type="checkbox" name="SpclRes[]" id="ChkKM" value="KM" <? if(strpos($CfSpRules,'KM')!=false){?>checked<?}?>>&nbsp;&nbsp;Kashmir Migrant
					</div>
				</div>
            </div>
        </div>	
	<br>
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
			<div class="row">
				<div class="form-group col-md-12" style="margin-bottom:0px;">
					<strong>Qualification Details</strong>
				</div>
			</div>
		</div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<div class="row">
				<div class="col-md-2">
					<label>Qualification Level<font color='red'>*</font></label>
					<select class="form-control input-sm" name="QualLevel" id="QualLevel">
						<option value="">Select</option>
						<option value="SSC">SSC</option>
						<option value="HSC">HSC</option>
						<option value="Diploma">Diploma</option>
						<option value="UG">UG</option>
						<option value="PG">PG</option>
					</select>
				</div>
				<div class="col-md-2">
					<label>Board / University Name<font color='red'>*</font></label>
					<input type="text" name="QualBoard" id="QualBoard" class="form-control input-sm" />
				</div>
				<div class="col-md-2">
					<label>Qualification Name<font color='red'>*</font></label>
					<input type="text" name="QualName" id="QualName" class="form-control input-sm" />
				</div>
				<div class="col-md-2">
					<label>Passing Year<font color='red'>*</font></label>
					<input type="text" name="QualPasYr" id="QualPasYr" class="form-control input-sm" />
				</div>
				<div class="col-md-2">
					<label>Marks Obtained<font color='red'>*</font></label>
					<input type="text" name="QualMarkObt" id="QualMarkObt" class="form-control input-sm" />
				</div>
				<div class="col-md-2">
					<label>Total Marks<font color='red'>*</font></label>
					<input type="text" name="QualMarkTot" id="QualMarkTot" class="form-control input-sm" />
				</div>
				<div class="col-md-2 col-md-offset-10">
					<div style="margin-top:22px;">
						<input style="width:100%" type="button" name="QualSave" id="QualSave" class="btn btn-primary btn-sm" value="Save Qualification Details" onclick='ajax_combo3("StudQualDetailsSave.php","#stu_app","#QualListSaveMsg","",".body_overlay","SaveQualification");' />
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<div id="QualList"></div>
	<div id="QualListSaveMsg"></div>
	<?
		if($mob_no!='')
		{
	?>
			<script>ajax_combo3("StudQualDetailsSave.php","#stu_app","#QualList","",".body_overlay","ShowQualification");</script>
	<?
		}
	?>
		
        <span id="store"><?GetListOfCtStudQual($FormNo,$uniq_id,$m_mode,$LevelId,$stage1);?></span>
	<?
		if($m_mode!="add"){
	?>
        <div class="row">
            <div class="col-md-3">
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
                    <div class="form-group col-md-12">
                        <? 
                            $ImgIdP="'profile_img'";
                            input_type('Profile Photo','file','ProfImg','ProfImg',$ProfImg,'form-control input-sm','','','','','','','','onchange="showPreview(this);ChkProfPic(this,'.$ImgIdP.');"','',$style,'',''); ?>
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
    if(STUDENT_ElGREGFORM_STATUS=="DISABLED")
    {
       $DisplayNote="No";
        if($LevelId=='8')
        {     
            $IsPaid=get_val("select order_id from payment_response where order_id='$FormNo' and order_status='sucess' and merchant_param1='$sel_session' and merchant_param2='AdmFees' and merchant_param5='$EmId' and amount!='' limit 1","order_id");
            if(!empty($IsPaid) and $m_mode!='add')
            { 
                $DisplayNote="Yes"; require_once("StudRegDocs.php");
            }
            elseif(empty($IsPaid) and $m_mode!='add')
            {
                $DisplayNote="No";
                echo "<h5><span style='color:red'>Please Submit the Admission Fees To College </span></h5>";
            }else{
                 $DisplayNote="Yes"; require_once("StudRegDocs.php");
            }
            
        }
        //elseif($LevelId=='3')
        elseif(in_array($LevelId, $PGLevelId))
        {     
           $DisplayNote="Yes"; require_once("StudRegDocs.php");   
        }
        //elseif($LevelId!='8' and $LevelId!='3')
        elseif(!in_array($LevelId, $CommonLevelId))
        {  
            $DisplayNote="Yes"; require_once("document_first_time.php"); 
        }
   

    if(($hod_login!="" and $CfApprovStat=='H') or ($CfApprovStat=='H' and $RgNo!=''))
    {
?>
    <div style="height:100px;">
    <div id="eligibility">
    <div class="col-md-3 form-group">
        <label>Regular and Eligibility: <font style="color:red;">*</font></label><br>
    <label class="radio-inline"><input onclick="return showRemark(this.value);" type="radio" value="Y" name="is_provi" id="optradio" <? if($CfIsProv=='Y'){ ?> checked <? } ?>>Provision Eligibility</label>
        <label class="radio-inline"><input onclick="return showRemark(this.value);" type="radio" value="N" name="is_provi" id="optradio"  <? if($CfIsProv=='N'){ ?> checked <? } ?>>Permanent Eligibility</label>
    </div>
    <div class="col-md-5 form-group" id="provi_rem_div" <?if($CfIsProv=='N'){?> style="display:none;" <?}?> >
        <label>Provisional Remark:<font style="color:red;">*</font></label><br>
        <input type="text" name="provi_rem" id="provi_rem" class="form-control input-sm" value=" <? echo $CfProvPrnRmk;?>"/>
    </div>
	<?
	if(!empty($RgNo))
	{?>
		<div class="col-md-4 form-group"><br><label>PRNO :  <? echo $RgNo;?></label><br></div>
	<?}?>
	
    </div>
    </div>
    <?      
    }
    }
    if($m_mode=='add')
    {?>
        <div align="left" style="padding-left: 30px;"><input type="checkbox" name="chk" value="chk" id="chk" > I hereby confirmed that above said information is correct to the best of my knowledge.</div><?
    }

    ?>
    
    <input type="hidden" name="sel_session" id="sel_session" value="<?echo $sel_session;?>" />
    <input type="hidden" name="CutOffDate" id="CutOffDate" value="<?echo $CutOffDate;?>" />
    <input type="hidden" name="LevelId" id="LevelId" value="<?echo $LevelId;?>" />
    <input type="hidden" name="EmId" id="EmId" value="<?echo $EmId;?>" />
    <input type="hidden" name="Branch" id="Branch" value="<?echo $sel_branch;?>" />
    <input type="hidden" name="stu_role" id="stu_role" value="<?echo $sid;?>">
    <input type="hidden" name="StudRegFormStat" id="StudRegFormStat" value="<?echo STUDENT_ElGREGFORM_STATUS;?>">
    <?//if(STUDENT_ElGREGFORM_STATUS=="ENABLED"){$m_mode="update";}?>
    <input type="hidden" name="mode" id="mode" value="<?echo $m_mode;?>">
    <input type="hidden" name="sel_faculty" value="<?echo $sel_faculty;?>">
    <input type="hidden" name="sel_course" value="<?echo $m_sel_course;?>"><!-- dont change variable -->
    <input type="hidden" name="faculty" id="faculty" value="<?echo $CfFcId;?>">
    <input type="hidden" name="voter_id" id="voter_id" value="<?echo $voter;?>">
    <input type="hidden" name="clg_type" id="clg_type" value="<?echo $clg_type;?>">
    <input type="hidden" name="CfCgId" id="CfCgId" value="<?echo $CfCgId;?>">
    <input type="hidden" name="m_uniq_id" id="m_uniq_id" value="<?echo $m_uniq_id;?>">
    <input type="hidden" name="FormNo" id="FormNo" value="<?echo $FormNo;?>">
    <input type="hidden" name="stage4" id="stage4" value="<?echo $stage4;?>">
    <input type="hidden" name="CfApprovStat" id="CfApprovStat" value="<?echo $CfApprovStat;?>">
    <input type="hidden" name="is_hod" id="is_hod" value="<?echo $hod_login;?>">
   
    <? if($_SESSION['uniq_id'] and STUDENT_ElGREGFORM_STATUS=="DISABLED" and $DisplayNote!='No'){ ?>
    <div align="left" style="padding-left: 30px;<? echo $dischk;?>" style=""><input type="checkbox" name="chk" value="chk" id="chk"  <? if($stage4=='yes'){ ?> checked style="pointer-events: none;" <? }?>> I hereby confirmed that above said information is correct to the best of my knowledge.</div>
    <div align="left"><br><u><span><font color='red'>Note: Dear Candidate, Submission of Form(By Pressing <b>'Submit Form'</b> Button) Is Necessary After Uploading All Documents.***</font></span></u></div>
    <br>

    <? }

    ?>
    
    <?
    ////update form for college loign
    if(STUDENT_ElGREGFORM_STATUS=="ENABLED")
    { 
        $DisplayNote="No";
        if($LevelId=='8')
        {     
            $IsPaid=get_val("select order_id from payment_response where order_id='$FormNo' and order_status='sucess' and merchant_param1='$sel_session' and merchant_param2='AdmFees' and merchant_param5='$EmId' and amount!='' limit 1","order_id");
            if(!empty($IsPaid) and $m_mode!='add')
            { 
                $DisplayNote="Yes"; require_once("StudRegDocs.php");
            }
            elseif(empty($IsPaid) and $m_mode!='add')
            {
                $DisplayNote="No";
                echo "<h5><span style='color:red'>Please Submit the Admission Fees To College </span></h5>";
            }else{
                 $DisplayNote="Yes"; require_once("StudRegDocs.php");
            }
            
        }
        //elseif($LevelId=='3')
        elseif(in_array($LevelId, $PGLevelId))
        {     
           $DisplayNote="Yes"; require_once("StudRegDocs.php");   
        }
        //elseif($LevelId!='8' and $LevelId!='3')
        elseif(!in_array($LevelId, $CommonLevelId))
        {  
            $DisplayNote="Yes"; require_once("document_first_time.php"); 
        }
    
        //if(($m_mode=='edit' or  $m_mode=='FacEdit') and ($stage1!='yes' or $stage2!='yes'))
       // if(($m_mode=='edit' or  $m_mode=='FacEdit') and $$ConditionModewise)
        //if(($m_mode=='edit' and $stage1!='yes') or ($m_mode=='FacEdit' and $stage2!='yes'))
        if(($m_mode=='edit' and $stage1!='yes') or ($m_mode=='FacEdit'))
        {?>
            <div align="left" style="padding-left: 30px;"><input type="checkbox" name="chk" value="chk" id="chk" > I hereby confirmed that above said information is correct to the best of my knowledge.</div>
            <div class="col-md-5 col-md-offset-5">
            <input type="button" name="UpdateForm" id="UpdateForm" value="Update Form" class="btn btn-primary btn-sm" onClick=' ajax_combo3("stud_reg_formAjax.php","#stu_app","#res1","",".body_overlay","UpdateForm");'>
            <!--<button type="button" class="btn btn-danger btn-sm" onclick="window.location.href='./col_home.php'";>Back</button>-->
			<a id="" name="close_btn" href="<? echo $href;?>" class="btn btn-danger btn-sm">Close</a>
            </div><div id="res1"></div>
            <?
        }
        ?>
            
         

            
        <?
    }


    if(STUDENT_ElGREGFORM_STATUS=="DISABLED")
    //if(STUDENT_ElGREGFORM_STATUS=="ENABLED")
    {
    ?>
    <div class="col-md-5 col-md-offset-5" id="PRNResp"> 
        
        <? if($_SESSION['uniq_id'] and $DisplayNote!='No')
        { ?>
            <input type="<? echo $show_upload_button; ?>" name="<? echo $upload_doc; ?>" id="<? echo $upload_doc; ?>" value="Upload Documents" class="btn btn-primary btn-sm" onclick="return doc_save();"><?
        
            if($show_final_submit=='hidden')
            { ?>
                <input type="button" name="" id="" value="Submit Form" class="btn btn-primary btn-sm" disabled title="Please Upload All Documents First"><? 
            }
            if($show_final_submit=='submit')
            {?>
                <input type="<? echo $show_final_submit;?>" name="<? echo $submit_form; ?>" id="<? echo $submit_form; ?>" value="Submit Form" class="btn btn-primary btn-sm" onclick="return final_save();"><?

            } ?>

            <button type="button" class="btn btn-danger btn-sm" onclick="window.location.href='./stu_home.php'";>Back</button><? 
        } 

        elseif(!$_SESSION['uniq_id'] and ($CfApprovStat=='N' or $CfApprovStat=='VCR' or $CfApprovStat=='') and $_SESSION['CgCode'])
        {?>
            <div id="res1"></div>
            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onClick=' ajax_combo3("stud_reg_formAjax.php","#stu_app","#res1","",".body_overlay","FormSave");'>

            <input class="btn btn-primary btn-sm" type="submit" name="approv_prof" id="approv_prof" value="Approve Profile" onclick="return approv_profile();">
			
            <?if($m_mode=='add' or $m_mode=='edit' or $m_mode=='FacEdit' )
            {?>
                <input type="button" name="Cancel" id="Cancel" value="Cancel" class="btn btn-danger btn-sm" onclick='window.location.href="stu_enrollement.php"'><?
            }
        } 
        elseif(!$_SESSION['uniq_id'] and ($CfApprovStat=='C' or $CfApprovStat=='VFR') and $_SESSION['froleid'])
        {?>
            <input class="btn btn-primary btn-sm" type="submit" name="approv_prof" id="approv_prof" value="Approve Profile" onclick="return approv_profile();"><?
        }
        elseif(!$_SESSION['uniq_id'] and ($CfApprovStat=='F' or $CfApprovStat=='VSR') and $_SESSION['scroleid'])
        {?>
            <input class="btn btn-primary btn-sm" type="submit" name="approv_prof" id="approv_prof" value="Approve Profile" onclick="return approv_profile();"> <?
        }
        elseif(!$_SESSION['uniq_id'] and ($CfApprovStat=='S' or $CfApprovStat=='VHR') and $_SESSION['hroleid'])
        {?>
            <input class="btn btn-primary btn-sm" type="submit" name="approv_prof" id="approv_prof" value="Approve Profile" onclick="return approv_profile();"><?
        }
        elseif(!$_SESSION['uniq_id'] and ($CfApprovStat=='H') and $_SESSION['hroleid'] and $RgNo=='')
        {?>
           
            <input type="button" name="btn_approve" value="Genrate PRN" class="btn btn-primary btn-sm" onClick='ajax_combo3("stud_reg_formAjax.php","#stu_app","#PRNResp","",".body_overlay","Approve");'><?
        }
        if(!$_SESSION['uniq_id'])
        {
           
            $href="stu_app_list.php?sel_session=$sel_session&sel_faculty=$CfFcId&sel_course=$CoId&sel_college=$CfCgId&Branch=$Branch&EmId=$EmId&sel_level=$LevelId";
            if($_GET['page']=='enroll')
            {
                $href="stu_enrollement.php?sel_session=$sel_session&sel_faculty=$CfFcId&sel_course=$CoId&sel_college=$CfCgId&Branch=$Branch&EmId=$EmId&sel_level=$LevelId";
            }?>

            <a id="close_btn" name="close_btn" href="<? echo $href;?>" class="btn btn-danger btn-sm">Close</a>

        <? 
        } ?>
    </div>
    <?}
    elseif(STUDENT_ElGREGFORM_STATUS=="ENABLED" )
    {
        if($_SESSION['uniq_id']){ echo "string";
    ?>
        <div class="col-md-5 col-md-offset-5">
             <input type="submit" name="UpdateForm" id="UpdateForm" value="Update Form" class="btn btn-primary btn-sm" onclick="return application_upload();"> 
            
            <button type="button" class="btn btn-danger btn-sm" onclick="window.location.href='../student/stu_home.php'";>Back</button>
        </div>
        
    <?
        }
    }
    if($_SESSION['uniq_id']){   
        $Size=sizeof($ArrComplDoc);
        if($Size>0 and $stage4=='yes')
        {
            $UpdIcr="update icrregnforms set stage4='', CfApprovStat='' where FormNo='$FormNo' and uniq_id='$m_uniq_id' limit 1";
            $ResUpdIcr=fexecute($UpdIcr);
            header('Location: stud_reg_form.php');
        }
    }
   ?>
    
</div>
</div>
</div>
</div>
<div id="Response"></div>
</form>
</body><br>
<!-- <script type="text/javascript" src="../js/jquery.min.js"></script> -->
<script src="../js/jquery1.9.1.js"></script>
<?php require_once ("../shared/footer.php"); ?>
</html>
<? if($m_mode=='add' or $m_mode=='edit' or $m_mode=='FacEdit'){?>
 <script type="text/javascript"> 
     ajax_combo("ajax_admin.php","#stu_app","#quota_div","CoId");//check_cutoff('<? echo $CoId;?>');
</script>
<? }?>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
<script> $(document).ready(function() 
{
    Check_FormType('<? echo $LevelId;?>','<? echo $clg_type;?>','<? echo $CfFcId;?>');
    var simple = '<?php echo $m_mode; ?>';
    if(simple=='edit'){ask_validity(); }
   
    $("#cet_type").change(function()
    {
        var cet_type=document.stu_app.cet_type.value;
        var js_array = [<?php echo '"'.implode('","', $ArrEntId).'"' ?>];
        var EntShName = [<?php echo '"'.implode('","', $ArrEntShName).'"' ?>];
      
        for (i = 0; i < js_array.length; i++) 
        { 
           if(cet_type==js_array[i])
           {
              $("#labelMks").html(EntShName[i]+" Marks<font color='red'>*</font>");             
              $("#labelPerc").html(EntShName[i]+" Percentile");             
           }           
        }                            
    }); 

    var DisableCtrlV = ["#cet_mark","#cet_per"];
    for (i = 0; i < DisableCtrlV.length; i++) 
    { 
        $(document).on("cut copy paste",DisableCtrlV[i],function(e) {
            e.preventDefault();
        });
    }


  $('#cet_per').on('input', function() {
    this.value = this.value
      .replace(/[^\d.]/g, '')             // numbers and decimals only
      .replace(/(^[\d]{2})[\d]/g, '$1')   // not more than 2 digits at the beginning
      .replace(/(\..*)\./g, '$1')         // decimal can't exist more than once
      .replace(/(\.[\d]{4})./g, '$1');    // not more than 4 digits after decimal
  });
});

function ChkAddress()
{
	if($("#SameAddr"). prop("checked") == true)
	{
		
		$("#Addr1P").val($("#Addr1").val());
		var Country=$("#sel_cntry").val();
		var Nationality=$("#sel_nationality").val();
		if(Country=="" && Nationality=="IN")
		{
			$("#sel_cntry_p").val('77');
		}
		else if(Country!="")
		{
			$("#sel_cntry_p").val(Country);
		}
		$("#sel_state_p").val($("#sel_state").val());
		$("#Addr2P").val($("#Addr2").val());
		ajax_combo3("stud_reg_formAjax.php","#stu_app","#DivTownP","",".body_overlay","District_Spl");
		$("#PlaceP").val($("#Place").val());
		$("#PinP").val($("#Pin").val());
		$("#Addr1P").prop("disabled",true);
		$("#sel_cntry_p").prop("disabled",true);
		$("#sel_state_p").prop("disabled",true);
		$("#Addr2P").prop("disabled",true);
		$("#PlaceP").prop("disabled",true);
		$("#PinP").prop("disabled",true);
	}
	else
	{
		$("#Addr1P").val("");
		$("#sel_cntry_p").val("");
		$("#sel_state_p").val("");
		$("#Addr2P").val("");
		$("#Addr3P").val("");
		$("#PlaceP").val("");
		$("#PinP").val("");
		$("#Addr1P").prop("disabled",false);
		$("#sel_cntry_p").prop("disabled",false);
		$("#sel_state_p").prop("disabled",false);
		$("#Addr2P").prop("disabled",false);
		$("#Addr3P").prop("disabled",false);
		$("#PlaceP").prop("disabled",false);
		$("#PinP").prop("disabled",false);
	}
}
/* $(document).ready(function (e) {
	$("#stu_app").on('submit',(function(e) {
		e.preventDefault();
		$.ajax({
        	url: "stud_reg_formAjax.php?spcl_value=UpdPhotoSign",
			type: "POST",
			data:  new FormData(this),
			beforeSend: function() {
				$('.body_overlay').show();
			},
			contentType: false,
    	    processData:false,
			success: function(response) {
				$('#Response').html(response);
				$('.body_overlay').hide();
			}	        
	   	});
	}));
}); */
</script>
<?
if($SameAddr=="Y")
{
?>
	<script>
		$("#SameAddr").prop("checked",true);
		$("#Addr1P").prop("disabled",true);
		$("#sel_cntry_p").prop("disabled",true);
		$("#sel_state_p").prop("disabled",true);
		$("#Addr2P").prop("disabled",true);
		$("#Addr3P").prop("disabled",true);
		$("#PlaceP").prop("disabled",true);
		$("#PinP").prop("disabled",true);
	</script>
<?
}

if($sel_ph=="n"){
	?><script>
		$("#PhyHandTyp").prop("disabled",true);
	</script><?
}
if($_SESSION['uniq_id']!="")
{
?>
	<script>
		$('select').attr('disabled',true);
		$('input[type="date"]').attr('disabled',true);
		$('input[type="text"]').attr('disabled',true);
		$('input[type="email"]').attr('disabled',true);
		$('.enable').attr('disabled',false);
		$("input.remark").attr("disabled",false);
		document.getElementById("passing_month").disabled = true;
	</script>
<?
}
?>
<script>
function Voting1()
{
	var sel_voting=$("#sel_voting").val();
	if(sel_voting=='1')
	{
		$("#txt_voter").attr('readonly',false);
		$("#txt_voter").val('');
		$("#checkbox_20").prop('checked',false);
	}
	else
	{
		//$("#txt_voter").val('Not Issued');
		$("#txt_voter").val('Upload Form C');
		$("#txt_voter").attr('readonly',true);
		$("#checkbox_20").prop('checked','checked');
		$('#checkbox_20').attr('disabled',true);
	}
}
</script>
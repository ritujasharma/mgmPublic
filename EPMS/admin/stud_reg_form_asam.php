<?php
require_once("../shared/shared_files.php");
$start_dt = date('Y', strtotime('-100 years'));
extract($_POST);
$CgCode=get_val("Select CgCode from Colleges where CgId='$sel_college' limit 1","CgCode");
$m_mode=$_REQUEST['mode']; ///don't change the position
$Role=$_SESSION['Role'];
$Todaydate = date('Y-m-d');
if($sel_session=='' and $sel_course =='' and $sel_branch =='' and $EmId =='' and $sel_faculty =='' and $sel_college ==''  and $m_mode=='')
{
    alert_fail("stu_enrollement.php", "Something Went Wrong...!");
}

if($m_mode!='add')
{
    $FormNo=$sid=$_SESSION['FormNo'];
    $m_uniq_id=$uniq_id=$_SESSION['uniq_id'];
    if($_GET['UniqId'])
    {
        $m_uniq_id=$_GET['UniqId'];
        $FormNo=$_GET['FormNo'];
    }
    if($sid)
    {
        $condition="FormNo='$sid'";
    }
    elseif($m_mode=='view')
    {
        $condition="FormNo='$FormNo'";
    }
    $query="select * from " . TABLE_ICRREGN . " where $condition";
    $result=fexecute($query);
    $fetch = farray_fetch($result);
    extract($fetch);
    $Name = $fetch['Name'];
    $Father = $fetch['Father'];
    $Mother = $fetch['Mother'];
    $stu_dob = $fetch['BirthDate'];
    $Addr1 = $fetch['Addr1'];
    $sel_gender = $fetch['Sex'];
    $email = $fetch['EMail'];
    $mob_no = $fetch['Mobile'];
    $sel_session=trim($fetch['BatchNo']);
    $sel_faculty= $fetch['CfFcId'];
    $sel_college = $fetch['CgId'];
    $sel_course = $fetch['CfCoId'];
    //$m_sel_course = $fetch['CoId'];
    //echo $sel_branch = $fetch['CfBrId'];
    //$branch_code =trim($fetch['Branch']);
    $EmId =$fetch['EmId'];
    $sel_branch = get_val("select CfBrId from Exams where EmId='$EmId' limit 1","CfBrId");
    $Remrk = $fetch['Remrk'];
    $sel_nationality = $fetch['Nation'];
    $sel_cntry = $fetch['Country'];
    $AdmDate = $fetch['AdmDate'];
    $ExmRand = get_val("select ExmRand from CtPassedExm where uniq_id='$m_uniq_id' limit 1","ExmRand");
}
$Readonly="";
if(STUDENT_REGFORM_STATUS=="ENABLED" && $m_mode!='add')
{
    $Readonly="readonly";
    $disabled="disabled";
}
if ($m_mode=='add') 
{
    $GetSnSrNo=GetSnSrNo($sel_session);
    $ExmRand = rand();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<script type="text/javascript" src="../js/jsapi.js"></script>
<script type="text/javascript" src="../js/JsFunctions.js"></script>
<script type="text/javascript" src="../js/ajax_js.js"></script>
<script type="text/javascript" src="../js/moment.min.js"></script>
<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
<script type="text/javascript">
function final_save()
{
	document.stu_app.action="stud_reg_form_asam_save.php";
	document.stu_app.submit();
	return true;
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
</script>
<style type="text/css">
html {
  scroll-behavior: smooth;
}
input[type=text] {
    width: 100%;
    box-sizing: border-box;
     outline: none; 
    background-color: white;
    border-radius: 0px;
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
    box-sizing: border-box;
    padding: 0 0px; // Now only left & right padding
    box-shadow: none!important;
    
}
label {font-size: 12.7px;}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}

.form-control
{
border-bottom: 1px solid #9a9190; border-top: 0px  #fff; border-left: 0px  #fff; border-right: 0px  #fff; box-shadow: none!important;border-radius: 0px!important;
}

select#sel_nationality, #sel_cntry, #sel_gender, #PassExam, #CoId, #EmId ,#SnNo, #CgCode
{
    -webkit-box-shadow:none;
    box-shadow:none;
    border-radius:0px;

}

</style>
<script src="../js/moment.min.js"></script>
<script type="text/javascript">
function YearOfPassing(date1_id,date2_id,date1_msg,date2_msg,yrs,opr)
{
	var Date1=$("#"+date1_id).val();
	var Date2=$("#"+date2_id).val();

	if(moment(Date2).isBefore(Date1) || moment(Date2).isSame(Date1))
	{
		$("#"+date2_id).val("");
		$("#"+date2_id).focus();
		alert(date2_msg +' Must Be Greater Than '+date1_msg+'...!');
		return false;
	}
    var firstDate = moment(Date1, 'YYYY-MM-DD');
    var secondDate = moment(Date2, 'YYYY-MM-DD');
    var years = secondDate.diff(firstDate, 'year');
	var cond= eval(years+opr+yrs);
    if (cond) 
    {
        $("#"+date2_id).val("");
        $("#"+date2_id).focus();
        alert(yrs +' years not completed on '+ Date2 +' Please select proper date..!!');
        /*$.alert({
            icon: 'fa fa-warning',
            title: 'Warning',
            content:yrs +' years not completed on '+ Date2 +' Please select proper date..!!',
            type: 'red',
            typeAnimated: true,
            buttons: {
                close: function () {
                }
            }
        });*/
        return false;
    }
    else
    {
        return true;
    }
	

}
function YearOfAdmission(date1_id,date2_id,date1_msg,date2_msg)
{
	var Date1=$("#"+date1_id).val();
	var Date2=$("#"+date2_id).val();

	if(moment(Date2).isBefore(Date1) || moment(Date2).isSame(Date1))
	{
		$("#"+date2_id).val("");
		$("#"+date2_id).focus();
		alert(date2_msg +' Must Be Greater Than '+date1_msg+'...!')
		/*$.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: date2_msg+' Must Be Greater Than '+date1_msg+'...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});*/
		return false;
	}
    else
    {
        return true;
    }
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
                ajax_combo3("stud_reg_formAjax.php","#stu_app","#store","",".body_overlay","DeletePassExam",Id);
            },
            cancel: function () {
                
            }
        }
    }); 
}
</script>
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px" /></div></div>
<form name="stu_app" id="stu_app" method="POST" enctype="multipart/form-data" autocomplete="off">
<div class="container-fluid" style="padding: 0px 25px 0px 25px;">
<div class="panel panel-default" style="border: 1px solid #9a9190">
<div class="panel-heading" style="background-color: #9a9190; border-color: #9a9190; color:#fff; font-size:18px;">
    <b>Student Details</b>
</div>

<table class="table table-bordered" style="font-size: 13px; margin-top:0px; border-bottom: 0px solid #9a9190;" id="TblQuali">
    <tr>
        <td colspan="7" style="font-weight: bold;font-size: 14px;  ">Personal Details</td>
    </tr>
</table>
<div class="panel-body" style="font-size:13px;">
<div class="col-md-12">
    <div class="col-md-12 form-group" style="margin-bottom:0px;">
        <p class="text-danger text-bold"><? echo $note;?></p>
    </div>
</div>
<div class="row">
    <div class="panel-body" style="border:2px solid #9a9190; margin:10px;">
    <div class="row">
        <div class="col-md-4 form-group">
            <label>Student Full Name<font color='red' id="LNameCompulsory">*</font></label>
            <input type="text" name="stu_name" id="stu_name" class="form-control input-sm"  placeholder="Student Name" style="text-transform:uppercase" maxlength="50" value="<?echo $Name;?>" <?echo $Readonly;?>>
        </div>

        <div class="col-md-4 form-group">
            <label>Father's Full Name<font color='red' id="LNameCompulsory">*</font></label>
            <input type="text" name="fath_name" id="fath_name" class="form-control input-sm"  placeholder="Father's Name" style="text-transform:uppercase" maxlength="50" value="<?echo $Father;?>" <?echo $Readonly;?>>
        </div>
        
        <div class="col-md-4 form-group">
            <label>Mother's Full Name<font color='red' id="LNameCompulsory">*</font></label>
            <input type="text" name="moth_name" id="moth_name" class="form-control input-sm"  placeholder="Mother's Name" style="text-transform:uppercase" maxlength="50" value="<?echo $Mother;?>" <?echo $Readonly;?>>
        </div>

        <div class="col-md-2 form-group">
            <label>Date of Birth <font style="color:red;">*</font></label>
            <input class="form-control input-sm" type="date" name="txt_dob" id="txt_dob" value="<?echo $stu_dob;?>" placeholder="Click To Select BirthDate" onchange="return dates();" <?php echo $Readonly;?>>
        </div>  
                
        <div class="col-md-2 form-group">
            <label>Nationality<font color='red'>*</font></label>
            <SELECT class="form-control input-sm input-sm" name="sel_nationality" id="sel_nationality" value="<? echo $sel_nationality;?>" onchange="return country(this.value);" <?php echo $disabled?>>
                <option value="">Select</option>
                <option value="IN" <?if($sel_nationality=='IN'){?> selected <?} echo $Readonly;?>>Indian</option>
                <option value="O"  <?if($sel_nationality=='O'){?> selected <?} echo $Readonly;?>>Other</option>
            </SELECT>
        </div>

        <div class="col-md-2 form-group">
            <label>Country<font color='red'>*</font></label>
            <?php  select_country($condition,$refresh,$required,$size,"form-control input-sm",$disabled,$label); ?>
        </div>

        <div class="col-md-2 form-group">
            <label>Gender<font color='red'>*</font></label>
            <? sel_property("sel_gender","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='SX' order by CdSeq",'CdCode','CdDesc',$sel_gender,'0','1','','form-control input-sm small',$disabled); ?>
        </div>

        <div class="col-md-4 form-group">
            <label>Mobile No.</label>
            <input type="text" name="txt_mob_no" class="form-control input-sm" id="txt_mob_no" maxlength="10" onkeypress="return isNumber(event)" placeholder="Enter Mobile No." value="<?echo $mob_no;?>" <?echo $Readonly;?>>
        </div>
        <div class="col-md-8 form-group">
            <label>Address For Correspondence<font color='red' id="AddrCompulsory">*</font></label>
            <input type="text" name="Addr1" id="Addr1" class="form-control input-sm" placeholder="Enter Residential Address" value="<?echo $Addr1;?>" <?echo $Readonly;?>>
        </div>
        <div class="col-md-4 form-group">
            <label>Email Id</label>
            <input type="email" name="txt_email" id="txt_email" class="form-control input-sm" placeholder="Enter Email ID" pattern="[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{1,63}$" value="<?echo $email;?>" <?echo $Readonly;?>>
        </div>

        
        <div class="col-md-12 form-group">
        <br>
        </div>
    </div>
    </div>

    <table class="table table-bordered" style="font-size: 13px; margin-top:0px; border-top: 0px solid #9a9190;" id="TblQuali">
        <tr>
            <td colspan="7" style="font-weight: bold;font-size: 14px;  ">Examinations Passed Details</td>
        </tr>
    </table>
    <?if($m_mode=='add'){?>
        <div class="panel-body" style="border:2px solid #9a9190; margin:10px;">
            <table class="table table-bordered" style="font-size: 13px;" id="TblQuali">
                <tr style="font-weight: bold;">
                    <td width="12%">Exam Passed</td>
                    <td>University / Board / Council Name</td>
                    <td>Passing Year</td>
                    <td>Roll No</td>
                    <td width="15%">Division / Class</td>
                    <td>School / College Name</td>
                    <td>Action</td>
                </tr>
                <tr>
                    <td><?
                        sel_property("PassExam","SELECT ape.PassEId , pe.PassExm FROM CtAssignPassedExm as ape join CtPassExm as pe on ape.PassEId = pe.PassEId where facId='$sel_faculty' and CfCoId='$sel_course' and SnSrNo= '$GetSnSrNo'",'PassEId','PassExm',$PassExam,'1','0','','form-control input-sm','','ajax_combo3("stud_reg_formAjax.php","#stu_app","","",".body_overlay","");')
                        ?>
                    </td>
                    <td>
                        <input type="text" name="ExmUnivName" class="form-control input-sm" id="ExmUnivName" placeholder="Enter University Name" value="<?echo $ExmUnivName;?>" maxlength="20">
                    </td>
                    <td>
                        <input type="date" max="<?php echo $Todaydate;?>" name="ExmPassYr" class="form-control input-sm" id="ExmPassYr" value="<?echo $ExmPassYr;?>" onfocusout="return YearOfPassing('txt_dob','ExmPassYr','Date of Birth','Year of Passing','17','<=');">
                    </td>
                    <td>
                        <input type="text" name="ExmRNo" class="form-control input-sm" id="ExmRNo" placeholder="Enter Exam Roll No" value="<?echo $ExmRNo;?>" maxlength="10">
                    </td>
                    <td  width="15%">
                        <input type="text" name="ExmDiv" class="form-control input-sm" id="ExmDiv" placeholder="Enter Division / Class" value="<?echo $ExmDiv;?>" maxlength="20">
                    </td>
                    <td>
                        <input type="text" name="ExmClg" class="form-control input-sm" id="ExmClg" placeholder="Enter College / School Name" value="<?echo $ExmClg;?>" maxlength="20"> 
                    </td>
                    <td>
                        <input type="button" name="PassExam" id="PassExam" value="Add" class="btn btn-primary btn-sm" onclick='ajax_combo3("stud_reg_formAjax.php","#stu_app","#store","",".body_overlay","PassExam");'>
                    </td>
                </tr>
            </table>
        </div>
    <?}?>
    <input type="hidden" name="ExmRand" class="form-control input-sm" id="ExmRand" value="<?echo $ExmRand;?>">
    <span id="store">
        <?if($m_mode=='view'){?>
            <div class="panel-body" style="border:2px solid #9a9190; margin:10px;">
        <?}?>
            <?GetListOfCtTempPassedExm($ExmRand,$mode);?>
        <?if($m_mode=='view'){?>
            </div>
        <?}?>
    </span>

    <!-- <div>
        <div class="col-md-6 form-group">
            <label>Name of the University/Board/Council from which migrated<font color='red' id="MigUnivName">*</font></label>
            <input type="text" name="MigUniv" id="MigUniv" class="form-control input-sm"  placeholder="Enter University Name"  maxlength="20" value="<?echo $MigUniv;?>" <?echo $Readonly;?>>
        </div>
        <div class="col-md-6 form-group">
            <label>Cause of migration to this University<font color='red' id="MigCaus">*</font></label>
            <input type="text" name="MigCaus" id="MigCaus" class="form-control input-sm"  placeholder=""  maxlength="20" value="<?echo $MigCaus;?>" <?echo $Readonly;?>>
        </div>
    </div> -->

    <table class="table table-bordered" style="font-size: 13px; margin-top:0px; border-top: 0px solid #9a9190;" id="TblQuali">
        <tr>
            <td colspan="7" style="font-weight: bold;font-size: 14px;  ">Particulars of Course to Which Admitted</td>
        </tr>
    </table>
    <div class="panel-body" style="border:2px solid #9a9190; margin:10px;">
        <table class="table table-bordered" style="font-size: 13px;" id="TblQuali">
            <tr style="font-weight: bold;">
                <td>Course</td>
                <td>Class / Semester </td>
                <!-- <td  width="10%">Roll No</td> -->
                <td  width="10%">Academic Session</td>
                <td  width="10%">Date of Admission</td>
                <td>Name of College In Which Admitted</td>
                <td  width="10%">Remarks</td>
            </tr>
            <tr>
                <td>
                    <?
                    //$sql="SELECT c.CfCoId as CfCoId, n.CoName as CoName FROM " . TABLE_COCOLLEGES . " as c inner join " . TABLE_COURSES . " as n on c.CCoCode=n.CoCode where c.CCgCode='$CgCode' and c.SnNo='$sel_session' and n.CfCoId='$sel_course'  order by id desc limit 1";
                    $sql="select CfCoId,CoName from Courses where CfCoId='$sel_course' limit 1";
                    sel_property("sel_course",$sql,"CfCoId","CoName",$sel_course,'1','0','','form-control input-sm small','disabled');
                    //sel_property("CoId",$sql,"CfCoId","CoName",$sel_course,'1','0','','form-control input-sm small','disabled');?>
                </td>
                <td>
                    <? $sql ="select EmId,EmName from Exams where EmId='$EmId' limit 1";
                    sel_property("EmId",$sql,"EmId","EmName",$EmId,'1','0','',"form-control input-sm",'disabled');?>
                </td>
                <td>
                    <? $sql ="select SnNo,SnYear from Sessions where SnNo='$sel_session' limit 1";
                    sel_property("SnNo",$sql,"SnNo","SnYear",$sel_session,'1','0','',"form-control input-sm",'disabled');?>
                </td>
                <td>
                	<?php
                	$GetExmPassYr = get_val("SELECT ExmPassYr from CtTempPassedExm where`ExmRand`='$ExmRand' order by id DESC limit 1","ExmPassYr");
                	?>
                	<input type="hidden" name="GetExmPassYr" id ="GetExmPassYr" value="<?php echo $GetExmPassYr;?>">
                    <input type="date"  max="<?php echo $Todaydate;?>"  name="CfAdmiDate" class="form-control input-sm" id="CfAdmiDate" value="<?echo $CfAdmiDate;?>" onfocusout="return YearOfAdmission('GetExmPassYr','CfAdmiDate','Year of Passing','Date of Admission');" <?echo $Readonly;?>>
                </td>
                <td>
                    <? $sql="SELECT CgName,CgId from ". TABLE_COLLEGE ." where CgId='$sel_college'"; 
                    sel_property("CgCode",$sql,"CgId","CgName",$sel_college,'1','0','','form-control input-sm small','disabled');
                    ?>
                </td>
                <td>
                    <input type="text" name="Remrk" id="Remrk" class="form-control input-sm"  placeholder=""  maxlength="20" value="<?echo $Remrk;?>" <?echo $Readonly;?>>
                </td>
            </tr>
        </table>
        <div class="row">
            <div class="col-md-5 form-group">
                <label style="font-size:12.5px;">
                    Migrated From the University / Board / Council Name
                </label>
                <input type="text" style="box-shadow: none;width:112%; " name="MigUniv" id="MigUniv" class="form-control input-sm"  placeholder="Enter University Name"  maxlength="50" value="<?echo $MigUniv;?>" <?echo $Readonly;?>>
            </div>
        </div>
    </div>
   
    <input type="hidden" name="sel_session" value="<?echo $sel_session;?>">
    <input type="hidden" name="faculty" id="faculty" value="<?echo $CfFcId;?>">
    <input type="hidden" name="sel_faculty" value="<?echo $sel_faculty;?>">
    <input type="hidden" name="sel_college" value="<?echo $sel_college;?>">
    <input type="hidden" name="sel_course" value="<?echo $sel_course;?>">
    <input type="hidden" name="sel_branch" value="<?echo $sel_branch;?>">
    <input type="hidden" name="EmId" value="<?echo $EmId;?>">
    <input type="hidden" name="mode" value="<?php echo $m_mode;?>">
    <div id='SaveMsg'></div>
    <?
    /*if($_GET['page']=='enroll')
    {
        $href="stu_enrollement.php?sel_session=$sel_session&sel_faculty=".$sel_faculty."&sel_college=".$sel_college."&sel_course=".$sel_course."&sel_branch=".$sel_branch."&EmId=".$EmId;
    }
    else
    {
        $href="stu_enrollement.php?sel_session=".$sel_session."&sel_faculty=".$sel_faculty."&sel_college=".$sel_college."&sel_course=".$sel_course."&sel_branch=".$sel_branch."&EmId=".$EmId;
    }*/
    ?>
    
    <?if($m_mode=='add'){?>
        <div align="left" style="padding-left: 30px;">
        	<input type="checkbox" name="chk" value="chk" id="chk" > I declare that the particulars stated above are true to the best of my knowledge and belief.if found otherwise, I shall be liable to action.
        </div>
    <?}?>
    <div class="col-md-5 col-md-offset-5"> 
        <?if($m_mode=='add')
        {
            $url = 'ajax_combo3("stud_reg_formAjax.php","#stu_app","#SaveMsg","",".body_overlay","DelCtPassExm")';
        ?> 
   			<input type="button" name="StdRegFrm_save" id="StdRegFrm_save" value="Submit Form" class="btn btn-primary btn-sm" onclick='ajax_combo3("stud_reg_formAjax.php","#stu_app","#SaveMsg","",".body_overlay","StdRegFrm_save");'>
        <?}else{

        	$url = 'ajax_combo3("stud_reg_formAjax.php","#stu_app","#SaveMsg","",".body_overlay","DelCtPassExm1")';
        }
        ?>
		<input type="button" name="close_btn" id="close_btn" value="Back" class="btn btn-danger btn-sm" onclick='<?echo $url;?>'>
    </div>
</div>
</div>
</div>
</div>
</form>
</body>
<script type="text/javascript" src="../js/jquery.min.js"></script>
<script src="../js/jquery1.9.1.js"></script>
<?php require_once ("../shared/footer.php"); ?>
</html>
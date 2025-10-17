<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
// check convocation mode integrated/standalone
// for testing 
$FormLock = 'standalone';
$FormLock = CONVO_CERTI;
$formClass = "class='form-control'";
if ($FormLock == 'integrated') { $ReadOnly = "readonly='readonly'"; $Disable ="disabled='disabled'"; }

// GET URL
$StuData = unserialize(urldecode(base64_decode($_GET['StuData'])));
$IcrId = $StuData['icrId'];
$PassYearDate = $StuData['resDate']; // from ExamForms table (it sets during marks statement approval)
$StuExmId = $StuData['examination'];
$PassYearSession = $StuData['passYearSn'];
$LastExamId = $StuData['LastExamId'];
$StuRgNo = $StuData['StuRgNo']; // in case of standalone stu
$ViewApplication = $StuData['ViewApp']; // if view mode

// GET URL

// If App is in preview mode
if ($ViewApplication == 'yes')
{ 
    $DisSubmit = "disabled";
    $AgreeBtn = "checked";
    $CertFormAutoId = $StuData['CertFormId'];
    $SqlCertForm = "SELECT * FROM CertForms WHERE id='$CertFormAutoId' LIMIT 1";
    $ResCertForm = fexecute($SqlCertForm);
    $RowCertForm = farray_fetch_assoc($ResCertForm);
    extract($RowCertForm);
    $DecodeJson = json_decode($CertInfo, true);
    extract($DecodeJson);
    // echo "<pre>";
    // print_r($DecodeJson);
    // echo "</pre>";
}
if ($FormLock == 'integrated') 
{
    $SqlStuData = "SELECT * FROM icrregnforms WHERE FormNo = '$IcrId' LIMIT 1";
}
else
{
    // for testing hardcode value
    $SqlStuData = "SELECT * FROM ". TABLE_STUDENT_MASTER ." WHERE RgNo = '$StuRgNo' LIMIT 1";
}
$ResStuData = fexecute($SqlStuData);
$RowStuData = farray_fetch_assoc($ResStuData);
extract($RowStuData);

// $SexArr = array('M'=>'Male','F'=>'Female');
$Nation = get_val("SELECT CountryId FROM `CtCountryMaster` WHERE CountryCode = '$Nation' LIMIT 1","CountryId");
$Cat = get_val("SELECT CatId FROM `CtCatMaster` WHERE CatCode = '$CfAdmiCate'","CatId");
$StuClgName = GetMasterName('Colleges',$CgId);
$StuCourseName = GetMasterName('Courses',$CfCoId);
$BranchId = get_val("SELECT CfBrId FROM branch WHERE branch_code='$Branch' LIMIT 1","CfBrId");
// $CfAdmiDate = date_create($CfAdmiDate);
// $CfAdmiDate = date_format($CfAdmiDate,"d-F-Y");

$ProfilePath="../uploads/".$uniq_id."/".$ProfImg;
$SignPath="../uploads/".$uniq_id."/".$SignImg;

if($ProfImg!='' and PARAM_CONFIG_MODE=='MGM')
{
    $ProfilePath="../uploads/".$RgNo."/".$ProfImg;
    $SignPath="../uploads/".$RgNo."/".$SignImg;
}
if(!file_exists($ProfilePath)){ $ProfilePath="../uploads/NoImgProf.jpg"; }
if(!file_exists($SignPath)) { $SignPath="../uploads/NoImgProf.jpg"; }
// $ProfilePath = "../uploads/profile.jpg";
// $SignPath = "../uploads/sign.png";

$ComMark = "<span style='color:red;'>*</span>";
?>
<html>
<head>
<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:16px !important;
        padding:8px !important;
    }
    table tbody td {
        font-size:13px;
        padding:8px !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
    #profile { height: 200px; width: 200px; }
    #sign { height: 80%; width: 100%; }
</style>
</head>
<body>
<form method="post" name="ConvoApplication" id="ConvoApplication" autocomplete="off" class="form-group" enctype="multipart/form-data">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="col-md-10">
                        <strong>Apply For Convocation Certificate</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
				<div class="row">
                    <div class="col-md-10">
                        <div class="col-md-12">
                            <table class="table table-hover">
                                <thead><th style="text-transform: uppercase;">Student Profile</th></thead>
                            </table>          
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <b>Full name of the Candidate <?php echo $ComMark; ?></b>
                                <input type="text" name="StuName" id="StuName" value="<?php echo $Name; ?>" <?php echo $ReadOnly; echo $formClass; ?> readonly>
                            </div>  
                            <div class="col-md-4">
                                <b>Father Name / Husband Name <?php echo $ComMark; ?></b> 
                                <input type="text" name="StuFatherName" id="StuFatherName" value="<?php echo $Father; ?>" <?php echo $ReadOnly; echo $formClass; ?> >
                            </div> 
                            <div class="col-md-4">
                                <b>Candidate's Mother's Name <?php echo $ComMark; ?></b> 
                                <input type="text" name="StuMotherName" id="StuMotherName" value="<?php echo $Mother; ?>" <?php echo $ReadOnly; echo $formClass; ?> >
                            </div>
                        </div> 
                        <div class="row" style="margin-top: 25px;">
                            <div class="col-md-4">
                                <b>Date Of Birth <?php echo $ComMark; ?></b> 
                                <input type="date" name="StuDob" id="StuDob" value="<?php echo $BirthDate; ?>" <?php echo $formClass; ?> readonly>
                            </div> 
                            <div class="col-md-4">
                                <?php
                                if ($StuNationality == '') 
                                {
                                    $StuNationality = $Nation;
                                }
                                select_country("","0","","","form-control input-sm",$Disable,"Nationality","1","StuNationality");?>
                            </div>
                            <div class="col-md-4">
                                <b>Gender <?php echo $ComMark; ?></b> 
                                <select name="Sex" id="Sex" <?php echo $Disable; echo $formClass; ?> >
                                    <option value="">Select</option>
                                    <option value="M" <? if($Sex=='M') {?> Selected <?}?> >Male</option>
                                    <option value="F" <? if($Sex=='F') {?> Selected <?}?> >Female</option>
                                    <option value="T" <? if($Sex=='T') {?> Selected <?}?> >Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="row" style="margin-top: 25px;">
                            <div class="col-md-4">
                                <b>Category <?php echo $ComMark; ?></b> 
                                <?php  
                                if ($StuConstiCate == '') { $StuConstiCate = $Cat; }
                                    SelectCategory($condition,"0","form-control input-sm",$Disable,"","StuConstiCate","","1","",$StuConstiCate);
                                ?>
                            </div>
                            <div class="col-md-4">
                                <b>Aadhar Card No. <?php echo $ComMark; ?></b>
                                <input type="text" name="Aadhar" id="Aadhar" value="<?php echo $Aadhar; ?>" <?php echo $ReadOnly; echo $formClass; ?> >
                            </div>
                            <div class="col-md-4">
                                <b>PRN Number <?php echo $ComMark; ?></b>                               
                                <input type="text" name="StuRgNo" id="StuRgNo" value="<?php echo $RgNo; ?>" <?php echo $ReadOnly; echo $formClass; ?> readonly>
                            </div>
                        </div>
                        <div class="row" style="margin-top: 25px;">
                            <div class="col-md-4">
                                <b>Mobile No. <?php echo $ComMark; ?></b>
                                <input type="number" name="Mobile" id="Mobile" value="<?php echo $Mobile; ?>" <?php echo $ReadOnly; echo $formClass; ?> >
                            </div>
                            <div class="col-md-4">
                                <b>Email ID <?php echo $ComMark; ?></b>                                
                                <input type="email" name="EMail" id="EMail" value="<?php echo $EMail; ?>" <?php echo $ReadOnly; echo $formClass; ?> >
                            </div>
                        </div>
                        <div class="row" style="margin-top: 25px;">
                            <div class="col-md-4">
                                <b>Name of the College/Institute :</b>
                                <?php 
                                 $SnNo=get_val("select SnNo from Sessions where SnStatus='O' limit 1 ","SnNo");
                                    $SnSrNo=GetSnSrNo($SnNo);
                                    $GetRecentSnNo=get_val("select SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$CfCoId' and SnSrNo<='$SnSrNo' order by id desc limit 1","SnNo");
                                    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
                                    {
                                        $Condition=" where CfFcId='$CfFcId' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$CfCoId' and SnNo='$GetRecentSnNo')";
                                    }
                                    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
                                    {
                                        $Condition=" where CfFcId like '%|$CfFcId|%' and CgId in (select CfCgId from cocolleges where SnNo='$GetRecentSnNo' and CfIntkLvl='2' and CfCoId='$CfCoId' and CfBrId='$BranchId')";
                                    }
                                    select_college("","","","form-control input-sm",$Disable,$Condition,"","",'1',"","","","CgId","");
                                ?>
                            </div>
                            <div class="col-md-4">
                                <?php //echo $StuCourseName; ?>
                                <?php 
                                if ($FormLock == 'standalone') 
                                {
                                    ?>
                                    <b>Degree applying for :</b>                                
                                    <input type="text" name="StuAcadCoId" id="StuAcadCoId" value="<?php echo $Course; ?>" <?php echo $ReadOnly; echo $formClass; ?> readonly>
                                    <?php
                                }
                                else
                                {
                                    $sel_faculty=$CfFcId;
                                    $StuAcadCoId = $CfCoId;
                                    select_course("","0","","","form-control input-sm",$Disable,"","","StuAcadCoId","StuAcadCoId",'1',$IsAcad,$IsExam,$IsBoth,"","","","1","1","");
                                }
                                ?>
                            </div>
                        </div>
                        <div class="row" style="margin-top: 25px;">
                            <div class="col-md-12">
                                <table class="table table-hover">
                                    <thead>
                                        <tr><th colspan="3">PARTICULAR OF EXAMINATION PASSED</th></tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <b>Admission Date <?php echo $ComMark; ?></b> 
                                <input type="date" name="CfAdmiDate" id="CfAdmiDate" value="<?php echo $CfAdmiDate; ?>" <?php echo $ReadOnly; echo $formClass; ?> >
                            </div> 
                            <div class="col-md-4">
                                <b>Passing Year <?php echo $ComMark; ?></b> 
                                <input type="date" name="PassYearDate" id="PassYearDate" value="<?php echo $PassYearDate; ?>" <?php echo $ReadOnly; echo $formClass; ?> >
                            </div>  
                            <div class="col-md-4"> 
                                <b>Candidate wants Degree <?php echo $ComMark; ?></b><br>
                                <input type="radio" name="takeType" value="s" <?php if ($takeType == 's') { echo 'checked'; } ?> > In Person
                                <br>
                                <input type="radio" name="takeType" value="p" <?php if ($takeType == 'p') { echo 'checked'; } ?> > By Post
                                <!-- p = post/ s = self collect -->
                            </div> 
                        </div>
                        <div class="row" style="margin-top: 25px;">
                            <div class="col-md-12">
                                <table class="table">
                                    <thead>
                                        <th style="text-transform: uppercase;">Declaration</th>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <input type="checkbox" name="agree" value="1" <?php echo $AgreeBtn; ?> > <b>I agree to abide by the Rules & Regulations of the MGM Institute of Health Sciences, its Convocation Notification and also the modifications made thereto from time to time.</b> 
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <?php if ($FormLock == 'integrated') 
                    {
                        ?>
                        <div class="col-md-2">
                            <div class="col-md-12 text-center">
                                <img src="<?php echo $ProfilePath; ?>" id="profile">  
                            </div>

                            <div class="col-md-12 text-center">
                                <img src="<?php echo $SignPath; ?>" id="sign">  
                            </div>
                        </div>
                        <?php
                    } 
                    else
                    {
                        ?>
    				    <div class="col-md-2">
                            <?php if ($ViewApplication == 'yes') 
                            {
                                ?>
                                <div class="col-md-12 text-center">
                                    <img src="<?php echo $StuPhoto; ?>" id="profile">  
                                </div>

                                <div class="col-md-12 text-center">
                                    <img src="<?php echo $StuSign; ?>" id="sign">  
                                </div>
                                <?php
                            } 
                            else
                            {
                            ?>
                                <div class="col-md-12">
                                    <table class="table"><thead><th>Upload Photo</th></thead></table>
                                    <input type="file" name="StuProfFile" id="StuProfFile" <?php echo $formClass; ?> >
                                </div>

                                <div class="col-md-12" style="margin-top: 25px;">
                                    <table class="table"><thead><th>Upload Signature</th></thead></table>
                                    <input type="file" name="StuSignFile" id="StuSignFile" <?php echo $formClass; ?> >
                                </div>
                        <?php } ?>
                        </div>
                    <?php } ?>
                </div>           
                <div class="row">
                    <div class="col-md-1"  style="margin-top:25px;">
                        <!-- If student data available -->
                        <input type="hidden" name="studentType" id="studentType" value="<?php echo $FormLock?>">
                        <input type="hidden" name="Examination" id="Examination" value="<?php echo $StuExmId?>">
                        <input type="hidden" name="PassYearSession" id="PassYearSession" value="<?php echo $PassYearSession?>">
                        <input type="hidden" name="icrId" id="icrId" value="<?php echo $IcrId?>">
                        <input type="hidden" name="CgId" id="CgId" value="<?php echo $CgId?>">
                        <input type="hidden" name="CfCoId" id="CfCoId" value="<?php echo $StuAcadCoId?>">
                        <input type="hidden" name="LastYearEmId" id="LastYearEmId" value="<?php echo $LastExamId; ?>">
                        <!-- <input class="btn btn-success btn-sm" type="button" id="btn_save" name="btn_save" value="Save" style="margin-top:25px; width:100%;" 
                        onclick='SaveConvoApplicationRqst()' /> -->

                        <input type="button" class="btn btn-success btn-sm" name="BtnSubmit" id="BtnSubmit" value="Submit" onclick='ajax_combo3("StuConvoCertiSave.php","#ConvoApplication","#ajax_response","",".body_overlay","Submit");' style="width:100%;border-radius: 3px;" <?php echo $DisSubmit; ?> >
                    </div>
		            <div class="form-group col-md-1">
		                <div style="margin-top:25px;">
		                    <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('<?php echo 'StuConvoCerti.php';?>');">Back</button>
		                </div>
		            </div>
                </div>
            </div>
        </div>
        <div id="ajax_response"></div>
    </div>
</form>
<script>
function SaveConvoApplicationRqst(SaveContinue)
{
    $.ajax({
        url: "StuConvoCertiSave.php?spcl_value=SaveConvoApplication&del_id="+SaveContinue,
        type: "POST",
        data:  new FormData($('#ConvoApplication')[0]),
        beforeSend: function() {
            $('.body_overlay').show();
        },
        contentType: false,
        processData:false,
        success: function(response) {
            $('#ajax_response').html(response);
            $('.body_overlay').hide();
        }           
    });
}
</script>
<?php 
if ($FormLock == 'integrated') 
{
    ?>
    <!-- <script type="text/javascript">
        var arrReadOnly = ['#StuAcadCoId','#DivImportBtn'];
        $(arrReadOnly).each(function(i){ $(arrReadOnly[i]).attr('readonly', true); });
    </script> -->
    <?php
}

?>
</body>
</html>
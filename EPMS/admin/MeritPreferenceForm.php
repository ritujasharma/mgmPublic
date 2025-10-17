<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

$SqlPersonal="select StuSnNo, StuId from TabStuPersonal where StuUniqId='$StuUniqId' limit 1";
$ResPersonal=fexecute($SqlPersonal);
$GetPersonal=farray_fetch($ResPersonal);
extract($GetPersonal);
$SnSrNo=GetSnSrNo($StuSnNo);
$SqlFac="select StuQualStr from TabStuQualification where StuUniqId='$StuUniqId' and StuQualLvl>0";
$ResFac=fexecute($SqlFac);
while($GetFac=farray_fetch($ResFac))
{
	$ArrStuQualStr[]=$GetFac['StuQualStr'];
}
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style>
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script type="text/javascript">
    function ToPdf()
    {
        document.getElementById("MeritPrefForm").target = "_blank";
        document.MeritPrefForm.action = "MeritPreferenceFormPdf.php";
        document.MeritPrefForm.submit();
    }
</script>
</head>
<body>
<form method="post" name="MeritPrefForm" id="MeritPrefForm" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-11" style="margin-bottom:0px;">
                        <strong>Apply For Merit Based Admission</strong>
                         <button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float:right; margin-right:-10%;background-color: #ececec; border: #ededed;"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px; float: right;"></i></button>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="col-md-12">
                    <div class="form-group col-md-2" id="td_faculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("MeritPreferenceFormSave.php","#MeritPrefForm","#course","",".body_overlay","course")',"","","","1"); ?>
                    </div>
                    <div class="form-group col-md-3" id="course">
                        <label>Select Course<font color='red'>*</font></label>
                        <select id="ApplyCourse" name="ApplyCourse" class="form-control input-sm" onchange='ajax_combo3("MeritPreferenceFormSave.php","#MeritPrefForm","#Dist","",".body_overlay","Dist");'>
                        <option value="">Select</Option>
                        <?
                        foreach($ArrOfCourseBranch as $CoBrIndex => $CoBrId)
                        {
                        ?>
                        <option value="<? echo $CoBrId; ?>"><? echo $ArrOfCourseNames[$CoBrIndex].'  '.$ArrOfBranchNames[$CoBrIndex]; ?></Option>
                        <?
                        }
                        ?>
                        </select>
                    </div>
                    <div class="form-group col-md-2" id="Dist">
                        <label>District<font color='red'>*</font></label>
                        <? select_district("1",$required,$size,"form-control input-sm chosen",$disabled,"1",
                        'ajax_combo3("MeritPreferenceFormSave.php","#MeritPrefForm","#TdCollege","",".body_overlay","TdCollege")',"1","DistrictId","",'27',"0"); ?>
                    </div>
                    <div class="form-group col-md-3" id="TdCollege">
                        <? select_college("0","","","form-control input-sm chosen",$disabled," where CfDsId='$DistrictId' and CgId in (select CfCgId from cocolleges where CfCoId='$ApplyCourse')","",'',"1"); ?>
                    </div>
                    <div class="form-group col-md-2">
                        <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Apply" style="margin-top:22px;" onclick='return ajax_combo3("MeritPreferenceFormSave.php","#MeritPrefForm","#SaveMsg","",".body_overlay","SavePreference");'/>
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <input type='hidden' name='StuId' id='StuId' value='<? echo $StuId; ?>'>
        <input type='hidden' name='StuCetId' id='StuCetId' value='<? echo $StuCetId; ?>'>
        <input type='hidden' name='StuSnNo' id='StuSnNo' value='<? echo $StuSnNo; ?>'>
        <input type='hidden' name='SnSrNo' id='SnSrNo' value='<? echo $SnSrNo; ?>'>
        <input type='hidden' name='StuRollNo' id='StuRollNo' value='<? echo $StuRollNo; ?>'>
    </div>

    <div id='SaveMsg'></div>
    <div id='ShowPrefList'><? include("MeritPreferenceFormList.php"); ?></div>
</form>
</body>
</html>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
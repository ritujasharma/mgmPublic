<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>

<!DOCTYPE html>
<html>
<head>
<!-- <script src="../js/jquery.min.js"></script> -->
<script src="../js/ajax_js.js"></script>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<script type="text/javascript">
function ToPdf()
{
    document.getElementById("CourseWisePacketSummryFrm").target = "_blank";
    document.CourseWisePacketSummryFrm.action = "CourseWisePacketSummryPdf.php";
    document.CourseWisePacketSummryFrm.submit();
}
</script>
<style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
.BunddleInput {
    width: 85px!important;
    height: 20px!important;
}
.BunddleSzInput{
    width: 50px!important;
    height: 20px!important;
    border:0px;
}
</style>
<script type="text/javascript">
function CalBuffVal(StudentCount,BffStuCountId,Bffval)
{
    if (StudentCount!= 0)
    {
        var Extcnt = Math.round((Bffval/100)*StudentCount);
        var Actcnt =  parseInt(StudentCount) +  parseInt(Extcnt);
        document.getElementById(BffStuCountId).value = Actcnt;
    }
}
</script>
</head>
<body>
<form name="CourseWisePacketSummryFrm" id="CourseWisePacketSummryFrm" method="POST" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
    <div class="panel panel-default">
        <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
            <strong>Coursewise Total Students and Packets Summary</strong>
            <button name="Entpdf" id="Entpdf" title="PDF"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;">
                <i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px; float: right;"></i>
            </button>
        </div>
        <div class="panel-body" style="background-color:#EEEEEE;">
            <div class="row">
                <div class="col-md-2 form-group" id="DivPckType">
                <?
                    SelectCodes($condition,"1","form-control input-sm","QpAnsMType",'ajax_combo3("CourseWisePacketSummrySave.php","#CourseWisePacketSummryFrm","#DivSession","",".body_overlay","PackType")',"1","Package Type ","PACK_TYP","");
                ?>
                </div>

                <div class="col-md-2 form-group" id="DivSession">
                <?
                    select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("CourseWisePacketSummrySave.php","#CourseWisePacketSummryFrm","#DivExamination","",".body_overlay","Session")',"1");
                ?>
                </div>
                
                <div class="col-md-3 form-group" id="DivExamination">
                <? 
                    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("CourseWisePacketSummrySave.php","#CourseWisePacketSummryFrm","#DivFaculty","",".body_overlay","Examination")',"","1");
                ?>
                </div>

                <div class="col-md-3 form-group" id="DivFaculty">
                <?  
                    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("CourseWisePacketSummrySave.php","#CourseWisePacketSummryFrm","#DivCourseLvl","",".body_overlay","Faculty")',"","","","1");
                ?>
                </div>

                <div class="col-md-2 form-group" id="DivCourseLvl">
                <? 
                    ///$onclick='return ajax_combo3("CourseWisePacketSummrySave.php","#CourseWisePacketSummryFrm","#ShowList","",".body_overlay","ShowList");';
                    $onclick='return ajax_combo3("CourseWisePacketSummrySave.php","#CourseWisePacketSummryFrm","#DivCourse","",".body_overlay","CourseLvl");';
                    select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level",$name,$value,$onclick,$compl);
                ?>
                </div>

                <div class="form-group col-md-4" id="DivCourse">
                    <div><label>Course</label>
                <?
                    //$condition="where CfLevelId='$sel_level' and CfFcId='$sel_faculty'";
                    select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("CourseWisePacketSummrySave.php","#CourseWisePacketSummryFrm","#DivBranch","",".body_overlay","Course")',"","","",$compl,$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive);
                    $condition="";
                ?>
                    </div>
                </div>

                <div class="form-group col-md-3"  id="DivBranch">
                <? 
                    select_branch("1","","","form-control input-sm",$disabled," ",'ajax_combo3("CourseWisePacketSummrySave.php","#CourseWisePacketSummryFrm","#DivExam","",".body_overlay","Branch")',"Branch",$compl,"1","");
                ?>
                </div>

                <div class="col-md-3 form-group" id="DivExam">
                <?
                    select_exam("1","","","form-control input-sm","","",'ajax_combo3("CourseWisePacketSummrySave.php","#CourseWisePacketSummryFrm","#ShowList","",".body_overlay","ShowList")',"","","","1");
                ?>
                </div>

                <!-- <div class="col-md-1">
                    <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("CourseWisePacketSummrySave.php","#CourseWisePacketSummryFrm","#SaveMsg","",".body_overlay","Save");'>
                </div> -->

                <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="ShowList" class="table-responsive abc"></div>
<div id="SaveMsg"></div>
<?
if ($sel_level!='' and $QpAnsMType!='') 
    {
        ?>
        <script>$(".abc").hide();$("#Entpdf").prop("disabled", true);</script>
        <?
    }
?>
</form>
</body>
</html>
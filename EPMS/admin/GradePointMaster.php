<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>
<style type="text/css">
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
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
    function DownloadExcelRelativeGrade()
    {
        document.getElementById("GradePointMaster").target = "_blank";
        document.GradePointMaster.action = "GradePointMasterExcel.php";
        document.GradePointMaster.submit();
    }
</script>
</head>
<body>
<form method="post" name="GradePointMaster" id="GradePointMaster" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Grade Point Master</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
        <div class="row">
        <div class="col-md-2 form-group">
            <? SelectCodes($condition,"1","form-control input-sm","GrdPnt_Type",'ajax_combo3("GradePointMasterSave.php","#GradePointMaster", "#ShowGrades", "", ".body_overlay", "GrdPntType")',"1","Grade Point Type ","GRADEMSTER","");?>
        </div>
            <div class="col-md-2 form-group" id="td_session">
                <? SelectMasterLevel("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","FlushAll")',$label,"LevelMaster",$Value); ?>
            </div>
            <div class="col-md-2 form-group" id="td_session">
                <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#td_esession","",".body_overlay","cts_session")' , '1'); ?>
            </div>
            <div class="col-md-2 form-group" id="td_esession">
                <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#td_faculty","",".body_overlay","cts_esession")','','1'); ?>
            </div>
            <div class="form-group col-md-2" id="td_faculty">
                <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#td_course","",".body_overlay","cts_faculty")','','','','1'); ?>
            </div>
            <div class="form-group col-md-2" id="td_course">
                <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#td_branch","",".body_overlay","cts_course")','','','','1'); ?>
            </div>
            <div class="form-group col-md-2" id="td_branch">
                <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#td_exam","",".body_overlay","cts_branch")','','1'); ?>
            </div>
            <div class="form-group col-md-2" id="td_exam">
                <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#td_examlvl","",".body_overlay","ExmFeeLvl")','','','','1'); ?>
            </div>
            <div class="form-group col-md-2" id="DMarksFrom">
                <label>From Marks (%) <span style="color:red">*</span></label>
                <input type="number" name="MarksFrom" id="MarksFrom" class="form-control input-sm">
            </div>
            <div class="form-group col-md-2" id="DMarksTo">
                <label>To Marks (%) <span style="color:red">*</span></label>
                <input type="number" name="MarksTo" id="MarksTo" class="form-control input-sm">
            </div>
            <div class="form-group col-md-2" id="DGradePoints">
                <label>Grade Points <span style="color:red">*</span></label>
                <input type="number" name="GradePoints" id="GradePoints" class="form-control input-sm">
            </div>
            <div class="form-group col-md-2" id="DGradeName">
                <label>Grade Caption <span style="color:red">*</span></label>
                <input type="text" name="GradeName" id="GradeName" class="form-control input-sm">
            </div>
            <div class="form-group col-md-2" id="DGradeDesc">
                <label>Grade Description <span style="color:red">*</span></label>
                <input type="text" name="GradeDesc" id="GradeDesc" class="form-control input-sm">
            </div>
            <div class="form-group col-md-1" id="SaveBtn">
                <div style="margin-top:25px;">  
                    <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" formtarget="_blank" onclick='ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","ShowGrades")' style="width:100%;"/>
                </div>
            </div>
            <div class="form-group col-md-2" id="HMAMLW" style="display:none;">
                <div style="margin-top:25px;">  
                    <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Calculate Relative Grading" formtarget="_blank" onclick='ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","HMAMLW")' style="width:100%;"/>
                </div>
            </div>
            <div class="form-group col-md-2" id="div_relative_grading" style="display:none;">
                <div style="margin-top:25px;">  
                    <input class="btn btn-primary btn-sm" type="button" name="btn_save_rg" id="btn_save_rg" value="Save Relative Grading" formtarget="_blank" onclick='ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","SaveRelativeGrading")' style="width:100%;" disabled/>
                </div>
            </div>
             <div class="col-md-1">
                 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
             </div>
             <div class="form-group col-md-1" id="div_excel_download" style="display:none;">
                <div style="margin-top:25px;">  
                    <input class="btn btn-primary btn-sm" type="submit" name="BtnPrint1"  id="BtnPrint1" value="Excel" onclick='DownloadExcelRelativeGrade();' />
                </div>
            </div>
            <div class="form-group col-md-2" id="div_rg_delete" style="display:none;">
                <div style="margin-top:25px;">  
                    <input class="btn btn-danger btn-sm" type="button" name="btn_rg_delete" id="btn_rg_delete" value="Delete Relative Grading" formtarget="_blank" onclick='ajax_combo3("GradePointMasterSave.php","#GradePointMaster","#ShowGrades","",".body_overlay","DeleteRelativeGrading")' style="width:100%;" />
                </div>
            </div>
        </div>
		</div>
	</div>
</div>
<div class="col-md-12" id="ShowGrades">
</div>
</form>
</body>
</html>
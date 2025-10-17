<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<link rel="stylesheet" href="../css/multiselect.css" type="text/css">
<script type="text/javascript" src="../js/multiselect.js"></script>
<script>
function ToPdf()
{
    document.getElementById("MyForm").target = "_blank";
    document.MyForm.action = "ClgCoAdmtCountPdf.php";
    document.MyForm.submit();
}
</script>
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
</head>
<body>
<form method="post" name="MyForm" id="MyForm" autocomplete="off" class="form-group" action="ClgWiseCourseWiseIntakePdf.php">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-11" style="margin-bottom:0px;">
                        <strong>Admitted Student Intake Report</strong>
                    </div>
                    <div class="form-group col-md-1" style="margin-bottom:0px;">
                    </div>
                </div>
			</div>
			<div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
				<div class="col-md-2 form-group" id="DivSession">
                    <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("ClgCoAdmtCountSave.php","#MyForm","#DivExamination","",".body_overlay","Session")',"1"); ?>
                </div>

                <div class="col-md-2 form-group" id="DivExamination">
                    <? select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ClgCoAdmtCountSave.php","#MyForm","#DivFaculty","",".body_overlay","Examination")',"","1"); ?>
                </div>

                <div class="col-md-2 form-group" id="DivFaculty">
                    <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ClgCoAdmtCountSave.php","#MyForm","#sel_level","",".body_overlay","Faculty")',"","","","1"); ?>
                </div>

                <div class="col-md-2" id="sel_level">
		            <? select_level($condition,"1","1",$size,'multiselect-ui form-control input-sm','0',"Course Level",$name,$value,'ajax_combo3("ClgCoAdmtCountSave.php","#MyForm","#ShowList","",".body_overlay","CourseLevel")','','','1'); ?>
	            </div>

                <div class="form-group col-md-1" id="SaveBtn">
                    <div style="margin-top:24px;">  
                        <input class="btn btn-primary btn-sm" onclick='ToPdf();' type="submit" name="btn_print" id="btn_print" value="Print" style="width:100%;" />
                    </div>
                </div>

                    <div class="form-group col-md-1">
                        <div style="margin-top:24px;">
                            <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('univ_home.php');">Back</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="ShowList" class="table-responsive abc"></div>
        <div id="SavMsg"></div>
    </div>
</form>
<script type="text/javascript">
$(function() {
    $('.multiselect-ui').multiselect({
        includeSelectAllOption: true
    });
});
/* function PrintPdf()
{
	document.app_list.action="DataChkListPdf.php";
	return true;
} */
</script>
</body>
</html>
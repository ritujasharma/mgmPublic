<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];

$ShowStudListFunc='ajax_combo3("ClgStudAttendSave.php","#StudAttend","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("ClgStudAttendSave.php","#StudAttend","#TdBranch","",".body_overlay","Course2")';
}
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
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
function ExportAtnd()
{
    document.StudAttend.action="ClgStudAttendXl.php";
    document.getElementById("StudAttend").submit();
}

function PrintAtnd()
{
    document.StudAttend.action="ClgStudAttendPdf.php";
    document.getElementById("StudAttend").submit();
}

function getresult(Url,FormId,ResponseId,LoaderClass) {
			$.ajax({
				url: Url,
				type: "POST",
				data: $(FormId).serialize(),
				beforeSend: function(){$(LoaderClass).show();},
				success: function(data){
					$(ResponseId).html(data);
					$(LoaderClass).hide();
				},
				error: function() 
				{} 	        
			});
		}
</script>
</head>
<body>
<form method="post" name="StudAttend" id="StudAttend" autocomplete="off" class="form-group" target="_blank">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-5" style="margin-bottom:0px;">
                        <strong>Student Attendance</strong>
                    </div>
                   <div class="form-group col-md-3" style="margin-bottom:0px;">
                        <strong>Download Attendance Upload File</strong>
                         <button name="MarkExcel" id="MarkExcel" title="CSV File" onclick='ToExcl();' style="background-color: #fff; border: #ededed;"><i class="fa fa-file-excel-o" aria-hidden="true" style="color:green; height: 15px; font-size: 18px; float: right;"></i></button>
                    </div>
                    <div class="form-group col-md-3" style="margin-bottom:0px;">
                        <input class="btn btn-primary btn-xs" onclick="return ExportAtnd();" formtarget="_blank" type="button" name="btn_xl" id="btn_xl" value="Export Low Attendance Report" style="width:100%;" disabled/>
                    </div>
                    <div class="form-group col-md-1" style="margin-bottom:0px;">
                        <input class="btn btn-primary btn-xs" onclick="return PrintAtnd();" formtarget="_blank" type="button" name="btn_print" id="btn_print" value="Print" style="width:100%;" disabled/>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("ClgStudAttendSave.php","#StudAttend","#TdExmName","",".body_overlay","Session");'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudAttendSave.php","#StudAttend","#TdFaculty","",".body_overlay","ExamName")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ClgStudAttendSave.php","#StudAttend","#TdCourse","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc); ?>
                    </div>

                    <?if($_SESSION['CgId']==""){?>
                    <div class="col-md-4 form-group" id="TdCollege">
						<? select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("ClgStudAttendSave.php","#StudAttend","#TdBranch","",".body_overlay","Course2")'); ?>
                    </div>
                    <?}?>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ClgStudAttendSave.php","#StudAttend","#TdExam","",".body_overlay","Branch")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ClgStudAttendSave.php","#StudAttend","#TdSubject","",".body_overlay","Exam")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdSubject">
                        <? select_subject("1","","","form-control input-sm",$disabled,"",'ajax_combo3("ClgStudAttendSave.php","#StudAttend","#StudentAttendList","",".body_overlay","ShowStudList")'); ?>
                    </div>

                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("ClgStudAttendSave.php","#StudAttend","#SaveMsg","",".body_overlay","SaveAttendance")' style="width:100%;"/>
                        </div>
                    </div>
                   <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                </div>
                </div>
            </div>
        </div>
		<div id="SaveMsg"></div>
        <div id="StudentAttendList" class="table-responsive abc">
            <? //require("ClgStudAttendTbl.php"); ?>
        </div>
    </div>
    <input type="hidden" name="rowcount" id="rowcount" />
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>

<script type="text/javascript">
function ToExcl()
{
    document.getElementById("StudAttend").target = "_blank";
    // document.StudAttend.action = "StuAttendanceXsl.php";
    document.StudAttend.action = "StuAttendanceXsl.php?excel=yes";
}
</script>
</body>
</html>
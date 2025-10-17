<!-- EleGrpWiseStuCnt.php -->
<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>

<style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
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
#StuMarksData tr td
{
    border-top: none;border-bottom: 1px solid #ddd;    padding: 4px 0px !important;
}
.text-center{ text-align: center; }
.text-left{ text-align: left; }
#TdSubject label span { display: none; }
</style>
</head>
<body>
<form name="EleGrpWiseStuCnt" id="EleGrpWiseStuCnt" method="POST" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
    <div class="panel panel-default">
        <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Elective Group Wise Student Count</strong>
			<input class="btn btn-primary btn-sm" type="button" style="margin-left: 77%;" name="btn_print" id="btn_print" onclick="return ToPdf();" value="Excel" formtarget="_blank" disabled  />
        
		</div>
        <div class="panel-body" style="background-color:#EEEEEE;">
        <div class="col-md-2 form-group" id="DivSession">
            <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("EleGrpWiseStuCntSave.php","#EleGrpWiseStuCnt","#DivExamination","",".body_overlay","Session")',"1"); ?>
        </div>

        <div class="col-md-2 form-group" id="DivExamination">
            <? select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("EleGrpWiseStuCntSave.php","#EleGrpWiseStuCnt","#DivFaculty","",".body_overlay","Examination")',"","1"); ?>
        </div>

        <div class="col-md-2 form-group" id="DivFaculty">
            <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("EleGrpWiseStuCntSave.php","#EleGrpWiseStuCnt","#DivCourse","",".body_overlay","Faculty")',"","","","1"); ?>
        </div>

        <div class="col-md-2 form-group" id="DivCourse">
            <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("EleGrpWiseStuCntSave.php","#EleGrpWiseStuCnt","#DivCollege","",".body_overlay","Course")'); ?>
        </div>
        <?php if ($_SESSION['CgId']=='') { ?>
        <div class="col-md-4 form-group" id="DivCollege">
            <? select_college("1","","","form-control input-sm chosen",$disabled,"","",'ajax_combo3("EleGrpWiseStuCntSave.php","#EleGrpWiseStuCnt","#DivBranch","",".body_overlay","College")'); ?>
        </div>
    	<?php } ?>
        <div class="col-md-2 form-group" id="DivBranch">
            <? select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("EleGrpWiseStuCntSave.php","#EleGrpWiseStuCnt","#DivExam","",".body_overlay","Branch")',"",""); ?>
        </div>

        <div class="col-md-2 form-group" id="DivExam">
            <?select_exam("1","","","form-control input-sm","","",'ajax_combo3("EleGrpWiseStuCntSave.php","#EleGrpWiseStuCnt","#TdSubject","",".body_overlay","Exam")',"","","","");?>
        </div>
        <!-- <div class="form-group col-md-2" id="TdSubject">
           <?php select_op_code("","1",$required,$size,"form-control input-sm",$disabled,'ajax_combo3("EleGrpWiseStuCntSave.php","#EleGrpWiseStuCnt","#StudentList","",".body_overlay","StudentList")',"1"); ?>
        </div> -->
        <div class="col-md-1 form-group" id="DivViewBtn">
           <input type="button" name="view" id="view" onclick='ajax_combo3("EleGrpWiseStuCntSave.php","#EleGrpWiseStuCnt","#ShowList","",".body_overlay","ShowStuList")' value="View" class="btn btn-info btn-sm" style="margin-top: 25px;width: 100%">
        </div>
        <div class="form-group col-md-1 col-sm-12" id="DivBackBtn">
            <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
        </div>
    </div>
    </div>
</div>
<div id="ShowList" class="table-responsive abc"></div>
</form>
<script type="text/javascript">
	function ToPdf()
	{
	    document.getElementById("EleGrpWiseStuCnt").target = "_blank";
	    document.EleGrpWiseStuCnt.action = "EleGrpWiseStuCntXl.php";
	    document.EleGrpWiseStuCnt.submit();
	}
</script> 
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>
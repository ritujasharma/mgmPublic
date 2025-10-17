<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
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
</head>
<body>
<form method="post" name="ClgWCourseWIntakeReport" id="ClgWCourseWIntakeReport" autocomplete="off" class="form-group" action="ClgWiseCourseWiseIntakePdf.php">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-11" style="margin-bottom:0px;">
                        <strong>College Wise Course Wise Intake Report</strong>
                    </div>
                    <div class="form-group col-md-1" style="margin-bottom:0px;">
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("ClgWiseCourseWiseIntakeSave.php","#ClgWCourseWIntakeReport","#TdFaculty","",".body_overlay","Session")'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ClgWiseCourseWiseIntakeSave.php","#ClgWCourseWIntakeReport","#TdCollege","",".body_overlay","Faculty")'); ?>
                    </div>
					
					<!--<div class="form-group col-md-2" id="TdCourseLevel">
						<? // select_level("","1","","",'form-control input-sm','',"",$name,$value,'ajax_combo3("ClgWiseCourseWiseIntakeSave.php","#ClgWCourseWIntakeReport","#TdCollege","",".body_overlay","CourseLevel")',$compl); ?>
					</div>-->
                
                    <div class="col-md-4 form-group" id="TdCollege">
						<? select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("ClgWiseCourseWiseIntakeSave.php","#ClgWCourseWIntakeReport","#ClgWiseCourseList","",".body_overlay","ShowList")'); ?>
                    </div>
					
					<div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:24px;">  
                            <input class="btn btn-primary btn-sm" formtarget="_blank" type="submit" name="btn_print" id="btn_print" value="Print" style="width:100%;" disabled/>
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
        <div id="ClgWiseCourseList" class="table_responsive abc">
        </div>
        <div id="SaveMsg"></div>
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>
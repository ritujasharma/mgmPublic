<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>
<script>
    function ToPdf()
        {
            document.getElementById("AttendMaster").target = "_blank";
            document.AttendMaster.action = "AttendMasterPdf.php";
            document.AttendMaster.submit();
        }
</script>    
<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="AttendMaster" id="AttendMaster" method="post" autocomplete="off">
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Attendance / IA Master</strong>
                <button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;" ><i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red; height: 15px; font-size: 20px; float: right;"></i></button>
                </div>
				<div class="panel-body" style="background-color:#eeeeee; font-size:12px !important;">
					<div class="row">
                        <div class="form-group col-md-3" id="td_atnd-level">
                            <? AttendCrit("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AttendMasterSave.php","#AttendMaster","#td_session","",".body_overlay","cts_atnd_level")'); ?>
                        </div>
                        <div class="col-md-2 form-group" id="td_session">
							<? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("AttendMasterSave.php","#AttendMaster","#td_esession","",".body_overlay","cts_session")'); ?>
						</div>
                        <div class="col-md-2 form-group" id="td_esession">
							<? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AttendMasterSave.php","#AttendMaster","#td_faculty","",".body_overlay","cts_esession")'); ?>
						</div>
                        <div class="form-group col-md-2" id="td_faculty">
                            <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AttendMasterSave.php","#AttendMaster","#td_course","",".body_overlay","cts_faculty")'); ?>
                        </div>
                        <div class="form-group col-md-3" id="td_course">
                            <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("AttendMasterSave.php","#AttendMaster","#td_branch","",".body_overlay","cts_course")'); ?>
                        </div>
                        <div class="form-group col-md-3" id="td_branch">
                            <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AttendMasterSave.php","#AttendMaster","#td_exam","",".body_overlay","cts_branch")'); ?>
                        </div>
                        <div class="form-group col-md-2" id="td_exam">
                            <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AttendMasterSave.php","#AttendMaster","#ShowTbl","",".body_overlay","ShowTbl")'); ?>
                        </div>
                        <div class="col-md-1">
                            <input style="margin-top:22px;width:100%;" type="button" name="BtnSave" id="BtnSave" value="Save" class="btn btn-primary btn-sm" onclick='ajax_combo3("AttendMasterSave.php","#AttendMaster","#ShowTbl","",".body_overlay","SaveAttendance");'>
                        </div>
                         <div class="col-md-1">
                             <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                        </div>
					</div>
				</div>
			</div>
			<div id="ShowTbl">
			</div>
		</div>
	</form>
</body>
</html>
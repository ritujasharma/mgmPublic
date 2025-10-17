<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<!DOCTYPE html>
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
<script type="text/javascript">
function ToPdf()
{
    document.getElementById("PrefAllotFrm").target = "_blank";
    document.PrefAllotFrm.action = "PrefAllotReportPdf.php";
    document.PrefAllotFrm.submit();
}
</script>
</head>
<body>
	<form method="post" name="PrefAllotFrm" id="PrefAllotFrm" autocomplete="off" class="form-group">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
					<div class="row">
						<div class="form-group col-md-12" style="margin-bottom:0px;">
							<strong>Preference Allotment Report</strong>
							 <button name="Entpdf" id="Entpdf" title="PDF"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;" disabled><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px; float: right;"></i></button>
						</div>
					</div>
				</div>
				<div class="panel-body" style="background-color:#eeeeee;">
					<div class="row">
						<div class="form-group col-md-2">
						<? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("PrefAllotReportSave.php","#PrefAllotFrm","#DivFaculty","",".body_overlay","Session");'); ?>
						</div>
						<div class="form-group col-md-2" id="DivFaculty">
							<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("PrefAllotReportSave.php","#PrefAllotFrm","#DivCourse","",".body_overlay","Faculty")'); ?>
						</div>
						<div class="form-group col-md-2" id="DivCourse">
                       	 	<? select_course("","1","0","","form-control input-sm chosen",$disabled,$ShowStudListFunc); ?>
                   		</div>
                   		<?if($_SESSION['CgId']==""){?>
                   		<div class="form-group col-md-3" id="DivCollege">
                   			<? select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("PrefAllotReportSave.php","#PrefAllotFrm","#DivBranch","",".body_overlay","Course2")'); ?>
                   		</div>
                   		<? } ?>
                   		<div class="form-group col-md-2" id="DivBranch">
                   			<?select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("PrefAllotReportSave.php","#PrefAllotFrm","#PrefAllotList","",".body_overlay","PrefAllotList")'); ?>
                   		</div>
                   		<div class="col-md-1">
                     		<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                    	</div>
					</div>
				</div>
			</div>
			<div id="PrefAllotList" class="PrefAllotList abc">

			</div>
			<div id="SaveMsg">
				
			</div>
			<input type="hidden" name="EndOfSeq" id="EndOfSeq" value="" /> 
		</div>
	</form>
	<script type="text/javascript">
    	$(".chosen").chosen();
	</script>
</body>
</html>
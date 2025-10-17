<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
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
function ToExcel()
{
    document.getElementById("examfeesreport").target = "_blank";
    document.examfeesreport.action = "StudWrkFlwListExl.php";
    document.examfeesreport.submit();
}
function ToPdf()
{
    document.getElementById("examfeesreport").target = "_blank";
    document.examfeesreport.action = "examfeesreportpdf.php";
    document.examfeesreport.submit();
}
</script>
</head>
<body>
<form method="post" name="examfeesreport" id="examfeesreport" autocomplete="off" class="form-group" action="BarcodeAtndSheetPdf.php">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Exam Fees Count Report</strong>
                        <span style="float: right;">
                            <button class="HideOnConvoReport" name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed; display:none;">
                                <i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red; height: 15px; font-size: 18px; float: right;"></i>
                            </button>

                            <button class="HideOnConvoReport" name="EntExl" id="EntExl"  onclick='ToExcel();' style="float: right;background-color: #ececec; border: #ededed; display:none;">
                                <i class="fa fa-file-excel-o" aria-hidden="true" title="Excel" style="color:Green; height: 15px; font-size: 18px; float: right;"></i>
                            </button>
                        </span>
                    </div>
                   
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("examfeesreportsave.php","#examfeesreport","#TdExmName","",".body_overlay","Session")','1'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("examfeesreportsave.php","#examfeesreport","#TdFaculty","",".body_overlay","ExamName")','','1'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("examfeesreportsave.php","#examfeesreport","#SaveMsg","",".body_overlay","Faculty")','','','','1'); ?>
                    </div>
                    <div class="form-group col-md-2" id="ExmType">
                    	<label>Student Type <span style="color:red">*</span></label><br>
						<?
						$SqlExmType="select CdDesc, CdCode from codes where CdType='ExmType' and CdCode IN ('R','X') order by CdSeq limit 3";
						$ResExmType=fexecute($SqlExmType);
						while($GetExmType=farray_fetch($ResExmType))
						{
							extract($GetExmType);
							?>
							<input type="radio" name="ExmType" id="<? echo $CdCode; ?>" value="<? echo $CdCode; ?>" onchange='ajax_combo3("examfeesreportsave.php","#examfeesreport","#StudentList","",".body_overlay","examtyp")'> <? echo $CdDesc; ?></br>
							<?
						}
						?>
					</div>
                   <!--  <div class="col-md-1">
                        <a onclick='ajax_combo3("examfeesreportsave.php","#examfeesreport","#StudentList","",".body_overlay","Exam")'><input class="btn btn-primary btn-sm" type="button" name="btn_back" value="View" style="margin-top:25px; width:100%;" /></a>
                    </div> -->
                    <div class="col-md-1">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <div id="StudentList" class="table_responsive abc"></div>
        <div id="SaveMsg"></div>
    </div>
</form>
</body>
</html>
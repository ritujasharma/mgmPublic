<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CfFcId=$_SESSION['CfFcId'];
$Mode=$_GET['Mode'];
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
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
function ToExcelConvo()
{
    document.getElementById("BarcodeAttend").target = "_blank";
    document.BarcodeAttend.action = "StudWrkFlwListConvoExl.php";
    document.BarcodeAttend.submit();
}
function ToExcel()
{
    document.getElementById("BarcodeAttend").target = "_blank";
    document.BarcodeAttend.action = "StudWrkFlwListExl.php";
    // document.BarcodeAttend.submit();
}
function ToPdf()
{
    document.getElementById("BarcodeAttend").target = "_blank";
    document.BarcodeAttend.action = "BulkFormPdf.php";
    document.BarcodeAttend.submit();
}
function Print()
{
    document.getElementById("BarcodeAttend").target = "_blank";
    document.BarcodeAttend.action="StudWrkFlwListPdf.php";
    document.getElementById("BarcodeAttend").submit();
}
function PrintAtt()
{
    document.getElementById("BarcodeAttend").target = "_blank";
    document.BarcodeAttend.action="BulkAttSheetKKSU.php";
    document.getElementById("BarcodeAttend").submit();
}
function AssignRightsDoThis()
{
	var checkboxes = document.getElementsByName('RemoveSeatNo[]');
	var button = document.getElementById('toggle');

	if(button.value == 'Select All'){
		for (var i in checkboxes){
			checkboxes[i].checked = 'FALSE';
		}
		button.value = 'Remove All'
	}else{
		for (var i in checkboxes){
			checkboxes[i].checked = '';
		}
		button.value = 'Select All';
	}
}
function chk(){
	
	document.BarcodeAttend.action="StudWrkFlwListSave.php";
}
function del_conf_stud(RgNo)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
			  ajax_combo3("StudWrkFlwListSave.php","#BarcodeAttend","#res","",".body_overlay","GenrOTP",RgNo);
			   
			},
			cancel: function () {
				
			}
		}
	}); 
}

</script>
</head>
<body>
<form method="post" name="BarcodeAttend" id="BarcodeAttend" autocomplete="off" class="form-group" action="BarcodeAtndSheetPdf.php">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Eligible Student List</strong>
                        <span style="float: right;">
                            <?
                            if(PARAM_CONFIG_MODE!='BATU')
                            {?>
                                <input class="btn btn-primary btn-xs HideOnConvoReport" onclick="return Print();" formtarget="_blank" type="button" name="btn_ppr" id="btn_ppr" value="Student List Report" /> &nbsp;&nbsp;&nbsp;&nbsp;
                           
                                <input class="btn btn-primary btn-xs HideOnConvoReport" onclick="return PrintAtt();" formtarget="_blank" type="button" name="btn_ppr" id="btn_ppr" value="Attendance Sheet" />&nbsp;&nbsp;&nbsp;&nbsp; <?
                            }?>
                          
                            
                            <button class="HideOnConvoReport" name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed; display:none;">
                                <i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red; height: 15px; font-size: 18px; float: right;"></i>
                            </button>

                            <button class="HideOnConvoReport" name="EntExl" id="EntExl"  onclick='ToExcel();' style="float: right;background-color: #ececec; border: #ededed; display:none;">
                                <i class="fa fa-file-excel-o" aria-hidden="true" title="Excel" style="color:Green; height: 15px; font-size: 18px; float: right;"></i>
                            </button>

                            <button class="ShowOnConvoReport" name="EntExl" id="EntExl"  onclick='ToExcelConvo();' style="float: right;background-color: #ececec; border: #ededed; display:none;">
                                <i class="fa fa-file-excel-o" aria-hidden="true" title="Excel" style="color:Green; height: 15px; font-size: 18px; float: right;"></i>
                            </button>
                        </span>
                    </div>
                   
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("StudWrkFlwListSave.php","#BarcodeAttend","#TdExmName","",".body_overlay","Session");','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StudWrkFlwListSave.php","#BarcodeAttend","#TdFaculty","",".body_overlay","ExamName")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StudWrkFlwListSave.php","#BarcodeAttend","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course(" and CfCoId=0","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1'); ?>
                    </div>

                    <?if($_SESSION['CgId']==""){?>
                    <div class="col-md-4 form-group" id="TdCollege">
						<? select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("StudWrkFlwListSave.php","#BarcodeAttend","#TdBranch","",".body_overlay","Course2")','1'); ?>
                    </div>
                    <?}?>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,' and CfBrId=0','ajax_combo3("StudWrkFlwListSave.php","#BarcodeAttend","#TdExam","",".body_overlay","Branch")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,' and EmId=0','ajax_combo3("StudWrkFlwListSave.php","#BarcodeAttend","#TdWrkFlw","",".body_overlay","TdWrkFlw")'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdWrkFlw">
                        <? select_workflow_type("","0","","form-control input-sm",$disabled," where CdType='EE' order by CdSeq" ,'ajax_combo3("StudWrkFlwListSave.php","#BarcodeAttend","#StudentMarksList","",".body_overlay","Exam")'); ?>
                    </div>
                    <div class="col-md-1">
                        <a onclick='ajax_combo3("StudWrkFlwListSave.php","#BarcodeAttend","#StudentMarksList","",".body_overlay","Exam")'><input class="btn btn-primary btn-sm" type="button" name="btn_back" value="View" style="margin-top:25px; width:100%;" /></a>
                    </div>
                    <div class="col-md-2">
                        <a onclick='ajax_combo3("StudWrkFlwListSave.php","#BarcodeAttend","#StudentMarksList","",".body_overlay","RemoveSeatNo")'><input class="btn btn-primary btn-sm" type="button" name="RemoveSeatNo" id="RemoveSeatNo" value="Remove Seat No." style="margin-top:25px;width:100%;display:none;" /></a>
                    </div>
                    <div class="col-md-1">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <div id="StudentMarksList" class="table_responsive abc">
        </div>
        <div id="SaveMsg"></div>
		<div id="res"></div>
        <input type="hidden" name="EndOfSeq" id="EndOfSeq" value="" />
        <input type="hidden" name="Mode" id="Mode" value="<?php echo $Mode; ?>" />
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
   /*  $( ".modal-backdrop fade in" ).remove(); */
</script>
</body>
</html>
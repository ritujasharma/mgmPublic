<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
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
function PrntAtndSheet()
{
    document.BarcodeAttend.action="BarcodeAtndSheetPdf.php";
    document.getElementById("BarcodeAttend").submit();
}
function PrntExmSheet()
{
    document.BarcodeAttend.action="BarcodeExmSheetPdf.php";
    document.getElementById("BarcodeAttend").submit();
}
function PrntBarcodeKeySheet(){
    document.BarcodeAttend.action="BarcodeAtndSheetKeypdf.php";
    document.getElementById("BarcodeAttend").submit();
}
</script>
</head>
<body>
<form method="post" name="BarcodeAttend" id="BarcodeAttend" autocomplete="off" class="form-group" target="_blank">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-6" style="margin-bottom:0px;">
                        <strong>Barcode Attendance Sheet</strong>
                    </div>
                    <div class="form-group col-md-2" style="margin-bottom:0px;">
                        <input class="btn btn-primary btn-xs" onclick="return PrntAtndSheet();" formtarget="_blank" type="button" name="btn_print_atnd" id="btn_print_atnd" value="Print Attendance Sheet" style="width:100%;" disabled/>
                    </div>
                    <div class="form-group col-md-2" style="margin-bottom:0px;">
                        <input class="btn btn-primary btn-xs" onclick="return PrntExmSheet();" formtarget="_blank" type="button" name="btn_print_exm" id="btn_print_exm" value="Print Exam Sheet" style="width:100%;" disabled/>
                    </div>
                    <div class="form-group col-md-2" style="margin-bottom:0px;">
                        <input class="btn btn-primary btn-xs" onclick="return PrntBarcodeKeySheet();" formtarget="_blank" type="button" name="btn_print_barkey" id="btn_print_barkey" value="Print Barcode Key" style="width:100%;" disabled/>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#TdExmName","",".body_overlay","Session");'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#TdFaculty","",".body_overlay","ExamName")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#TdCourse","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc); ?>
                    </div>

                    <?if($_SESSION['CgId']==""){?>
                    <div class="col-md-4 form-group" id="TdCollege">
						<? select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#TdBranch","",".body_overlay","Course2")'); ?>
                    </div>
                    <?}?>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#TdExam","",".body_overlay","Branch")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#TdSubject","",".body_overlay","Exam")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdSubject">
                        <? select_subject("1","","","form-control input-sm",$disabled,"",'ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#TdPart","",".body_overlay","Subject")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdPart" style="display:none;">
                        <? SelectPart("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#TdHead","",".body_overlay","Part")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdHead" style="display:none;">
                        <? SelectHead("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#TdPaper","",".body_overlay","Head")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdPaper" style="display:none;">
                        <? SelectPaper("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#TdSection","",".body_overlay","Paper")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdSection" style="display:none;">
                        <? SelectSection("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#TdSubSection","",".body_overlay","Section")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdSubSection" style="display:none;">
                        <? SelectSubSection("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#StudentMarksList","",".body_overlay","ShowStudList")'); ?>
                    </div>

                    <!--<div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("BarcodeAtndSheetSave.php","#BarcodeAttend","#SaveMsg","",".body_overlay","SaveMarks")' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
                            <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('univ_home.php');">Back</button>
                        </div>
                    </div>-->
                </div>
            </div>
        </div>
        <div id="StudentMarksList" class="table_responsive abc">
        </div>
        <div id="SaveMsg"></div>
        <input type="hidden" name="EndOfSeq" id="EndOfSeq" value="" /> 
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>
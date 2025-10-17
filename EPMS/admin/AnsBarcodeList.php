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
    document.BarcodeAttend.action="AnsBarcodeListPdf.php";
    document.getElementById("BarcodeAttend").submit();
}

function PrntExmSheet()
{
    document.BarcodeAttend.action="BarcodeExmSheetPdf.php";
    document.getElementById("BarcodeAttend").submit();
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
<form method="post" name="BarcodeAttend" id="BarcodeAttend" autocomplete="off" class="form-group" target="_blank">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-8" style="margin-bottom:0px;">
                        <strong>Answersheet Barcode List ( Beta )</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("AnsBarcodeListSave.php","#BarcodeAttend","#TdExmName","",".body_overlay","Session");','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AnsBarcodeListSave.php","#BarcodeAttend","#TdFaculty","",".body_overlay","ExamName")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AnsBarcodeListSave.php","#BarcodeAttend","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1'); ?>
                    </div>

                    <?if($_SESSION['CgId']==""){?>
                    <div class="col-md-4 form-group" id="TdCollege">
						<? select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("AnsBarcodeListSave.php","#BarcodeAttend","#TdBranch","",".body_overlay","Course2")','1'); ?>
                    </div>
                    <?}?>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AnsBarcodeListSave.php","#BarcodeAttend","#TdExam","",".body_overlay","Branch")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AnsBarcodeListSave.php","#BarcodeAttend","#TdSubject","",".body_overlay","Exam")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-6" id="TdSubject">
                        <lable><b>Subject Details<font color='red'> *</font></b></label>
                        <select name="AnsChildEsId" id="AnsChildEsId" class="form-control input-sm" onchange='ajax_combo3("AnsBarcodeListSave.php","#BarcodeAttend","#StudentMarksList","",".body_overlay","ShowStudList");' style="margin-top:5px;">
                        <option value="">Select</option>
                        <?php
                        $SqlExamSubIsAns="select EsId, EsPSubId from ExamSub where EsEmId='$EmId' and CfEndOfSub='Y' and EntryStat='1'";
                        $ResExamSubIsAns=fexecute($SqlExamSubIsAns);
                        while($GetExamSubIsAns=farray_fetch($ResExamSubIsAns))
                        {
                            extract($GetExamSubIsAns);
                            $SingleChildEsId=GetChildEsId($EsId);
                            $SingleChildEsNm=GetMasterName('ExamSub',$EsPSubId)."|".implode("|",GetHeaderName($SingleChildEsId,'','1'));
                            ?><option value="<?php echo $SingleChildEsId; ?>"><?php echo $SingleChildEsNm; ?></option><?php
                        } 
                        ?>
                        </select>
                    </div>
                    <div class="form-group col-md-2" style="margin-top:22px;">
                        <input class="btn btn-primary btn-sm" onclick="return PrntAtndSheet();" formtarget="_blank" type="button" name="btn_print_atnd" id="btn_print_atnd" value="Print Attendance Sheet" style="width:100%;display:none;"/>
                    </div>
                    <!-- <div class="form-group col-md-2" style="margin-top:22px;">
                        <input class="btn btn-primary btn-sm" onclick="return PrntExmSheet();" formtarget="_blank" type="button" name="btn_print_exm" id="btn_print_exm" value="Print Student Barcode" style="width:100%;display:none;"/> -->
                    </div>
                </div>
            </div>
        </div>
        <div id="StudentMarksList">
        </div>
        <div id="SaveMsg"></div>
    </div>
</form>
</body>
</html>
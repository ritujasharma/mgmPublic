<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CenterId=$_SESSION['CenterId'];
$login_id=$_SESSION['login_id'];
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

function ToPdf()
{
    document.getElementById("StudAbsentExpell").target = "_blank";
    document.StudAbsentExpell.action = "ClgStudAbsentExpelEntryPdf.php";
    document.StudAbsentExpell.submit();
}
</script>
</head>
<body>
<form method="post" name="StudAbsentExpell" id="StudAbsentExpell" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-5" style="margin-bottom:0px;">
                        <strong>Student Absentee / Expelled Entry</strong>
                    </div>
                    <div class="form-group col-md-7" style="margin-bottom:0px;">
                        <button name="btn_print" id="btn_print" title="PDF" onclick='ToPdf();' style="float: right;background-color: transparent; border: none;" disabled><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 18px; font-size: 20px; float: right;"></i></button>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#TdExmName","",".body_overlay","Session");','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#TdFaculty","",".body_overlay","ExamName")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1'); ?>
                    </div>

                    <div class="col-md-4 form-group" id="TdCollege">
						<? select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#TdBranch","",".body_overlay","Course2")','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#TdExam","",".body_overlay","Branch")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#TdSubject","",".body_overlay","Exam")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdSubject">
                        <? select_subject("1","","","form-control input-sm",$disabled,"",'ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#TdPart","",".body_overlay","Subject")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdPart" style="display:none;">
                        <? SelectPart("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#TdHead","",".body_overlay","Part")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdHead" style="display:none;">
                        <? SelectHead("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#TdPaper","",".body_overlay","Head")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdPaper" style="display:none;">
                        <? SelectPaper("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#TdSection","",".body_overlay","Paper")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdSection" style="display:none;">
                        <? SelectSection("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#TdSubSection","",".body_overlay","Section")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdSubSection" style="display:none;">
                        <? SelectSubSection("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#StudentMarksList","",".body_overlay","ShowStudList")'); ?>
                    </div>

                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("ClgStudAbsentExpelEntrySave.php","#StudAbsentExpell","#SaveMsg","",".body_overlay","SaveStatus")' style="width:100%;"/>
                        </div>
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
        <input type="hidden" name="EndOfSeq" id="EndOfSeq" value="" />
        <input type="hidden" name="rowcount" id="rowcount" />
        <input type="hidden" name="HidLoginId" id="HidLoginId" value="<? echo $login_id; ?>"/>
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>
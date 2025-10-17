<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/styles.css">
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
    function PrintINCheckList()
    {
        document.getElementById("CapMarksChecklistRpt").target = "_blank";
        document.CapMarksChecklistRpt.action = "CapMarksCheckListIaExcel.php?A=IN";
        //document.CapMarksChecklistRpt.submit();
    }

    function PrintEXCheckList()
    {
        document.getElementById("CapMarksChecklistRpt").target = "_blank";
        document.CapMarksChecklistRpt.action = "CapMarksCheckListIaExcel.php?A=EX";
        //document.CapMarksChecklistRpt.submit();
    }

    function PrintMcqCheckList()
    {
        document.getElementById("CapMarksChecklistRpt").target = "_blank";
        document.CapMarksChecklistRpt.action = "CapMarksCheckListIaExcel.php?A=MCQ";
        //document.CapMarksChecklistRpt.submit();
    }

    function PrintSubWiseCheckList()
    {
        document.getElementById("CapMarksChecklistRpt").target = "_blank";
        document.CapMarksChecklistRpt.action = "CapMarksCheckListIaExcel.php?A=SUB";
        //document.CapMarksChecklistRpt.submit();
    }

    function PrintBarcodeCheckList()
    {
        document.getElementById("CapMarksChecklistRpt").target = "_blank";
        document.CapMarksChecklistRpt.action = "CapMarksBarcodeListExcel.php?A=ALL_SUB";
        //document.CapMarksChecklistRpt.submit();
    }
    </script>
</head>
<body>
    <form method="post" name="CapMarksChecklistRpt" id="CapMarksChecklistRpt" autocomplete="off" class="form-group">
        <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                    <div class="row">
                        <div class="form-group col-md-5" style="margin-bottom:0px;"><strong>CAP Marks Checklist Report</strong></div>
                    </div>
                </div>
                <div class="panel-body" style="background-color:#eeeeee;">
                    <div class="row">
                    <div class="form-group col-md-2">
                            <?php select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("CapMarksCheckListSave.php","#CapMarksChecklistRpt","#TdExmName","",".body_overlay","Session");','1'); ?>
                        </div>

                        <div class="form-group col-md-3" id="TdExmName">
                            <?php select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("CapMarksCheckListSave.php","#CapMarksChecklistRpt","#SaveMsg","",".body_overlay","ExamName")','','1'); ?>
                        </div>

                        <div class="form-group col-md-2" id="TdFaculty">
                            <?php select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("CapMarksCheckListSave.php","#CapMarksChecklistRpt","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                        </div>

                        <div class="form-group col-md-3" id="TdCourse">
                            <?php select_course(" and CfCoId='0'","1","0","","form-control input-sm chosen",$disabled,'ajax_combo3("CapMarksCheckListSave.php","#CapMarksChecklistRpt","#TdBranch","",".body_overlay","Course")','','','','1'); ?>
                        </div>
                        <div class="form-group col-md-2" id="TdBranch">
                            <?php select_branch("1","0","","form-control input-sm",$disabled,' and CfBrId=0 limit 1','ajax_combo3("CapMarksCheckListSave.php","#CapMarksChecklistRpt","#TdExam","",".body_overlay","Branch")','','1'); ?>
                        </div>
                        
                        <div class="form-group col-md-2" id="TdExam">
                            <?php select_exam("1","0","","form-control input-sm",$disabled,'  and EmId=0 limit 1','ajax_combo3("CapMarksCheckListSave.php","#CapMarksChecklistRpt","#CheckListResp","",".body_overlay","Exam")','','','','1'); ?>
                        </div>

                        <div class="form-group col-md-2" id="TdSubject">
                            <?php select_subject("1","","","form-control input-sm",$disabled," and EsId=0",'ajax_combo3("CapMarksCheckListSave.php","#CapMarksChecklistRpt","#TdSubject","",".body_overlay","SubjectWiseCheckList")'); ?>
                        </div>
                            
                        <div class="form-group col-md-8" style="margin-top:22px;">
                            <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" /></a>
                            <input class="btn btn-primary btn-sm" type="submit" name="BtnPrint1"  id="BtnPrint1" value="IA Checklist" style="display:none;" onclick='PrintINCheckList();' />
                            <input class="btn btn-primary btn-sm" type="submit" name="BtnPrint3"  id="BtnPrint3" value="MCQ Checklist" style="display:none;" onclick='PrintMcqCheckList();' />
                            <input class="btn btn-primary btn-sm" type="submit" name="BtnPrint2"  id="BtnPrint2" value="External Practical / Oral Checklist" style="display:none;" onclick='PrintEXCheckList();' />
                            <input class="btn btn-primary btn-sm" type="submit" name="BtnPrint4"  id="BtnPrint4" value="Subject Wise Checklist" style="display:none;" onclick='PrintSubWiseCheckList();' />
                            <input class="btn btn-primary btn-sm" type="submit" name="BtnPrint5"  id="BtnPrint5" value="Barcode Checklist" style="display:none;" onclick='PrintBarcodeCheckList();' />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="CheckListResp">
        </div>
        <div id="SaveMsg">
        </div>
    </form>
</body>
</html>
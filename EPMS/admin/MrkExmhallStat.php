<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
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

        .Print{
	border: none;
    background-color: #f5f5f5;
	float: right;
	font-size: 20px;
	}
    </style>
    <script>
        function ToPdf()
        {
            document.getElementById("MyForm").target = "_blank";
            document.MyForm.action = "MrkExmhallStatPdf.php";
            document.MyForm.submit();
        }
    </script>
    </head>
    <body>
        <form method="post" name="MyForm" id="MyForm" autocomplete="off" class="form-group" action="">
            <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
            <div class="container-fluid">
                <div class="panel panel-default">
                    <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                        <div class="row">
                            <div class="form-group col-md-12" style="margin-bottom:0px;"><strong>Marksheet / Hallticket / Exam Statistics Report</strong>
                            <button  class="Print" name="Entpdf" id="Entpdf"  onclick='ToPdf();'><i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red;"></i></button>
                        </div>
                        </div>
                    </div>
                    <div class="panel-body" style="background-color:#eeeeee;">
                        <div class="row">
                            <div class="form-group col-md-2">
                                <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("MrkExmhallStatSave.php","#MyForm","#TdExmName","",".body_overlay","Session");'); ?>
                            </div>

                            <div class="form-group col-md-2" id="TdExmName">
                                <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("MrkExmhallStatSave.php","#MyForm","#TdFaculty","",".body_overlay","ExamName")'); ?>
                            </div>

                            <div class="form-group col-md-2" id="TdFaculty">
                                <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("MrkExmhallStatSave.php","#MyForm","#TdCourse","",".body_overlay","Faculty")'); ?>
                            </div>

                            <div class="form-group col-md-2" id="TdCourse">
                                <? select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc); ?>
                            </div>

                            <?if($_SESSION['CgId']==""){?>
                            <div class="col-md-4 form-group" id="TdCollege">
                                <? select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("MrkExmhallStatSave.php","#MyForm","#TdBranch","",".body_overlay","Course2")'); ?>
                            </div>
                            <?}?>

                            <div class="form-group col-md-2" id="TdBranch">
                                <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("MrkExmhallStatSave.php","#MyForm","#TdExam","",".body_overlay","Branch")'); ?>
                            </div>

                            <div class="form-group col-md-2" id="TdExam">
                                <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("MrkExmhallStatSave.php","#MyForm","#TdWrkFlw","",".body_overlay","TdWrkFlw")'); ?>
                            </div>

                            <div class="form-group col-md-2" id="TdWrkFlw">
                                <? select_workflow_type("1","0","","form-control input-sm",$disabled," where CdType='EE' order by CdSeq " ,'ajax_combo3("MrkExmhallStatSave.php","#MyForm","#ShowTbl","",".body_overlay","Exam")'); ?>
                            </div>

                            <div class="col-md-1">
							    <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
					        </div>
                        </div>
                    </div>
                </div>
                <div id="ShowTbl" class="table_responsive abc"></div>
                <div id="SaveMsg"></div>
            </div>
        </form>
        <script type="text/javascript">
            $(".chosen").chosen();
        /*  $( ".modal-backdrop fade in" ).remove(); */
        </script>
    </body>
</html>
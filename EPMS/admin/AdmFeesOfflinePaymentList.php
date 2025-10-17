<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];

$m_sel_session = base64_decode($_REQUEST['A']);
$sel_session = $m_sel_session;
$ExmId = base64_decode($_REQUEST['B']);
$sel_faculty = base64_decode($_REQUEST['C']);
$m_sel_course = base64_decode($_REQUEST['D']);
$FeeFormType = base64_decode($_REQUEST['E']);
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
<form method="post" name="AdmFeesOfflinePaymentListForm" id="AdmFeesOfflinePaymentListForm" autocomplete="off" class="form-group" action="">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-11" style="margin-bottom:0px;">
                        <strong>Student Fees Offline Payment List</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="col-md-3 form-group" id="DivFeeFormType">
                    <?
                        SelectCodes($condition,"1","form-control input-sm","FeeFormType",'ajax_combo3("AdmFeesOfflinePaymentListSave.php","#AdmFeesOfflinePaymentListForm", "#DivSession", "", ".body_overlay", "FeeFormType")',"1","Form Type","FormType","");
                    ?>
                    </div>
                    <div class="col-md-3 form-group" id="DivSession">
                    <?
                        select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("AdmFeesOfflinePaymentListSave.php","#AdmFeesOfflinePaymentListForm","#DivExamination","",".body_overlay","Session")',"1");
                    ?>
                    </div>
                    
                    <div class="col-md-3 form-group" id="DivExamination">
                    <? 
                        select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AdmFeesOfflinePaymentListSave.php","#AdmFeesOfflinePaymentListForm","#DivFaculty","",".body_overlay","Examination")',"","1");
                    ?>
                    </div>

                    <div class="col-md-3 form-group" id="DivFaculty">
                    <?
                        select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AdmFeesOfflinePaymentListSave.php","#AdmFeesOfflinePaymentListForm","#DivCourse","",".body_overlay","Faculty")',"","","","1");
                    ?>
                    </div>

                    <div class="col-md-3 form-group" id="DivCourse">
                    <?
                        select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("AdmFeesOfflinePaymentListSave.php","#AdmFeesOfflinePaymentListForm","#ShowList","",".body_overlay","ShowList")',"","","","1");
                    ?>
                    </div>

                    <div class="form-group col-md-3">
                        <label>Search App No /Form No</label>
                        <input type="text" class="form-control input-sm" name="AppNumberSearch" id="AppNumberSearch" />
                    </div>
                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
                            <input class="btn btn-primary btn-sm" type="button" name="BtnSearch" id="BtnSearch" value="Search" onclick='ajax_combo3("AdmFeesOfflinePaymentListSave.php","#AdmFeesOfflinePaymentListForm","#ShowList","",".body_overlay","BtnSearch")' style="width:100%;"/>
                        </div>
                    </div>

                    <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <input type="hidden" name="HiddFeeFormType" id="HiddFeeFormType" value="<?php echo $FeeFormType;?>">
        <div id="ShowList" class="table_responsive abc"></div>
        <div id="ShowPaidStudList" class="table_responsive abc1"></div>
        <div id="SaveMessage"></div>
        <script>
            ajax_combo3("AdmFeesOfflinePaymentListSave.php","#AdmFeesOfflinePaymentListForm","#ShowList","",".body_overlay","ShowList");
        </script>
    </div>
</form>
</body>
</html>
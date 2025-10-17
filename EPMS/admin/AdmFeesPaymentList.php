<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];

$FeeFormType = base64_decode($_REQUEST['A']);
$m_sel_session = base64_decode($_REQUEST['B']);
$sel_session = $m_sel_session;
$ExmId = base64_decode($_REQUEST['C']);
$sel_college = base64_decode($_REQUEST['D']);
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
<script type="text/javascript">
    function ToPdf()
    {
        document.getElementById("AdmFeesPaymentListForm").target = "_blank";
        document.AdmFeesPaymentListForm.action = "AdmFeesInvoiceListPdf.php";
        document.AdmFeesPaymentListForm.submit();
    }
</script>
</head>
<body>
<form method="post" name="AdmFeesPaymentListForm" id="AdmFeesPaymentListForm" autocomplete="off" class="form-group" action="">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-11" style="margin-bottom:0px;">
                        <strong>Admission Fees Payment List</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                	<div class="col-md-2 form-group" id="DivFeeFormType">
                    <?
                        SelectCodes($condition,"1","form-control input-sm","FeeFormType",'ajax_combo3("AdmFeesPaymentListSave.php","#AdmFeesPaymentListForm", "#DivSession", "", ".body_overlay", "FeeFormType")',"1","Form Type","FormType","");
                    ?>
                    </div>
                    <div class="col-md-2 form-group" id="DivSession">
                    <?
                        select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("AdmFeesPaymentListSave.php","#AdmFeesPaymentListForm","#DivExamination","",".body_overlay","Session")',"1");
                    ?>
                    </div>
                    
                    <div class="col-md-3 form-group" id="DivExamination">
                    <? 
                        select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AdmFeesPaymentListSave.php","#AdmFeesPaymentListForm","#DivCollege","",".body_overlay","Examination")',"","1");
                    ?>
                    </div>
                    <div class="form-group col-md-3 col-sm-12" id="DivCollege">
                    <?
                        /*$condition = " where CfFcId ='$sel_faculty'";*/
                        $Condition=" where CfFcId like '%|$sel_faculty|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CfLevelId='$sel_level')";
                        select_college("1","","","form-control input-sm",$disabled,$condition,"",'ajax_combo3("AdmFeesPaymentListSave.php","#AdmFeesPaymentListForm","#ShowList","",".body_overlay","ShowList");',"",$AllId,$AllLabel,$IncludeCgCode,"","");
                        $Condition="";
                    ?>
                    </div>

                    <div class="form-group col-md-2">
                        <label>Search Invoice / Mandate</label>
                        <input type="text" class="form-control input-sm" name="InvoiceNumberSearch" id="InvoiceNumberSearch" />
                    </div>
                    <div class="form-group col-md-1">
                        <div style="margin-top:22px;">
                            <input class="btn btn-primary btn-sm" type="button" name="BtnSearch" id="BtnSearch" value="Search" onclick='ajax_combo3("AdmFeesPaymentListSave.php","#AdmFeesPaymentListForm","#ShowList","",".body_overlay","BtnSearch")' style="width:100%;"/>
                        </div>
                    </div>

                    <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <div id="ShowList" class="table_responsive abc"></div>
        <div id="SaveMessage"></div> 
        <script>
            ajax_combo3("AdmFeesPaymentListSave.php","#AdmFeesPaymentListForm","#ShowList","",".body_overlay","ShowList");
        </script>
    </div>
</form>
</body>
</html>
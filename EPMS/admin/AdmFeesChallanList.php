<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];

$ChallanType=base64_decode($_REQUEST['A']);
$m_sel_session=base64_decode($_REQUEST['B']);
$sel_session=$m_sel_session;
$ExmId=base64_decode($_REQUEST['C']);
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
        document.getElementById("AdmFeesChallanListForm").target = "_blank";
        document.AdmFeesChallanListForm.action = "AdmFeesMandateListPdf.php";
        document.AdmFeesChallanListForm.submit();
    }
</script>
</head>
<body>
<form method="post" name="AdmFeesChallanListForm" id="AdmFeesChallanListForm" autocomplete="off" class="form-group" action="BarcodeAtndSheetPdf.php">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-11" style="margin-bottom:0px;">
                        <strong>Admission Fees Mandate / Invoice Challan List</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="col-md-3 form-group" id="DivFeeFormType">
                    <?
                        SelectCodes($condition,"1","form-control input-sm","FeeFormType",'ajax_combo3("AdmFeesChallanListSave.php","#AdmFeesChallanListForm", "#DivChallanTyp", "", ".body_overlay", "FeeFormType")',"1","Form Type","FormType","");
                    ?>
                    </div>
                    <div class="col-md-3 form-group" id="DivChallanTyp">
                    <?
                        SelectCodes($condition,"1","form-control input-sm","ChallanType",'ajax_combo3("AdmFeesChallanListSave.php","#AdmFeesChallanListForm","#DivSession","",".body_overlay","ChallanType")',"","Challan Type",'ChallanTyp');
                    ?>
                    </div>
                    <div class="col-md-3 form-group" id="DivSession">
                    <?
                        select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("AdmFeesChallanListSave.php","#AdmFeesChallanListForm","#DivExamination","",".body_overlay","Session")',"1");
                    ?>
                    </div>
                    
                    <div class="col-md-3 form-group" id="DivExamination">
                    <? 
                        select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AdmFeesChallanListSave.php","#AdmFeesChallanListForm","#ShowList","",".body_overlay","ShowList")',"","1");
                    ?>
                    </div>

                    <div class="form-group col-md-3">
                        <label>Search Mandate / Invoice Challan Number</label>
                        <input type="text" class="form-control input-sm" name="ChallanNumberSearch" id="ChallanNumberSearch" />
                    </div>
                    <div class="form-group col-md-1">
                        <input class="btn btn-primary btn-sm" type="button" name="BtnSearch" id="BtnSearch" value="Search" onclick='ajax_combo3("AdmFeesChallanListSave.php","#AdmFeesChallanListForm","#ShowList","",".body_overlay","BtnSearch")' style="width:100%;margin-top: 25px;"/>
                    </div>

                    <div class="col-md-1">
                        <a href="univ_home.php">
                            <input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" />
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div id="GeneratedMandateList" class="table_responsive abc"></div>
        <div id="ShowList" class="table_responsive abc2"></div>
        <div id="SaveMessage"></div> 
        <input type="hidden" name="mode" id="mode" value="Add" />
        <input type="hidden" name="HidAdmFeesMandatId" id="HidAdmFeesMandatId" />
        <script>
            ajax_combo3("AdmFeesChallanListSave.php","#AdmFeesChallanListForm","#ShowList","",".body_overlay","ShowList");
        </script>
    </div>
</form>
<script type="text/javascript">
    function EditGenMandate(AdmFeesMandateId)
    {
        ajax_combo3('AdmFeesChallanListSave.php','#AdmFeesChallanListForm','#ShowList','','.body_overlay','EditGenMandate',AdmFeesMandateId);
    }

    $(".chosen").chosen();
</script>
</body>
</html>
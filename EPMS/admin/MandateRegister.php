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
<script type="text/javascript">
    function ToPdf()
    {
        document.getElementById("MandateRegiForm").target = "_blank";
        document.MandateRegiForm.action = "MandateRegisterRpt.php?A=PDF";
        document.MandateRegiForm.submit();
    }
    function ToExcel()
    {
        document.getElementById("MandateRegiForm").target = "_blank";
        document.MandateRegiForm.action = "MandateRegisterRpt.php";
        document.MandateRegiForm.submit();
    }
</script>
</head>
<body>
<form method="post" name="MandateRegiForm" id="MandateRegiForm" autocomplete="off" class="form-group" action="">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="col-md-10" style="margin-left:0px; padding-top:1px;">
                        <b>Admission Fees Mandate Register</b>
                    </div>
                    <div class="form-group col-md-2" style="text-align:right; margin-bottom:0px;">
                        <button name="EntPdf" id="EntPdf" title="PDF"  onclick='ToPdf();' style="background-color: #ececec; border: #ededed;">
                            <i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size: 18px;"></i> PDF
                        </button>
                        <button name="EntExcl" id="EntExcl" title="Excel"  onclick='ToExcel();' style="background-color: #ececec; border: #ededed;">
                            <i class="fa fa-file-excel-o" aria-hidden="true" style="color:#1e3561;font-size: 18px;"></i> Excel
                        </button>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="col-md-3 form-group" id="DivFeeFormType">
                    <?
                        SelectCodes($condition,"1","form-control input-sm","FeeFormType",'ajax_combo3("MandateRegisterSave.php","#MandateRegiForm", "#DivSession", "", ".body_overlay", "FeeFormType")',"1","Form Type","FormType","");
                    ?>
                    </div>
                    <div class="col-md-3 form-group" id="DivSession">
                    <?
                        select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("MandateRegisterSave.php","#MandateRegiForm","#DivExamination","",".body_overlay","Session")',"1");
                    ?>
                    </div>
                    
                    <div class="col-md-3 form-group" id="DivExamination">
                    <? 
                        select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("MandateRegisterSave.php","#MandateRegiForm","#ShowList","",".body_overlay","ShowList")',"","1");
                    ?>
                    </div>

                    <? if($_SESSION['CgId']==''){?>
                        <div class="form-group col-md-3 col-sm-12">
                            <label>College</label><span style="color:red"> *</span>
                            <div id="DivCollege">
                            <?
                                /*$condition = " where CfFcId ='$sel_faculty'";*/
                                $Condition=" where CfFcId like '%|$sel_faculty|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CfLevelId='$sel_level')";
                                select_college("1","","","form-control input-sm",$disabled,$condition,"",'ajax_combo3("MandateRegisterSave.php","#MandateRegiForm","#ShowList","",".body_overlay","ShowList");',$compl,$AllId,$AllLabel,$IncludeCgCode,"","1");
                                $Condition="";
                            ?>
                            </div>
                        </div>
                    <?}?>

                    <div class="form-group col-md-3 col-sm-12">
                        <label>From Date</label><span style="color:red"> *</span>
                        <input class="form-control input-sm"  type="date" name="FromDate" id="FromDate" />
                    </div>

                    <div class="form-group col-md-3 col-sm-12">
                        <label>To Date</label><span style="color:red"> *</span>
                        <input class="form-control input-sm"  type="date" name="ToDate" id="ToDate"/>
                    </div>

                    <div class="form-group col-md-1">
                        <div style="margin-top:22px;">
                            <input class="btn btn-primary btn-sm" type="button" name="BtnGo" id="BtnGo" value="View" onclick='ajax_combo3("MandateRegisterSave.php","#MandateRegiForm","#ShowList","",".body_overlay","BtnGo")' style="width:100%;background:none;background-color:#1e3561!important;"/>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-2">
                        <label>Search Mandate</label>
                        <input type="text" class="form-control input-sm" name="MandateNumberSearch" id="MandateNumberSearch" />
                    </div>
                    <div class="form-group col-md-1">
                        <div style="margin-top:22px;">
                            <input class="btn btn-primary btn-sm" type="button" name="BtnSearch" id="BtnSearch" value="Search" onclick='ajax_combo3("MandateRegisterSave.php","#MandateRegiForm","#ShowList","",".body_overlay","BtnSearch")' style="width:100%;background:none;background-color:#1e3561!important;"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="GeneratedMandateList" class="table_responsive abc"></div>
        <div id="ShowList" class="table_responsive abc2"></div>
        <div id="SaveMessage"></div> 
        <input type="hidden" name="mode" id="mode" value="Add" />
        <input type="hidden" name="HidAdmFeesMandatId" id="HidAdmFeesMandatId" />
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
<script>
    $(".abc").hide();
    $("#Entpdf").prop("disabled", true);
    $("#EntExcl").prop("disabled", true);
</script>
</body>
</html>
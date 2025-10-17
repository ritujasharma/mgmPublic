<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$sel_college=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style type="text/css">
    table tr tr {
    background-color:red;
    }
    table tr th {
    font-size:10px!important;
    padding:3px !important;
    padding-left:05px !important;
    background: #ccc!important;
    color: #000!important;
    }
    table tbody td {
    font-size:12px;
    padding:2px !important;
    padding-left:05px !important;
    vertical-align: middle!important;
    }
    .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
    .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
    #pagination{margin-top: 20px!important;}
</style>
<script type="text/javascript">
	function ToPdf()
    {
        document.getElementById("DayWiseFincForm").target = "_blank";
        document.DayWiseFincForm.action = "DayWiseFinanceRpt.php?A=PDF";
    }
    function ToExcel()
    {
        document.getElementById("DayWiseFincForm").target = "_blank";
        document.DayWiseFincForm.action = "DayWiseFinanceRpt.php?A=EXCEL";
    }
</script>
</head>
<body>
<form method="post" name="DayWiseFincForm" id="DayWiseFincForm" autocomplete="off" class="form-group" action="">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="col-md-10" style="margin-left:0px; padding-top:1px;">
                    	<b>DayWise Finance Report</b>
                    </div>
					<div class="form-group col-md-2" style="text-align:right; margin-bottom:0px;">
						<button name="EntPdf" id="EntPdf" title="PDF"  onclick='ToPdf();' style="background-color: #ececec; border: #ededed;">
			                <i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size: 18px; "></i> PDF
			            </button>
						<button name="EntExcl" id="EntExcl" title="Excel"  onclick='ToExcel();' style="background-color: #ececec; border: #ededed;">
			                <i class="fa fa-file-excel-o" aria-hidden="true" style="color:#1e3561;font-size: 18px; "></i> 
                            Excel
			            </button>
					</div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="col-md-3 form-group" id="DivFeeFormType">
                    <?
                        //$Codecondition =" UNION ALL select * from codes where CdType='ADM_TYPE'";
                        SelectCodes($Codecondition,"1","form-control input-sm","FeeFormType",'ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm", "#DivSession", "", ".body_overlay", "FeeFormType")',"1","Form Type","FormType","");
                        $Codecondition="";
                    ?>
                    </div>
                    <div class="col-md-3 form-group" id="DivSession">
                    <?
                        select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#DivExamination","",".body_overlay","Session")',"1");
                    ?>
                    </div>
                    
                    <div class="col-md-3 form-group" id="DivExamination">
                    <? 
                        /*select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#ShowList","",".body_overlay","ShowList")',"","1");*/
                        select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#DivFaculty","",".body_overlay","Examination")',"","1");
                    ?>
                    </div>

                    <div class="col-md-3 form-group" id="DivFaculty">
                    <?
                        select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#DivCourse","",".body_overlay","Faculty")',"","","","1");
                    ?>
                    </div>

                    <div class="col-md-3 form-group" id="DivCourse">
                    <?
                        select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#DivBranch","",".body_overlay","Course")',"","","","1");
                    ?>
                    </div>

                    <div class="col-md-3 form-group" id="DivBranch">
                    <?
                        select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#DivExam","",".body_overlay","Branch")',"","1");
                    ?>
                    </div>

                    <div class="col-md-3 form-group" id="DivExam">
                    <?
                        select_exam("1","","","form-control input-sm","","",'ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#SaveMessage","",".body_overlay","Exam")',"","","","1");
                    ?>
                    </div>

                    <?if($_SESSION['CgId']==''){?>
                    <div class="form-group col-md-3 col-sm-12">
                        <label>College</label><span style="color:red"> *</span>
                        <div id="DivCollege">
                        <?  
                            ///if($_SESSION['CgId']!=''){$ColgDisabled="disabled";}
                            /*$condition = " where CfFcId ='$sel_faculty'";*/
                            $Condition=" where CfFcId like '%|$sel_faculty|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CfLevelId='$sel_level')";
                            select_college("1","","","form-control input-sm",$ColgDisabled,$condition,"",'ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm", "#ShowList", "", ".body_overlay", "ShowList")',$compl,$AllId,$AllLabel,$IncludeCgCode,"","1");
                            $Condition="";
                        ?>
                        </div>
                    </div>
                    <?}?>

                    <!-- <div class="col-md-3 form-group" id="DivPayStatusType">
                    <?
                        ///SelectCodes($condition,"1","form-control input-sm","PayStatusType",'ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm", "#ShowList", "", ".body_overlay", "ShowList")',"1","Payment Status","PAY_STATUS","");
                    ?>
                    </div> -->

                    <!-- <div class="form-group col-md-3 col-sm-12">
                        <label>As On Date</label><span style="color:red"> *</span>
                        <input class="form-control input-sm"  type="date" name="FromDate" id="FromDate" />
                    </div> -->
                    <div class="form-group col-md-3 col-sm-12">
                        <label>From Date</label>
                        <input class="form-control input-sm"  type="date" name="FromDate" id="FromDate" onchange='ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#ShowList","",".body_overlay","FromDate")' />
                    </div>
                    <div class="form-group col-md-3 col-sm-12">
                        <label>To Date</label>
                        <input class="form-control input-sm"  type="date" name="ToDate" id="ToDate" onfocusout='ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#ShowList","",".body_overlay","ToDate")' />
                    </div>

                    <!-- <div class="form-group col-md-3 col-sm-12">
                        <label>To Date</label><span style="color:red"> *</span>
                        <input class="form-control input-sm"  type="date" name="ToDate" id="ToDate"/>
                    </div> -->
                    <div class="form-group col-md-1">
                        <div style="margin-top:22px;">
                            <input class="btn btn-primary btn-sm" type="button" name="BtnGo" id="BtnGo" value="View" onclick='ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#ShowList","",".body_overlay","BtnGo")' style="width:100%;background:none;background-color:#1e3561!important;"/>
                        </div>
                    </div>
                    
                    <div class="col-md-1">
                     	<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-3">
                        <label>Search Student By Transaction No.</label>
                        <input type="text" class="form-control input-sm" name="TxtSearch" id="TxtSearch" />
                    </div>
                    <div class="form-group col-md-1">
                        <div style="margin-top:22px;">
                            <input class="btn btn-primary btn-sm" type="button" name="BtnSearch" id="BtnSearch" value="Search" onclick='ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#ShowList","",".body_overlay","BtnSearch")' style="width:100%;background:none;background-color:#1e3561!important;"/>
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

    function getresult(Url,FormId,ResponseId,LoaderClass)
    {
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
<script>
    $(".abc").hide();
    $("#Entpdf").prop("disabled", true);
    $("#EntExcl").prop("disabled", true);
</script>
</body>
</html>
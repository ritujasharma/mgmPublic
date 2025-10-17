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
$sel_faculty = base64_decode($_REQUEST['D']);
$m_sel_course = base64_decode($_REQUEST['E']);
$sel_branch = base64_decode($_REQUEST['F']);
$EmId = base64_decode($_REQUEST['G']);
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
<form method="post" name="AdmFeesOnlineStudListForm" id="AdmFeesOnlineStudListForm" autocomplete="off" class="form-group" action="">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-11" style="margin-bottom:0px;">
                        <strong>Create Invoice For University Payment</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="col-md-3 form-group" id="DivFeeFormType">
                    <?
                        SelectCodes($condition,"1","form-control input-sm","FeeFormType",'ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm", "#DivSession", "", ".body_overlay", "FeeFormType")',"1","Form Type","FormType","");
                    ?>
                    </div>
                    <div class="col-md-3 form-group" id="DivSession">
                    <?
                        select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#DivExamination","",".body_overlay","Session")',"1");
                    ?>
                    </div>
                    
                    <div class="col-md-3 form-group" id="DivExamination">
                    <? 
                        select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#DivFaculty","",".body_overlay","Examination")',"","1");
                    ?>
                    </div>
                    <div class="col-md-3 form-group" id="DivFaculty">
                    <?
                        select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#DivCourse","",".body_overlay","Faculty")',"","","","1");
                    ?>
                    </div>

                    <div class="col-md-3 form-group" id="DivCourse">
                    <?
                        select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#DivBranch","",".body_overlay","Course")',"","","","1");
                    ?>
                    </div>

                    <div class="col-md-3 form-group" id="DivBranch">
                    <?
                        select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#DivExam","",".body_overlay","Branch")',"","1");
                    ?>
                    </div>

                    <div class="col-md-3 form-group" id="DivExam">
                    <?
                        select_exam("1","","","form-control input-sm","","",'ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#SaveMessage","",".body_overlay","Exam")',"","","","1");
                    ?>
                    </div>

                    <? if($_SESSION['CgId']==''){?>
                        <div class="form-group col-md-3 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput">College</label><span style="color:red"> *</span>
                            <div id="DivCollege">
                            <?
                                /*$condition = " where CfFcId ='$sel_faculty'";*/
                                $Condition=" where CfFcId like '%|$sel_faculty|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CfLevelId='$sel_level')";
                                select_college("1","","","form-control input-sm",$disabled,$condition,"",'ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#ShowList","",".body_overlay","ShowList");',$compl,$AllId,$AllLabel,$IncludeCgCode,"","1");
                                $Condition="";
                            ?>
                            </div>
                        </div>
                    <?}?>

                    <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <div id="GeneratedInvoiceList" class="table_responsive abc2"></div>
        <div id="ShowList" class="table_responsive abc"></div>
        <div id="SaveMessage"></div> 
        <input type="hidden" name="mode" id="mode" value="Add" />
        <input type="hidden" name="HidAdmFeesInvMId" id="HidAdmFeesInvMId" />
        <script>
            ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#ShowList","",".body_overlay","ShowList");
        </script>
    </div>
</form>
<script type="text/javascript">
    function EditGenInvoice(AdmFeesInvMId)
    {
        ajax_combo3('AdmFeesOnlineStudListSave.php','#AdmFeesOnlineStudListForm','#ShowList','','.body_overlay','EditGenInvoice',AdmFeesInvMId);
    }

    $(".chosen").chosen();
</script>
</body>
</html>
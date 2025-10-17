<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>

<!DOCTYPE html>
<html>
<head>
<!-- <script src="../js/jquery.min.js"></script> -->
<script src="../js/ajax_js.js"></script>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<script type="text/javascript">
function ToPdf()
{
    document.getElementById("ReturnPcklistFrm").target = "_blank";
    document.ReturnPcklistFrm.action = "PackingListReturnPdf.php";
    document.ReturnPcklistFrm.submit();
}
</script>
<style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
.BunddleInput {
    width: 85px!important;
    height: 20px!important;
}
.BunddleSzInput{
    width: 50px!important;
    height: 20px!important;
    border:0px;
}
</style>
<script type="text/javascript">
function CalBuffVal(StudentCount,BffStuCountId,Bffval)
{
    if (StudentCount!= 0)
    {
        var Extcnt = Math.round((Bffval/100)*StudentCount);
        var Actcnt =  parseInt(StudentCount) +  parseInt(Extcnt);
        document.getElementById(BffStuCountId).value = Actcnt;
    }
}
</script>
</head>
<body>
<form name="ReturnPcklistFrm" id="ReturnPcklistFrm" method="POST" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
    <div class="panel panel-default">
        <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
            <strong>Question Paper / Answersheet Return Packing List</strong>
            <button name="Entpdf" id="Entpdf" title="PDF"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;">
                <i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px; float: right;"></i>
            </button>
        </div>
        <div class="panel-body" style="background-color:#EEEEEE;">
            <div class="row">
                <div class="col-md-3 form-group" id="DivSession">
                <?
                    select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("PackingListReturnSave.php","#ReturnPcklistFrm","#DivExamination","",".body_overlay","Session")',"1");
                ?>
                </div>
                
                <div class="col-md-3 form-group" id="DivExamination">
                <? 
                    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("PackingListReturnSave.php","#ReturnPcklistFrm","#DivCenter","",".body_overlay","Examination")',"","1");
                ?>
                </div>
                
                <div class="col-md-3 form-group" id="DivCenter">
                <?
                    select_center("1","1","","form-control input-sm",""," where CgId IN(select CgId from ". TABLE_ASSIGN_COLLEGE ." where ExmId='$ExmId')",'ajax_combo3("PackingListReturnSave.php","#ReturnPcklistFrm","#DivExamDate","",".body_overlay","Center")',"1");
                ?>
                </div>

                <div class="col-md-3 form-group" id="DivExamDate">
                <?
                    if (EXM_TIME_TBL_MODE=='Traditional') 
                    {
                        select_ExamTimeDate("1","1","","form-control input-sm","","","",'ajax_combo3("PackingListReturnSave.php","#ReturnPcklistFrm","#SaveMsg","",".body_overlay","ExamDate")',"","");
                    }
                    else
                    {
                        select_ExamDate("1","1","","form-control input-sm","","","",'ajax_combo3("PackingListReturnSave.php","#ReturnPcklistFrm","#SaveMsg","",".body_overlay","ExamDate")');
                    }
                ?>
                </div>

                <div class="col-md-2 form-group">
                <?
                    /*if (COLLEGE_MASTER_MODE=='HELATH_SCIENCE') 
                    {
                        $condition  =" and CdId='1'";
                    }*/
                    $condition  =" and CdId='2'";
                    SelectCodes($condition,"1","form-control input-sm","QpAnsMType",'ajax_combo3("PackingListReturnSave.php","#ReturnPcklistFrm", "#SaveMsg", "", ".body_overlay", "PackageType")',"1","Package Type ","PACK_TYP","");
                ?>
                </div>

                <div class="col-md-1 form-group">
                    <label>Buffer</label><span style="color:red"> *</span>
                    <input type="text" id="QpAnsMBuffer" name="QpAnsMBuffer" value="<?echo $QpAnsMBuffer;?>" class="form-control input-sm" readonly>
                </div>

                <div class="col-md-2 form-group">
                    <label>Transport Incharge Name</label><span style="color:red"> *</span>
                    <input type="text" id="QpAnsMTransport" name="QpAnsMTransport" value="<?echo $QpAnsMTransport;?>" class="form-control input-sm"  readonly>
                </div>

                <div class="col-md-2 form-group">
                    <label>Vehical No</label><span style="color:red"> *</span>
                    <input type="text" id="QpAnsMVehNo" name="QpAnsMVehNo" value="<?echo $QpAnsMVehNo;?>" class="form-control input-sm"  readonly>
                </div>

                <div class="col-md-2 form-group">
                    <label>Vehical Type</label><span style="color:red"> *</span>
                    <input type="text" id="QpAnsMVehType" name="QpAnsMVehType" value="<?echo $QpAnsMVehType;?>" class="form-control input-sm"  readonly>
                </div>

                <div class="col-md-3 form-group">
                    <label>Remark</label><span style="color:red"> *</span>
                    <input type="text" id="QpAnsMRmk" name="QpAnsMRmk" value="<?echo $QpAnsMRmk;?>" class="form-control input-sm"  readonly>
                </div>
                <div class="col-md-3 form-group">
                    <label>Challan Date</label><span style="color:red"> *</span>
                    <input type="date" class="form-control input-sm" id="QpAnsMChallDt" name="QpAnsMChallDt"  readonly/>
                </div>
                <!-- <div class="col-md-3 form-group">
                    <label>Challan No</label><span style="color:red"> *</span>
                    <input type="text" id="QpAnsMChallNo" name="QpAnsMChallNo" value="<?//echo $QpAnsMChallNo;?>" class="form-control input-sm" >
                </div> -->
                <div class="col-md-1">
                    <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("PackingListReturnSave.php","#ReturnPcklistFrm","#SaveMsg","",".body_overlay","Save");'>
                 </div>

                 <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="ShowList" class="table-responsive abc"></div>
<div id="SaveMsg"></div>
<input type="hidden" name="QpAnsMId" id="QpAnsMId" />
<script>$("#Entpdf").prop("disabled", true);</script>
</form>
</body>
</html>
<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
if($sel_session!="" and $sel_faculty!="" and $EntId!="") 
{
    $disabled1="";  
    $EntId=$_REQUEST['EntId']; 
    $sel_faculty=$_REQUEST['sel_faculty'];
    $sel_session=$_REQUEST['sel_session'];
    $href="EntranceExamPdf.php?sel_session=$sel_session&sel_faculty=$sel_faculty&EntId=$EntId";
    //$target="_blank";
}
?>
<html>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<head>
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
         document.getElementById("CetStudMarkList").target = "_blank";
        document.CetStudMarkList.action = "CetStudMarkListPdf.php";
        document.CetStudMarkList.submit();
    }
</script>
</head>
<body>
<form method="post" name="CetStudMarkList" id="CetStudMarkList" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>CET Exam Marks Report</strong>
            <button name="Entpdf" id="Entpdf" title="PDF" onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;" disabled><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 18px; font-size: 20px; float: right;"></i></button>
        </div>
		<div class="panel-body" style="background-color:#eeeeee;">
        <div class="row">
                <div class="form-group col-md-2" id="td_session">
                    <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("CetStudMarkListSave.php","#CetStudMarkList","#td_faculty","",".body_overlay","td_faculty")'); ?>
                </div>
                <div class="form-group col-md-2" id="td_faculty">
                    <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("CetStudMarkListSave.php","#CetStudMarkList","#td_CetType","",".body_overlay","td_CetType")'); ?>
                </div>
                <div class="form-group col-md-2" id="td_CetType">
                    <? SelectCetType(" FacId='$sel_faculty'","1","form-control input-sm","EntId",'ajax_combo3("CetStudMarkListSave.php","#CetStudMarkList","#td_District","",".body_overlay","td_District")',$compl,"CET Type"); ?>
                </div>
                <div class="form-group col-md-2" id="td_District">
                    <? select_district("1",$required,$size,"form-control input-sm chosen",$disabled,"1",'ajax_combo3("CetStudMarkListSave.php","#CetStudMarkList","#td_college","",".body_overlay","td_college")',"1","District","","27","District"); ?>
                </div>
                <div class="form-group col-md-3" id="td_College">
                    <? select_college("1","","","form-control input-sm chosen",$disabled,$condition,"",'ajax_combo3("CetStudMarkListSave.php","#CetStudMarkList","#ShowStudList","",".body_overlay","ShowStudList")'); ?>
                </div>
                <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                </div>
            </div>
		</div>
	</div>
</div>
<div class="col-md-12" id="ShowStudList">
</div>

<div class="col-md-12" id="SaveMessage">
</div>
</form>
</body>
</html>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
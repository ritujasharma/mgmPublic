<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>
<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
function ToPrint()
{
    document.getElementById("ConsStuFrm").target = "_blank";
    document.ConsStuFrm.action = "ConsolidateStudListPdf.php";
    document.ConsStuFrm.submit();
}

</script>
</head>
<body>
<form method="post" name="ConsStuFrm" id="ConsStuFrm" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Consolidated Student List</strong></div>
                <div class="panel-body" style="background-color:#eeeeee;">
                    <div class="row">
                        <div class="col-md-2 form-group" id="td_session">
                            <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("ConsolidateStudListSave.php","#ConsStuFrm","#ShowList","",".body_overlay","ShowReport")'); ?>
                        </div>
                        <div class="col-md-2" id="Show_list" style="display:none; margin-top:25px;" >
                            <button class="btn btn-primary btn-sm" name="Print" id="Print" onclick="ToPrint();">Print</button>
                        </div>
                    </div>
                </div>
            </div>
        <div id="ShowList"></div>
    </div>
</form>
</body>
</html>
<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
if($_SESSION['CgId']!='')
{
    echo "<center><h3><font color='red'>This Module Is For University Login Only...!</font></h3></center>";
    exit();
}
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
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
<form method="post" name="SwapAnswerSheets" id="SwapAnswerSheets" autocomplete="off" class="form-group" action="SwapAnswerSheet.php" target="_blank">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-5" style="margin-bottom:0px;"><strong>Swap Answersheets</strong></div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("SwapAnswerSheetSave.php","#SwapAnswerSheets","#TdExmName","",".body_overlay","Session");','1'); ?>
                    </div>
                    <div class="form-group col-md-3" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("SwapAnswerSheetSave.php","#SwapAnswerSheets","#TdFaculty","",".body_overlay","ExamName")','','1'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdExmName">
                        <lable><strong>Seat No. 1 <font color='red'>*</font></strong></lable>
                        <input type="text" name="SwapSeatNo1" id="SwapSeatNo1" value="" class="form-control input-sm" style="margin-top:3px;">
                    </div>
                    <div class="form-group col-md-2" id="TdExmName">
                        <lable><strong>Seat No. 2 <font color='red'>*</font></strong></lable>
                        <input type="text" name="SwapSeatNo2" id="SwapSeatNo2" value="" class="form-control input-sm" style="margin-top:3px;">
                    </div>
                    <div class="form-group col-md-1" id="SaveBtn" style="margin-top:22px;">
                        <input class="btn btn-primary btn-sm" type="button" name="btn_search" id="btn_search" value="Search" onclick='ajax_combo3("SwapAnswerSheetSave.php","#SwapAnswerSheets","#ShowData","",".body_overlay","SearchAns")' style="width:100%;"/>
                    </div>
                    <div class="form-group col-md-1" id="SaveBtn" style="margin-top:22px;">
                        <input class="btn btn-primary btn-sm" type="button" name="btn_swap" id="btn_swap" value="Swap" onclick='ajax_combo3("SwapAnswerSheetSave.php","#SwapAnswerSheets","#SaveMsg","",".body_overlay","SwapAns")' style="width:100%;"/>
                    </div>
                    <div class="form-group col-md-1" style="margin-top:22px;">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="ShowData">
    </div>
    <div id="SaveMsg">
    </div>
</form>
</body>
</html>
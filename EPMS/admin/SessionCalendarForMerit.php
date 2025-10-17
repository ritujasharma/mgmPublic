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
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="SessionCalendarForMerit" id="SessionCalendarForMerit" method="post" autocomplete="off">
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Session Calendar For Merit Based Admission</strong></div>
            <div class="panel-body" style="background-color:#eeeeee; font-size:12px !important;">
                <div class="row">
                    <div class="col-md-2 form-group" id="td_session">
                        <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("SessionCalendarForMeritSave.php","#SessionCalendarForMerit","#td_faculty","",".body_overlay","cts_session")'); ?>
                    </div>
                    <div class="form-group col-md-2" id="td_faculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("SessionCalendarForMeritSave.php","#SessionCalendarForMerit","#ShowTbl","",".body_overlay","ShowTbl")'); ?>
                    </div>
                    <div class="col-md-1">
                        <div style="padding-top:22px;">
                            <input type="button" name="BtnSave" id="BtnSave" value="Save" class="btn btn-primary btn-sm" onclick='ajax_combo3("SessionCalendarForMeritSave.php","#SessionCalendarForMerit","#ShowTbl","",".body_overlay","SaveCalender")' style="width:100%;" />
                        </div>
                    </div>
                     <div class="col-md-1">
                         <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                     </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid" id="ShowTbl">
    </div>
</form>
</body>
</html>
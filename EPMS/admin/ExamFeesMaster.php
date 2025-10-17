<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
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
</head>
<body>
<form method="post" name="ExamFeesMaster" id="ExamFeesMaster" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Examination Fees Master</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
            <div class="row">
                <div class="form-group col-md-2" id="td_examlvl">
                    <? select_exmfeelvl($condition,'1',$required,$size,"form-control input-sm",$disabled,'ExmFeeLvl','ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#SaveFees","",".body_overlay","cts_fee_lvl")',$compl); ?>
                </div>
                <div class="col-md-2 form-group" id="td_session">
                    <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#td_esession","",".body_overlay","cts_session")'); ?>
                </div>
                <div class="col-md-2 form-group" id="td_esession">
                    <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#td_faculty","",".body_overlay","cts_esession")'); ?>
                </div>
                <div class="form-group col-md-2" id="td_faculty">
                    <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#td_course","",".body_overlay","cts_faculty")'); ?>
                </div>
                <div class="form-group col-md-2" id="td_course">
                    <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#td_branch","",".body_overlay","cts_course")'); ?>
                </div>
                <div class="form-group col-md-2" id="td_branch">
                    <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#td_exam","",".body_overlay","cts_branch")'); ?>
                </div>
                <div class="form-group col-md-2" id="td_exam">
                    <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#FeesDiv","",".body_overlay","ExamType")'); ?>
                </div>
                <div class="form-group col-md-1" id="SaveBtn">
                    <div style="margin-top:25px;">
                        <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save Fees" formtarget="_blank" onclick='ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#SaveFees","",".body_overlay","SaveFees")' style="width:100%;"/>
                    </div>
                </div>
                 <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                </div>
            </div>
		</div>
	</div>
</div>
<div class="col-md-12" id="ExamFeesMasterHeads">
</div>
<div class="col-md-12" id="ExamFeesMasterLumpSum">
</div>
<div class="col-md-12" id="ExamFeesMasterSubLev">
</div>
<div class="col-md-12" id="SaveFees">
</div>
</form>
</body>
</html>
<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$uniq_id=$_SESSION['uniq_id'];

$ElgId=base64_decode($_REQUEST['A']);
$WrkFlwElgStud=GetWrkFlwElgStud($ElgId, "1");
foreach($WrkFlwElgStud as $Index => $Value)
{
    $SnNo=$Value['SnNo'];
    $ExmId=$Value['ExmId'];
    $EmId=$Value['EmId'];
    $CgId=$Value['CgId'];
    $RgNo=$Value['RgNo'];
}

$SnName=GetSnName($SnNo);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$CfCoId=GetCfCoId($EmId);
$CfBrId=GetCfBrId($EmId);
$CoName=GetMasterName('Courses',$CfCoId);
$BrName=GetMasterName('branch',$CfBrId);

//To Check If Student Have Already Filled Admission Form Or Not...
$AfId='';
$SqlAfId="select AfId, AdmTitleEsId, AdmEsId, AdmEsOpCode, EfApprovStat from CtAdmsnForm where EmId='$EmId' and RgNo='$RgNo' limit 1";
$ResAfId=fexecute($SqlAfId);
$GetAfId=farray_fetch($ResAfId);
$ChkAdmForm=$GetAfId['AfId'];
$AdmTitleEsId=$GetAfId['AdmTitleEsId'];
$AdmEsId=$GetAfId['AdmEsId'];
$AdmEsOpCode=$GetAfId['AdmEsOpCode'];
$EfApprovStat=$GetAfId['EfApprovStat'];

if(SESSION_CALENDAR=="True" and $ChkAdmForm=='')
{
	DataEntryStat($ExmId, $EmId, "1", $CurrentDate, $ExtraParam, "0", "Admission Form Filling Date Is Closed...!");
}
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
<form method="post" name="AdmForm" id="AdmForm" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Admission Form</strong></div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <label>Academic Year</label>
                        <input type="text" class="form-control input-sm" value="<?echo $SnName;?>" readonly/>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Name Of Examination</label>
                        <input type="text" class="form-control input-sm" value="<?echo $ExmName;?>" readonly/>
                    </div>
                    <div class="form-group col-md-3">
                        <label><?php echo $CourseCaption; ?></label>
                        <input type="text" class="form-control input-sm" value="<?echo $CoName;?>" readonly/>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Branch</label>
                        <input type="text" class="form-control input-sm" value="<?echo $BrName;?>" readonly/>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Exam</label>
                        <input type="text" class="form-control input-sm" value="<?echo $EmName;?>" readonly/>
                    </div>
                </div>
            </div>
        </div>


        <legend>List Of Subjects</legend>
        <div class="table_responsive" id="AdmSubList">
            <? require("AdmFormViewTbl.php"); ?>
        </div>

        <div class="row">
            <div class="form-group col-md-1" id="SaveBtn">
                <div style="margin-top:25px;">  
                    <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("AdmFormViewSave.php","#AdmForm","#SaveMsg","",".body_overlay","SaveAdmForm")' style="width:100%;"/>
                </div>
            </div>
            <div class="form-group col-md-1">
                <div style="margin-top:25px;">
                    <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('AdmFormList.php');">Back</button>
                </div>
            </div>
        </div>

        <div id="SaveMsg"></div>
    </div>

    <input type="hidden" name="ElgId" id="ElgId" value="<?echo $ElgId;?>" />
    <input type="hidden" name="RgNo" id="RgNo" value="<?echo $RgNo;?>" />
</form>
</body>
</html>
<?php
$MatchVal="|".$ExmId."=>1|";
if(strpos($EfApprovStat, $MatchVal) !== false){
    ?><script>$("#btn_save").hide();</script><?php
}
elseif($ChkAdmForm!='' and PARAM_CONFIG_MODE=='BATU'){
    ?><script>$("#btn_save").show();</script><?php
}
elseif($ChkAdmForm!=''){
    ?><script>$("#btn_save").hide();</script><?php
}
?>
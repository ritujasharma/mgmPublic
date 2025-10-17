<?
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$UniqId=$_SESSION['uniq_id'];

$StuId = base64_decode($_REQUEST['A']);
$RgNo = base64_decode($_REQUEST['B']);
$EmId = base64_decode($_REQUEST['C']);
$CoId = base64_decode($_REQUEST['D']);
$sel_branch = base64_decode($_REQUEST['E']);
$FormNo = GetFormNo($RgNo,$CoId);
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
<link rel="stylesheet" href="../css/styles.css">
<link rel="stylesheet" href="../css/multiselect.css">
<script src="../js/choosen.js"></script>
<script src="../js/multiselect.js"></script>
</head>
<body>
    <form method="post" name="AtKtReqSubForm" id="AtKtReqSubForm" enctype="multipart/form-data" autocomplete="off">
        <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                    <div class="row">
                        <div class="form-group col-md-12" style="margin-bottom:0px;">
                            <strong>Apply For ATKT Request</strong>
                        </div>
                    </div>
                </div>
                <div class="panel-body" style="background-color:#eeeeee;">
                    <div class="row">
                        <?php
                        ///$GetSql = "select * from CtAdmsnForm where RgNo ='$RgNo'  and EmId='$EmId' and PassFailStat='0'";
                        $GetSql = "SELECT * from ExamForms where EfRgId ='$RgNo'  and EfEmId='$EmId' and EfFormNo='$FormNo'";
                        $ResSql = fexecute($GetSql);
                        $RowSql = farray_fetch($ResSql);
                        extract($RowSql);
                        $ArrExmAprEsId = array_filter(explode("|",$EfAprEsId));
                        $ArrExmPasEsId = array_filter(explode("|",$EfPasEsId));
                        
                        if (count($ArrExmPasEsId)!="0") 
                        {
                            $ArrExmFailEsId = array_diff($ArrExmAprEsId,$ArrExmPasEsId);
                        }
                       
                        
    
                        ///$ArrExmEsId = array_filter(explode("|",$ExmEsId));
                        /* foreach ($ArrExmEsId as $key => $SingleExmEsId) 
                        {
                            echo $SingleExmEsName = get_val("select EsName from `ExamSub` WHERE `EsId` = '$SingleExmEsId' and EntryStat='1' limit 1","EsName");
                        }*/
                        ?>
                        <div class="col-md-3">
                            <?
                            $condition = " and EsId IN ( '" . implode($ArrExmFailEsId, "', '") . "' )";
                            select_subject("","1",$size,"form-control input-sm","",$condition,"","1");
                            ?> 
                        </div>
                        <div class="col-md-3">
                            <label id="AtKtReqReasonLbl">Request</label><span style="color:red"> *</span>
                            <input type="text" class="form-control input-sm" name="AtKtReqReason" id="AtKtReqReason" />
                        </div>
                        <div class="form-group col-md-1">
                            <div style="margin-top:25px;">
                                <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("ApplyAtKtReqSubSave.php","#AtKtReqSubForm","#SaveMsg","",".body_overlay","SaveAtKtReqSub")' style="width:100%;"/>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <a href="ApplyAtKtReq.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="SaveMsg"></div>
        <input type="hidden" name="RgNo" id="RgNo"  value="<?echo $RgNo;?>"/>
        <input type="hidden" name="StuId" id="StuId"  value="<?echo $StuId;?>"/>
        <input type="hidden" name="SnNo" id="SnNo"  value="<?echo $SnNo;?>"/>
        <input type="hidden" name="ExmId" id="ExmId"  value="<?echo $ExmId;?>"/>
        <input type="hidden" name="EmId" id="EmId"  value="<?echo $EmId;?>"/>
        <input type="hidden" name="FormNo" id="FormNo"  value="<?echo $FormNo;?>"/>
        <div id="AtKtReqList">
            <script>
                ajax_combo3("ApplyAtKtReqSubSave.php","#AtKtReqSubForm","#AtKtReqList","",".body_overlay","ShowAtKtReqList");
            </script>
        </div>
    </form>
    <script type="text/javascript">
    $(function() {
        $('.multiselect-ui').multiselect({
            includeSelectAllOption: true
        });
    });
    </script>
    <script type="text/javascript">
    function DelReq(AtKtReqId)
    {
        $.confirm({
            icon: 'fa fa-trash',
            title: 'Delete',
            content: 'Are You Sure?',
            type: 'red',
            typeAnimated: true,
            buttons: {
                yes: function () {
                    ajax_combo3('ApplyAtKtReqSubSave.php','#AtKtReqSubForm','#SaveMsg','','.body_overlay','DeleteAtKtReq',AtKtReqId);
                },
                cancel: function () {
                }
            }
        });
    }
    </script>
</body>
</html>
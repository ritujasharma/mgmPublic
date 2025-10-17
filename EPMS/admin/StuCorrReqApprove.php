<?php
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$RgNo=$_SESSION['RgNo'];
$UniqId=$_SESSION['uniq_id'];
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
        .ApprReject{
            display: block;
            width: 100%;
            height: 26px;
            padding: 0px 10px;
            font-size: 12px;
            line-height: 1.428571429;
            color: #555;
            vertical-align: middle;
            background-color: #fff;
            border: 1px solid #ccc;
            border-radius: 4px;
            -webkit-box-shadow: inset 0 1px 1px rgb(0 0 0 / 8%);
            box-shadow: inset 0 1px 1px rgb(0 0 0 / 8%);
            -webkit-transition: border-color ease-in-out .15s,box-shadow ease-in-out .15s;
            transition: border-color ease-in-out .15s,box-shadow ease-in-out .15s;
        }
        .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
        .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
    </style>
</head>
<body>
    <form method="post" name="CorrFormAppr" id="CorrFormAppr" enctype="multipart/form-data" autocomplete="off">
        <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                    <div class="row">
                        <div class="form-group col-md-12" style="margin-bottom:0px;">
                            <strong>Profile Correction Approval</strong>
                        </div>
                    </div>
                </div>
                <div class="panel-body" style="background-color:#eeeeee;">
                    <div class="row">
                        <div class="form-group col-md-2">
                        <?php  select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("StuCorrReqApproveSave.php","#CorrFormAppr","#ShowList","",".body_overlay","ShowList");',"1"); ?>
                       </div>   
                       <div class="form-group col-md-2">
                        <?php  SelectCodes($condition,"1","form-control input-sm","CorrReqMode",'ajax_combo3("StuCorrReqApproveSave.php","#CorrFormAppr", "#DivCodes", "", ".body_overlay", "RqstFor")',"1","Request For ","CORR_REQ","");?>
                        </div>
                        <div class="form-group col-md-2" id="DivCodes">
                        <?php  SelectCodes("","1","form-control input-sm","ApproveStatMode",'ajax_combo3("StuCorrReqApproveSave.php","#CorrFormAppr","#ShowList","",".body_overlay","ShowReq");',"1","Approve Status","StudAppr"); ?>
                        </div>
                        <div class="form-group col-md-1" id="DivBrApp" style="display: none;">
                            <div style="margin-top:25px;">
                            <input type="button" class="btn btn-primary btn-sm" name="BtnApprove" id="BtnApprove" value="Approve" onclick='ajax_combo3("StuCorrReqApproveSave.php","#CorrFormAppr","#ShowList","",".body_overlay","ApproveBranchChange");' style="width:100%;border-radius: 3px;">
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="ShowList" class="abc"></div>
        <div id="SaveMsg"></div>
    </form>
</body>
</html>
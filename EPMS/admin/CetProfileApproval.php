<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$AdmMode=$_REQUEST['AdmMode'];
$sel_session=$_REQUEST['sel_session'];
$ApproveStat=$_REQUEST['ApproveStat'];

$AdmModeId=base64_decode($_REQUEST['A']);
$AdmMode=get_val("SELECT AdmModeType FROM `AdmModeConfig` where AdmModeId='$AdmModeId' and AdmModeStat='1' limit 1","AdmModeType");
$sel_session=base64_decode($_REQUEST['B']);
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
<script src="../js/choosen.js"></script>
</head>
<body>
<form method="post" name="CetProfileApproval" id="CetProfileApproval" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <strong>Pre - Admission Profile Approval</strong>
                 <button name="Entpdf" id="Entpdf" title="PDF" onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;" disabled><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px; float: right;"></i></button>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("CetProfileApprovalSave.php","#CetProfileApproval","#SaveMsg","",".body_overlay","Session");'); ?>
                    </div>
                    <div class="form-group col-md-2">
						<label>Admission Mode</label>
						<? SelectCodes(" and CdId>'1'","1","form-control input-sm","AdmMode",'ajax_combo3("CetProfileApprovalSave.php","#CetProfileApproval","#DivAdmModeId","",".body_overlay","AdmMode");',$compl,"","ADM_TYPE"); ?>
					</div>
                    <div class="form-group col-md-2" id="DivAdmModeId">
						<?  SelectAdmModeType(" and AdmModeType='$AdmMode' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='$sel_session' and CShStatus>='1') ",'1',"form-control input-sm",'AdmModeId','ajax_combo3("CetProfileApprovalSave.php","#CetProfileApproval","#SaveMsg","",".body_overlay","ShowAdmModeId")','1',"Admission Mode Child");?>
					</div>

                    

                    <div class="form-group col-md-2">
                        <label style="padding-left:0;">Approve Status</label>
                        <? SelectCodes("","1","form-control input-sm","ApproveStat",'ajax_combo3("CetProfileApprovalSave.php","#CetProfileApproval","#StudentList","",".body_overlay","ShowList");',$compl,"","StudAppr"); ?>
                    </div>
					
                    <div class="form-group col-md-1">
                        <div style="padding-top:25px;">
                            <input type="button" name="BtnApproveAll" id="BtnApproveAll" value="Approve" class="btn btn-primary btn-sm" onclick='ajax_combo3("CetProfileApprovalSave.php","#CetProfileApproval","#SaveMsg","",".body_overlay","ApproveAll")' style="width:100%;" />
                        </div>
                    </div>

                    <div class="form-group col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
		<div id="SaveMsg"></div>
        <div id="StudentList" class="table-responsive abc">
        <?
            if($AdmMode!='' and $sel_session!='' and $ApproveStat!='')
            {
                $ApproveStat=get_val("select CdCode from codes where CdType='StudAppr' and CdId='$ApproveStat' limit 1","CdCode");
                require("CetProfileApprovalTbl.php");
            }
        ?>
        </div>
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
    $("#BtnApproveAll").prop("disabled", true);
</script>
</body>
</html>
<script>
$('#sel_session').val(<? echo $sel_session?>);
</script>
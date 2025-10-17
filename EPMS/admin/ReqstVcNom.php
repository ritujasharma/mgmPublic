<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$Today=date('Y-m-d');
$RoleId=$_SESSION['UsrRoleId'];
$LoginId=$_SESSION['login_id'];
$m_fac=$_SESSION['fac_id'];
$m_fac=explode(',',$m_fac);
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
    <form method="post" name="ReqstVcNom" id="ReqstVcNom" autocomplete="off">
        <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Request For VC Nominees</strong></strong></div>
                <div class="panel-body" style="background-color:#eeeeee;">
                    <div class="col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("ReqstVcNomSave.php","#ReqstVcNom","#TdCollege","",".body_overlay","College")'); ?>
                    </div>
                    <div class="col-md-2" id='TdCollege'>
                    <?
                        $condition=" where CgId IN (select CgId from CtAdvtMaster where SnNo='$sel_session') and CgId IN (select CgId from Colleges where CfFcId IN ( '" . implode($m_fac, "', '") . "' ))";
                        select_college('1','0','','form-control input-sm',$disabled,$condition,$label,'ajax_combo3("ReqstVcNomSave.php","#ReqstVcNom","#AdvtTbl","",".body_overlay","AdvtTbl")');
                    ?>
                    </div>
                </div>
            </div>
            <div id="AdvtTbl" class="abc table-responsive"></div>
        </div>
    </form>
</body>
</html>
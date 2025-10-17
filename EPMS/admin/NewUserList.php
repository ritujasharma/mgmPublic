<?php 
ini_set("display_errors","0");
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
$_SESSION['CgId'];
//ViewNewUserList
?>
<html>
<head>
<style>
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
<script src="../js/ajax_js.js"></script>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<script>
    function UserExls()
    {
        document.ViweFrm.action="UserListXls.php";
        document.getElementById("ViweFrm").submit();
    }
</script>
</head>
<body>
<form method="post" name="ViweFrm" id="ViweFrm" autocomplete="off">
        <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>View User List</strong></div>
                <div class="panel-body" style="background-color:#eeeeee;">
                    <div class="row">
                        <div class="col-md-2">
                            <? select_login_type('1',$required,$size,$m_bootstrap_css,$disabled,$condition,'ajax_combo3("ViewNewUserList.php","#ViweFrm","#TdUsrDeptTyp","",".body_overlay","UserType")'); ?>
                        </div>
                        <div class="col-md-2" id="TdUsrDeptTyp">
                            <? select_udept("1","","","form-control input-sm",$disabled,"",'ajax_combo3("ViewNewUserList.php","#ViweFrm","#ShowList","",".body_overlay","ShowUserList")'); ?>
                        </div>
                        <div class="col-md-2" style="margin-top:22px;">
							<input style="width:100%" class="btn btn-success btn-sm" type="button" name="btn_cncl" onclick="window.location.assign('NewUserCreation.php');" value="Creat New User">
						</div>
                        <div class="col-md-2" style="margin-top:22px;">
                            <input type="button" onclick="return UserExls();" name="Exl" id="Exl" value="Export To Excel" class="btn btn-primary btn-sm"  >
                        </div>
                        <div class="col-md-1">
                             <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                        </div>
						
                    </div>
                    <div id="SaveMsg"></div>
                    <div id="UpdateMsg"></div>
                </div>
            </div>
            <div id="ShowList" class="table-responsive"></div>
        </div>
    </form>
</body>
<?php require_once("../shared/footer.php"); ?>
</html>
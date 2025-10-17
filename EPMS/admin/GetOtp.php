<?
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/combo.php");
require_once("../shared/table_config.php");
require_once("../shared/CustomFunctions.php");
require_once("../shared/ResProFunctions.php");
require_once("../shared/ParamConfig.php");
require_once("../admin/form_post.php");
require_once("../shared/header_menu2.php");
date_default_timezone_set('Asia/Kolkata');
$Today=date('Y-m-d');
$SPrn=$_POST['SPrn'];
if($SPrn!="")
{
	$FormNo=get_val("select FormNo from icrregnforms where RgNo='$SPrn' limit 1","FormNo");
	if($FormNo!="")
	{
		$EmailOtp=get_val("select EmailOtp from TeacherVerifiy where TId='$FormNo' and TeacherId='S' limit 1","EmailOtp");
	}
}
?>
<html>
<body>
    <form method="post" name="GetOtp" id="GetOtp" action="GetOtp.php" autocomplete="off">
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Get Email OTP</strong></div>
                <div class="panel-body" style="background-color:#eeeeee;">
                    <div class="row">
                        <div class="col-md-2">
                            <label>PRN NO.</label>
							<input type="text" name="SPrn" id="SPrn" class="form-control input-sm" value="<?echo $SPrn;?>" />
                        </div>
						<div class="col-md-2">
                            <label>Email OTP</label>
							<input type="text" name="EOtp" id="EOtp" class="form-control input-sm" value="<?echo $EmailOtp;?>" readonly />
                        </div>
                        <div class="col-md-1">
                            <div style="margin-top:25px;">
                                <input type="submit" value="Get OTP" class="btn btn-primary btn-sm" style="width:100%;" />
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div style="margin-top:25px;">
                                <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('univ_home.php');">Back</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</body>
<footer id="main">
    <?php require_once("../shared/footer.php"); ?>
</footer>
</html>
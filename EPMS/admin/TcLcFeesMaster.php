<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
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
    .TcLcInput{width: 100px!important;;height: 20px!important;}
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<form method="post" name="TcLcFeesFrom" id="TcLcFeesFrom" autocomplete="off" class="form-group">
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-10" style="margin-bottom:0px;">
                        <strong>TC | LC | MC Fees Master</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                	<div class="form-group col-md-2">
                        <?SelectCodes($condition,"1","form-control input-sm","TcLc_Type",'ajax_combo3("TcLcFeesMasterSave.php","#TcLcFeesFrom", "#SaveMessage", "", ".body_overlay", "TcLcType")',"1","Document Type ","TcLc","");?>
                    </div>
                	<div class="form-group col-md-2">
                       <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("TcLcFeesMasterSave.php","#TcLcFeesFrom","#SaveMessage","",".body_overlay","Session")',"1"); ?>
                    </div>
                    <div class="form-group col-md-2">
                        <?SelectCodes($condition,"1","form-control input-sm","TcLcFee_Level",'ajax_combo3("TcLcFeesMasterSave.php","#TcLcFeesFrom", "#SaveMessage", "", ".body_overlay", "TcLcFeeLvl")',"1","Level Type ","TcLcFeeLvl","");?>
                    </div>

                    <div class="form-group col-md-2" id="td_faculty">
                        <?php select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("TcLcFeesMasterSave.php","#TcLcFeesFrom","#SaveMessage","",".body_overlay","TcLcFeeLvl")','','','','1'); ?>
                    </div>

                    <div class="col-md-2 form-group" id="DivCoLvl">
                            <?php select_level("","1",$required,$size,"form-control input-sm",'','','CourseLevel','','ajax_combo3("TcLcFeesMasterSave.php","#TcLcFeesFrom","#SaveMessage","",".body_overlay","TcLcFeeLvl");','1'); ?>
                    </div>
                    <div class="col-md-2 form-group" id="DivCourse">
                            <?php  
                            select_course($condition,"1","","","form-control input-sm","",'ajax_combo3("TcLcFeesMasterSave.php", "#TcLcFeesFrom","#SaveMessage","", ".body_overlay", "TcLcFeeLvl")',"","","","1");
                            $condition = "";?>
                    </div>

                    <div class="col-md-1">
                    <div style="padding-top:22px;">
                        <input type="button" name="BtnSave" id="BtnSave" value="Save" class="btn btn-primary btn-sm" onclick='ajax_combo3("TcLcFeesMasterSave.php","#TcLcFeesFrom","#SaveMessage","",".body_overlay","SaveTcLcFees")' style="width:100%;" />
                    </div>
	                </div>
	                 <div class="col-md-1">
	                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
	                </div>
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" name="TcLcName" id="TcLcName" value="<?echo $TcLcName;?>">
    <div id="SaveMessage"></div>   
    <div id="ShowTcLcFeeTbl"></div>   
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
<script type="text/javascript">$('#td_faculty').hide();</script>
<script type="text/javascript">$('#DivCoLvl').hide();</script>
<script type="text/javascript">$('#DivCourse').hide();</script>
 
</body>
</html>
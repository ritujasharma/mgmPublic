<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

$ApproveStat=base64_decode($_REQUEST['C']);
//echo "Fac".$sel_faculty=base64_decode($_REQUEST['T']);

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
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
   
</script>
</head>
<body>
<form method="post" name="AdmsnAprFrm" id="AdmsnAprFrm" autocomplete="off" class="form-group" action="">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-11" style="margin-bottom:0px;">
                        <strong>Admission Cancellation Approval</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("AdmsnCancelApprvlSave.php","#AdmsnAprFrm","#DivFaculty","",".body_overlay","Session");'); ?>
                    </div>

                    <div class="form-group col-md-2" id="DivFaculty" >
                        <?  select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AdmsnCancelApprvlSave.php","#AdmsnAprFrm","#DivAppr","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="col-md-2" id="DivAppr">
                        <label style="padding-left:0;" class="control-label" for="textinput">Approve Status</label><span style="color:red"> *</span>
                        <? 
                        $condition= " and `CdId` NOT IN (4)";
                        SelectCodes($condition,"1","form-control input-sm","ApproveStat",'ajax_combo3("AdmsnCancelApprvlSave.php","#AdmsnAprFrm","#SaveMsg","",".body_overlay","");',$compl,"","StudAppr"); ?>
                    </div>
                
                <div class="form-group col-md-1" id="View">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="View" onclick='ajax_combo3("AdmsnCancelApprvlSave.php","#AdmsnAprFrm","#StudentList","",".body_overlay","ShowStudList")' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="col-md-1" >
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                    </div>
                    </div>
            </div>
        </div>
        <div id="StudentList" class="table_responsive abc"></div>
        <div id="SaveMsg"></div>
        <?if($ApproveStat!=''){
            ?><script>ajax_combo3("AdmsnCancelApprvlSave.php", "#AdmsnAprFrm","#StudentList","", ".body_overlay", "ShowStudList");</script><?
        }?>
       
    </div>
</form>
</body>
</html>
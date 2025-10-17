<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];

$ShowStudListFunc='ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdBranch","",".body_overlay","Course2")';
}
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
</head>
<body>
<form method="post" name="BundleMaster" id="BundleMaster" autocomplete="off" class="form-group" action="ClgStudMarksPdf.php" target="_blank">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-10" style="margin-bottom:0px;">
                        <strong>Bundle Master</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdExmName","",".body_overlay","Session");','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdFaculty","",".body_overlay","ExamName")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1'); ?>
                    </div>

                    <?if($_SESSION['CgId']==""){?>
                    <div class="col-md-4 form-group" id="TdCollege">
						<? select_center("1","","","form-control input-sm chosen",$disabled,$condition,'ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdBranch","",".body_overlay","Course2")','1',$multicheckbox,'1'); ?>
                    </div>
                    <?}?>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdExam","",".body_overlay","Branch")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdSubject","",".body_overlay","Exam")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdSubject">
                        <? select_subject("1","","","form-control input-sm",$disabled,"",'ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdPart","",".body_overlay","Subject")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdPart" style="display:none;">
                        <? SelectPart("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdHead","",".body_overlay","Part")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdHead" style="display:none;">
                        <? SelectHead("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdPaper","",".body_overlay","Head")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdPaper" style="display:none;">
                        <? SelectPaper("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdSection","",".body_overlay","Paper")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdSection" style="display:none;">
                        <? SelectSection("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("BundleMasterSave.php","#BundleMaster","#TdSubSection","",".body_overlay","Section")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdSubSection" style="display:none;">
                        <? SelectSubSection("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("BundleMasterSave.php","#BundleMaster","#StudentMarksList","",".body_overlay","ShowStudList")'); ?>
                    </div>

                    <div class="form-group col-md-2">
                        <label>Bundle Number<font color="red"><b> *</b></font></label>
                        <input type="Number" name="BundleNo" id="BundleNo" value="<? echo $BundleNo; ?>" min="0" oninput="validity.valid||(value='');" class="form-control input-sm">
                    </div>

                    <div class="form-group col-md-2">
                        <label>Bundle Size<font color="red"><b> *</b></font></label>
                        <input type="Number" name="BundleSize" id="BundleSize" value="<? echo $BundleSize; ?>" min="0" oninput="validity.valid||(value='');" class="form-control input-sm">
                    </div>

                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("BundleMasterSave.php","#BundleMaster","#SaveMsg","",".body_overlay","SaveBundle")' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                </div>
                </div>
            </div>
        </div>
        <div id="StudentMarksList" class="table_responsive abc">
        </div>
        <div id="SaveMsg"></div>
    </div>
<input type="hidden" name="CfIsAns" id="CfIsAns" value="" />
<input type="hidden" name="FormMode" id="FormMode" value="" />
<input type="hidden" name="BundleId" id="BundleId" value="" />
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>
<?
$ArrOfHtml=['BundleNo','BundleSize'];
foreach($ArrOfHtml as $SingleHtml)
{
    ?><script>$("#<? echo $SingleHtml; ?>").attr("disabled",true);</script><?
}
?>
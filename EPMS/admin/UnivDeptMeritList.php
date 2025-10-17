<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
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
function ToExcl()
{
    document.getElementById("UnivDeptList").target = "_blank";
    document.UnivDeptList.action = "UnivDeptMeritListXls.php";
    document.UnivDeptList.submit();
}
</script>
</head>
<body>
<form method="post" name="UnivDeptList" id="UnivDeptList" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>University Department Merit List</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("UnivDeptMeritListSave.php","#UnivDeptList","#TdFaculty","",".body_overlay","ExamName");','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("UnivDeptMeritListSave.php","#UnivDeptList","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm chosen",$disabled,$ShowStudListFunc,'','','','1'); ?>
                    </div>

                    <?if($_SESSION['CgId']==""){?>
                    <div class="col-md-4 form-group" id="TdCollege">
						<? select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("UnivDeptMeritListSave.php","#UnivDeptList","#TdUniv","",".body_overlay","Course2")','1'); ?>
                    </div>
                    <?}?>

                    <div class="form-group col-md-2" id="TdUniv">
                    <? SelectCodes(" and CdId IN ('1','2')","1","form-control input-sm","QualUniType",'ajax_combo3("UnivDeptMeritListSave.php","#UnivDeptList","#ShowStudList","",".body_overlay","ShowStudList")','1',"University","PRE_UNI"); ?>
                    </div>

                    <div class="col-md-1" style="padding-top:22px;">
                        <input type="button" name="BtnSave" id="BtnSave" value="Save" class="btn btn-primary btn-sm" onclick='ajax_combo3("UnivDeptMeritListSave.php","#UnivDeptList","#SaveMsg","",".body_overlay","Save")' style="width:100%;" />
                    </div>
					
					<div class="col-md-1" style="padding-top:22px;">
                        <input type="button" name="BtnXls" id="BtnXls" value="Excel" class="btn btn-primary btn-sm" onclick='return ToExcl();' style="width:100%;" />
                    </div>
					
                    <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
            <div id="ShowStudList" class="abc">
            </div>
            <div id="SaveMsg"></div>
            <input type="hidden" name="EndOfSeq" id="EndOfSeq" value="" /> 
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>
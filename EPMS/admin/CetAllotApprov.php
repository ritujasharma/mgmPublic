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
<script type="text/javascript">
function ToPdf()
{
    document.getElementById("CetAllotApprov").target = "_blank";
    document.CetAllotApprov.action = "CetAllotApprovPdf.php";
    document.CetAllotApprov.submit();
}
</script>
</head>
<body>
<form method="post" name="CetAllotApprov" id="CetAllotApprov" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>CET Allotment Approval</strong>
                        <button name="Entpdf" id="Entpdf" title="PDF"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;" disabled><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px; float: right;"></i></button>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("CetAllotApprovSave.php","#CetAllotApprov","#TdFaculty","",".body_overlay","ExamName");','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("CetAllotApprovSave.php","#CetAllotApprov","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm chosen",$disabled,$ShowStudListFunc,'','','','1'); ?>
                    </div>

                    <?if($_SESSION['CgId']==""){?>
                    <div class="col-md-4 form-group" id="TdCollege">
						<? select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("CetAllotApprovSave.php","#CetAllotApprov","#TdBranch","",".body_overlay","Course2")','1'); ?>
                    </div>
                    <?}?>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("CetAllotApprovSave.php","#CetAllotApprov","#TdCap","",".body_overlay","Cap")','','1'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdCap">
                        <? CapRounds($condition,'1',$m_bootstrap_css,"CapRound",'ajax_combo3("CetAllotApprovSave.php","#CetAllotApprov","#TdExam","",".body_overlay","Branch")',$compl,"Cap Round",$CdType,$disabled,$EntCapRounds); ?>
                    </div>
                    <div class="col-md-1" style="padding-top:22px;">
                        <input type="button" name="BtnSave" id="BtnSave" value="Save" class="btn btn-primary btn-sm" onclick='ajax_combo3("CetAllotApprovSave.php","#CetAllotApprov","#CetAllotList","",".body_overlay","Save")' style="width:100%;" />
                    </div>
                    <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
            <div id="CetAllotList" class="CetAllotList abc">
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
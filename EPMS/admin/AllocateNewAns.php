<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
if($_SESSION['CgId']!='')
{
    echo "<center><h3><font color='red'>This Module Is For University Login Only...!</font></h3></center>";
    exit();
}
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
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
<form method="post" name="AllocateNewAns" id="AllocateNewAns" autocomplete="off" class="form-group" action="SwapAnswerSheet.php" target="_blank">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-5" style="margin-bottom:0px;"><strong>Allocate New Answersheet</strong></div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                <div class="form-group col-md-2">
                        <?php select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("AllocateNewAnsSave.php","#AllocateNewAns","#TdExmName","",".body_overlay","Session");','1'); ?>
                    </div>

                    <div class="form-group col-md-3" id="TdExmName">
                        <?php select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AllocateNewAnsSave.php","#AllocateNewAns","#SaveMsg","",".body_overlay","ExamName")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <?php select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AllocateNewAnsSave.php","#AllocateNewAns","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-3" id="TdCourse">
                        <?php select_course(" and CfCoId='0'","1","0","","form-control input-sm chosen",$disabled,'ajax_combo3("AllocateNewAnsSave.php","#AllocateNewAns","#TdBranch","",".body_overlay","Course")','','','','1'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdBranch">
                        <?php select_branch("1","0","","form-control input-sm",$disabled,' and CfBrId=0 limit 1','ajax_combo3("AllocateNewAnsSave.php","#AllocateNewAns","#TdExam","",".body_overlay","Branch")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <?php select_exam("1","0","","form-control input-sm",$disabled,'  and EmId=0 limit 1','ajax_combo3("AllocateNewAnsSave.php","#AllocateNewAns","#TdSubDetails","",".body_overlay","Exam")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdSubDetails">
                    <lable><b>Subject Details<font color='red'> *</font></b></label>
                    <select name="AnsChildEsId" id="AnsChildEsId" class="form-control input-sm" onchange='ajax_combo3("AllocateNewAnsSave.php","#AllocateNewAns","#SaveMsg","",".body_overlay","AnsSheet1");' style="margin-top:5px;">
                        <option value="">Select</option>
                        <?php
                        $SqlExamSubIsAns="select EsId, EsPSubId from ExamSub where EsEmId='$EmId' and CfIsAns='1' and EntryStat='1'";
                        $ResExamSubIsAns=fexecute($SqlExamSubIsAns);
                        while($GetExamSubIsAns=farray_fetch($ResExamSubIsAns))
                        {
                            extract($GetExamSubIsAns);
                            $SingleChildEsId=GetChildEsId($EsId);
                            $SingleChildEsNm=GetMasterName('ExamSub',$EsPSubId)."|".implode("|",GetHeaderName($SingleChildEsId,'','1'));
                            ?><option value="<?php echo $SChildEsId; ?>"><?php echo $ArrOfChildEsNmS[$SChildEsId]; ?></option><?php
                        } 
                        ?>
                    </select>
                    </div>

                    <div class="form-group col-md-2">
                        <lable><strong>Seat No.<font color='red'>*</font></strong></lable>
                        <input type="text" name="SwapSeatNo" id="SwapSeatNo" value="" class="form-control input-sm" style="margin-top:3px;">
                    </div>
                    <div class="form-group col-md-2">
                        <lable><strong>Examiner Barcode<font color='red'> *</font></strong></lable>
                        <input type="text" name="AnsExmBarcode" id="AnsExmBarcode" value="" class="form-control input-sm" style="margin-top:3px;">
                    </div>
                    <div class="form-group col-md-1" id="SaveBtn" style="margin-top:22px;">
                        <input class="btn btn-primary btn-sm" type="button" name="btn_search" id="btn_search" value="Search" onclick='ajax_combo3("AllocateNewAnsSave.php","#AllocateNewAns","#ShowData","",".body_overlay","SearchAns")' style="width:100%;"/>
                    </div>
                    <div class="form-group col-md-1" id="SaveBtn" style="margin-top:22px;">
                        <input class="btn btn-primary btn-sm" type="button" name="btn_swap" id="btn_swap" value="Allocate" onclick='ajax_combo3("AllocateNewAnsSave.php","#AllocateNewAns","#SaveMsg","",".body_overlay","AllocateAns")' disabled style="width:100%;"/>
                    </div>
                    <div class="form-group col-md-1" style="margin-top:22px;">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="width:100%;" /></a>
                    </div>
                    <div class="form-group col-md-1" style="margin-top:22px;">
                        <a><input class="btn btn-danger btn-sm" type="button" name="btn_reset" value="Reset" style="width:100%;" onclick='ajax_combo3("AllocateNewAnsSave.php","#AllocateNewAns","#SaveMsg","",".body_overlay","Reset")'/></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="ShowData">
    </div>
    <div id="SaveMsg">
    </div>
</form>
</body>
</html>
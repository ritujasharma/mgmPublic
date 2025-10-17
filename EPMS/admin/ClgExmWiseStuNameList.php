 <?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>

<style type="text/css">
    table thead tr {
        background-color:#d8d6d4; 
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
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
<script src="../js/choosen.js"></script>
<link rel="stylesheet" href="../css/styles.css">
</head>
<body>
<form method="post" name="ClgExmWiseStuList" id="ClgExmWiseStuList" autocomplete="off" class="form-group" action='ClgExmWiseStuNameListPdf.php'>
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>College-Exam Wise Student Name List</strong></div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                   <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("ClgExmWiseStuNameListSave.php","#ClgExmWiseStuList","#TdExmName","",".body_overlay","Session");','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ClgExmWiseStuNameListSave.php","#ClgExmWiseStuList","#TdFaculty","",".body_overlay","ExamName")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ClgExmWiseStuNameListSave.php","#ClgExmWiseStuList","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","chosen form-control input-sm",$disabled,$ShowStudListFunc,'','','','1'); ?>
                    </div>

                    <?//if($_SESSION['CgId']==""){?>
                    <div class="col-md-4 form-group" id="TdCollege">
                        <? //select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("ClgExmWiseStuNameListSave.php","#ClgExmWiseStuList","#TdBranch","",".body_overlay","Course2")');
                        select_center("1","1",""," form-control input-sm",""," where CgId IN(select CgId from ". TABLE_ASSIGN_COLLEGE ." where ExmId='$RecentExmId' and EntryStat='1' )",'ajax_combo3("CentWiseStuSeatSummarySave.php","#CenWiseSeatSumm","#ShowData","",".body_overlay","ShowData")',"1"); ?>
                    </div>
                    <?//}?>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ClgExmWiseStuNameListSave.php","#ClgExmWiseStuList","#TdExam","",".body_overlay","Branch")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","multiselect-ui  form-control input-sm",$disabled,'','ajax_combo3("ClgExmWiseStuNameListSave.php","#ClgExmWiseStuList","#ShowData","",".body_overlay","ShowList")',$label,$value,$IsLabel,"1","1"); ?>
                    </div>
                   
                    <div class="col-md-1" style="padding-top: 25px;">
                     <input class="btn btn-primary btn-sm" formtarget="_blank" type="submit" value="Print" id="btn_print" name="btn_print" style="width:100%;"  disabled/>
                </div>
                </div>
                </div>
            </div>
        </div>
        <div id="ShowData"></div>
    </div>
    
</form>
</body>
</html><script type="text/javascript">
    $(".chosen").chosen();
</script>
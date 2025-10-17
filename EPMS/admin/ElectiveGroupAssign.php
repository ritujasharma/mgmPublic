<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
function PrintEXCheckList()
{
    document.getElementById("ElectiveGroupSelection").target = "_blank";
    document.ElectiveGroupSelection.action = "ElectiveGroupAssignExcel.php";
    document.ElectiveGroupSelection.submit();
}
</script>
</head>
<body>
<form method="post" name="ElectiveGroupSelection" id="ElectiveGroupSelection" autocomplete="off">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Elective Group Assignment</strong><font style='float:right' color='red'><sup>***</sup>Note : All the colleges need to perform this activity within <u><b>TWO</b></u> days. Failing to do this will create direct impact on the <u><b>Exam Form Filling</b></u> in student login.</font>
            </div>
            <div class="panel-body" style="background-color:#eeeeee; font-size:14px !important;">
                <div class="row">
                    <div class="col-md-2 form-group" id="DivSession">
                        <?php select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("ElectiveGroupAssignSave.php","#ElectiveGroupSelection","#SaveMessage","",".body_overlay","Session")',"1"); ?>
                    </div>

                    <div class="col-md-2 form-group" id="DivFaculty">
                        <?php select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ElectiveGroupAssignSave.php","#ElectiveGroupSelection","#td_course","",".body_overlay","Faculty")',"","","","1"); ?>
                    </div>

                    <div class="col-md-3 form-group" id="td_course">
                        <?php select_course("","1","","","form-control input-sm","",'ajax_combo3("ElectiveGroupAssignSave.php","#ElectiveGroupSelection","#ShowStudList","",".body_overlay","ShowData");',$label,$name,$value,'1',$IsAcad,$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,$IsLabel,$selectAllActive,$multicheckbox); 
                        ?>
                    </div>

                    <div class="col-md-3 form-group" id="td_college">
                        <?php
                        select_college("1","","","form-control input-sm",$disabled," where CgId=0","",'ajax_combo3("ElectiveGroupAssignSave.php","#ElectiveGroupSelection","#ShowStudList","",".body_overlay","ShowData")','1');
                        ?>
                    </div>
                    <div class="col-md-2 form-group" style="margin-top:22px;">
                        <input type="button" name="BtnSave" id="BtnSave" value="Save" class="btn btn-primary btn-sm" onclick='ajax_combo3("ElectiveGroupAssignSave.php","#ElectiveGroupSelection","#SaveMessage","",".body_overlay","BtnSave")'/>
                    
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back"/></a>

                        <a onclick='PrintEXCheckList();' target="_blank" style="font-size:25px" id="ExcelReport"><i style="color:#006600;" class="fa fa-file-excel-o" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div id="ShowStudList"  class="table-responsive abc"></div>
    </div>
    <div id="SaveMessage"></div>
</form>
</body>
</html>
<?php
if($_SESSION['CgId']!=''){
    ?><script>$("#td_college").hide();</script><?php
}
?>
<script>$("#ExcelReport").hide();</script>
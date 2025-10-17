<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$_SESSION['CgId'];
$_SESSION['fac_id'];
$style="padding-top: 23px;";
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style type="text/css">
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script type="text/javascript">
function do_this(){
    var checkboxes = document.getElementsByName('TeacherIdCkhArr[]');
    var dis_boxes= document.getElementsByName('disabled_arr[]');
    var button = document.getElementById('TeacherIdArr');

    if(button.value == 'Select All'){
        for (var i in checkboxes){

            checkboxes[i].checked = 'FALSE';
        }
        button.value = 'Deselect'
    }else{
        for (var i in checkboxes){
            checkboxes[i].checked = '';
        }
        button.value = 'Select All';
    }
}

function ExmSub(){
    var checkboxes = document.getElementsByName('SubCkhArr[]');
    var dis_boxes= document.getElementsByName('disabled_arr[]');
    var button = document.getElementById('toggle');

    if(button.value == 'Select All'){
        for (var i in checkboxes){

            checkboxes[i].checked = 'FALSE';
        }
        button.value = 'Deselect'
    }else{
        for (var i in checkboxes){
            checkboxes[i].checked = '';
        }
        button.value = 'Select All';
    }
}

</script>
</head>
<body>
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <form method="post" name="ExamPanel" id="ExamPanel" autocomplete="off" target="_blank" action="ExmPanelExl.php" >
        
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>Examiner Panel Details</b></div>
                <div class="panel-body" style="background-color:#EEEEEE;">
                    <div class="row">
                        <div class="form-group col-md-2">
                            <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ExmPanelDetailsSave.php","#ExamPanel","#taughtcourse","",".body_overlay","TCourse")',"","TaughtFaculty","TaughtFaculty"); ?>
                        </div>
                        <div class="form-group col-md-4" id="taughtcourse">
                            <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("ExmPanelDetailsSave.php","#ExamPanel","#taughtbranch","",".body_overlay","TBranch")',"","TaughtCourse","TaughtCourse","","","","","1"); 
                            ?>
                        </div>
                        <div class="form-group col-md-2" id="taughtbranch">
                            <?
                            select_branch("1",$required,$size,"form-control input-sm",$disabled," and CfCoId='$TaughtCourse' ",'ajax_combo3("ExmPanelDetailsSave.php","#ExamPanel","#taughtExam","",".body_overlay","TExam")',$label,$compl,$IsLabel,$name);
                            ?>
                        </div>
                        <div class="form-group col-md-2" id="taughtExam">
                            <?
                            select_exam("1",$required,$size,"form-control input-sm","","",'ajax_combo3("ExmPanelDetailsSave.php","#ExamPanel","#sel_sub","",".body_overlay","Subject")',$label,$value,$IsLabel,$compl,$multicheckbox);
                            ?>
                        </div>
                        <div class="form-group col-md-2" id="sel_sub">
                            <?
                            select_subject("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExmPanelDetailsSave.php","#ExamPanel","#sel_paper","",".body_overlay","Paper")',$multicheckbox);
                            ?>
                        </div>
                        <div class="form-group col-md-2" id="sel_paper">
                            <?
                            SelectPaper("1",$required,$size,"form-control input-sm",$disabled,$condition,$onclick,$compl);
                            ?>
                        </div>
                        <div class="form-group col-md-2" style="padding-top: 22px;" >
                            <input type="submit" name="Save" id="Save" value="Excel" class="btn btn-primary btn-sm">&nbsp;&nbsp;&nbsp;
                            <a href="univ_home.php"><input type="button" class="btn btn-danger btn-sm" value="Back"></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="DivMessage">
            
        </div>
        <div class="container-fluid">
            <div class="row" id="abc">
                <div class="col-md-8" id="teacherlist">
                </div>
            </div>
            
        </div>
    </form>
<script type="text/javascript">
	$(".chosen").chosen();
</script>
</body>
</html>
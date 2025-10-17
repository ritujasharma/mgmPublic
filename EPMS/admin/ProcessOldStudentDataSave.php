<?php
session_start();
$LoginId=$_SESSION['login_id'];
$DisableSqlCheckInjection=1;
require_once("../shared/shared_files.php");
extract($_POST);

if($_GET['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty", "sel_course", "sel_branch", "EmId"];
    foreach($ArrBlank as $Element) {?><script>$("#<?php echo $Element;?>").val("");</script><?php }

    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ProcessOldStudentDataSave.php","#ProcessOldData","#SaveMsg","",".body_overlay","ExamName")','','1');
}
elseif($_GET['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty", "sel_course", "sel_branch", "EmId"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
}
elseif($_GET['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course", "sel_branch", "EmId"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    select_course("and CfFcId='$sel_faculty'","1","0","","form-control input-sm chosen",$disabled,'ajax_combo3("ProcessOldStudentDataSave.php","#ProcessOldData","#TdBranch","",".body_overlay","Course")','','','','1');
}
elseif($_GET['spcl_value']=='Course')
{
    $ArrBlank=["sel_branch", "EmId"];
    foreach($ArrBlank as $Element){ ?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ProcessOldStudentDataSave.php","#ProcessOldData","#ResponseDiv","",".body_overlay","ExamsDiv")','','1');
}
elseif($_GET['spcl_value']=='ExamsDiv')
{
    include("ProcessOldStudentDataTbl.php");
}
elseif($_GET['spcl_value']=='ProcessData')
{
    if(sizeof($ArrOfEmId)==0 or sizeof($ArrOfEmId)>1){
        new_alert('fa fa-warning', 'WARNING', 'Please Select Only One or Atleast One Examination...!', 'Red', 'close','','','');
        exit();
    }
    $EmId=$ArrOfEmId[0];
    include("ProcessOldStudentRoutine.php");
}
?>
<?
require_once("../shared/shared_files.php");
extract($_POST);
if($_GET['spcl_value']=="cts_faculty")
{
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("HeadOfMarksSave.php","#ChkAppMarksHead","#td_branch","",".body_overlay","cts_course")');
}
if($_GET['spcl_value']=="cts_course")
{
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("HeadOfMarksSave.php","#ChkAppMarksHead","#td_exam","",".body_overlay","cts_branch")');
}
if($_GET['spcl_value']=="cts_branch")
{
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("HeadOfMarksSave.php","#ChkAppMarksHead","#show_subject","",".body_overlay","show_subject_list")');
}
if($_GET['spcl_value']=='show_subject_list')
{
    //echo "List";
    //require_once("HeadOfMarksSave.php");
}
?>
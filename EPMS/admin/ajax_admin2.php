<?php
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");
require_once("app_post.php");
extract($_POST);
$spcl_value=$_REQUEST['spcl_value'];
$del_id=$_REQUEST['del_id'];

if($spcl_value=="tes_faculty")
{
    extract($_POST);
    select_course_appt("","1","","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin2.php","#teach_exp","#td_subject","",".body_overlay","tes_course")');
}

if($spcl_value=="tes_course")
{
    extract($_POST);
    acad_sub("","","","form-control input-sm",$disabled,"where CfFacId='$sel_faculty_appt' and CfCoId='$sel_course_appt'",'','Subject','sel_acadsub','sel_acadsub');
}

if($spcl_value=="tes_faculty_exam")
{
    extract($_POST);
    select_course("","1","","","form-control input-sm",$disabled,'ajax_combo3("ajax_admin2.php","#teach_exp","#td_branch_exam","",".body_overlay","tes_course_exam")',"");
}

if($spcl_value=="tes_course_exam")
{
    extract($_POST);
    select_branch("1","","0","form-control input-sm",$disabled,'','ajax_combo3("ajax_admin2.php","#teach_exp","#td_exam_exam","",".body_overlay","tes_branch_exam")',"");
}

if($spcl_value=="tes_branch_exam")
{
    extract($_POST);
    select_exam("1","","","form-control input-sm",$disabled,'','ajax_combo3("ajax_admin2.php","#teach_exp","#td_taught_sub","",".body_overlay","tes_exam_exam")');
}

if($spcl_value=="tes_exam_exam")
{
	extract($_POST);
	TeachingSubject('ajax_combo3("ajax_admin2.php","#teach_exp","#td_taught_ppr","",".body_overlay","tes_subject")');
}

if($spcl_value=="tes_subject")
{
    extract($_POST);
    TeachingPaper('ajax_combo3("ajax_admin2.php","#teach_exp","#td_taught_part","",".body_overlay","tes_paper")');
}

if($spcl_value=="tes_paper")
{
    extract($_POST);
    TeachingPart('ajax_combo3("ajax_admin2.php","#teach_exp","#div_college_list","",".body_overlay","tes_part")');
}

if($spcl_value=="tes_part")
{
    extract($_POST);
?>
    <? require('teaching_experience_tbl.php'); ?>
<?
}

if($spcl_value=="tes_save")
{
    extract($_POST);

    $html_elements = ['sel_faculty_appt','sel_course_appt','sel_acadsub','sel_faculty','sel_course','sel_branch','EmId','teaching_subject','teaching_paper','teaching_part','sel_district'];
    $html_captions = ['Select Academic Faculty','Select Academic Course','Select Academic Subject','Select Taught Faculty','Select Taught Course','Select Taught Branch','Select Taught Exam','Select Taught Subject','Select Taught Paper','Select Taught Part','Select District'];

    foreach($html_elements as $key => $value)
    {
        if($$value=="")
        {
        ?>
            <script>
                $("#<?echo $value;?>").focus();
            </script>    
        <?
            new_alert("fa fa-warning","Warning","Please $html_captions[$key]...!","red","close");
		    die();
        }
    }

    if($teaching_part!="NA"){
        $TauEsId=$teaching_part;
        $AssignLevel="E";
    }elseif($teaching_paper!="NA"){
        $TauEsId=$teaching_paper;
        $AssignLevel="P";
    }elseif($teaching_part=="NA" and $teaching_paper=="NA"){
        $TauEsId=$teaching_subject;
        $AssignLevel="S";
    }


    if(empty($old_CgId) and empty($assign))
    {
        new_alert("fa fa-warning","Warning","Please Select College...!","red","close");
        die();
    }

    $del1="delete from TeacherTaughtExp where TeacherId='$TeacherId' and AcadFcId='$sel_faculty_appt' and AcadCoId='$sel_course_appt' and AcadEsId='$sel_acadsub' and TauFcId='$sel_faculty' and TauCoId='$sel_course' and TauStrId='$sel_branch' and TauEmId='$EmId' and TauEsId='$TauEsId' and AssignLevel='$AssignLevel' and CfDsId='$sel_district'";
    $resdel=fexecute($del1);
    foreach($assign as $cgid)
    {
        $ExpYr=$_REQUEST["ExpYr".$cgid];
        $ExpMn=$_REQUEST["ExpMn".$cgid];
        if($ExpYr=="" or $ExpMn=="")
        {
            new_alert("fa fa-warning","Warning","Please Enter Experience...!","red","close");
            die();
        }

        $ins_TeacherTaughtExp="insert into TeacherTaughtExp (`TeacherId`, `AcadFcId`, `AcadCoId`, `AcadEsId`, `TauFcId`, `TauCoId`, `TauStrId`, `TauEmId`, `TauEsId`, `AssignLevel`, `CfDsId`, `CgId`, `ExpYr`, `ExpMnth`) values ('$TeacherId','$sel_faculty_appt','$sel_course_appt','$sel_acadsub','$sel_faculty','$sel_course','$sel_branch','$EmId','$TauEsId','$AssignLevel','$sel_district','$cgid','$ExpYr','$ExpMn')";
        $res_1=fexecute($ins_TeacherTaughtExp);
    }
    ?>
        <script>
            ajax_combo3("ajax_admin2.php","#teach_exp","#div_college_list","",".body_overlay","tes_part");
        </script>
    <?
    if($res_1)
    {
        new_alert("fa fa-check","Success","Teaching Experience Details Updated Successfully...!","green","close");
        die();
    }elseif($resdel){
        new_alert("fa fa-check","Success","Teaching Experience Details Deleted Successfully...!","green","close");
        die();
    }
}

?>


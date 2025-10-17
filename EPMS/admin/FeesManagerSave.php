<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");

if($_REQUEST['spcl_value']=='ActionTyp')
{
    $ArrayDisable=['ExmId','sel_faculty','sel_course','sel_level','sel_branch','sel_college','EmId','ctof_lvl','Showinput'];
    foreach($ArrayDisable as $Element)
    {?>
        <script>$("#<?echo $Element;?>").val("");</script><?
    }
    if($ActionTyp=='fc_id')
    {?>
        <script> 
            var DivHide=["#DivCourceLevel","#DivCource","#DivBranch","#DivExam","#ctof_lvl"];
            var DivShow=["#DivSession","DivExamination","DivFaculty"];
            for (i = 0; i < DivHide.length; i++) {  $(DivHide[i]).hide();}
            for (i = 0; i < DivShow.length; i++) {  $(DivShow[i]).show();}
        ajax_combo3("FeesManagerSave.php","#FeeManager","#DivSession","",".body_overlay","AssignLevel");

        </script><?
    }
    elseif($ActionTyp=='co_id')
    { ?>
        <script> 
            var DivHide=["#DivBranch","#DivExam"];
            var DivShow=["#DivSession","DivExamination","DivFaculty","#DivCourceLevel","#DivCource"];
            for (i = 0; i < DivHide.length; i++) {  $(DivHide[i]).hide();}
            for (j = 0; j < DivShow.length; j++) {  $(DivShow[j]).show();}
            ajax_combo3("FeesManagerSave.php","#FeeManager","#DivSession","",".body_overlay","AssignLevel");
        </script> <?
    }
    elseif($ActionTyp=='ex_id')
    { ?>
        <script> 
            var DivHide=[""];
            var DivShow=["#DivSession","DivExamination","DivFaculty","#DivCourceLevel","#DivCource","#DivBranch","#DivExam","#Showinput"];
            for (i = 0; i < DivHide.length; i++) {  $(DivHide[i]).hide();}
            for (j = 0; j < DivShow.length; j++) {  $(DivShow[j]).show();}
            ajax_combo3("FeesManagerSave.php","#FeeManager","#DivSession","",".body_overlay","AssignLevel");
        </script> <?
    }
    else
    { ?>
        <script> 
            var DivHide=["#DivSession","DivExamination","DivFaculty","#DivCourceLevel","#DivCource","#DivBranch","#DivExam","#Showinput"];
            for (i = 0; i < DivHide.length; i++) {  $(DivHide[i]).hide();}
        </script><?
    } ?>
    <?
}

if($_REQUEST['spcl_value']=='AssignLevel')
{
    select_session("1","0","","form-control input-sm",$disabled,"",'ajax_combo3("FeesManagerSave.php","#FeeManager","#DivExamination","",".body_overlay","Exam")');
}
if($_REQUEST['spcl_value']=='Exam')
{
    select_exm_def("1",0,"","form-control input-sm",$disabled," where ExmStat='1' and SnNo='$sel_session'",
        'ajax_combo3("FeesManagerSave.php","#FeeManager","#DivFaculty","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    if ($ActionTyp=='fc_id') {
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("FeesManagerSave.php","#FeeManager","#Showinput","",".body_overlay","Showinput")'); 
    }
    else{
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("FeesManagerSave.php","#FeeManager","#DivCourceLevel","",".body_overlay","CoLevel")'); 
    }
    
}
if($_REQUEST['spcl_value']=='CoLevel')
{
    select_level("","1","","","form-control input-sm",$disabled,"","","",'ajax_combo3("FeesManagerSave.php","#FeeManager","#DivCource","",".body_overlay","Course")'); 
   //echo "string";
}
if($_REQUEST['spcl_value']=='Course')
{ ?>
    <label>Cource</label>
    <?
    if ($ActionTyp=='co_id') {
    select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("FeesManagerSave.php","#FeeManager","#Showinput","",".body_overlay","Showinput");',"","","",$compl,$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive);
    }
    else{

    select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("FeesManagerSave.php","#FeeManager","#DivBranch","",".body_overlay","Branch");',"","","",$compl,$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive); 
    }
}
if($_REQUEST['spcl_value']=="Branch")
{ ?>
    <label>Branch</label>
    <?
    select_branch("1","","","form-control input-sm",$disabled,"",'ajax_combo3("FeesManagerSave.php","#FeeManager","#DivExam","",".body_overlay","ExamS");',"",$compl,"1","");
}
if($_REQUEST['spcl_value']=="ExamS")
{ ?>
    <label>Exam</label>
    <?
    select_exam("1","","","form-control input-sm",$disabled," and EmId in (select EmId from Exams where CfCoId='$sel_course' and EntryStat='1')",'ajax_combo3("FeesManagerSave.php","#FeeManager","#Showinput","",".body_overlay","Showinput");',$label,"","1");

}
if($_REQUEST['spcl_value']=="Showinput")
{
?>
<div class="col-md-2 form-group">
    <label>Regular</label><font style="color: red;">*</font>
    <input type="text"  class="form-control input-sm" name="regular">
</div>
<div class="col-md-2 form-group" >
    <label>Non Regular</label><font style="color: red;">*</font>
    <input type="text"  class="form-control input-sm" name="non-regular">
</div>
<div class="col-md-2 form-group" style="padding-top: 25px;">
    <input type="button" class="btn btn-primary btn-sm" name="save" id="save" value="submit">
</div>
<?
}
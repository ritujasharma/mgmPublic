<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];

if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}
if($SpclValue=="Session")
{
    $ArrBlank=["FacId", "sel_level", "sel_course", "sel_branch", "EmId"];
    if($_SESSION['CgId']=='')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($SpclValue=="Faculty")
{
    $ArrBlank=["sel_level", "sel_course", "sel_branch", "EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
        <label style="padding-left:0;" class="control-label" for="textinput">Course Level</label><span style="color:red"> *</span>
    <?
    select_level("","1","","","form-control input-sm",$disabled,"","","",'ajax_combo3("AcdSubTechListSave.php","#AcadTeacher","#DivCourse","",".body_overlay","CoLevel");',$compl,"","","1","1");
}
elseif($SpclValue=="CoLevel")
{
    $ArrBlank=["sel_course", "sel_branch", "EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $condition="where CfLevelId='$sel_level' and CfFcId='$FacId'";
    select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("AcdSubTechListSave.php","#AcadTeacher","#DivBranch","",".body_overlay","Course");',"","","",$compl,$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive);
    $condition="";
}
elseif($SpclValue=="Course")
{
    $ArrBlank=["sel_branch", "EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","","","form-control input-sm",$disabled," ",'ajax_combo3("AcdSubTechListSave.php","#AcadTeacher","#DivExam","",".body_overlay","Branch");',"",$compl,"1","");
}
elseif($SpclValue=="Branch")
{
    $ArrBlank=["EmId"];
    if($_SESSION['CgId']=='')
    {
        array_push($ArrBlank,"sel_college");
    }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","","","form-control input-sm",$disabled," and EmId in (select EmId from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1')",'ajax_combo3("AcdSubTechListSave.php","#AcadTeacher","#AcadSub","",".body_overlay","Exam");',$label,"","1");
}
elseif($SpclValue=="Exam")
{
    select_subject("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AcdSubTechListSave.php","#AcadTeacher","#Sel_College","",".body_overlay","college");');
}
elseif ($SpclValue=='college') 
{
    ?><script>$("#btn_print").prop("disabled",true);
        /* var o = new Option("Other", "OTH");
        /// jquerify the DOM object 'o' so we can use the html method
        $(o).html("Other");
        $("#tch_clg").append(o); */
        
        $("<option value='All'>All Colleges</option>").insertAfter("#sel_college option:first");

    </script>

    <?
    unset($CfCgId);
    $sql_cg="select CfCgId from cocolleges where CfCoId='$m_sel_course' and SnNo='$sel_session' and CfLevelId='$sel_level'";
    $res_sql=fexecute($sql_cg);
    while ($row=farray_fetch($res_sql)) 
    {
        
        $CfCgId[]=$row['CfCgId'];
    }
    select_college("1","","","form-control input-sm",$disabled," where CgId in ( '" . implode($CfCgId, "', '") . "' ) and CfFcId='$FacId' and CfCgAffStat='CA'","",'ajax_combo3("AcdSubTechListSave.php","#AcadTeacher","#ShowTList","",".body_overlay","ShowTList")');
}
elseif($SpclValue=="ShowTList")
{
    if ($sel_subject!='' and $sel_college!='') 
    {
        ?><script type="text/javascript">$("#btn_print").attr("disabled",false); </script> <?
    }
    if ($sel_college=='All') 
    {
        $sql_cg="select CgId from Colleges where CfCgAffTo='1' and CfCgAffStat='CA' and CfFcId='$sel_faculty' and CgId in ( select CfCgId from cocolleges where CfCoId='$m_sel_course' and SnNo='$sel_session' and CfLevelId='$sel_level' ) order by CgCode";
        $res_sql=fexecute($sql_cg);
        while ($row=farray_fetch($res_sql)) 
        {
            $Arrsel_college[]=$row['CgId'];
        }
        foreach ($Arrsel_college as $key => $value) 
        {
            ?> <input type="hidden" name="CgId_arr[]" value="<? echo $value;  ?>"> <?
        }
    }
    else
    {
        ?> <input type="hidden" name="CgId_arr[]" value="<? echo $sel_college;  ?>"> <?
    }
    //require_once("AcdSubTechListTbl.php");
}

?>
<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
$m_sel_course=$StuCoId;
?><script>$(".abc").hide();</script><?
if($SpclValue=='Faculty')
{
    $ArrBlank=["StuCoId", "StuBrId", "StuCgId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $condition="where CfFcId='$StuFacId'";
    select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("ApplyUnivDeptFormSave.php","#ApplyUnivDeptForm","#DivBranch","",".body_overlay","Course");',"","StuCoId","StuCoId",$compl,$IsAcad,$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,"1");
    $condition="";
}
elseif($SpclValue=='Course')
{
    $ArrBlank=["StuBrId", "StuCgId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ApplyUnivDeptFormSave.php","#ApplyUnivDeptForm","#DivCollege","",".body_overlay","Branch")','','','1','StuBrId');
}
elseif($SpclValue=='Branch')
{
    $ArrBlank=["StuCgId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $Condition=" where CfFcId like '%|$StuFacId|%' and CgId in (select CfCgId from cocolleges where SnNo='$StuSnNo' and CfIntkLvl='2' and CfCoId='$StuCoId' and CfBrId='$StuBrId')";
    select_college("1","","","form-control input-sm",$disabled,$Condition,"",'ajax_combo3("ApplyUnivDeptFormSave.php","#ApplyUnivDeptForm","#DivUniversity","",".body_overlay","College");',$compl,$AllId,$AllLabel,$IncludeCgCode,"StuCgId","1");
    $Condition="";
}
elseif($SpclValue=='College')
{
    $ArrBlank=[""];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    $SnSrNo=GetSnSrNo($StuSnNo);
    $MCaptSchmId=get_val("select MCaptSchmId from MarkCaptSchmAssign where SnSrNo<='$SnSrNo' and FcId='$StuFacId' and CfCoId='$StuCoId' and CfBrId='$StuBrId' and AsgnSchmStat='1' and EntryStat='E' order by AsgnSchmId desc limit 1","MCaptSchmId");
    ?><script>$("#MCaptSchmId").val("<? echo $MCaptSchmId; ?>");</script><?

    SelectCodes(" and CdId in (select distinct(QualUniType) from MarkCaptQualMaster where MCaptSchmId='$MCaptSchmId')","1","form-control input-sm","QualUniType",'ajax_combo3("ApplyUnivDeptFormSave.php","#ApplyUnivDeptForm","#DivPattern","",".body_overlay","University")',$compl,"","PRE_UNI");
}
elseif($SpclValue=='University')
{
    $ArrBlank=[""];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    SelectCodes(" and CdId in (select distinct(QualUniType) from MarkCaptQualMaster where MCaptSchmId='$MCaptSchmId')","1","form-control input-sm","QualPattern",'ajax_combo3("ApplyUnivDeptFormSave.php","#ApplyUnivDeptForm","#DivQualification","",".body_overlay","Pattern");',$compl,"","PAT");
}
elseif($SpclValue=='Pattern')
{
    $ArrBlank=[""];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    SelectMarkCaptQualification(" and MCaptSchmId='$MCaptSchmId' and QualUniType='$QualUniType' and QualPattern='$QualPattern'","1","form-control input-sm","QualId",'ajax_combo3("ApplyUnivDeptFormSave.php","#ApplyUnivDeptForm","#SaveMsg","",".body_overlay","Qualification")');
}
elseif($SpclValue=='Qualification')
{
    $ArrBlank=[""];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $QualEndTree=get_val("select QualEndTree from MarkCaptQualMaster where QualId='$QualId' limit 1","QualEndTree");
    if($QualEndTree=="1")
    {
        ?><script>// ajax_combo3("ApplyUnivDeptFormSave.php","#ApplyUnivDeptForm","#SaveMsg","",".body_overlay","QualificationEnd");</script><?
    }
    else
    {
        ?><script>ajax_combo3("ApplyUnivDeptFormSave.php","#ApplyUnivDeptForm","#DivExam","",".body_overlay","QualificationCarry");</script><?
    }
}
elseif($SpclValue=='QualificationEnd')
{
    $ArrBlank=[""];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($SpclValue=='QualificationCarry')
{
    $ArrBlank=[""];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    SelectMarkCaptExam(" and MCaptSchmId='$MCaptSchmId' and QualId='$QualId'","1","form-control input-sm","ExmId",'ajax_combo3("ApplyUnivDeptFormSave.php","#ApplyUnivDeptForm","#SaveMsg","",".body_overlay","Exam")');
}
elseif($SpclValue=='Exam')
{
    $ArrBlank=[""];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ExmEndTree=get_val("select ExmEndTree from MarkCaptQualMaster where QualId='$QualId' limit 1","ExmEndTree");
    if($ExmEndTree=="1")
    {
        ?><script>// ajax_combo3("ApplyUnivDeptFormSave.php","#ApplyUnivDeptForm","#SaveMsg","",".body_overlay","ExamEnd");</script><?
    }
    else
    {
        ?><script>ajax_combo3("ApplyUnivDeptFormSave.php","#ApplyUnivDeptForm","#DivEnterMarks","",".body_overlay","EnterSubrMarks");</script><?
    }
}
elseif($SpclValue=='ExamEnd')
{
    $ArrBlank=[""];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($SpclValue=='EnterSubrMarks')
{
    ?><script>$(".abc").show();</script><?
    require("ApplyUnivDeptFormSubMarks.php"); 
}
// elseif($SpclValue=='ShowList')
// {
//     ?><script>//$(".abc").show();</script><?
//     require("ApplyUnivDeptFormTbl.php");
// }
?>
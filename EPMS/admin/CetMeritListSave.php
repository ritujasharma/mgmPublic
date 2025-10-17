<script>$("#abc").hide();</script>
<?
$ShowHeader='0';
$ShowFooter='0';
require_once("../shared/shared_files.php");
extract($_POST);
$LoginId=$_SESSION['login_id'];
?><script>$("#Entpdf").prop("disabled", true);$("#Entexcl").prop("disabled", true);</script><?
if($_REQUEST['spcl_value']=='td_faculty')
{
    $HtmlArray=['sel_faculty','EntId','CutOffDateType'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("CetMeritListSave.php","#CetMeritList","#td_CetType","",".body_overlay","td_CetType")');
}
elseif($_REQUEST['spcl_value']=='td_CetType')
{
    $HtmlArray=['EntId','CutOffDateType'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    SelectCetType(" FacId='$sel_faculty' and ParentEntId='0'","1","form-control input-sm","EntId",'ajax_combo3("CetMeritListSave.php","#CetMeritList","#ShowStudList","",".body_overlay","ShowStudList")',$compl,"Select CET");
}
elseif($_REQUEST['spcl_value']=='ShowStudList' and $EntId!='')
{
    ?><script>$("#abc").show();$("#Entpdf").prop("disabled", false);$("#Entexcl").prop("disabled", false); </script><?
    include("CetMeritListTbl.php");
}
elseif($_REQUEST['spcl_value']=='GenerateMeritList')
{
    $HtmlArray=['sel_session','sel_faculty','EntId'];
    foreach($HtmlArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }

    $MeritNo=0;
    $SqlGenerateMerit="select MarksId from `CtCetStuMarksMaster` where SnNo='$sel_session' and EntId='$EntId' and EntryStat='1' order by StuMarks desc,Tie1 desc,Tie2 desc,Tie3 desc,Tie4 desc,Tie5 desc, DateOfBirth asc";
    $ResGenerateMerit=fexecute($SqlGenerateMerit);
    while($GetGenerateMerit=farray_fetch($ResGenerateMerit))
    {
        extract($GetGenerateMerit);
        $MeritNo++;
        $SqlUpdMeritNo="update CtCetStuMarksMaster set MeritNo='$MeritNo' where MarksId='$MarksId' limit 1";
        $ResUpdMeritNo=fexecute($SqlUpdMeritNo);
    }

    ?><script>ajax_combo3("CetMeritListSave.php","#CetMeritList","#ShowStudList","",".body_overlay","ShowStudList");</script><?
    if($ResUpdMeritNo)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Merit List Generated Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Generate Merit List...!', 'Red', 'close','','','');
        exit();
    }
}
?>
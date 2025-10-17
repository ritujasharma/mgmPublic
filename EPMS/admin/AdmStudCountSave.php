<?
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
extract($_POST);
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}
/* ?><script>$("#Entpdf").prop("disabled", true);</script><? */
if($_GET['spcl_value']=='Session')
{

    $ValidArray=['ExmId','sel_college','CfCgStat'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AdmStudCountSave.php","#AdmStudFrm","#DivDepartment","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
    $ValidArray=['sel_college','CfCgStat'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }

    ?><label style="padding-left:0;" class="control-label" for="textinput">Department</label><span style="color:red"> *</span><?
    SelectCodes($condition,"1","form-control input-sm","CfCgStat",'ajax_combo3("AdmStudCountSave.php","#AdmStudFrm","#ShowList","",".body_overlay","Department")',"1","",'ClgStat');
}
elseif($_GET['spcl_value']=='Department')
{
    if($_SESSION['CgId']=='')
    {
        $ValidArray=['sel_college'];
        foreach($ValidArray as $HtmlEle)
        {
            ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
        }
        ?><script>ajax_combo3("AdmStudCountSave.php","#AdmStudFrm","#DivCollege","",".body_overlay","ShowCollege");</script>
        <!-- <script>ajax_combo3("AdmStudCountSave.php","#AdmStudFrm","#ShowList","",".body_overlay","ShowList");</script> --><?
    }
    elseif($_SESSION['CgId']!='')
    {
        ?><script>ajax_combo3("AdmStudCountSave.php","#AdmStudFrm","#ShowList","",".body_overlay","ShowList");</script><?
    }
}
elseif($_GET['spcl_value']=='ShowCollege')
{
    $Condition = " where `CfCgStat` LIKE '%|$CfCgStat|%'";
    select_college("1","","","form-control input-sm chosen","",$Condition,"",'ajax_combo3("AdmStudCountSave.php","#AdmStudFrm","#ShowList","",".body_overlay","ShowList");',$compl,"1",$AllLabel,$IncludeCgCode,"","1");
    $Condition="";
}
elseif($_GET['spcl_value']=='ShowList')
{
    /* ?><script>$("#Entpdf").prop("disabled", false);</script><? */
   // require_once("AdmStudCountTbl.php");
   if($sel_college!='' or $ExmId!='')
   {
    require_once("AdmStudCountSumry.php");
   }

}
?>
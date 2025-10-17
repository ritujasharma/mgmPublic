<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId'];
}
if($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","AnsChildEsId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ThirdEvlReportSave.php","#ThirdEvlRpt","#TdFaculty","",".body_overlay","Faculty")','','1');
    exit();
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","AnsChildEsId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ThirdEvlReportSave.php","#ThirdEvlRpt","#TdCourse","",".body_overlay","Course")',"","","","1");
}
elseif($_REQUEST['spcl_value']=='Course')
{
    $ArrBlank=["sel_course","sel_branch","EmId","AnsChildEsId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","chosen form-control input-sm",$disabled,'ajax_combo3("ThirdEvlReportSave.php","#ThirdEvlRpt","#TdBranch","",".body_overlay","branch")','','','','1'); 
}
elseif($_REQUEST['spcl_value']=='branch')
{
    $ArrBlank=["sel_branch","EmId","AnsChildEsId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ThirdEvlReportSave.php","#ThirdEvlRpt","#TdExam","",".body_overlay","Exam")','','1'); 
}
elseif($_REQUEST['spcl_value']=='Exam')
{
    $ArrBlank=["EmId","AnsChildEsId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,' AND EmVal IN ("7","8")','ajax_combo3("ThirdEvlReportSave.php","#ThirdEvlRpt","#TdSubDetails","",".body_overlay","Subject")',$label,$value,$IsLabel,"1",""); 
}
elseif($_REQUEST['spcl_value']=='Subject')
{
    $ArrBlank=["AnsChildEsId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
    <lable><b>Subject Details<font color='red'> *</font></b></label>
    <select name="AnsChildEsId" id="AnsChildEsId" class="form-control input-sm" onchange='' style="margin-top:5px;">
        <option value="">Select</option>
        <?php
        $SqlExamSubIsAns="select EsId, EsPSubId from ExamSub where EsEmId='$EmId' and CfIsAns='1' and EntryStat='1'";
        $ResExamSubIsAns=fexecute($SqlExamSubIsAns);
        while($GetExamSubIsAns=farray_fetch($ResExamSubIsAns))
        {
            extract($GetExamSubIsAns);
            $SingleChildEsId=GetChildEsId($EsId);
            $SingleChildEsNm=GetMasterName('ExamSub',$EsPSubId)."|".implode("|",GetHeaderName($SingleChildEsId,'','1'));
            ?><option value="<?php echo $SingleChildEsId; ?>"><?php echo $SingleChildEsNm; ?></option><?php
        } 
        ?>
    </select>
    <?php
}//ajax_combo3("ThirdEvlReportSave.php","#ThirdEvlRpt","#ShowData","",".body_overlay")
elseif($_REQUEST['spcl_value']=='ShowData')
{
    $ArrBlank=["sel_session","ExmId","sel_faculty","sel_course","sel_branch","EmId","AnsChildEsId"];
    foreach($ArrBlank as $Element)
    {
    	if ($$Element=='')
    	{
    		new_alert('fa fa-warning', 'WARNING', 'Please Select All Fields..!', 'Red', 'close','','',$Element);
        	exit();
    	}
    }
    include("ThirdEvlReportTbl.php");
}
?>
<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$loginId=$_SESSION['login_id'];

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_college","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ThfMasterSave.php","#GraceMaster","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ThfMasterSave.php","#GraceMaster","#TdCourse","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("ThfMasterSave.php","#GraceMaster","#TdBranch","",".body_overlay","Course2")');
}



if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ThfMasterSave.php","#GraceMaster","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ThfMasterSave.php","#GraceMaster","#ShowData","",".body_overlay","ShowData")');
}

if($_REQUEST['spcl_value']=='ShowData')
{
    ?><script>$(".abc").hide();</script><?
    if($EmId!="")
    {
        ?><script>$(".abc").show();</script><?
        require("ThFMasterTbl.php");
    }
}

if($_REQUEST['spcl_value']=='SaveGraceConfig')
{
    if(sizeof($GraceId)!=1)
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Only One Subject To Apply THF...!', 'red', 'close');
        exit();
    }
    elseif($ThfMarks==0)
    {
        new_alert('fa fa-warning', 'WARNING', 'THF Marks Should Be Non Zero...!', 'red', 'close');
        exit();
    }

    $EsId=$GraceId[0];
    $ThfEsCount=sizeof($GraceId);
    $ThfEsId="|".implode("|",$GraceId)."|";
    $ExmSrNo=GetExmSrNo($ExmId);
    $GroupMasters=GroupDetails($sel_session,$ExmId,$ExmSrNo,$EmId);
    $ArrayOfSubIntExtId=SubjectIntExtId($EmId,'E');

    $ConditionOfThf=" and EfThfFlag='0'";
    $IdOfThfConfigExmForm=$IdOfThfConfig=ThfConfiguration($ExmId,$EmId,$ThfEsCount,$ThfEsId,$ThfMarks,$ThfMarksComb,$ThfDesc,'1',$loginId,'E',$CurrentTime);
    if($ThfMarks<0)
    {
        $CondThfMarks=abs($ThfMarks);
        $IdOfThfConfig=ThfConfiguration($ExmId,$EmId,$ThfEsCount,$ThfEsId,$CondThfMarks,$ThfMarksComb,$ThfDesc,'1',$loginId,'E',$CurrentTime);
        $IdOfThfConfigExmForm=0;
        $ConditionOfThf=" and EfThfFlag='$IdOfThfConfig'";
    }

    $GetExtId=get_val("select EsId from ExamSub where EsType='E' and EsThPr='EX' and EsParent='$EsId' and EsPSubId='$EsId' limit 1","EsId");    
    $GetThExtId=get_val("select EsId from ExamSub where EsType='H' and EsThPr='TH' and EsParent='$GetExtId' and EsPSubId='$EsId' limit 1","EsId");
    $ChildEsId=GetChildEsId($GetThExtId);
    $SqlExamForms="select EfId, AfId, EfRgId, EfCgId from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and ResProStat='1' and EfResult='F' $ConditionOfThf";
    $ResExamForms=fexecute($SqlExamForms);
    while($GetExamForms=farray_fetch($ResExamForms))
    {
        extract($GetExamForms);
        $SqlExtThMarks="select SnNo, SnSrNo, ExmId, EmId, EsId, ObtMarks, PassMarks, MaxMarks from CtStuMarksMaster where ExmId='$ExmId' and EsId IN ( '" . implode($GraceId, "', '") . "' ) and ChildEsId='$ChildEsId' order by MarksId desc limit 1";
        $ResExtThMarks=fexecute($SqlExtThMarks);
        $GetExtThMarks=farray_fetch($ResExtThMarks);
        extract($GetExtThMarks);
        
        $FinalMarks=$ObtMarks+$ThfMarks;
        if($MaxMarks>=$FinalMarks)
        {
            if($PassMarks>$FinalMarks) { $PassFailStat='0'; }
            else { $PassFailStat='1'; }

            //Function To Insert Student Marks...
            $ResInsCtStuMarkEntry=InsertMarks($SnNo, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $EsId, $ChildEsId, $ChildSeq, $EfCgId, $EfRgId, $AfId, $EfId, $FinalMarks, $PassMarks, $MaxMarks, $Grace, $PassFailStat, '-1', $TimeStamp,$ThfMarks);
            
            //Function to club the marks to upper head
            MarksCalculation($SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$EsId,$GetThExtId,$ChildEsId,$EfRgId,$AfId,$EfId,$EfCgId,$CurrentTime,'-1',$GroupMasters,'I',$ArrayOfSubIntExtId);

            //Update ExamForms
            $SqlUpdExmForm="update ExamForms set EfThfFlag='$IdOfThfConfigExmForm' where EfId='$EfId' limit 1";
            $ResUpdExmForm=fexecute($SqlUpdExmForm);
        }
    }

    if($ResUpdExmForm and $ThfMarks>0)
    {
        new_alert('fa fa-check', 'SUCCESS', 'THF Marks Added Successfully...!', 'Green', 'close');
        exit();
    }
    elseif($ResUpdExmForm and $ThfMarks<0)
    {
        new_alert('fa fa-check', 'SUCCESS', 'THF Marks Removed Successfully...!', 'Green', 'close');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Add THF Marks...!', 'Red', 'close');
        exit();
    }
}
?>
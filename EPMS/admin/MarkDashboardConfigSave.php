<?
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

$ShowStudListFunc='ajax_combo3("MarkDashboardConfigSave.php","#MarksDashboard","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("MarkDashboardConfigSave.php","#MarksDashboard","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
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
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("MarkDashboardConfigSave.php","#MarksDashboard","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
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
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("MarkDashboardConfigSave.php","#MarksDashboard","#TdCourse","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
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
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("MarkDashboardConfigSave.php","#MarksDashboard","#TdBranch","",".body_overlay","Course2")');
}



if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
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
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("MarkDashboardConfigSave.php","#MarksDashboard","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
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
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("MarkDashboardConfigSave.php","#MarksDashboard","#ShowData","",".body_overlay","ShowData")');
}

if($_REQUEST['spcl_value']=='ShowData')
{
    ?><script>$(".abc").show();</script><?
    include("MarksDashboardConfigTbl.php");
}

if($_REQUEST['spcl_value']=='SaveMarks')
{
    $ExmSrNo=GetExmSrNo($ExmId);

    $SqlDelete="Delete from CtMarksDashSeq where ExmId='$ExmId' and EmId='$EmId'";
    $ResDelete=fexecute($SqlDelete);

    $CheckBoxArrayIndex=0;
    foreach($HeadId as $Index => $HeadIds)
    {
        $MarkTypes=$MarkType[$Index];
        $CaptNames=$CaptName[$Index];
        $HeadNames=$HeadName[$Index];
        $DashSeqValues=$DashSeqValue[$Index];
        $MarkSeqValues=$MarkSeqValue[$Index];
        $MinMarks=$HeadMinMarks[$Index];
        $MaxMarks=$HeadMaxMarks[$Index];
        $EsId=$EsIdArr[$Index];
        
        $SubjectCreditV=$SubjectCredit[$HeadIds];
        $ObtCreditV=$ObtCredit[$HeadIds];
        $GradePointV=$GradePoint[$HeadIds];
        $GradeNameV=$GradeName[$HeadIds];
        $GradeDescV=$GradeDesc[$HeadIds];

        $ExtraInfo=json_encode(array("SubjectCredit"=>$SubjectCreditV,"ObtCG"=>$ObtCreditV,"GradePoints"=>$GradePointV,"GradeName"=>$GradeNameV,"GradeDesc"=>$GradeDescV));

        $SqlSaveSequence="insert into `CtMarksDashSeq`(`ExmId`, `ExmSrNo`, `EmId`, `EsId`, `MarkType`, `HeadId`, `DashSeqId`, `MarkSeqId`, `Caption`,`MaxMarks`, `MinMarks`, `ExtraInfo`) VALUES ('$ExmId','$ExmSrNo','$EmId','$EsId','$MarkTypes','$HeadIds','$DashSeqValues','$MarkSeqValues','$CaptNames','$MaxMarks','$MinMarks','$ExtraInfo')";
        $Result=fexecute($SqlSaveSequence);
        $CheckBoxArrayIndex++;
    }
    new_alert('fa fa-check', 'SUCCESS', 'Dashboard Configuration Saved Successfully...!', 'Green', 'close');
    ?><script>$(".abc").show();</script><?
    include("MarksDashboardConfigTbl.php");
}
?>
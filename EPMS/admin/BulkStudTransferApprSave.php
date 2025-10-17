<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();$("#TotalCount").hide(); </script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","SelSourceCollege","SelDestinationCollege"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("BulkStudTransferApprSave.php","#BulkStudTrans","#TdFaculty","",".body_overlay","ExamName")',"1");
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();$("#TotalCount").hide();</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","SelSourceCollege","SelDestinationCollege"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("BulkStudTransferApprSave.php","#BulkStudTrans","#TdCourse","",".body_overlay","Faculty")',"","","","1");
}


if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();$("#TotalCount").hide();</script><?
    $ArrBlank=["sel_course","sel_branch","SelSourceCollege","SelDestinationCollege"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("BulkStudTransferApprSave.php","#BulkStudTrans","#TdBranch","",".body_overlay","Branch")',"","","","1");
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();$("#TotalCount").hide();</script><?
    $ArrBlank=["sel_branch","SelSourceCollege","SelDestinationCollege"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("BulkStudTransferApprSave.php","#BulkStudTrans","#TdSourceCollege","",".body_overlay","SourceCollege")',"","1");
}

if($_REQUEST['spcl_value']=='SourceCollege')
{
    ?><script>$(".abc").hide();$("#TotalCount").hide();</script><?
    $ArrBlank=["SelSourceCollege","SelDestinationCollege"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    select_college("1","","","form-control input-sm chosen",$disabled,$condition,"Source College",'ajax_combo3("BulkStudTransferApprSave.php","#BulkStudTrans","#TdDestinationCollege","",".body_overlay","Destinationcollege")',"1","","","","SelSourceCollege");
}

if($_REQUEST['spcl_value']=='Destinationcollege')
{
    ?><script>$(".abc").hide();$("#TotalCount").hide();</script><?
    $ArrBlank=["SelDestinationCollege"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course') and CgId!='$SelSourceCollege'";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course') and CgId!='$SelSourceCollege' ";
    }
   select_college("1","","","form-control input-sm chosen",$disabled,$condition,"Destination College",'ajax_combo3("BulkStudTransferApprSave.php","#BulkStudTrans","#StudentAttendList","",".body_overlay","ShowStudList")',"1","","","","SelDestinationCollege");
}

if($_REQUEST['spcl_value']=='ShowStudList')
{
    if ($SelDestinationCollege!='') 
    {
        ?><script>$(".abc").show();</script><?
    }
    else{
        ?><script>$(".abc").hide();</script><?
    }
    
    require("BulkStudTransferApprTbl.php");
}
if ($_REQUEST['spcl_value']=='TransferStudent') 
{
    $ValidArray=['sel_session','sel_faculty','sel_course','sel_branch','SelSourceCollege','SelDestinationCollege'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select Field...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    if (empty($RgNos)) 
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select AnyOne CheckBox..!', 'Red', 'close','','','','');
        exit();
    }
    foreach ($RgNos as $key => $SingleRgNo) 
    {
        $FormNo=$_POST['FormNo_'.$SingleRgNo];
        $EmId=$_POST['EmId_'.$SingleRgNo];
        $StuInsert="update `StuClgTransfer` set EntryStat='E', ApprovedBy='$login_id', ApprovedOn='$CurrentTime' where RgNo='$SingleRgNo' and EntryStat='N' and SnNo='$sel_session' and SrcCgId='$SelSourceCollege' and DstCgId='$SelDestinationCollege' and FormNo='$FormNo' and EmId='$EmId'";
        $ResInsert=fexecute($StuInsert);

        if ($ResInsert) 
        {
            $UpdateTabStuAcademic="update TabStuAcademic set StuAcadCgId='$SelDestinationCollege' where StuRgNo='$SingleRgNo' and StuAcadFacId='$sel_faculty' and StuAcadCoId='$sel_course' and StuAcadBrId='$sel_branch' and StuStat='1' and StuAcadEmId in ( '" . implode($ArrEmId, "', '") . "' ) and StuAcadCgId='$SelSourceCollege'";
            $ResTabStuAcademic=fexecute($UpdateTabStuAcademic);

            $UpdateIcrregnform="update icrregnforms set CgId='$SelDestinationCollege' where RgNo='$SingleRgNo' and CgId='$SelSourceCollege' and CfFcId='$sel_faculty' and CfCoId='$sel_course' and EmId in ( '" . implode($ArrEmId, "', '") . "' )";
            $ResIcrregnform=fexecute($UpdateIcrregnform);

            $UpdCtStuWrkElgMaster="update CtStuWrkFlwElgMaster set CgId='$SelDestinationCollege' where RgNo='$SingleRgNo' and CgId='$SelSourceCollege' and EmId in ( '" . implode($ArrEmId, "', '") . "' ) and ElgStat='1'";
            $ResCtStuWrk=fexecute($UpdCtStuWrkElgMaster);

            $CtAdmsnForm="update CtAdmsnForm set CgId='$SelDestinationCollege' where RgNo='$SingleRgNo' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CgId='$SelSourceCollege' and EmId in ( '" . implode($ArrEmId, "', '") . "' ) ";
            $ResCtAdmsnForm=fexecute($CtAdmsnForm);

            $ExamForms="update ExamForms set EfCgId='$SelDestinationCollege' where EfRgId='$SingleRgNo' and EfCgId='$SelSourceCollege' and EfStrId='$sel_branch' and EfEmId  in ( '" . implode($ArrEmId, "', '") . "' )";
            $ResExamForms=fexecute($ExamForms);

            $ExamFormsPreReval="update ExamFormsPreReval set EfCgId='$SelDestinationCollege' where EfRgId='$SingleRgNo' and EfCgId='$SelSourceCollege' and EfStrId='$sel_branch' and EfEmId  in ( '" . implode($ArrEmId, "', '") . "' )";
            $ResExamFormsPreReval=fexecute($ExamFormsPreReval);

            $CtStuMarksMaster="update CtStuMarksMaster set CgId='$SelDestinationCollege' where RgNo='$SingleRgNo' and CgId='$SelSourceCollege' and EmId in ( '" . implode($ArrEmId, "', '") . "' )";
            $ResCtStuMarksMaster=fexecute($CtStuMarksMaster);

            $CtStuMarksMasterLog="update CtStuMarksMasterLog set CgId='$SelDestinationCollege' where RgNo='$SingleRgNo' and CgId='$SelSourceCollege' and EmId in ( '" . implode($ArrEmId, "', '") . "' )";
            $ResCtStuMarksMasterLog=fexecute($CtStuMarksMasterLog);

            $CtStuMarksMasterPreReval="update CtStuMarksMasterPreReval set CgId='$SelDestinationCollege' where RgNo='$SingleRgNo' and CgId='$SelSourceCollege' and EmId in ( '" . implode($ArrEmId, "', '") . "' )";
            $ResCtStuMarksMasterPreReval=fexecute($CtStuMarksMasterPreReval);

            $CtStuMarksMasterPostReval="update CtStuMarksMasterPostReval set CgId='$SelDestinationCollege' where RgNo='$SingleRgNo' and CgId='$SelSourceCollege' and EmId in ( '" . implode($ArrEmId, "', '") . "' )";
            $ResCtStuMarksMasterPostReval=fexecute($CtStuMarksMasterPostReval);

            $CtStuAtendMaster="update CtStuAtendMaster set CgId='$SelDestinationCollege' where RgNo='$SingleRgNo' and CgId='$SelSourceCollege' and EmId in ( '" . implode($ArrEmId, "', '") . "' )";
            $ResCtStuAtendMaster=fexecute($CtStuAtendMaster);

        }

    }

    ?><script>
        ajax_combo3("BulkStudTransferApprSave.php","#BulkStudTrans","#StudentAttendList","",".body_overlay","ShowStudList");
    </script><?

    new_alert('fa fa-check', 'SUCCESS', 'Student Transfer Successfully...!', 'Green', 'close');
    exit();
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
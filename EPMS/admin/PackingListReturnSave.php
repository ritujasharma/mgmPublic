<?
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
extract($_POST);

?><script>$("#Entpdf").prop("disabled", true);</script><?

if($_GET['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId", "sel_center", "sel_exam_date", "QpAnsMType", "QpAnsMBuffer", "QpAnsMTransport", "QpAnsMVehNo","QpAnsMVehType", "QpAnsMRmk", "QpAnsMChallDt"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("PackingListReturnSave.php","#ReturnPcklistFrm","#DivCenter","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_center", "sel_exam_date", "QpAnsMType", "QpAnsMBuffer", "QpAnsMTransport", "QpAnsMVehNo","QpAnsMVehType", "QpAnsMRmk", "QpAnsMChallDt"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_center("1","1","","form-control input-sm",""," where CgId IN(select CgId from ". TABLE_ASSIGN_COLLEGE ." where ExmId='$ExmId')",'ajax_combo3("PackingListReturnSave.php","#ReturnPcklistFrm","#DivExamDate","",".body_overlay","Center")',"1");
}
elseif($_GET['spcl_value']=='Center')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_exam_date", "QpAnsMType", "QpAnsMBuffer", "QpAnsMTransport", "QpAnsMVehNo","QpAnsMVehType", "QpAnsMRmk", "QpAnsMChallDt"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    if (EXM_TIME_TBL_MODE=='Traditional') 
    {
        select_ExamTimeDate("1","1","","form-control input-sm","","","",'ajax_combo3("PackingListReturnSave.php","#ReturnPcklistFrm","#SaveMsg","",".body_overlay","ExamDate")',"","");
    }
    else
    {
        select_ExamDate("1","1","","form-control input-sm","","","",'ajax_combo3("PackingListReturnSave.php","#ReturnPcklistFrm","#SaveMsg","",".body_overlay","ExamDate")');
    }
}
elseif($_GET['spcl_value']=='ExamDate')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["QpAnsMType", "QpAnsMBuffer", "QpAnsMTransport", "QpAnsMVehNo","QpAnsMVehType", "QpAnsMRmk", "QpAnsMChallDt"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($_GET['spcl_value']=='PackageType')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["QpAnsMBuffer", "QpAnsMTransport", "QpAnsMVehNo","QpAnsMVehType", "QpAnsMRmk", "QpAnsMChallDt"];
    foreach($ArrBlank as $Element)
    {
        ?>
        <script>$("#<?echo $Element;?>").val("");</script>
        <?
    }

    $GetQpAnsMId = get_val("select QpAnsMId from `ExmQpAnsMaster` where SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and QpAnsMType='$QpAnsMType' and QpAnsMExamDt='$sel_exam_date' and QpAnsMStat='1' and EntryStat='E' limit 1","QpAnsMId");
    ///$SqlExmQpAnsMaster="select * from `ExmQpAnsMaster` where SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and EmId='$EmId' and QpAnsMType='$QpAnsMType' and QpAnsMStat='1' and EntryStat='E' limit 1";
    ///if(!empty($QpAnsMType) and !empty($sel_center))
    if($GetQpAnsMId!="" and $QpAnsMType!="" and $sel_center!="")
    {
        $SqlRouteMaster = "SELECT * FROM `RouteMaster` WHERE `RouteCgId`like'%$sel_center%' and `RouteStat`='1' and `EntryStat`='E'";
        $ResRouteMaster=fexecute($SqlRouteMaster);
        $DataRouteMaster=farray_fetch($ResRouteMaster);
        extract($DataRouteMaster);
        $QpAnsMTransport = $RouteIncName;
        $QpAnsMVehNo = $RouteVehNo;
        $QpAnsMRmk = $RouteRmk;

        $SqlExmQpAnsMaster="select * from `ExmQpAnsMaster` where SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and QpAnsMType='$QpAnsMType' and QpAnsMExamDt='$sel_exam_date' and QpAnsMStat='1' and QpAnsMStat='1' and EntryStat='E' limit 1";
        $ResExmQpAnsMaster=fexecute($SqlExmQpAnsMaster);
        $DataExmQpAnsMaster=farray_fetch($ResExmQpAnsMaster);
        extract($DataExmQpAnsMaster);
        $ValidArray=["QpAnsMId","QpAnsMBuffer","QpAnsMTransport","QpAnsMVehNo","QpAnsMVehType","QpAnsMRmk", "QpAnsMChallDt"];
        foreach($ValidArray as $SingleField)
        {
            ?><script>$("#<? echo $SingleField; ?>").val("<? echo $$SingleField; ?>");</script><?
        }
    }
    ?>
    <script>ajax_combo3("PackingListReturnSave.php","#ReturnPcklistFrm","#ShowList","",".body_overlay","ShowList");</script>
    <?
}
elseif($_GET['spcl_value']=='ShowList')
{
    ?><script>$("#Entpdf").prop("disabled", false);$(".abc").hide();</script><?
    if($QpAnsMType!='')
    {
        ?><script>$(".abc").show();</script><?
        require_once("PackingListReturnTbl.php");
    }
}
elseif($_GET['spcl_value']=='Save')
{
    foreach ($ArrPaper as $key => $SinglePprId) 
    {
        $SinglePprId;
        $SingleEsId = $ArrEsId[$key];
        $SingleEmId = $ArrEmId[$key];
        $SingleEsPprId = $SingleEsId."_".$SinglePprId;//subid + paperid

        $QpAnsBunddleUsed=$_REQUEST['BunddleUsed_'.$SingleEsPprId];
        $QpAnsBunddleUnUsed=$_REQUEST['BunddleUnUsed_'.$SingleEsPprId];

        $OldQpAnsBunddleUsed=$_REQUEST['OldUsed_'.$SingleEsPprId];
        $OldQpAnsBunddleUnUsed=$_REQUEST['OldUnused_'.$SingleEsPprId];

        if($QpAnsBunddleUsed!=$OldQpAnsBunddleUsed or $QpAnsBunddleUnUsed!=$OldQpAnsBunddleUnUsed)
        {
            $QpAnsId=get_val("select QpAnsId from ExmQpAnsChild where QpAnsMId='$QpAnsMId' and EmId='$SingleEmId' and EsId='$SingleEsId' and Paper ='$SinglePprId' and QpAnsStat='1' and EntryStat='E' limit 1","QpAnsId");
            if($QpAnsId!='')
            {
                $UpdExmQpAnsChild="UPDATE ExmQpAnsChild SET QpAnsBundUsed ='$QpAnsBunddleUsed' ,  QpAnsBundUnUsed ='$QpAnsBunddleUnUsed' WHERE QpAnsId='$QpAnsId' LIMIT 1";
                $ResUpdExmQpAnsChild=fexecute($UpdExmQpAnsChild);
            }
        }
    }

    if($ResUpdExmQpAnsChild)
    {
        $ArrBlank=["QpAnsMType", "QpAnsMBuffer", "QpAnsMTransport", "QpAnsMVehNo","QpAnsMVehType", "QpAnsMRmk", "QpAnsMChallDt"];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
        ?>
        <script>
            ajax_combo3("PackingListReturnSave.php","#ReturnPcklistFrm","#ShowList","",".body_overlay","ShowList");
        </script>
        <?

        new_alert('fa fa-check', 'Success', 'Return Answersheet Packing Details Saved Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Save Return Answersheet Packing Details...!', 'Red', 'close','','','','');
        exit();
    }
}
?>
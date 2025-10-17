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
    $ArrBlank=["ExmId", "sel_center", "sel_faculty", "sel_course", "sel_branch", "EmId", "QpAnsMType", "QpAnsMBuffer", "QpAnsMTransport", "QpAnsMVehNo","QpAnsMVehType", "QpAnsMRmk", "QpAnsMChallDt"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("BunddlePaperSave.php","#BndlPprFrm","#DivCenter","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_center", "sel_faculty", "sel_course", "sel_branch", "EmId", "QpAnsMType", "QpAnsMBuffer", "QpAnsMTransport", "QpAnsMVehNo","QpAnsMVehType", "QpAnsMRmk", "QpAnsMChallDt"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_center("1","1","","form-control input-sm",""," where CgId IN(select CgId from ". TABLE_ASSIGN_COLLEGE ." where ExmId='$ExmId')",'ajax_combo3("BunddlePaperSave.php","#BndlPprFrm","#DivFaculty","",".body_overlay","Center")',"1");
}
elseif($_GET['spcl_value']=='Center')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_faculty", "sel_course", "sel_branch", "EmId", "QpAnsMType", "QpAnsMBuffer", "QpAnsMTransport", "QpAnsMVehNo","QpAnsMVehType", "QpAnsMRmk", "QpAnsMChallDt"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("BunddlePaperSave.php","#BndlPprFrm","#DivCourse","",".body_overlay","Faculty")',"","","","1");
}
elseif($_GET['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_course", "sel_branch", "EmId", "QpAnsMType", "QpAnsMBuffer", "QpAnsMTransport", "QpAnsMVehNo","QpAnsMVehType", "QpAnsMRmk", "QpAnsMChallDt"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("BunddlePaperSave.php","#BndlPprFrm","#DivBranch","",".body_overlay","Course")',"","","","1");
}
elseif($_GET['spcl_value']=='Course')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_branch", "EmId", "QpAnsMType", "QpAnsMBuffer", "QpAnsMTransport", "QpAnsMVehNo","QpAnsMVehType", "QpAnsMRmk", "QpAnsMChallDt"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("BunddlePaperSave.php","#BndlPprFrm","#DivExam","",".body_overlay","Branch")',"","1");
}
elseif($_GET['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["EmId", "QpAnsMType", "QpAnsMBuffer", "QpAnsMTransport", "QpAnsMVehNo","QpAnsMVehType", "QpAnsMRmk", "QpAnsMChallDt"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exam("1","","","form-control input-sm","","",'ajax_combo3("BunddlePaperSave.php","#BndlPprFrm","#SaveMsg","",".body_overlay","Exam")',"","","","1");
}
elseif($_GET['spcl_value']=='Exam')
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
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    if(!empty($QpAnsMType) and !empty($sel_center))
    {
        $SqlExmQpAnsMaster="select * from `ExmQpAnsMaster` where SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and EmId='$EmId' and QpAnsMType='$QpAnsMType' and QpAnsMStat='1' and EntryStat='E' limit 1";
        $ResExmQpAnsMaster=fexecute($SqlExmQpAnsMaster);
        $DataExmQpAnsMaster=farray_fetch($ResExmQpAnsMaster);
        extract($DataExmQpAnsMaster);

        $ValidArray=["QpAnsMId","QpAnsMBuffer","QpAnsMTransport","QpAnsMVehNo","QpAnsMVehType","QpAnsMRmk", "QpAnsMChallDt"];
        foreach($ValidArray as $SingleField)
        {
            ?><script>$("#<? echo $SingleField; ?>").val("<? echo $$SingleField; ?>");</script><?
        }
    }

    ?><script>ajax_combo3("BunddlePaperSave.php","#BndlPprFrm","#ShowList","",".body_overlay","ShowList");</script><?
}
elseif($_GET['spcl_value']=='ShowList')
{
    ?><script>$("#Entpdf").prop("disabled", false);$(".abc").hide();</script><?
    if($QpAnsMType!='')
    {
        ?><script>$(".abc").show();</script><?
        require_once("BunddlePaperTbl.php");
    }
}
elseif($_GET['spcl_value']=='Save')
{
    $ValidArray=["sel_session", "ExmId", "sel_center", "sel_faculty", "sel_course", "sel_branch", "EmId", "QpAnsMType", "QpAnsMBuffer", "QpAnsMTransport", "QpAnsMVehNo","QpAnsMVehType", "QpAnsMRmk", "QpAnsMChallDt"];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }

    $QpAnsMId=get_val("select QpAnsMId from `ExmQpAnsMaster` where SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and EmId='$EmId' and QpAnsMType='$QpAnsMType' and QpAnsMStat='1' and EntryStat='E' limit 1","QpAnsMId");
    if($QpAnsMId=="")
    {
        $OldCounter = get_val("SELECT Counter FROM `counter` WHERE `CounterFor`='PackTypChallan'","Counter");
        $NewCounter = $OldCounter+1;
        $QpAnsMChallNo = rand()."_".$NewCounter;

        $InsExmQpAnsMaster="INSERT INTO `ExmQpAnsMaster`(`SnNo`, `ExmId`, `CgId`, `EmId`, `QpAnsMType`, `QpAnsMBuffer`, `QpAnsMTransport`, `QpAnsMVehNo`, `QpAnsMVehType`, `QpAnsMRmk`,`QpAnsMChallDt`,`QpAnsMChallNo`, `QpAnsMStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$sel_session', '$ExmId', '$sel_center', '$EmId', '$QpAnsMType', '$QpAnsMBuffer', '$QpAnsMTransport', '$QpAnsMVehNo', '$QpAnsMVehType', '$QpAnsMRmk','$QpAnsMChallDt','$QpAnsMChallNo', '1', 'E', '$login_id', '$CurrentTime')";
        $ResExmQpAnsMaster=fexecute($InsExmQpAnsMaster);
        if ($ResExmQpAnsMaster) 
        {
            new_alert('fa fa-check', 'Success', 'Master Details Saved Successfully...!', 'Green', 'close','','','','');
        }
        $QpAnsMId=$conn->insert_id;
        $UpdCounter = "UPDATE Counter set Counter ='$NewCounter' where `CounterFor`='PackTypChallan'";
        $ResUpdCounter=fexecute($UpdCounter);
    }
    else
    {
        $UpdExmQpAnsMaster="UPDATE `ExmQpAnsMaster` SET QpAnsMBuffer='$QpAnsMBuffer', QpAnsMTransport='$QpAnsMTransport', QpAnsMVehNo='$QpAnsMVehNo', QpAnsMVehType='$QpAnsMVehType', QpAnsMRmk='$QpAnsMRmk',QpAnsMChallDt='$QpAnsMChallDt' WHERE QpAnsMId='$QpAnsMId' LIMIT 1";
        $ResExmQpAnsMaster=fexecute($UpdExmQpAnsMaster);
    }

    foreach ($ArrPaper as $key => $SinglePprId) 
    {
        $SinglePprId;
        $SingleEsId = $ArrEsId[$key];
        $SingleEmId = $ArrEmId[$key];
        $SingleEsPprId = $SingleEsId."_".$SinglePprId;//subid + paperid
        $BffStudCount=$_REQUEST['BffStudentCount_'.$SingleEsPprId];
        $StudCount=$_REQUEST['StuCnt_'.$SingleEsPprId];
        $QpAnsBundSrFrm=$_REQUEST['FrmSrNo_'.$SingleEsPprId];
        $QpAnsBundSrTo=$_REQUEST['ToSrNo_'.$SingleEsPprId];
        $OldQpAnsBundSrFrm=$_REQUEST['OldFrmSrNo_'.$SingleEsPprId];
        $OldQpAnsBundSrTo=$_REQUEST['OldToSrNo_'.$SingleEsPprId];

        unset($ArrBundleSize); unset($ArrBundleSizeVal); unset($ArrOldBundleSizeVal);
        foreach($ArrCdId as $Key2 => $SingleCdId)
        {
            $ArrBundleSize[]=$BundleSize=$ArrCdDesc[$Key2];
            
            $InpBunddleSize = 'B_'.$BundleSize."_".$SingleEsPprId;
            $BundleSizeVal=$_REQUEST[$InpBunddleSize];
            if($BundleSizeVal==''){$BundleSizeVal=0;}
            $ArrBundleSizeVal[]=$BundleSizeVal;

            $OldInpBunddleSize = 'OldB_'.$BundleSize."_".$SingleEsPprId;
            $OldBundleSizeVal=$_REQUEST[$OldInpBunddleSize];
            if($OldBundleSizeVal==''){$OldBundleSizeVal=0;}
            $ArrOldBundleSizeVal[]=$OldBundleSizeVal;
        }

        $QpAnsBundType="|".implode("|",$ArrBundleSize)."|";
        $QpAnsBundCount="|".implode("|",$ArrBundleSizeVal)."|";
        $OldQpAnsBundCount="|".implode("|",$ArrOldBundleSizeVal)."|";

        if($QpAnsBundSrFrm!=$OldQpAnsBundSrFrm or $QpAnsBundSrTo!=$OldQpAnsBundSrTo or $QpAnsBundCount!=$OldQpAnsBundCount)
        {
            $QpAnsId=get_val("select QpAnsId from ExmQpAnsChild where QpAnsMId='$QpAnsMId' and EmId='$SingleEmId' and EsId='$SingleEsId' and Paper ='$SinglePprId' and QpAnsStat='1' and EntryStat='E' limit 1","QpAnsId");
            if($QpAnsId!='')
            {
                $UpdExmQpAnsChild="UPDATE ExmQpAnsChild SET QpAnsStat='0' WHERE QpAnsId='$QpAnsId' LIMIT 1";
                $ResUpdExmQpAnsChild=fexecute($UpdExmQpAnsChild);
            }

            $InsExmQpAnsChild="INSERT INTO `ExmQpAnsChild`(`QpAnsMId`, `SnNo`, `ExmId`, `CgId`, `EmId`, `EsId`,`Paper`, `StudCount`, `BufferValue`, `QpAnsType`, `QpAnsBundType`, `QpAnsBundCount`, `QpAnsBundSrFrm`, `QpAnsBundSrTo`, `QpAnsStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$QpAnsMId', '$sel_session', '$ExmId', '$sel_center', '$SingleEmId', '$SingleEsId','$SinglePprId', '$StudCount', '$BffStudCount', '$QpAnsMType', '$QpAnsBundType', '$QpAnsBundCount', '$QpAnsBundSrFrm', '$QpAnsBundSrTo', '1', 'E', '$login_id', '$CurrentTime')";
            $ResExmQpAnsChild=fexecute($InsExmQpAnsChild);
            /*$QpAnsId=get_val("select QpAnsId from ExmQpAnsChild where QpAnsMId='$QpAnsMId' and EsId='$SingleEsId' and QpAnsStat='1' and EntryStat='E' limit 1","QpAnsId");
            if($QpAnsId!='')
            {
                $UpdExmQpAnsChild="UPDATE ExmQpAnsChild SET QpAnsStat='0' WHERE QpAnsId='$QpAnsId' LIMIT 1";
                $ResUpdExmQpAnsChild=fexecute($UpdExmQpAnsChild);
            }

            $InsExmQpAnsChild="INSERT INTO `ExmQpAnsChild`(`QpAnsMId`, `SnNo`, `ExmId`, `CgId`, `EmId`, `EsId`, `StudCount`, `BufferValue`, `QpAnsType`, `QpAnsBundType`, `QpAnsBundCount`, `QpAnsBundSrFrm`, `QpAnsBundSrTo`, `QpAnsStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$QpAnsMId', '$sel_session', '$ExmId', '$sel_center', '$EmId', '$SingleEsId', '$StudCount', '$QpAnsMBuffer', '$QpAnsMType', '$QpAnsBundType', '$QpAnsBundCount', '$QpAnsBundSrFrm', '$QpAnsBundSrTo', '1', 'E', '$login_id', '$CurrentTime')";
            $ResExmQpAnsChild=fexecute($InsExmQpAnsChild);*/
        }
    }

    if($ResExmQpAnsChild)
    {
        $ArrBlank=["QpAnsMType", "QpAnsMBuffer", "QpAnsMTransport", "QpAnsMVehNo","QpAnsMVehType", "QpAnsMRmk", "QpAnsMChallDt"];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
        ?>
        <script>
            ajax_combo3("BunddlePaperSave.php","#BndlPprFrm","#ShowList","",".body_overlay","ShowList");
        </script>
        <?

        new_alert('fa fa-check', 'Success', 'Question Paper / Answersheet Packing Details Saved Successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Save Question Paper / Answersheet Packing Details...!', 'Red', 'close','','','','');
        exit();
    }
}
?>
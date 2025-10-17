<?
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
extract($_POST);

?><script>//$("#Entpdf").prop("disabled", true);</script><?

if($_GET['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId", "sel_center", "sel_exam_date", "QpAnsMType", "QpAnsMBuffer", "QpAnsMTransport", "QpAnsMVehNo","QpAnsMVehType", "QpAnsMRmk", "QpAnsMChallDt"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("PackingListSave.php","#PcklistFrm","#DivCenter","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_center", "sel_exam_date", "QpAnsMType", "QpAnsMBuffer", "QpAnsMTransport", "QpAnsMVehNo","QpAnsMVehType", "QpAnsMRmk", "QpAnsMChallDt"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_center("1","1","","form-control input-sm",""," where CgId IN(select CgId from ". TABLE_ASSIGN_COLLEGE ." where ExmId='$ExmId')",'ajax_combo3("PackingListSave.php","#PcklistFrm","#DivExamDate","",".body_overlay","Center")',"1");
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
        select_ExamTimeDate("1","1","","form-control input-sm","","","",'ajax_combo3("PackingListSave.php","#PcklistFrm","#SaveMsg","",".body_overlay","ExamDate")',"","");
    }
    else
    {
        $Condi =" where ExmId='$ExmId'";
        select_ExamDate("1","1","","form-control input-sm","",$Condi,"",'ajax_combo3("PackingListSave.php","#PcklistFrm","#SaveMsg","",".body_overlay","ExamDate")');
    }
}
/*elseif($_GET['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=[ "QpAnsMType", "QpAnsMBuffer", "QpAnsMTransport", "QpAnsMVehNo","QpAnsMVehType", "QpAnsMRmk"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("PackingListSave.php","#PcklistFrm","#DivBranch","",".body_overlay","Course")',"","","","1");
}
elseif($_GET['spcl_value']=='Course')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_branch", "EmId", "QpAnsMType", "QpAnsMBuffer", "QpAnsMTransport", "QpAnsMVehNo","QpAnsMVehType", "QpAnsMRmk"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("PackingListSave.php","#PcklistFrm","#DivExam","",".body_overlay","Branch")',"","1");
}
elseif($_GET['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["EmId", "QpAnsMType", "QpAnsMBuffer", "QpAnsMTransport", "QpAnsMVehNo","QpAnsMVehType", "QpAnsMRmk"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exam("1","","","form-control input-sm","","",'ajax_combo3("PackingListSave.php","#PcklistFrm","#SaveMsg","",".body_overlay","Exam")',"","","","1");
}*/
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
    $ArrBlank=["QpAnsMId","QpAnsMBuffer", "QpAnsMTransport", "QpAnsMVehNo","QpAnsMVehType", "QpAnsMRmk", "QpAnsMChallDt"];
    foreach($ArrBlank as $Element)
    {
        ?>
        <script>$("#<?echo $Element;?>").val("");</script>
        <?
    }
    
    $GetQpAnsMId = get_val("select QpAnsMId from `ExmQpAnsMaster` where SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and QpAnsMType='$QpAnsMType' and QpAnsMExamDt='$sel_exam_date' and QpAnsMStat='1' and EntryStat='E' limit 1","QpAnsMId");

    ///$SqlExmQpAnsMaster="select * from `ExmQpAnsMaster` where SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and EmId='$EmId' and QpAnsMType='$QpAnsMType' and QpAnsMStat='1' and EntryStat='E' limit 1";
    if(!empty($QpAnsMType) and !empty($sel_center))
    /*if($GetQpAnsMId!="" and $QpAnsMType!="" and $sel_center!="")*/
    {
        $SqlRouteMaster = "SELECT * FROM `RouteMaster` WHERE `RouteCgId`like'%|".$sel_center."|%' and `RouteStat`='1' and `EntryStat`='E'";
        $ResRouteMaster=fexecute($SqlRouteMaster);
        $DataRouteMaster=farray_fetch($ResRouteMaster);
        extract($DataRouteMaster);
        $QpAnsMTransport = $RouteIncName;
        $QpAnsMVehNo = $RouteVehNo;
        $QpAnsMRmk = $RouteRmk;

        $SqlExmQpAnsMaster="select * from `ExmQpAnsMaster` where SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and QpAnsMType='$QpAnsMType' and QpAnsMExamDt='$sel_exam_date' and QpAnsMStat='1' and EntryStat='E' limit 1";
        $ResExmQpAnsMaster=fexecute($SqlExmQpAnsMaster);
        $DataExmQpAnsMaster=farray_fetch($ResExmQpAnsMaster);
        ///extract($DataExmQpAnsMaster);
        $QpAnsMId = $DataExmQpAnsMaster['QpAnsMId'];
        $QpAnsMBuffer = $DataExmQpAnsMaster['QpAnsMBuffer'];
        $QpAnsMVehType = $DataExmQpAnsMaster['QpAnsMVehType'];
        $QpAnsMChallDt = $DataExmQpAnsMaster['QpAnsMChallDt'];
        $QpAnsMRmk = $DataExmQpAnsMaster['QpAnsMRmk'];
        $ValidArray=["QpAnsMId","QpAnsMBuffer","QpAnsMTransport","QpAnsMVehNo","QpAnsMVehType","QpAnsMRmk", "QpAnsMChallDt"];
        foreach($ValidArray as $SingleField)
        {
            ?><script>$("#<? echo $SingleField; ?>").val("<? echo $$SingleField; ?>");</script><?
        }
    }
    ?>
    <script>ajax_combo3("PackingListSave.php","#PcklistFrm","#ShowList","",".body_overlay","ShowList");</script>
    <?
}
elseif($_GET['spcl_value']=='ShowList')
{
    if($QpAnsMType!='')
    {
        ?><script>$("#Entpdf").prop("disabled", false);$(".abc").show();</script><?
        require_once("PackingListTbl.php");
    }
}
elseif($_GET['spcl_value']=='Save')
{
    $ValidArray=["sel_session", "ExmId", "sel_center", "sel_exam_date",  "QpAnsMType", "QpAnsMBuffer", "QpAnsMTransport", "QpAnsMVehNo","QpAnsMVehType", "QpAnsMRmk", "QpAnsMChallDt"];
    foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }

    ///$QpAnsMId=get_val("select QpAnsMId from `ExmQpAnsMaster` where SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and EmId='$EmId' and QpAnsMType='$QpAnsMType' and QpAnsMStat='1' and EntryStat='E' limit 1","QpAnsMId");
   /* $EmId = "|".implode("|", array_unique($ArrEmId))."|";*/

    $EmId = "0";
    $QpAnsMId=get_val("select QpAnsMId from `ExmQpAnsMaster` where SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_center' and QpAnsMType='$QpAnsMType' and QpAnsMExamDt='$sel_exam_date' and QpAnsMStat='1' and EntryStat='E' limit 1","QpAnsMId");
    if($QpAnsMId=="")
    {
        /*To Generate Packing Type Challan No*/
        $ChkExsPackChalnNo=get_val("select CId from counter where CSnNo='-11' and CounterFor='PackTypChallan' limit 1","CId");
        if($ChkExsPackChalnNo=='')
        {
            $InsPackChalnNoCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values ('-11', '-11', '-11', '-11', '-11', '-11', '-11', 'PackTypChallan', '0', '0')";
            $ResPackChalnNoCounter=fexecute($InsPackChalnNoCounter);
        }  
        $OldCounter = get_val("SELECT Counter FROM `counter` WHERE `CounterFor`='PackTypChallan'","Counter");
        $NewCounter = $OldCounter+1;
        //$QpAnsMChallNo = rand()."_".$NewCounter;
        $ChlnNo = sprintf("%06d", $NewCounter);
        $QpAnsMChallNo = "PL".$ChlnNo;
        /*To Generate Packing Type Challan No*/

        $InsExmQpAnsMaster="INSERT INTO `ExmQpAnsMaster`(`SnNo`, `ExmId`, `CgId`, `EmId`, `QpAnsMType`, `QpAnsMBuffer`, `QpAnsMTransport`, `QpAnsMVehNo`, `QpAnsMVehType`, `QpAnsMRmk`, `QpAnsMChallDt`,`QpAnsMChallNo`,`QpAnsMExamDt`,`QpAnsMStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$sel_session', '$ExmId', '$sel_center', '$EmId', '$QpAnsMType', '$QpAnsMBuffer', '$QpAnsMTransport', '$QpAnsMVehNo', '$QpAnsMVehType', '$QpAnsMRmk','$QpAnsMChallDt','$QpAnsMChallNo','$sel_exam_date','1', 'E', '$login_id', '$CurrentTime')";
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

    if ($QpAnsMType=="2") //Answer Paper
    {
        /*To Check Duplicate Bunddle Serial Number of Qst/Ans Type*/
        $MstrIdSql = "SELECT QpAnsMId from `ExmQpAnsMaster` where SnNo='$sel_session' and ExmId='$ExmId' and QpAnsMType='$QpAnsMType'  and QpAnsMStat='1' and EntryStat='E'";
        $ResMstrId=fexecute($MstrIdSql);
        while($GetResMstrId=farray_fetch($ResMstrId))
        {
            $ArrOfMstrId[] = $GetResMstrId['QpAnsMId'];
        }
        $ImplodeArrOfMstrId = "'".implode("','", $ArrOfMstrId)."'";

        $PackingSrNoSql = "SELECT QpAnsBundSrFrm, QpAnsBundSrTo from ExmQpAnsChild where QpAnsMId IN ($ImplodeArrOfMstrId) and SnNo='$sel_session' and ExmId='$ExmId' and QpAnsStat='1' and EntryStat='E'";
        $ResPackingSrNo=fexecute($PackingSrNoSql);
        while($GetPackingSrNo=farray_fetch($ResPackingSrNo))
        {
            $BundSrFrm[] = $GetPackingSrNo['QpAnsBundSrFrm'];
            $BundSrTo[] = $GetPackingSrNo['QpAnsBundSrTo'];
        }
        //print_r($BundSrFrm);//print_r($BundSrTo);

        /*foreach ($ArrPaper as $key => $SinglePprId) 
        {
            $SinglePprId;
            $SingleEsId = $ArrEsId[$key];
            $SingleEmId = $ArrEmId[$key];
            $SingleEsPprId = $SingleEsId."_".$SinglePprId;//subid + paperid
            $BffStudCount=$_REQUEST['BffStudentCount_'.$SingleEsPprId];
            $StudCount=$_REQUEST['StuCnt_'.$SingleEsPprId];
            $QpAnsBundSrFrm=$_REQUEST['FrmSrNo_'.$SingleEsPprId];
            $QpAnsBundSrTo=$_REQUEST['ToSrNo_'.$SingleEsPprId];

            if(in_array($QpAnsBundSrFrm, $BundSrFrm))
            {
                new_alert('fa fa-warning', 'Warning', 'Serial No .'.$QpAnsBundSrFrm.'-'.$QpAnsBundSrTo.' Alreay In Use...!', 'Red', 'close','','','','');
                exit();
            }
            
            foreach ($BundSrFrm as $BK => $SingleSrFrm) 
            {
                echo "A".$SingleSrTo = $BundSrTo[$BK];
                echo "B".$SingleSrFrm;
                if(in_array($QpAnsBundSrFrm,range($SingleSrFrm,$SingleSrTo)))
                {
                    new_alert('fa fa-warning', 'Warning', 'Serial No .'.$QpAnsBundSrFrm.' Alreay In Use...!', 'Red', 'close','','','','');
                    //exit();
                }      
            }
        }*/
        /*To Check Duplicate Bunddle Serial Number of Qst/Ans Type*/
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

        if ($QpAnsMType=="1") 
        {   
            $QpAnsBundSrFrm=0;$QpAnsBundSrTo=0;
            $InsExmQpAnsChild="INSERT INTO `ExmQpAnsChild`(`QpAnsMId`, `SnNo`, `ExmId`, `CgId`, `EmId`, `EsId`,`Paper`, `StudCount`, `BufferValue`, `QpAnsType`, `QpAnsBundType`, `QpAnsBundCount`, `QpAnsBundSrFrm`, `QpAnsBundSrTo`, `QpAnsStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$QpAnsMId', '$sel_session', '$ExmId', '$sel_center', '$SingleEmId', '$SingleEsId','$SinglePprId', '$StudCount', '$BffStudCount', '$QpAnsMType', '$QpAnsBundType', '$QpAnsBundCount', '$QpAnsBundSrFrm', '$QpAnsBundSrTo', '1', 'E', '$login_id', '$CurrentTime')";
            $ResExmQpAnsChild=fexecute($InsExmQpAnsChild);
        }
        elseif($QpAnsMType=="2")
        {
            if($QpAnsBundSrFrm!=$OldQpAnsBundSrFrm or $QpAnsBundSrTo!=$OldQpAnsBundSrTo or $QpAnsBundCount!=$OldQpAnsBundCount)
            {
                if(in_array($QpAnsBundSrFrm, $BundSrFrm))
                {
                    new_alert('fa fa-warning', 'Warning', 'Serial No '.$QpAnsBundSrFrm.'-'.$QpAnsBundSrTo.' Alreay In Use...!', 'Red', 'close','','','','');
                    exit();
                }
                
                foreach ($BundSrFrm as $BK => $SingleSrFrm) // database level check 
                {
                    $SingleSrTo = $BundSrTo[$BK];
                    if(in_array($QpAnsBundSrFrm,range($SingleSrFrm,$SingleSrTo)))
                    {
                        new_alert('fa fa-warning', 'Warning', 'Serial No '.$QpAnsBundSrFrm.' Alreay In Use...!', 'Red', 'close','','','','');
                        exit();
                    }      
                } 

                $QpAnsId=get_val("select QpAnsId from ExmQpAnsChild where QpAnsMId='$QpAnsMId' and EmId='$SingleEmId' and EsId='$SingleEsId' and Paper ='$SinglePprId' and QpAnsStat='1' and EntryStat='E' limit 1","QpAnsId");
                if($QpAnsId!='')
                {
                    $UpdExmQpAnsChild="UPDATE ExmQpAnsChild SET QpAnsStat='0' WHERE QpAnsId='$QpAnsId' LIMIT 1";
                    $ResUpdExmQpAnsChild=fexecute($UpdExmQpAnsChild);
                }

                $InsExmQpAnsChild="INSERT INTO `ExmQpAnsChild`(`QpAnsMId`, `SnNo`, `ExmId`, `CgId`, `EmId`, `EsId`,`Paper`, `StudCount`, `BufferValue`, `QpAnsType`, `QpAnsBundType`, `QpAnsBundCount`, `QpAnsBundSrFrm`, `QpAnsBundSrTo`, `QpAnsStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$QpAnsMId', '$sel_session', '$ExmId', '$sel_center', '$SingleEmId', '$SingleEsId','$SinglePprId', '$StudCount', '$BffStudCount', '$QpAnsMType', '$QpAnsBundType', '$QpAnsBundCount', '$QpAnsBundSrFrm', '$QpAnsBundSrTo', '1', 'E', '$login_id', '$CurrentTime')";
                $ResExmQpAnsChild=fexecute($InsExmQpAnsChild);
            }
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
            ajax_combo3("PackingListSave.php","#PcklistFrm","#ShowList","",".body_overlay","ShowList");
        </script>
        <?

        new_alert('fa fa-check', 'Success', 'Question Paper / Answersheet Packing Details Saved Successfully...!', 'Green', 'close','','','','');
        //exit();
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', 'Unable To Save Question Paper / Answersheet Packing Details...!', 'Red', 'close','','','','');
        exit();
    }
}
?>
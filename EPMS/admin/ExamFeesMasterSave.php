<?php
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

$ArrayOfExamFeesLevel1=['1','2','3'];
foreach($ArrayOfExamFeesLevel1 as $FeesTypeIndex => $FeesType)
{
    ?><script> $("#<? echo $FeesType; ?>").val('');</script><?
}

if($_GET['spcl_value']=='cts_fee_lvl')
{
    $ValidArray=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#ExamFeesMasterHeads").hide();</script><?
    ?><script>$("#ExamFeesMasterLumpSum").hide();</script><?
    ?><script>$("#ExamFeesMasterSubLev").hide();</script><?

    $ValidArray1=['td_branch','td_exam'];
    foreach($ValidArray1 as $Element1)
    {
        ?><script>$("#<?echo $Element1;?>").show();</script><?
    }

    if($ExmFeeLvl=='3')
    {
        foreach($ValidArray1 as $Element1)
        {
            ?><script>$("#<?echo $Element1;?>").show();</script><?
        }
    }
    elseif($ExmFeeLvl=='1' or $ExmFeeLvl=='2')
    {
        foreach($ValidArray1 as $Element1)
        {
            ?><script>$("#<?echo $Element1;?>").hide();</script><?
        }
    }
}

if($_GET['spcl_value']=='cts_session')
{
    $ValidArray=['ExmId','sel_faculty','sel_course','sel_branch','EmId'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#ExamFeesMasterHeads").hide();</script><?
    ?><script>$("#ExamFeesMasterLumpSum").hide();</script><?
    ?><script>$("#ExamFeesMasterSubLev").hide();</script><?
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#td_faculty","",".body_overlay","cts_esession")');
}

if($_GET['spcl_value']=='cts_esession')
{
    $ValidArray=['sel_faculty','sel_course','sel_branch','EmId'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#ExamFeesMasterHeads").show();</script><?
    ?><script>$("#ExamFeesMasterLumpSum").hide();</script><?
    ?><script>$("#ExamFeesMasterSubLev").hide();</script><?
    ?><script>ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#SaveFees","",".body_overlay","ShowList");</script><?
    ?><script>ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#ExamFeesMasterHeads","",".body_overlay","ExamFeesMasterTbl");</script><?
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#td_course","",".body_overlay","cts_faculty")');
}

if($_GET['spcl_value']=='cts_faculty')
{
    $ValidArray=['sel_course','sel_branch','EmId'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val(""); </script><?
    }
    ?><script>$("#ExamFeesMasterHeads").hide();</script><?
    ?><script>$("#ExamFeesMasterLumpSum").hide();</script><?
    ?><script>$("#ExamFeesMasterSubLev").hide();</script><?
    if($ExmFeeLvl=='3')
    {
        select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#td_branch","",".body_overlay","cts_course")');
    }
    elseif($ExmFeeLvl=='1' or $ExmFeeLvl=='2')
    {
        select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#SaveFees","",".body_overlay","cts_course")');
    }
}

if($_GET['spcl_value']=='cts_course')
{
    $ValidArray=['sel_branch','EmId'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    //code to check whether fees assigned on another fees level
   $CheckFeesLevel=get_val("select ExmFeeLvl from ExamFeesMaster where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CrId='$sel_course' and EntryStat='1' limit 1","ExmFeeLvl");
	//echo "select ExmFeeLvl from ExamFeesMaster where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CrId='$sel_course' and EntryStat='1' limit 1","ExmFeeLvl";
    if($CheckFeesLevel!==$ExmFeeLvl and $CheckFeesLevel!='' and $sel_course!='')
    {
        new_alert('fa fa-WARNING', 'WARNING', 'Invalid Fees Level Selected...!', 'Red', 'close');
        ?><script>$("#sel_course").val("");</script><?
        ?><script>$("#ExamFeesMasterHeads").hide();</script><?
        ?><script>$("#ExamFeesMasterLumpSum").hide();</script><?
        ?><script>$("#ExamFeesMasterSubLev").hide();</script><?
    }

    if($ExmFeeLvl=='3')
    {
        ?><script>$("#ExamFeesMasterHeads").show();</script><?
        ?><script>$("#ExamFeesMasterLumpSum").hide();</script><?
        ?><script>$("#ExamFeesMasterSubLev").hide();</script><?
        select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#td_exam","",".body_overlay","cts_branch")');
    }
    elseif($ExmFeeLvl=='1')
    {
        ?><script>$("#ExamFeesMasterHeads").hide();</script><?
        ?><script>$("#ExamFeesMasterSubLev").hide();</script><?
        ?><script>$("#ExamFeesMasterLumpSum").show();</script><?
        ?><script>
        ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#ExamFeesMasterLumpSum","",".body_overlay","ExamFeesMasterLumpSum");
        </script><?
    }
    elseif($ExmFeeLvl=='2')
    {
        ?><script>$("#ExamFeesMasterHeads").hide();</script><?
        ?><script>$("#ExamFeesMasterSubLev").show();</script><?
        ?><script>$("#ExamFeesMasterLumpSum").hide();</script><?
        ?><script>
        ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#ExamFeesMasterSubLev","",".body_overlay","ExamFeesMasterSubLev");
        </script><?
    }
}

if($_GET['spcl_value']=='cts_branch')
{
    $ValidArray=['EmId'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#ExamFeesMasterHeads").hide();</script><?
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#ExamFeesMasterHeads","",".body_overlay","ExamType")');
}


if($_GET['spcl_value']=='ExamType')
{
    ?><script>
    $("#ExamFeesMasterHeads").show();
    </script><?

    $ValidArray=['ExamType'];
    foreach($ValidArray as $Element)
    {
        ?><script>
        $("#<?echo $Element;?>").val("");
        </script><?
    }

    if($ExmFeeLvl=='3')
    {
        ?><script>
        ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#ExamFeesMasterHeads","",".body_overlay","ExamFeesMasterHeads");
        </script><?
    }
    elseif($ExmFeeLvl=='1')
    {
        ?><script>
        ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#ExamFeesMasterLumpSum","",".body_overlay","ExamFeesMasterLumpSum");
        </script><?
    }
    elseif($ExmFeeLvl=='2')
    {
        ?><script>
        ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#ExamFeesMasterSubLev","",".body_overlay","ExamFeesMasterSubLev");
        </script><?
    }
}

if($_GET['spcl_value']=='ExamFeesMasterLumpSum')
{
    include("ExamFeesMasterLumpSum.php");
}

elseif($_GET['spcl_value']=='ExamFeesMasterHeads')
{
    include("ExamFeesMasterHeads.php");
}

elseif($_GET['spcl_value']=='ExamFeesMasterSubLev')
{
    include("ExamFeesMasterSubLev.php");
}

if($_GET['spcl_value']=='FeesFetch')
{
    $GetFeesId=get_val("select FeesId from ExamFeesMaster where ExmId='$ExmId' and EmId='$EmId'  and EntryStat='1' order by FeesId desc limit 1","FeesId"); // and ExmFeeLvl='$ExmFeeLvl'
    if($ExmFeeLvl=='1')
    {
        foreach($ArrayOfExamFeesLevel1 as $FeesTypeIndex => $FeesType)
        {
            $GetFees=get_val("select Fees from ExamFeesMasterL1 where FeesId='$GetFeesId' and FeesType='$FeesType'  and EntryStat='1' and StudType='$ExamType' order by Id desc limit 1","Fees");
            ?><script> $("#<? echo $FeesType; ?>").val(<? echo $GetFees; ?>);</script><?
        }
    }
}

if($_GET['spcl_value']=='SaveFees')
{
    $CheckValidation=['ExmFeeLvl'];
    foreach($CheckValidation as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }

    if($ExmFeeLvl=='3')
    {
        $CheckValidation=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId'];
        foreach($CheckValidation as $Element)
        {
            if($$Element=='')
            {
                new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
                exit();
            }
        }
    
        $ValidArray=['EmId'];
        $GetFeesId=get_val("select FeesId from ExamFeesMaster where ExmId='$ExmId' and EmId='$EmId' and ExmFeeLvl='$ExmFeeLvl'  and EntryStat='1' order by FeesId desc limit 1","FeesId");
        if($GetFeesId=='')
        {
            $ExmSrNo=GetExmSrNo($ExmId);
            $InsertExamFeeMaster="insert into ExamFeesMaster (`SnNo`, `ExmId`, `ExmSrNo`, `FcId`, `CrId`, `BrId`, `EmId`, `ExmFeeLvl`, `EntryBy`, `EntryTime`) VALUES ('$sel_session', '$ExmId', '$ExmSrNo', '$sel_faculty', '$sel_course', '$sel_branch', '$EmId', '$ExmFeeLvl', '$login_id', '$CurrentTime')";
            $TesultExamFeeMaster=fexecute($InsertExamFeeMaster);
            $GetFeesId=get_val("select FeesId from ExamFeesMaster where ExmId='$ExmId' and EmId='$EmId' and ExmFeeLvl='$ExmFeeLvl' and EntryStat='1' order by FeesId desc limit 1","FeesId");
        }

        $Cnt=0;
        $UpdExmFeeMastLevel1="update ExamFeesMasterL3 set EntryStat='0' where FeesId='$GetFeesId' and EntryStat='1'";
        $ResExmFeeMastLevel1=fexecute($UpdExmFeeMastLevel1);
        foreach($HidArrFormTypeId as $Index1 => $HFormType)
        {
            foreach($HidArrSubCnt as $Index2 => $HSubCnt)
            {
                $HStudType=$HidArrStudType[$Index2];

                //operator values
                $OperatorHtmlId=$HidArrOprtrComboName[$Cnt];
                $OperatorValue=$_POST[$OperatorHtmlId];
                $Cnt++;
                $TotalFees=0;
                foreach($HidArrHeadId as $Index3 => $HHeadId)
                {
                    //fees values
                    $PostVariable=$HFormType."_".$HStudType."_".$HSubCnt."_".$HHeadId;
                    $PostData=$_POST[$PostVariable];
                    $SqlExmFeeLvl3="insert into `ExamFeesMasterL3` (`FeesId`, `FeesType`, `StudType`, `SubCount`, `CondOperator`, `HeadId`, `HeadFees`, `EntryBy`, `EntryTime`, `EntryStat`) VALUES ('$GetFeesId','$HFormType','$HStudType','$HSubCnt','$OperatorValue','$HHeadId','$PostData','$login_id','$CurrentTime','1')";
                    $ResExmFeeLvl3=fexecute($SqlExmFeeLvl3);
                }
            }
        }
    }
    elseif($ExmFeeLvl=='1')
    {
        $CheckValidation=['sel_session','ExmId','sel_faculty','sel_course'];
        foreach($CheckValidation as $Element)
        {
            if($$Element=='')
            {
                new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
                exit();
            }
        }

        $ValidArray=['sel_course'];
        $UpdExmFeeMastLevel1="update ExamFeesMasterL1 set EntryStat='0' where FeesId IN (select FeesId from ExamFeesMaster where ExmId='$ExmId' and CrId='$sel_course') and EntryStat='1'";
        $ResExmFeeMastLevel1=fexecute($UpdExmFeeMastLevel1);

        foreach($HtmlVarArray as $SingleHtmlElement)
        {
            $ArrayOfParam=explode("_",$SingleHtmlElement);
            $BrId=$ArrayOfParam[1];
            $EmId=$ArrayOfParam[2];
            $HStudType=$ArrayOfParam[3];
            $HFormType=$ArrayOfParam[4];

            $GetFeesId=get_val("select FeesId from ExamFeesMaster where ExmId='$ExmId' and EmId='$EmId' and ExmFeeLvl='$ExmFeeLvl'  and EntryStat='1' order by FeesId desc limit 1","FeesId");
            if($GetFeesId=='')
            {
                $ExmSrNo=GetExmSrNo($ExmId);
                $InsertExamFeeMaster="insert into ExamFeesMaster (`SnNo`, `ExmId`, `ExmSrNo`, `FcId`, `CrId`, `BrId`, `EmId`, `ExmFeeLvl`, `EntryBy`, `EntryTime`) VALUES ('$sel_session', '$ExmId', '$ExmSrNo', '$sel_faculty', '$sel_course', '$BrId', '$EmId', '$ExmFeeLvl', '$login_id', '$CurrentTime')";
                $TesultExamFeeMaster=fexecute($InsertExamFeeMaster);
                $GetFeesId=get_val("select FeesId from ExamFeesMaster where ExmId='$ExmId' and EmId='$EmId' and ExmFeeLvl='$ExmFeeLvl' and EntryStat='1' order by FeesId desc limit 1","FeesId");
            }

            $PostData=$_POST[$SingleHtmlElement];
            $SqlExmFeeLvl1="insert into `ExamFeesMasterL1` (`FeesId`, `FeesType`, `StudType`, `Fees`, `EntryBy`, `EntryTime`, `EntryStat`) values ('$GetFeesId', '$HFormType', '$HStudType', '$PostData','$login_id','$CurrentTime','1')";
            $ResExmFeeLvl1=fexecute($SqlExmFeeLvl1);
        }
        
    }
    elseif($ExmFeeLvl=='2')
    {
        $CheckValidation=['sel_session','ExmId','sel_faculty','sel_course'];
        foreach($CheckValidation as $Element)
        {
            if($$Element=='')
            {
                new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
                exit();
            }
        }

        $ValidArray=['sel_course'];
        $UpdExmFeeMastLevel1="update ExamFeesMasterL2 set EntryStat='0' where FeesId IN (select FeesId from ExamFeesMaster where ExmId='$ExmId' and CrId='$sel_course') and EntryStat='1'";
        $ResExmFeeMastLevel1=fexecute($UpdExmFeeMastLevel1);
        foreach($HidArrayOfEmId as $SingleEmIdIndex => $SingleEsEmId)
        {
            $BrId=$HidArrayOfBrId[$SingleEmIdIndex];
            $GetFeesId=get_val("select FeesId from ExamFeesMaster where ExmId='$ExmId' and EmId='$SingleEsEmId' and ExmFeeLvl='$ExmFeeLvl'  and EntryStat='1' order by FeesId desc limit 1","FeesId");
            if($GetFeesId=='')
            {
                $ExmSrNo=GetExmSrNo($ExmId);
                 $InsertExamFeeMaster="insert into ExamFeesMaster (`SnNo`, `ExmId`, `ExmSrNo`, `FcId`, `CrId`, `BrId`, `EmId`, `ExmFeeLvl`, `EntryBy`, `EntryTime`) VALUES ('$sel_session', '$ExmId', '$ExmSrNo', '$sel_faculty', '$sel_course', '$BrId', '$SingleEsEmId', '$ExmFeeLvl', '$login_id', '$CurrentTime')";
                $TesultExamFeeMaster=fexecute($InsertExamFeeMaster);
                $GetFeesId=get_val("select FeesId from ExamFeesMaster where ExmId='$ExmId' and EmId='$SingleEsEmId' and ExmFeeLvl='$ExmFeeLvl' and EntryStat='1' order by FeesId desc limit 1","FeesId");
            }

            foreach($HidArrayOfFormFillingTypeId as $SingleIndex => $HFormType)
            {
                foreach($HidArrayOfStudTypeId as $SingleDescIndex => $HStudType)
                {
                    $SqlExamSub="select EsId from ExamSub where EsEmId='$SingleEsEmId' and EsType='S'";
                    $ResExamSub=fexecute($SqlExamSub);
                    while($GetExamSub=farray_fetch($ResExamSub))
                    {
                        extract($GetExamSub);
                        $ComboName='OPRTR_'.$EsId;
                        $VariableName='Text_'.$EsId."_".$HFormType."_".$HStudType;
                        $PostData=$_POST[$VariableName];
                        $PostCombo=$_POST[$ComboName];
                        if($PostCombo=='7')
                        {
                            $PostData='0';
                        }

                        $SqlExmFeeLvl2="insert into `ExamFeesMasterL2` (`FeesId`, `FeesType`, `StudType`, `EsId`, `HeadId`, `Fees`, `EntryBy`, `EntryTime`, `EntryStat`,`CondOperator`) VALUES ('$GetFeesId','$HFormType','$HStudType','$EsId','0','$PostData','$login_id','$CurrentTime','1','$PostCombo')";
                        $ResExmFeeLvl2=fexecute($SqlExmFeeLvl2);
                    }
                }
            }
        }
    }
    ?>
    <script> //ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#SaveFees","",".body_overlay","FeesFetch")');</script>
    <?

    
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#ExamFeesMasterHeads").hide();</script><?
    ?><script>$("#ExamFeesMasterLumpSum").hide();</script><?
    ?><script>$("#ExamFeesMasterSubLev").hide();</script><?
    if($ResExmFeeMastLevel1)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Examination Fees Details Saved Succesfully...!', 'Green', 'close','','','',$Element);
        exit();
    }
}

if($_GET['spcl_value']=='ShowFees')
{
    if($ExmFeeLvl=='3')
    {
        $Cnts=0;
       // echo "select FeesId from ExamFeesMaster where ExmId='$ExmId' and EmId='$EmId' and ExmFeeLvl='$ExmFeeLvl' and EntryStat='1' order by FeesId desc limit 1";
         $GetFeesId=get_val("select FeesId from ExamFeesMaster where ExmId='$ExmId' and EmId='$EmId' and ExmFeeLvl='$ExmFeeLvl' and EntryStat='1' order by FeesId desc limit 1","FeesId");
        foreach($HidArrFormTypeId as $Index1 => $HFormType)
        {
            foreach($HidArrSubCnt as $Index2 => $HSubCnt)
            {
                $HStudType=$HidArrStudType[$Index2];

                //operator values
                
                $OperatorHtmlId=$HidArrOprtrComboName[$Cnts];
                $GetFees=get_val("select CondOperator from ExamFeesMasterL3 where  FeesType='$HFormType' and FeesId='$GetFeesId' and StudType='$HStudType' and SubCount='$HSubCnt' and EntryStat='1' limit 1","CondOperator");
                if($GetFees==0){ $GetFees=''; }
                ?><script>$("#<?echo $OperatorHtmlId;?>").val("<? echo $GetFees; ?>");</script><?
                $Cnts++;
                $TotalFees=0;
                foreach($HidArrHeadId as $Index3 => $HHeadId)
                {
                    $PostVariable=$HFormType."_".$HStudType."_".$HSubCnt."_".$HHeadId;
                    $GetFees=get_val("select HeadFees from ExamFeesMasterL3 where FeesType='$HFormType' and FeesId='$GetFeesId' and StudType='$HStudType' and SubCount='$HSubCnt' and HeadId='$HHeadId' and EntryStat='1' order by Id desc limit 1","HeadFees");
                    ?><script>$("#<?echo $PostVariable;?>").val("<? echo $GetFees; ?>");</script><?
                    $TotalFees=$TotalFees+$GetFees;
                }
                $TotalFeesArr[]=$TotalFees;
            }

            foreach($TotalFeesArr as $Indexes => $Values)
            {
                ?><script> $("#<?echo "A_".$Indexes;?>").val("<? echo $Values; ?>");</script><?
            }
        }
    }
    elseif($ExmFeeLvl=='1')
    {
        foreach($HtmlVarArray as $SingleHtmlElement)
        {
            $ArrayOfParam=explode("_",$SingleHtmlElement);
            $BrId=$ArrayOfParam[1];
            $EmId=$ArrayOfParam[2];
            $HStudType=$ArrayOfParam[3];
            $HFormType=$ArrayOfParam[4];

            $GetFeesId=get_val("select FeesId from ExamFeesMaster where ExmId='$ExmId' and EmId='$EmId' and ExmFeeLvl='$ExmFeeLvl'  and EntryStat='1' order by FeesId desc limit 1","FeesId");
            if($GetFeesId=='')
            {
                $ExmSrNo=GetExmSrNo($ExmId);
                $InsertExamFeeMaster="insert into ExamFeesMaster (`SnNo`, `ExmId`, `ExmSrNo`, `FcId`, `CrId`, `BrId`, `EmId`, `ExmFeeLvl`, `EntryBy`, `EntryTime`) VALUES ('$sel_session', '$ExmId', '$ExmSrNo', '$sel_faculty', '$sel_course', '$BrId', '$EmId', '$ExmFeeLvl', '$login_id', '$CurrentTime')";
                $TesultExamFeeMaster=fexecute($InsertExamFeeMaster);
                $GetFeesId=get_val("select FeesId from ExamFeesMaster where ExmId='$ExmId' and EmId='$EmId' and ExmFeeLvl='$ExmFeeLvl' and EntryStat='1' order by FeesId desc limit 1","FeesId");
            }

            $GetFees=get_val("select Fees from ExamFeesMasterL1 where FeesId='$GetFeesId' and FeesType='$HFormType' and StudType='$HStudType' and EntryStat='1' order by Id desc limit 1","Fees");
            ?><script>$("#<?echo $SingleHtmlElement;?>").val("<? echo $GetFees; ?>");</script><?
        }
    }
    elseif($ExmFeeLvl=='2')
    {
        foreach($HidArrayOfEmId as $SingleEmIdIndex => $SingleEsEmId)
        {
            $GetFeesId=get_val("select FeesId from ExamFeesMaster where ExmId='$ExmId' and EmId='$SingleEsEmId' and ExmFeeLvl='$ExmFeeLvl'  and EntryStat='1' order by FeesId desc limit 1","FeesId");
            if($GetFeesId!='')
            {
                foreach($HidArrayOfFormFillingTypeId as $SingleIndex => $HFormType)
                {
                    foreach($HidArrayOfStudTypeId as $SingleDescIndex => $HStudType)
                    {
                        $SqlExamSub="select EsId from ExamSub where EsEmId='$SingleEsEmId' and EsType='S'";
                        $ResExamSub=fexecute($SqlExamSub);
                        while($GetExamSub=farray_fetch($ResExamSub))
                        {
                            extract($GetExamSub);
                            $VariableName='Text_'.$EsId."_".$HFormType."_".$HStudType;
                            $ComboName='OPRTR_'.$EsId;
                           //$GetFees=get_val("select Fees from ExamFeesMasterL2 where FeesType='$HFormType' and FeesId='$GetFeesId' and StudType='$HStudType' and EsId='$EsId' and EntryStat='1' order by Id desc limit 1","Fees");

                            $SqlExamFeesMasterL2="select Fees,CondOperator from ExamFeesMasterL2 where FeesType='$HFormType' and FeesId='$GetFeesId' and StudType='$HStudType' and EsId='$EsId' and EntryStat='1' order by Id desc limit 1";
                            $ResSqlExamFeesMasterL2=fexecute($SqlExamFeesMasterL2);
                            $GetResSqlExamFeesMasterL2=farray_fetch($ResSqlExamFeesMasterL2);
                            $GetFees=$GetResSqlExamFeesMasterL2['Fees'];
                            $CondOperator=$GetResSqlExamFeesMasterL2['CondOperator'];

                            ?><script>$("#<?echo $VariableName;?>").val("<? echo $GetFees; ?>");$("#<?echo $ComboName;?>").val("<? echo $CondOperator; ?>");</script><?
                        }
                    }
                }
            }
        }
    }

}

if($_GET['spcl_value']=='ExamFeesMasterTbl')
{
    include("ExamFeesMasterTbl.php");
}

if($_GET['spcl_value']=='DeleteExamFees')
{
    $DelId=$_REQUEST['del_id'];
    $SqlUpdExmFeesMaster="update ExamFeesMaster set EntryStat='0' where FeesId='$DelId' limit 1";
    $ResUpdExmFeesMaster=fexecute($SqlUpdExmFeesMaster);
    if($ResUpdExmFeesMaster)
    {
        ?><script>ajax_combo3("ExamFeesMasterSave.php","#ExamFeesMaster","#ExamFeesMasterHeads","",".body_overlay","ExamFeesMasterTbl");</script><?
        new_alert('fa fa-check', 'SUCCESS', 'Examination Fees Details Deleted Succesfully...!', 'Green', 'close');
        exit();
    }
}
if($_GET['spcl_value']=='ShowOnChangeOfOperator')
{
    foreach($HidArrayOfEmId as $SingleEmIdIndex => $SingleEsEmId)
    {
        foreach($HidArrayOfFormFillingTypeId as $SingleIndex => $HFormType)
        {
            foreach($HidArrayOfStudTypeId as $SingleDescIndex => $HStudType)
            {
                $SqlExamSub="select EsId from ExamSub where EsEmId='$SingleEsEmId' and EsType='S'";
                $ResExamSub=fexecute($SqlExamSub);
                while($GetExamSub=farray_fetch($ResExamSub))
                {
                    extract($GetExamSub);
                    $ComboName='OPRTR_'.$EsId;
                    $VariableName='Text_'.$EsId."_".$HFormType."_".$HStudType;
                    $PostData=$_POST[$VariableName];
                    $PostCombo=$_POST[$ComboName];
                    if($PostCombo=='7')
                    {?>
                        <script>  $('#<?php echo $VariableName;?>').val('0'); $('#<?php echo $VariableName;?>').prop('readonly',true); </script><?php
                    }
                }
            }
        }
    }
}
?>
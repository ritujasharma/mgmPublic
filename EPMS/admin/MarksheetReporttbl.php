<?
    $SnSrNo=GetSnSrNo($sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);
    $SqlExamSub="select EsPassMarks, EsMaxMarks from ExamSub where EsId='$EndOfSeq' limit 1";
    $ResExamSub=fexecute($SqlExamSub);
    $DataExamSub=farray_fetch($ResExamSub);
    extract($DataExamSub);

    if($_SESSION['CgId']==""){
        $CgId=$sel_college;
    }
    $ChildEsId=GetChildEsId($EndOfSeq);

    //Batch Wise Marks Entry For External Practical...
    $BatchCondition="";
    $CenterCondition="and a.CgId='$CgId'";    //College Wise Students... (If Other Than External Practical)
    $PEsThPr= $CheckPartType=get_val("select EsThPr from ExamSub where EsId='$SelPart' limit 1","EsThPr");
    $HEsThPr=get_val("select EsThPr from ExamSub where EsId='$SelHead' limit 1","EsThPr");
    if($PEsThPr=="EX" and ($HEsThPr=="PR" or $HEsThPr=="OR") and MARK_ENTRY_BATCH_MODE=="True")
    {
        $SqlBatchMaster="select Batch_name from BatchMaster where From_date='$CurrentDate' and SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and Centre_id='$CgId'";
        $ResBatchMaster=fexecute($SqlBatchMaster);
        while($DataBatchMaster=farray_fetch($ResBatchMaster))
        {
            extract($DataBatchMaster);
            $ArrBatch[]=$Batch_name;
        }

        $SqlCtAssignBatch="select Studid from CtAssignBatch where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and CentreId='$CgId' and Batch in ( '" . implode($ArrBatch, "', '") . "' )";
        $ResCtAssignBatch=fexecute($SqlCtAssignBatch);
        unset($ArrBatchRgNo);
        while($DataCtAssignBatch=farray_fetch($ResCtAssignBatch))
        {
            extract($DataCtAssignBatch);
            $ArrBatchRgNo[]=$Studid;
        }
        
        $BatchCondition=" and a.RgNo in ( '" . implode($ArrBatchRgNo, "', '") . "' )";
        $CenterCondition="";
    }


    
    if($CheckPartType=='IN')
    {
        $CurrentPg=basename($_SERVER['PHP_SELF']);
        if(in_array($CurrentPg,$CondPhpArrr))
        {
            $ExmSrNo=GetExmSrNo($ExmId);
            $Key=array_search($CurrentPg,$CondPhpArrr);
            $CondId=$CondIdsArrr[$Key];
            $WrkFlwId=CheckCondWrkFLwId($ExmSrNo,$EmId,$CondId);
        }
        
        if(SESSION_CALENDAR=="True")
        {
            DataEntryStat($ExmId, $EmId, "6", $CurrentDate, $ExtraParam, "0", "Internal Marks Entry Date Is Closed...!");
        }
        
        if ($WrkFlwId=='') 
        {
            $WrkFlwId=5;
            $sql="select a.AfId, a.RgNo, e.EfRollNo from CtStuWrkFlwElgMaster as a join ExamForms as e on a.RgNo=e.EfRgId and a.SnNo=e.SnNo and a.ExmId=e.ExmId and a.EmId=e.EfEmId where a.ElgStat=1 and a.WrkFlwId='$WrkFlwId' and a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.AfId!=0 and a.Extra1 like '%|$sel_subject|%' $CenterCondition order by e.EfRollNo";
        }
        else{
        $condition="  where a.ElgStat=1 and a.WrkFlwId='$WrkFlwId' and a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.AfId!=0 and a.Extra1 like '%|$sel_subject|%' $CenterCondition $BatchCondition";
        $sql="select a.AfId, a.RgNo from CtStuWrkFlwElgMaster as a $condition";
        }
    }
    elseif($CheckPartType!='IN' and $CheckPartType!="")
    {
        if(SESSION_CALENDAR=="True")
        {
            DataEntryStat($ExmId, $EmId, "7", $CurrentDate, $ExtraParam, "0", "External Marks Entry Date Is Closed...!");
        }
        $WrkFlwId='5';
        $condition="  where a.ElgStat=1 and a.WrkFlwId='$WrkFlwId' and a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.AfId!=0 and a.Extra1 like '%|$sel_subject|%' and b.SnNo='$sel_session' and b.ExmId='$ExmId' and b.EfEmId='$EmId' $CenterCondition $BatchCondition";
        $sql="select a.AfId, a.RgNo, b.EfRollNo from CtStuWrkFlwElgMaster as a inner join ExamForms as b on a.RgNo=b.EfRgId $condition order by b.EfRollNo";
    }
    
    //if marks entry to done after the hallticket approval i.e. in traditioanl syllabus internal marks entry is also done after ahllticket approval
    if($WrkFlwId=='')
    {
        $condition="  where a.ElgStat=1 and a.WrkFlwId='5' and a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.AfId!=0 and a.Extra1 like '%|$sel_subject|%' $CenterCondition $BatchCondition";
        $sql="select a.AfId, a.RgNo from CtStuWrkFlwElgMaster as a $condition";
    }

    if(SHOW_MARKS_MODE=='INTEGER')
    {
        $EsPassMarks=intval($EsPassMarks);
        $EsMaxMarks=intval($EsMaxMarks);
    }
?>
<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" rowspan='1'>Sr No.</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" rowspan='1'>Student Name</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" rowspan='1'>PR No.</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" rowspan='1'>Seat No.</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" rowspan='1'>Obtained Marks</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" rowspan='1'>Grand Total</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" rowspan='1'>Result</th>
        </tr>
        <tr>
                <?
                if ($sel_subject != "" && $SelPart == "" && $SelHead == "" && $SelPaper == "") {
                //$subject = GetChildEsId($sel_subject) ;
                    $SqlFetch3="select * from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and EsId='$sel_subject' limit 1";
                }
                if($SelPart != "" && $SelHead == "" && $SelPaper == ""){
                    $sub_part = GetChildEsId($SelPart) ;
                    $SqlFetch3="select * from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and EsId='$sel_subject' and ChildEsId='$sub_part' limit 1";
                }
                if($SelHead != "" && $SelPaper == ""){
                    $sub_head = GetChildEsId($SelHead) ;
                    $SqlFetch3="select * from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and EsId='$sel_subject' and ChildEsId='$sub_head' limit 1 ";
                }
                if($SelPaper != ""){
                    $sub_paper = GetChildEsId($SelPaper) ;
                    $SqlFetch3="select * from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and EsId='$sel_subject' and ChildEsId='$sub_paper' limit 1 ";
                }
                
                $ResFetch3=fexecute($SqlFetch3);

                while($GetFetch3=farray_fetch($ResFetch3))
                {
                    extract($GetFetch3);    
                    ?>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th></th>
                    <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" >Max Marks: <? echo $MaxMarks ?><br>Min Marks: <? echo $PassMarks ?></th>
                    <th></th>
                    <th></th>
                <? } ?>
            </tr>
    </thead>
    <tbody><?
        $res=fexecute($sql);
        unset($ArrAllRgNo);unset($ArrAfId);unset($ArrAllEfRollNo);
        while($data=farray_fetch($res))
        {
            extract($data);
            $ArrAllRgNo[]=$RgNo;
            $ArrAfId[]=$AfId;
            $ArrAllEfRollNo[]=$EfRollNo;
        }
        
        $SqlExamForms="select EfId,EfRgId from ExamForms where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfRgId IN ( '" . implode($ArrAllRgNo, "', '") . "' ) ";
        $ResSqlExamForms=fexecute($SqlExamForms);unset($ArrEfRgId);unset($ArrEfId);
        while($DataExamForms=farray_fetch($ResSqlExamForms))
        {
            extract($DataExamForms);
            $ArrEfRgId[]=$EfRgId;
            $ArrEfId[]=$EfId;
        }

        $SqlIcrregnforms="select concat(Name, ' ', Father, ' ', CfLastName) as Name,RgNo from ". TABLE_ICRREGN ." where RgNo IN ( '" . implode($ArrAllRgNo, "', '") . "' )";
        $ResSqlIcrregnforms=fexecute($SqlIcrregnforms);unset($ArrName);unset($ArrIcrRgNo);
        while($DataIcrregnforms=farray_fetch($ResSqlIcrregnforms))
        {
            extract($DataIcrregnforms);
            $ArrName[]=$Name;
            $ArrIcrRgNo[]=$RgNo;
        }

        $SqlCtStuMarksMaster="select RgNo,ObtMarks from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' and ChildEsId='$ChildEsId' and RgNo IN ( '" . implode($ArrAllRgNo, "', '") . "' ) order by MarksId desc ";
        $ResCtStuMarksMaster=fexecute($SqlCtStuMarksMaster);unset($ArrMksRgNo);unset($ArrObtMarks);
        while($DataCtStuMarksMaster=farray_fetch($ResCtStuMarksMaster))
        {
            $ArrMksRgNo[]=$DataCtStuMarksMaster['RgNo'];
            $ArrObtMarks[]=$DataCtStuMarksMaster['ObtMarks'];
        }

        if(sizeof($ArrMksRgNo)!= sizeof($ArrAllRgNo))
        {
            unset($RemRgNo);
            foreach($ArrAllRgNo as $AllRgNo)
            {
                if(!in_array($AllRgNo,$ArrMksRgNo))
                {
                    $RemRgNo[]=$AllRgNo;
                } 
            }
            $ConditionMks=" and RgNo IN ( '" . implode($RemRgNo, "', '") . "' )";
        }
        else
        {
            $ConditionMks="";
        }

        $DiffOfArrMksRgNo=array_diff($ArrAllRgNo,$ArrMksRgNo);
        if($CheckPartType=='IN')
        {
            $SqlCtStuMarksMasterIn="select ObtMarks,PassFailStat,RgNo from CtStuMarksMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EsId='$sel_subject' and ChildEsId='$ChildEsId' $ConditionMks order by MarksId desc ";
            $ResCtStuMarksMasterIn=fexecute($SqlCtStuMarksMasterIn);
            unset($ArrMksRgNoIn);unset($ArrObtMarksIn);unset($ArrPassFailStatIn);
            while($DataCtStuMarksMasterIn=farray_fetch($ResCtStuMarksMasterIn))
            {
                $MksRgNoIn=$DataCtStuMarksMasterIn['RgNo'];
                if(!in_array($MksRgNoIn,$ArrMksRgNoIn))
                {
                    $ArrMksRgNoIn[]=$MksRgNoIn;
                    $ArrObtMarksIn[]=$DataCtStuMarksMasterIn['ObtMarks'];
                    $ArrPassFailStatIn[]=$DataCtStuMarksMasterIn['PassFailStat'];
                }
            } 
        }
        
        foreach ($ArrAllRgNo as $key => $RgNo) 
        {
            $KeyIcrRgNo=array_search($RgNo,$ArrIcrRgNo);
            $StudentName=$ArrName[$KeyIcrRgNo];
            $EfRollNo=$ArrAllEfRollNo[$key];
            $AfId=$ArrAfId[$key];
            $KeyEfRgId=array_search($RgNo,$ArrEfRgId);
            $EfId=$ArrEfId[$KeyEfRgId];
            $KeyRgNo=array_search($RgNo,$ArrMksRgNo);
            $Marks='';
            if(is_numeric($KeyRgNo)){ $Marks=$ArrObtMarks[$KeyRgNo];}
            if($CheckPartType=='IN')
            {
                if($Marks=="")
                {
                   if(in_array($RgNo,$ArrMksRgNoIn))
                   {
                        $KeyRgNo=array_search($RgNo,$ArrMksRgNoIn);
                        $MarksPrev=$ArrPassFailStatIn[$KeyRgNo];
                        if($MarksPrev=="1")
                        {
                            
                            $Marks=$ArrObtMarksIn[$KeyRgNo];
                            ?><input type="hidden" name="HidPrevRgNo[]" id="HidPrevRgNo[]" value="<? echo $RgNo;?>"><?
                        }
                   }
                    
                }
            }

            ?>
            <tr>
                <td style="text-align:center"><?echo ++$key;?></td>
                <td><?echo $StudentName;?></td>
                <td><?echo $RgNo;?></td>
                <td><?echo $EfRollNo;?></td>
                <?
                    if ($sel_subject != "" && $SelPart == "" && $SelHead == "" && $SelPaper == "") {
                //$subject = GetChildEsId($sel_subject) ;
                        $SqlFetch2="select * from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and RgNo='$RgNo' and EsId='$sel_subject'";
                    }
                    elseif($sel_subject != "" && $SelPart != "" && $SelHead == "" && $SelPaper == ""){
                        $sub_part = GetChildEsId($SelPart) ;
                        $SqlFetch2="select * from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and RgNo='$RgNo' and EsId='$sel_subject' and ChildEsId='$sub_part' ";
                    }
                    elseif($sel_subject != "" && $SelPart != "" && $SelHead != "" && $SelPaper == ""){
                        $sub_head = GetChildEsId($SelHead) ;
                        $SqlFetch2="select * from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and RgNo='$RgNo' and EsId='$sel_subject' and ChildEsId='$sub_head' ";
                    }
                    elseif($sel_subject != "" && $SelPart != "" && $SelHead != "" && $SelPaper != ""){
                        $sub_paper = GetChildEsId($SelPaper) ;
                        $SqlFetch2="select * from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and RgNo='$RgNo' and EsId='$sel_subject' and ChildEsId='$sub_paper' ";
                    }
                    $ResFetch2=fexecute($SqlFetch2);

                    while($GetFetch2=farray_fetch($ResFetch2))
                    {
                        extract($GetFetch2);    
                        ?>
                        <td style="text-align:center"><? echo $ObtMarks;?></td>
                        <td style="text-align:center"><?if($PassFailStat == "0"){echo "--";} elseif ($PassFailStat == "1") {echo $ObtMarks;} ?></td>
                        <td style="text-align:center"><? if($PassFailStat == "0"){echo "Fail";} elseif ($PassFailStat == "1") {echo "Pass";} ?></td>
                    <? } ?>
                
            </tr><?
        } ?>
    </tbody>
</table>
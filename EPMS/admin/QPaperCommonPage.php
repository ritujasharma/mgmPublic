<? 
if(EXM_TIME_TBL=="PPR_LVL")
      {
        unset($ArrEsId);  unset($ArrEsName);   unset($ArrPprEsId);
        $SqlExamSub1="select EsId as SEsId, EsName as SEsName from ExamSub where EsEmId='$EmId' and EsType='S' and CfCoreSub='N' and EntryStat='1'";
        $ResExamSub1=fexecute($SqlExamSub1);
        while($DataExamSub1=farray_fetch($ResExamSub1))
        {
            extract($DataExamSub1); //Subject Level EsId (EsType => S)
            $SqlExamSub2="select EsId as EEsId from ExamSub where EsType='E' and EsParent='$SEsId' and EsThPr='EX' and EntryStat='1'";
            $ResExamSub2=fexecute($SqlExamSub2);
            while($DataExamSub2=farray_fetch($ResExamSub2))
            {
                extract($DataExamSub2);
                $SqlExamSub3="select EsId as HEsId from ExamSub where EsType='H' and EsParent='$EEsId' and EsThPr='TH' and EntryStat='1'";
                $ResExamSub3=fexecute($SqlExamSub3);
                while($DataExamSub3=farray_fetch($ResExamSub3))
                {
                    extract($DataExamSub3);
                    $SqlExamSub4="select EsId, EsName,EsPSubId from ExamSub where EsType='P' and EsParent='$HEsId' and EntryStat='1'";
                    $ResExamSub4=fexecute($SqlExamSub4);
                    while($DataExamSub4=farray_fetch($ResExamSub4))
                    {
                        extract($DataExamSub4);
                        $ArrEsId[]=$SEsId;
                        $ArrEsName[]=$SEsName." ".$EsName;
                        $ArrPprEsId[]=$EsId;
                        ?><input type="hidden" name="ParentEsId[<? echo $EsId;?>]" value="<? echo $EsPSubId;?>"> <?
                    }
                }
            }
        }
      }
      elseif(EXM_TIME_TBL=="IS_EXM_LVL")
      {
        unset($ArrEsId); unset($ArrPSubEsId); unset($ArrEsName);
        $SqlExamSub1="select EsId, EsPSubId, EsType from ExamSub where EsEmId='$EmId' and CfIsExam='1' and EntryStat='1' and EsPSubId IN (select EsId from ExamSub where EsType='S' and EsEmId='$EmId' and EntryStat='1')";
        $ResExamSub1=fexecute($SqlExamSub1);
        while($DataExamSub1=farray_fetch($ResExamSub1))
        {
            extract($DataExamSub1);
            if($EsType=='S' and $EsPSubId==0)
            {
                $EsPSubId=$EsId;
            }
            $ArrPprEsId[]=$ArrEsId[]=$EsId;
            $ChildEsId=GetChildEsId($EsId);
            $CaptionArray=GetHeaderName($ChildEsId,'0','1');
            $ArrEsName[]=implode(" - ",$CaptionArray);
          
            ?> <input type="hidden" name="ParentEsId[<? echo $EsId;?>]" value="<? echo $EsPSubId;?>">  <?
        }
      }
    
   $SqlEPaperMaster="SELECT ChildEsId,QpDownDt,QpDownFrmTime,QpDownToTime,QpPassword,QpPdfFile,QpId FROM `EPaperMaster` WHERE SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and QpStat='1'";
    $ResEPaperMaster=fexecute($SqlEPaperMaster);
    $ArrQpDownDt=$ArrQpDownFrmTime=$QpDownToTime=$ArrQpPassword=$ArrQpPdfFile=$ArrQpId=array();
    while($EPaperMasterData=farray_fetch($ResEPaperMaster))
    {
        extract($EPaperMasterData);
        $ArrQpDownDt[$ChildEsId]=$QpDownDt;
        $ArrQpDownFrmTime[$ChildEsId]=$QpDownFrmTime;
        $ArrQpDownToTime[$ChildEsId]=$QpDownToTime;
        $ArrQpPassword[$ChildEsId]=$QpPassword;
        $ArrQpPdfFile[$ChildEsId]=$QpPdfFile;
        $ArrQpId[$ChildEsId]=$QpId;
        ?><input type="hidden" name="IsEPaperMaster[<? echo $ChildEsId;?>]" value="<?echo $QpId; ?>"><?
    }
     $SqlAssignEPaper="SELECT distinct QpId FROM `AssignEPaper` where EntryStat='1' and QpId in ('" . implode($ArrQpId, "', '") . "') $CenterCondition";
    $ResAssignEPaper=fexecute($SqlAssignEPaper);
    $NumRows=mysqli_num_rows($ResAssignEPaper);
    if($NumRows>0){ $mode="edit";}
    $AssignEPaper=array();
    while($DataAssignEPaper=farray_fetch($ResAssignEPaper))
    {
        extract($DataAssignEPaper);
        $AssignEPaper[$QpId]=$QpId;
    }
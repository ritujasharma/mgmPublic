<?
function ResultProcessingTest($SnNo,$ExmId,$CourseId,$EmId,$CgId,$ArrRgNo,$WrkFlwId,$OrdinanceMaster,$ArrGradePointMaster,$CgpaGradePointMaster,$ArrGroupMasters,$ModeOfRsp,$ApplyThfId)
{
    //thf process status
    $SqlThfProStat="select ThfId, ThfStructure, ThfColleges, ThfBatchStat from ThfConfig where ThfExmId=$ExmId and ThfEmId=$EmId and EntryStat='E' and TotRecords>ProRecords";
    $ResThfProStat=fexecute($SqlThfProStat);
    while($GetThfProStat=farray_fetch($ResThfProStat)){
        extract($GetThfProStat);
        if($ThfBatchStat==3 and $ApplyThfId!=$ThfId){
            new_alert('fa fa-warning', 'Warning', 'Result processing with THF is in progress. Please try after some time or you can visit <u><b>THF Configuration</b></u> module for further information.', 'Red', 'close',$Location,'','','');
            ?><script>
                ajax_combo3("ExaminationSessionSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList");
            </script><?php 
            exit();
        }

        if($ModeOfRsp==1 and $ThfBatchStat==2){
            new_alert('fa fa-warning', 'Warning', 'Could not process normal result, as THF configuration is already available for this combination.', 'Red', 'close',$Location,'','','');
            ?><script>
                ajax_combo3("ExaminationSessionSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList");
            </script><?php 
            exit();
        }

        if($ThfBatchStat==2 and $ThfProStatus==false){
            $ApplyThfId=$ThfId;
            $ApplyThfStructure=$ThfStructure;
            $ApplyThfColleges=$ThfColleges;
            $ThfProStatus=true;
        }
    }

    if($ModeOfRsp==2){
        $TotalThfProcssed=0;
        $PasRecords=0;

        $SqlCheckThfExamForm="select EfId as ThfExamFormStatus from ExamForms where EfThfFlag='$ApplyThfId' limit 1";
        $ResCheckThfExamForm=fexecute($SqlCheckThfExamForm);
        $GetCheckThfExamForm=farray_fetch($ResCheckThfExamForm);
        extract($GetCheckThfExamForm);
        if($ThfExamFormStatus==''){
            new_alert('fa fa-warning', 'Warning', 'No record found for this THF combination.', 'Red', 'close',$Location,'','','');
            ?><script>
                ajax_combo3("ExaminationSessionSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList");
            </script><?php 
            exit();
        }

        date_default_timezone_set('Asia/Kolkata');
        $StartTime=date('Y-m-d h:i:s');
        $SqlUpdateThfConf="update ThfConfig set ThfBatchStat=3, StartTime='$StartTime' where ThfId=$ThfId and ThfBatchStat=2 limit 1";
        $ResUpdateThfConf=fexecute($SqlUpdateThfConf);
    }

    //subject master, exam master, course master data fetching
    include("../shared/ResProNewPreData.php");

    //to filter data college wise
    if($CgId!=''){
        $ClgCond=" and EfCgId='$CgId'";
    }

    //revaluation data
    if($WrkFlwId=='10'){
        $SqlRevalReqRgNo="select RgNo from CtStuRevalRequest where ExmId='$ExmId' and EmId='$EmId' and EntryStat='1' and EntryFlag='E'";
        $ResRevalReqRgNo=fexecute($SqlRevalReqRgNo);
        while($GetRevalReqRgNo=farray_fetch($ResRevalReqRgNo))
        {
            extract($GetRevalReqRgNo);
            $ArrOfRevalRgNo[]=$RgNo;
        }
        $RevalResProCond=" and EfRgId IN ( '" . implode($ArrOfRevalRgNo, "', '") . "' )";
    }

    $TotExamForms=get_val("select count(EfId) as TotExamForms from ExamForms where SnNo='$SnNo' and ExmId='$ExmId' and EfEmId='$EmId' and EfPayStat='E' $ClgCond $RevalResProCond","TotExamForms");

    //code for thf, it should be applicable only if all the result is processed
    if($ApplyThfId!='' and $ModeOfRsp==2){
        //resetting result processing status of exam forms who are eligible for THF
        $SqlExamFormsThfFlag="update ExamForms set ResProStat='0' where SnNo='$SnNo' and ExmId='$ExmId' and EfEmId='$EmId' and EfResult='F' and ResProStat='1' and EfThfFlag=$ApplyThfId $ClgCond";
        $ResExamFormsThfFlag=fexecute($SqlExamFormsThfFlag);
    }

    //count to check total exam forms and result processed exam forms
    if($ApplyThfId=='' and $ModeOfRsp==1){
        $TotResultPro=get_val("select count(EfId) as TotExamForms from ExamForms where SnNo='$SnNo' and ExmId='$ExmId' and EfEmId='$EmId' and EfPayStat='E' and ResProStat='1' $ClgCond $RevalResProCond","TotExamForms");

        if($TotExamForms==0){
            new_alert('fa fa-warning', 'Warning', 'No Student Record Found For This Combination. Check Hallticket Approval OR Other Conditions...!', 'Red', 'close',$Location,'','','');
            ?><script>
                ajax_combo3("ExaminationSessionSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList");
            </script><?php 
            exit();
        }

        if($TotExamForms==$TotResultPro and $ModeOfRsp==1){
            $UpdExamForms="update ExamForms set ResProStat='0', EfThfFlag=0 where SnNo='$SnNo' and ExmId='$ExmId' and EfEmId='$EmId' $ClgCond $RevalResProCond";
            $ResUpdExamForms=fexecute($UpdExamForms);
        }
    }
    
    // Function to check if all values in an array are less than or equal to a given limit
    function checkArrayValues($array, $limit) {
    foreach ($array as $value) {
        if ($value > $limit) {
            return false; 
        }
    }
        return true; 
    }
    $updatedStudents = [];
    echo $SqlExamForms="select a.EfId, a.AfId, a.EfRgId, a.EfAprEsId, a.EfCgId, a.EfStateNoStatus, a.EfSpFlag, a.EfCate, a.EfEmSrNo, b.AdmEsId, a.EfPasEsId from ExamForms as a inner join CtAdmsnForm as b on a.AfId=b.AfId and a.EfRgId=b.RgNo and a.EfEmId=b.EmId where a.ExmId='$ExmId' and a.EfEmId='$EmId' and a.ResProStat='0' and EfPayStat='E' $RevalResProCond $ClgCond limit 500";
    $ResExamForms=fexecute($SqlExamForms);
    $matchingKeys = [];

    while($GetExamForms=farray_fetch($ResExamForms))
    {
        date_default_timezone_set('Asia/Kolkata');
        $CurrentTime=date('Y-m-d h:i:s');
        $NotEligibleForGrace="Passed";
        extract($GetExamForms);
        $ArrOfThfEfRgId[]=$EfRgId;
        
        if($EfStateNoStatus=='1')
        {
            MarkSheetSrNo($SnNo,$ExmId,$sel_course,$EmId,$EfRgId);
        }
        
        // To reset result status, passfail status, obt marks from ExamForms & CtStuMarksMaster before every run of result processing...
		$UpdExamForms="update ExamForms set EfObtMarks='0', EfGraceMarks='0', EfSubGrace='0', EfPC='0', EfRuleRem=NULL, EfPasEsId=NULL, EfFailEsCount=NULL, EfResult='',EfGrdPts='', EfCGPA='', EfPress='', EfSGPI='', EfSGPI2='', EfThfMarks='0', EfThfFlag='0', EfCredits=0, EfMaxMark2=0, EfObtMarks2=0, EfPC2=0, EfAMaxMarks=0, EfAObtMarks=0, EfAResult='', EfGraceReq=0, EfObtCredits=0 where EfId='$EfId' limit 1";
        $ResUpdExamForms=fexecute($UpdExamForms);
        
        //resetting all the grace at marks entry level
		$UpdStuMarks="Update CtStuMarksMaster set ObtMarks=PObtMarks, PassFailStat=PPassFailStat, TObtMarks=PObtMarks, TPassFailStat=PPassFailStat, TGrace=0, Grace=0, SGrace=0, EarnedCredit=0, ThfMarks=0 where RgNo='$EfRgId' and EmId='$EmId' and ExmId='$ExmId'";
        $ResUpdStuMarks=fexecute($UpdStuMarks);
        
        //admission form subject id's and exam form subject id's
        $ArrOfAfAdmEsId=array_filter(explode("|",$AdmEsId));
        $ArrOfEfExmEsId=array_filter(explode("|",$EfAprEsId));

        //code to add thf marks and club it as per logic
        if($ApplyThfId!='' and $ModeOfRsp==2){
            $ThfMode='ApplyThf';
            include("../shared/ResProNewThf.php");
        }
        
        //marks fetching, total marks of subject calculation code
        include("../shared/ResProNewPreMarksFetch.php");
        
        //do not process the result if marks entry is missing for a single head
        if($DoNotProcessResult=='False')
        {
            //do not apply grace rule if marks are missing
            if($DoNotApplyGrace=='False')
            {
                //grace rules for loop
                unset($OrdinanceApplied);

                if(strpos($EfSpFlag, '|NCC|') !== false)
                {
                    $NscNssMode="Apply";
                }
                
                $ArrOfGraceType=['G','THF'];

                //code to calculate marks needed for passing
                if($ApplyThfId=='' and $ModeOfRsp==1){
                    include("../shared/ResProNewMarksNeed.php");
                }
                
                //code to apply grace rules as per ordinance configuration
                foreach($OrdinanceMaster as $SingleOrdinanceMaster)
                {
                    if($EfCate=='R'){ $TempEfCate='|1|'; }
                    if($EfCate=='X'){ $TempEfCate='|2|'; }
                    $OrdAction=$SingleOrdinanceMaster['OrdAction']; //php page
                    $OrdinanceCode=$SingleOrdinanceMaster['OrdCode']; //ordinance code
                    $OrdGraceStudType=$SingleOrdinanceMaster['OrdGraceStudType']; //regular & repeater
                    $OrdGraceLimit1=$SingleOrdinanceMaster['OrdGraceLimit1']; //grace percentage limit
                    $OrdGraceLimit2=$SingleOrdinanceMaster['OrdGraceLimit2']; //grace mark limit 2
                    $OrdGraceLimit3=$SingleOrdinanceMaster['OrdGraceLimit3']; //grace mark limit 3
                    $OrdSubCount=$SingleOrdinanceMaster['OrdSubCount']; //grace subject count
                    $OrdHeadCount=$SingleOrdinanceMaster['OrdHeadCount']; //grace head count
                    $OrdGraceLogic=$SingleOrdinanceMaster['OrdGraceLogic']; //grace logic if required
                    
                    if(strpos($OrdGraceStudType, $TempEfCate) !== false and $OrdAction!='' and $OrdAction!='NA')
                    {
                        include("../shared/".$OrdAction);
                    }
                }
                
                //NSS, NSC Grace removal code
                if($NscNssGraceApplied=='Yes' and strpos($EfSpFlag, '|NCC|') !== false)
                {
                    $NscNssMode="Remove";
                    include("../shared/ResProNewOrd6.php");
                }
            }
            
            //patch to remove thf marks at respective ChildEsId if student is not passed by giving this unofficial grace
            if($ApplyThfId!='' and $ModeOfRsp==2 and $ThfMode=='ApplyThf'){
                $CheckFailCnt=get_val("select MarksId from CtStuMarksMaster where ExmId=$ExmId and RgNo='$EfRgId' and EmId=$EmId and PassFailStat='0' limit 1","MarksId");
                if($CheckFailCnt){
                    $ThfMode="RemoveThf";
                    include("../shared/ResProNewThf.php");
                }
            }
            
            //truncation of thf details array
            unset($UndoThfMarks);
            
            //marks fetching, total calculation if grace is applied
            include("../shared/ResProNewPostMarksFetch.php");
            
            //code to set the passfail status as per must pass logic in subject master
            if($SubjectDependentPassFail=='Applicable')
            {
                include("../shared/ResProNewMustPassFail.php");
            }
            
            //credit, cgpa, earned custom credit calculation
            include("../shared/ResProNewCreditCalc.php");

            //pass fail status checking code
            include("../shared/ResProNewPassFailStat.php");

            $EfRuleRem='';
            $EfGraceMarks='';
            $ThfId='';
            $EfResult='P';
            $EfObtMarksOld=0;
            $EfObtMarks=array_sum($ArrEsIdObtMarks);

            if(in_array('OR7',$OrdinanceApplied) and $AddNscNssMarksInGrandTotal!='0')
            {
                $EfObtMarksOld=$EfObtMarks;
                $EfObtMarks=$EfObtMarks+$AddNscNssMarksInGrandTotal;
                if($EfObtMarks>$EfMaxMark)
                {
                    $EfObtMarks=$EfMaxMark;
                }

                $EfSubGrace=$EfObtMarks-$EfObtMarksOld;
            }

            if($FailedSubCountAfterRp>0){ $EfResult='F'; }
            
            if(in_array('OR2',$OrdinanceApplied))
            {
                $EfObtMarks=$EfObtMarks+array_sum($GraceValueToChildEsId);
                $EfPC=number_format(($EfObtMarks*100)/$EfMaxMark,2);
            }
            else
            {
                $EfPC=number_format(($EfObtMarks*100)/$EfMaxMark,2);
            }
            
            $EfPasEsId="|".implode("|",$ArrPassedEsId)."|";
            
            if(sizeof($OrdinanceApplied)>0)
            {
                $EfRuleRem="|".implode("|",$OrdinanceApplied)."|";
                
                foreach($GraceType as $EfIndex => $EfGraceType)
                {
                    if($EfGraceType=='G')
                    {
                        $EfGraceMarks=$EfGraceMarks+$GraceValueToChildEsId[$EfIndex];
                    }
                    elseif($EfGraceType=='THF')
                    {
                        $ThfId=$ThfId+$GraceValueToChildEsId[$EfIndex];
                    }
                }
            }
            
            // To Get Exam Subject Id...
            $ExmEsId="";
            $PassExmSrNo=$ExmSrNo;
            if(!empty($ArrFailedEsId))
            {
                $AtndEsId=$ExmEsId="|".implode("|",$ArrFailedEsId)."|";
                $PassExmSrNo=0;
            }

            $AfResult='0';
            if($EfResult=='P')
            {
                $AfResult='1';
            }

            if($NotAbsentInAll=='False')
            {
                $EfObtMarks='-11';
            }
			
            if($DoNotApplyGrace=='True')
            {
                $AfResult='0';
                $EfResult='F';
            }

            //if Appear all subject if failed is Y & Passing Percentage is less than obtained percentage then mark candidate as fail
            if($EmSpFlag=='Y' and $EmPassPC>0 and $EfPC<$EmPassPC){
                $AfResult='0';
                $EfResult='F';
                $FailedSubCountAfterRp=array_sum($ArrOfMarsIdToMarkFailEsId);
                $AtndEsId=$ExmEsId=$AdmEsId;
                $PassExmSrNo=0;

                $SqlUpdateCtStuMarksMaster="update CtStuMarksMaster set PassFailStat=0, TPassFailStat=0 where RgNo='$RgNo' and EmId=$EmId and ExmId=$ExmId";
                $ResUpdateCtStuMarksMaster=fexecute($SqlUpdateCtStuMarksMaster);
            }
			
            //code to get the marks of required exam serial no to calculate aggregate marks
            if(sizeof($ArrOfCfTotLevel)>0)
            {
                unset($ArrOfAggregateObtTotal);
                unset($ArrOfAggregateMaxTotal);
                unset($ArrOfAggregateEfResult);
                foreach($ArrOfCfTotLevel as $SingleTotLevelEmSrNo)
                {
                    if($EmSrNo!=$SingleTotLevelEmSrNo)
                    {
                        if(in_array($SingleTotLevelEmSrNo,$ArrPrevEfEmSrNo))
                        {
                            $IndexOfLevelEmSrNo=array_search($SingleTotLevelEmSrNo,$ArrPrevEfEmSrNo);
                            $ArrOfAggregateEfResult[]=$ArrPrevEfResult[$IndexOfLevelEmSrNo];
                            $ArrOfAggregateObtTotal[]=$ArrPrevEfObtMarks[$IndexOfLevelEmSrNo];
                            $ArrOfAggregateMaxTotal[]=$ArrPrevEfMaxMarks[$IndexOfLevelEmSrNo];
                        }
                    }
                }

                //taking marks of current exam serial no. if it is available in aggragte total
                if(in_array($EmSrNo,$ArrOfCfTotLevel))
                {
                    $ArrOfAggregateEfResult[]=$EfResult;
                    $ArrOfAggregateObtTotal[]=$EfObtMarks;
                    $ArrOfAggregateMaxTotal[]=$EfMaxMark;
                }

                if(sizeof($ArrOfAggregateObtTotal)>0)
                {
                    $EfAResult='P';
                    if(in_array('F',$ArrOfAggregateEfResult) or in_array('H',$ArrOfAggregateEfResult)){ $EfAResult='F'; }
                    //aggregate marks calculation
                    $EfAObtMarks=array_sum($ArrOfAggregateObtTotal);
                    $EfAMaxMarks=array_sum($ArrOfAggregateMaxTotal);
                }
            }

            // Update Attempt Count For This Exam...
            $UpdAtmptCnt1="update CtAdmsnForm set AtmptCnt=AtmptCnt+1 where AfId='$AfId' and RgNo='$EfRgId' and AtmptExmSrNo<$ExmSrNo limit 1";
            $ResUpdAtmptCnt1=fexecute($UpdAtmptCnt1);
            
            $UpdAtmptCnt="update CtAdmsnForm set AtndEsId='$AtndEsId', ExmEsId='$ExmEsId', PassFailStat='$AfResult', AtmptExmSrNo='$ExmSrNo', PassExmSrNo='$PassExmSrNo' where AfId='$AfId' and RgNo='$EfRgId' limit 1";
            $ResUpdAtmptCnt=fexecute($UpdAtmptCnt);

            $TotalMarksType=4;
            $SqlDeleteOlder="delete from ExamFormsChild where EfId=$EfId limit ".$TotalMarksType;
            $ResDeleteOlder=fexecute($SqlDeleteOlder);
            for($i=1;$i<=$TotalMarksType;$i++)
            {
                $InsertMarks=0;
                $TotCredits=0;
                $MarksObt=0; $MarksTot=0; $Percent=0; $Result='NA'; $Sgpi='NA';
                if($i==1)//admission subjects
                {
                    $MarksObt=$EfObtMarks; $MarksTot=$EfMaxMark; $Percent=$EfPC; $Result=$EfResult; $Sgpi=$EfSGPI; $TotCredits=$FinalTotalCredits;
                    $InsertMarks=1;
                }
                elseif($i==2)//exam form subjects
                {
                    $EfObtMarks2=array_sum($ArrEfEsIdObtMarks);
                    $EfMaxMark2=array_sum($ArrEfEsIdMaxMarks);
                    $EfPC2=number_format(($EfObtMarks2*100)/$EfMaxMark2,2);
                    $MarksObt=$EfObtMarks2; $MarksTot=$EfMaxMark2; $Percent=$EfPC2; $Result=$EfResult; $Sgpi=$EfSGPI2;$TotCredits=$FinalTotalCredits2;
                    $InsertMarks=1;
                }
                elseif($i==3 and sizeof($ArrOfAggregateObtTotal)>0)//aggregate marks
                {
                    $EfPC3=number_format(($EfAObtMarks*100)/$EfAMaxMarks,2);
                    $MarksObt=$EfAObtMarks; $MarksTot=$EfAMaxMarks; $Percent=$EfPC3; $Result=$EfAResult; $Sgpi='NA';
                    $InsertMarks=1;
                }
                elseif($i==4 and in_array('Y',$ArrOfEsEsExclTot))//part level marks
                {
                    $EfObtMarksPartLevelObt=array_sum($PartLevelMarksObt);
                    $EfObtMarksPartLevelTot=array_sum($PartLevelMarksTot);
                    $EfPcPart=number_format(($EfObtMarksPartLevelObt*100)/$EfObtMarksPartLevelTot,2);
                    $MarksObt=$EfObtMarksPartLevelObt; $MarksTot=$EfObtMarksPartLevelTot; $Percent=$EfPcPart; $Result=$EfResult; $Sgpi='NA';
                    $InsertMarks=1;
                }
                
                $ArrayOfData=array("MarksObt"=>$MarksObt,"MarksTot"=>$MarksTot,"Percent"=>$Percent,"Result"=>$Result,"SGPI"=>$Sgpi,"EfCredits"=>$TotCredits,"CGPI"=>$EfCGPA,"GradeSgpi"=>$EfGrdPts,"GradeCgpi"=>$EfGrdPtsCgpa);
                $MarksInfo=json_encode($ArrayOfData);

                if($i==1 and $InsertMarks==1)
                {
                    $SqlObtMarksMaster="INSERT INTO `ExamFormsChild`(`EfCId`, `EfId` , `ExmId`, `EmId`, `CgId`, `MarksType`, `MarksInfo`) VALUES ('', '$EfId', '$ExmId', '$EmId', '$EfCgId', '$i', '$MarksInfo')";
                }
                elseif($i!=1 and $InsertMarks==1){
                    $SqlObtMarksMaster=$SqlObtMarksMaster.", ('', '$EfId', '$ExmId', '$EmId', '$EfCgId', '$i', '$MarksInfo')";
                }
            }
            $ResObtMarksMaster=fexecute($SqlObtMarksMaster);

            if($EfPasEsId=="||"){
                $EfPasEsId=NULL;
            }

            if($EmRejImpr==3){
                $EfSGPI=0;
                $EfCGPA=0;
                $EfGrdPts=0;
                $EfSGPI2=0;
                $EfCredits=0;
                $EfGP_CR=0;
            }
            //Condition added for Grace Rule 4: Condonation (DPharma)
            $Grace_Rule_4 = $OrdinanceMaster[0]['OrdCode'];
            if($Grace_Rule_4 == 'OR4.4'){$maximum_grace_marks = 5;}elseif($Grace_Rule_4 == 'OR4.5'){$maximum_grace_marks = 6;}
            $is_array1_valid = checkArrayValues($GraceValueToChildEsId, $maximum_grace_marks);
            if(($Grace_Rule_4 == 'OR4.4' || $Grace_Rule_4 == 'OR4.5') && PARAM_CONFIG_MODE=='MGM' && $is_array1_valid){
                $EfGraceMarks = $EfGraceMarks;
                $EfGraceReq = $EfGraceReq;
            }else{
                $EfGraceMarks = 0;
                $EfGraceReq=0;
            }
            $UpdTotMarks="update ExamForms set EfRemark='$AbsentSubCount', EfFailEsCount='$FailedSubCountAfterRp', EfObtMarks='$EfObtMarks', EfMaxMark='$EfMaxMark', EfResult='$EfResult', EfPC='$EfPC', ResProTime='$CurrentTime', ResProStat='1', EfPasEsId='$EfPasEsId', EfGP_CR='$TotalObtCG', EfCredits='$FinalTotalCredits', EfSGPI='$EfSGPI', EfSGPI2='$EfSGPI2', EfCGPA='$EfCGPA', EfGrdPts='$EfGrdPts', EfGrdPtsCgpa='$EfGrdPtsCgpa', EfRuleRem='$EfRuleRem', EfThfFlag='$InsEfThfFlag', EfThfMarks='$InsEfThfMarks', EfSubGrace='$EfSubGrace', EfGraceMarks='$EfGraceMarks', EfPress='$EfPress', EfMaxMark2='$EfMaxMark2', EfObtMarks2='$EfObtMarks2', EfPC2='$EfPC2', EfAMaxMarks='$EfAMaxMarks', EfAObtMarks='$EfAObtMarks', EfAResult='$EfAResult', EfGraceReq='$EfGraceReq', EfSrNo=$EfSrNo, EfObtCredits='$EfObtCredits' where EfId='$EfId' and EfRgId='$EfRgId' limit 1";
            $ResTotMarks=fexecute($UpdTotMarks);

            //New Logic for pharmacy--(Hold mark sheet of second year if student are pass the second year and fail the first year) 08-10-2024
                if($EmId == 857){
                    $sqlEfResult = "select EfResult ,EfEmSrNo from ExamForms where EfRgId='$EfRgId'";
                    $ResEfResult=fexecute($sqlEfResult);
                    $ArryEfResult = [];
                    while($GetEfResult=farray_fetch($ResEfResult)){
                        $getEfEmSrNumber    = $GetEfResult['EfEmSrNo'];
                        $getEfResult        = $GetEfResult['EfResult'];
                        $ArryEfResult[$EfRgId][$getEfEmSrNumber] = $getEfResult;
                    }

                    if(isset($ArryEfResult[$EfRgId][1], $ArryEfResult[$EfRgId][2]) && 
                    $ArryEfResult[$EfRgId][1] === 'F' && 
                    $ArryEfResult[$EfRgId][2] === 'P') {
                        if (!in_array($EfRgId, $updatedStudents)) {
                            $matchingKeys[$EfId] = $EfRgId;
                        }
                    }
                }
            //

            if($ResTotMarks and $ModeOfRsp==2){
                $TotalThfProcssed++;
                if($EfResult=='P'){
                    $PasRecords++;
                }
            }
            
            $EfGraceMarks=0;
            $EfSubGrace=0;
            $EfGraceReq=0;
            unset($OrdinanceApplied);
            unset($GraceValueToChildEsId);
            unset($GraceGivenToMarksId);
            unset($GraceGivenToSubEsType);
            unset($GraceGivenToSubEsId);
            unset($GraceGivenToChildEsId);
            unset($GraceValueToMarksObt);
            unset($GraceType);
        }
        else
        {
            $UpdTotMarks="update ExamForms set EfResult='H', ResProStat='1', ResProTime='$CurrentTime' where EfId='$EfId' and EfRgId='$EfRgId' limit 1";
            $ResTotMarks=fexecute($UpdTotMarks);
        }
    }
    foreach($matchingKeys as $EfIdkey => $EfRgId) {
        // Retrieve the EfId for the update
        $updateSqlSecondYearFail = "UPDATE ExamForms SET EfResult='H', ResProStat='0', ResProTime='$CurrentTime' WHERE EfId ='$EfIdkey' AND EfRgId='$EfRgId' LIMIT 1";
        $ResSecondYearFail = fexecute($updateSqlSecondYearFail);
        $updatedStudents[] = $EfRgId;
    }


    if($ModeOfRsp==2){
        $SqlUpdateThfConf="update ThfConfig set ProRecords=(ProRecords+$TotalThfProcssed), PasRecords=(PasRecords+$PasRecords) where ThfId=$ApplyThfId and ProRecords<TotRecords limit 1";
        $ResUpdateThfConf=fexecute($SqlUpdateThfConf);

        date_default_timezone_set('Asia/Kolkata');
        $EndTime=date('Y-m-d h:i:s');
        
        $SqlUpdateThfConf="update ThfConfig set ThfBatchStat=0, EndTime='$EndTime' where ThfId=$ApplyThfId and ProRecords=TotRecords limit 1";
        $ResUpdateThfConf=fexecute($SqlUpdateThfConf);
    }

    $TotResultPro1=get_val("select count(EfId) as TotExamForms from ExamForms where SnNo='$SnNo' and ExmId='$ExmId' and EfEmId='$EmId' and ResProStat='1' $TotResultPro1Cond $ClgCond $RevalResProCond","TotExamForms");
    if($TotResultPro1!=$TotExamForms)
    {
        $DeclareDtReq="DeclareDt_".$EmId;
        $DeclareDt=$_REQUEST[$DeclareDtReq];
        ?><script>
            ajax_combo3("ExaminationSessionSave.php","#ExamSession","#ShowList","",".body_overlay","ShowList");
            $(".body_overlay").show();
            var DeclareDt='<? echo $DeclareDt;?>';
            setTimeout(function(){ $("#ChkEmId_<? echo $EmId; ?>").prop("checked", true); }, 2000);
            setTimeout(function(){ $("#ApplyThfId").val("<? echo $ApplyThfId; ?>"); }, 2000);
            setTimeout(function(){ $("#DeclareDt_<? echo $EmId; ?>").val(DeclareDt); }, 2000);
            setTimeout(function(){ $("#BtnSave").trigger("click"); }, 4000);
        </script><?
        die();
    }
}

$ArrGroupMasters=GroupDetails($SnNo,$ExmId,$ExmSrNo,$EmId);
$ArrGradePointMaster=GradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
$CgpaGradePointMaster=CgpaGradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
$OrdinanceMaster=OrdinanceMaster($ExmId,$ExmSrNo,$sel_faculty,$sel_course,$sel_branch,$EmId);

if(!$ModeOfRsp){
    $ModeOfRsp=1;
}

ResultProcessingTest($sel_session,$ExmId,$sel_course,$EmId,$sel_college,$ArrRgNo,$WrkFlwId,$OrdinanceMaster,$ArrGradePointMaster,$CgpaGradePointMaster,$ArrGroupMasters,$ModeOfRsp,$ApplyThfId);
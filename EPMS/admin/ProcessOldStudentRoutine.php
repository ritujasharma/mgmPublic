<?php
$BatchSize=500;
$NotProcessedCount=0;
$ProcessedCount=0;
$TotalData=0;

$SqlTotalCand="select TemplateId, TemplateStatus from TemplateMaster where TemplateFor=2 and ExmId=$ExmId and EmId=$EmId and EntryStat=1";
$ResTotalCand=fexecute($SqlTotalCand);
while($GetTotalCand=farray_fetch($ResTotalCand)){
    extract($GetTotalCand);
    $TotalData++;
    if($TemplateStatus==0){
        $NotProcessedCount++;
    }else{
        $ProcessedCount++;
    }
}

if($NotProcessedCount==0){
    new_alert('fa fa-warning', 'WARNING', 'No Data For Processing...!', 'Red', 'close','','','');
}
else
{
    $SnSrNo=GetSnSrNo($sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);

    $SqlExistingTemplate="select TemplateFormat from TemplateMaster where ExmId<=$ExmId and TemplateFor=1 and EntryStat=1 and EmId=$EmId order by ExmId desc limit 1";
    $ResExistingTemplate=fexecute($SqlExistingTemplate);
    $GetExistingTemplate=farray_fetch($ResExistingTemplate);
    extract($GetExistingTemplate);
    $TemplateJsonDecode=json_decode($TemplateFormat,true);

    $ArrayOfWorkFlows[2]="Admission Form";
    $ArrayOfWorkFlows[3]="Exam Form";
    $ArrayOfWorkFlows[5]="Hall Ticket";

    $SqlCourseMaster="select CoCode as CourseCode, CfLevelId from Courses where CfCoId=$sel_course limit 1";
    $ResCourseMaster=fexecute($SqlCourseMaster);
    $GetCourseMaster=farray_fetch($ResCourseMaster);
    extract($GetCourseMaster);

    $SqlBranchMaster="select branch_code as BranchCode from branch where CfBrId=$sel_branch limit 1";
    $ResBranchMaster=fexecute($SqlBranchMaster);
    $GetBranchMaster=farray_fetch($ResBranchMaster);
    extract($GetBranchMaster);

    $SqlExams="select EmMaxTot from Exams where EmId=$EmId and EntryStat=1 limit 1";
    $ResExams=fexecute($SqlExams);
    while($GetExams=farray_fetch($ResExams)){
        extract($GetExams);
    }

    $SqlExamSub="select EsId, EsType, EsThPr, EsPSubId, EsParent, EsMaxMarks, EsPassMarks from ExamSub where EsEmId=$EmId and EntryStat=1";
    $ResExamSub=fexecute($SqlExamSub);
    while($GetExamSub=farray_fetch($ResExamSub)){
        extract($GetExamSub);
        $ArrOfSubjectMaster[$EsId]=$GetExamSub;
    }

    $GetRecentExmId=get_val("select ExmId from CtGroupMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EntryStat=1 order by Id desc limit 1","ExmId");

    $SqlGetGroups="select Id as GroupId, EsId as GroupEsId, EsMinMarks as GroupEsMinMarks, EsMaxMarks as GroupEsMaxMarks from CtGroupMaster where EmId='$EmId' and GrpLvl='S' and ExmId='$GetRecentExmId' and EntryStat=1";
    $ResGetGroups=fexecute($SqlGetGroups);
    while($DataGetGroups=farray_fetch_assoc($ResGetGroups))
    {
        extract($DataGetGroups);
        $ArrOfGroupMaster[]=$DataGetGroups;
    }

    $GroupMasters=GroupDetails($sel_session,$ExmId,$ExmSrNo,$EmId);
    $ArrayOfSubIntExtId=SubjectIntExtId($EmId,'E');

    $SqlFetchOldData="select TemplateId, TemplateFormat from TemplateMaster where ExmId=$ExmId and EmId=$EmId and EntryStat=1 and TemplateStatus=0 and TemplateFor=2 limit $BatchSize"; // and TemplateFormat LIKE '%\"EX\"%' 
    $ResFetchOldData=fexecute($SqlFetchOldData);
    while($GetFetchOldData=farray_fetch($ResFetchOldData)){
        extract($GetFetchOldData);
        $DoNotProcessResult=false;
        unset($MessageType);
        unset($ArrOfApearingChildEsId);
        unset($ArrOfNotEligibleChildEsId);
        unset($ArrOfExemptedChildEsId);
        unset($ArrOfTotalGrace);
        unset($ArrOfTotalThf);
        unset($ArrOfExpemtedSubjectId);

        $ArrOfStudentData=json_decode($TemplateFormat,true);
        
        foreach($ArrOfStudentData as $SingleVariableName => $SingleVariableValue){
            $SingleVariableValue=trim($SingleVariableValue);
            
            //code to find index of software indexes
            if(array_search($SingleVariableName, array_column($TemplateJsonDecode, 'MainFieldName'))!== false){
                $IndexOfUniversityColumn=array_search($SingleVariableName, array_column($TemplateJsonDecode, 'MainFieldName'));
                $UniversityColumnName=$TemplateJsonDecode[$IndexOfUniversityColumn]['FieldId'];
    
                $FinalStudentData[$UniversityColumnName]=mysqli_real_escape_string($conn,trim($SingleVariableValue));
                
                if(strpos($UniversityColumnName,"|")!== false and $SingleVariableValue!='' and $SingleVariableValue!='NE' and $SingleVariableValue!='EX'){
                    $ArrOfApearingChildEsId[]=$UniversityColumnName;
                }
    
                if(strpos($UniversityColumnName,"|")!== false and $SingleVariableValue!='' and $SingleVariableValue=='NE'){
                    $ArrOfNotEligibleChildEsId[]=$UniversityColumnName;
                }
    
                if(strpos($UniversityColumnName,"|")!== false and $SingleVariableValue!='' and $SingleVariableValue=='EX'){
                    $ArrOfExemptedChildEsId[]=$UniversityColumnName;
                    $ArrOfExemptedChildEsIdExplode=explode("|",$UniversityColumnName);
                    
                    if(sizeof(array_filter($ArrOfExemptedChildEsIdExplode))==1){
                        $ArrOfExpemtedSubjectId[]=$ArrOfExemptedChildEsIdExplode[1];
                    }
                }
            }
        }
        
        $DataCollegeCode=$FinalStudentData[CollegeCode];
        $UniqueId=$RgNo=$FinalStudentData[PR_No];
        $FirstName=$FinalStudentData[Candidate_First_Name];
        $MiddleName=$FinalStudentData[Candidate_Middle_Name];
        $LastName=$FinalStudentData[Candidate_Last_Name];
        $MotherName=$FinalStudentData[Candidate_Mother_Name];
        $FullName=$FinalStudentData[Candidate_Full_Name];
        $EmailId=$FinalStudentData[Email_Id];
        $MobileNo=$FinalStudentData[Mobile_No];
        $DateOfBirth=$FinalStudentData[Date_Of_Birth_YYYY_MM_DD];
        $Sex=$FinalStudentData[Gender];
        $Caste=$FinalStudentData[Constitutional_Category];
        $Regular_Repeater=$FinalStudentData[Regular_Repeater];
        $EfRollNo=$FinalStudentData[Roll_No];
        if($EfRollNo==''){
            $EfRollNo=$RgNo;
        }
        if($Regular_Repeater==''){
            $Regular_Repeater="R";
        }

        $DateOfBirth=str_replace("/","-",$DateOfBirth);
        $DateOfBirth= date("Y-m-d", strtotime($DateOfBirth));

        if($ArrOfColleges[$DataCollegeCode]==''){
            //Get college id on the basis of college code
            $SqlCollegeMaster="select CgId from Colleges where CgCode='$DataCollegeCode' and EntryStat=1 limit 1";
            $ResCollegeMaster=fexecute($SqlCollegeMaster);
            $GetCollegeMaster=farray_fetch($ResCollegeMaster);
            extract($GetCollegeMaster);
            $ArrOfColleges[$DataCollegeCode]=$CgId;
        }else{
            //if already fetched then reuse it
            $CgId=$ArrOfColleges[$DataCollegeCode];
        }
        
        //if college code is invalid in the uploaded file
        if($CgId==''){
            $MessageType["College_Code_Validation"]="Invalid College Code Found.";
            $DoNotProcessResult=true;
        }
        else
        {
            //duplicate check icrregnforms table
            $SqlCheckDupIcr="select FormNo, EmId as IcrEmId from icrregnforms where RgNo='$RgNo' and CfCoId=$sel_course and Branch='$BranchCode' limit 1";
            $ResCheckDupIcr=fexecute($SqlCheckDupIcr);
            $GetCheckDupIcr=farray_fetch($ResCheckDupIcr);
            extract($GetCheckDupIcr);
            if($FormNo==''){
                //new profile creation
                $SqlCheckIcrEntry="INSERT INTO `icrregnforms` (`BatchNo`, `CfSnSrNo`, `RgNo`, `CgCode`, `CgId`, `CoCode`, `Branch`, `Name`, `Father`, `Mother`, `BirthDate`, `EmId`,`Mobile`, `EMail`,`uniq_id`,`CfLastName`,`CfFcId`, `CfCoId`, `CfApprovStat`,`CfAdmForm`,`IcrSubCode`, `IcrEntryType`, `CfFirstAttempt`, `LastUpdate`, `FullName`, `Cate`, `Sex`, `Caste`) VALUES ('$sel_session', '$SnSrNo', '$RgNo', '$DataCollegeCode', '$CgId', '$CourseCode', '$BranchCode', '$FirstName', '$MiddleName', '$MotherName', '$DateOfBirth', '$EmId', '$MobileNo', '$EmailId', '$UniqueId', '$LastName', '$sel_faculty', '$sel_course', 'H', '0', 'OldDataImportRoutine', '1', 'N', '$CurrentTime', '$FullName', 'R', '$Sex', '$Caste')";
               //$MessageType["Candidate_Profile_Status"]="Candidate Profile Imported.";

               $ArrOfCoColleges[$sel_course.$sel_branch.$CgId]=array('CourseId'=>$sel_course,'CourseCode'=>$CourseCode,'BranchId'=>$sel_branch,'BranchCode'=>$BranchCode,'CgId'=>$CgId,'CgCode'=>$DataCollegeCode);
            }
            elseif($EmId==$IcrEmId){
                //profile updation
                $SqlCheckIcrEntry="update `icrregnforms` set Cate='R', LastUpdate='$CurrentTime', Name='$FirstName', Father='$MiddleName', Mother='$MotherName', BirthDate='$DateOfBirth', Mobile='$MobileNo', EMail='$EmailId',  CfLastName='$LastName', FullName='$FullName', Sex='$Sex', Caste='$Caste' where FormNo=$FormNo limit 1";
                //$MessageType["Candidate_Profile_Status"]="Candidate Profile Updated.";
                $ArrOfCoColleges[$sel_course.$sel_branch.$CgId]=array('CourseId'=>$sel_course,'CourseCode'=>$CourseCode,'BranchId'=>$sel_branch,'BranchCode'=>$BranchCode,'CgId'=>$CgId,'CgCode'=>$DataCollegeCode);
            }
        
            $ResCheckIcrEntry=fexecute($SqlCheckIcrEntry);

            //work flow records generation
            foreach($ArrayOfWorkFlows as $WorkFlowId => $WorkFlowCaption){
                //eligibility for admission form
                if($WorkFlowId==2){
                    unset($ArrOfAppearEsId);
                    foreach($ArrOfApearingChildEsId as $SingleChildEsId){
                        $ArrOfExplodedChildEsId=explode("|",$SingleChildEsId);
                        if(!in_array($ArrOfExplodedChildEsId[1],$ArrOfExpemtedSubjectId)){
                            $ArrOfAppearEsId[]=$ArrOfExplodedChildEsId[1];
                        }
                    }
                    $ArrOfAppearEsId=array_unique($ArrOfAppearEsId);
                    $AppearEsId="|".implode("|",$ArrOfAppearEsId)."|";
                    
                    $SqlInsertWorkFlow="INSERT INTO `CtStuWrkFlwElgMaster`(`WrkFlwId`, `SnNo`, `ExmId`, `EmId`, `CgId`, `AfId`, `EfId`, `RgNo`, `StudCate`, `ElgStat`, `Extra1`, `FormStat`, `EntryTime`) VALUES ('$WorkFlowId', '$sel_session', '$ExmId', '$EmId', '$CgId', '0', '0', '$RgNo', '$Regular_Repeater', '1', '$AppearEsId', '1', '$CurrentTime')";
                    $ResInsertWorkFlow=fexecute($SqlInsertWorkFlow);
                    if($ResInsertWorkFlow)
                    {
                        //$MessageType["Admission_Workflow"]="Eligibility Workflow For ".$WorkFlowCaption." generated.";

                        $AfId=$AdmFormStatus=InsertAdmsnForm($sel_session, $ExmId, $CgId, $EmId, $RgNo, $AppearEsId, $AppearEsId, $AppearEsId, 'E', $CurrentTime, $LoginId, $AdmEsOpCode, "ImportOldStudentData");

                        if($AfId!='True' and $AfId>0){
                            $UpdCtStuWrkFlwElgMaster="update CtStuWrkFlwElgMaster set AfId=$AdmFormStatus, Extra1='$AppearEsId', FormStat='1' where WrkFlwId='$WrkFlwId' and SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EmId' and RgNo='$RgNo' order by ElgId desc limit 1";
                            $ResUpdCtStuWrkFlwElgMaster=fexecute($UpdCtStuWrkFlwElgMaster);
                        }
                    }
                    else
                    {
                        //$MessageType["Admission_Workflow"]="Eligibility Workflow For ".$WorkFlowCaption." already found generated.";

                        $AfId=$AdmFormStatus=InsertAdmsnForm($sel_session, $ExmId, $CgId, $EmId, $RgNo, $AppearEsId, $AppearEsId, $AppearEsId, 'E', $CurrentTime, $LoginId, $AdmEsOpCode, "ImportOldStudentData");
                    }
                }
                //eligibility for examination form
                elseif($WorkFlowId==3){
                    unset($ArrOfExamFormElgEsId);
                    unset($ArrOfNotElibileChildEsId);

                    //NE flag child es id
                    foreach($ArrOfNotEligibleChildEsId as $SingleNotElibileChildEsId){
                        $ArrOfExplodedNotElibileChildEsId=explode("|",$SingleNotElibileChildEsId);
                        $ArrOfNotElibileChildEsId[]=$ArrOfExplodedNotElibileChildEsId[1];
                    }

                    foreach($ArrOfApearingChildEsId as $SingleChildEsId){
                        $ArrOfExplodedChildEsId=explode("|",$SingleChildEsId);
                        if(!in_array($ArrOfExplodedChildEsId[1],$ArrOfNotElibileChildEsId) and !in_array($ArrOfExplodedChildEsId[1],$ArrOfExpemtedSubjectId)){
                            $ArrOfExamFormElgEsId[]=$ArrOfExplodedChildEsId[1];
                        }
                    }

                    $ArrOfExamFormElgEsId=array_unique($ArrOfExamFormElgEsId);
                    $ExamFormEligibleEsId="|".implode("|",$ArrOfExamFormElgEsId)."|";

                    $SqlInsertWorkFlow="INSERT INTO `CtStuWrkFlwElgMaster`(`WrkFlwId`, `SnNo`, `ExmId`, `EmId`, `CgId`, `AfId`, `EfId`, `RgNo`, `StudCate`, `ElgStat`, `Extra1`, `FormStat`, `EntryTime`) VALUES ('$WorkFlowId', '$sel_session', '$ExmId', '$EmId', '$CgId', '$AfId', '0', '$RgNo', '$Regular_Repeater', '1', '$ExamFormEligibleEsId', '0', '$CurrentTime')";
                    $ResInsertWorkFlow=fexecute($SqlInsertWorkFlow);
                    if($ResInsertWorkFlow)
                    {
                        //$MessageType["Examform_Workflow"]="Eligibility Workflow For ".$WorkFlowCaption." generated.";
                        $EfId=GetInsExamForm($sel_session, $ExmId, $EmId, $CgId, $RgNo, $AfId, '0', $ExamFormEligibleEsId, $CurrentTime, $LoginId, $CgId,$EfRollNo);
                    }
                    else
                    {
                        //$MessageType["Examform_Workflow"]="Eligibility Workflow For ".$WorkFlowCaption." already found generated.";
                        $EfId=GetInsExamForm($sel_session, $ExmId, $EmId, $CgId, $RgNo, $AfId, '0', $ExamFormEligibleEsId, $CurrentTime, $LoginId, $CgId,$EfRollNo);
                    }
                }
                //eligibility for examination form
                elseif($WorkFlowId==5){
                    $SqlInsertWorkFlow="INSERT INTO `CtStuWrkFlwElgMaster`(`WrkFlwId`, `SnNo`, `ExmId`, `EmId`, `CgId`, `AfId`, `EfId`, `RgNo`, `StudCate`, `ElgStat`, `Extra1`, `FormStat`, `EntryTime`) VALUES ('$WorkFlowId', '$sel_session', '$ExmId', '$EmId', '$CgId', '$AfId', '$EfId', '$RgNo', '$Regular_Repeater', '1', '$ExamFormEligibleEsId', '1', '$CurrentTime')";
                    $ResInsertWorkFlow=fexecute($SqlInsertWorkFlow);
                    if($ResInsertWorkFlow)
                    {
                        //$MessageType["Hallticket_Workflow"]="Eligibility Workflow For ".$WorkFlowCaption." generated.";
                    }
                    else
                    {
                        //$MessageType["Hallticket_Workflow"]="Eligibility Workflow For ".$WorkFlowCaption." already found generated.";
                    }
                }
            }
            
            foreach($ArrOfApearingChildEsId as $MarksEntryChildEsId){
                $ChildEsId=$MarksEntryChildEsId;

                if(array_search($ChildEsId, array_column($TemplateJsonDecode, 'FieldId'))!== false){
                    $IndexOfChildEsIdInTemplate=array_search($ChildEsId, array_column($TemplateJsonDecode, 'FieldId'));
                    $PassFailStatusFieldName=$TemplateJsonDecode[$IndexOfChildEsIdInTemplate]['PassFailStatusFieldName'];
                    $GraceFieldName=$TemplateJsonDecode[$IndexOfChildEsIdInTemplate]['GraceFieldName'];
                    $ThfFieldName=$TemplateJsonDecode[$IndexOfChildEsIdInTemplate]['ThfFieldName'];
                    $CreditFieldName=$TemplateJsonDecode[$IndexOfChildEsIdInTemplate]['CreditFieldName'];
                    $GradePointFieldName=$TemplateJsonDecode[$IndexOfChildEsIdInTemplate]['GradePointFieldName'];
                    $GradeNameFieldName=$TemplateJsonDecode[$IndexOfChildEsIdInTemplate]['GradeNameFieldName'];
                    $GradeDescFieldName=$TemplateJsonDecode[$IndexOfChildEsIdInTemplate]['GradeDescFieldName'];

                    $PassFailStatusFieldName=$ArrOfStudentData[$PassFailStatusFieldName];
                    $GraceMarks=$ArrOfStudentData[$GraceFieldName];
                    $ThfMarks=$ArrOfStudentData[$ThfFieldName];
                    $CreditPoints=$ArrOfStudentData[$CreditFieldName];
                    $GradePoint=$ArrOfStudentData[$GradePointFieldName];
                    $GradeName=$ArrOfStudentData[$GradeNameFieldName];
                    $GradeDesc=$ArrOfStudentData[$GradeDescFieldName];
                }

                $EndOfSeq=$ChildEsAutoId=end(array_filter(explode("|",$ChildEsId)));
                $FinalMarks=$FinalStudentData[$MarksEntryChildEsId];
                $EsPassMarks=$ArrOfSubjectMaster[$ChildEsAutoId]['EsPassMarks'];
                $EsMaxMarks=$ArrOfSubjectMaster[$ChildEsAutoId]['EsMaxMarks'];
                $EsId=$ArrOfSubjectMaster[$ChildEsAutoId]['EsPSubId'];
                $EfRgId=$RgNo;
                $EfCgId=$CgId;

                $ArrOfTotalGrace[]=$GraceMarks;
                $ArrOfTotalThf[]=$ThfMarks;

                if($FinalMarks=='AB'){
                    $FinalMarks=-11.11;
                }

                if($FinalMarks=="NA")
                {
                    $Marks="-12";
                }

                if($FinalMarks=="UF")
                {
                    $Marks="-13";
                }

                $FinalMarks1=$FinalMarks+$GraceMarks+$ThfMarks;
                $FinalMarks=$FinalMarks+$ThfMarks;

                if($FinalMarks>$EsMaxMarks){
                    $MessageType["Marks_Entry_Status_$MarksEntryChildEsId"]="Marks Obtained $FinalMarks Are Greater Than Max Marks $EsMaxMarks For Combination $MarksEntryChildEsId";
                    $DoNotProcessResult=true;
                }
                else
                {
                    if($EsPassMarks>$FinalMarks1) { $PassFailStat='0'; }
                    else { $PassFailStat='1'; }

                    if($PassFailStatusFieldName!=''){
                        $PassFailStat='0';
                        if($PassFailStatusFieldName=='PASS' or $PassFailStatusFieldName=='P' or $PassFailStatusFieldName=='1'){
                            $PassFailStat='1';
                        }
                    }
        
                    //Function To Insert Student Marks...
                    $ResInsCtStuMarkEntry=InsertMarks($sel_session, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $EsId, $ChildEsId, $ChildSeq, $EfCgId, $EfRgId, $AfId, $EfId, $FinalMarks, $EsPassMarks, $EsMaxMarks, $GraceMarks, $PassFailStat, '-1', $CurrentTime, $ThfMarks, $IsReval, 'Y', 'N');
                    
                    MarksCalculation($sel_session,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$EsId,$EndOfSeq,$ChildEsId,$EfRgId,$AfId,$EfId,$EfCgId,$CurrentTime,'-1',$GroupMasters,'I',$ArrayOfSubIntExtId);
                    //$MessageType["Marks_Entry_Status_$MarksEntryChildEsId"]="Marks Entry Done For Combination $MarksEntryChildEsId";
                }
            }

            foreach($TemplateJsonDecode as $IndexOf => $SingleElement){
                $FieldId=$SingleElement['FieldId'];
                if(strpos($FieldId,"G-") !== false){
                    $ArrOfGroupDetail=explode("-",$FieldId);
                    $GroupIdentifier=$ArrOfGroupDetail[0];
                    $GroupId=$ArrOfGroupDetail[1];
                    if($GroupIdentifier=='G' and array_search($GroupId, array_column($ArrOfGroupMaster, 'GroupId'))!== false){
                        $IndexOfGroupDetails=array_search($GroupId, array_column($ArrOfGroupMaster, 'GroupId'));
                        $GroupMaxMarks=$ArrOfGroupMaster[$IndexOfGroupDetails]['GroupEsMaxMarks'];
                        $GroupMinMarks=$ArrOfGroupMaster[$IndexOfGroupDetails]['GroupEsMinMarks'];

                        $IndexOfGroupMarks=$SingleElement['MainFieldName'];
                        $IndexOfGroupGraceMarks=$SingleElement['GraceFieldName'];
                        $IndexOfGroupThfMarks=$SingleElement['ThfFieldName'];

                        $GroupMarks=$ArrOfStudentData[$IndexOfGroupMarks];
                        $GroupGraceMarks=$ArrOfStudentData[$IndexOfGroupGraceMarks];
                        $GroupThfMarks=$ArrOfStudentData[$IndexOfGroupThfMarks];

                        $GroupMarks1=$GroupMarks+$GroupGraceMarks+$GroupThfMarks;
                        $GroupMarks=$GroupMarks+$GroupThfMarks;

                        $GrpPassFailStat=0;
                        if($GroupMarks1>=$GroupMinMarks){
                            $GrpPassFailStat=1;
                        }

                        if($GroupMarks1>$GroupMaxMarks){
                            $MessageType["Marks_Entry_Status_$MarksEntryChildEsId"]="Marks Obtained $FinalMarks Are Greater Than Max Marks $EsMaxMarks For Combination $MarksEntryChildEsId";
                            $DoNotProcessResult=true;
                        }
                        else{
                            $ArrOfTotalGrace[]=$GroupGraceMarks;
                            $ArrOfTotalThf[]=$GroupThfMarks;
    
                            InsertMarks($sel_session, $SnSrNo, $ExmId, $ExmSrNo, $EmId, '-11', 'G', $GroupId, $CgId, $EfRgId, $AfId, $EfId, $GroupMarks, $GroupMinMarks, $GroupMaxMarks, $GroupGraceMarks, $GrpPassFailStat, '-3', $CurrentTime, $GroupThfMarks, $IsReval, 'Y', 'N');
                        }
                    }
                }
            }
        }
        
        $EfObtMarks=$FinalStudentData[Obtained_Total_Marks];
        $EfObtMarks2=$FinalStudentData[Appearing_Subject_Obtained_Total_Marks];
        $EfMaxMark=$FinalStudentData[Total_Marks];
        $EfMaxMark2=$FinalStudentData[Appearing_Subject_Total_Marks];
        $EfResult=$FinalStudentData[Result_P_F_H];
        $EfPC=$FinalStudentData[Percentage];
        $EfPC2=$FinalStudentData[Appearing_Subject_Percentage];
        $TotalObtCG=$FinalStudentData[Obtained_Credits];
        $FinalTotalCredits=$FinalStudentData[Total_Credits];
        $EfSGPI=$FinalStudentData[SGPI];
        $EfCGPA=$FinalStudentData[CGPI];
        $EfGrdPts=$FinalStudentData[Grade];
        $EfStateNo=$FinalStudentData[Marksheet_Sr_No];
        $EfResDeclDt=$FinalStudentData[Result_Date_YYYY_MM_DD];
        $EfSrNo=$FinalStudentData[Total_Attempts];

        if($EfResult=='PASS'){
            $EfResult="P";
        }else{
            $EfResult="F";
        }

        $EfRuleRem="|".$FinalStudentData[Grace_Ordinance]."|";

        if($EfMaxMark=='' or $EfMaxMark=='0'){
            $EfMaxMark=$EmMaxTot;
        }

        if($EfPC==''){
            $EfPC=(100*$EfObtMarks)/$EfMaxMark;
        }

        if($EfPC2==''){
            $EfPC=(100*$EfObtMarks2)/$EfMaxMark2;
        }

        unset($ArrOfPassedSubjects);
        unset($ArrOfFailedSubjects);
        unset($ArrOfTillDatePassedEsId);
        unset($ArrOfTillDateFailedEsId);
        unset($ArrOfPrevPassedSubjects);
        unset($EfFailEsCountp);

        //patch to get admission subjects
        $SqlAdmsnForm="select AdmEsId from CtAdmsnForm where AfId=$AfId limit 1";
        $ResAdmsnForm=fexecute($SqlAdmsnForm);
        while($GetAdmsnForm=farray_fetch($ResAdmsnForm)){
            extract($GetAdmsnForm);
            $ArrOfAdmEsId=array_unique(array_filter(explode("|",$AdmEsId)));
        }

        //patch to get passed subjects in current examination
        $SqlMarksEntry="select EsId, PassFailStat, ExmId as MarksExmId from CtStuMarksMaster where RgNo='$RgNo' and EmId=$EmId and ExmSrNo<=$ExmSrNo and EsId IN ( '" . implode($ArrOfExamFormElgEsId, "', '") . "' ) and ChildEsId IN ( '|" . implode($ArrOfExamFormElgEsId, "|', '|") . "|' )";
        $ResMarksEntry=fexecute($SqlMarksEntry);
        while($GetMarksEntry=farray_fetch($ResMarksEntry)){
            extract($GetMarksEntry);
            if($PassFailStat==1 and $MarksExmId==$ExmId){
                $ArrOfPassedSubjects[]=$EsId;
            }
            elseif($PassFailStat==0 and $MarksExmId==$ExmId){
                $ArrOfFailedSubjects[]=$EsId;
            }


            if($PassFailStat==1 and $MarksExmId!=$ExmId){
                $ArrOfPrevPassedSubjects[]=$EsId;
            }

            if($PassFailStat==1){
                $ArrOfTillDatePassedEsId[$EsId]=$EsId;
            }
        }

        //code to get passed subjects
        $EfPasEsId="";
        if(sizeof($ArrOfPassedSubjects)>0){
            $EfPasEsId="|".implode("|",$ArrOfPassedSubjects)."|";
        }

        //code to get previously passed subjects
        $EfPrevPasEsId="";
        if(sizeof($ArrOfPrevPassedSubjects)>0){
            $EfPrevPasEsId="|".implode("|",$ArrOfPrevPassedSubjects)."|";
        }

        //code to get failed subjects array
        foreach($ArrOfAdmEsId as $SingleAdmEsId){
            if(!in_array($SingleAdmEsId,$ArrOfTillDatePassedEsId)){
                $ArrOfTillDateFailedEsId[$SingleAdmEsId]=$SingleAdmEsId;
            }
        }

        //code to get failed subjects count
        $EfFailEsCountp=sizeof($ArrOfTillDateFailedEsId);

        if($EfFailEsCountp>0){
            $AtndEsId=$ExmEsId="|".implode("|",$ArrOfTillDateFailedEsId)."|";
        }

        if($EfObtMarks>$EfMaxMark){
            $DoNotProcessResult=true;
            $MessageType["Obt_Marks_Max_Marks"]="Marks Obtained Are Greater Than Max Marks";
        }
        

        $ArrOfTotalGrace[]=$GroupGraceMarks;
        $ArrOfTotalThf[]=$GroupThfMarks;

        $InsEfThfMarks=array_sum($ArrOfTotalThf);
        $EfGraceMarks=array_sum($ArrOfTotalGrace);

        if($EfSrNo<=0){
            $SqlExamFormAtmpt="select count(EfId) as NoOfAttempts from ExamForms where EfEmId=$EmId and ExmSrNo<$ExmSrNo and EfRgId='$EfRgId' and AfId=$AfId and ResProStat=1";
            $ResExamFormAtmpt=fexecute($SqlExamFormAtmpt);
            $GetExamFormAtmpt=farray_fetch($ResExamFormAtmpt);
            extract($GetExamFormAtmpt);
            $EfSrNo=$NoOfAttempts+1;
        }

        if($DoNotProcessResult!=true){
            $UpdTotMarks="update ExamForms set EfRemark='$AbsentSubCount', EfFailEsCount='$FailedSubCountAfterRp', EfObtMarks='$EfObtMarks', EfMaxMark='$EfMaxMark', EfResult='$EfResult', EfPC='$EfPC', ResProTime='$CurrentTime', ResProStat='1', EfPasEsId='$EfPasEsId', EfGP_CR='$TotalObtCG', EfCredits='$FinalTotalCredits', EfSGPI='$EfSGPI', EfSGPI2='$EfSGPI2', EfCGPA='$EfCGPA', EfGrdPts='$EfGrdPts', EfGrdPtsCgpa='$EfGrdPtsCgpa', EfRuleRem='$EfRuleRem', EfThfFlag='$InsEfThfFlag', EfThfMarks='$InsEfThfMarks', EfSubGrace='$EfSubGrace', EfGraceMarks='$EfGraceMarks', EfPress='$EfPress', EfMaxMark2='$EfMaxMark2', EfObtMarks2='$EfObtMarks2', EfPC2='$EfPC2', EfAMaxMarks='$EfAMaxMarks', EfAObtMarks='$EfAObtMarks', EfAResult='$EfAResult', EfGraceReq='$EfGraceReq', EfSrNo='$EfSrNo', EfObtCredits='$EfObtCredits', EfStateNo='|$EfStateNo|', EfPayStat='E', EfHallTkt=1, EfFailEsCount='$EfFailEsCountp', EfResDeclDt='$EfResDeclDt', EfPrevPasEsId='$EfPrevPasEsId', EfSemeResult='P' where ExmId=$ExmId and EfEmId=$EmId and EfRgId='$EfRgId' limit 1";
            $ResTotMarks=fexecute($UpdTotMarks);
        
            if($EfResult!=''){
                $PassFailStat=0;
                if($EfResult=='P'){
                    $PassFailStat=1;
                }

                $UpdAtmptCnt="update CtAdmsnForm set PassFailStat=$PassFailStat, AtndEsId='$AtndEsId', ExmEsId='$ExmEsId', AtmptExmSrNo='$ExmSrNo', PassExmSrNo='$ExmSrNo' where EmId='$EmId' and RgNo='$EfRgId' limit 1";
                $ResUpdAtmptCnt=fexecute($UpdAtmptCnt);
        
                //$MessageType["Result_Processing_Status"]="Result Processing Completed For PR No. $EfRgId";
                $TemplateStatus=1;
            }
        }else{
            $MessageType["Result_Processing_Status"]="Unable To Process Result For PR No. $EfRgId";
            $TemplateStatus=-1;
        }

        $TemplateRemark=json_encode(array($MessageType));
        
        $SqlUpdateTemplate="update TemplateMaster set TemplateStatus=$TemplateStatus, TemplateRemark='$TemplateRemark' where TemplateId=$TemplateId limit 1";
        $ResUpdateTemplate=fexecute($SqlUpdateTemplate);
    }

    $_SESSION['ArrOfCoColleges']=$ArrOfCoColleges;
    
    $TotalData=0;
    $NotProcessedCount=0;
    $ProcessedCount=0;
    $SqlTotalCand1="select TemplateId, TemplateStatus from TemplateMaster where TemplateFor=2 and ExmId=$ExmId and EmId=$EmId and EntryStat=1";
    $ResTotalCand1=fexecute($SqlTotalCand1);
    while($GetTotalCand1=farray_fetch($ResTotalCand1)){
        extract($GetTotalCand1);
        $TotalData++;
        if($TemplateStatus==0){
            $NotProcessedCount++;
        }else{
            $ProcessedCount++;
        }
    }

    if($TotalData>$ProcessedCount and $NotProcessedCount>0){
        new_alert('fa fa-check', 'SUCCESS', $ProcessedCount.' Records Out Of '.$TotalData.' Processed Successfully...!', 'Green', 'close');
        ?><script>
        ajax_combo3("ProcessOldStudentDataSave.php","#ProcessOldData","#ResponseDiv","",".body_overlay","ExamsDiv");
        $(".body_overlay").show();
        setTimeout(function(){ $("#EmId_<? echo $EmId; ?>").prop("checked", true); }, 1000);
        setTimeout(function(){ $("#BtnCreateTempl").trigger("click"); }, 2000);
        </script><?php
    }
    elseif($TotalData==$ProcessedCount and $NotProcessedCount==0){
        $DataOfCoColleges=$_SESSION['ArrOfCoColleges'];
        foreach($DataOfCoColleges as $CoCollegeData){
            foreach($CoCollegeData as $ColumnName => $ColumnValue){
                $$ColumnName=$ColumnValue;
            }

            $SqlCoCollegeCheck="select id as CoCollegeAutoId from cocolleges where SnNo=$sel_session and CfCoId=$CourseId and CfBrId=$BranchId and CfCgId=$CgId and EntryStat=1 limit 1";
            $ResCoCollegeCheck=fexecute($SqlCoCollegeCheck);
            $GetCoCollegeCheck=farray_fetch($ResCoCollegeCheck);
            extract($GetCoCollegeCheck);

            if(!$CoCollegeAutoId){
                $InsCoColleges="insert into cocolleges (`SnNo`, `SnSrNo`,`CCgCode`, `CfCgId`, `CCoCode`, `CfCoId`, `Intake`,`CfIntkLvl`,`CfBrId`,`CfLevelId`,`RecIntake`,`PermIntake`,`YearOfEst`,`EntryStat`,`EntryBy`,`EntryTime`) values ('$sel_session','$SnSrNo','$CgCode','$CgId','$CourseCode','$CourseId','0','2','$BranchId','$CfLevelId','0','0','','1','$LoginId','$CurrentTime')";
                $ResCoColleges=fexecute($InsCoColleges);
            }
        }
        unset($_SESSION['ArrOfCoColleges']);
        new_alert('fa fa-check', 'SUCCESS', 'All Old Data Processing Done Successfully...!', 'Green', 'close');
    }
}

?><script>ajax_combo3("ProcessOldStudentDataSave.php","#ProcessOldData","#ResponseDiv","",".body_overlay","ExamsDiv");</script><?php
exit();
?>
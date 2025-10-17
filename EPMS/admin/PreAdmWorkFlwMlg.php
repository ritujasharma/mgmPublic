<?php
foreach($ArrAdmModeId as $SingleAdmModeId)
{
    //fetch Course, Branch, Exam Sr No. for which this mode of admission is assigned
    $SqlForWhichCourse="select PrefAdmFacId, PrefAdmCoId, PrefAdmBrId, PrefAdmEmSrNo from AdmModePref where PrefSnNo='$sel_session' and PrefAdmModeId='$SingleAdmModeId' and PrefAdmStat='1' and EntryStat='E'";
    $ResForWhichCourse=fexecute($SqlForWhichCourse);
    while($GetForWhcihCourse=farray_fetch($ResForWhichCourse))
    {
        extract($GetForWhcihCourse);
        $ArrOfAllMaster[] = array('PrefAdmFacId'=> $PrefAdmFacId,'PrefAdmCoId'=>$PrefAdmCoId,'PrefAdmBrId'=>$PrefAdmBrId,'PrefAdmEmSrNo'=>$PrefAdmEmSrNo);
    }

    //extracting distinct values of Course, Branch, Exam Sr No.
    $ArrOfAllMaster=array_unique($ArrOfAllMaster,SORT_REGULAR);

    //code to fetch various tie criterias for the merit generation assigned to that Course, Branch, Exam Sr. No.
    foreach($ArrOfAllMaster as $SingleEntry)
    {
        $FacultyId=$SingleEntry['PrefAdmFacId'];
        $CourseId=$SingleEntry['PrefAdmCoId'];
        $BranchId=$SingleEntry['PrefAdmBrId'];
        $EmSrNo=$SingleEntry['PrefAdmEmSrNo'];

        $SqlFetchData="select MeritMasterGrpCode, MeritMasterTieJson from PreAdmMeritMaster where MeritMasterSnNo='$sel_session' and MeritMasterFcId='$FacultyId' and MeritMasterCoId='$CourseId' and MeritMasterBrId='$BranchId' and MeritMasterEmSrNo='$EmSrNo' and MeritMasterAdmMode='$AdmModeType' and MeritMasterEntryStat='1'";
        $ResFetchData=fexecute($SqlFetchData);
        while($GetFetchData=farray_fetch($ResFetchData))
        {
            extract($GetFetchData);
            $ArrOfMeritMasterTieJson=json_decode($MeritMasterTieJson);
            foreach($ArrOfMeritMasterTieJson as $SingleMeritMasterTieJson)
            {
                $ArrOfGroupCode[]=$MeritMasterGrpCode; //merit group code
                $ArrOfGroupQual[]=$Qualifications=$SingleMeritMasterTieJson->Qualifications; //qualifications id used for 
                $ArrOfGroupTies[]=$TieId=$SingleMeritMasterTieJson->TieId; //tie id
                $ArrOfGroupMark[]=$MarksPercent=$SingleMeritMasterTieJson->MarksPercent; //how much percentage of marks should be considered for decision making
                $ArrOfGroupCodeTieComb[]=$MeritMasterGrpCode."-".$TieId; //merit group code + tie id combination
            }
        }
    }
    
    //array of distinct group codes
    $ArrOfDistGrpCode=array_unique($ArrOfGroupCode);

    //code to fetch CET exam marks for merit generation. Not added in join query below due to Merit based admission dont have CET
    if($AdmModeType==3)
    {
        $SqlCetMarks="select a.StudMarks, a.StuId, b.StudReqId from PreAdmAttendMarks as a inner join PreAdmStudRequest as b on a.StuId=b.StudReqStuId and a.StudReqId=b.StudReqId and b.StudReqAdmModeId=a.AdmModeId where a.StudStatus='1' and a.IsActive='1' and b.StudReqStat='1' and b.EntryStat='E' and b.StudReqAdmModeId='$SingleAdmModeId'";
        $ResCetMarks=fexecute($SqlCetMarks);
        while($GetCetMarks=farray_fetch($ResCetMarks))
        {
            extract($GetCetMarks);
            $ArrOfAllMarks[]=array('StudMarks'=> $StudMarks,'StuId'=>$StuId,'StudReqId'=>$StudReqId);
            $ArrOfStuReqId[]=$StudReqId;
            $ArrOfStuId[]=$StuId;
        }
    }

    $ArrOfTieId=['StuTie1', 'StuTie2', 'StuTie3', 'StuTie4', 'StuTie5', 'StuTie6', 'StuTie7'];

    //code to fetch the candidates, cet marks, qualification marks who have applied respective mode of admission
    //join of Personal Profile, Address Details, Reservation Details, Admission Mode Request --> for CET / Merit based admission mode
    $SqlStudentData="select a.StuUniqId, a.StuId, a.StuGender, a.StuBirthDate, b.StuNationality, b.StuDomicile, b.StuRegion, b.StuStateP, c.StuConstiCate, c.StuMinority, c.StuPhyHand, c.StuOrphan, c.StuSocialRes, d.StudReqAdmModeId, d.StudReqId from TabStuPersonal as a inner join TabStuAddress as b inner join TabStuReservation as c inner join PreAdmStudRequest as d on a.StuId=b.StuId and a.StuId=c.StuId and a.StuId=d.StudReqStuId where a.StuStat='1' and b.StuStat='1' and c.StuStat='1' and d.StudReqStat='1' and d.StudReqAdmModeId='$SingleAdmModeId' and a.StuId in ( '" . implode($ArrOfStuId, "', '") . "' ) and d.StudReqId in ( '" . implode($ArrOfStuReqId, "', '") . "' )";
    $ResStudentData=fexecute($SqlStudentData);
    while($GetStudentData=farray_fetch($ResStudentData))
    {
        extract($GetStudentData);

        //code to get CET marks data from above multidimenssional array of respective student
        $ReqIdIndex = array_search($StudReqId, array_column($ArrOfAllMarks, 'StudReqId'));
        $StuIdIndex = array_search($StuId, array_column($ArrOfAllMarks, 'StuId'));
        if($ReqIdIndex==$StuIdIndex)
        {
            $Data=$ArrOfAllMarks[$StuIdIndex]['StudMarks'];
        }

        unset($ArrOfQualId);
        unset($ArrOfQualPercent);
        unset($ArrOfQualMarksJsonData);
        $ArrOfQualId[]="AdmModeId-".$SingleAdmModeId;
        $ArrOfQualPercent[]=$Data;
        
        $SqlQualificationDetails="select StuQualName, StuQualPercent, StuQualMarksJsonData from TabStuQualification where StuUniqId='$StuUniqId' and StuId='$StuId' and StuStat='1' and EntryStat='E'";
        $ResQualificationDetails=fexecute($SqlQualificationDetails);
        while($GetQualificationDetails=farray_fetch($ResQualificationDetails))
        {
            extract($GetQualificationDetails);
            $ArrOfQualId[]=$StuQualName;
            $ArrOfQualPercent[]=$StuQualPercent;
        
            //patch if merit is on the basis of yearly or semester marks of specific qualification...
            $ArrOfStuQualMarksJsonData=json_decode($StuQualMarksJsonData);
            foreach($ArrOfStuQualMarksJsonData as $MyIndex91 => $SingleStuQualMarksJsonData)
            {
                $RowValRand=$ArrOfStuQualMarksJsonData[$MyIndex91]->RowValRand;
                $ColValRand=$ArrOfStuQualMarksJsonData[$MyIndex91]->ColValRand;
                $Config=$ArrOfStuQualMarksJsonData[$MyIndex91]->Config;

                if($RowValRand!='' and $ColValRand!='')
                {
                    foreach($Config as $ConfigIndex => $ConfigVal)
                    {
                        if($ConfigIndex=='Obt')
                        {
                            $YrObtMarks=$ConfigVal;
                        }
                        elseif($ConfigIndex=='Max')
                        {
                            $YrMaxMarks=$ConfigVal;
                        }
                    }

                    $ArrOfQualId[]=$StuQualName.'-'.$RowValRand.'-'.$ColValRand;
                    $ArrOfQualPercent[]=(100*$YrObtMarks)/$YrMaxMarks;
                }
            }
        }
        
        //patch to find for which group candidate has enterred all the qualification data...
        unset($QualiAvaliableForGrpCode);
        unset($QualiNotAvaliableForGrpCode);
        foreach($ArrOfDistGrpCode as $MyIndex1 => $SingleDistGrpCode)
        {
            foreach($ArrOfGroupCode as $MyIndex2 => $SingleGroupCode)
            {
                if($SingleDistGrpCode==$SingleGroupCode)
                {
                    foreach($ArrOfGroupQual[$MyIndex2] as $MyIndex3 => $SingleGroupQualMasterId)
                    {
                        if(in_array($SingleGroupQualMasterId,$ArrOfQualId))
                        {
                            $QualiAvaliableForGrpCode[]=$SingleDistGrpCode;
                        }
                        else
                        {
                            //array of such groups for which candidate not enterred qualification details...
                            $QualiNotAvaliableForGrpCode[]=$SingleDistGrpCode;
                        }
                    }
                }
            }
        }

        $TieSelection='False';
        $Counter=0;
        foreach($ArrOfGroupCode as $MyIndex3 => $SingleGroupCode3)
        {
            //if group is not in not enterred qualification array, then go for tie data generation
            if(!in_array($SingleGroupCode3,$QualiNotAvaliableForGrpCode) and $TieSelection!='True')
            {
                $TieSelection='True';
                $FinalOpGrpCode=$SingleGroupCode3;
                unset($ArrOfRespectiveTieId);
                foreach($ArrOfTieId as $SingleTieId)
                {
                    ++$Counter;
                    if(in_array($FinalOpGrpCode.'-'.$Counter,$ArrOfGroupCodeTieComb))
                    {
                        $LookUpIndexOfTieIdInMeritMaster=array_search($FinalOpGrpCode.'-'.$Counter,$ArrOfGroupCodeTieComb); //getting specific tie index to fetch qulaification
                        $ArrOfRespectiveTieIdQual=$ArrOfGroupQual[$LookUpIndexOfTieIdInMeritMaster]; //array of qualification id with respect to the specific tie
                        unset($ArrofStudPercent);
                        foreach($ArrOfRespectiveTieIdQual as $TieIdIndex => $RespectiveTieIdQual)
                        {
                            $SearchIndexOfStudentQualification=array_search($RespectiveTieIdQual,$ArrOfQualId); //index search of tie qualification id in student qualification array to generate the tie value to store in the merit table
                            $ArrofStudPercent[]=$ArrOfQualPercent[$SearchIndexOfStudentQualification]; // percentage of qualification used for tie decision making
                        }
                        unset($$SingleTieId);
                        $$SingleTieId=array_sum($ArrofStudPercent)/sizeof($ArrofStudPercent);
                    }
                }
            }
        }
        
        $CheckDuplicate=get_val("select StudMeritId from PreAdmStudMerit where StuId='$StuId' and StuSnNo='$sel_session' and AdmModeId='$SingleAdmModeId' and StuMeritStat='1' limit 1","StudMeritId");
        if($CheckDuplicate=='')
        {
            //query to insert data into merit generation table...
            $SqlInsert="INSERT INTO `PreAdmStudMerit`(`StuSnNo`, `StuId`, `AdmModeId`, `StuGender`, `StuBirthDate`, `StuNationality`, `StuDomicile`, `StuStateP`, `StuRegion`, `StuConstiCate`, `StuMinority`, `StuPhyHand`, `StuOrphan`, `StuSocialRes`, `StuTie1`, `StuTie2`, `StuTie3`, `StuTie4`, `StuTie5`, `StuTie6`, `StuTie7`, `GenMeritNo`, `CateMeritNo`, `StuMeritStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$sel_session', '$StuId', '$SingleAdmModeId', '$StuGender', '$StuBirthDate', '$StuNationality', '$StuDomicile', '$StuStateP', '$StuRegion', '$StuConstiCate', '$StuMinority', '$StuPhyHand', '$StuOrphan', '$StuSocialRes', '$StuTie1', '$StuTie2', '$StuTie3', '$StuTie4', '$StuTie5', '$StuTie6', '$StuTie7', '-11', '-11', '1', 'E', '$login_id', '$CurrentTime')";
            $ResInsert=fexecute($SqlInsert);
        }
    }

    $GenMeritNo='0';
    $SqlUpdateMeritId="select StudMeritId, StuConstiCate from PreAdmStudMerit where StuSnNo='$sel_session' and AdmModeId='$SingleAdmModeId' and StuMeritStat='1' and EntryStat='E' order by StuTie1 desc, StuTie2 desc, StuTie3 desc, StuTie4 desc, StuTie5 desc, StuTie6 desc, StuTie7 desc";
    $ResUpdateMeritId=fexecute($SqlUpdateMeritId);
    while($GetUpdateMeritId=farray_fetch($ResUpdateMeritId))
    {
        extract($GetUpdateMeritId);
        $GenMeritNo++;
    
        $ArrOfConstiCate[]=$StuConstiCate;
        $CountConstiCate = array_count_values($ArrOfConstiCate);
        $UpdateMeritId="update PreAdmStudMerit set GenMeritNo='$GenMeritNo', CateMeritNo='$CountConstiCate[$StuConstiCate]' where StudMeritId='$StudMeritId' limit 1";
        $ResultMeritId=fexecute($UpdateMeritId);
    }
}
?>
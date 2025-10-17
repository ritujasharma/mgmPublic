<?php
$ExmSrNo=GetExmSrNo($ExmId);
$SqlCourseMaster="select CfCoId, CoName from Courses where CfFcId=$sel_faculty and EntryStat=1 order by CfFcId";
$ResCourseMaster=fexecute($SqlCourseMaster);
while($GetCourseMaster=farray_fetch($ResCourseMaster)){
    extract($GetCourseMaster);
    $ArrOfCourseMaster[$CfCoId]=array('CourseId'=>$CfCoId,'CourseName'=>$CoName);
    $ArrOfCourseId[]=$CfCoId;
}

$SqlBranchMaster="select CfBrId, branch_name, pattern_name from branch where CfCoId IN ( '" . implode($ArrOfCourseId, "', '") . "' ) and EntryStat=1 order by CfCoId";
$ResBranchMaster=fexecute($SqlBranchMaster);
while($GetBranchMaster=farray_fetch($ResBranchMaster)){
    extract($GetBranchMaster);
    $ArrOfBranchMaster[$CfBrId]=array('CfBrId'=>$CfBrId,'branch_name'=>$branch_name,'pattern_name'=>$pattern_name);
    $ArrOfBranchId[$CfBrId]=$CfBrId;
}

$SqlExamMaster="select EmId, EmName, CfCoId, CfBrId from Exams where CfBrId IN ( '" . implode($ArrOfBranchId, "', '") . "' ) and CfCoId IN ( '" . implode($ArrOfCourseId, "', '") . "' ) and EntryStat=1 order by CfBrId, EmSrNo";
$ResExamMaster=fexecute($SqlExamMaster);
while($GetExamMaster=farray_fetch($ResExamMaster)){
    extract($GetExamMaster);
    $ArrOfExamMaster[$EmId]=array('EmId'=>$EmId,'EmName'=>$EmName,'CfCoId'=>$CfCoId,'CfBrId'=>$CfBrId);
    $ArrOfExamId[$EmId]=$EmId;
}

$SqlWrkFlwMaster="select WrkFlwId, EmId, RgNo, FormStat, CgId from CtStuWrkFlwElgMaster where SnNo=$sel_session and ExmId=$ExmId and EmId IN ( '" . implode($ArrOfExamId, "', '") . "' ) and ElgStat=1 and CgId!='0'";
$ResWrkFlwMaster=fexecute($SqlWrkFlwMaster);
while($GetWrkFlwMaster=farray_fetch($ResWrkFlwMaster)){
    extract($GetWrkFlwMaster);
    $ArrOfWrkFlw[]=array('WrkFlwId'=>$WrkFlwId, 'CgId'=>$CgId, 'EmId'=>$EmId, 'RgNo'=>$RgNo, 'FormStat'=>$FormStat);

    //array of admission forms generated count
    if($WrkFlwId==2){
        $ArrOfAllAdmFormGenerated[]="|".$CgId."_".$EmId."|";
        $ArrOfAllAdmFormGeneratedRgNo[$EmId."|".$RgNo]="|".$CgId."_".$EmId."|";
    }

    //array of admission forms filled count
    if($WrkFlwId==2 and $FormStat==1){
        $ArrOfAllAdmFormFilled[]="|".$CgId."_".$EmId."|";
    }

    //array of admission forms not filled count
    if($WrkFlwId==2 and $FormStat==0){
        $ArrOfAllAdmFormNFilled[]="|".$CgId."_".$EmId."|";
    }

    //array of exam forms generated count
    if($WrkFlwId==3){
        $ArrOfAllExmFormGenerated[]="|".$CgId."_".$EmId."|";
    }

    //array of exam forms filled count
    if($WrkFlwId==3 and $FormStat==1){
        $ArrOfAllExmFormFilled[]="|".$CgId."_".$EmId."|";
    }

    //array of exam forms not filled count
    if($WrkFlwId==3 and $FormStat==0){
        $ArrOfAllExmFormNFilled[]="|".$CgId."_".$EmId."|";
    }

    $ArrOfCgId[$CgId]=$CgId;
    $ArrOfDataEmId[$EmId]=$EmId;
    $ArrOfCgIdEmId[$CgId."_".$EmId]=array('CgId'=>$CgId,'EmId'=>$EmId);
}

//query to get all payment completed exam forms
$SqlExamForms="select EfEmId, EfCgId, EfPayStat, EfRgId, EfEmId, EfCate, ResProStat from ExamForms where ExmId=$ExmId and EfEmId IN ( '" . implode($ArrOfDataEmId, "', '") . "' ) and EfStatus='E'";
$ResExamForms=fexecute($SqlExamForms);
while($GetExamForms=farray_fetch($ResExamForms)){
    extract($GetExamForms);
    
    //array of exam form fees paid
    if($EfPayStat=='S' or $EfPayStat=='E'){
        $ArrOfExamFormFeesPaid[]="|".$EfCgId."_".$EfEmId."|";
    }

    //array of exam form fees not paid
    else{
        $ArrOfExamFormFeesNotPaid[]="|".$EfCgId."_".$EfEmId."|";
    }

    //array of result processed count
    if($ResProStat=='1'){
        $ArrOfExamFormResultProcessed[]="|".$EfCgId."_".$EfEmId."|";
    }
}

$SqlClgMaster="select CgId, CgName, CgCode from Colleges where CgId IN ('" . implode($ArrOfCgId, "', '") . "' )";
$ResClgMaster=fexecute($SqlClgMaster);
while($GetClgMaster=farray_fetch($ResClgMaster)){
    extract($GetClgMaster);
    $ArrOfClgMaster[$CgId]=$CgCode." - ".$CgName;
}

$ArrOfCgId=array_filter($ArrOfCgId);

/*
    ---------------------------
        Registration Data    
    ---------------------------
*/

$SqlPerStuId = "SELECT StuId FROM TabStuPersonal WHERE StuStat='1' AND StuSnNo='$sel_session'";
$ResPerStuId=fexecute($SqlPerStuId);
while($RowPerStuId=farray_fetch($ResPerStuId))
{
    extract($RowPerStuId);
    $ArrOfStuId[] = $StuId;
}
// Student Academic Data
$SqlAcadDetail = "SELECT StuAcadEmId,StuAcadCgId FROM TabStuAcademic AS acad WHERE StuAcadFacId='$sel_faculty' AND StuId IN (  '" . implode($ArrOfStuId, "', '") . "' ) AND StuAcadCoId IN ( '" . implode($ArrOfCourseId, "', '") . "' ) AND StuAcadBrId IN ( '" . implode($ArrOfBranchId, "', '") . "' ) AND StuAcadEmId IN ( '" . implode($ArrOfExamId, "', '") . "' ) AND StuAcadCgId IN ( '" . implode($ArrOfCgId, "', '") . "' ) AND StuStat='1' ORDER BY StuAcadCgId,StuAcadEmId,StuAcadBrId";
$ResAcadDetail=fexecute($SqlAcadDetail);
while($RowAcadDetail=farray_fetch($ResAcadDetail))
{
    extract($RowAcadDetail);
    $ArrOfAllRegistrationData[]="|".$StuAcadCgId."_".$StuAcadEmId."|";
}
/*
    ---------------------------
        Registration Data    
    ---------------------------
*/
?>

<p style="color:green;font-weight:bold;">AF : Admission Form, EF : Exam Form, R : Regular Candidate, X : Repeater Candidate</p>
<?php
foreach($ArrOfExamMaster as $SingleExamMaster)
{
    $CourseId=$SingleExamMaster['CfCoId'];
    $BranchId=$SingleExamMaster['CfBrId'];
    $ExamId=$SingleExamMaster['EmId'];
    if(in_array($ExamId,$ArrOfDataEmId)){
    ?>
    <table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th width="30%" class="text-left text-middle">Course Name : <?php echo $ArrOfCourseMaster[$CourseId]['CourseName']; ?></th>
            <th width="40%" class="text-left text-middle">Branch - Pattern Name : <?php echo $ArrOfBranchMaster[$BranchId]['branch_name']." - ".$ArrOfBranchMaster[$BranchId]['pattern_name']; ?></th>
            <th width="30%" class="text-left text-middle">Exam Name : <?php echo $ArrOfExamMaster[$ExamId]['EmName']; ?></th>
        </tr>
    </thead>
    </table>

    <table id="myTable" class="table table-hover" style="margin-top:-15px;">
    <thead>
        <tr>
            <th width="03%" class="text-center text-middle">No.</th>
            <th width="20%" class="text-left text-middle">College Name</th>
            <th width="07%" class="text-left text-middle">Registration Count</th>
            <th width="07%" class="text-left text-middle">Registration Fees Paid</th>
            <th width="07%" class="text-center text-middle">Total AF (R+X)</th> 
            <th width="07%" class="text-center text-middle">Filled AF</th>
            <th width="07%" class="text-center text-middle">Pending AF</th>
            <th width="07%" class="text-center text-middle">Approved AF</th>
            <th width="07%" class="text-center text-middle">Total EF</th>
            <th width="07%" class="text-center text-middle">Filled EF</th>
            <th width="07%" class="text-center text-middle">Pending EF</th>
            <th width="07%" class="text-center text-middle">Paid EF</th>
            <th width="07%" class="text-center text-middle">Unpaid EF</th>
            <th width="07%" class="text-center text-middle">Result Processed</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $MyCounter=0;
    $CountArrOfAllAdmFormGenerated = array_count_values($ArrOfAllAdmFormGenerated);
    $CountArrOfAllAdmFormFilled = array_count_values($ArrOfAllAdmFormFilled);
    $CountArrOfAllAdmFormNFilled = array_count_values($ArrOfAllAdmFormNFilled);
    $CountArrOfAllExmFormGenerated = array_count_values($ArrOfAllExmFormGenerated);
    $CountArrOfAllExmFormFilled = array_count_values($ArrOfAllExmFormFilled);
    $CountArrOfAllExmFormNFilled = array_count_values($ArrOfAllExmFormNFilled);
    $CountArrOfExamFormFeesPaid = array_count_values($ArrOfExamFormFeesPaid);
    $CountArrOfExamFormFeesNotPaid = array_count_values($ArrOfExamFormFeesNotPaid);
    $CountArrOfExamFormResultProcessed = array_count_values($ArrOfExamFormResultProcessed);
    $CountArrOfAllRegistrationData = array_count_values($ArrOfAllRegistrationData);

    unset($SumArrCountOfAllAdmFormGenerated);
    unset($SumArrCountOfAllAdmFormFilled);
    unset($SumArrCountOfAllAdmFormNFilled);
    unset($SumArrCountOfAllExmFormGenerated);
    unset($SumArrCountOfAllExmFormFilled);
    unset($SumArrCountOfAllExmFormNFilled);
    unset($SumArrCountOfAllExmFormFormFeesPaid);
    unset($SumArrCountOfAllExmFormFormFeesNotPaid);
    unset($SumArrCountOfAdmFormsApproved);
    unset($SumArrCountOfAllResultProcessed);
    unset($SumArrCountOfRegistrationData);
    unset($SumOfPaymentData);

    foreach($ArrOfCgIdEmId as $IndexCgIdEmId => $ValueCgIdEmId)
    {
        if($ExamId==$ValueCgIdEmId['EmId'])
        {
            $CurrentEmId=$ValueCgIdEmId['EmId'];
            $CurrentCgId=$ValueCgIdEmId['CgId'];
                
            /*
                ---------------------------
                    Payment Data    
                ---------------------------
            */
            $SqlPaymentAdm = "SELECT COUNT(DISTINCT(StuId)) AS TotRegFeesPaid FROM PaymentResponse WHERE Module = 'AF' AND PaymentStat = 1 AND SnNo = $sel_session AND EmId = $CurrentEmId AND CgId = $CurrentCgId";
            $ResPaymentAdm=fexecute($SqlPaymentAdm);
            while($RowPaymentAdm=farray_fetch($ResPaymentAdm))
            {
                extract($RowPaymentAdm);
            }

            unset($AllAdmFormRgNo);
            unset($ArrOfPrevAdmForms);
            $CountOfAdmFormsApproved=0;
            foreach($ArrOfAllAdmFormGeneratedRgNo as $IndexOfFormGeneratedRgNo => $ValueOfFormGeneratedRgNo)
            {
                if($ValueOfFormGeneratedRgNo=="|".$CurrentCgId."_".$CurrentEmId."|")
                {
                    $ArrOfEmIdRgId=explode("|",$IndexOfFormGeneratedRgNo);
                    $AllAdmFormRgNo[]=$ArrOfEmIdRgId[1];
                }
            }

            $SqlAdmFormData="select ExmSrNo as AdmExmSrNo, ExmId as AdmExmId, RgNo as AdmRgNo, EfApprovStat from CtAdmsnForm where EmId=$CurrentEmId and RgNo IN ('" . implode($AllAdmFormRgNo, "', '") . "' )";
            $ResAdmFormData=fexecute($SqlAdmFormData);
            while($GetAdmFormData=farray_fetch($ResAdmFormData))
            {
                extract($GetAdmFormData);
                if($ExmSrNo>$AdmExmSrNo)
                {
                    $ArrOfPrevAdmForms[]=$AdmRgNo;
                }

                if(strpos($EfApprovStat,"|".$ExmId."=>1|")!==false)
                {
                    $CountOfAdmFormsApproved++;
                }
                
            }

            $PrevAdmFormNo=sizeof($ArrOfPrevAdmForms);
            $CurrentAdmFormNo=$CountArrOfAllAdmFormGenerated["|".$CurrentCgId."_".$CurrentEmId."|"]-$PrevAdmFormNo;
            $DisplayPrevCurrentAF=" ( ".$CurrentAdmFormNo." + ".$PrevAdmFormNo." ) ";

            $SumArrCountOfAllAdmFormGenerated[]=$CountOfAllAdmFormGenerated=$CountArrOfAllAdmFormGenerated["|".$CurrentCgId."_".$CurrentEmId."|"];
            $SumArrCountOfAllAdmFormFilled[]=$CountOfAllAdmFormFilled=$CountArrOfAllAdmFormFilled["|".$CurrentCgId."_".$CurrentEmId."|"];
            $SumArrCountOfAllAdmFormNFilled[]=$CountOfAllAdmFormNFilled=$CountArrOfAllAdmFormNFilled["|".$CurrentCgId."_".$CurrentEmId."|"];
            $SumArrCountOfAllExmFormGenerated[]=$CountOfAllExmFormGenerated=$CountArrOfAllExmFormGenerated["|".$CurrentCgId."_".$CurrentEmId."|"];
            $SumArrCountOfAllExmFormFilled[]=$CountOfAllExmFormFilled=$CountArrOfAllExmFormFilled["|".$CurrentCgId."_".$CurrentEmId."|"];
            $SumArrCountOfAllExmFormNFilled[]=$CountOfAllExmFormNFilled=$CountArrOfAllExmFormNFilled["|".$CurrentCgId."_".$CurrentEmId."|"];
            $SumArrCountOfAllExmFormFormFeesPaid[]=$CountOfAllExmFormFormFeesPaid=$CountArrOfExamFormFeesPaid["|".$CurrentCgId."_".$CurrentEmId."|"];
            $SumArrCountOfAllResultProcessed[]=$CountOfResultProcessed=$CountArrOfExamFormResultProcessed["|".$CurrentCgId."_".$CurrentEmId."|"];
            $SumArrCountOfAllExmFormFormFeesNotPaid[]=$CountOfAllExmFormFormFeesNotPaid=$CountArrOfExamFormFeesNotPaid["|".$CurrentCgId."_".$CurrentEmId."|"];
            $SumArrCountOfAdmFormsApproved[]=$CountOfAdmFormsApproved;

            $SumArrCountOfRegistrationData[] = $CountOfRegistrationData = $CountArrOfAllRegistrationData["|".$CurrentCgId."_".$CurrentEmId."|"];
            $SumOfPaymentData[] = $TotRegFeesPaid;

            if($CountOfAllAdmFormGenerated==''){ $CountOfAllAdmFormGenerated=0; }
            if($CountOfAllAdmFormFilled==''){ $CountOfAllAdmFormFilled=0; }
            if($CountOfAllAdmFormNFilled==''){ $CountOfAllAdmFormNFilled=0; }
            if($CountOfAllExmFormGenerated==''){ $CountOfAllExmFormGenerated=0; }
            if($CountOfAllExmFormFilled==''){ $CountOfAllExmFormFilled=0; }
            if($CountOfAllExmFormNFilled==''){ $CountOfAllExmFormNFilled=0; }
            if($CountOfAllExmFormFormFeesPaid==''){ $CountOfAllExmFormFormFeesPaid=0; }
            if($CountOfResultProcessed==''){ $CountOfResultProcessed=0; }
            if($CountOfAllExmFormFormFeesNotPaid==''){ $CountOfAllExmFormFormFeesNotPaid=0; }
            if($CountOfRegistrationData==''){ $CountOfRegistrationData=0; }

            // mamta
            $CourseId = $ArrOfExamMaster[$CurrentEmId]['CfCoId'];
            $ComboVal = $CurrentCgId.'|'.$CurrentEmId.'|'.$BranchId.'|'.$CourseId;
            $ComboValFocus = $CurrentCgId.'_'.$CurrentEmId.'_'.$BranchId.'_'.$CourseId;

            // For total count
            $ComboValForSum = 'AllClg|'.$CurrentEmId.'|'.$BranchId.'|'.$CourseId;
            $ComboValForSumFocus = 'AllClg_'.$CurrentEmId.'_'.$BranchId.'_'.$CourseId;
            ?>
            <tr>
                <td class="text-center text-middle"><?php echo ++$MyCounter; ?></td>
                <td class="text-left text-middle"><?php echo $ArrOfClgMaster[$CurrentCgId]; ?></td>
                <td class="text-center text-middle"><?php echo $CountOfRegistrationData; ?></td>
                <td class="text-center text-middle"><?php echo $TotRegFeesPaid; ?></td>
                <td class="text-center text-middle"><?php echo $CountOfAllAdmFormGenerated.$DisplayPrevCurrentAF;?></td>
                <td class="text-center text-middle">
                    <!-- pipe value order [workflowid|status|cg|em|br|co] -->
                    <a href="#" onclick='ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#DetailInfo","",".body_overlay","ShowDetailInformation|AdmFormFilled","2|1|<?php echo $ComboVal; ?>")' id="2_1_<?php echo $ComboValFocus; ?>">
                        <?php echo $CountOfAllAdmFormFilled;?>
                    </a>
                </td>
                <td class="text-center text-middle">
                    <a href="#" onclick='ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#DetailInfo","",".body_overlay","ShowDetailInformation|AdmFormNotFilled","2|0|<?php echo $ComboVal; ?>")' id="2_0_<?php echo $ComboValFocus; ?>">
                        <?php echo $CountOfAllAdmFormNFilled;?>
                    </a>
                </td>
                <td class="text-center text-middle">
                    <a href="#" onclick='ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#DetailInfo","",".body_overlay","ShowDetailInformation|AdmFormApproved","NULL|NULL|<?php echo $ComboVal; ?>")' id="NULL_NULL_<?php echo $ComboValFocus; ?>">
                        <?php echo $CountOfAdmFormsApproved; ?>
                    </a>
                </td>
                <td class="text-center text-middle">
                    <a href="#" onclick='ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#DetailInfo","",".body_overlay","ShowDetailInformation|ExamFormGenerated","3|All|<?php echo $ComboVal; ?>")' id="3_All_<?php echo $ComboValFocus; ?>">
                        <?php echo $CountOfAllExmFormGenerated;?>
                    </a>
                </td>
                <td class="text-center text-middle">
                    <a href="#" onclick='ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#DetailInfo","",".body_overlay","ShowDetailInformation|ExamFormFilled","3|1|<?php echo $ComboVal; ?>")' id="3_1_<?php echo $ComboValFocus; ?>">
                        <?php echo $CountOfAllExmFormFilled;?>
                    </a>
                </td>
                <td class="text-center text-middle">
                    <a href="#" onclick='ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#DetailInfo","",".body_overlay","ShowDetailInformation|ExamFormNotFilled","3|0|<?php echo $ComboVal; ?>")' id="3_0_<?php echo $ComboValFocus; ?>">
                        <?php echo $CountOfAllExmFormNFilled;?>
                    </a>
                </td>
                <td class="text-center text-middle">
                    <a href="#" onclick='ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#DetailInfo","",".body_overlay","ShowDetailInformation|ExamFormFees","1|NULL|<?php echo $ComboVal; ?>")' id="1_NULL_<?php echo $ComboValFocus; ?>">
                        <?php echo $CountOfAllExmFormFormFeesPaid;?>
                    </a>
                </td>
                <td class="text-center text-middle">
                    <a href="#" onclick='ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#DetailInfo","",".body_overlay","ShowDetailInformation|ExamFormFees","-1|NULL|<?php echo $ComboVal; ?>")' id="-1_NULL_<?php echo $ComboValFocus; ?>">
                        <?php echo $CountOfAllExmFormFormFeesNotPaid;?>
                    </a>
                </td>
                <td class="text-center text-middle">
                    <a href="#" onclick='ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#DetailInfo","",".body_overlay","ShowDetailInformation|ExamFormFees","NULL|1|<?php echo $ComboVal; ?>")' id="NULL_1_<?php echo $ComboValFocus; ?>">
                        <?php echo $CountOfResultProcessed;?>
                    </a>
                </td>
            </tr>
            <?php
        }
    }
    ?>
    </tbody>
    <thead class="totalCount">
        <tr>
            <th class="text-center text-middle">#</th>
            <th class="text-left text-middle">Total Summary</th>
            <th class="text-center text-middle">
                <?php echo array_sum($SumArrCountOfRegistrationData); ?>
            </th>
            <th class="text-center text-middle">
                <?php echo array_sum($SumOfPaymentData); ?>
            </th>
            <th class="text-center text-middle">
                <?php echo array_sum($SumArrCountOfAllAdmFormGenerated); ?>
            </th>
            <th class="text-center text-middle">
                <a href="#" onclick='ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#DetailInfo","",".body_overlay","ShowDetailInformation|AllClg","2|1|<?php echo $ComboValForSum; ?>")' id="2_1_<?php echo $ComboValForSumFocus; ?>">
                    <?php echo array_sum($SumArrCountOfAllAdmFormFilled); ?>
                </a>
            </th>
            <th class="text-center text-middle">
                <a href="#" onclick='ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#DetailInfo","",".body_overlay","ShowDetailInformation|AllClg","2|0|<?php echo $ComboValForSum; ?>")' id="2_0_<?php echo $ComboValForSumFocus; ?>">
                    <?php echo array_sum($SumArrCountOfAllAdmFormNFilled); ?>
                </a>
            </th>
            <th class="text-center text-middle">
                <a href="#" onclick='ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#DetailInfo","",".body_overlay","ShowDetailInformation|AdmFormApproved","NULL|NULL|<?php echo $ComboValForSum; ?>")' id="NULL_NULL_<?php echo $ComboValForSumFocus; ?>">
                    <?php echo array_sum($SumArrCountOfAdmFormsApproved); ?>
                </a>
            </th>
            <th class="text-center text-middle">
                <a href="#" onclick='ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#DetailInfo","",".body_overlay","ShowDetailInformation|ExamFormGenerated","3|All|<?php echo $ComboValForSum; ?>")' id="3_All_<?php echo $ComboValForSumFocus; ?>">
                    <?php echo array_sum($SumArrCountOfAllExmFormGenerated); ?>
                </a>
            </th>
            <th class="text-center text-middle">
                <a href="#" onclick='ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#DetailInfo","",".body_overlay","ShowDetailInformation|ExamFormGenerated","3|1|<?php echo $ComboValForSum; ?>")' id="3_1_<?php echo $ComboValForSumFocus; ?>">
                    <?php echo array_sum($SumArrCountOfAllExmFormFilled); ?>
                </a>
            </th>
            <th class="text-center text-middle">
                <a href="#" onclick='ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#DetailInfo","",".body_overlay","ShowDetailInformation|ExamFormGenerated","3|0|<?php echo $ComboValForSum; ?>")' id="3_0_<?php echo $ComboValForSumFocus; ?>">
                    <?php echo array_sum($SumArrCountOfAllExmFormNFilled); ?>
                </a>
            </th>
            <th class="text-center text-middle">
                <a href="#" onclick='ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#DetailInfo","",".body_overlay","ShowDetailInformation|ExamFormFees","1|NULL|<?php echo $ComboValForSum; ?>")' id="1_NULL_<?php echo $ComboValForSumFocus; ?>">
                    <?php echo array_sum($SumArrCountOfAllExmFormFormFeesPaid); ?>
                </a>
            </th>
            <th class="text-center text-middle">
                <a href="#" onclick='ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#DetailInfo","",".body_overlay","ShowDetailInformation|ExamFormFees","-1|NULL|<?php echo $ComboValForSum; ?>")' id="-1_NULL_<?php echo $ComboValForSumFocus; ?>">
                    <?php echo array_sum($SumArrCountOfAllExmFormFormFeesNotPaid); ?>
                </a>
            </th>
            <th class="text-center text-middle">
                <a href="#" onclick='ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#DetailInfo","",".body_overlay","ShowDetailInformation|ExamFormFees","NULL|1|<?php echo $ComboValForSum; ?>")' id="NULL_1_<?php echo $ComboValForSumFocus; ?>">
                    <?php echo array_sum($SumArrCountOfAllResultProcessed); ?>
                </a>
            </th>
        </tr>
    </thead>
    </table>
    <?php
    }
}
// To get summed count detail of particular combination
$JsonEmCgId = json_encode($ArrOfCgIdEmId);
?>
<input type="hidden" name="ArrMasterCgEmId" id="ArrMasterCgEmId" value='<?php echo $JsonEmCgId; ?>'>
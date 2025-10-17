<?php
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=ExamActivityReport.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  

$login_id=$_SESSION['login_id'];
$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$FacName=GetMasterName('Faculty',$sel_faculty);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style type="text/css">
        .text-center{ text-align: center; }
        .text-left{ text-align: left; }
    </style>
</head>
<body>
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
    $ArrOfClgMaster[$CgId]=$CgCode." : ".$CgName;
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

$ColSpanHead = '14';
?>
<table border="1" width="100%" style="border-collapse: collapse;">
<thead>
    <tr><th colspan="<?php echo $ColSpanHead; ?>" width="30%" class="text-center">Academic Year : <?php echo $SnName; ?></th></tr>
    <tr><th colspan="<?php echo $ColSpanHead; ?>" width="40%" class="text-center">Examination : <?php echo $ExmName; ?></th></tr>
    <tr><th colspan="<?php echo $ColSpanHead; ?>" width="30%" class="text-center">Faculty : <?php echo $FacName; ?></th></tr>
</thead>
</table>
<?php
foreach($ArrOfExamMaster as $SingleExamMaster){
    $CourseId=$SingleExamMaster['CfCoId'];
    $BranchId=$SingleExamMaster['CfBrId'];
    $ExamId=$SingleExamMaster['EmId'];
    if(in_array($ExamId,$ArrOfDataEmId)){
    ?>
    <table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th colspan="<?php echo $ColSpanHead; ?>" width="30%" style="">Course Name : <?php echo $ArrOfCourseMaster[$CourseId]['CourseName']; ?></th>
        </tr>
        <tr>
            <th colspan="<?php echo $ColSpanHead; ?>" width="40%" style="">Branch - Pattern Name : <?php echo $ArrOfBranchMaster[$BranchId]['branch_name']." - ".$ArrOfBranchMaster[$BranchId]['pattern_name']; ?></th>
        </tr>
        <tr>
            <th colspan="<?php echo $ColSpanHead; ?>" width="30%" style="">Exam Name : <?php echo $ArrOfExamMaster[$ExamId]['EmName']; ?></th>
        </tr>
    </thead>
    </table>

    <table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th width="02%" class="text-center">No.</th>
            <th width="28%" class="text-left">College Name</th>
            <th width="07%" style="text-align:left">Registration Count</th>
            <th width="07%" style="text-align:left">Registration Fees Paid</th>
            <th width="07%" class="text-center">Total AF (R+X)</th> 
            <th width="07%" class="text-center">Filled AF</th>
            <th width="07%" class="text-center">Pending AF</th>
            <th width="07%" class="text-center">Approved AF</th>
            <th width="07%" class="text-center">Total EF</th>
            <th width="07%" class="text-center">Filled EF</th>
            <th width="07%" class="text-center">Pending EF</th>
            <th width="07%" class="text-center">Paid EF</th>
            <th width="07%" class="text-center">Unpaid EF</th>
            <th width="07%" class="text-center">Result Processed</th>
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

    foreach($ArrOfCgIdEmId as $IndexCgIdEmId => $ValueCgIdEmId){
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
                foreach($ArrOfAllAdmFormGeneratedRgNo as $IndexOfFormGeneratedRgNo => $ValueOfFormGeneratedRgNo){
                    if($ValueOfFormGeneratedRgNo=="|".$CurrentCgId."_".$CurrentEmId."|"){
                        $ArrOfEmIdRgId=explode("|",$IndexOfFormGeneratedRgNo);
                        $AllAdmFormRgNo[]=$ArrOfEmIdRgId[1];
                    }
                }

                $SqlAdmFormData="select ExmSrNo as AdmExmSrNo, ExmId as AdmExmId, RgNo as AdmRgNo, EfApprovStat from CtAdmsnForm where EmId=$CurrentEmId and RgNo IN ('" . implode($AllAdmFormRgNo, "', '") . "' )";
                $ResAdmFormData=fexecute($SqlAdmFormData);
                while($GetAdmFormData=farray_fetch($ResAdmFormData)){
                    extract($GetAdmFormData);
                    if($ExmSrNo>$AdmExmSrNo){
                        $ArrOfPrevAdmForms[]=$AdmRgNo;
                    }

                    if(strpos($EfApprovStat,"|".$ExmId."=>1|")!==false){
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
            ?>
            <tr>
                <td class="text-center"><?php echo ++$MyCounter; ?></td>
                <td class="text-left"><?php echo $ArrOfClgMaster[$CurrentCgId]; ?></td>
                <td class="text-center"><?php echo $CountOfRegistrationData; ?></td>
                <td class="text-center"><?php echo $TotRegFeesPaid; ?></td>
                <td class="text-center"><?php echo $CountOfAllAdmFormGenerated.$DisplayPrevCurrentAF;?></td>
                <td class="text-center"><?php echo $CountOfAllAdmFormFilled;?></td>
                <td class="text-center"><?php echo $CountOfAllAdmFormNFilled;?></td>
                <td class="text-center"><?php echo $CountOfAdmFormsApproved; ?></td>
                <td class="text-center"><?php echo $CountOfAllExmFormGenerated;?></td>
                <td class="text-center"><?php echo $CountOfAllExmFormFilled;?></td>
                <td class="text-center"><?php echo $CountOfAllExmFormNFilled;?></td>
                <td class="text-center"><?php echo $CountOfAllExmFormFormFeesPaid;?></td>
                <td class="text-center"><?php echo $CountOfAllExmFormFormFeesNotPaid;?></td>
                <td class="text-center"><?php echo $CountOfResultProcessed;?></td>
            </tr>
            <?php
            }
        }
    ?>
    </tbody>
    <thead>
        <tr>
            <th class="text-center">#</th>
            <th class="text-left">Total Summary</th>
            <th style="text-align:center">
                <?php echo array_sum($SumArrCountOfRegistrationData); ?>
            </th>
            <th style="text-align:center">
                <?php echo array_sum($SumOfPaymentData); ?>
            </th>
            <th class="text-center"><?php echo array_sum($SumArrCountOfAllAdmFormGenerated); ?></th>
            <th class="text-center"><?php echo array_sum($SumArrCountOfAllAdmFormFilled); ?></th>
            <th class="text-center"><?php echo array_sum($SumArrCountOfAllAdmFormNFilled); ?></th>
            <th class="text-center"><?php echo array_sum($SumArrCountOfAdmFormsApproved); ?></th>
            <th class="text-center"><?php echo array_sum($SumArrCountOfAllExmFormGenerated); ?></th>
            <th class="text-center"><?php echo array_sum($SumArrCountOfAllExmFormFilled); ?></th>
            <th class="text-center"><?php echo array_sum($SumArrCountOfAllExmFormNFilled); ?></th>
            <th class="text-center"><?php echo array_sum($SumArrCountOfAllExmFormFormFeesPaid); ?></th>
            <th class="text-center"><?php echo array_sum($SumArrCountOfAllExmFormFormFeesNotPaid); ?></th>
            <th class="text-center"><?php echo array_sum($SumArrCountOfAllResultProcessed); ?></th>
        </tr>
    </thead>
    </table>
    <br>
    <?php
    }
}
?>
</body>
</html>
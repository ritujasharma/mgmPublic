<?php
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$uniq_id=$_SESSION['uniq_id'];

$ArrOfStuRgNo=$_SESSION['ArrOfStuRgNo'];
$ArrOfStuAcadEmId=$_SESSION['ArrOfStuAcadEmId'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d');

$SqlIcrMaster="select SnNo, StuId, RgNo, CfCoId, CfBrId, EmId, EmSrNo, CgId from CtAdmsnForm where RgNo IN ( '" . implode($ArrOfStuRgNo, "', '") . "' )";
$ResIcrMaster=fexecute($SqlIcrMaster);
while($GetIcrMaster=farray_fetch($ResIcrMaster)){
    extract($GetIcrMaster);
    if($EmSrNo % 2 == 0)
    {
        $ArrOfIcrMaster[]=$GetIcrMaster;
        $ArrOfCourseId[]=$CfCoId;
        $ArrOfCfBrId[]=$CfBrId;
    }

    $ArrOfEmId[$EmSrNo]=$EmId;
}

$SqlCourseMaster="select CfCoId, CoName from Courses where CfCoId IN ( '" . implode($ArrOfCourseId, "', '") . "' )";
$ResCourseMaster=fexecute($SqlCourseMaster);
while($GetCourseMaster=farray_fetch($ResCourseMaster)){
    extract($GetCourseMaster);
    $ArrOfCourseMaster[$CfCoId]=$GetCourseMaster;
}

$SqlCourseYearMaster="select CoId, CoYearSrNo, CoYearCode, CoYearName from CoursesYear where CoId IN ( '" . implode($ArrOfCourseId, "', '") . "' ) and CoYearStat=1";
$ResCourseYearMaster=fexecute($SqlCourseYearMaster);
while($GetCourseYearMaster=farray_fetch($ResCourseYearMaster)){
    extract($GetCourseYearMaster);
    $ArrOfCourseYearMaster[$CoId."_".$CoYearSrNo]=$GetCourseYearMaster;
}

$SqlBranchMaster="select CfBrId, concat(branch_name,' - ',pattern_name) as BrName from branch where CfBrId IN ( '" . implode($ArrOfCfBrId, "', '") . "' )";
$ResBranchMaster=fexecute($SqlBranchMaster);
while($GetBranchMaster=farray_fetch($ResBranchMaster)){
    extract($GetBranchMaster);
    $ArrOfBranchMaster[$CfBrId]=$GetBranchMaster;
}

$SqlExamMaster="select EmId, EmName, EmSrNo, EmYrSrNo from Exams where EmId IN ( '" . implode($ArrOfEmId, "', '") . "' )";
$ResExamMaster=fexecute($SqlExamMaster);
while($GetExamMaster=farray_fetch($ResExamMaster)){
    extract($GetExamMaster);
    $ArrOfExamMaster[$EmId]=$GetExamMaster;
}

$SqlActiveAcademicYear="select SnNo as NewSnNo, SnYear from Sessions where SnStatus='O' and SnAdmStat=1 limit 1";
$ResActiveAcademicYear=fexecute($SqlActiveAcademicYear);
while($GetActiveAcademicYear=farray_fetch($ResActiveAcademicYear)){
    extract($GetActiveAcademicYear);
}

$SqlCdIdRepeatYear="select CdId from codes WHERE CdType='CORR_REQ' and CdCode='RY' limit 1";
$ResCdIdRepeatYear=fexecute($SqlCdIdRepeatYear);
while($GetCdIdRepeatYear=farray_fetch($ResCdIdRepeatYear)){
    extract($GetCdIdRepeatYear);
}

$SqlCorrectionRequest="select * from CorrectionRequest where StuPRN IN ( '" . implode($ArrOfStuRgNo, "', '") . "' ) and EntryStat=1 and ReqType=$CdId";
$ResCorrectionRequest=fexecute($SqlCorrectionRequest);
while($GetCorrectionRequest=farray_fetch($ResCorrectionRequest)){
    extract($GetCorrectionRequest);
    $ArrOfCorrectionRequest[$StuSnNo."_".$ReqType."_".$EsCoId."_".$EsCoYear."_".$EsBrId]=$GetCorrectionRequest;
}
?>
<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th width="05%" style="text-align:center">No.</th>
            <th width="08%" style="text-align:center">PR No.</th>
            <th width="10%" style="text-align:center">Old Academic Year</th>
            <th width="10%" style="text-align:center">New Academic Year</th>
            <th width="27%">Course + Branch - Pattern Name</th>
            <th width="15%">Year</th>
            <th width="15%">Exam Name</th>
            <th width="10%" style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $CounterValue=0;
    foreach($ArrOfIcrMaster as $EvenSemAdmsnForm){
        $CounterValue++;
        $FreshAdmRgNo=$EvenSemAdmsnForm['RgNo'];
        $ApproveStat=$EvenSemAdmsnForm['ApproveStat'];
        $FreshAdmSnNo=$EvenSemAdmsnForm['SnNo'];
        $FreshAdmCoId=$EvenSemAdmsnForm['CfCoId'];
        $FreshAdmBrId=$EvenSemAdmsnForm['CfBrId'];
        $FreshAdmEmId=$EvenSemAdmsnForm['EmId'];
        $YearOfEmId=$ArrOfExamMaster[$EmId]['EmYrSrNo'];
        $YearName=$ArrOfCourseYearMaster[$FreshAdmCoId."_".$YearOfEmId]['CoYearName'];
        $EmSrNoOfPrevEmId=array_search($FreshAdmEmId,$ArrOfEmId)-1;
        $ArrOfApplicableEmId=array($ArrOfEmId[$EmSrNoOfPrevEmId], $FreshAdmEmId);
        $JsonApplyRepeatYear=json_encode(array("CounterValue"=>$CounterValue,"RgNo"=>$FreshAdmRgNo,"OldSnNo"=>$FreshAdmSnNo,"NewSnNo"=>$NewSnNo,"CourseId"=>$FreshAdmCoId,"BranchId"=>$FreshAdmBrId,"CgId"=>$CgId,"CourseYear"=>$YearOfEmId,"RepeatEmId"=>implode('|',$ArrOfApplicableEmId)));
        $JsonBase64Encode=base64_encode($JsonApplyRepeatYear);

        $Class="btn btn-primary btn-xs";
        $Caption="Apply To Repeat ";
        $Disabled="";
        if($ArrOfCorrectionRequest[$NewSnNo."_".$CdId."_".$FreshAdmCoId."_".$YearOfEmId."_".$FreshAdmBrId]){
            $Class="btn btn-success btn-xs";
            $Caption="Approval In Progress";
            $Disabled="disabled";
        }

        if($ApproveStat=='A'){
            $Class="btn btn-success btn-xs";
            $Caption="Request Approved";
            $Disabled="disabled";
        }
    ?>
        <tr>
            <td style="text-align:center"><?php echo $CounterValue; ?></td>
            <td style="text-align:center"><?php echo $FreshAdmRgNo; ?></td>
            <td style="text-align:center"><?php echo GetSnName($FreshAdmSnNo); ?></td>
            <td style="text-align:center"><?php echo $SnYear; ?></td>
            <td><?php echo $ArrOfCourseMaster[$FreshAdmCoId]['CoName']." + ".$ArrOfBranchMaster[$FreshAdmBrId]['BrName']; ?></td>
            <td><?php echo $YearName; ?></td>
            <td><?php foreach($ArrOfApplicableEmId as $SingleApplicableEmId){
                echo $ArrOfExamMaster[$SingleApplicableEmId]['EmName']."<br>";
            } ?></td>
            <td> 
                <input class="<?php echo $Class; ?>" type="button" name="btn_save_<?php echo $CounterValue; ?>" id="btn_save_<?php echo $CounterValue; ?>" value="<?php echo $Caption; ?>" onclick='ajax_combo3("ApplyForFreshAdmissionSave.php","#AdmFormList","#ResponseDiv","",".body_overlay","ApplyToRepeatYear","<?php echo $JsonBase64Encode; ?>")' style="width:100%;" <?php echo $Disabled; ?>>
            </td>
        </tr>
    <?php
    }

    foreach($ArrOfCorrectionRequest as $SingleData){
        $CounterValue++;
        $NewData=$SingleData['NewData'];
        $ApproveStat=$SingleData['ApproveStat'];
		if($ApproveStat=='A'){
			
        $JsonBase64Decode= json_decode($NewData);
        foreach($JsonBase64Decode as $Index => $SingleCandidateInformation){
            $$Index=$SingleCandidateInformation;
        }

        $ArrOfApplicableEmId=explode("|",$RepeatEmId);
    ?>
        <tr>
            <td style="text-align:center"><?php echo $CounterValue; ?></td>
            <td style="text-align:center"><?php echo $RgNo; ?></td>
            <td style="text-align:center"><?php echo GetSnName($OldSnNo); ?></td>
            <td style="text-align:center"><?php echo GetSnName($NewSnNo); ?></td>
            <td><?php echo GetMasterName("Courses",$CourseId)." + ".GetMasterName("branch",$BranchId); ?></td>
            <td><?php echo GetMasterName("CoursesYear",$CourseYear,$CourseId); ?></td>
            <td><?php foreach($ArrOfApplicableEmId as $SingleApplicableEmId){
                echo GetMasterName("Exams",$SingleApplicableEmId)."<br>";
            } ?></td>
            <td style="text-align:center"><font color='green'>Approved</font></td>
        </tr>
    <?php
        }
	}
    ?>
    </tbody>
</table>
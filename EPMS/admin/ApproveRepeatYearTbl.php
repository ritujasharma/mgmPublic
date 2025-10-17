<?php
$SqlCdIdRepeatYear="select CdId from codes WHERE CdType='CORR_REQ' and CdCode='RY' limit 1";
$ResCdIdRepeatYear=fexecute($SqlCdIdRepeatYear);
while($GetCdIdRepeatYear=farray_fetch($ResCdIdRepeatYear)){
    extract($GetCdIdRepeatYear);
}

$SqlStudentData="SELECT * FROM `CorrectionRequest` where EntryStat=1 and StuSnNo=$sel_session and ReqType=$CdId and EntryStat=1";
$ResStudentData=fexecute($SqlStudentData);
while($GetStudentData=farray_fetch($ResStudentData)){
    extract($GetStudentData);
    $ArrOfStudentData[]=$GetStudentData;
}

$SqlApprovalFlow="select * from CtWrkFlwProcess where WrkFlwId=8";
$ResApprovalFlow=fexecute($SqlApprovalFlow);
while($GetApprovalFlow=farray_fetch($ResApprovalFlow)){
    extract($GetApprovalFlow);
    $ArrOfApprovalFlow0[$WrkFlwPId]=$GetApprovalFlow;
    $ArrOfApprovalFlow1[$WrkFlwRole]=$GetApprovalFlow;
    $ArrOfApprovalFlow2[$WrkFlwOrder]=$GetApprovalFlow;
}

if($ArrOfApprovalFlow1[$RoleAutoId]==''){
    echo "<font color='red' align='center'><h5>Dear User, You Are Not Authorized To Perform This Action.</h5></font>";
    die();
}
?>
<div id="abc">
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="03%" style="text-align:center;">No.</th>
                    <th width="10%" style="text-align:center;">PR No.</th>
                    <th width="10%" style="text-align:left;">Faculty</th>
                    <th width="35%" style="text-align:left;">Course + Branch Pattern</th>
                    <th width="10%" style="text-align:left;">Year</th>
                    <th width="15%" style="text-align:left;">Exam</th>
                    <th width="07%" style="text-align:center;">Track Data</th>
                    <th width="10%" style="text-align:center;">Approval Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $Counter=0;
                foreach($ArrOfStudentData as $SingleStudentData){
                    $StuSnNo=$SingleStudentData['StuSnNo'];
                    $StuPRN=$SingleStudentData['StuPRN'];
                    $ReqId=$SingleStudentData['ReqId'];
                    $EsCoId=$SingleStudentData['EsCoId'];
                    $EsBrId=$SingleStudentData['EsBrId'];
                    $EsCoYear=$SingleStudentData['EsCoYear'];
                    $NewData=$SingleStudentData['NewData'];
                    $EsEmId=$SingleStudentData['EsEmId'];
                    $ApproveStat=$SingleStudentData['ApproveStat'];

                    $Counter++;
                    $NewDataDecode=json_decode($NewData);

                    $FacultyId=GetMasterId('Faculty',$EsCoId);

                    foreach($NewDataDecode as $IndexName => $SingleData){
                        $$IndexName=$SingleData;
                    }

                    $ArrOfApplicableEmId=explode("|",$RepeatEmId);

                    $OrderOfWrkFlowId=$ArrOfApprovalFlow0[$ApproveStat]['WrkFlwOrder'];
                    $OrderOfWrkFlowStatus=$ArrOfApprovalFlow0[$ApproveStat]['WrkFlwStatus'];

                    if($OrderOfWrkFlowStatus=='E'){
                        $ApprovStatUpdate="A";
                    }elseif($OrderOfWrkFlowStatus=='F'){
                        $ApprovStatUpdate=$ArrOfApprovalFlow2[$OrderOfWrkFlowId+1]['WrkFlwPId'];
                    }

                    if($OrderOfWrkFlowId<$ArrOfApprovalFlow1[$RoleAutoId]['WrkFlwOrder'] and $ApproveStat!='A'){
                        $ActiveClass="btn btn-success btn-xs";
                        $Caption="Approval Pending At Lower End";
                        $DisbaleApproval=true;
                    }
                    elseif($OrderOfWrkFlowId==$ArrOfApprovalFlow1[$RoleAutoId]['WrkFlwOrder'] and $ApproveStat!='A'){
                        $ActiveClass="btn btn-success btn-xs";
                        $Caption="Approve Candidate";
                        $DisbaleApproval=false;
                    }
                    elseif($OrderOfWrkFlowId>$ArrOfApprovalFlow1[$RoleAutoId]['WrkFlwOrder'] or $ApproveStat=='A'){
                        $ActiveClass="btn btn-primary btn-xs";
                        $Caption="Approved";
                        $DisbaleApproval=true;
                    }

                    ?>
                    <tr>
                        <td width="03%" style="text-align:center;"><?php echo $Counter; ?></td>
                        <td width="10%" style="text-align:center;"><?php echo $StuPRN; ?></td>
                        <td width="10%" style="text-align:left;"><?php echo GetMasterName("Faculty",$FacultyId);?></td>
                        <td width="35%" style="text-align:left;"><?php echo GetMasterName("Courses",$EsCoId)." + ".GetMasterName("branch",$EsBrId); ?></td>
                        <td width="10%" style="text-align:left;"><?php echo GetMasterName("CoursesYear",$EsCoYear,$EsCoId); ?></td>
                        <td width="15%" style="text-align:left;">
                        <?php 
                        foreach($ArrOfApplicableEmId as $SingleApplicableEmId){ 
                            echo GetMasterName("Exams",$SingleApplicableEmId)."<br>";
                        }

                        $JsonToPass=base64_encode(json_encode(array('RecordId'=>$ReqId, 'StuPRN'=>$StuPRN, 'CurrentStatus'=>$ApproveStat, 'UpdateStatus'=>$ApprovStatUpdate,'RepeatEmId'=>$RepeatEmId,'StuSnNo'=>$StuSnNo)));

                        ?>
                        </td>
                        <td width="07%" style="text-align:center;"><a target='_blank' href="TrackPrnHistory.php?DataInfo=<?php echo base64_encode($StuPRN); ?>">View</a></td>
                        <td width="10%" style="text-align:center;">
                            <button style="width:100%" type="button" class="<?php echo $ActiveClass; ?>" <?php if($DisbaleApproval==false){?>onclick='ajax_combo3("ApproveRepeatYearSave.php","#RepeatYearFormApprov","#SaveMsg","",".body_overlay","ApproveCandidate","<?php echo $JsonToPass; ?>");' <?php } ?>><?php echo $Caption; ?></button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<?php
require_once("../shared/shared_files.php");
extract($_POST);

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=ElectiveGroupAssignment.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  

$SnName=GetSnName($sel_session);
$FacName=GetMasterName('Faculty',$sel_faculty);
$CoName=GetMasterName("Courses",$sel_course);

$SqlCoColleges="select CfCoId, CfBrId, CfCgId from cocolleges where SnNo=$sel_session and CfCoId=$sel_course order by CfCgId, CfCoId, CfBrId";
$ResCoColleges=fexecute($SqlCoColleges);
while($GetCoColleges=farray_fetch($ResCoColleges)){
    extract($GetCoColleges);
    $ArrOfCoColleges[$CfCgId."_".$CfBrId]=array('CfCoId'=>$CfCoId,'CfBrId'=>$CfBrId,'CfCgId'=>$CfCgId,'EmId'=>$SingleExamMaster['EmId']);
    $ArrOfCollegeId[$CfCgId]=$CfCgId;
}

$SqlCollegeMaster="select CgId, CONCAT(CgCode, ' - ', CgName) AS CgName from Colleges where CgId IN ('" . implode($ArrOfCollegeId, "', '") . "') and EntryStat=1";
$ResCollegeMaster=fexecute($SqlCollegeMaster);
while($GetCollegeMaster=farray_fetch($ResCollegeMaster)){
    extract($GetCollegeMaster);
    $ArrOfClgMaster[$CgId]=$CgName;
}

$SqlBranchMaster="select CfCoId, CfBrId, branch_name, pattern_name from branch where CfCoId=$sel_course and EntryStat=1";
$ResBranchMaster=fexecute($SqlBranchMaster);
while($GetBranchMaster=farray_fetch($ResBranchMaster)){
    extract($GetBranchMaster);
    $ArrOfBranchMaster[$CfBrId]=array('CfCoId'=>$CfCoId, 'CfBrId'=>$CfBrId, 'branch_name'=>$branch_name, 'pattern_name'=>$pattern_name);
    $ArrOfCfBrId[]=$CfBrId;
}

$SqlExamMaster="select CfBrId, EmId, EmName, CfOptGrpCnt, CfCmpGrpCnt from Exams where CfCoId=$sel_course and CfBrId IN ('" . implode($ArrOfCfBrId, "', '") . "') and EntryStat=1 and CfOptGrpCnt>0 and EmGrpClg=1 order by CfCoId, EmSrNo";
$ResExamMaster=fexecute($SqlExamMaster);
while($GetExamMaster=farray_fetch($ResExamMaster)){
    extract($GetExamMaster);
    $ArrOfExamMaster[$EmId]=array('CfBrId'=>$CfBrId, 'EmId'=>$EmId, 'EmName'=>$EmName, 'CfOptGrpCnt'=>$CfOptGrpCnt, 'CfCmpGrpCnt'=>$CfCmpGrpCnt);
    $ArrOfExamId[]=$EmId;
}

$SqlGrpMaster="select OpEmId, OpStrId, OpCode, OpGrpCode, OpGrpName from EsOptions where OpEmId IN ('" . implode($ArrOfExamId, "', '") . "')";
$ResGrpMaster=fexecute($SqlGrpMaster);
while($GetGrpMaster=farray_fetch($ResGrpMaster)){
    extract($GetGrpMaster);
    $ArrOfEsOptions[]=array('OpEmId'=>$OpEmId, 'OpStrId'=>$OpStrId, 'OpCode'=>$OpCode, 'OpGrpCode'=>$OpGrpCode, 'OpGrpName'=>$OpGrpName);
}

$SqlGroupAssignment="select CgId, EmId, AcadEsId from EsColleges where SnNo=$sel_session and Mode=2 and EmId IN ('" . implode($ArrOfExamId, "', '") . "') and CgId IN ('" . implode($ArrOfCollegeId, "', '") . "') and EntryStat=1";
$ResGroupAssignment=fexecute($SqlGroupAssignment);
while($GetGroupAssignment=farray_fetch($ResGroupAssignment)){
    extract($GetGroupAssignment);
    $ArrOfEsColleges[$CgId."-".$EmId]=$AcadEsId;
}
?>
<table id="myTable" class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
    <tr nowrap><th colspan="7" style="text-align:Center"><?php echo UNIVERSITY_NAME_HALLTICKET; ?></th></tr>
    <tr nowrap><th colspan="7" style="text-align:Center">Academic Session : <?php echo $SnName; ?></th></tr>
    <tr nowrap><th colspan="7" style="text-align:Center">Faculty : <?php echo $FacName; ?></th></tr>
    <tr nowrap><th colspan="7" style="text-align:Center">Course : <?php echo $CoName; ?></th></tr>
    <tr nowrap><th colspan="7" style="text-align:Center">Elective Group Assignment Report</th></tr>
</table>

<table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th nowrap style="text-align:center;">No.</th>
            <th nowrap style="text-align:left;">College Name</th>
            <th nowrap style="text-align:left;">Branch - Pattern Name</th>
            <th nowrap style="text-align:left;">Exam Name</th>
            <th nowrap style="text-align:left;">Total Groups</th>
            <th nowrap style="text-align:left;">Selected Groups</th>
            <th nowrap style="text-align:left;">Selected Elective Group Details</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $Counter=0;
    foreach($ArrOfCoColleges as $SingleCoClgArray){
        $SingleCgId=$SingleCoClgArray['CfCgId'];
        $SingleBrId=$SingleCoClgArray['CfBrId'];
        if($ArrOfClgMaster[$SingleCgId]){
            foreach($ArrOfExamMaster as $SingleExamMaster){
                if($SingleExamMaster['CfBrId']==$SingleBrId){
    
                    $SingleEmId=$SingleExamMaster['EmId'];
                    $SingleEmName=$SingleExamMaster['EmName'];
                    $SingleAllGroups=$SingleExamMaster['CfOptGrpCnt'];
                    $GroupSelected=$ArrOfEsColleges[$SingleCgId."-".$SingleEmId];
                    $selectGroupCount=sizeof(json_decode($GroupSelected));
                    if($GroupSelected==''){
                        $GroupSelected='-';
                        $selectGroupCount='0';
                    }
                ?>
                <tr>
                    <td nowrap style="text-align:center;"><?php echo ++$Counter; ?></td>
                    <td nowrap style="text-align:left;"><?php echo $ArrOfClgMaster[$SingleCgId]; ?></td>
                    <td nowrap style="text-align:left;"><?php echo $ArrOfBranchMaster[$SingleBrId]['branch_name']." - ".$ArrOfBranchMaster[$SingleBrId]['pattern_name']; ?></td>
                    <td nowrap style="text-align:left;"><?php echo $SingleEmName; ?></td>
                    <td nowrap style="text-align:left;"><?php echo $SingleAllGroups; ?></td>
                    <td nowrap style="text-align:left;"><?php echo $selectGroupCount; ?></td>
                    <td nowrap style="text-align:left;"><?php echo $GroupSelected; ?></td>
                </tr>
                <?php
                }
            }
        }
    }?>
    </tbody>
</table>
<?php
$JqueryInclude='1';
require_once("../shared/shared_files.php");
extract($_POST);

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=ElectiveGroupWiseStudentCount.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  

$SnName=GetSnName($sel_session);
$FacName=GetMasterName('Faculty',$sel_faculty);
$CoName=GetMasterName("Courses",$sel_course);

if(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
{
    $NameColumns="FullName";
}
elseif(PARAM_CONFIG_MODE=='MGM')
{
    $NameColumns="Name";
}
else
{
    $NameColumns="concat(Name,' ',Father,' ',CfLastName)";
}

if($sel_college!=''){ $CollegeComboCondition=" and CfCgId='$sel_college'"; }
elseif($_SESSION['CgId']!='')
{ 
    $sel_college=$_SESSION['CgId'];
    $CollegeComboCondition = " and CfCgId='$sel_college'"; 
}
$SqlCoColleges="select CfCoId, CfBrId, CfCgId from cocolleges where SnNo=$sel_session and CfCoId=$sel_course $CollegeComboCondition order by CfCgId, CfCoId, CfBrId";
$ResCoColleges=fexecute($SqlCoColleges);
while($GetCoColleges=farray_fetch($ResCoColleges)){
    extract($GetCoColleges);
    $ArrOfCoColleges[$CfCgId."_".$CfBrId]=array('CfCoId'=>$CfCoId,'CfBrId'=>$CfBrId,'CfCgId'=>$CfCgId,'EmId'=>$SingleExamMaster['EmId']);
    $ArrOfCollegeId[$CfCgId]=$CfCgId;
}

$SqlCollegeMaster="select CgId, CgName from Colleges where CgId IN ('" . implode($ArrOfCollegeId, "', '") . "') and EntryStat=1";
$ResCollegeMaster=fexecute($SqlCollegeMaster);
while($GetCollegeMaster=farray_fetch($ResCollegeMaster)){
    extract($GetCollegeMaster);
    $ArrOfClgMaster[$CgId]=$CgName;
}

if($sel_branch!=''){ $BranchComboCondition=" and CfBrId='$sel_branch' limit 1"; }
$SqlBranchMaster="select CfCoId, CfBrId, branch_name, pattern_name from branch where CfCoId=$sel_course and EntryStat=1 $BranchComboCondition";
$ResBranchMaster=fexecute($SqlBranchMaster);
while($GetBranchMaster=farray_fetch($ResBranchMaster)){
    extract($GetBranchMaster);
    $ArrOfBranchMaster[$CfBrId]=array('CfCoId'=>$CfCoId, 'CfBrId'=>$CfBrId, 'branch_name'=>$branch_name, 'pattern_name'=>$pattern_name);
    $ArrOfCfBrId[]=$CfBrId;
}

if($EmId!=''){ $ExamComboCondition=" and EmId='$EmId'"; $ExamLimit = " LIMIT 1"; }
$SqlExamMaster="select CfBrId, EmId, EmName, CfOptGrpCnt, CfCmpGrpCnt from Exams where CfCoId=$sel_course and CfBrId IN ('" . implode($ArrOfCfBrId, "', '") . "') and EntryStat=1 and CfOptGrpCnt>0 and EmGrpClg=1 $ExamComboCondition order by CfCoId, EmSrNo $ExamLimit";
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
<!DOCTYPE html>
<html>
<head>
    <style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
table thead tr {
    background-color:#d8d6d4;
}
table thead th {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
}
table tbody td {
    font-size:12px;
    padding:2px !important;
    padding-left:05px !important;
}
#StuMarksData tr td
{
    border-top: none;border-bottom: 1px solid #ddd;    padding: 4px 0px !important;
}
.text-center{ text-align: center; }
.text-left{ text-align: left; }
#TdSubject label span { display: none; }
</style>
</head>
<body>

<table style="border-collapse: collapse;" border="1">
    <tr nowrap><th colspan="4" style="text-align:Center"><?php echo UNIVERSITY_NAME_HALLTICKET; ?></th></tr>
    <tr nowrap><th colspan="4" style="text-align:Center">Academic Session : <?php echo $SnName; ?></th></tr>
    <tr nowrap><th colspan="4" style="text-align:Center">Faculty : <?php echo $FacName; ?></th></tr>
    <tr nowrap><th colspan="4" style="text-align:Center">Course : <?php echo $CoName; ?></th></tr>
    <tr nowrap><th colspan="4" style="text-align:Center">Elective Group Wise Student Count Report</th></tr>
</table>
<?php

$Counter=0;
foreach($ArrOfCoColleges as $SingleCoClgArray)
{
    $SingleCgId=$SingleCoClgArray['CfCgId'];
    $SingleBrId=$SingleCoClgArray['CfBrId'];
    $SingleCoId=$SingleCoClgArray['CfCoId'];
    if($ArrOfClgMaster[$SingleCgId])
    {
        foreach($ArrOfExamMaster as $SingleExamMaster)
        {
            if($SingleExamMaster['CfBrId']==$SingleBrId)
            {
                $SingleEmId=$SingleExamMaster['EmId'];
                $SingleEmName=$SingleExamMaster['EmName'];
                $SingleAllGroups=$SingleExamMaster['CfOptGrpCnt'];
                $GroupSelected=$ArrOfEsColleges[$SingleCgId."-".$SingleEmId];
                $selectGroupCount=sizeof(json_decode($GroupSelected)); // group count
                // print_r(json_decode($GroupSelected));
                if($GroupSelected=='')
                {
                    $GroupSelected='-';
                    $selectGroupCount='0';
                }
                ?>
                <table style="border-collapse: collapse;" border="1">
                    <thead>
                        <tr>
                            <th colspan="4" class="text-left">College Name: 
                                <?php echo $ArrOfClgMaster[$SingleCgId]; ?></th>
                        </tr>
                        <tr>
                            <th class="text-left" colspan="2">
                                Branch - Pattern Name: <?php echo $ArrOfBranchMaster[$SingleBrId]['branch_name']." - ".$ArrOfBranchMaster[$SingleBrId]['pattern_name'];  ?>
                            </th>
                            <th class="text-left" colspan="2">Exam Name: <?php echo $SingleEmName; ?></th>
                        </tr>
                        <tr>
                            <th class="text-left" colspan="2">Total Groups: <?php echo $SingleAllGroups; ?></th>
                            <th class="text-left" colspan="2">Selected Groups: <?php echo $selectGroupCount; ?></th>
                        </tr>
                    </thead>
                </table>
                <table style="border-collapse: collapse;" border="1">
                    <thead>
                        <th class="text-center" colspan="2">Selected Elective Group Details</th>
                        <th class="text-center" >Student Count</th>
                        <th class="text-center" >Total Student Count</th>
                    </thead>
                    <tbody>
                        <?php 
                            $ArrGrp = json_decode($GroupSelected);
                            unset($ArrGrpWiseStu);
                            unset($ArrAdmSnData); unset($ArrAdmRgNo);
                            foreach ($ArrGrp as $GrpIndex => $GroupCode) 
                            {
                                $StuCnt = 0;
                                // Group wise admission data
                                $SqlAdmForms="select FormNo, AfId, RgNo, AdmEsId, AdmEsOpCode from CtAdmsnForm where SnNo =$sel_session and CgId=$SingleCgId and EmId = $SingleEmId and CfBrId = $SingleBrId and CfCoId = $SingleCoId and AdmEsOpCode LIKE '%|$GroupCode|%'";
                                $ResAdmForms=fexecute($SqlAdmForms);
                                while($GetAdmForms=farray_fetch($ResAdmForms))
                                {
                                    extract($GetAdmForms);
                                    $ArrAdmRgNo[] = $RgNo;
                                    $ArrAdmSnData[$GroupCode][] = array('IcrId' => $FormNo, 'RgNo' => $RgNo);
                                    $StuCnt++;
                                }
                                // student name list from icr table
                                $SqlIcr="select $NameColumns as FullName, CfIsProv, RgNo, FormNo from icrregnforms where RgNo IN ('" . implode($ArrAdmRgNo, "', '") . "') and CfCoId='$sel_course'";
                                $ResIcr=fexecute($SqlIcr);
                                while($GetIcr=farray_fetch($ResIcr))
                                {
                                    extract($GetIcr);
                                    if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
                                    {
                                        $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
                                    }

                                    $ArrOfIcrData[$FormNo]=array('FullName'=>$FullName,'DisplayRgNo'=>$PROV_PRN_IDENTIFIER.$RgNo);
                                }
                                // Group Wise Total Student Count
                                $ArrGrpWiseStu[$GroupCode] = $StuCnt;
                            }
                            // echo "<pre>"; print_r($ArrAdmSnData);
                        ?>
                        <tr>
                            <td class="text-center" colspan="2"><?php echo $GroupSelected; ?></td>
                            <td class="text-center">
                                <?php 
                                unset($Total);
                                foreach ($ArrGrp as $GIndex => $GrpCode) 
                                {
                                    $Total += $ArrGrpWiseStu[$GrpCode];
                                }
                                print_r(implode(', ', $ArrGrpWiseStu));
                                ?>
                            </td>
                            <td class="text-center"><?php echo $Total; ?></td>
                        </tr>
                        <!-- List Of Students -->
                        <?php 
                        foreach ($ArrGrp as $GIndex => $GrpCode) 
                        {
                            ?>
                            <tr>
                                <th class="text-center">Sr. No</th>
                                <th class="text-center">RgNo</th>
                                <th>Student Name</th>
                                <th class="text-center">Group Code</th>
                            </tr>
                            <?php
                            $Counter = 0;
                            foreach ($ArrAdmSnData[$GrpCode] as $AdmIndex => $SinAdmData) 
                            {
                                $IcrId = $SinAdmData['IcrId'];
                                $RgNo = $SinAdmData['RgNo'];
                                $StuName = $ArrOfIcrData[$IcrId]['FullName'];
                                ?>
                                <tr>
                                    <td class="text-center"><?php echo ++$Counter ?></td>
                                    <td class="text-center" style="mso-number-format:'@';"><?php echo $RgNo; ?></td>
                                    <td><?php echo $StuName; ?></td>
                                    <td class="text-center"><?php echo $GrpCode; ?></td>
                                </tr>
                                <?
                            }
                            if ($Counter == 0) 
                            {
                                ?>
                                <tr>
                                    <td style="color: red;text-align: center;" colspan="4">
                                        No Data Found For This Combination
                                    </td>
                                </tr>
                                <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
                <?php
            }
        }
    }
}
?>

</body>
</html>

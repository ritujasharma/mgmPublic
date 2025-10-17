<?php
ini_set ( 'max_execution_time', 1200000); 
$JqueryInclude='1'; 
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);
$SnName=GetSnName($sel_session);
$faculty_name=GetMasterName("Faculty",$sel_faculty);
$CoName=GetMasterName("Courses",$sel_course);
$ExmName=GetExmName($ExmId);
$CgName=GetMasterName("Colleges",$sel_college);

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=EligibleStudentList.xls");  
header("Pragma: no-cache");  
header("Expires: 0"); 

if($sel_branch!='' or $EmId!='')
{
    $BranchCustomCond=" and CfBrId=$sel_branch";
    $ExamssCustomCond=" and EmId=$EmId";
}

$SqlBranchMaster="select CfBrId, branch_name, pattern_name from branch where CfCoId='$sel_course' and EntryStat='1' $BranchCustomCond";
$ResBranchMaster=fexecute($SqlBranchMaster);
while($GetBranchMaster=farray_fetch($ResBranchMaster))
{
    extract($GetBranchMaster);
    $SqlExamMaster="select EmId, EmName from Exams where CfCoId='$sel_course' and CfBrId='$CfBrId' and EntryStat='1' $ExamssCustomCond";
    $ResExamMaster=fexecute($SqlExamMaster);
    while($GeExamMaster=farray_fetch($ResExamMaster))
    {
        extract($GeExamMaster);
        $ArrOfExamId[$EmId]=$EmId;
        $ArrOfExamss[$EmId]=$EmName;
        $ArrOfBranch[$EmId]=$branch_name;
        $ArrOfPatern[$EmId]=$pattern_name;
    }
}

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
if(SEATNO_CAPTION=='SEATNO_CAPTION' or SEATNO_CAPTION=='')
{
    define('SEATNO_CAPTION','Seat No');
}      
?>
<!DOCTYPE html>
<html>
<head>
    <style type="text/css">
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
        .text-left{ text-align: left !important; }
    </style>
</head>
<body>
<?php
echo '<table border="1" width="100%" style="border-collapse: collapse;">
        <thead>
        <tr>
            <th class="text-left" colspan="2"><b>Academic Year : </b>'.$SnName.'</th>
            <th class="text-left" colspan="3"><b>Name of Examination : </b>'.$ExmName.'</th>
        </tr>
        <tr>
            <th class="text-left" colspan="2"><b>Faculty : </b>'.$faculty_name.'</th>
            <th class="text-left" colspan="3"><b>Course : </b>'.$CoName.'</th>
        </tr>
         <tr>
            <th class="text-left" colspan="5"><b>College : </b>'.$CgName.'</th>
        </tr>
        </thead>
</table>';
foreach($ArrOfExamId as $SingleExamId)
{
    ?>
    <br>
    <table border="1" style="border-collapse: collapse;width: 100%">
    <thead>
        <tr>
            <th width="50%" style="text-align:left">Branch Name : <?php echo $ArrOfBranch[$SingleExamId]; ?></th>
            <th width="50%" style="text-align:left">Exam Name : <?php echo $ArrOfExamss[$SingleExamId]; ?></th>
        </tr>
        </thead>
    </table>
    <br>
    <table border="1" style="border-collapse: collapse;">
        <thead>
        <tr>
            <th width="03%" style="text-align:center">No.</th>
            <th width="08%" style="text-align:center">PR No.</th>
            <th width="08%" style="text-align:center"><? echo SEATNO_CAPTION;?></th>
            <th width="16%" style="text-align:left">Candidate Name</th>
            <th width="50%" style="text-align:left">Appearing Subjects</th>
            <?php if($sel_workflow_type=="3"){ ?> 
                <th><b>Payment Status</b></th> <th><b>Payment Date</b></th> 
                <th><b>Payment Amount</b></th>
            <?php } ?>
        </tr>
        </thead>
    <?php
    $Counts=0;
    $CountsFormFill=0;
    $CountFormPend=0;
    $CountFeesPaid=0;
    unset($ArrOfRgNoWrkFlw);
    unset($ArrOfWrkFlwTbl);
    unset($ArrOfStudentName);
    unset($ArrOfEsName);
    unset($ArrOfEfRollNo);
    unset($ArrOfEfPayStat);

    $SqlSubjectMaster="select EsName, EsId from ExamSub where EsEmId='$SingleExamId' and EntryStat='1'";
    $ResSubjectMaster=fexecute($SqlSubjectMaster);
    while($GetSubjectMaster=farray_fetch($ResSubjectMaster))
    {
        extract($GetSubjectMaster);
        $ArrOfEsName[$EsId]=$EsName;
    }

    $SqlFetchData="select * from CtStuWrkFlwElgMaster where ExmId=$ExmId and CgId=$sel_college and EmId=$SingleExamId and WrkFlwId=$sel_workflow_type and ElgStat='1' order by RgNo";
    $ResFetchData=fexecute($SqlFetchData);
    while($GetFetchData=farray_fetch($ResFetchData))
    {
        extract($GetFetchData);
        $ArrOfRgNoWrkFlw[]=$RgNo;
        $ArrOfWrkFlwTbl[]=array('ElgId'=>$ElgId, 'WrkFlwId'=>$WrkFlwId, 'AfId'=>$AfId, 'EfId'=>$EfId, 'RgNo'=>$RgNo, 'ElgStat'=>$ElgStat, 'Extra1'=>$Extra1, 'FormStat'=>$FormStat);
    }

    $SqlIcrName="select RgNo, $NameColumns as StudentName from icrregnforms where RgNo IN ( '" . implode($ArrOfRgNoWrkFlw, "', '") . "' )";
    $ResIcrName=fexecute($SqlIcrName);
    while($GetIcrName=farray_fetch($ResIcrName))
    {
        extract($GetIcrName);
        $ArrOfStudentName[$RgNo]=$StudentName;
    }

    $SqlExamForms="select EfRollNo, EfPayStat, EfCent, EfRgId from ExamForms where EfRgId IN ( '" . implode($ArrOfRgNoWrkFlw, "', '") . "' ) and EfEmId='$SingleExamId' and ExmId='$ExmId'";
    $ResExamForms=fexecute($SqlExamForms);
    while($GetExamForms=farray_fetch($ResExamForms))
    {
        extract($GetExamForms);
        $ArrOfEfRollNo[$EfRgId]=$EfRollNo;
        $ArrOfEfPayStat[$EfRgId]=$EfPayStat;
        $ArrOfEfCent[$EfRgId]=$EfCent;
    }
    
    foreach($ArrOfWrkFlwTbl as $SingleWrkFlwTbl)
    {
        $Counts++;
        $StudEfId=$SingleWrkFlwTbl['EfId'];
        $StudElgId=$SingleWrkFlwTbl['ElgId'];
        $RgNo=$SingleWrkFlwTbl['RgNo'];
        $Extra1=$SingleWrkFlwTbl['Extra1'];
        $FormStat=$SingleWrkFlwTbl['FormStat'];
        $ArrOfAppearSub=array_filter(explode("|",$Extra1));
              
        if($sel_workflow_type==3)
        {
            unset($PaymentStat);
            $PaidStatus = "SELECT PaymentStat, PaymentDate, PaymentAmnt FROM PaymentResponse WHERE Module = 'EF' AND SnNo = $sel_session AND EfId = $StudEfId AND RgNo = '$RgNo' AND PaymentStat = 1 LIMIT 1";
            $ResPaidStatus = fexecute($PaidStatus);
            $RowPaidStatus = farray_fetch($ResPaidStatus);
            extract($RowPaidStatus);
        }
        ?>
        <tbody>
            <tr>
                <td style="text-align:center"><?php echo $Counts;?></td>
                <td style="text-align:center"><?php echo $RgNo; ?></td>
                <td style="text-align:center"><?php echo $ArrOfEfRollNo[$RgNo]; ?></td>
                <td style="text-align:left"><?php echo $ArrOfStudentName[$RgNo]; ?></td>
                <td style="text-align:left"><?php foreach($ArrOfAppearSub as $SingleEsId){ echo $ArrOfEsName[$SingleEsId]."<br>"; } ?></td>
                <?php if($sel_workflow_type=="3")
                { 
                    if ($PaymentStat == 1 && $PaymentStat != '') 
                    { ?> 
                        <td><b><?php echo 'Success'; ?></b></td> 
                        <td ><b><?php echo $PaymentDate; ?></b></td> 
                        <td ><b><?php echo $PaymentAmnt; ?></b></td> 
                    <?php 
                    }
                    else
                    {
                        ?><td></td><td></td><td></td><?php
                    }
                }  
            ?>
            </tr>
        </tbody>
        <?php
    }

    if($Counts==0)
    {
        ?>
        <tbody>
            <tr>
                <td colspan="7" style="text-align:center"><font color='red'>No records found for this combination.</font></td>
            </tr>
        </tbody>
        <?php
    }
    ?>
    </table>
    <?php
}
?>
</body>
</html>

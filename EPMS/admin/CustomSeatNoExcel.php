<?php
require_once("../shared/shared_files.php");
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=CustomSeatNoFile_".rand().".xls");  
header("Pragma: no-cache");  
header("Expires: 0");
$AcadSesName=GetSnName($sel_session);
$ExmName=GetExmName($ExmId);
$FacName=GetMasterName('Faculty',$sel_faculty);
$HeaderColspan=9;
?>
<table border='1'>
    <tr><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center;color:green;">Academic Session : <? echo $AcadSesName; ?></th></tr>
    <tr><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center;color:green;">Name of Examination : <? echo $ExmName; ?></th></tr>
    <tr><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center;color:green;">Faculty : <? echo $FacName; ?></th></tr>
    <tr><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center;color:green;">Examination Appearing Student Information List</th></tr>
</table>
<br>
<br>
<?
$SqlCourseMaster="select CfCoId from Courses where CfFcId='$sel_faculty' and EntryStat='1'";
$ResCourseMaster=fexecute($SqlCourseMaster);
while($GetCourseMaster=farray_fetch($ResCourseMaster))
{
    extract($GetCourseMaster);
    $SqlBranchMaster="select CfBrId from branch where CfCoId='$CfCoId' and EntryStat='1'";
    $ResBranchMaster=fexecute($SqlBranchMaster);
    while($GetBranchMaster=farray_fetch($ResBranchMaster))
    {
        extract($GetBranchMaster);
        $SqlExamMaster="select EmId from Exams where CfBrId='$CfBrId' and EntryStat='1'";
        $ResExamMaster=fexecute($SqlExamMaster);
        while($GetExamMaster=farray_fetch($ResExamMaster))
        {
            extract($GetExamMaster);
            $CoName=GetMasterName('Courses',$CfCoId);
            $BrName=get_val("select concat('Branch Name : ', branch_name ,' - Pattern Name : ', pattern_name) as BranchName from branch where CfBrId='$CfBrId' and EntryStat='1' limit 1","BranchName");
            $EmName=GetMasterName('Exams',$EmId);
            ?>
            <table border='1'>
                <tr><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Program Name : <? echo $CoName; ?></th></tr>
                <tr><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center"><? echo $BrName; ?></th></tr>
                <tr><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Exam Name : <? echo $EmName; ?></th></tr>
            </table>
            <table border='1'>
                <tr>
                    <th style="text-align:Center">Sr. No.</th>
                    <th style="text-align:Center">Identifier 1</th>
                    <th style="text-align:Center">Identifier 2</th>
                    <th style="text-align:Center">PR No.</th>
                    <th style="text-align:left">Candidate Name</th>
                    <th style="text-align:left">Mother Name</th>
                    <th style="text-align:Center">Gender</th>
                    <th style="text-align:Center">College Code</th>
                    <th style="text-align:Center">Seat No.</th>
                </tr>
            <?
            $SqlExamFormMaster="select a.EfId, a.EfRgId, concat(CfLastName,' ',Name,' ',Father) as FullName, Mother, Sex, CgCode from ExamForms as a inner join icrregnforms as b on a.EfRgId=b.RgNo and a.EfFormNo=b.FormNo where a.ExmId='$ExmId' and a.EfEmId='$EmId' and a.EfPayStat='E' and a.EfRollNo=''";
            $GetExamFormMaster=fexecute($SqlExamFormMaster);
            $MyCustomCounter=0;
            while($ResExamFormMaster=farray_fetch($GetExamFormMaster))
            {
                extract($ResExamFormMaster);
                $MyCustomCounter++;
                ?>
                <tr>
                    <td nowrap style="text-align:Center"><? echo ++$SrNo; ?></td>
                    <td nowrap style="mso-number-format:'@';text-align:Center"><? echo $EfId; ?></td>
                    <td nowrap style="mso-number-format:'@';text-align:Center"><? echo base64_encode($EfId); ?></td>
                    <td nowrap style="mso-number-format:'@';text-align:Center"><? echo $EfRgId; ?></td>
                    <td nowrap><? echo $FullName; ?></td>
                    <td nowrap><? echo $Mother; ?></td>
                    <td nowrap style="mso-number-format:'@';text-align:Center"><? echo $Sex; ?></td>
                    <td nowrap style="mso-number-format:'@';text-align:Center"><? echo $CgCode; ?></td>
                    <td nowrap style="mso-number-format:'@';text-align:Center"></td>
                </tr>
                <?
            }

            if($MyCustomCounter==0)
            {
                ?>
                <table border='1'>
                <tr><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center;color:red;">No Records Found For This Combination...!</th></tr>
                </table>
                <?
            }
            ?>
            </table>
            <br>
            <br>
            <?
        }
    }
}
?>
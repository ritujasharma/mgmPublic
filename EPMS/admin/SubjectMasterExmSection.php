<?php  
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=Subject_Master.xls");  
header("Pragma: no-cache");  
header("Expires: 0");
?>
<table  border='1' style=' border-collapse: collapse;'>
<tr>
    <th>Sr.No.</th>
    <th>Course Code</th>
    <th>Course Name</th>
    <th>Branch Code</th>
    <th>Branch Name</th>
    <th>Exam Code</th>
    <th>Exam Name</th>
    <th>Subject Code</th>
    <th>Subject Name</th>
    <th>Subject Hierarchy</th>
    <th>Identifier</th>
</tr>
<?
$SqlCourseMaster="select CoFcCode, CfCoId, CoCode, CoName from Courses where EntryStat='1'";
$ResCourseMaster=fexecute($SqlCourseMaster);
while($GetCourseMaster=farray_fetch($ResCourseMaster))
{
    extract($GetCourseMaster);
    //echo "<br>".$CoCode."--->".$CoName;
    $SqlBranch="select CfBrId, branch_code, branch_name from branch where CfCoId='$CfCoId' and EntryStat='1'";
    $ResBranch=fexecute($SqlBranch);
    while($GetBranch=farray_fetch($ResBranch))
    {
        extract($GetBranch);
        //echo "<br>".$branch_code."--->".$branch_name;
        $SqlExam="select EmId, EmCode, EmName from Exams where CfBrId='$CfBrId' and CfCoId='$CfCoId' and EntryStat='1' order by EmSrNo";
        $ResExam=fexecute($SqlExam);
        while($GetExam=farray_fetch($ResExam))
        {
            extract($GetExam);
            //echo "<br>".$EmCode."--->".$EmName;
            $SqlSubject="select EsId, EsCode, EsName from ExamSub where EsEmId='$EmId' and EsType='S' and EntryStat='1'";
            $ResSubject=fexecute($SqlSubject);
            while($GetSubject=farray_fetch($ResSubject))
            {
                extract($GetSubject);
                //echo "<br>".$CoCode."--->".$branch_code."--->".$EmCode."--->".$EsCode."--->".$EsName;
                $SqlChildEsId="select EsId, EsCode, EsName, EsType, EsThPr from ExamSub where EsPSubId='$EsId' and EntryStat='1' and CfEndOfSub='Y'";
                $ResChildEsId=fexecute($SqlChildEsId);
                while($GetChildEsId=farray_fetch($ResChildEsId))
                {
                    $CEsId=$GetChildEsId['EsId'];
                    $CEsCode=$GetChildEsId['EsCode'];
                    $CEsName=$GetChildEsId['EsName'];
                    $CEsType=$GetChildEsId['EsType'];
                    $CEsThPr=$GetChildEsId['EsThPr'];
                    $PipeChildEsId=GetChildEsId($CEsId,'|');
                    $GetChildEsName=implode(" - ",GetHeaderName($PipeChildEsId,'1',"1"));
                    //echo "<br>".$CoCode."--->".$branch_code."--->".$EmCode."--->".$EsCode."--->".$EsName."--->".$GetChildEsName."--->".$CEsId;
                    ?>
                    <tr>
                        <td><? echo ++$Counter; ?></td>
                        <td><? echo $CoCode; ?></td>
                        <td><? echo $CoName; ?></td>
                        <td><? echo $branch_code; ?></td>
                        <td><? echo $branch_name; ?></td>
                        <td><? echo $EmCode; ?></td>
                        <td><? echo $EmName; ?></td>
                        <td><? echo $EsCode; ?></td>
                        <td><? echo $EsName; ?></td>
                        <td><? echo $GetChildEsName; ?></td>
                        <td><? echo $CEsId; ?></td>
                    </tr>
                    <?
                }
            }
        }
    }
}
?>

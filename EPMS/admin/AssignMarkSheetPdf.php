<?

require_once("../shared/shared_files.php");
extract($_POST);
if(empty($ExmId) or empty($sel_session))
{
    ?><script>alert("Please select Academic Year or Name of Examination...!");window.close();</script><?
    exit();
}
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,45,10,10,10);
$mpdf->SetDisplayMode('fullpage');

if(!empty($sel_faculty))
{
    $WhereCondi=" and `CfFcId`='$sel_faculty'";
}
if(!empty($sel_course))
{
    $WhereCondi=$WhereCondi." and `CfCoId`='$sel_course'";
}

$SqlCourse="SELECT CfCoId,CoName FROM `Courses` WHERE  `CoStat`='1' $WhereCondi";
$ResSqlCourse=fexecute($SqlCourse); unset($CoIdList); $CoNameList=$ArrayOfBrName=$ArrayOfEmName=array();
while($GetCourse=farray_fetch($ResSqlCourse))
{
    extract($GetCourse);
    $CoIdList[]=$CfCoId;
    $CoNameList[$CfCoId]=$CoName;
}
//$SqlBranch="select CfBrId, branch_name from branch where CfCoId='$sel_course' and EntryStat='1'";
$SqlBranch="select CfBrId, branch_name,CfCoId from branch where CfCoId in ('" . implode($CoIdList, "', '") . "')  and EntryStat='1'";
$ResBranch=fexecute($SqlBranch);
while($GetBranch=farray_fetch($ResBranch))
{
    extract($GetBranch);
    $SqlExams="select EmId, EmName,CfCoId from Exams where CfCoId='$CfCoId' and CfBrId='$CfBrId' and EntryStat='1'";
    $ResExams=fexecute($SqlExams);
    while($GetExams=farray_fetch($ResExams))
    {
        extract($GetExams);
        $ArrayOfBrName[$EmId]=$branch_name;
        $ArrayOfEmId[]=$EmId;
        $ArrayOfEmName[$EmId]=$EmName;
        $ArrayOfCoName[$EmId]=$CoNameList[$CfCoId];
    }
}
$AcadaminYear=get_val("select SnYear from Sessions where SnNo='$sel_session' limit 1","SnYear");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty' limit 1","FcDesc");
$Exmname=GetExmName($ExmId);
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>Assign Marksheet Report</h4></td>
        </tr>
        <tr>
            <td>Session : '.$AcadaminYear.'</td>
            <td>Examination : '.$Exmname.'</td>
        </tr>
        <tr>
            <td colspan="2">Faculty : '.$faculty_name.'</td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

?>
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
    
</style>
<div class="container-fluid" id="abc">
    <div class="row">
    <table border="1" style="border-collapse: collapse;" width="100%">
        <thead>
            <tr>
                <th>Sr No.</th>
                <th style="text-align: left;">Course</th>
                <th style="text-align: left;">Branch</th>
                <th style="text-align: left;">Exam</th>
                <th style="text-align: left;"> Marksheet Schema</th>
            </tr>
        </thead>
        <tbody><?
                $ExmSrNo=GetExmSrNo($ExmId);
                foreach($ArrayOfEmId as $Index1 => $SingleEmId)
                {
                    $GetOthMarkSheet='';
                    $GetMarkSheetName='';

                    $QueryAssignMarkSheet="select MarkSheetId as GetOthMarkSheet,ExmId as PrevExmId from AssignMarkSheet where EmId='$SingleEmId' and ExmSrNo<='$ExmSrNo' and EntryStat='1' order by Id desc limit 1";
                    $ResQueryAssignMarkSheet=fexecute($QueryAssignMarkSheet);
                    $GetAssignMarkSheet=farray_fetch($ResQueryAssignMarkSheet);
                    extract($GetAssignMarkSheet);
                    
                    if($GetOthMarkSheet!='')
                    {
                        $GetMarkSheetName=get_val("select MarkSheetName from MarkSheetMaster where MarkSheetId='$GetOthMarkSheet' limit 1","MarkSheetName");
                    } ?>
                    <tr>
                        <td align="center"><? echo ++$Count; ?></td>
                        <td><? echo $ArrayOfCoName[$SingleEmId]; ?></td>
                        <td><? echo $ArrayOfBrName[$SingleEmId]; ?></td>
                        <td><? echo $ArrayOfEmName[$SingleEmId]; ?></td>
                        <td><?
                           echo $GetMarkSheetName; ?>
                        </td>
                    </tr>  <?
                }
                ?>
        </tbody>
    </table>
    </div>
</div>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?>
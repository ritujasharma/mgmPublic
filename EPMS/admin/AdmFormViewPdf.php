<?
ob_start();
ini_set('display_errors','0');
session_start();

require_once("../shared/shared_files.php");

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$RgNo=$_SESSION['RgNo'];

$ElgId=base64_decode($_REQUEST['A']);
$WrkFlwElgStud=GetWrkFlwElgStud($ElgId, "1");
foreach($WrkFlwElgStud as $Index => $Value)
{
    $SnNo=$Value['SnNo'];
    $ExmId=$Value['ExmId'];
    $EmId=$Value['EmId'];
    $CgId=$Value['CgId'];
    $RgNo=$Value['RgNo'];
}
$SnName=GetSnName($SnNo);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$CfCoId=GetCfCoId($EmId);
$CfBrId=GetCfBrId($EmId);

//Fetch Student Data From 'icrregnforms' Table...
$form="select Name,Father,Mother,CgId,CfCoId,Branch,Sex from  icrregnforms where RgNo='$RgNo' and CfCoId='$CfCoId' limit 1";
$result=fexecute($form);
$data=farray_fetch($result);
extract($data);
$Gender=get_val("select CdDesc from codes where CdType='SX' and CdCode='$Sex' limit 1","CdDesc");
$course=get_val("select CoName from Courses where CfCoId='$CfCoId' limit 1 ","CoName"); 
$colg_name=get_val("select CgName from Colleges where CgId='$CgId' limit 1", "CgName");

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',8,8,30,60,5,5);
$mpdf->SetDisplayMode('fullpage');
$mpdf->SetHTMLFooter("Print Date: $TimeStamp");

?>
<html>
<head>
<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 10px;
}
table tr td{font-size:12px;}
</style>
</head>
<body>
<div class="container" style="padding-top:30px;">
	
<table width="100%"  style="margin-bottom:10px; border:0px !important;">
	<thead>	
	<tr>
	    <th  width="20%"  ></th>
	    <th colspan="4" width="80%" align="center"><?echo UNIVERSITY_NAME;?></th>
	</tr>
	</thead>	
    <tbody>	
    <tr>
        <td height="30" align="left"><b>Academic Year</b></td>
        <td height="30" align="left"><b>Name Of Examination</b></td>
        <td height="30" align="left"><b>Course</b></td>
        <td height="30" align="left"><b>Branch</b></td>
        <td height="30" align="left"><b>Exam</b></td>
    </tr>
    <tr>
        <td height="30" align="left"><?echo  $SnName; ?></td>
        <td height="30" align="left"><?echo $ExmName;?></td>
        <td height="30" align="left"><?echo $course;?></td>
        <td height="30" align="left"><?echo $Branch;?></td>
        <td height="30" align="left"><?echo $EmName;?></td>
    </tr>
    <tr>
        <td  colspan="3"   height="30" align="left"><b>College Name:</b><?echo  $colg_name; ?></td>
        <td colspan="2" height="30" align="left"><b>PR No:</b><?echo  $RgNo; ?></td>
    </tr>
    <tr width="60%">
        <td  colspan="4"   height="30"  align="left">
        <?echo "<b>Name of the Candidate:</b> ".$Name."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Father Name:</b> ".$Father."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Mother Name:</b> ".$Mother;?>
        </td>
        <td height="30" align="left"><?echo "<b>Gender:</b> ".$Gender;?></td>
    </tr>	
    </tbody>
</table>	
<table width="100%" id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th width="10%" style="text-align:center">Sr No.</th>
            <th width="80%">Subject Name</th>
            <th width="20%" style="text-align:center">Maximum Marks</th>
        </tr>
    </thead>
    <tbody>
        <?
            $sql="select EsId, EsName, EsMaxMarks from ". TABLE_EXAMSUB . " where EsEmId='$EmId' and EsType ='S' and EsOpCode=''";
            $res=fexecute($sql);
            $count=0;
            while($data=farray_fetch($res))
            {
                extract($data);
        ?>
                <tr>
                    <td style="text-align:center"><?echo ++$count;?></td>
                    <td><?echo $EsName;?></td>
                    <td style="text-align:center"><?echo $EsMaxMarks;?></td>
                    <input type="hidden" name="ArrElgEsId[]" id="ArrElgEsId[]" value="<?echo $EsId;?>" />
                </tr>
        <?
            }
            if($count==0)
            {
        ?>
                <tr>
                    <td style="text-align:center;color:red" colspan="5">No Records Found...!</td>
                </tr>
        <?
            }
        ?>
    </tbody>
</table>
</div>		
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>
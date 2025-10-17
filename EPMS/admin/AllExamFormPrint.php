<?
ob_start();
ini_set('display_errors','0');
session_start();

require_once("../shared/shared_files.php");

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$ArrOfStuRgNo=$_SESSION['ArrOfStuRgNo'];
$ArrOfStuAcadEmId=$_SESSION['ArrOfStuAcadEmId'];

$EfWrkFlwId="3";
//Fetch Student Data From 'icrregnforms' Table...
$form="select Name,Father,Mother,CgId,CfCoId,Branch,Sex from  icrregnforms where RgNo IN ( '" . implode($ArrOfStuRgNo, "', '") . "' ) limit 1";
$result=fexecute($form);
$data=farray_fetch($result);
extract($data);
$Gender=get_val("select CdDesc from codes where CdType='SX' and CdCode='$Sex' limit 1","CdDesc");
$course=get_val("select CoName from Courses where CfCoId='$CfCoId' limit 1 ","CoName"); 
$colg_name=get_val("select CgName from Colleges where CgId='$CgId' limit 1", "CgName");
$branch_name=get_val("SELECT `branch_name` FROM `branch` WHERE `branch_code`='$Branch' limit 1","branch_name");

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',8,8,15,15,5,5);
$mpdf->SetDisplayMode('fullpage');
$mpdf->SetHTMLFooter("Print Date: $TimeStamp");

?>
<html>
<head>
<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 5px;
}
table tr td{font-size:12px;}
</style>
</head>
<body>	
<table width="100%" style="margin-bottom:10px; border:0px !important;">
	<thead>	
	<tr>
	    <th  width="20%"  ></th>
	    <th colspan="4" width="80%" align="center"><?echo UNIVERSITY_NAME;?></th>
	</tr>
	</thead>
    <?
    $sql="select * from ". TABLE_STUWRKFLWELGMASTER ." where WrkFlwId='$EfWrkFlwId' and RgNo IN ( '" . implode($ArrOfStuRgNo, "', '") . "' ) order by ElgId desc";
    $res=fexecute($sql);
    while($data=farray_fetch($res))
    {
        extract($data);
        $ArrOfElgId[]=$ElgId;
        $ArrOfSnNo[]=$SnNo;
        $ArrOfExmId[]=$ExmId;
        $ArrOfEmId[]=$EmId;
        $ArrOfAfId[]=$AfId;
        $ArrOfRgNo[]=$RgNo;
    }
    foreach ($ArrOfElgId as $key => $SingleElgId) 
    {
        $SnNo=$ArrOfSnNo[$key];
        $ExmId=$ArrOfExmId[$key];
        $EmId=$ArrOfEmId[$key];
        $AfId=$ArrOfAfId[$key];
        $RgNo=$ArrOfRgNo[$key];
        $Extra1=get_val("select EfAprEsId from ExamForms where SnNo='$SnNo' and ExmId='$ExmId' and EfEmId='$EmId' and EfRgId='$RgNo' and AfId='$AfId' limit 1","EfAprEsId");
        $ArrEsId=explode("|",$Extra1);
        $ArrEsId=array_filter($ArrEsId);
    ?>	
    <tbody>	
    <tr>
        <td height="30" align="left"><b>Academic Year</b></td>
        <td height="30" align="left"><b>Name Of Examination</b></td>
        <td height="30" align="left"><b>Course</b></td>
        <td height="30" align="left"><b>Branch</b></td>
        <td height="30" align="left"><b>Exam</b></td>
    </tr>
    
    <tr>
        <td height="30" align="left"><?echo $SnName=GetSnName($ArrOfSnNo[$key]); ?></td>
        <td height="30" align="left"><?echo $ExmName=GetExmName($ArrOfExmId[$key]);?></td>
        <td height="30" align="left"><?echo $course;?></td>
        <td height="30" align="left"><?echo $branch_name;?></td>
        <td height="30" align="left"><?echo $EmName=GetEmName($ArrOfEmId[$key]);?></td>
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
<table  width="100%" id="myTable" class="table table-hover">
    <thead>
        <tr>
            <td style="text-align:center"><b>Sr No.</b></td>
            <td colspan="3" style="text-align: left;" ><b>Subject Name</b></td>
            <td style="text-align:center"><b>Maximum Marks</b></td>
        </tr>
    </thead>
    <tbody>
        <?
        $sql="select EsId, EsName, EsMaxMarks from ". TABLE_EXAMSUB . " where EsId IN ( '" . implode($ArrEsId, "', '") . "' )";
        $res=fexecute($sql);
        $count=0;
        while($data=farray_fetch($res))
        {
            extract($data);
        ?>
            <tr>
                <td style="text-align:center"><?echo ++$count;?></td>
                <td style="text-align: left;" colspan="3"><?echo $EsName;?></td>
                <td style="text-align:center"><?echo $EsMaxMarks;?></td>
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
<?  } ?>
</table>
	<br><br>	
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>
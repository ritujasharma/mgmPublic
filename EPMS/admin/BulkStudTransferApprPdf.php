<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$date=date("d-m-y h:i:s A");
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,50,25,15,10);
$mpdf->SetDisplayMode('fullpage');
$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);

$footer = '<table width="100%" style="border:0px !important;margin-top:15%;">
<tr>
<td width="90%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$TimeStamp.'</td>
<td  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td>

</tr>
</table>';
//$header=file_get_contents("../shared/pdf_header.php");

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center" colspan="3"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>Approved Student Transfer List</h4></td>
</tr>
<tr>
    <td width="20%" colspan="4" ><b>Academic Year: </b>'.$SnName.'</td>
    
</tr>

</tbody>
</table>
';
/*<td width="30%" ><b>Name Of Examination: </b>'.$ExmName.'</td>
    <td width="40%" ><b>Course: </b>'.$CoName.'</td>
    <td width="10%" ><b>Branch: </b>'.$BrName.'</td>*/
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 5px;
	
}
table,td
{
	font-size:12px;
}
</style>
</head>
<body>
   <table id="myTable" class="table table-hover abc" width="100%">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th>PR No.</th>
            <th align="left">Candidate Name</th>
            <th align="left">Current Exam</th>
            <th align="left">Source College</th>
            <th align="left">Destination College</th>
        </tr>
    </thead>
    <tbody>
        <?
        $SrNo=0;
        $sql="SELECT * FROM `StuClgTransfer` where SnNo='$sel_session' and EntryStat='E'";
        $ResFinalSql=fexecute($sql);
        while($Data=farray_fetch($ResFinalSql))
        {
            extract($Data);
            $SqlStudent="select Name,Father,FullName From icrregnforms where RgNo='$RgNo'";
            $ResStud=fexecute($SqlStudent);
            $StuData=farray_fetch($ResStud);
            extract($StuData);
            if ($FullName=="") 
            {
                $StuName=$Name." ".$Father;
            }
            else
            {
                $StuName=$FullName;
            }
            $EmName=GetEmName($EmId);
            $SourceCollege=get_val("select CgName from Colleges where CgId='$SrcCgId' and EntryStat='1' limit 1","CgName");
            $DestinationCollege=get_val("select CgName from Colleges where CgId='$DstCgId' and EntryStat='1' limit 1","CgName");
        ?>
        <tr>
            <td style="text-align:center"><?echo ++$SrNo;?></td>
            <td><? echo $RgNo; ?></td>
            <td><? echo $StuName; ?></td>
            <td><? echo $EmName; ?></td>
			<td><? echo $SourceCollege; ?></td>	 
			<td><? echo $DestinationCollege; ?></td>	 
        </tr>
<?  } ?>
    </tbody>
</table>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?>
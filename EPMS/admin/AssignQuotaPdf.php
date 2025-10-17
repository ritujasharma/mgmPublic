<?
require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4','','',5,5,50,15,5,5);
$mpdf->SetDisplayMode('fullpage');
ob_start();
require_once("../shared/shared_files.php");
extract($_POST);

$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];

$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
unset($LevelDesc);
foreach ($sel_level as $key => $value) 
{
    $LevelDesc[]=GetMasterName("CtCourseLevel",$value);
}
$implodedlevel=implode(',', $LevelDesc);
$CoType=GetMasterName("CtCoType",$sel_cgtype);
date_default_timezone_set("Asia/Kolkata"); 
$date=date("d-m-y h:i:s A");

echo $header = '<table style="width: 100%;" border="1">
			<tr>
				<td width="10%">
                <img src="../shared/images/logo.png" height="75" width="100" class="img img-responsive">
            </td>
            <td align="left" colspan="0" width="90%">
                <div style="padding-bottom:05px !important;font-size:21px;font-family: mangal;">महाराष्ट्र आरोग्य विज्ञान विद्यापीठ, नाशिक</div>
                <div style="padding-bottom:05px !important;font-size:18x;">MAHARASHTRA UNIVERSITY OF HEALTH SCIENCES, NASHIK</div>
                <div style="padding-bottom:05px !important;font-size:13px;font-family: mangal;">दिंडोरी रोड,म्हसरूळ, नाशिक ४२२००४</div>
                <div style="padding-top:05px !important;font-size:12px; align:left">Dindori Road, Mhasrul, Nashik - 422004 &nbsp;&nbsp;&nbsp;Tel: 0253-2539118/212/214/,6659118/212/214</div>
                <div style="padding-top:05px !important;font-size:12px;" align="right">Email : preexam@muhs.ac.in  &nbsp;&nbsp;&nbsp; Website:www.muhs.ac.in</div>
            </td>
			</tr>
		</table> <br>
		<table border="1" style=" border-collapse: collapse; width: 100%;">
		<tr>
			<td style="text-align: center;text-transform:uppercase;font-size:12px"><b>Course Eligibility List Report </b></td>
		</tr>
</table>';

echo $footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px; border:0px !important; text-align:center;">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px; border:0px !important;"></td></tr></table>';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
?>
<!DOCTYPE html>
<html>
<head>
	<style>
table, th, td {
    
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
<table border='1' style='border-collapse: collapse; width:100%;'>
    <tr>
        <td style="font-size:12px;width:50%;"><b>Faculty : </b><? echo $faculty_name; ?></td>
    </tr> 
    <tr>
        <td style="font-size:12px;width:50%;"><b>Course Level : </b><? echo $implodedlevel; ?></td>
    </tr> 
</table>
<br>
<table border='1' style='border-collapse: collapse; width:100%;'>
<thead>
    <tr>
        <th style="font-size:12px;width:50%;" align="left">College Type</th>
        <th  style="font-size:12px;width:50%;" align="left">Quota Name</th>
    </tr>
</thead>
<tbody>
<?

$SqlClgType="select CTypeId, CoType from CtCoType";
$ResClgType=fexecute($SqlClgType);
//$srno=1;
while($GetClgType=farray_fetch($ResClgType))
{
    extract($GetClgType);
    $ArrCTypeId[]=$CTypeId;
    $ArrCoType[]=$CoType;
}

$SqlQuotaMaster="select QuotaId, QuotaName from CtQuotaType";
$ResQuotaMaster=fexecute($SqlQuotaMaster);
while($GetQuotaMaster=farray_fetch($ResQuotaMaster))
{
    extract($GetQuotaMaster);
    $ArrQuotaId[]=$QuotaId;
    $ArrQuotaName[]=$QuotaName;
}
$condiLevelId=" CfLevelId IN ( '" . implode($sel_level, "', '") . "' )";
foreach($ArrCTypeId as $Index => $SingleClgType)
{
    unset($ArrayOfAllocatedQuotaId);
    unset($ArrayOfAllocatedQuotaName);
    $SqlAllocatedQuota="select distinct(QuotaId) from CtAssignQuota where CfFcId='$sel_faculty' and CTypeId='$SingleClgType' and CfCoId IN (select CfCoId from Courses where $condiLevelId )";
    $ResAllocatedQuota=fexecute($SqlAllocatedQuota);
    $count=0;
    while($GetAllocatedQuota=farray_fetch($ResAllocatedQuota))
    {
        extract($GetAllocatedQuota);
        $ArrayOfAllocatedQuotaId[]=$QuotaId;
        $IndexOfQuotaName=array_search($QuotaId,$ArrQuotaId);
        $ArrayOfAllocatedQuotaName[]=$ArrQuotaName[$IndexOfQuotaName];
    } ?>
        <tr>
            <td style=" vertical-align: top;"><? echo $ArrCoType[$Index]; ?></td>
            <td><? foreach($ArrayOfAllocatedQuotaName as $SingleAllocatedQuotaName) 
            { echo ++$count.") ". $SingleAllocatedQuotaName."<br>"; } ?></td>
        </tr> <?
}?>
</tbody>
</table>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean(); 
$mpdf->WriteHTML($html);
$mpdf->SetDisplayMode('fullpage');
$mpdf->Output();  
exit; 
?>
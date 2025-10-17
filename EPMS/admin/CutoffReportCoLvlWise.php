<?
require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4-L','','',5,5,60,15,5,5);
$mpdf->SetDisplayMode('fullpage');
ob_start();
require_once("../shared/shared_files.php");
extract($_POST);
$CourseLevel=array_filter(explode('|',$mco_lvl));
date_default_timezone_set("Asia/Kolkata"); 
$date=date("d-m-y h:i:s A");


$DateTySql="SELECT distinct `CutOffDateType` FROM `CtCutoffDate` order by CutOffDateType asc";
$ResDateTySql = fexecute($DateTySql);
while ($DataDateTySql=farray_fetch($ResDateTySql)) 
{
    $ArrayOfCutOffDtId[]=$CutOffDateType=$DataDateTySql['CutOffDateType'];
    $ArrayOfCutOffDtType[]= $CutOffDateTypeName=get_val("SELECT CdDesc FROM `codes` where CdType='CtOfDt' and CdCode='$CutOffDateType' limit 1 ","CdDesc");
}
echo $header = 
'<table style="width: 100%;" border="1">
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
        <td style="text-align: center;text-transform:uppercase;font-size:12px"><b> ---- Cut Off Date Report ---- </b></td>
    </tr>
</table>

<table border="" style="border-collapse: collapse; width:100%;">
    <tr>
        <td style="font-size:12px;"><b>Academic Year : </b>'. GetSnName($sel_session).'</td>
        <td style="font-size:12px;"><b>Faculty : </b>'.GetMasterName("Faculty",$sel_faculty).'</td>
    </tr>
    <tr>
        <td style="font-size:12px;">'.$CollegeType.'</td>
        <td style="font-size:12px;">'.$CollegeName.'</td>
        <td style="font-size:12px;"></td>
    </tr>
</table>
';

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

<table border="1" style="border-collapse: collapse; width:100%;">
   <?
	$SqlCoLevel="select LevelId,LevelName from CtCourseLevel where LevelId>0";
	$ResCoLevel=fexecute($SqlCoLevel);?>
    <tr>
        <th style="font-size:12px;width:05%;text-align:left;">No. </th>
        <th style="font-size:12px;width:10%;text-align:left;">Course Level </th><?
        foreach ($ArrayOfCutOffDtType as $key => $value) 
        {?>
            <th style="font-size:12px;width:10%;text-align:center;"><? echo $value;?></th><?
        }?>
    </tr><?
    
	while($GetCoLevel=farray_fetch($ResCoLevel))
	{
	   extract($GetCoLevel);?>
	   <tr>
    	   <td style="font-size:12px;width:05%;text-align:left;"><? echo ++$Counter; ?></td>
           <td style="font-size:12px;width:10%;text-align:left;"><? echo $LevelName;  ?></td> <?
            foreach ($ArrayOfCutOffDtId as $key1 => $value1) 
    		{ 
    			
    			$sqlcuttoffdt="Select CutoffDate from CtCutoffDate where SnNo='$sel_session' and LevelId='$LevelId'  and CutOffDateType='$value1' ORDER BY `CutOffDateType`  asc limit 1";
                $CutOffDate=get_val($sqlcuttoffdt,"CutoffDate");

    			?>
    			 <td style="font-size:12px;width:10%;text-align:left;"><?$Var=date("d-m-Y", strtotime($CutOffDate)); if($Var=='01-01-1970'){ $Var=''; } echo $Var;?> </td>  <?
    		}?>
		</tr><?
	}

?>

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
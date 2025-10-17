<?php
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,40,10,10,1);
$mpdf->SetDisplayMode('fullpage');
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center"><h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2><br><h3>Grievance Request List</h3></td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);
$footer = '<table width="100%" style="border:0px !important;margin-top:15%;">
<tr>
<td width="90%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$TimeStamp.'</td>
<td  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td>

</tr>
</table>';
$mpdf->SetHTMLFooter($footer);
?>
<html>
    <head>
    <style type="text/css">
    table thead tr {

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
    </head>
    <body>
    <table width="100%" style="margin-top:10px; margin-bottom:10px;border-collapse: collapse;" border="1" >
    <thead>
        <tr>
        <th width="" style="text-align:center">Sr No.</th>
        <th width="" style="text-align:left;">Name Of Exam</th>
        <th width="" style="text-align:center;">Pr No</th>
        <th width="" style="text-align:left;">Subject </th>
        <th width="" style="text-align:left;">Type Of Grievance</th>
        <th width="" style="text-align:left;">Description  </th>
        </tr>
    </thead>
    <tbody>
    <?
			$query = "select * from Grievance where EntryStat ='1'";
			$result = fexecute($query);
			$m_count = 0;
			
			while($rows = farray_fetch($result))
			{	
				extract($rows);
				$SubName=get_val("select EsName from ExamSub where EsId='$EsId' limit 1","EsName");
				$TypOfG=get_val("select CdDesc from codes where CdId='$TypeOfG' and CdType='G_TYPE' limit 1","CdDesc");
				$EmName=get_val("select EmName from Exams where EmId='$EmId' limit 1","EmName");
				$path="../GrievanceUploads/".$GPath;
		   ?>
			<tr>
				<td style="text-align: center;"><? echo ++$m_count; ?></td>
				<td style="text-align: left;"><? echo $EmName; ?></td>
				<td style="text-align: center;"><? echo $RgNo; ?></td>
				<td width="" style="text-align:left;"><? echo $SubName; ?></td>
				<td width=""><? echo $TypOfG; ?></td>
				<td width=""><? echo $GQuery; ?></td>
				
			</tr>
		<?
			}
			if ($m_count==0) 
			{
				?> <tr>
					<td colspan="6" align="center"><span style="color: red;font-size: 12px;padding: 10px;">No Record Found..!</span></td>
				</tr> <?
			}
		?>
    </tbody>
    </table>
    </body>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?>
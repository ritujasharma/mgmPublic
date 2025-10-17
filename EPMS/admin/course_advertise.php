<?
ob_start();
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$date=date("d-m-y h:i:s A");

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,55,30,6,6);
$mpdf->SetDisplayMode('fullpage');

extract($_POST);
$session = GetSnName($sel_session);
$Course = get_val("select CoName from Courses where CfCoId='$sel_course' and EntryStat='1' limit 1","CoName");
$college = "Thakur College Of Engineering & Technology";

$footer = '<table width="100%" style="border:0px !important;margin-top:15%;">
<tr>
<td width="90%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$TimeStamp.'</td>
<td  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td>
</tr>
</table>';

$header='
<table border="" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="10%" width="10%" /></td>
</tr>
<tr><td></td></tr>
<tr>
    <td align="center" class="uni_name"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3>
</tr>
</tbody>
</table>';

$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);

?>

<html>
<head>
	<style type="text/css">
		tr td{
			padding-top: 5px;
			padding-bottom: 5px;
		}
		.uni_name{
			font-size: 25px;
		}
		.title{
			text-align: center;
		}
		.title span{
			text-align: center;
			font-size: 13px;
		}
	
		.heading{
			text-transform: uppercase;
			font-weight: bold;
			text-align: center;
			font-size: 20px;
			margin-top: 15px;
		}
		.space{
			padding-left: 10px;
		}
	</style>
</head>
<body>
	<p class="title">
		( Approved by AICTE, Govt. of. Maharashtra & Affiliated to university of Mumbai ) <br>
		<span>( Accrediated by National Board of Accreditation, New Delhi )</span>
	</p>
	<hr />

	<div class="heading">
		Admission to <?=$Course.' '.$session;?>
	</div>

	<p>
		Applicantions are invited from eligible candidates for admission to <?=$Course;?> ( 40 Seat ) at <b><?=$college?> Ph.D. Research center of University of Mumbai</b> .
	</p>

	<p>As Per the Following Schedules.</p>

	<table border="1" width="100%" style="border-collapse: collapse;">
        <thead>
            <tr>
            	<th class="space" align="center">
            		Sr. No
            	</th>
                <th class="space" align="left">
                    <b>Events</b>
                </th>
                <th class="space" align="left">
                    <b>Dates</b>
                </th>
            </tr>
        </thead>
        <tbody>
        <?php 
            $sql = "SELECT * from CtCetAdvtCalendar where SnNo='$sel_session' and FacId='$sel_faculty' and CoId='$sel_course' and EntryStat='1' and StartDate!='0000-00-00' and EndDate!='0000-00-00'";
            $query = fexecute($sql);$SrNo=0;
            while ( $result = farray_fetch($query) )
            {
                extract($result);
                $CdDesc = get_val("SELECT CdDesc from codes where CdId = '$AdvtType' AND CdType='CET_ADVT' limit 1","CdDesc");
        	?>
        	<tr>
        		<td class="space" align="center">
        			<?=++$SrNo;?>
        		</td>
        		<td class="space">
        			<?=$CdDesc;?>
        		</td>
        		<td class="space">
        			<?php echo "<b>Start Date:</b> ".date("d/m/Y", strtotime($StartDate))."<b> / End Date:</b> ".date("d/m/Y", strtotime($EndDate));?>
        		</td>
        	</tr>
        <?php } ?>

        </tbody>
    </table>
</body>
</html>

<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();

exit;
?>
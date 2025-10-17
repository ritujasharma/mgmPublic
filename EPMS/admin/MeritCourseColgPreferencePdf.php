<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$StuUniqId=$_SESSION['uniq_id'];

 if(PARAM_CONFIG_MODE=='SRTMU')
 {
	 $PHD="PHD";
 }
 else
 {
	  $PHD="";
 }
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,45,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="8%" width="25%" /></td>
            <td align="center" colspan="3">
				<h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2>
				<br>
				<h2>'.$PHD.' Registration Form</h2>
			</td>
        </tr>
       
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
		<td width="33.33%" align="left" style="font-size:12px !important; border:0px;"></td>
        <td width="33.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
		<td width="33.33%" align="right" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style type="text/css">
	
    #StudEduDetailsTbl thead th {
		 font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    #StudEduDetailsTbl tbody td {
		font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
	}
	table  th {
        text-align:left;
		padding-left:1%;
		font-size:12px;
		padding-top:5px;
		padding-bottom:5px;
    }
    table  td {
		text-align:left;
		padding-left:1%;
        font-size:12px;
		padding-top:5px;
		padding-bottom:5px;
    }
    
</style>
</head>
<body>
<table width="100%" style="font-size: 15px; border-collapse: collapse;" border="1" >
	<tr>
		<th colspan="3" align="left" style="font-size:15px;">Admission Prefernces List:</th>
	</tr>
	<tr>
		<? 
			$StuAdmModeName=get_val("SELECT AdmModeName from `AdmModeConfig` where AdmModeStat='1' and AdmModeType='2' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='1' and CShStatus>='1')","AdmModeName"); 
		?>
		<th colspan="3" align="left" style="font-size:12px;"><?= $StuAdmModeName; ?></th>
	</tr>	
	<thead>
		<tr>
			<th>Course</th>
			<th>Branch</th>
			<th>College</th>
		</tr>
	</thead>
	<tbody>
		<?
		$SqlAdmPref="SELECT AdmModeName, AdmModeId from `AdmModeConfig` where AdmModeStat='1' and AdmModeType='2' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='1' and CShStatus>='1')";
		$ResAdmPref=fexecute($SqlAdmPref);
		$Count=0;
		while($RowAdmPref=farray_fetch($ResAdmPref))
		{
			extract($RowAdmPref);
			$SqlPref="SELECT * from PreAdmStudPref WHERE `StudPrefUniqId`='$StuUniqId' AND `StudPrefStat`='1' AND `EntryStat`='E' and StudPrefAdmModeId='$AdmModeId' limit 1";
			$ResPref=fexecute($SqlPref);
			while($RowPref=farray_fetch($ResPref))
			{
				extract($RowPref);

				$StuCoName=get_val("select CoName from Courses where CfCoId='$StudPrefCoId' limit 1","CoName");
				$StuBrName=get_val("select branch_name from branch where CfBrId='$StudPrefBrId' limit 1","branch_name");
				$StuCgName=get_val("select CgName from Colleges where CgId='$StudPrefCgId' limit 1","CgName");
				?>
				<tr>
					<td><?= $StuCoName; ?></td>
					<td><?= $StuBrName; ?></td>
					<td><?= $StuCgName; ?></td>
				</tr>
				<?
			}
		}
		

		
		?>
		
	</tbody>
</table>

</div>	
</body>
</html>

<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>
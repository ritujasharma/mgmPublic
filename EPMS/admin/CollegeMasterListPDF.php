<?
ob_start();
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,40,10,10,10);
$mpdf->SetDisplayMode('fullpage');
//$mpdf->setFooter("||Print Date: $TimeStamp");
$SnName=get_val("select concat(SnName,' ',SnYear) as SnName from Sessions where SnNo='$sel_session' limit 1","SnName");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$colg_name=get_val("select CgName from Colleges where CgId='$sel_college' limit 1", "CgName");
$LevelName=get_val("select LevelName from CtCourseLevel where LevelId='$CfLevelId' limit 1", "LevelName");


$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>College List</h4></td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td style="font-size:12px; border:0px !important; text-align:center; padding-top:15px;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
extract($_POST);
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$CdCode=$_REQUEST['CdCode'];
$ExmSrNo=GetExmSrNo($ExmId);
$SnSrNo=GetSnSrNo($sel_session);
?>
<!DOCTYPE html>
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
			<th>Sr. No.</th>
			<th>College Code</th>
			<th>College Name</th>
			<th>Faculty Name</th>
			<th>College Type</th>
			<!-- <th>Address</th> -->
			<th>Affilation Status</th>
			<th>District</th>
			<th>Division</th>
		</tr>
	</thead>
	<tbody>
		<?
		$condition="";
		if($sel_district!="")
		{
			$CondTown="";
			if($sel_town!="")
			{
				$CondTown=" and CfTnId='$sel_town'";
			}
			$condition=" and CfDsId='$sel_district'". $CondTown;
		}
			$setSql = "SELECT CgCode,CgName,CfFcId,CfCgType,CfAdd1,CfAdd2 ,CfCgAffStat,CfDsId FROM Colleges where CfCgActiveStat!='0' $condition order by CgCode";  
			$setRec = fexecute($setSql); 
			$count=0;
			while ($rec = farray_fetch($setRec))
			{
				extract($rec);
				$Fac_name = get_val("select FcDesc from Faculty where CfFacId='$CfFcId'","FcDesc");

				$col_type=get_val("select CoType from CtCoType where CTypeId='$CfCgType'","CoType");

				$Aff_stat=get_val("select CdCode FROM codes where CdType='AFL' and CdCode='$CfCgAffStat'","CdCode");

				$District = get_val("select DsName from Districts where CfDsId='$CfDsId'","DsName");

				$CfDivId = get_val("select CfDivId from Districts where CfDsId='$CfDsId'","CfDivId");
				$Division = get_val("select DivName from CfDivision where DivId='$CfDivId'","DivName");
				?>
				<tr>
					<td><?echo ++$count;?></td>
					<td><?echo $CgCode;?></td>
					<td><?echo $CgName;?></td>
					<td><?echo $Fac_name;?></td>
					<td><?echo $col_type;?></td>
					<!-- <td><?echo $CfAdd1 ."". $CfAdd2;?></td> -->
					<td><?echo $Aff_stat;?></td>
					<td><?echo $District;?></td>
					<td><?echo $Division;?></td>
				</tr>
				<?
			}
		?>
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
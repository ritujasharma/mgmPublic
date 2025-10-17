<?
require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4','','',8,8,30,60,5,5);
$mpdf->SetDisplayMode('fullpage');
//$mpdf->setFooter("|Page {PAGENO} of {nb}|Print Date: $date");
ob_start();
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
date_default_timezone_set("Asia/Kolkata"); $date=date("d-m-y h:i:s A");

//$mpdf=new mPDF('utf-8', array(31,22));
//$mpdf=new mPDF('win-1252','A4','','',8,8,5,10,10,10);//A4 page in portrait for landscape add -L.
//$mpdf=new mPDF('C','A4-L');//A4 page in portrait for landscape add -L.

//For Page Footer....( Page No. and Date)
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];

require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");
require_once("form_post.php");
$sel_level=$_REQUEST['sel_level'];
$sel_session=$_REQUEST['sel_session'];
$ExmId=$_REQUEST['ExmId'];
$center_name=get_val("select CgName from ".TABLE_COLLEGE." where CgId='$sel_center'","CgName");

include('../shared/pdf_header.php');   // execute the file
$header = ob_get_contents();
		
$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important; text-align: center">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLHeader($header,'E');
$mpdf->SetHTMLFooter($footer);
$mpdf->SetHTMLFooter($footerE,'E');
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
<br>
<?
$fac_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$clevel_name=get_val("select LevelName from CtCourseLevel where LevelId='$sel_level'","LevelName");
$cog_name=get_val("select CgName from Colleges where CgId='$sel_college'","CgName");
?>
	<table style="border-collapse: collapse;" width="100%">
				<tr>
					<td colspan="4" align="center" style="border-collapse: collapse;  border-bottom: solid 1px black;"><b>Various Statistics of Admitted Student(PG) </b></td>
				</tr><tr></tr>
				<tr>
					<td style="border-collapse: collapse;" colspan="3"><b>Faculty:-</b><? echo $fac_name;?></td>
					<td style="border-collapse: collapse; "><b>Course Type:- </b><? echo $clevel_name; ?></td>
				</tr>
				


			<?
				$query="select * from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and  CfCoId in (SELECT CfCoId FROM `cocolleges` where SnNo='$sel_session' and SnSrNo='$serialno' and CfCgId='$sel_college' )  ";
				$result=fexecute($query);
				$Count=mysqli_num_rows($result);
				if($Count >0)
				
			?>
					<tr>
						<td colspan="4"><b> College:-</b><?echo $cog_name; ?></td>
					</tr>
					<tr>
					
						<td><b>Course Name</b></td>
						<td><b>Intake</b></td>
						<td><b>Admited Students</b></td>
						<td><b>Vacant Seat</b></td>
					</tr>	
					
			<?
					while($data=farray_fetch($result))
					{
						$CO_NAME=$data['CoName'];
						$CfCoId=$data['CfCoId'];
						$co_cog_name=get_val("select CgCode from Colleges where CgId='$sel_college' limit 1","CgCode");
						$intake=get_val("select Intake from cocolleges where SnNo='$sel_session' and CfCgId='$sel_college' and CfCoId='$CfCoId' limit 1 ","Intake");
						$admit_total=get_val("select count(FormNo) As num from icrregnforms where BatchNo='$sel_session' AND CfSnSrNo='$serialno'  AND CfFcId='$sel_faculty' AND CfCoId='$CfCoId'  and CgId='$sel_college' and CfApprovStat='H'","num");
						$vacant=$intake-$admit_total;?>
						<tr>
							<td><?echo $CO_NAME; ?></td>
							<td><?echo $intake; ?></td>
							<td><?echo $admit_total; ?></td>
							<td><?echo $vacant; ?></td>
						</tr><?
					}//while close
	
			?>
 </table>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean(); 

//$mpdf=new mPDF('utf-8', array(220,312));
$mpdf->WriteHTML($html);
$mpdf->SetDisplayMode('fullpage');
$mpdf->Output();  
exit;
?>
<?
require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4-L','','',8,8,30,60,5,5);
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

$center_name=get_val("select CgName from ".TABLE_COLLEGE." where CgId='$sel_center'","CgName");
$Exam_name=get_val("select ExmFullName from ".TABLE_DEFINE_EXM." where ExmId='$ExmId'","ExmFullName");

include('../shared/pdf_header.php');
$header=ob_get_contents();
		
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
table tr td {font-size:12px;}
</style>
</head>
<body><br>
	<h4>Theory Centers Name Of CI,CO,IVS FOR <? echo $Exam_name;?> </h4>
<table style="width:100%">
 <tr>
    <th align="center">Center No. </th>
	<th align="left">Center Name</th>
    <th>Center Incharge</th> 
    <th>Contact No.</th> 
    <th>Center Observer</th>
    <th>Contact No.</th>
    <th>IVS Name</th>
    <th>Contact No.</th>
</tr>
<?
	//$sql="select distinct(CntId) from CtAssignRole where ExmId='$ExmId' and SnNo='$sel_session' and Centre_type='TH' order by CntId";
	$sql="select distinct CntId  from CtAssignRole where ExmId='$ExmId' and SnNo='$sel_session' and Centre_type='TH' order by CntId";
	$res=fexecute($sql);
	while ($data=farray_fetch($res)) 
	{
		$CgId[]=$data['CntId'];
		
	}	//$CgId=array_unique($CgId);

	foreach ($CgId as $key => $value) 
		{
			
			$sql1="select RoleId,TeId from CtAssignRole where ExmId='$ExmId' and SnNo='$sel_session' and Centre_type='TH' and CntId='$value' order by CntId";
			$res1=fexecute($sql1);
			while ($data1=farray_fetch($res1)) 
			{
				$RoleId[]=$data1['RoleId'];
				$TeId[]=$data1['TeId'];
				//$roleid=$RoleId[$key];
			}


			foreach ($RoleId as $key1 => $roleid) {
				$teid=$TeId[$key1];
				if ($roleid=='R5' or $roleid=='R15' or $roleid=='R18') 
				{	
					$center_incharge=get_val("SELECT FullName FROM TeacherProfile where TId='$teid'","FullName");
					$Mobile_ci=get_val("SELECT Mobile FROM TeacherProfile where TId='$teid'","Mobile");
				}
				if ($roleid=='R6' or $roleid=='R16' or $roleid=='R19') {
					$co=get_val("SELECT FullName FROM TeacherProfile where TId='$teid'","FullName");
					$Mobile_co=get_val("SELECT Mobile FROM TeacherProfile where TId='$teid'","Mobile");
				}
				if ($roleid=='R7' or $roleid=='R17' or $roleid=='R20') {
					$ivs=get_val("SELECT FullName FROM TeacherProfile where TId='$teid'","FullName");
					$Mobile_is=get_val("SELECT Mobile FROM TeacherProfile where TId='$teid'","Mobile");
				}
			}

			$CgName=get_val("SELECT CgName FROM ".TABLE_COLLEGE." where CgId='$value'","CgName");
			$th_sr_no=get_val("SELECT th_sr_no FROM CtAssiColgThEx where CgId='$value' and Centre_type='TH' order by th_sr_no","th_sr_no");
			?>
			<tr>
				<td align="center"><? echo $th_sr_no;?></td>
				<td align="left"><? echo $CgName;?></td>
				<td><? echo $center_incharge;?></td>
				<td><? echo $Mobile_ci; ?></td>
				<td><? echo $co;?></td>
				<td><? echo $Mobile_co; ?></td>
				<td><? echo $ivs; ?></td>
				<td><? echo $Mobile_is;?></td>
				
			</tr>
			<?
			$center_incharge='';
			$Mobile_ci='';
			$co='';
			$Mobile_co='';
			$ivs='';
			$Mobile_is='';
			
		unset($RoleId);	
		unset($TeId);		
		}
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
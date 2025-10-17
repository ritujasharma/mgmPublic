<?
ob_start();
require_once("../shared/shared_files.php");
require_once("../MPDF/mpdf.php");
define("COPYRIGHT", "Powered by Talisma, a wholly owned subsidiary of Campus Management.", true);
//$mpdf=new mPDF('utf-8', array(34,22));
extract($_POST);
$mpdf=new mPDF('win-1252','A4','','',12,12,25,30,5,5);
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$date=date("d-m-y h:i:s A");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];

$ExmId=$_REQUEST['ExmId'];
$sel_session=$_REQUEST['sel_session'];
$ExmName=GetExmName($ExmId);
$SnName=GetSnName($sel_session);
?>
<html>
<head>
<style>
table, th, td {
    /*border: 1px solid black;*/
    border-collapse: collapse;
    font-size: 12px;
    padding: 5px;
}

</style>
</head>
<body>
	<?
	$header='
		<table border="1" width="100%" style="border-collapse: collapse;">
		    <tbody>
		        <tr>
		            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
		            <td align="center" colspan="4">
		            	<h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br>
		            	<h5>'.UNIVERSITY_ADDRESS.'</h5>
		            </td>
		        </tr>
		    </tbody>
		</table>
		';
	$mpdf->SetHTMLHeader($header);
	
	if (PARAM_CONFIG_MODE=='MUHS')
	{ 
	
	$footer = '<table width="100%" style="border:0px !important;margin-top:15%;">
				<tr>
					<td  align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$TimeStamp.'</td>
					<td  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td>
				</tr>
				</table>';
	}
	else{$footer = '<table width="100%" style="border:0px !important;margin-top:15%;">
				<tr>
					<td  align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$TimeStamp.'</td>

					<td  align="center" style="font-size:11px !important; border:0px !important;">'.COPYRIGHT.'</td>
					<td  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td>
				</tr>
				</table>';}
	$mpdf->SetHTMLFooter($footer);
	?>
<table border="0" width="100%" style="border-collapse: collapse;">
    <tbody>
    	<tr>
    		<td colspan="5" align="center"><h4 style="text-align: center;"><b>All Theory Center Details</b></h4></td>
    	</tr>
     	<tr>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b><?echo $SnName ?></td>
            <td  style="padding-top:10px;padding-bottom:10px;"colspan="4" align="right"><b>Name of Examination :</b><?echo $ExmName ?></td>
        </tr>
    </tbody>
</table>
<table border="1" width="100%" style="border-collapse: collapse;">
       	<thead repeat_header="1">
            <tr>		
				<th>Center No</th> 
				<th>Seating Capacity</th>
				<th align="center">Center Session</th>
				<th>Theory Center College Code</th> 
				<th align="left">Name Of Theory Center</th>
			</tr>
		</thead>
		<?
		$query="select * from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='TH' and ExmId='$ExmId' and th_sr_no!='0' and EntryStat='1' order by th_sr_no "; 
		$res=fexecute($query);
		$count=fnum_rows($res);
		while ($data=farray_fetch($res)) 
		{
			extract($data);
			$IntekCp=$data['IntekCp'];
			$cap_sr_no=$data['th_sr_no'];
			$CgId=$data['CgId'];
			$center_code=get_val("select CgCode from ". TABLE_COLLEGE ." where CgId='$CgId'","CgCode");
			$center_name=get_val("select CgName from ". TABLE_COLLEGE ." where CgId='$CgId'","CgName");
			if ($IntekCp=='0')
			{
				$IntekCp="";
			}
			if($CenterSession == '|M|'){$CenterSession ="Morning";}
			elseif($CenterSession == '|E|'){$CenterSession="Evening" ;}
			elseif ($CenterSession=='|M|E|') 
			{
				$CenterSession ="Morning And Evening";
			}
			//print_r($exp=array_filter(explode("|", $CenterSession)));	
			?>
 			<tr>
				<td align="center"><? echo $cap_sr_no;?></td>
				<td align="center"><?echo $IntekCp;?></td>
				<td align="center"><?echo $CenterSession;?></td>
				<td align="center"><?echo $center_code;?></td>
				<td align="left"><? echo $center_name;?></td>
			 </tr>
		<?}?>
	</tbody>
</table><br>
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
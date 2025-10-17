<?
	$pdf = 1;
	require_once("../MPDF/mpdf.php");
	$mpdf=new mPDF('win-1252','A4','','',5,5,60,15,5,5);
	$mpdf->SetDisplayMode('fullpage');
	ob_start();
	require_once("../shared/shared_files.php");
	extract($_POST);
	$m_sel_session;
	$sel_district;
	$session_name=get_val("select SnYear from Sessions where SnNo='$m_sel_session'","SnYear");
	$dist_name=get_val("select DsName from Districts where DsCode='$sel_district'","DsName");
	
	$SqlLevel="select LevelId, LevelName from CtCourseLevel";
	$ResLevel=fexecute($SqlLevel);

	while($GetLevel=farray_fetch($ResLevel))
	{
		extract($GetLevel);
		$ArrLevelName[]=$LevelName;
		$ArrLevelId[]=$LevelId;
	}
	$SqlTowns="select CfTnId, TnName from Towns where CfTnDsId='$sel_district'";
	$ResTowns=fexecute($SqlTowns);
	while($GetTowns=farray_fetch($ResTowns))
	{
		extract($GetTowns);
		$ArrOfTnId[]=$CfTnId;
		$ArrOfTnName[]=$TnName;
	}
?>
<html>
	<head>
		<title>Intake Capacity</title>
	</head>
	<body>
		<?include '../shared/pdf_header.php';?>
		<table class="table" width="100%">
			<tr>
				<td><center><b><h1>Information About Business Institute</h1></b></center></td>
			</tr>
			<tr>
				<td align="left"><b>District:</b>&nbsp;&nbsp;&nbsp;<?echo $dist_name;?></td>
				<td align="right"><b>Year:</b>&nbsp;&nbsp;&nbsp;<?echo $session_name;?></td>
			</tr>
		</table>
		<table class="table" width="100%" style="border-collapse: collapse;" border="1">
			<tr>
				<td style="padding-top:5;"><center><b><h4>Type Institute</h4></b></center></td>
			</tr>
			<tr>
				<td style="padding-top:5;"><center><b><h4>Medical Education</h4></b></center></td>
			</tr>
		</table>
		<table class="table" width="100%" style="border-collapse: collapse;" border="1">
			<tr>
				<td rowspan='3' style="text-align:right;padding-top:10px;padding-bottom:10px;"><b>Sr No</b></td>
				<td rowspan='3' style="text-align:right;padding-top:10px;padding-bottom:10px;"><b>Taluka</b></td>
			</tr>
			<tr>	
				<? foreach($ArrLevelName as $SingleLevelName){?>
				<td colspan='4' style="text-align:center;padding-top:10px;padding-bottom:10px;"><b><? echo $SingleLevelName; ?></b></td>
				<? } ?>
			</tr>
			<tr>
				<? foreach($ArrLevelName as $SingleLevelName){?>
					<td style="text-align:center;padding-top:10px;padding-bottom:10px;">C</td>
					<td style="text-align:center;padding-top:10px;padding-bottom:10px;">I</td>
					<td style="text-align:center;padding-top:10px;padding-bottom:10px;">A</td>
					<td style="text-align:center;padding-top:10px;padding-bottom:10px;">E</td>
				<? } ?>
			</tr>
			<? 
				foreach($ArrOfTnId as $Index => $SingleTnId){
			?>
			<tr>
				<td style="text-align:right;padding-top:10px;padding-bottom:10px;"><? echo ++$cnt; ?></td>
				<td style="text-align:right;padding-top:10px;padding-bottom:10px;"><b><? echo $ArrOfTnName[$Index];
				?></b></td>
				<? foreach($ArrLevelName as $Index2 => $SingleLevelName){
						$LevelIds=$ArrLevelId[$Index2];
						$taluka_count=get_val("SELECT COUNT(CgCode)as num FROM Colleges where CfTnId='$SingleTnId' and CgId IN (select distinct(CfCgId) from cocolleges where SnNo='$m_sel_session'  )","num");
						$college_code="select CgCode from  Colleges where CfTnId='$SingleTnId'";
						$colleg_result=fexecute($college_code);
						
						unset($intake);
						while($cal=farray_fetch($colleg_result))
						{
							$get_cgcode=$cal['CgCode'];
							
							 $co_collge="select * from cocolleges where CCgCode='$get_cgcode' and  CfLevelId='$LevelIds' and SnNo='$m_sel_session'";
							$co_collge_result=fexecute($co_collge);
							unset($admited_count);
							unset($enter_count);
							while($info=farray_fetch($co_collge_result))
							{
								$intake[]=$info['Intake'];
							}
							$admited_count[]=get_val("select count(FormNo) as admit from  icrregnforms where BatchNo='$m_sel_session' and CgCode='$get_cgcode'  ","admit");
							$enter_count[]=get_val("select count(FormNo) as enter from  icrregnforms where BatchNo='$m_sel_session' and CgCode='$get_cgcode' and CfApprovStat='H'","enter");
						}
						?>
						<td style="text-align:center;padding-top:10px;padding-bottom:10px;"><?echo $taluka_count;?></td>
						<td style="text-align:center;padding-top:10px;padding-bottom:10px;"><?echo array_sum($intake);?></td>
						<td style="text-align:center;padding-top:10px;padding-bottom:10px;"><?echo array_sum($admited_count);?></td>
						<td style="text-align:center;padding-top:10px;padding-bottom:10px;"><?echo array_sum($enter_count);?></td>
						<? } ?>
			</tr>
				<?}?>
			<tr>
				<tr>
					<td colspan="2" align="left"><b>Total</b></td>
					<td colspan="" align="left"><b>Sum</b></td>
				</tr>
			</tr>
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
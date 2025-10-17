<? 
$mode=$_REQUEST['mode'];
$condiLevelId=" IN ( '" . implode($sel_level, "', '") . "' )";
extract($_POST);
if($mode=='pdf')
{
	

	
	require_once("../shared/shared_files.php");
	
	require_once("../MPDF/mpdf.php");
	$mpdf=new mPDF('win-1252','A4','','',8,8,10,10,5,5);
	ob_start();
	 $date=date("d-m-y h:i:s A");
	include('../shared/pdf_header.php');   // execute the file
	$header = ob_get_contents();
	$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important; text-align: center">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';
	?>
		<style type="text/css">
			table {
		    border-collapse: collapse; 
			font-size:12px!important;
			width:100%;

		}
		table tr td{
		    
			font-size:12px!important;

		}
		</style>
	<?
	$border="1";
	$cellpadding="5";

}

?>
<script>
$('#Print').prop("disabled",false);
</script>
<div class="col-md-12 col-md-offset abc" style="margin-top:10px">
	<div class="wrap">
		<div class="inner_table">
			<table  border="<? echo $border; ?>" cellpadding="<? echo $cellpadding; ?>"  id="myTable" class="table mytable table-hover table-bordered table-inverse">
				<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
				<th style="text-align:center;">No.</th>
				<th >Level</th>
				<? if($FeesLevel=='2'){?>
				<th >Course</th><? }?>
				<th >Faculty</th>
				<th >Quota</th>
				<th >College Type</th>
				<th style="text-align:center;">Total Fees</th>
			</tr>
				<?
				if(empty($sel_quota) and !empty($sel_level)){$sel_quota=0;}
				if(!empty($sel_level)){ $condi=$condi." and LevelId $condiLevelId ";}
				if(!empty($sel_quota)){  $condi=$condi." and QuotaId='$sel_quota'";}
				
				if(!empty($sel_cgtype)){ $condi=$condi." and ClgTypId='$sel_cgtype'";}
				
				if(!empty($sel_stutype)){ $condi=$condi." and StudTypId='$sel_stutype'";}
				if(!empty($sel_course)){ $condi=$condi." and CfCoId='$sel_course'";}
				if($FeesLevel=='2'){ $condi=$condi." and CfCoId!=''";}
				else{ $condi=$condi." and CfCoId='0'"; }

				$query="SELECT * FROM ". TABLE_FEES ." where   FcId='$sel_faculty'  and EntryStat='1' $condi  group by LevelId,FcId,QuotaId,ClgTypId,StudTypId,CfCoId";
				
				
				$result =fexecute($query);
				$m_cnt=0;
				while($data=farray_fetch($result))
				{	
					$Id=$data['Id'];
					$LevelId=$data['LevelId'];
					$FcId=$data['FcId'];
					$QuotaId=$data['QuotaId'];
					$ClgTypId=$data['ClgTypId'];
					$StudTypId=$data['StudTypId'];
					$Fees=$data['Fees'];
					$CfCoId=$data['CfCoId'];
					$LevelName=get_val("select LevelDesc from ". TABLE_COURSE_LEVEL ." where LevelId $condiLevelId limit 1","LevelDesc");
					$FacName=get_val("select FcDesc from ". TABLE_FACULTY ." where CfFacId='$FcId' limit 1","FcDesc");
					$QuotaName=get_val("select QuotaName from ". TABLE_QUOTA ." where QuotaId='$QuotaId' limit 1","QuotaName");
					$ClgTypName=get_val("select CoType from ". TABLE_COL_TYPE ." where CTypeId='$ClgTypId' limit 1","CoType");
					
					$CoName=get_val("select CoName from Courses where CfCoId='$CfCoId'  limit 1","CoName");
					$Tot=get_val("SELECT sum(Fees) as fees FROM CtCourseFees as C1 where C1.FcId='$FcId' and C1.EntryStat='1' and C1.CfCoId='$CfCoId' and C1.LevelId='$LevelId' and QuotaId='$QuotaId' and ClgTypId='$ClgTypId' and StudTypId='$StudTypId'","fees");
				?>
				<tr>
					<td style="text-align:center;" class="tdclass"><? echo ++$k;?></td>
					<td class="tdclass"><? echo $LevelName;?></td>
					<? if($FeesLevel=='2'){?>
					<td class="tdclass"><? echo $CoName;?></td><? }?>
					<td class="tdclass" ><? echo $FacName;?></td>
					<td class="tdclass"><? echo $QuotaName;?></td>
					<td class="tdclass"><? echo $ClgTypName;?></td>
					<td class="tdclass" align="center"><? echo $Tot ;?></td>
				</tr>
				<?
				}
				?>
			</table>
		</div>
	</div>
</div>

<?
if($mode=='pdf')
{
	$html = ob_get_contents();
	ob_end_clean(); 
	$mpdf->WriteHTML($html);
	$mpdf->SetDisplayMode('fullpage');
	$mpdf->Output();  
	exit;
}?>
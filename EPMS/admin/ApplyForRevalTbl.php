<?
$CurrentPg=basename($_SERVER['PHP_SELF']);
if(in_array($CurrentPg,$CondPhpArrr))
{
	$ExmSrNo=GetExmSrNo($ExmId);
	$Key=array_search($CurrentPg,$CondPhpArrr);
	$CondId=$CondIdsArrr[$Key];
	$WrkFlwId=CheckCondWrkFLwId($ExmSrNo,$EmId,$CondId);
}
if(SESSION_CALENDAR=="True")
{
	DataEntryStat($ExmId, $EmId, "11", $CurrentDate, $ExtraParam, "0", "Hallticket Approval Date Is Closed...!");
}
//echo "<br>".$GetRvlId=get_val("select RevalId from CtStuRevalRequest where RgNo='$EfRgId'","RevalId");
?>

<div class="row">
	<div id="abc" class="col-md-12" style="border:0px;">
		<table id="myTable" class="table table-hover">
			<thead>
				<tr>
					<th style="text-align: center">No.</th>
					<th style="text-align: center">PR No.</th>
					<th style="text-align: center">Roll No.</th>
					<th>Student Name</th>
					<th style="text-align: center">Result Status</th>
					<th style="text-align: center">Status</th>
					<th style="text-align:center">Action</th>
				</tr>
			</thead>
			<tbody>
			<?
			$CgId=$_SESSION['CgId'];
			if(empty($_SESSION['CgId']))
			{
				$ColgCondi="and EfCgId='$sel_college'";
			}
			else
			{ 
				$ColgCondi="and EfCgId='$CgId' and EfSemeResult='P' ";//show only approve marksheet
			}
			$SqlExmForm="select EfId, EfShId, EfRgId, EfRollNo, EfSemeResult,EfAction, EfResult from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' $ColgCondi  and EfStatus='E' and ResProStat='1' ";
			$ResExmForm=fexecute($SqlExmForm);
			$count=0;
			while($DataExmForm=farray_fetch($ResExmForm))
			{
				extract($DataExmForm);
				$Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName,CfIsProv from icrregnforms where RgNo='$EfRgId' and CfCoId='$sel_course' limit 1";
				$ResQueryicrregnforms=fexecute($Queryicrregnforms);
				$DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
				$StudName=$DataQueryicrregnforms['FullName'];
				$CfIsProv=$DataQueryicrregnforms['CfIsProv'];
				$PROV_PRN_IDENTIFIER='';
				
				if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
				{
					$PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
				}
				$GetRvlId=get_val("select RevalId from CtStuRevalRequest where RgNo='$EfRgId' and ExmId='$ExmId' and EmId='$EmId' and EntryStat='1' limit 1 ","RevalId");
			?>
				<tr>
					<td align="center"><? echo ++$count; ?></td>
					<td align="center"><? echo $PROV_PRN_IDENTIFIER.$EfRgId; ?></td>
					<td align="center"><? echo $EfRollNo; ?></td>
					<td><? echo $StudName; ?></td>
					<td  style="text-align:center;font-weight:bold;"><? if($EfResult=='P'){ echo "<font color='green'>Pass</font>"; } elseif($EfResult=='F') { echo "<font color='red'>Fail</font>"; }?></td>
					<td style="font-weight:bold;" align="center"><? if($GetRvlId!=''){ echo "<font color='green'>Applied</font>"; } else{ echo "<font color='red'>Not Applied</font>"; }?></td>
                    <td style="text-align:center">
					<a href="StudRevalForm.php?A=<?echo base64_encode($EfId);?>&B=<?echo base64_encode($EfRgId);?>&C=<?echo base64_encode($sel_session);?>&D=<?echo base64_encode($ExmId);?>&E=<?echo base64_encode($sel_faculty);?>&F=<?echo base64_encode($sel_course);?>&G=<?echo base64_encode($sel_college);?>&H=<?echo base64_encode($sel_branch);?>&I=<?echo base64_encode($EmId);?>">Apply</a>
                    </td>
				</tr>
			<?
			}
			if($count==0)
            {
			?>
					<tr>
						<td style="text-align:center;color:red" colspan="8">No Records Found...!</td>
					</tr>
			<?
            }
			?>
			</tbody>
		</table>
	</div>
</div>
<?
if ($_SESSION['CgId']!='') 
{
	$sel_center=$CgId;
}

$query="select a.EmId,a.No_of_students,a.CenterId,b.EmId,b.EsId,b.ExmDate from CtAssign_student_th  as a join CtExmTimeMaster as b  where b.ExmId='$ExmId' and b.SnNo='$sel_session' and b.EntryFlag='E' and a.CoId='$sel_course' and a.ExmId='$ExmId' and a.SnNo='$sel_session' and a.EntryStat='1' and b.ExmDate BETWEEN '$FromDate' AND '$ToDate' and a.EmId=b.EmId";
$Resquery=fexecute($query);
$ResCount=fnum_rows($Resquery);
?>

<div class="container-fluid abc">
	<div class="col-md-12">

		<div class="row">
						 
			<table  id="myTable" class="table table-hover" style="margin-bottom:0px;width: 100%;">
				<thead>
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="5%" style="text-align:center;">Sr.No</th>
						<th width="" style="text-align:left;">Center Name</th>
						<th width="" style="text-align:center;">Venue Code</th>
						<th width="" style="text-align:left;">Venue Name</th>
						<th width="" style="text-align:left;">Course</th>
						<th width="" style="text-align:left;">Paper Date </th>
						<th width="" style="text-align:left;">Paper Code </th>
						<th width="" style="text-align:left;">Paper Name </th>
						<th width="" style="text-align:center;">Student Count </th>
					</tr>
				</thead>
				<? $count=0;
				while ($dataq=farray_fetch($Resquery)) 
				{
					extract($dataq);
					$CourseName=get_val("select CoName from Courses where CfCoId='$sel_course' and CoStat='1'","CoName");
					$SubSql="select EsName,EsCode from ExamSub where EsEmId='$EmId' and EntryStat='1' and EsId='$EsId'";
					$SubRes=fexecute($SubSql);
					$SubData=farray_fetch($SubRes);
					$EsName=$SubData['EsName'];
					$EsCode=$SubData['EsCode'];
					$StuCount=get_val("select count(EfAprEsId) as cnt from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfCent='$CenterId' and EfAprEsId like '%|$EsId|%' and EfPayStat='E'","cnt");
					$GetCenterName=get_val("select CgName from Colleges where CgId='$CenterId' and EntryStat='1' limit 1","CgName");
					$CgCode=get_val("select CgCode from Colleges where CgId='$CenterId' and EntryStat='1' limit 1","CgCode");
					$CfDsId=get_val("select CfDsId from Colleges where CgId='$CenterId' and EntryStat='1' limit 1","CfDsId");
					$DsName=get_val("select DsName from Districts where CfDsId='$CfDsId' and EntryStat='E' limit 1","DsName");
				?>
				<tbody>
					<tr>
						<td style="text-align:center;"><? echo ++$count; ?></td>
						<td style="text-align:left;"><? echo $DsName; ?></td>
						<td style="text-align:center;"><? echo $CgCode; ?></td>
						<td style="text-align:left;"><? echo $GetCenterName; ?></td>
						<td style="text-align:left;"><? echo $CourseName; ?></td>
						<td style="text-align:center;"><? echo date("d/m/Y", strtotime($ExmDate));?></td>
						<td style="text-align:left;"><? echo $EsCode; ?></td>
						<td style="text-align:left;"><? echo $EsName; ?></td>
						<td style="text-align:center;"><? echo $StuCount; ?></td>
					</tr>
				
			<?  }
				if ($ResCount==0) 
				{?>
					<tr>
						<td colspan="9" align="center">
							<p style="color: red;">No Records Found..!</p>
						</td>
					</tr>
			<?	}
			?>
			</tbody>
			</table>
								
		</div>
	</div>
</div>


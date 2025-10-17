<html>
<head>
<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table  th {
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
<?
if($myInput=='')
{
	
}else
{
?>

<br>
<?$Count=get_val("select count(*) as num from icrregnforms where Name like '$myInput' or  Mobile like '$myInput' or Mother like '$myInput' or Father like '$myInput'","num"); ?>
<br><font color="green"><b>Total <?echo $Count;?> Entries available!</b></font><br><br>
<table id="myTable" width="100%" class="table mytable table-hover table-bordered">
	<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
		<th  style="padding-left:05px;">Eligibility Status</th>
		<th  style="padding-left:05px;">Admission Year</th>
		<th  style="padding-left:05px;">Name of the Student as per Last Qualifying Degree</th>
		<th  style="text-align:center;">Mother Name</th>
		<th  style="text-align:center;">College Detail</th>
		<th  style="text-align:center;">Course Detail</th>
		<th  style="text-align:center;">Action</th>
	</tr>
	<? 
	$SqlStudData="select * from icrregnforms where Name like '$myInput' or  Mobile like '$myInput' or Mother like '$myInput' or Father like '$myInput'";
	$ResStudData=fexecute($SqlStudData);
	while ($GetStudData=farray_fetch($ResStudData)) 
	{
		extract($GetStudData);
		if($CfApprovStat=='H'){$CfApprovStat='Granted';}else{$CfApprovStat='';}
		$BatchNo=get_val("select SnYear from Sessions where SnNo='$BatchNo'","SnYear");
		$clg_name=get_val("select concat(CgCode,'-',CgName) as clg from Colleges where CgId='$CgId'","clg");
		$course_name=get_val("select CoName from Courses where CfCoId='$CfCoId'","CoName");
		?><tr>
			<td><?echo $CfApprovStat ;?></td>
			<td><?echo $BatchNo;?></td>
			<td><?echo $CfLastName." ".$Name." ".$Father; ?></td>
			<td><?echo $Mother; ?></td>
			<td><?echo $clg_name;?></td>
			<td><?echo $course_name;?></td>
			<!-- <td><a href="#">View Details</a></td> -->
			<td><a href="stud_reg_form.php?page=enroll&mode=view&FormNo=<? echo $FormNo; ?>&UniqId=<? echo $uniq_id;?>" target="_blank"><i class="fa fa-eye" aria-hidden="true" style="color:black;font-size:15px;"></i></a></td>
		</tr><?
	}
	?>
</table>
<?	
}
?>
</html>
<?
$co_lvl=$_SESSION['co_lvl'];
$ArrCoLvl=array_filter(explode('|',$co_lvl));
?>

<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center">Sr No.</th>
            <th>Course Level</th>
            <th>Course / Branch Name</th>
            <th style="text-align:center">Intake Capacity</th>
        </tr>
    </thead>
    <tbody>
        <?
			$count=0;
			$TotIntake=0;
			foreach($ArrCoLvl as $CoLvl)
			{
				$CoLvlName=GetMasterName("CtCourseLevel",$CoLvl);
				$sql="select distinct(CfCoId) from cocolleges where SnNo='$sel_session' and CfCgId='$sel_college' and CfLevelId='$CoLvl'";
				$res=fexecute($sql);
				while($data=farray_fetch($res))
				{
					$CfCoId=$data['CfCoId'];
					$Sql1="select CfBrId, CfIntkLvl, Intake from cocolleges where SnNo='$sel_session' and CfCgId='$sel_college' and CfLevelId='$CoLvl' and CfCoId='$CfCoId' order by id desc limit 1";
					$Res1=fexecute($Sql1);
					$Data1=farray_fetch($Res1);
					extract($Data1);
					
					$CoName=GetMasterName("Courses",$CfCoId);
					$BrName=GetMasterName("branch",$CfBrId);
					$Name=$CoName."( ".$BrName." )";
					if($CfIntkLvl=="1")
					{
						$Name=$CoName;
					}
					$TotIntake=$TotIntake+$Intake;
					
			?>
					<tr>
						<td style="text-align:center"><?echo ++$count;?></td>
						<td><?echo $CoLvlName; ?></td>
						<td><?echo $Name; ?></td>
						<td style="text-align:center"><?echo $Intake;?></td>
					</tr>
			<?
				}
			}
			
            if($count==0)
            {
        ?>
                <tr>
                    <td style="text-align:center;color:red" colspan="4">No Records Found...!</td>
                </tr>
        <?
            }
			else
			{
		?>
				<tr>
					<td style="text-align:right" colspan="3"><b>Total : </b></td>
					<td style="text-align:center"><b><?echo $TotIntake; ?></b></td>
				</tr>
		<?
			}
        ?>
    </tbody>
</table>
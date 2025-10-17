<?
session_start();
require_once("../shared/shared_files.php");

extract($_POST);

if($_REQUEST['spcl_value']=='showintake')
{

?>
<script type="text/javascript">
	$('#pdf').prop('disabled',false);
	$('#excel').prop('disabled',false);
</script>
<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th class="text-center">Sr No.</th>
            <th>Name of College</th>
            <th>Total Intake</th>
            <!-- All course loop -->
            <?php 
            $sql="SELECT distinct(CCoCode) from cocolleges where SnNo='$sel_session' order by CCoCode";
			$res=fexecute($sql);
			while($data=farray_fetch($res))
			{ 
				extract($data);
				$ArrAllCourse[] = $CCoCode;
        	}

        	$ArrOfAllCourse = array_filter($ArrAllCourse);
    		foreach ($ArrOfAllCourse as $key => $value)
    		{
    			?>
        		<th class="text-center"><?php echo $value; ?></th>
    			<?php 
    		}
        	?>
            <th class="text-center">Total Admission Count</th>
        </tr>
    </thead>
    <tbody>
        <?
			$count=0;
			// Total of All courses of a particular college
			$TotIntake=0;
			// Total of All college Intake value
			$AllClgIntake=0;
			// All college all course admitted count
			$AllClgStuIntake=0;
			$SqlAllClg="SELECT CgName,CgId from Colleges where CgId IN (SELECT distinct(CfCgId) from cocolleges where SnNo='$sel_session') ORDER BY CgId";
			$ResAllClg=fexecute($SqlAllClg);
			while($DataAllClg=farray_fetch($ResAllClg))
			{
				extract($DataAllClg); ?>
				<tr>
					<td style="text-align:center"><?echo ++$count;?></td>
					<td style="text-align:left"><?echo $CgName;?></td>
					<?php
					unset($TotIntake);
					// unset($ArrIntake);
					unset($ArrCoCode);
					$SqlAllCourse = "SELECT Intake,CCoCode,CfBrId from cocolleges where CfCgId='$CgId' AND SnNo='$sel_session' ORDER BY CCoCode";
					$ResAllCourse=fexecute($SqlAllCourse);
					while($DataAllCourse=farray_fetch($ResAllCourse))
					{
						extract($DataAllCourse); 
						$TotIntake = $TotIntake+$Intake;
						$ArrCoCode[] = $CCoCode;

						// $ArrIntake[$CCoCode] = $Intake;
					}
					// echo "<pre>";
					// print_r($ArrIntake);
					// print_r($ArrCoCode);
					// echo "</pre>";
					?>
					<td class="text-center bold-font"><?echo $TotIntake;?></td>
					<?php 
					foreach ($ArrOfAllCourse as $key => $course)
					{
						if (in_array($course, $ArrCoCode))
						{?>
							<td class="text-center">
								<!-- Displaying Branch -->
								<?php //echo $key.' - '.$course; ?>
								<table>
									<tr><th>Branch</th><th>Admission Count</th></tr>
									<?php
									$SelBranch = "SELECT CfCoId,CfBrId, Intake FROM cocolleges WHERE SnNo='$sel_session' AND CCoCode='$course' AND CfCgId='$CgId'";
									$ResBranch=fexecute($SelBranch);
									while($DataBranch=farray_fetch($ResBranch))
									{
										extract($DataBranch); 
										$BranchName = GetMasterName("branch",$CfBrId);
										$AdmCount=get_val("SELECT COUNT(a.StuId) as IntakeCnt FROM `TabStuPersonal` as a inner join `TabStuAcademic` as b on a.StuUniqId=b.StuUniqId where a.StuSnNo='$sel_session' and b.StuAcadCgId='$CgId' and b.StuAcadCoId='$CfCoId' AND b.StuAcadBrId='$CfBrId' and b.StuAcadBrId!='0' and b.StuAcadEmId!='0' and  a.StuStat='1' AND b.StuStat='1'","IntakeCnt");
										?>
										<tr>
											<td><?php echo $BranchName;?></td>
											<td class="text-center bold-font"><?php echo $AdmCount;?></td>
										</tr>
										<?php

										// Array of admitted student count vertical summession
										$ArrAllClgCo[$course][] = $AdmCount;
									}
									?>
								</table>
								<!-- Displaying Branch -->
							</td>
							<?php
						}
						else
						{
							?>
							<td class="text-center">-</td>
							<?php
						}
					}
					?>
					<td class="text-center adm-count">
					<?php
						echo $StudIntake=get_val("SELECT COUNT(a.StuId) as IntakeCnt FROM `TabStuPersonal` as a inner join `TabStuAcademic` as b on a.StuUniqId=b.StuUniqId where a.StuSnNo='$sel_session' and b.StuAcadCgId='$CgId' and b.StuAcadBrId!='0' and b.StuAcadEmId!='0' and  a.StuStat='1' AND b.StuStat='1'","IntakeCnt");

						$AllClgStuIntake += $StudIntake;
					?>
					</td>
				</tr>
				<?php
				// All colleges all course intake total
				$AllClgIntake += $TotIntake;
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
					<td style="text-align:right" colspan="2"><b>Total : </b></td>
					<td class="text-center"><b><?echo $AllClgIntake; ?></b></td>
					<?php
						// echo "<pre>";
						// print_r($ArrAllClgCo);
						foreach ($ArrOfAllCourse as $key => $courses)
						{
							?><td class="text-center"><?php echo $IntakeSum = array_sum($ArrAllClgCo[$courses]);?></td><?php
						}
					?>
					<td class="text-center"><?echo $AllClgStuIntake; ?></td>
				</tr>
				<?
			}
        ?>
    </tbody>
</table>
<?php
}
?>
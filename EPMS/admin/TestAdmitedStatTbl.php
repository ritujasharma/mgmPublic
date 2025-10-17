<?
$m_count=0;
if($sel_course=='All')
{
	$ArrayOfCourses=$ArrCfCoId;    // arr of course id
	$ArrayOfCourses=$ArrCfCoIdall;    // arr of course id
}
elseif($sel_course!='All')
{
	$ArrayOfCourses[]=$sel_course;    //single course id     
}

if($sel_college=='All' )          
{
	$ArrayOfColleges=$ArrCgId;    //arr of clg id
}
elseif($sel_college!='All')
{
	$ArrayOfColleges[]=$sel_college;   //single clg id
}
?>

<?
// for faculty Login
if($sel_session!="" and $sel_faculty!="" and $sel_level!="" and $sel_college!="" and $sel_course!="")
{
	if($sel_college=='All' and $sel_course!='All')
	{
		$course_name=get_val("select CoName from Courses where CfCoId='$sel_course'","CoName");
		echo "<font color='green'><b>Course Name: </b>" .$course_name ."</b></font><br>";
	}
	foreach($ArrayOfColleges as $Index1 => $SingleCollege)
	{
		$ClgNameIndex=array_search($SingleCollege,$ArrCgId);
		$ClgName=$ArrCgName[$ClgNameIndex];
		echo"<br>". "<font color='green'>".$ClgName."</font>";
		$CheckData1=get_val("select id from cocolleges where SnNo='$sel_session' and CfCgId='$SingleCollege' and CfLevelId in ( '" . implode($sel_level, "', '") . "' ) and CfCoId in ( '" . implode($ArrayOfCourses, "', '") . "' ) limit 1","id");
		if($CheckData1!='')
		{
			
		}
		foreach($sel_level as $KLvl => $SingleLvlId)
		{
			$CheckData=get_val("select id from cocolleges where SnNo='$sel_session' and CfCgId='$SingleCollege' and CfLevelId='$SingleLvlId' and CfCoId in ( '" . implode($ArrayOfCourses, "', '") . "' ) limit 1","id");
			if($CheckData!='')
			{
				$course_name=get_val("select CoName from Courses where CfCoId='$sel_course'","CoName");
				?><table width="100%" class="table mytable table-hover table-bordered">
					<tr>
						<th width="10%" align="left">Courses</th>
						<th width="10%" style="text-align: center;">Intake</th>
						<th width="10%" style="text-align: center;">Admitted Students</th>
						<th width="10%" style="text-align: center;">Vacant Seat</th>
					</tr>
					<tbody>
						<?
						if($sel_college!='All' and $sel_course!='All')
						{
							$intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$sel_session' And CfCoId='$sel_course' And CfCgId='$SingleCollege' and CfLevelId='$SingleLvlId'","Intake");
							$Admitd_stud=get_val("select count(*) As num from icrregnforms where BatchNo='$sel_session' AND CfCoId='$sel_course' AND CgId='$SingleCollege'","num");
							$vacant=($intake - $Admitd_stud);
							?><tr><td style="vertical-align: middle;"align="left" ><?echo $course_name;?></td>
									<td style="vertical-align: middle; "align="center"><?echo $intake;?></td>
									<td style="vertical-align: middle; "align="center"><?echo $Admitd_stud;?></td>
									<td style="vertical-align: middle; "align="center"><?echo $vacant;?></td>
									</tr><?
						}
						echo "<br>".$LvlDesc=get_val("select LevelDesc from CtCourseLevel where LevelId='$SingleLvlId' limit 1","LevelDesc");
						unset($ArrCrLvlCourses);
						$Sql1="select CfCoId from Courses where CfFcId='$sel_faculty' and CfLevelId='$SingleLvlId'";
						$Res1=fexecute($Sql1);
						while($Row1=farray_fetch($Res1))
						{
							$ArrCrLvlCourses[]=$Row1['CfCoId'];
						}
						foreach($ArrCrLvlCourses as $Index2 => $SingleCourse)
						{
							$CheckData=get_val("select id from cocolleges where SnNo='$sel_session' and CfCgId='$SingleCollege' and CfCoId='$SingleCourse' limit 1","id");
							$intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$sel_session' And CfCoId='$SingleCourse' And CfCgId='$SingleCollege' and CfLevelId='$SingleLvlId'","Intake");
							$ArSumIntake[]=$intake;
							$Admitd_stud=get_val("select count(*) As num from icrregnforms where BatchNo='$sel_session' AND CfCoId='$SingleCourse' AND CgId='$SingleCollege'","num");
							$ArrSumAdmited[]=$Admitd_stud;
							$vacant=($intake - $Admitd_stud);
							$TotIntake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$sel_session' and CfCoId in(select CfCoId from Courses where CfFcId='$sel_faculty' and CfLevelId='$SingleLvlId') and CfCgId='$SingleCollege'","Intake");
							$TotAdmitted=get_val("select count(*) As num from icrregnforms where BatchNo='$sel_session' and CfCoId in (select CfCoId from Courses where CfFcId='$sel_faculty' and CfLevelId='$SingleLvlId') and CgId='$SingleCollege'","num");
							$TotVacant=$TotIntake-$TotAdmitted;
							if($CheckData!='')
							{
								$CoNameIndex=array_search($SingleCourse,$ArrCfCoId);
								$CoName=$ArrCoName[$CoNameIndex];
								if($sel_college!='All' and $sel_course=='All')
								{
									?><tr><td style="vertical-align: middle;"align="left" ><?echo $CoName;?></td>
									<td style="vertical-align: middle; "align="center"><?echo $intake;?></td>
									<td style="vertical-align: middle; "align="center"><?echo $Admitd_stud;?></td>
									<td style="vertical-align: middle; "align="center"><?echo $vacant;?></td>
									</tr><?
								}
								elseif($sel_college=='All' and $sel_course=='All')
								{
									//echo "<p><b>Course Name: </b>" . $CoName ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>";
									?><tr><td style="vertical-align: middle; " align="left" ><?echo $CoName;?></td>
										<td style="vertical-align: middle; "align="center"><?echo $intake;?></td>
										<td style="vertical-align: middle; "align="center"><?echo $Admitd_stud;?></td>
										<td style="vertical-align: middle; "align="center"><?echo $vacant;?></td>
										</tr><?
								}
							}
						}
						?>
						<tr>
							<td style="vertical-align: middle; " align="left" ><b>Course Type Total</b> </td>
							<td style="vertical-align: middle; "align="center"><b><?echo $TotIntake;?></b></td>
							<td style="vertical-align: middle; "align="center"><b><?echo $TotAdmitted;?></b></td>
							<td style="vertical-align: middle; "align="center"><b><?echo $TotVacant;?></b></td>
						</tr>
					</tbody>	
				</table><?
			}
		}

	}
}


?>
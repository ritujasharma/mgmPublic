<?php 

$session_name = GetSnName($sel_session);
$examination_name = GetExmName($ExmId);
$faculty_name = GetMasterName('Faculty',$sel_faculty);
$ExmSrNo=GetExmSrNo($ExmId);

if($sel_course!=''){ $CourseComboCondition=" and CfCoId='$sel_course' limit 1"; }
//query to get all the courses if course selection is empty
$SqlCourseMaster="select CfCoId, CoName from Courses where CfFcId='$sel_faculty' and EntryStat='1' $CourseComboCondition";
$ResCourseMaster=fexecute($SqlCourseMaster);
while($GetCourseMaster=farray_fetch($ResCourseMaster))
{
    extract($GetCourseMaster);
    $ArrOfCfCoId[]=$CfCoId;
    $ArrOfCoName[]=$CoName;
    $ArrOfCoIdCoName[$CfCoId]=$CoName;
}

if($sel_branch!=''){ $BranchComboCondition=" and CfBrId='$sel_branch' limit 1"; }
//query to get all the branches if branch selection is empty
$SqlBranchMaster="select CfCoId, CfBrId, branch_name, pattern_name from branch where CfCoId IN ( '" . implode($ArrOfCfCoId, "', '") . "' ) and EntryStat='1' $BranchComboCondition";
$ResBranchMaster=fexecute($SqlBranchMaster);
while($GetBranchMaster=farray_fetch($ResBranchMaster))
{
    extract($GetBranchMaster);
    $ArrOfBrId[]=$CfBrId;
    $ArrOfBrIdCoId[$CfBrId]=$ArrOfCoIdCoName[$CfCoId];
    $ArrOfBrName[]=$branch_name;
    $ArrOfBrIdBrName[$CfBrId]=$branch_name;
}
if($EmId!=''){ $ExamComboCondition=" and EmId='$EmId' limit 1"; }
//query to get all the exams if exam selection is empty
$SqlExamMaster="select EmId, EmName, CfBrId, CfCoId from Exams where CfBrId IN ( '" . implode($ArrOfBrId, "', '") . "' ) and CfCoId IN ( '" . implode($ArrOfCfCoId, "', '") . "' ) and EntryStat='1' $ExamComboCondition";
$ResExamMaster=fexecute($SqlExamMaster);
while($GetExamMaster=farray_fetch($ResExamMaster))
{
    extract($GetExamMaster);
    $ArrOfEmId[]=$EmId;
    $ArrOfEmName[]=$EmName;
    $ArrOfEmIdEmName[$EmId]=$EmName;
    $ArrOfEmIdBrName[$EmId]=$ArrOfBrIdBrName[$CfBrId];
    $ArrOfEmIdCrName[$EmId]=$ArrOfCoIdCoName[$CfCoId];
}

$SqlExamSub="select EsId, EsName from ExamSub where EsEmId IN ( '" . implode($ArrOfEmId, "', '") . "' ) and EntryStat='1'";
$ResExamSub=fexecute($SqlExamSub);
while($GetExamSub=farray_fetch($ResExamSub))
{
    extract($GetExamSub);
    $ArrOfEsId[]=$EsId;
    $ArrOfEsName[]=$EsName;
    $ArrOfEsIdEmName[$EsId]=$EsName;
}

if($sel_college!=''){ $CollegeComboCondition=" and CgId='$sel_college' limit 1"; }
elseif($_SESSION['CgId']!='')
{ 
	$sel_college=$_SESSION['CgId']; 
	$CollegeComboCondition = " and CgId='$sel_college' limit 1"; 
}
//query to get all the colleges if college selection is empty
$SqlCollegeMaster="select CgCode, CgName, CgId from Colleges where EntryStat='1' $CollegeComboCondition";
$ResCollegeMaster=fexecute($SqlCollegeMaster);
while($GetCollegeMaster=farray_fetch($ResCollegeMaster))
{
    extract($GetCollegeMaster);
    $ArrOfCgId[]=$CgId;
    $ArrOfCgIdCgName[$CgId]=$CgCode." - ".$CgName;
}

if(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
{
    $NameColumns="FullName";
}
elseif(PARAM_CONFIG_MODE=='MGM'){ $NameColumns="Name"; }
else{ $NameColumns="concat(Name,' ',Father,' ',CfLastName)"; }
$ArrStuExamCat = array('R' => 'Regular', 'X' => 'Repeater');
?>
<!-- Show All College Stu Count -->
<div id="wholeCount"></div>
<?php
if ($sel_subject != '') { $SubCondi = " AND EfAprEsId LIKE '%|$sel_subject|%'"; }
$SqlStuExamApperList = "SELECT EfCate, EfRgId, EfAprEsId, SnNo, ExmId, EfStrId, EfEmId, EfCgId FROM `ExamForms` WHERE SnNo='$sel_session' AND ExmId='$ExmId' AND EfStrId IN ('" . implode($ArrOfBrId, "', '") . "') AND EfEmId IN ('" . implode($ArrOfEmId, "', '") . "') AND EfCgId IN ('" . implode($ArrOfCgId, "', '") . "') $SubCondi AND EfPayStat IN('S','E') ORDER BY EfCgId,EfEmId,EfStrId";
// echo "<br>";
$ResStuExamApperList = fexecute($SqlStuExamApperList);
$TotalData = fnum_rows($ResStuExamApperList);
while ($RowStuExamApperList = farray_fetch_assoc($ResStuExamApperList)) 
{
	extract($RowStuExamApperList);
	$SqlIcrData = "SELECT $NameColumns as StudentName, Mobile, EMail from icrregnforms where RgNo='$EfRgId' LIMIT 1";
	$ResIcrData = fexecute($SqlIcrData);
	while ($RowIcrData = farray_fetch_assoc($ResIcrData)) 
	{
		extract($RowIcrData);
	}
	$SubExplode = array_filter( explode('|', $EfAprEsId) );

	if($ArrOfRepeatHeader[$SnNo.'_'.$ExmId.'_'.$EfStrId.'_'.$EfEmId.'_'.$EfCgId]=='')
	{
		unset($ArrMastersId);
		$ArrOfRepeatHeader[$SnNo.'_'.$ExmId.'_'.$EfStrId.'_'.$EfEmId.'_'.$EfCgId] = $EfCgId;
		// Get All Subject of particular Exam/Branch
		$SqlSubject = "select EsEmId, EsStrId, EsId, EsName, EsType, EsThPr, EsParent,EsPSubId, CfEndOfSub, EsOpCode, EsOmrCode, EsMaxMarks from ExamSub where EsEmId='$EfEmId' and EsStrId='$EfStrId' and EsType in ('S','E','H') and EntryStat='1'";
		// echo "<br>";
		$ResSubject=fexecute($SqlSubject);
	    while($RowSubject=farray_fetch($ResSubject))
	    {
	        extract($RowSubject);
	        if($EsType=='E')
	        {
	            $ArrForPart[]=$EsThPr;
	            $ArrForEsParent[$EsId]=$EsThPr;
	        }
	        elseif($EsType=='H')
	        {
	            $HeadKey=$ArrForEsParent[$EsParent]."_".$EsThPr;
	            $GetChildEsId=GetChildEsId($EsId);
	            $JsonString=array("ChildId"=>$GetChildEsId);
	            $ArrForHead[$HeadKey]=$EsThPr;
	            $SubjectMasterInfo[$EsPSubId."_".$HeadKey]= json_encode($JsonString);
	        }
	        elseif($EsType=='S')
	        {
	            if(!empty($EsOpCode))
	            {
	                $EsName=$EsName." (Optional) ";
	            }
	            $JsonString=array($EsType."EsName"=>$EsName,$EsType."EsMaxMarks"=>$EsMaxMarks,$EsType."EsOmrCode"=>$EsOmrCode);
	            $SubjectMasterInfo[$EsPSubId."_".$EsType]= json_encode($JsonString);
	            $ArrMastersId[]=$EsId;
	            $GetChildEsId=GetChildEsId($EsId);
	            $ArrForOptionalSubject[$EsId]=$EsOpCode;
	        }
	        $ArrForGetChildEsId[]=$GetChildEsId; 
	    }
	    $Sqlcodes="SELECT CdCode,CdDesc FROM `codes` WHERE `CdType` in('part','EHIH')  and CdCode in ('" . implode($ArrForPart, "', '") . "','" . implode($ArrForHead, "', '") . "') ";
	    $ResSqlcodes=fexecute($Sqlcodes);
	    $ArrForPassFailStat=array();
	    while($GetResSqlcodes=farray_fetch($ResSqlcodes))
	    { 
	        extract($GetResSqlcodes);
	        $ArrForCodes[$CdCode]=$CdDesc;
	    }
	   
	    $ArrForPart=array_unique($ArrForPart);
	    // echo "<pre>";
	    // print_r($ArrForPart);
	    // print_r($ArrForHead);
	    // print_r($SubjectMasterInfo);
	    // exit;
		if ($ExcelCount != '' && $ExcelShow == 'True') 
		{ 
			?>
			<table class="table table-hover">
				<thead>
					<tr>
						<th style="text-align: right;">Total Students: <?php echo count($ExcelCount); unset($ExcelCount);?></th>
					</tr>
				</thead>
			</table>
			<?php
		} 
		?>
		<table class="table table-hover">
			<thead>
				<tr>
					<th colspan="2">Academic Year: <?php echo $session_name; ?></th>
					<th colspan="2">Name of Examination: <?php echo $examination_name; ?></th>
					<th colspan="2">Faculty: <?php echo $faculty_name; ?></th>
				</tr>
				<tr>
					<th colspan="2">Course: <?php echo $ArrOfBrIdCoId[$EfStrId]; ?></th>
					<th colspan="2">Branch - Pattern: <?php echo $ArrOfBrIdBrName[$EfStrId]; ?></th>
					<th colspan="2">Exam: <?php echo $ArrOfEmIdEmName[$EfEmId]; ?></th>
				</tr>
				<tr>
					<th colspan="3">College: <?php echo $ArrOfCgIdCgName[$EfCgId]; ?></th>
					<th colspan="3">Total Students: <span id="StuCount_<?php echo $EfCgId.'_'.$EfEmId; ?>"></span>
					</th>
				</tr>
			</thead>
		</table>
		<table class="table table-hover" style="margin-top: -18px;">
		<thead>
			<tr>
			<th class="text-center">Sr. No.</th>
			<th class="text-left">Student Name</th>
			<th class="text-left">Student Type</th>
			<th class="text-center">PRN</th>
			<th class="text-center">Mobile</th>
			<th class="text-center">Email</th>
			<th class="text-left">Appering Subject</th>
			<?php
            foreach($ArrForPart as $Part)
            {
                $PartCounter=0;
                foreach($ArrForHead as $Key => $Head)
                {
                    $ExplodePart=explode('_',$Key); 
                    if($ExplodePart[0]==$Part)
                    {
                        $PartCounter++;
                    }
                }
                ?>
                <th colspan="<? echo $PartCounter;?>" style="text-align:center"> 
                	<?php  echo $ArrForCodes[$Part];?>
                </th>
                <?php
            } 
            ?>
        	</tr>
            <tr> 
            	<th colspan="7"></th>
	            <?php
	            foreach($ArrForPart as $Part)
	            {
	                $PartCounter=0;
	                foreach($ArrForHead as $Key => $Head)
	                {
	                    $ExplodePart=explode('_',$Key);
	                    if($ExplodePart[0]==$Part)
	                    {
	                        ?><th style="text-align:center"> <?  echo $ArrForCodes[$Head];?></th><?
	                    }
	                }
	            }
	            // student P/F state table colspan
	            $ColSpan = count($ArrForHead);
	            ?>  
        	</tr>
		</thead>
		<tbody>
		<?php
		$i = 0;
	}
	?>
	<tr>
		<td class="text-center"><?php echo ++$i ?></td>
		<td class="text-left"><?php echo $StudentName; ?></td>
		<td class="text-left"><?php echo $ArrStuExamCat[$EfCate]; ?></td>
		<td class="text-center"><?php echo $EfRgId; ?></td>
		<td class="text-center"><?php echo $Mobile; ?></td>
		<td class="text-center"><?php echo $EMail; ?></td>
		<td class="text-left">
			<?php 
			foreach ($SubExplode as $SubIndex => $SubId) 
			{
				if ($sel_subject != '') 
				{
					if ($SubId == $sel_subject) 
					{
						echo "<p>".$ArrOfEsIdEmName[$SubId].'</p>';
					}
				}
				else
				{
					echo "<p>".$ArrOfEsIdEmName[$SubId].'</p>';
				}
			}
			?>
		</td>
		<td colspan="<?php echo $ColSpan; ?>">
			<table class="table table-hover" id="StuMarksData">
				<?php
				// Get Students Pass/Fail Status
				$QueryCtStuMarksMaster="select RgNo, ChildEsId, PassFailStat from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EfEmId' and RgNo='$EfRgId' and EntryFlag='E'  and ChildEsId IN ('" . implode($ArrForGetChildEsId, "', '") . "') order by MarksId desc";
				// echo "<br>";
			    $ResCtStuMarksMaster=fexecute($QueryCtStuMarksMaster);
			    $ArrForPassFailStat=array();
			    while($GetCtStuMarksMaster=farray_fetch($ResCtStuMarksMaster))
			    { 
			        extract($GetCtStuMarksMaster);
			        $ArrForPassFailStat[$ChildEsId]=$PassFailStat;
			    }
		        $count=0;
		            foreach ($ArrMastersId as $key => $EsId) 
		            {
		            	// if subject is selected
						if ($sel_subject != '') { $SubMastCondi = "".$EsId == $sel_subject.""; }
						else { $SubMastCondi = "".in_array($EsId,$SubExplode).""; }
						
		                if($SubMastCondi) 
		                {
		                    extract(json_decode($SubjectMasterInfo[$EsId."_S"],true)); ?>
		                    <tr>
		                        <?
		                        foreach($ArrForPart as $Part)
		                        {
		                            foreach($ArrForHead as $Key => $Head)
		                            {
		                                $ExplodePart=explode('_',$Key);
		                                $ChildId='';
		                                if($ExplodePart[0]==$Part)
		                                {
		                                    extract(json_decode($SubjectMasterInfo[$EsId."_".$Key],true));
		                                    ?>
		                                    <td align="center">
			                                    <?  
			                                    if($ArrForPassFailStat[$ChildId]=='1')
			                                    { 
			                                        echo "<span style='color:green'>-</span>";
			                                    }
			                                    elseif($ArrForPassFailStat[$ChildId]=='0')
			                                    { 
			                                        echo "<span style='color:red'>F</span>";
			                                    }
			                                    else
			                                    { 
			                                        echo "NA";
			                                    }
			                                    ?>
			                                </td>
		                                    <?
		                                }
		                            } // foreach head
		                        } // foreach part
		                        ?> 
		                    </tr>
		                    <?
		                }
		            } // main subject loop
		        ?>
		    </table>
    	</td>
	</tr>
	<?php
	$StuCountArr['StuCount_'.$EfCgId.'_'.$EfEmId] =  $i;
	$ExcelCount[] = $i;
}
if ($TotalData == 0 OR $TotalData == '') 
{
	?><tr><td style="color: red;text-align: center;">No Data Found...!</td></tr><?php
}
// Set total students count
foreach ($StuCountArr as $CountIndex => $StuCount) 
{
	?>
	<script>
		$("#<?php echo $CountIndex; ?>").text("<?php echo $StuCount; ?>");
	</script>
	<?php
}
$AllStuTotal = array_sum($StuCountArr);
if ($AllStuTotal != '') 
{
	?>
	<script>
		$("#wholeCount").html("<h4>Total Count : <?php echo $AllStuTotal; ?></h4>");
	</script>
	<?php
}
?>

</tbody>
</table>
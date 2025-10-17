<?php
require_once("../shared/shared_files.php");
extract($_POST);
/* ------- Master Arrays ------- */

// Faculty Array
$SqlFac = "SELECT CfFacId, FcDesc FROM ".TABLE_FACULTY." WHERE EntryStat='1'";
$ResFac = fexecute($SqlFac);
while ($GetFac = farray_fetch($ResFac))
{
    extract($GetFac);$ArrFaculty[$CfFacId] = $FcDesc;
}
// Course Array
$SqlCourse = "SELECT CfCoId, CoName FROM ".TABLE_COURSES." WHERE EntryStat='1' AND CoStat='1'";
$ResCourse = fexecute($SqlCourse);
while ($GetCourse = farray_fetch($ResCourse))
{
    extract($GetCourse);$ArrCourse[$CfCoId] = $CoName;
}
// Course level
$CourseLvl = "SELECT LevelDesc,LevelId FROM " .TABLE_COURSE_LEVEL. " WHERE EntryStat='E'";
$CLQry = fexecute($CourseLvl);
while ($GetCoLvl = farray_fetch($CLQry))
{
    extract($GetCoLvl);$ArrCourseLvl[$LevelId] = $LevelDesc;
}
// Branch Array
$SqlBranch = "SELECT CfBrId, branch_name, pattern_name FROM ".TABLE_BRANCH." WHERE EntryStat='1'";
$ResBranch = fexecute($SqlBranch);
while ($GetBranch = farray_fetch($ResBranch))
{
    extract($GetBranch);$ArrBranch[$CfBrId] = $branch_name;$ArrPattern[$CfBrId] = $pattern_name;
}
// College Array
$SqlClg = "SELECT CgId, CgName FROM ".TABLE_COLLEGE." WHERE EntryStat='1'";
$ResClg = fexecute($SqlClg);
while ($GetClg = farray_fetch($ResClg))
{
    extract($GetClg);$ArrCollege[$CgId] = $CgName;
}
$IntakLvl = "SELECT CdId,CdDesc FROM `codes` WHERE `CdType`='QuotaTy' order by CdSeq asc";
$ResIntakLvl = fexecute($IntakLvl);
while ($GetIntakLvl = farray_fetch($ResIntakLvl))
{
    extract($GetIntakLvl);$ArrIntakLvl[$CdId] = $CdDesc;
}

/* ------- Master Arrays ------- */
$SpclValue=$_REQUEST['spcl_value'];
if($SpclValue=="session")
{
	$ValidArray=['sel_session'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            ?><script>$("#btn_print").prop("disabled",true);$("#excel").prop("disabled",true);</script><?
        }
        else
        {
            ?><script>$("#btn_print").prop("disabled",false);$("#excel").prop("disabled",false);</script><?
        }
	}
    ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th class="text-center">Sr No.</th>
                <th class="text-left">College Name</th>
                <th class="text-left">Region</th>
                <th class="text-left">District</th>
                <th class="text-left">Faculty</th>
                <th class="text-left">Course Level</th>
                <th class="text-left">Course/Branch Name</th>
                <th class="text-left">Intake Type</th>
                <th class="text-center">Intake</th>
            </tr>
        </thead>
        <tbody id="myTable">
        <?php
        $GetSnYear = GetSnName($sel_session);
        // All Colleges and assigned courses
        $SqlColleges = "SELECT * FROM " .TABLE_COLLEGE. " AS clg JOIN ". TABLE_COCOLLEGES ." AS coclg ON clg.CgId=coclg.CfCgId WHERE clg.EntryStat='1' AND coclg.EntryStat='1' AND coclg.SnNo='$sel_session' ORDER BY CgId";
        $ResColleges = fexecute($SqlColleges);
        $counter = 0;
        while ($RowColleges = farray_fetch($ResColleges))
        {
            extract($RowColleges);
            $Faculty = get_val("SELECT CfFcId FROM Courses WHERE CfCoId='$CfCoId'","CfFcId");
            $Region = get_val("SELECT DivName FROM ". TABLE_DIVISION ." WHERE DivId='$CfDivision'",'DivName');
            $District = get_val("SELECT DsName FROM ". TABLE_DISTRICT . " WHERE CfDivId='$CfDivision' AND CfDsId='$CfDsId' and DsStat='1'",'DsName');

            echo "<br>SELECT DsName FROM ". TABLE_DISTRICT . " WHERE CfDivId='$CfDivision' AND CfDsId='$CfDsId' and DsStat='1'<br>";
            ?>
            <tr>
                <td class="text-center"><?php echo ++$counter; ?></td>
                <td class="text-left"><?php echo $CCgCode. ' - '.$ArrCollege[$CgId]; ?></td>
                <td class="text-left"><?php echo $Region; ?></td>
                <td class="text-left"><?php echo $District; ?></td>
                <td class="text-left"><?php echo $ArrFaculty[$Faculty]; ?></td>
                <td class="text-left"><?php echo $ArrCourseLvl[$CfLevelId]; ?></td>
                <td class="text-left"><?php echo $ArrCourse[$CfCoId].' ( '.$ArrBranch[$CfBrId].' )'; ?></td>
                <td class="text-left"><?php echo $ArrIntakLvl[$CfIntkLvl]; ?></td>
                <td class="text-center"><?php echo $Intake; ?></td>
            <?
            ?>
            </tr>
            <?php
        }
        ?>
        </tbody>
    </table>
    <?php
}
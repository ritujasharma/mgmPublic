<?php
session_start();
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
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

require_once('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',5,5,40,15,10,10);
$mpdf->SetDisplayMode('fullpage');
ob_start();
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><h4>Assigned Course Report</h4></td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="33.33%" align="left" style="font-size:12px !important; border:0px;"></td>
        <td width="33.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
        <td width="33.33%" align="right" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style>
table thead tr {
    background-color:#d8d6d4;
}
table thead th {
    font-size:13px;
    padding:5px 5px !important;
}
table tbody td {
    font-size:12px;
    padding:5px 5px !important;
}
.text-left{text-align: left;}
.text-center{text-align: center;}
</style>
</head>
<body>
    <table border="1" style="border-collapse: collapse;">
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
        <tbody>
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
</body>
</html>
<?php 
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>
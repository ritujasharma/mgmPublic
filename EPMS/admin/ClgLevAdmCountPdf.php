<?
require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4','','',5,5,40,15,5,5);
$mpdf->SetDisplayMode('fullpage');
ob_start();
require_once("../shared/shared_files.php");
extract($_POST);

$m_fac=$_SESSION['fac_id'];
$mco_lvl=$_SESSION['co_lvl'];

$CourseLevel=array_filter(explode('|',$mco_lvl));
$FacultyArray=array_filter(explode('|',$m_fac));

date_default_timezone_set("Asia/Kolkata"); 
$date=date("d-m-y h:i:s A");

if(sizeof($CourseLevel)!='0')
{
    $Condition1=" where LevelId in ( '" . implode($CourseLevel, "', '") . "' )";
}

if(sizeof($FacultyArray)=='0')
{
    $Condition2=" where CfFacId in ( '" . implode($FacultyArray, "', '") . "' )";
}

$SqlCoLevel="select LevelId, LevelName from CtCourseLevel $Condition1";
$ResCoLevel=fexecute($SqlCoLevel);
while($GetCoLevel=farray_fetch($ResCoLevel))
{
    extract($GetCoLevel);
    $CourseLevelId[]=$LevelId;
    $CourseLevelName[]=$LevelName;
}

$SqlFaculty="select CfFacId, FcDesc from Faculty $Condition2";
$ResFaculty=fexecute($SqlFaculty);
while($GetFaculty=farray_fetch($ResFaculty))
{
    extract($GetFaculty);
    $ArrCfFacId[]=$CfFacId;
    $ArrFcDesc[]=$FcDesc;
}

$SqlCgType="select CTypeId, CoType from CtCoType";
$ResCgType=fexecute($SqlCgType);
while($GetCgType=farray_fetch($ResCgType))
{
    extract($GetCgType);
    $ArrCTypeId[]=$CTypeId;
    $ArrCoType[]=$CoType;
}

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>College Level Admission Count Report ( '. GetSnName($sel_session).' )</h4></td>
        </tr>
    </tbody>
</table>
<table border="1" width="100%" style="border-collapse: collapse;">
<tr>
<td><b>Academic Year : </b>'.GetSnName($sel_session).'</td>
</tr>
</table>
';

foreach($ArrCfFacId as $Index2 => $SingleFacultyId)
{
    $SingleFacultyName=$ArrFcDesc[$Index2];
    foreach($ArrCTypeId as $Index3 => $SingleClgTypeId)
    {
        $SingleClgTypeName=$ArrCoType[$Index3];
        
        unset($ArrayOfCoId);
        unset($ArrayOfCoName);
        unset($ArrOfGetTotIntake);
        unset($ArrOfGetTotAdmit);
        unset($ArrOfGetTotApprvd);
        unset($ArrOfGetTotVacant);
        $Counter=0;
        $SqlCourseMaster="select CfCoId, CoName from Courses where CfFcId='$SingleFacultyId' and CfLevelId In ( '" . implode($CourseLevelId, "', '") . "' )";
        $ResCourseMaster=fexecute($SqlCourseMaster);
        while($GetCourseMaster=farray_fetch($ResCourseMaster))
        {
            extract($GetCourseMaster);
            $ArrayOfCoId[]=$CfCoId;
            $ArrayOfCoName[]=$CoName;
        }
    
        $SqlClgMaster="select CgId, CgCode, CgName from Colleges where CfCgType like '%|$SingleClgTypeId|%' and CgId IN (select CfCgId from cocolleges where SnNo='$sel_session' and CfCoId IN ( '" . implode($ArrayOfCoId, "', '") . "' ))";
        $ResClgMaster=fexecute($SqlClgMaster);
        $IsCount=mysqli_num_rows($ResClgMaster);
        if($IsCount!='')
        {
            ?><div style='text-align:left;margin-top:10px;margin-bottom:10px;font-size:13px;font-weight:bold;'><? echo "Faculty : ".$SingleFacultyName ." ( ". $SingleClgTypeName ." Colleges ) "; ?></div><?
        ?>
        <table border="1" style="border-collapse: collapse; width:100%;margin-top:10px;">
        <tr>
            <th style="font-size:12px;width:05%;text-align:center;">No. </th>
            <th style="font-size:12px;width:65%;text-align:left;padding-left:05px;">College Name</th>
            <th style="font-size:12px;width:10%;text-align:center;">Intake</th>
            <th style="font-size:12px;width:10%;text-align:center;">Admitted</th>
            <th style="font-size:12px;width:10%;text-align:center;">Approved</th>
            <th style="font-size:12px;width:10%;text-align:center;">Vacnat</th>
        </tr>
        <?
        while($GetClgMaster=farray_fetch($ResClgMaster))
        {
            extract($GetClgMaster);
            $GetTotIntake=0;
            $GetTotAdmit=0;
            $GetTotVacant=0;
            $ArrOfGetTotIntake[]=$GetTotIntake=get_val("select sum(Intake) as TotIntake from cocolleges where SnNo='$sel_session' and CfCgId='$CgId' and CfCoId IN ( '" . implode($ArrayOfCoId, "', '") . "' )","TotIntake");

            $ArrOfGetTotAdmit[]=$GetTotAdmit=get_val("select count(FormNo) as TotAdmit from icrregnforms where BatchNo='$sel_session' and CgId='$CgId' and CfCoId IN ( '" . implode($ArrayOfCoId, "', '") . "' )","TotAdmit");

            $ArrOfGetTotApprvd[]=$GetApproved=get_val("select count(a.StuId) as apprvd from TabStuPersonal as a inner join TabStuAcademic as b on a.StuUniqId=b.StuUniqId where a.StuSnNo='$sel_session' and b.StuAcadCgId='$CgId' and b.StuAcadCoId  IN ( '" . implode($ArrayOfCoId, "', '") . "' )  and a.StuStat='1' and b.StuStat='1'","apprvd");

            $ArrOfGetTotVacant[]=$GetTotVacant=$GetTotIntake-$GetTotAdmit;
            ?>
            <tr>
            <td style="font-size:12px;width:05%;text-align:center;"><? echo ++$Counter; ?></td>
            <td style="font-size:12px;width:65%;text-align:left;padding-left:05px;"><? echo $CgCode."  -  ".$CgName; ?></td>
            <td style="font-size:12px;width:10%;text-align:center;"><? echo $GetTotIntake; ?></td>
            
            <td style="font-size:12px;width:10%;text-align:center;"><? echo $GetApproved; ?></td>
			<td style="font-size:12px;width:10%;text-align:center;"><? echo $GetTotAdmit; ?></td>
            <td style="font-size:12px;width:10%;text-align:center;"><? echo $GetTotVacant; ?></td>
            </tr>
            <?
        }
        ?>
        <tr>
            <th style="font-size:12px;width:05%;text-align:center;">-</th>
            <th style="font-size:12px;width:65%;text-align:right;padding-right:05px;">Grand Total</th>
            <th style="font-size:12px;width:10%;text-align:center;"><? echo array_sum($ArrOfGetTotIntake); ?></th>
            
            <th style="font-size:12px;width:10%;text-align:center;"><? echo array_sum($ArrOfGetTotApprvd); ?></th>
			<th style="font-size:12px;width:10%;text-align:center;"><? echo array_sum($ArrOfGetTotAdmit); ?></th>
            <th style="font-size:12px;width:10%;text-align:center;"><? echo array_sum($ArrOfGetTotVacant); ?></th>
        </tr>
        </table>
        <?
        }
    }
}

$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px; border:0px !important; text-align:center;">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px; border:0px !important;"></td></tr></table>';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);

$html = ob_get_contents();
ob_end_clean(); 
$mpdf->WriteHTML($html);
$mpdf->SetDisplayMode('fullpage');
$mpdf->Output();  
exit; 
?>
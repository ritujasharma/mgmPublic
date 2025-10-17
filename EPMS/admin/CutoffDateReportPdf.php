<?
require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4-L','','',5,5,70,15,5,5);
$mpdf->SetDisplayMode('fullpage');
ob_start();
require_once("../shared/shared_files.php");
extract($_POST);
$CourseLevel=array_filter(explode('|',$mco_lvl));

date_default_timezone_set("Asia/Kolkata"); 
$date=date("d-m-y h:i:s A");

$CutoffLvl=get_val("select CdDesc from codes where CdType='CtOfLvl' and CdCode='$ctof_lvl' limit 1","CdDesc");

$SqlCutOffDtTypes="select CdDesc, CdId from codes where CdType='CtOfDt' order by CdSeq";
$ResCutOffDtTypes=fexecute($SqlCutOffDtTypes);
while($GetCutOffDtTypes=farray_fetch($ResCutOffDtTypes))
{
    extract($GetCutOffDtTypes);
    $ArrayOfCutOffDtId[]=$CdId;
    $ArrayOfCutOffDtType[]=$CdDesc;
}

if($ctof_lvl=='CO')
{
    $sel_cgtype=0;
    $sel_college=0;
    $CollegeType="<b> College Type : </b> --";
    $CollegeName="<b> College Name : </b> --";
}
elseif($ctof_lvl=='CT')
{
    $sel_college=0;
    $CollegeType="<b> College Type : </b> ".GetMasterName("CtCoType",$sel_cgtype);
    $CollegeName="<b> College Name : </b> --";
}
elseif($ctof_lvl=='CL')
{
    $CollegeType="<b> College Type : </b> ".GetMasterName("CtCoType",$sel_cgtype);
    $CollegeName="<b> College Name : </b> ".GetMasterName("Colleges",$sel_college);
}

if(sizeof($CourseLevel)=='0')
{
    $SqlCoLevel="select LevelId from CtCourseLevel";
    $ResCoLevel=fexecute($SqlCoLevel);
    while($GetCoLevel=farray_fetch($ResCoLevel))
    {
        extract($GetCoLevel);
        $CourseLevel[]=$LevelId;
    }
}

foreach($CourseLevel as $LvlIndex => $SingleCourseLevel)
{
    $SqlCutOffDate="select distinct(CoId) from CtCutoffDate where SnNo='$sel_session' and FacId='$sel_faculty' and CTypeId='$sel_cgtype' and CfCgId='$sel_college' and LevelId='$SingleCourseLevel'";
    $ResCutOffDate=fexecute($SqlCutOffDate);
    while($GetCutOffDate=farray_fetch($ResCutOffDate))
    {
        extract($GetCutOffDate);
        $IsExamCourse=get_val("select IsExamDept from Courses where CfCoId='$CoId' limit 1","IsExamDept");
        if($IsExamCourse=='1')
        {
            $ArrayOfSelLvl[]=$SingleCourseLevel;
            $ArrayOfCoId[]=$CoId;
            $ArrayOfCutOffDate[]=$CutoffDate;
            foreach($ArrayOfCutOffDtId as $CutOffDateType)
            {
                $ArrOfCutOffDate[]=get_val("select CutoffDate from CtCutoffDate where CutOffDateType='$CutOffDateType' and CoId='$CoId' and SnNo='$sel_session' and FacId='$sel_faculty' and CTypeId='$sel_cgtype' and CfCgId='$sel_college'  and LevelId='$SingleCourseLevel'","CutoffDate");
            }
        }
    }
}

echo $header = 
'<table style="width: 100%;" border="1">
    <tr>
        <td width="10%">
            <img src="../shared/images/logo.png" height="75" width="100" class="img img-responsive">
        </td>
        <td align="left" colspan="0" width="90%">
            <div style="padding-bottom:05px !important;font-size:21px;font-family: mangal;">महाराष्ट्र आरोग्य विज्ञान विद्यापीठ, नाशिक</div>
            <div style="padding-bottom:05px !important;font-size:18x;">MAHARASHTRA UNIVERSITY OF HEALTH SCIENCES, NASHIK</div>
            <div style="padding-bottom:05px !important;font-size:13px;font-family: mangal;">दिंडोरी रोड,म्हसरूळ, नाशिक ४२२००४</div>
            <div style="padding-top:05px !important;font-size:12px; align:left">Dindori Road, Mhasrul, Nashik - 422004 &nbsp;&nbsp;&nbsp;Tel: 0253-2539118/212/214/,6659118/212/214</div>
            <div style="padding-top:05px !important;font-size:12px;" align="right">Email : preexam@muhs.ac.in  &nbsp;&nbsp;&nbsp; Website:www.muhs.ac.in</div>
        </td>
    </tr>
</table> <br>
<table border="1" style=" border-collapse: collapse; width: 100%;">
    <tr>
        <td style="text-align: center;text-transform:uppercase;font-size:12px"><b> ---- Cut Off Date Report ---- </b></td>
    </tr>
</table>

<table border="" style="border-collapse: collapse; width:100%;">
    <tr>
        <td style="font-size:12px;"><b>Cutoff Level : </b>'.$CutoffLvl.'</td>
        <td style="font-size:12px;"><b>Academic Year : </b>'. GetSnName($sel_session).'</td>
        <td style="font-size:12px;"><b>Faculty : </b>'.GetMasterName("Faculty",$sel_faculty).'</td>
    </tr>
    <tr>
        <td style="font-size:12px;">'.$CollegeType.'</td>
        <td style="font-size:12px;">'.$CollegeName.'</td>
        <td style="font-size:12px;"></td>
    </tr>
</table>

<table border="1" style="border-collapse: collapse; width:100%;margin-top:22px;">
    <tr>
        <th style="font-size:12px;width:05%;text-align:left;">No. </th>
        <th style="font-size:12px;width:10%;text-align:left;">Course Level </th>
        <th style="font-size:12px;width:45%;text-align:left;">Course Name</th>
        <th style="font-size:12px;width:10%;text-align:center;">'.$ArrayOfCutOffDtType[0].'</th>
        <th style="font-size:12px;width:10%;text-align:center;">'.$ArrayOfCutOffDtType[1].'</th>
        <th style="font-size:12px;width:10%;text-align:center;">'.$ArrayOfCutOffDtType[2].'</th>
        <th style="font-size:12px;width:10%;text-align:center;">'.$ArrayOfCutOffDtType[3].'</th>
        <th style="font-size:12px;width:10%;text-align:center;">'.$ArrayOfCutOffDtType[4].'</th>
        <th style="font-size:12px;width:10%;text-align:center;">'.$ArrayOfCutOffDtType[5].'</th>
        <th style="font-size:12px;width:10%;text-align:center;">'.$ArrayOfCutOffDtType[6].'</th>
        <th style="font-size:12px;width:10%;text-align:center;">'.$ArrayOfCutOffDtType[7].'</th>
        <th style="font-size:12px;width:10%;text-align:center;">'.$ArrayOfCutOffDtType[8].'</th>
        <th style="font-size:12px;width:10%;text-align:center;">'.$ArrayOfCutOffDtType[9].'</th>
    </tr>
</table>
';

echo $footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px; border:0px !important; text-align:center;">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px; border:0px !important;"></td></tr></table>';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
?>
<!DOCTYPE html>
<html>
<head>
	<style>
table, th, td {
    
    border-collapse: collapse;
    padding: 5px;
	
}
table,td
{
	font-size:12px;
}
</style>
</head>
<body>
<table border="1" style="border-collapse: collapse; width:100%;">
    <?
    $Indexes=0;
    foreach($ArrayOfCoId as $Index => $SingleCoId)
    {
    ?>
    <tr>
        <td style="font-size:12px;width:05%;text-align:left;"><? echo ++$Counter; ?></td>
        <td style="font-size:12px;width:10%;text-align:left;"><? echo GetMasterName("CtCourseLevel",$ArrayOfSelLvl[$Index]);  ?></td>
        <td style="font-size:12px;width:45%;text-align:left;"><? echo GetMasterName("Courses",$SingleCoId); ?></td>
        <td style="font-size:12px;width:10%;text-align:center;"><? $Var=date("d-m-Y", strtotime($ArrOfCutOffDate[$Indexes++])); if($Var=='01-01-1970'){ $Var=''; } echo $Var; ?></td>
        <td style="font-size:12px;width:10%;text-align:center;"><? $Var=date("d-m-Y", strtotime($ArrOfCutOffDate[$Indexes++])); if($Var=='01-01-1970'){ $Var=''; } echo $Var; ?></td>
        <td style="font-size:12px;width:10%;text-align:center;"><? $Var=date("d-m-Y", strtotime($ArrOfCutOffDate[$Indexes++])); if($Var=='01-01-1970'){ $Var=''; } echo $Var; ?></td>
        <td style="font-size:12px;width:10%;text-align:center;"><? $Var=date("d-m-Y", strtotime($ArrOfCutOffDate[$Indexes++])); if($Var=='01-01-1970'){ $Var=''; } echo $Var; ?></td>
        <td style="font-size:12px;width:10%;text-align:center;"><? $Var=date("d-m-Y", strtotime($ArrOfCutOffDate[$Indexes++])); if($Var=='01-01-1970'){ $Var=''; } echo $Var; ?></td>
        <td style="font-size:12px;width:10%;text-align:center;"><? $Var=date("d-m-Y", strtotime($ArrOfCutOffDate[$Indexes++])); if($Var=='01-01-1970'){ $Var=''; } echo $Var; ?></td>
        <td style="font-size:12px;width:10%;text-align:center;"><? $Var=date("d-m-Y", strtotime($ArrOfCutOffDate[$Indexes++])); if($Var=='01-01-1970'){ $Var=''; } echo $Var; ?></td>
        <td style="font-size:12px;width:10%;text-align:center;"><? $Var=date("d-m-Y", strtotime($ArrOfCutOffDate[$Indexes++])); if($Var=='01-01-1970'){ $Var=''; } echo $Var; ?></td>
        <td style="font-size:12px;width:10%;text-align:center;"><? $Var=date("d-m-Y", strtotime($ArrOfCutOffDate[$Indexes++])); if($Var=='01-01-1970'){ $Var=''; } echo $Var; ?></td>
        <td style="font-size:12px;width:10%;text-align:center;"><? $Var=date("d-m-Y", strtotime($ArrOfCutOffDate[$Indexes++])); if($Var=='01-01-1970'){ $Var=''; } echo $Var; ?></td>
    </tr>
    <?
    }
    ?>
</table>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean(); 
$mpdf->WriteHTML($html);
$mpdf->SetDisplayMode('fullpage');
$mpdf->Output();  
exit; 
?>
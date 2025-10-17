<?
ob_start();
session_start();
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',5,5,50,15,5,6);
$mpdf->SetDisplayMode('fullpage');

require_once("../shared/shared_files.php");
extract($_POST);


if($_SESSION['CgId']!='')
{
	 $sel_college=$_SESSION['CgId'];
	 $CgName=$_SESSION['CgName'];
}

$CgName=$_SESSION['CgName'];
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty' limit 1","FcDesc");
$clg_name=get_val("select concat(CgCode,'-',CgName) as clg from Colleges where CgId='$sel_college'  limit 1","clg");
$course_name=get_val("select CoName from Courses where CfCoId='$m_sel_course'  limit 1","CoName");
$session_year=get_val("select SnYear from Sessions where SnNo='$m_sel_session'  limit 1","SnYear");
date_default_timezone_set("Asia/Kolkata"); 
$date=date("d-m-y h:i:s A");

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3></td>
</tr>
<tr>
<td><b>Academic Year :</b>'.$session_year.'</td>
<td><b>Faculty :</b>'.$faculty_name.'</td>
</tr>

</tbody>
</table>
';
$footer = '<table width="100%" style="border:0px !important;margin-top:15%;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);

$Arrsel_college=explode("|",$sel_college);
$condiLevelId=" CfLevelId IN ( '" . implode($sel_level, "', '") . "' )";

$m_sel_course=explode('|', $sel_course);
$Count=count($m_sel_course);
if(count($sel_level) > 1){
	$selectAllActive='1';
}
else{
	 $selectAllActive='0';
}
$condiCourse=" CfCoId IN ( '" . implode($m_sel_course, "', '") . "' )";
$ArrCfCoId=array_filter($m_sel_course);
//print_r($ArrCfCoId);
?>
<!DOCTYPE html>
<html>
<head>
	<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 5px;
}
table tr td{font-size:12px;}
</style>
</head>
<body>
<table width="100%" class="table mytable table-hover table-bordered">
    <thead>
        <tr>
            <td style="text-align:center"><b>Sr. No.</b></td>
            <td style="text-align:center"><b>PRN. No.</b></td>
            <td style="text-align:left"><b>College Name</b></td>
            <td><b>Name of the Student</b></td>
            <td><b>Birth Date</b></td>
            <td><b>Admission Date</b></td>
            <? if($LevelId!='8'){?><td><b>Quota</b></td><?}?>
            <td><b>Branch</b></td>
            <td><b>Domicile State</b></td>
            <td><b>Student Category</b></td>
            <td><b>Admitted Category</b></td>
            <td style="text-align:center"><b>Gender</b></td>
            <? if($LevelId!='8'){?><td><b>CET Type</b></td><td><b>CET Marks</b></td><?}?>
            <td><b>Eligibility</b></td>
    </tr>
    </thead>
    <tbody>
<?

foreach($ArrCfCoId as $Index => $SingleCourse)
{
    $CourseName=get_val("select CoName from Courses where CfCoId='$SingleCourse' limit 1","CoName");
   
    if($_SESSION['CgId']==''){ $FacCondi=" and CfFcId='$sel_faculty' ";}
    if($sel_rmkby=='C'){$CfApprovStat="(CfApprovStat='C' or CfApprovStat='F' or CfApprovStat='S' or CfApprovStat='H')";}
    if($sel_rmkby=='F'){$CfApprovStat="(CfApprovStat='F' or CfApprovStat='S' or CfApprovStat='H')";}
    if($sel_rmkby=='S'){$CfApprovStat="(CfApprovStat='S' or CfApprovStat='H')";}
    if($sel_rmkby=='H'){$CfApprovStat="CfApprovStat='H'";}
    ?><tr><td colspan="15"><?echo "<b>Course Name </b>".$CourseName;?></td></tr><?

    $sql="select RgNo,CfIsProv,FormNo,Name,Father,CfLastName,Sex,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date, CfAdmiDate, CfQuotaId,CfState,Branch,FullName, CgId from icrregnforms where BatchNo='$m_sel_session' $FacCondi and CfCoId='$SingleCourse' and CgId IN ( '" . implode($Arrsel_college, "', '") . "' ) and $CfApprovStat ORDER BY `icrregnforms`.`FullName` ASC";
    $Result=fexecute($sql);
    $i=1;
    while($GetResult=farray_fetch($Result))
    {
        extract($GetResult);
        $stu_dob=substr($BirthDate,0,10);
        $stu_dob1 = date("d-m-Y", strtotime($stu_dob));
        $admi_date = date("d-m-Y", strtotime($CfAdmiDate));
        $ColName=get_val("select CgName from Colleges where CgId='$CgId'  limit 1","CgName");
        $QuotaName=get_val("Select QuotaName from " . TABLE_QUOTA . " where QuotaId='$CfQuotaId'  limit 1","QuotaName");
        $domicile=get_val("Select StateName from " . TABLE_STATE . " where StateId='$CfState'  limit 1","StateName");
        $StuCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$Caste' limit 1","CatCode");
        $AdmiCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$CfAdmiCate' limit 1","CatCode");
        $EntShName=get_val("select EntName from ". TABLE_EntranceExm ." where EntId='$CfCetType' limit 1","EntName");
        if($CfIsProv=='Y')
        {
            $CfIsProv='Provision';
        }
        elseif($CfIsProv=='N')
        {
            $CfIsProv='Grant';
        }
        ?>
        <tr>
            <td style="text-align:center"><?php echo $i++;?></td>
            <td style="text-align:center"><?php echo $RgNo;?></td>
            <td ><?echo $ColName; ?></td>
            <td ><?php  if(empty($FullName)){echo $CfLastName.' '. $Name .' '.$Father;}else{ echo $FullName;}  ?></td>
            <td ><?php echo $stu_dob1; ?></td>
            <td ><?php echo $admi_date; ?></td>
            <? if($LevelId!='8'){?>
                <td><?php echo $QuotaName; ?></td>
                <?}?>
            <td align="center"><?php echo $Branch; ?></td>
            <td><?php echo $domicile; ?></td>
            <td><?php echo $StuCatName; ?></td>
            <td><?php echo $AdmiCatName; ?></td>
            <td style="text-align:center"><?php if($Sex=='M'){ echo "Male";}elseif($Sex=='F'){echo "Female";}elseif($Sex=='T'){echo "TransGender";}?></td>
            <? if($LevelId!='8')
            {?>
                <td><?php echo $EntShName; ?></td>
                <td><?php echo $CfCetMk; ?></td>
            <?}?>
            <td><?php echo $CfIsProv; ?></td>
        </tr>
       
        <?
    }
    $intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$sel_session' And CfCoId='$SingleCourse' And CfCgId IN ( '" . implode($Arrsel_college, "', '") . "' ) and CfLevelId in ( '" . implode($sel_level, "', '") . "' )","Intake");

    $ArrayIntake[]=$intake;

    $Admitd_stud=get_val("select count(*) As num from icrregnforms where BatchNo='$sel_session' AND CfCoId='$SingleCourse' AND CgId IN ( '" . implode($Arrsel_college, "', '") . "' )","num");

    $ArrAdmitStud[]=$Admitd_stud; 

    $Granted=get_val("select count(*) as cnt from  icrregnforms where BatchNo='$sel_session' AND CfCoId='$SingleCourse' AND CgId IN ( '" . implode($Arrsel_college, "', '") . "' ) and CfApprovStat='H' and RgNo!=''","cnt");

    $ArrGranStud[]=$Granted;
			 
    $NotGranted= get_val("select count(*) as NotGrntd from  icrregnforms where BatchNo='$sel_session' AND CfCoId='$SingleCourse' AND CgId IN ( '" . implode($Arrsel_college, "', '") . "' ) and CfIsProv!='N' limit 1","NotGrntd");

    $ArrNotGrntStud[]=$NotGranted;
    
    ?><tr>
        <td colspan="15" style=" word-spacing: 30px;"><b>Intake:</b> <?echo $intake; ?> <b>Admitted:</b> <?echo $Admitd_stud;?> <b>Vacant:</b> <?echo $vacant=" ".($intake - $Admitd_stud);?> <b>Granted:</b> <?echo $Granted;?> <b>Pending</b>  <?echo $Pending=" ".($Admitd_stud - $Granted);?>
    </td>
    </tr><?
    
} 
array_sum($ArrayIntake);
array_sum($ArrAdmitStud);
$Vacant= " ".(array_sum($ArrayIntake)) - (array_sum($ArrAdmitStud));
array_sum($ArrGranStud);
$Pending= " ".(array_sum($ArrAdmitStud)) - (array_sum($ArrGranStud));
array_sum($ArrNotGrntStud);
?>
    </tbody>
</table>
<br><br>
<font>SUMMARY</font>
<table width="50%" border="1">
    <tr>
        <td width="40%">College Intake</td>
        <td align="center"><?echo array_sum($ArrayIntake);?></td>
    </tr>
    <tr>
        <td>College Admitted Student</td>
        <td align="center"><?echo array_sum($ArrAdmitStud);?></td>
    </tr>
    <tr>
        <td>Vacant Seats</td>
        <td align="center"><?echo $Vacant; ?></td>
    </tr>
    <tr>
        <td>Eligibility Granted</td>
        <td align="center"> <?echo array_sum($ArrGranStud);?></td>
    </tr>
    <tr>
        <td>Pending Eligibility</td>
        <td align="center"><?echo $Pending; ?></td>
    </tr>
    <tr>
        <td>Admission Cancelled</td>
        <td align="center"> 0</td>
    </tr>
    <tr>
        <td>Eligibility Cancelled</td>
        <td align="center"> 0</td>
    </tr>
    <tr>
        <td>Eligibility Not Granted</td>
        <td align="center"><?echo array_sum($ArrNotGrntStud);?></td>
    </tr>
    <tr>
        <td>Eligibility Proposal accepted as per Court Order</td>
        <td align="center"> 0</td>
    </tr>
</table>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?>
<?
require_once("../MPDF/mpdf.php");
//$mpdf=new mPDF('win-1252','A4','','',8,8,30,60,5,5);
$mpdf=new mPDF('win-1252','A4-L','','',8,8,15,30,5,5);
ob_start();
require_once("../shared/config.php");
require_once("../shared/shared_files.php");
require_once("../shared/funclib/func_chklogs.php");
date_default_timezone_set("Asia/Kolkata"); $date=date("d-m-y h:i:s A");

$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$Tid=base64_decode($_REQUEST['a']);
$sel_level=base64_decode($_REQUEST['b']);
require_once("../shared/funclib/func_fetch.php");

require_once("../shared/table_config.php");

require_once("form_post.php");
extract($_POST);
$CgId_sess=$_SESSION['CgId'];// FOR COLLEGE LOGIN
if ($_SESSION['CgId']) {
	$College_name=get_val("select CgName from Colleges where CgId='$CgId_sess' limit 1","CgName");
	$cond="and CgId='$CgId_sess'";
	$sel_faculty=get_val("select CfFcId from Colleges where CgId='$CgId_sess' limit 1","CfFcId");
}else{
	$cond="and CgId='$sel_college'";
	$College_name=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");
}
$sub_name=get_val("select EsName from " . TABLE_ACADSUB ." where CfFacId='$sel_faculty' and CfCoId='$sel_course' and DeptLvl='$sel_level' and DeptId='$sel_dept' limit 1","EsName");
?>
<html>
<head>
<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 5px;
}
table tr td{font-size:12px;}
.tb1 tr th, .tb1 tr td{

    border: 0px solid black;
    border-collapse: collapse;
    padding: 5px;

}
</style>
</head>
<body>
<? include('../shared/pdf_header.php'); 
	$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important; text-align: center">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';
$mpdf->SetHTMLFooter($footer);
$mpdf->SetHTMLFooter($footerE,'E');
 ?>
<br>
<? ?>
<h4 align="center">SUBJECT-WISE (OF ALL COLLEGES) TEACHERS LIST</h4>
<table width="100%">
	<thead>
    <tr>
        <?if ($sel_level=='2'){$colspan="13";}elseif($sel_level=='3'){$colspan="16";} ?>
        <th align="left" colspan="4">Subject Name </th>
        <td colspan="9"><? echo $sub_name;?></td>
    </tr>
	<tr>
        <th style="text-align:center">Sr No.</th>
        <th>Full Name of The Teacher </th>
        <th>Current Post</th>
        <th>Date Of Joining</th>
        <th style="text-align: left;">Type Of Appointment</th>
        <th>Qualification</th>
        <?  if ($sel_level=='2'){ $UP="UG";$gp_name="Graduate";}
            elseif($sel_level=='3'){$UP="PG";$gp_name="Post Graduate";}?>
        <th><? echo $UP; ?> Qualification Passing Year</th>
        <th>Total Teaching Experience (<? echo $gp_name; ?>)</th>
        <th>Approval Status</th>
        <? if ($sel_level=='3') { ?>
            <th>PG Recognition (Y/N)</th>
            <th>Central Council Recognition (Y/N)</th>
            <th>PG Guide</th>
        <? } ?>
        <th style="text-align:center">Mobile Number</th>
        <th style="text-align: left;">Email Id</th>
        <th style="text-align: center;">Age</th>
        <th>Remarks (If debarred, specify) (Yes/No)</th>
    </tr>
    <tr>
        <td colspan="<? echo $colspan; ?>"><b>Name Of College : </b><? echo $College_name;?></td>
    </tr>
</thead>
<tbody id="myTableBody">
<?
    $sql="select * From TeacherProfile where CfFacId='$sel_faculty' and IsRelieved='0' and TeacherId in(select TeacherId from TeacherAcad where AcadCourse='$sel_course' and AcadDeptLvl='$sel_level' and CurrAcadTeachSub='$sel_subject' ) $cond";
    $sql_res=fexecute($sql);
    while ($data=farray_fetch($sql_res)) 
    {
        extract($data);
    $CrntDesig[]=get_val("select DesigId from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='$sel_level' and CgId='$CgId' order by TeacherId DESC limit 1","DesigId");
    $JoinDate[]=get_val("select DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='$sel_level' and CgId='$CgId' order by TeacherId DESC limit 1","DtOfJoin");
    $JoinDat=get_val("select DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='$sel_level' and CgId='$CgId' order by TeacherId DESC limit 1","DtOfJoin");
    if ($JoinDat!='0000-00-00' and $JoinDat!="") {
    	
        $JoinD=date("d-m-Y", strtotime($JoinDat));
    }else{ $JoinD=""; }
    $AppointStat=get_val("select AppointStat from TeacherAcad where TeacherId='$TeacherId' limit 1","AppointStat"); 
    $AptName=get_val("select AptName from CtAppointMaster where AptId='$AppointStat' limit 1","AptName");
    //$TotExp=get_val("select TotExp from TeacherAcad where TeacherId='$TeacherId'  limit 1","TotExp");
    $QualPasYr=get_val("select QualPasYr from TeacherQual where TeacherId='$TeacherId'  limit 1","QualPasYr");
    $Qual=get_val("select Qual from TeacherQual where TeacherId='$TeacherId'  limit 1","Qual");
    $Qualfica=get_val("select CoName from Courses where CoCode='$Qual' limit 1","CoName");
    if ($sel_level=='2') {
        $approv="UgApprov";
    }elseif ($sel_level=='3') {
        $approv="PgApprov";
        $CntCouRecog=get_val("select CntCouRecog from TeacherAcad where TeacherId='$TeacherId' limit 1","CntCouRecog");
        $PgGuide=get_val("select PgGuide from TeacherAcad where TeacherId='$TeacherId' limit 1","PgGuide");
    }
    $PgApprov=get_val("select $approv from TeacherAcad where TeacherId='$TeacherId' limit 1",$approv);
    if ($PgApprov==1 or $CntCouRecog==1 or $PgGuide==1) {
        $PgApprov="Yes";
        $CntCouRecog="Yes";
        $PgGuide="Yes";
    }else{
        $PgApprov="No";
        $CntCouRecog="No";
        $PgGuide="No";
    }
    $sql_pre="select * from TeacherExp where TeacherId='$TeacherId'";
    unset($Arr_ExpLvl);unset($Arr_ExpDesig);unset($Arr_ExpIsAppr);
    $res_pre=fexecute($sql_pre);
    while ($data_pre=farray_fetch($res_pre)) {
        $TeacherId=$data_pre['TeacherId'];
        $muhs_apr=$data_pre['ExpIsAppr'];
        if ($muhs_apr=='1' or $muhs_apr=='3' or $muhs_apr=='4') 
        {
            $Arr_ExpLvl[]=$data_pre['ExpLvl'];
            $Arr_ExpDesig[]=$data_pre['ExpDesig'];
            $Arr_ExpIsAppr[]=$data_pre['ExpIsAppr'];
        }
    }
    //Create a DateTime object using the user's date of birth.
    $dob = new DateTime($Dob);    
    //We need to compare the user's date of birth with today's date.
    $now = new DateTime();
     
    //Calculate the time difference between the two dates.
    $difference = $now->diff($dob);
     
    //Get the difference in years, as we are looking for the user's age.
    $age = $difference->y;
?>
        <tr>
            <td style="text-align:center"><?echo ++$count;?></td>
           
            <td ><?php echo $FullName." ".$MiddleName." ".$LastName;?></td>
            <td><? 
                foreach ($CrntDesig as $key => $value) {
                  echo $CrntDesigname=get_val("select DesName from CtDesigMaster where DesId='$value' limit 1","DesName");
                }?>   
            </td>
            <td><? echo $JoinD; ?></td>
            <td><? echo $AptName; ?></td>
            <td><? echo $Qualfica; ?></td>
            <td><? echo $QualPasYr; ?></td>
            <td align="center"><?  
            $total_exp=CalculateExperience($TeacherId,$Arr_ExpLvl,$Arr_ExpDesig,$Arr_ExpIsAppr,$CrntDesig,$JoinDate);
            echo $total_exp;
             ?></td>
            <td align="center"><? echo $PgApprov; ?></td>
            <? if ($sel_level=='3') { ?>
                <td><? echo $PgApprov; ?></td>
                <td><? $CntCouRecog; ?></td>
                <td><? echo $PgGuide; ?></td>
            <? } ?>
            <td style="text-align:center"><?php echo $Mobile;?></td>
            <td ><?php echo $EmailId;?></td>
            <td align="center"><? echo $age; ?></td>
            <td></td>
        </tr>
<?  }
    //print_r($CrntDesig); die();
?>
</tbody>
</table>

</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean(); 

//$mpdf=new mPDF('utf-8', array(220,312));
$mpdf->WriteHTML($html);
$mpdf->SetDisplayMode('fullpage');
$mpdf->Output();  
exit;
?>
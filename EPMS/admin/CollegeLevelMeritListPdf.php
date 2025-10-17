<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,50,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$mode= $_REQUEST['mode'];
$SnName=GetSnName($sel_session);
$EntName=get_val("select EntName from `CtEntranceExm` where FacId='$sel_faculty'","EntName");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$colg_name=get_val("select CgName from Colleges where CgId='$sel_college' limit 1", "CgName");
$co_name=get_val("select CoName from Courses where CfCoId='$ApplyCourse' limit 1", "CoName");
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
    $colg_name=get_val("select CgName from Colleges where CgId='$sel_college' limit 1", "CgName");
}
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="3"><h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2><br><h2>College Level Merit List</h2></td>
        </tr>
        <tr>
            <td width="20%" style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b> '.$SnName.'</td>
            <td width="20%" style="padding-top:10px;padding-bottom:10px;"><b>Faculty :</b> '.$faculty_name.'</td>
            <td width="30%" style="padding-top:10px;padding-bottom:10px;"><b>Course :</b> '.$co_name.'</td>
           
            <td  width="25%" style="padding-top:10px;padding-bottom:10px;"><b>Print Date :</b> '.$TimeStamp.'</td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
$SqlCetCourse="select distinct(CfCoId),CfBrId from cocolleges where CfCoId in (select CfCoId from Courses where CfFcId='$sel_faculty' and CoAdmMode='2') and SnSrNo='$SnSrNo'";
$ResCourse=fexecute($SqlCetCourse);
while($GetCourset=farray_fetch($ResCourse))
{
    extract($GetCourset);
    $ArrCfCoId[]=$CfCoId;
    $ArrCfBrId[]=$CfBrId;
}
foreach($ArrCfCoId as $CfCoIdIndex => $SingleCourseId)
{
    $SingleBranchId=$ArrCfBrId[$CfCoIdIndex];
    $ArrOfCourseNames[]=get_val("select CoName from Courses where CfCoId='$SingleCourseId' limit 1","CoName");
    $ArrOfBranchNames[]=get_val("select branch_name from branch where CfBrId='$SingleBranchId' limit 1","branch_name");
    $ArrOfCourseBranch[]=$SingleCourseId."-".$SingleBranchId;
}
$ArrOfCoBrApplied=explode('-',$ApplyCourse);
$AppliedCourse=$ArrOfCoBrApplied[0];
$AppliedBranch=$ArrOfCoBrApplied[1];
?>
<html>
<head>
<style type="text/css">
    table thead tr {
        
    }
    table thead td {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
</head>
<body>
    <font><b>College Name : </b><?echo $colg_name;?></font><br><br>
    <table border="1" width="100%" style="border-collapse: collapse;">
        <input type="hidden" name="href" id="href" value="<?echo $href?>">
       <thead repeat_header="1">
            <tr>
               <td width="3%" style="text-align:center"><b>No</b></td>
                <td><b>Student Name</b></td>
                <td style="text-align:center"><b>Gender</b></td>
                <td><b>Category</b></td>
                <td><b>Specially Abled</b></td>
                <td style="text-align:center"><b>Date of Birth</b></td>
                <td style="text-align:center"><b>Tie 1</b></td>
                <td style="text-align:center"><b>Tie 2</b></td>
                <td style="text-align:center"><b>Tie 3</b></td>
                <td style="text-align:center"><b>Merit No.</b></td>
            </tr>
        </thead>
        <tbody>
        	<?
                $SqlStudentList="select a.StuId, a.StuUniqId, b.StuFirstNameEng, b.StuMidNameEng, b.StuLastNameEng, b.StuGender, b.StuBirthDate, a.MeritNo, a.Tie1, a.Tie2, a.Tie3 from CtMeritPrefMaster as a inner join TabStuPersonal as b where a.SnNo='$sel_session' and a.CfCoId='$AppliedCourse' and a.CfBrId='$AppliedBranch' and a.CgId='$sel_college' and a.StuId=b.StuId and a.SnNo=b.StuSnNo and a.PrefStat='1' and b.StuStat='1' order by a.MeritNo";
                $ResStudentList=fexecute($SqlStudentList);
                $Count=0;
                while($GetStudentList=farray_fetch($ResStudentList))
                {
                    extract($GetStudentList);
                    $StudentName=$StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
                    $StuCaste=get_val("select CatCode from CtCatMaster where CatId=(select StuConstiCate from TabStuReservation where StuUniqId='$StuUniqId' limit 1) limit 1","CatCode");
                    $StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId=(select StuPhyHand from TabStuReservation where StuUniqId='$StuUniqId' limit 1) limit 1","PhyHandName");
                    if( $StuPhyHand==''){$StuPhyHand="NA";}
            ?>
                    <tr>
                        <td style="text-align:center"><? echo ++$Count; ?></td>
                        <td style="text-align:left"><? echo $StudentName; ?></td>
                        <td style="text-align:center"><? echo $StuGender; ?></td>
                        <td><?echo $StuCaste;?></td>
                        <td><?echo $StuPhyHand;?></td>
                        <td style="text-align:center"><? echo date("d-m-Y", strtotime($StuBirthDate)); ?></td>
                        <td style="text-align:center"><? echo $Tie1; ?></td>
                        <td style="text-align:center"><? echo $Tie2; ?></td>
                        <td style="text-align:center"><? echo $Tie3; ?></td>
                        <td style="text-align:center"><? echo $MeritNo; ?></td>
                        
                    </tr>
            <?
                }
                if($Count==0)
                {
            ?>
                    <tr>
                        <td style="text-align:center;color:red" colspan="10">No Records Found...!</td>
                    </tr>
            <?
                }
            ?>
        </tbody>
    </table>
</body>
</html>
<?

$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML(utf8_encode($html)); // HTML contains invalid UTF-8 character(s) - this error we added this line
$mpdf->Output();
?>
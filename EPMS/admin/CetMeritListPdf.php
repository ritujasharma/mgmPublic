<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,55,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$mode= $_REQUEST['mode'];
$SnName=GetSnName($sel_session);
$EntName=get_val("select EntName from `CtEntranceExm` where FacId='$sel_faculty'","EntName");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");

if($_REQUEST['Mode']=='Student')
{
    $StuUniqId=$uniq_id=$_SESSION['uniq_id'];
    $SqlIcr="select * from TabStuPersonal where StuUniqId='$StuUniqId' limit 1";
    $ResIcr=fexecute($SqlIcr);
    $DataIcr=farray_fetch($ResIcr);
    extract($DataIcr);
    unset($ArrEntId);
    $SqlCtCetStuRequest="select EntId, SnNo from CtCetStuRequest where StuUniqId='$StuUniqId' and StuPayStat='E' and StuStat='1' and EntryStat='E' and StuExmCent!='0' and StuRollNo!='0'";
    $ResCtCetStuRequest=fexecute($SqlCtCetStuRequest);
    while($RowCtCetStuRequest=farray_fetch($ResCtCetStuRequest))
    {
        extract($RowCtCetStuRequest);
        $sel_session= $StuSnNo;
        $SnName=get_val("select SnYear as SnName from Sessions where SnNo='$sel_session' limit 1","SnName");
        
    }
    $CfCOId=get_val("select CfCOId from CtCetPrefMaster where StuUniqId='$StuUniqId' and PrefStat='1' order by PrefNo","CfCOId");
    $faculty_name=get_val("select FcDesc from Faculty where CfFacId = (select CfFcId from Courses where CfCoId='$CfCOId' limit 1) limit 1","FcDesc");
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
            <td width="30%" style="padding-top:10px;padding-bottom:10px;"><b>Name Of Examination :</b> '.$EntName.'</td>
           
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
    <table border="1" width="100%" style="border-collapse: collapse;">
        <input type="hidden" name="href" id="href" value="<?echo $href?>">
       <thead repeat_header="1">
            <tr>
                <td width="3%" style="text-align:center"><b>No</b></td>
                <td><b>Student Name</b></td>
                <td style="text-align:center"><b>Seat No.</b></td>
                <td><b>Gender</b></td>
                <td><b>Specially Abled</b></td>
                <td><b>Date of Birth</b></td>
                <td style="text-align:center"><b>Marks Obtained</b></td>
                <td><b>Tie 1</b></td>
                <td><b>Tie 2</b></td>
                <td><b>Tie 3</b></td>
                <td style="text-align:center"><b>Merit No.</b></td>
                <td><b>Category</b></td>
                <td style="text-align:center"><b>Category Merit No.</b></td>
            </tr>
        </thead>
        <tbody>
        	<?
         $SqlStudentList="select a.StuId, a.StuRollNo, a.StuUniqId, a.StuConstiCate, b.StuFirstNameEng, b.StuMidNameEng, b.StuLastNameEng, b.StuGender, b.StuBirthDate, a.MeritNo, a.Tie1, a.Tie2, a.Tie3 from CtCetStuMarksMaster as a inner join TabStuPersonal as b where b.StuSnNo='$sel_session' and a.EntId='$EntId' and a.StuId=b.StuId and a.EntryStat='1' order by a.MeritNo";
        $ResStudentList=fexecute($SqlStudentList);
        while($GetStudentList=farray_fetch($ResStudentList))
        {
            $GetMarks="NA";
            extract($GetStudentList);
            $StudentName=$StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
            $ArrOfStuConstiCate[]=$StuConstiCate;
            $GetMarks=get_val("select StuMarks from CtCetStuMarksMaster where SnNo='$sel_session' and EntId='$EntId' and StuId='$StuId' and StuRollNo='$StuRollNo' order by MarksId desc limit 1","StuMarks");
            $StuCaste=get_val("select CatCode from CtCatMaster where CatId in (select StuConstiCate from TabStuReservation where StuUniqId='$StuUniqId')","CatCode");
            $StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId in (select StuPhyHand from TabStuReservation where StuUniqId='$StuUniqId')","PhyHandName");
            if( $StuPhyHand==''){$StuPhyHand="NA";}
             $counts = array_count_values($ArrOfStuConstiCate);
            ?>
            <tr>
                <td style="text-align:center"><? echo ++$Count; ?></td>
                <td style="text-align:left"><? echo $StudentName; ?></td>
                <td style="text-align:center"><? echo $StuRollNo; ?></td>
                <td style="text-align:center"><? echo $StuGender; ?></td>
                <td><?echo $StuPhyHand;?></td>
                <td style="text-align:center"><? echo date("d-m-Y", strtotime($StuBirthDate)); ?></td>
                <td style="text-align:center"><? echo $GetMarks; ?></td>
                <td style="text-align:center"><? echo $Tie1; ?></td>
                <td style="text-align:center"><? echo $Tie2; ?></td>
                <td style="text-align:center"><? echo $Tie3; ?></td>
                <td style="text-align:center"><? echo $MeritNo; ?></td>
                 <td><?echo $StuCaste;?></td>
                <td style="text-align:center"><? echo $counts[$StuConstiCate]; ?></td>
                
            </tr>
        <?
        }
        if($Count==0)
        {
        ?><tr>
                <td style="text-align:center;color:red" colspan="12">No Records Found...!</td>
         </tr><?
        }
        ?>
        </tbody>
    </table>
    <input type="hidden" value="<?=$mode;?>" name="mode">
</body>
</html>
<?

$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML(utf8_encode($html)); // HTML contains invalid UTF-8 character(s) - this error we added this line
$mpdf->Output();
?>
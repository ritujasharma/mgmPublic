<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','LEGAL-L','','',15,15,55,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$SnName=GetSnName($sel_session);
$EntName=get_val("select EntName from `CtEntranceExm` where FacId='$sel_faculty'","EntName");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="3"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>'.$CgName.'</h4><br><h4>CET Examination Appearing Student List</h4></td>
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
       <thead repeat_header="1">
            <tr>
                <td width="3%" style="text-align:center"><b>No</b></td>
                <td><b>Candidate Name</b></td>
                <td><b>Birthdate</b></td>
                <td><b>Gender</b></td>
                <td><b>Mobile</b></td>
                <td><b>Email</b></td>
                <td><b>Category</b></td>
                <td><b>Physically Handicap</b></td>
                <td><b>Preferred Location</b></td>
                <td><b>Payment Status</b></td>
            </tr>
        </thead>
        <tbody>
        	<?
        	  $SqlStudentList="select a.StuId, a.StuCetId, a.StuPrefLocation, a.StuPayStat, a.StuUniqId, b.StuFirstNameEng, b.StuMidNameEng, b.StuLastNameEng, b.StuBirthDate, b.StuGender from CtCetStuRequest as a inner join TabStuPersonal as b where b.StuSnNo='$sel_session' and EntId='$EntId' and a.StuId=b.StuId order by a.StuPrefLocation ASC";
                $ResStudentList=fexecute($SqlStudentList);
                while($GetStudentList=farray_fetch($ResStudentList))
                {
                    extract($GetStudentList);
                    $CheckedStat='';
                    $StudentName=$StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
                    $DOB = date("d-m-Y", strtotime($StuBirthDate));
                    $EntranceExamLoc=get_val("select DsName from Districts where CfDsId='$StuPrefLocation' limit 1","DsName");
                    if($StuPayStat=='N'){ $PaymentStatus='<font>Pending</font>'; }
                    if($StuPayStat=='S'){ $PaymentStatus='<font>Paid</font>'; }
                    if($StuPayStat=='E'){ $PaymentStatus='<font>Paid & Approved</font>'; $CheckedStat='checked';}
                    if($StuGender=='M'){$StuGender="Male";}elseif ($StuGender=='F') {$StuGender="Female"; }else{$StuGender="Others";}
                    $StuMobile=get_val("select StuMobNo from TabStuAddress where StuUniqId='$StuUniqId'","StuMobNo");
                    $StuEmail=get_val("select StuEmailId from TabStuAddress where StuUniqId='$StuUniqId'","StuEmailId");
                    $StuCaste=get_val("select CatCode from CtCatMaster where CatId in (select StuConstiCate from TabStuReservation where StuUniqId='$StuUniqId')","CatCode");
                    $StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId in (select StuPhyHand from TabStuReservation where StuUniqId='$StuUniqId')","PhyHandName");
                    if( $StuPhyHand==''){$StuPhyHand="NA";}
                    ?>
                    <tr>
                    	<td style="text-align:center"><?echo ++$Count;?></td>
			            <td ><? echo $StudentName; ?></td>
			            <td ><? echo $DOB; ?></td>
			            <td ><? echo $StuGender; ?></td>
			            <td ><? echo $StuMobile; ?></td>
			            <td ><? echo $StuEmail; ?></td>
			            <td ><? echo $StuCaste; ?></td>
			            <td ><? echo $StuPhyHand; ?></td>
			            <td ><? echo $EntranceExamLoc; ?></td>
			            <td><? echo $PaymentStatus; ?></td>
                    </tr>
                    <?
                }
                if($Count==0)
                  {
                  ?><tr>
                          <td style="text-align:center;color:red" colspan="10">No Records Found...!</td>
                   </tr><?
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
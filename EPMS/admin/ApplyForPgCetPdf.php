<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$sturoleid=$_SESSION['sturoleid'];
$StuUniqId=$uniq_id=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];
$SqlIcr="select * from TabStuPersonal where StuUniqId='$StuUniqId' limit 1";
$ResIcr=fexecute($SqlIcr);
$DataIcr=farray_fetch($ResIcr);
extract($DataIcr);
$CandidateName=strtoupper($StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng." ".$StuMothNameEng);
$Date=date_create($StuBirthDate);
$StuBirthDate=date_format($Date,"d-m-Y");
$StuGender=get_val("select CdDesc from codes where CdType='SX' and CdCode='$StuGender' limit 1","CdDesc");
$SnName=get_val("select concat(SnName,' ',SnYear) as SnName from Sessions where SnNo='$StuSnNo' limit 1","SnName");
$EntName=get_val("select EntName from `CtEntranceExm` where EntId='$EntId'","EntName");
$StuEmail=get_val("select StuEmailId from TabStuAddress where StuUniqId='$StuUniqId'","StuEmailId");
$StuMob=get_val("select StuMobNo from TabStuAddress where StuUniqId='$StuUniqId'","StuMobNo");
$StuCaste=get_val("select CatCode from CtCatMaster where CatId in (select StuConstiCate from TabStuReservation where StuUniqId='$StuUniqId')","CatCode");
$StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId in (select StuPhyHand from TabStuReservation where StuUniqId='$StuUniqId')","PhyHandName");
  if( $StuPhyHand==''){$StuPhyHand="NA";}
$CgId=$_SESSION['CgId'];
$SqlQualStream="select StuQualStr from TabStuQualification where StuUniqId='$StuUniqId' and StuStat='1' and EntryStat='E'";
$ResQualStream=fexecute($SqlQualStream);
while($GetQualStream=farray_fetch($ResQualStream))
{
    extract($GetQualStream);
    $ArrOfStrams[]=$StuQualStr;
}

$SqlPersonal="select StuSnNo, StuId from TabStuPersonal where StuUniqId='$StuUniqId' limit 1";
$ResPersonal=fexecute($SqlPersonal);
$GetPersonal=farray_fetch($ResPersonal);
extract($GetPersonal);
include('../MPDF/mpdf.php');
$SnSrNo=GetSnSrNo($StuSnNo);
$mpdf=new mPDF('win-1252','A4-L','','',15,15,55,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="3"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>'.$CgName.'</h4><br><h4>CET Examination Appearing Student List</h4></td>
        </tr>
        <tr>
            <td width="20%" style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b> '.$SnName.'</td>
            <td width="30%" style="padding-top:10px;padding-bottom:10px;"><b>Candidate Name :</b> '.$CandidateName.'</td>
            <td width="30%" style="padding-top:10px;padding-bottom:10px;"><b>Date of Birth :</b> '.$StuBirthDate.'</td>
            <td width="30%" style="padding-top:10px;padding-bottom:10px;"><b>Gender :</b> '.$StuGender.'</td>
        </tr>
         <tr>
            <td width="20%" style="padding-top:10px;padding-bottom:10px;"><b>Email :</b> '.$StuEmail.'</td>
            <td width="30%" style="padding-top:10px;padding-bottom:10px;"><b>Mobile No. :</b> '.$StuMob.'</td>
            <td width="30%" style="padding-top:10px;padding-bottom:10px;"><b>Caste :</b> '.$StuCaste.'</td>
            <td width="30%" style="padding-top:10px;padding-bottom:10px;"><b>Physically Handicap :</b> '.$StuPhyHand.'</td>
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
<!DOCTYPE html>
<html>
<head>
	<style type="text/css">
    table thead tr {
        
    }
    table thead th {
        font-size:10px;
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
                <th style="text-align:center;">Sr. No.</th>
                <th style="text-align:left;">Entrance Exam Name</th>
                <th style="text-align:center;">Exempt From Cet Exam</th>
                <th style="text-align:left;">Exemption On The Basis</th>
                <th style="text-align:center;">Entrance Exam Location</th>
                <th style="text-align:center;">Subject Name</th>
                <th style="text-align:center;">Faculty Name</th>
                <th style="text-align:center;">Entrance Exam Fees</th>
                <th style="text-align:center;">Payment Status</th>
            </tr>
        </thead>
        <tbody>
        <?
        echo $SqlCetDetails="select * from CtCetStuRequest where StuId='$StuId' and StuUniqId='$StuUniqId' and StuStat='1'";
        $ResCetDetails=fexecute($SqlCetDetails);
        while($GetCetDetails=farray_fetch($ResCetDetails))
        {
            extract($GetCetDetails);
            $EntranceExamName=get_val("select EntName from CtEntranceExm where EntId='$EntId' limit 1","EntName");
            $EntranceExamLoc=get_val("select DsName from Districts where CfDsId='$StuPrefLocation' limit 1","DsName");
            $ArrOfStuExemptOnBasis=array_unique(array_filter(explode("|",$StuExemptOnBasis)));

            unset($ArrOfExemption);
            $SqlExemption="select CdDesc from codes where CdType='ExmptCet' and CdId IN ( '" . implode($ArrOfStuExemptOnBasis, "', '") . "' )
            order by CdSeq";
            $ResExemption=fexecute($SqlExemption);
            while($GetExemption=farray_fetch($ResExemption))
            {
                extract($GetExemption);
                $ArrOfExemption=$ArrOfExemption.$CdDesc."<br>";
            }

            if($StuExemptCetExm=='1'){ $ExemptFromCetExam='Yes';}elseif($StuExemptCetExm=='0'){ $ExemptFromCetExam='No'; }
            if($StuPayStat=='N'){ $PaymentStatus='<font >Pending</font>'; }
            if($StuPayStat=='S'){ $PaymentStatus='<font >Paid</font>'; }
            if($StuPayStat=='E'){ $PaymentStatus='<font >Paid & Approved</font>'; }

            $ArrOfExtraInfo=array_filter(explode("|",$StuExtraInfo));
            $IdOfBranch=$ArrOfExtraInfo[1];
            $IdOfFacIds=$ArrOfExtraInfo[2];
        ?>
        <tr>
            <td style="text-align:center;"><? echo ++$SrCounter; ?></td>
            <td style="text-align:left;"><? echo $EntranceExamName; ?></td>
            <td style="text-align:center;"><? echo $ExemptFromCetExam; ?></td>
            <td style="text-align:left;"><? echo $ArrOfExemption; ?></td>
            <td style="text-align:center;"><? echo $EntranceExamLoc; ?></td>
            <td style="text-align:center;"><? echo GetMasterName("branch",$IdOfBranch); ?></td>
            <td style="text-align:center;"><? echo GetMasterName("Faculty",$IdOfFacIds); ?></td>
            <td style="text-align:center;"><? echo $StuPayAmount; ?></td>
            <td style="text-align:left;"><? echo $PaymentStatus; ?></td>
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
<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$StuUniqId=$uniq_id=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];
$MeritPrefId=$_REQUEST['MeritPrefId'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,5,10,10,5);
$mpdf->SetDisplayMode('fullpage');
$mpdf->setFooter("||Print Date: $TimeStamp");
$StuCaste=get_val("select CatCode from CtCatMaster where CatId in (select StuConstiCate from TabStuReservation where StuUniqId='$StuUniqId')","CatCode");
$StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId in (select StuPhyHand from TabStuReservation where StuUniqId='$StuUniqId')","PhyHandName");
$SqlAllotMaster="select CgId, CfCoId, CfBrId, CgCoBrKey, PrefNo, AllotQuotaId, AllotQChildId, StuRollNo from CtCetAllotMaster where StuUniqId='$StuUniqId' and AllotStat='A' limit 1";
$ResAllotMaster=fexecute($SqlAllotMaster);
$GetAllotMaster=farray_fetch($ResAllotMaster);
extract($GetAllotMaster);
if($CgId!='')
{
    $SqlPersonal="select StuSnNo, StuId, StuFirstNameEng, StuMidNameEng, StuLastNameEng, StuMothNameEng, StuGender, StuBirthDate from TabStuPersonal where StuUniqId='$StuUniqId' limit 1";
    $ResPersonal=fexecute($SqlPersonal);
    $GetPersonal=farray_fetch($ResPersonal);
    extract($GetPersonal);
    $SnSrNo=GetSnSrNo($StuSnNo);

    $SqlColleges="select CgName, CfCgWeb, CfCgPrinContact from Colleges where CgId='$CgId' limit 1";
    $ResColleges=fexecute($SqlColleges);
    $GetColleges=farray_fetch($ResColleges);
    extract($GetColleges);

    $CoName=get_val("select CoName from Courses where CfCoId='$CfCoId' limit 1","CoName");
    $BrName=get_val("select branch_name from branch where CfBrId='$CfBrId' limit 1","branch_name");
    $QuotaName=get_val("select QuotaName from CtAdmsnQuota where QuotaId='$AllotQuotaId' limit 1","QuotaName");
    $AdmCate=get_val("select CandidateCateName from CtAdmsnQuotaChild where QuotaId='$AllotQuotaId' and CandidateCateId='$AllotQChildId' limit 1","CandidateCateName");
}
?>
<html>
<head>
<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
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
<body>   <? if($CgId!=''){ ?>
    
<!--     <table width="100%">
        <tbody>
            <tr>
                <td colspan="1" width="30%" align="center"><img src="<?echo UNIVERSITY_LOGO;?>" height="08%" width="08%" /></td>
                <td  ><h3><?echo UNIVERSITY_NAME_HALLTICKET;?></h3></td>

            </tr>
            <tr>
               <td align="center" colspan="5"><h3><u>Provisional Seat Allotment Letter</u></h3></td>
            </tr>
        </tbody>
     </table>  -->
     
     <!-- <table>
     	 <tbody>
	     	<tr>
	     		<td>
	     			<h4>Dear Candidate,</h4>
	     		</td>
	     	</tr>
	     	<tr>
	     		<td>
	     			<h4> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Congratulations, You are eligible to take admission for <?echo $CoName." ".$BrName; ?> course in<? echo $CgName; ?> College.</h4>
	     		</td>
	     	</tr>
	     </tbody>
     </table> -->
     <table border="1" width="100%" style="border-collapse: collapse;">
        <tbody>
            <tr>
                <td colspan="1" align="center" width="25%"><img src="<?echo UNIVERSITY_LOGO;?>" height="08%" width="08%" /></td>
                <td colspan="5" ><h3><?echo UNIVERSITY_NAME_HALLTICKET;?></h3><br><h3>Provisional Seat Allotment Letter</h3></td>
            </tr>
        </tbody>
    </table><br>
     	<table border="1" width="100%" style="border-collapse: collapse;">
     		<tr>
     			<td colspan="4" style="padding-top:5px;padding-bottom:5px;background-color: #BEBEBE"><h4 style="font-size: 10px;">Candidate Allotment Details</h4></td>
     		</tr>
            <tr>
                <td width="20%" style="padding-top:5px;padding-bottom:5px;"><h4 style="font-weight: lighter;font-size: 11px;">CET Roll No. </h4></td>
                <td width="20%"> <h4 style="font-weight: lighter;font-size: 9px;text-align: center"><?echo $StuRollNo;?></h4></td>
                 <td width="20%" style="padding-top:5px;padding-bottom:5px;"><h4 style="font-weight: lighter;font-size: 11px;">Gender </h4></td>
                <td width="20%"> <h4 style="font-weight: lighter;font-size: 9px;text-align: center"><? echo $StuGender;?></h4></td>
            </tr>
     		 <tr>
     			<td width="20%" style="padding-top:5px;padding-bottom:5px;"><h4 style="font-weight: lighter;font-size: 11px;">Candidate Name  </h4></td>
     			<td width="20%"> <h4 style="font-weight: lighter;font-size: 9px;text-align: center"><? echo $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng." ".$StuMothNameEng;?></h4></td>
                <td width="20%" style="padding-top:5px;padding-bottom:5px;"><h4 style="font-weight: lighter;font-size: 11px;">Date of Birth</h4></td>
                <td width="20%"> <h4 style="font-weight: lighter;font-size: 9px;text-align: center"><? echo date("d-m-Y", strtotime($StuBirthDate));?></h4></td>
     		</tr>
             <tr>   
                <td width="20%" style="padding-top:5px;padding-bottom:5px;"><h4 style="font-weight: lighter;font-size: 11px;">Category </h4></td>
                <td width="20%"> <h4 style="font-weight: lighter;font-size: 9px;text-align: center"><?echo $StuCaste;?></h4></td>
                <td width="20%" style="padding-top:5px;padding-bottom:5px;"><h4 style="font-weight: lighter;font-size: 11px;">Person with Disability (PwD)</h4></td>
                <td width="20%"> <h4 style="font-weight: lighter;font-size: 9px;text-align: center"><?echo $StuPhyHand; ?></h4></td>
            </tr>
     	</table><br>
        
        <table border="1" width="100%" style="border-collapse: collapse;">
            <tr>
                <td colspan="4" style="padding-top:5px;padding-bottom:5px;background-color: #BEBEBE"><h4 style="font-size: 10px;">Allotment Details</h4></td>
            </tr>
            <tr>
                <td width="20%" style="padding-top:5px;padding-bottom:5px;"><h4 style="font-weight: lighter;font-size: 11px;">Preference No.</h4></td>
                <td width="20%"> <h4 style="font-weight: lighter;font-size: 9px;text-align: center"><?echo $PrefNo;?></h4></td>
                <td width="20%" style="padding-top:5px;padding-bottom:5px;"><h4 style="font-weight: lighter;font-size: 11px;">Round No.</h4></td>
                <td width="20%"> <h4 style="font-weight: lighter;font-size: 9px;text-align: center">1</h4></td>
            </tr>
             <tr>
                <td width="20%" style="padding-top:5px;padding-bottom:5px;"><h4 style="font-weight: lighter;font-size: 11px;">College Allocated</h4></td>
                <td width="20%"> <h4 style="font-weight: lighter;font-size: 9px;text-align: center"><?echo $CgName;?></h4></td>
                <td width="20%" style="padding-top:5px;padding-bottom:5px;"><h4 style="font-weight: lighter;font-size: 11px;">Academic Course Allocated</h4></td>
                <td width="20%"> <h4 style="font-weight: lighter;font-size: 9px;text-align: center"><?echo $CoName;?></h4></td>
            </tr>
             <tr>
                <td width="20%" style="padding-top:5px;padding-bottom:5px;"><h4 style="font-weight: lighter;font-size: 11px;">Seat Allotted Category</h4></td>
                <td width="20%"> <h4 style="font-weight: lighter;font-size: 9px;text-align: center"><?echo $AdmCate;?></h4></td>
                <td width="20%" style="padding-top:5px;padding-bottom:5px;"><h4 style="font-weight: lighter;font-size: 11px;">Allotted Quota</h4></td>
                <td width="20%"> <h4 style="font-weight: lighter;font-size: 9px;text-align: center"><?echo $QuotaName;?></h4></td>
            </tr>
        </table><br>
         <table border="1" width="100%" style="border-collapse: collapse;">
            <tr>
                <td colspan="4" style="padding-top:5px;padding-bottom:5px;background-color: #BEBEBE"><h4 style="font-size: 10px;">Repoting Center and Schedule Details</h4></td>
            </tr>
            <tr>
                <td width="25%" style="padding-top:5px;padding-bottom:5px;"><h4 style="font-weight: lighter;font-size: 11px;">Reporting Center</h4></td>
                <td width="20%" colspan="3"> <h4 style="font-weight: lighter;font-size: 9px;text-align: center"><?echo $CgName;?></h4></td>
            </tr>
            <tr>
                <td width="25%" style="padding-top:5px;padding-bottom:5px;"><h4 style="font-weight: lighter;font-size: 11px;">Reporting Schedule</h4></td>
                <td width="20%" colspan="3" > <h4 style="font-weight: lighter;font-size: 9px;text-align: center">10:00 to 5:00</h4></td>
            </tr>
        </table><br>

 		<table border="1" width="100%" style="border-collapse: collapse;">
     		<tr>
     			<td colspan="2" style="padding-top:5px;padding-bottom:5px;background-color: #BEBEBE;"><h4 style="font-size: 10px;">College contact details</h4></td>
     		</tr>
     		<tr>
     			<td width="25%" style="padding-top:5px;padding-bottom:5px;"><h4 style="font-weight: lighter;font-size: 11px;">Colleges Website Address</h4></td>
     			<td> <h4 style="font-weight: lighter;font-size: 9px;text-align: center"><? echo $CfCgWeb;?></h4></td>

     		</tr>
     		<tr>
     			<td style="padding-top:5px;padding-bottom:5px;"><h4 style="font-weight: lighter;font-size: 11px;">Colleges Phone No.</h4></td>
     			<td> <h4 style="font-weight: lighter;font-size: 9px;text-align: center"><? echo $CfCgPrinContact;?></h4></td>
     		</tr>
     	</table> <br>
     	<hr>
        <div class="row">
            <div class="col-md-12">
                 <h4 style="font-size: 11px;">Dear Candidate,</h4>
                <h4 style="font-size: 11px;font-weight: lighter; ">Based on your rank and choices of programs, you have been provisionally allotted a seat in the academic program and report in person at one of the reporting centers along with the following documents for accepting the seat. The date/tim shown above. In case you do not report in person during the specified time window, seat allocated to you will automatic not be considered for further rounds of seat allocation.</h4>
                <h4 style="font-weight: lighter;font-size: 11px;">
                    <ol> 
                        <li>Two passport size photographs (Three photographs in case of NITs/IIITs/Other-GFTIs)</li>
                        <li>Class XII performance check</li>
                        <li>Provisional Seat Allotment Letter.</li>
                        <li>Undertaking by the Candidate</li>
                        <li>Proof of payment of seat acceptance fee. </li>
                        <li>Photo Identity Card.</li>
                        <li>Original Admit Card of JEE (Adv) 2016/JEE(Main) 2016 Admit Card.</li>
                        <li>Date of Birth proof: Class X marks sheet or any other similar certificate.</li>
                        <li>Class XII (or equivalent) mark sheet</li>
                        <li>Duly filled Medical Certificate</li>
                        <li>Category certificate (OBC-NCL / SC / ST) [if applicable]. </li>
                        <li> PwD certificate (only for PwD candidates).</li>
                        <li> Passport (for foreign nationals) or OCI/PIO card.</li>
                        <li>DS Certificate [if applicable]. </li>
                        <li>Registration-cum-locked choices for seat allotment.</li>
                    </ol></h4>
                    <h4 style="font-size: 11px;">Important Instructions:</h4>
                    <h4 style="font-weight: lighter;font-size: 11px;">
                    <ol> 
                        <li> Forged Documents: At the reporting center, if the documents you submit are found to be forged / fake, then the seat allotted will be withdrawn and you will be debarred from further rounds of seat allocation.</li>
                        <li>Category Certificates: If you are not able to produce a certificate in support of your category (OBC-NCL, SC, ST or PwD), then your category will be changed as published in the Business Rules. If you are not allocated a seat in the OPEN category, then your seat will be cancelled. In subsequent rounds, you will be allocated a seat in the best possible [in terms of the filled-in choices] choice of academic program that has vacant seats.</li>
                        <li>Seat Upgradation: If you accept the allocated seat with floating/sliding option, and if you are allotted a different seat in a subsequent round, then you will automatically forfeit the seat offered/accepted now.</li>
                        <li>Dual Reporting: If the seat offered in the subsequent round is in an NIT, IIIT (Triple-I-T), IIEST or OtherGFTI, then you MUST REPORT IN PERSON ONCE AGAIN; if you don't, then you will lose the freshly allocated seat also. In other words, you will not have any seat and you will not be considered for seat allocation in any of the Institutes in subsequent round(s).</li>
                        <li>Seat acceptance fee: For SC, ST and PwD Candidates Rs. 20,000/-. For all others, Rs. 45,000/-</li>
                    </ol></h4>
                    <hr>
                    <h4 style="font-weight: lighter;font-size: 11px;"><b>Note : </b>Please carry printout of Allotment Letter with yourself for further process.</h4>
                    <? }else{

                    ?><h4 style="font-weight: lighter;font-size: 11px;">Dear Candidate,<br>
                         &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Sorry, You are not eligible to take admission in any course. Better luck next time.</h4><?
                } ?>
            </div>
        </div>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>
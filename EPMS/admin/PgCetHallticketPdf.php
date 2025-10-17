<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$StuUniqId=$uniq_id=$_SESSION['uniq_id'];

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,5,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$mpdf->setFooter("||Print Date: $CurrentTime");
$StudReqId=base64_decode($_REQUEST['JSONA']);

$SqlPreAdmStudRequest="select StudReqSnNo, StudReqStuId, StudReqCent, StudReqRollNo, StudReqAdmModeId from PreAdmStudRequest where StudReqId='$StudReqId' limit 1";
$ResCtCetStuRequest=fexecute($SqlPreAdmStudRequest);
$RowCtCetStuRequest=farray_fetch($ResCtCetStuRequest);
extract($RowCtCetStuRequest);

$SqlIcr="select a.StuId, a.StuSnNo, a.StuFirstNameEng, a.StuMidNameEng, a.StuLastNameEng, a.StuMothNameEng, a.StuBirthDate, a.StuGender, b.StuProfFile, b.StuSignFile,StuPhyHand  from TabStuPersonal as a inner join  TabStuProfSign as b join TabStuReservation as r on a.StuUniqId=b.StuUniqId and a.StuId=b.StuId where a.StuUniqId='$StuUniqId' and a.StuId='$StudReqStuId' and  r.StuId=b.StuId and a.StuStat='1' and r.StuStat='1' and b.StuStat='1' limit 1";
$ResIcr=fexecute($SqlIcr);
$DataIcr=farray_fetch($ResIcr);
extract($DataIcr);
$CandidateName=strtoupper($StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng);
$Date=date_create($StuBirthDate);
$StuBirthDate=date_format($Date,"d-m-Y");
$StuGender=get_val("select CdDesc from codes where CdType='SX' and CdCode='$StuGender' limit 1","CdDesc");
$SnName=GetSnName($StudReqSnNo);

$ProfilePath="../uploads/".$StuUniqId."/".$StuProfFile ;
$SignPath="../uploads/".$StuUniqId."/".$StuSignFile ;
if(!file_exists($ProfilePath))
{
    $ProfilePath="../uploads/NoImgProf.jpg";
}

if(!file_exists($SignPath))
{
    $SignPath="../uploads/NoImgProf.jpg";
}

$SqlCtCetTimeTable="SELECT EntDate, EntStartTime, EntEndTime FROM `CtCetTimeTable` where SnNo='$StudReqSnNo' and EntId='$StudReqAdmModeId' and EntryStat='1' limit 1";
$ResCtCetTimeTable=fexecute($SqlCtCetTimeTable);
$RowCtCetTimeTable=farray_fetch($ResCtCetTimeTable);
extract($RowCtCetTimeTable);

$Date=date_create($EntDate);
$EntDate=date_format($Date,"d-m-Y");



if($StuPhyHand=='-11' or $StuPhyHand=='')
{ 
    $PhyHand ='No'; 
    $PhyHandTyp="NA"; 
}
elseif($StuPhyHand >'0')
{ 
    $PhyHand ='Yes'; 
    $PhyHandTyp=get_val("SELECT PhyHandName FROM `PhyHandMaster` where PhyHandId='$StuPhyHand' limit 1","PhyHandName"); 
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
<body>
    <br><br>
    <table border="1" width="100%" style="border-collapse: collapse;">
        <tbody>
            <tr>
                <td align="center"><img src="<?echo UNIVERSITY_LOGO;?>" height="08%" width="08%" /></td>
                <td align="center"><h3><?echo UNIVERSITY_NAME_HALLTICKET;?></h3><br><h4>Entrance Examination Admit Card</h4></td>
            </tr>
        </tbody>
    </table>
    <table border="1" width="100%" style="border-collapse: collapse;margin-top:10px;">
        <tbody>
            <tr>
                <td style="text-align:left"><b>Academic Year : </b><?php echo $SnName; ?></td>
                <td style="text-align:left"><b>Exam Name : </b><?php echo GetChildAdmModeName($StudReqAdmModeId);?></td>
            </tr>
            <tr>
                <td style="text-align:left"><b>Candidate's Name : </b><?php echo $CandidateName;?></td>
                <td style="text-align:left"><b>Mother Name : </b><?php echo $StuMothNameEng;?></td>
            </tr>
            <tr>
                <td style="text-align:left"><b>Date of Birth : </b><?php echo $StuBirthDate; ?></td>
                <td style="text-align:left"><b>Gender : </b><?php echo $StuGender;?></td>
            </tr>
            <tr>
                <td style="text-align:left"><b>Center Name : </b><?php echo GetMasterName("Colleges",$StudReqCent);?></td>
                <td style="text-align:left"><b>Roll No. : </b><?php echo $StudReqRollNo; ?></td>
            </tr>
            <tr>
                <td style="text-align:left"><b>PH Status : </b><?php echo $PhyHand;?></td>
                <td style="text-align:left"><b>PH Type : </b><?php echo $PhyHandTyp;?></td>
            </tr>
        </tbody>
    </table>
    <table border="1" width="100%" style="border-collapse: collapse;margin-top:20px;">
        <tbody>
            <tr>
                <td style="text-align:center"><b>Sr. No.</b></td>
                <td style="text-align:center"><b>Exam Date</b></td>
                <td style="text-align:center"><b>Exam Time</b></td>
                <td style="text-align:center"><b>Signature of Supervisor</b></td>
            </tr>
            <tr style="margin:50px;">
                <td style="text-align:center">1</td>
                <td style="text-align:center"><?php echo $EntDate;?></td>
                <td style="text-align:center"><?php echo $EntStartTime. " - " . $EntEndTime;?></td>
                <td style="text-align:center"></td>
            </tr>
        </tbody>
    </table>
    <table border="1" width="100%" style="border-collapse: collapse;margin-top:20px;">
        <tbody>
            <tr>
                <td style="text-align:center"><b>Candidate Profile Image</b></td>
                <td style="text-align:center"><b>Candidate Signature</b></td>
            </tr>
            <tr>
                <td align="center">
                    <img src="<?echo $ProfilePath;?>" width="125px" height="150px" />
                </td>
                <td align="center">
                    <img src="<?echo $SignPath;?>" width="125px" height="55px" />
                </td>
            </tr>
        </tbody>
    </table>
    <?php
        $ArrOfInstructions=['Write your seat number clearly in the specified space on answer books.','Use only black / blue ink or ball point pen to write answers.','Please surrender your SWITCHED OFF Cell phones at entry point into the Examination Hall. Mobile phone, pagers, Bluetooth or any other such communication devices are not allowed in the examination premises and in the adjacent area.','Students must not wear apron, full sleeves, ear rings, wearable electronic devices / watches, socks and full shoes Chappals allowed.','Any deviation amounted to misconduct attracting disciplinary action according to university examination Rule.'];
    ?>
    <table border="1" width="100%" style="border-collapse: collapse;margin-top:20px;">
        <tbody>
            <tr>
                <td width="10%" style="text-align:center"><b>Sr. No.</b></td>
                <td width="90%" style="text-align:left"><b>Instructions For Attending Entrance Examination </b></td>
            </tr>
            <?php foreach($ArrOfInstructions as $SingleInstruction){ ?>
            <tr>
                <td style="text-align:center"><? echo ++$Counters; ?></td>
                <td style="text-align:Lef"><? echo $SingleInstruction; ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>
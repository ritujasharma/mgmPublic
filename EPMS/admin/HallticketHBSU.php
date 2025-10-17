<?
// $ShowHeader='1';
// $ShowFooter='1';
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$uniq_id=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,5,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$mpdf->setFooter("||Print Date: $TimeStamp");

$ElgId=base64_decode($_REQUEST['A']);
$WrkFlwElgStud=GetWrkFlwElgStud($ElgId, "1");
foreach($WrkFlwElgStud as $Index => $Value)
{
    $SnNo=$Value['SnNo'];
    $ExmId=$Value['ExmId'];
    $EmId=$Value['EmId'];
    $CgId=$Value['CgId'];
    $RgNo=$Value['RgNo'];
    $Extra1=$Value['Extra1'];
}
//$SnSrNo=GetSnSrNo($SnNo);
$SnName=GetSnName($SnNo);
//$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$CfCoId=GetCfCoId($EmId);
$CoName=GetMasterName("Courses",$CfCoId);
$CfBrId=GetCfBrId($EmId);
$BrName=GetMasterName("branch",$CfBrId);
$ShId=GetShId($SnNo,$ExmId,$EmId);
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");

//Fetch Student Data From 'icrregnforms' Table...
$SqlIcr="select Name, Father, Mother, FullName, CfLastName, Sex, uniq_id, ProfImg, SignImg from icrregnforms where RgNo='$RgNo' limit 1";
$ResIcr=fexecute($SqlIcr);
$DataIcr=farray_fetch($ResIcr);
extract($DataIcr);
$CandidateName=$Name." ".$Father." ".$CfLastName;
if(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
{
    $CandidateName=$FullName;
}
$Gender=get_val("select CdDesc from codes where CdType='SX' and CdCode='$Sex' limit 1","CdDesc");

//Fetch Student Data From 'ExamForms' Table...
//$SqlExamForms="select EfRollNo, EfCent from ExamForms where SnNo='$SnNo' and ExmId='$ExmId' and EfShId='$ShId' and EfEmId='$EmId' and EfCgId='$CgId' and EfRgId='$RgNo' limit 1";
$SqlExamForms="select a.EfRollNo, a.EfCent, a.EfAprEsId, b.Extra1, b.FormStat, b.ElgId from ExamForms as a inner join CtStuWrkFlwElgMaster as b where a.EfShId='$ShId' and a.ExmId=b.ExmId and a.EfEmId=b.EmId and a.EfRgId='$RgNo' and a.EfRgId=b.RgNo and b.WrkFlwId='5' and a.ExmId='$ExmId' and ElgStat=1 limit 1"; 
$ResExamForms=fexecute($SqlExamForms);
$DataExamForms=farray_fetch($ResExamForms);
extract($DataExamForms);
$SeatNo=$EfRollNo;
$ArrAprEsId=explode("|",$Extra1);
$Extra1=$ArrAprEsId=array_filter($ArrAprEsId);
$CenterCgName=get_val("select CgName from Colleges where CgId='$EfCent' limit 1","CgName");

if($FormStat=='0')
{
    $SqlUpdFormStat="update CtStuWrkFlwElgMaster set FormStat='1' where ElgId='$ElgId' and ElgStat=1 limit 1";
    $ResUpdFormStat=fexecute($SqlUpdFormStat);
}

$ProfilePath="../uploads/".$uniq_id."/".$ProfImg;
$SignPath="../uploads/".$uniq_id."/".$SignImg;
if(!file_exists($ProfilePath))
{
    $ProfilePath="../uploads/NoImgProf.jpg";
}

if(!file_exists($SignPath))
{
    $SignPath="../uploads/NoImgProf.jpg";
}

//Fetch Exam TimeTable From 'CtExmTimeMaster' Table...
$SqlCtExmTimeMaster="select * from CtExmTimeMaster where SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EmId' and EsId in ( '" . implode($Extra1, "', '") . "' )";
$ResCtExmTimeMaster=fexecute($SqlCtExmTimeMaster);
unset($ArrEsIdTT);
unset($ArrChildEsIdTT);
unset($ArrExmDate);
unset($ArrExmFrmTime);
unset($ArrExmToTime);
while($DataCtExmTimeMaster=farray_fetch($ResCtExmTimeMaster))
{
    unset($ArrChildEsId);
    extract($DataCtExmTimeMaster);
    $ArrChildEsId=explode("|",$ChildEsId);
    $ArrChildEsId=array_filter($ArrChildEsId);
    $EndEsId=end($ArrChildEsId);
    $ArrEsIdTT[]=$EsId;
    $ArrEsIdNameTT[]=get_val("select EsName from ExamSub where EsId='$EsId' limit 1","EsName");
    $ArrChildEsIdTT[]=$EndEsId;
    $ChildEsIdNameTT="- ".get_val("select EsName from ExamSub where EsId='$EndEsId' limit 1","EsName");
    if($ChildEsIdNameTT=="- Not Applicable")
    {
        $ChildEsIdNameTT="";
    }
    $ArrChildEsIdNameTT[]=$ChildEsIdNameTT;
    $ArrExmDate[]=$ExmDate;
    $ArrExmFrmTime[]=$ExmFrmTime;
    $ArrExmToTime[]=$ExmToTime;
}
 $SizeOfRowSpan=0;
    foreach($ArrEsIdTT as $Key => $EsId)
    {
        if(in_array($EsId,$ArrAprEsId))
        {
            $SizeOfRowSpan++;
        }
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
    <table width="100%">
        
    </table>
    <br><br>
    <table border="1" width="100%" style="border-collapse: collapse;">
        <tbody>
            <tr>
                <td align="center"><img src="<?echo UNIVERSITY_LOGO;?>" height="08%" width="08%" /></td>
                <td align="center" colspan="4"><h3><?echo UNIVERSITY_NAME_HALLTICKET;?></h3><br><h4>Examination Hall Ticket</h4></td>
            </tr>
            <tr>
                <td width="20%" style="padding-top:10px;padding-bottom:10px;"><b>Academic Year</b></td>
                <td width="20%" style="padding-top:10px;padding-bottom:10px;"><b>Name Of Examination</b></td>
                <td width="20%" style="padding-top:10px;padding-bottom:10px;"><b>Course</b></td>
                <td width="20%" style="padding-top:10px;padding-bottom:10px;"><b>Branch</b></td>
                <td width="20%" style="padding-top:10px;padding-bottom:10px;"><b>Exam</b></td>
            </tr>
            <tr>
                <td width="20%" style="padding-top:10px;padding-bottom:10px;"><?echo $SnName;?></td>
                <td width="20%" style="padding-top:10px;padding-bottom:10px;"><?echo $ExmName;?></td>
                <td width="20%" style="padding-top:10px;padding-bottom:10px;"><?echo $CoName;?></td>
				<td width="20%" style="padding-top:10px;padding-bottom:10px;"><?echo $BrName;?></td>
				<td width="20%" style="padding-top:10px;padding-bottom:10px;"><?echo $EmName;?></td>
            </tr>
            <tr>
                <td style="padding-top:10px;padding-bottom:10px;"><b>Center Name :</b></td>
                <td colspan="4"><?echo $CgName;?></td>
            </tr>
            <!--<tr>
                <td style="padding-top:10px;padding-bottom:10px;"><b>Exam Center :</b></td>
                <td colspan="4"><?//echo $CenterCgName;?></td>
            </tr>-->
            <tr>
                <td colspan="2" style="padding-top:10px;padding-bottom:10px;"><b>Candidate's Name</b></td>
                <td style="padding-top:10px;padding-bottom:10px;" align="center"><b>PR No.</b></td>
                <td style="padding-top:10px;padding-bottom:10px;" align="center"><b>Roll No.</b></td>
                <td style="padding-top:10px;padding-bottom:10px;" align="center"><b>Gender</b></td>
            </tr>
            <tr>
                <td colspan="2" style="padding-top:10px;padding-bottom:10px;"><?echo $CandidateName;?></td>
                <td style="padding-top:10px;padding-bottom:10px;" align="center"><?echo $RgNo;?></td>
                <td style="padding-top:10px;padding-bottom:10px;" align="center"><?echo $SeatNo;?></td>
                <td style="padding-top:10px;padding-bottom:10px;" align="center"><?echo $Gender;?></td>
            </tr>
            <tr>
				<td style="padding-top:10px;padding-bottom:10px;" colspan="2"><b>Subject Name</b></td>
				<td style="padding-top:10px;padding-bottom:10px;" align="center"><b>Exam Date & Time</b></td>
				<td style="padding-top:10px;padding-bottom:10px;" align="center"><b>Supervisor Sign</b></td>
				<td rowspan="<?echo $SizeOfRowSpan+1;?>" style="vertical-align:top;">
					<img src="<?echo $ProfilePath;?>" width="125px" height="150px" />
				</td>
			</tr>
         <?
				foreach($ArrEsIdTT as $Key => $EsId)
                {
                    if(in_array($EsId,$ArrAprEsId))
                    {
                    ?>
                        <tr>
                            <td style="padding-top:10px;padding-bottom:10px;" colspan="2"><?echo $ArrEsIdNameTT[$Key]." ".$ArrChildEsIdNameTT[$Key];?></td>
                            <td nowrap style="padding-top:10px;padding-bottom:10px;" align="center"><?echo date("d-m-Y", strtotime($ArrExmDate[$Key]))." <br> ".$ArrExmFrmTime[$Key]." To ".$ArrExmToTime[$Key];?></td>
                            <td style="padding-top:10px;padding-bottom:10px;" align="center"></td>
                        </tr>
                    <?
                    }
                } 
         ?>
            <tr>
                <td align="center" colspan="2" style="padding-top:10px;padding-bottom:10px;"><b>Signature Of Principal / Director :</b></td>
                <td>
                    <!--<img src="<?//echo $ProfilePath;?>" width="125px" height="55px" />-->
                </td>
                <td align="center"><b>Candidate's Signature :</b></td>
                <td>
                    <img src="<?echo $SignPath;?>" width="125px" height="55px" />
                </td>
            </tr>
            <tr>
                <td rowspan="2" colspan="3" style="padding-top:10px;padding-bottom:10px;">
                    <b style="color:red;">Note : </b>Candidate must preserve and produce this card at each session of the <br> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; examination, without which admission to the examination may be disallowed.
                </td>
                <td align="center" style="padding-top:10px;padding-bottom:10px;">
                    <b>Supervisior's Signature :</b>
                </td>
                <td style="padding-top:10px;padding-bottom:10px;">
                    
                </td>
            </tr>
            <tr>
                <td align="center" style="padding-top:10px;padding-bottom:10px;">
                    <b>Print Date :</b>
                </td>
                <td style="padding-top:10px;padding-bottom:10px;">
                    <?echo $TimeStamp;?>
                </td>
            </tr>
        </tbody>
    </table>
    <br><br>
    <div>
        <h4 style="text-align: center; color:red;"><u>INSTRUCTIONS</u></h4>
        <ol>
            <li>Write your seat number clearly in the specified space on answer books.</li>
            <li>Use only black / blue ink or ball point pen to write answers.</li>
            <li>Please surrender your SWITCHED OFF Cell phones at entry point into the Examination Hall. Mobile phone, pagers, Bluetooth or any other such communication devices are not allowed in the examination premises and in the adjacent area.</li>
            <li>Students must not wear apron, full sleeves, ear rings, wearable electronic devices / watches, socks and full shoes Chappals allowed.</li>
            <li>Any deviation amounted to misconduct attracting disciplinary action according to university examination Rule.</li>
        </ol>
    </div>
</body>
</html>
<?

$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>
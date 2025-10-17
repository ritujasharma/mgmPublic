<?
ob_start();
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$uniq_id=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,5,10,10,5);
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
$SqlIcr="select Name, FullName, Sex, uniq_id, ProfImg, SignImg from icrregnforms where RgNo='$RgNo' limit 1";
$ResIcr=fexecute($SqlIcr);
$DataIcr=farray_fetch($ResIcr);
extract($DataIcr);
$CandidateName=$Name;
if(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
{
    $CandidateName=$FullName;
}

$Gender=get_val("select CdDesc from codes where CdType='SX' and CdCode='$Sex' limit 1","CdDesc");

//Fetch Student Data From 'ExamForms' Table...
$SqlExamForms="select a.EfRollNo, a.EfCent, a.EfAprEsId, b.Extra1, b.FormStat, b.ElgId from ExamForms as a inner join CtStuWrkFlwElgMaster as b where a.EfShId='$ShId' and a.ExmId=b.ExmId and a.EfEmId=b.EmId and a.EfRgId='$RgNo' and a.EfRgId=b.RgNo and b.WrkFlwId='5' and b.ElgStat=1 and  a.ExmId='$ExmId' limit 1";
$ResExamForms=fexecute($SqlExamForms);
$DataExamForms=farray_fetch($ResExamForms);
extract($DataExamForms);
$SeatNo=$EfRollNo;
$ArrAprEsId=explode("|",$Extra1);
$Extra1=$ArrAprEsId=array_filter($ArrAprEsId);
$CenterCgName=get_val("select CgName from Colleges where CgId='$EfCent' limit 1","CgName");

if($FormStat=='0')
{
    $SqlUpdFormStat="update CtStuWrkFlwElgMaster set FormStat='1' where ElgId='$ElgId' limit 1";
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
$GetCount=get_val("SELECT count(id) as cnt FROM `CtTimeMaster`","cnt");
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
    li{
        font-size: 11px;
    }
</style>
</head>
<body>
    <table border="1" width="100%" style="border-collapse: collapse;">
        <tbody>
            <tr>
                <td align="center"><img src="<?echo UNIVERSITY_LOGO;?>" height="08%" width="08%" /></td>
                <td align="center" colspan="4"><h3><?echo UNIVERSITY_NAME_HALLTICKET;?></h3></td>
            </tr>
            <tr>
               <td align="center" colspan="5" style="text-transform: uppercase;">HALL TICKET FOR A CANDIDATE APPEARING AT THE <?echo $ExmName?></td>
            </tr>
            <tr>
                <td>Name of Candidate</td>
                <td colspan="3"><?echo $CandidateName;?></td>
                <td>PRN: <?echo $RgNo;?></td>
            </tr>
            <tr>
                <td>Student College</td>
                <td colspan="4"><?echo $CgName; ?></td>
            </tr>
            <tr>
                <td>Exam Center</td>
                <td colspan="4"><?echo $CenterCgName;?></td>
            </tr>
        </tbody>
    </table>
    <div>
        <table border="1" width="100%" style="border-collapse: collapse;">
        <tbody>
            <tr>
                <td align="center"  colspan="3"><h3><?echo $EmName;?></h3><br><h3>The above candidate is allowed to appear for exam on following subjects and dates:-</h3></td>
                <td rowspan="1" ><h2>Seat No</h2></td>
                <td rowspan="1"> <h2><?echo $SeatNo;?></h2></td>
            </tr>
            <tr>
                <td><b>Subject Name </b></td>
                <td align="center"><b>Date Exam</b></td>
                <td align="center"><b>Exam Time</b></td>
                <td colspan="2" rowspan="<?echo $GetCount+1;?>" align="center"><h3>Barcode </h3><br>Paste here a recent <br>photograph duly<br>attested by<br>Dean/Principal of the<br>college.</td>
            </tr>
            <?
            $query="select * from ". TABLE_TIME_TABLE ." where ExmId='$ExmId' and EmId='$EmId' and Verified='FS' and delete_stat!='delete' order by Sr_No";
            $result = fexecute($query);
            $m_count=0;
            while($rows=farray_fetch($result)) 
            {
                extract($rows);
                $sub_code=get_val("select EsCode from ". TABLE_EXAMSUB ." where EsId='$EsId'","EsCode");
                $sub_name=get_val("select EsName from ". TABLE_EXAMSUB ." where EsId='$EsId'","EsName");
                $paper_name=get_val("select EsName from ". TABLE_EXAMSUB ." where EsId='$Paper'","EsName");
                $paper_code=get_val("select EsThPr from ". TABLE_EXAMSUB ." where EsId='$Paper'","EsThPr");
                if ($paper_name=='Not Applicable' or $paper_name=='NA' or $paper_name=='') 
                {
                $paper_name="";
                }
                else{$paper_name='-'.$paper_name;}
                if ($paper_code=='Not Applicable' or $paper_code=='NA' or $paper_code=='') 
                {
                $paper_code="";
                }else{$paper_code='-'.$paper_code;}

                $GetDate=get_val("select date_of_exam from ". TABLE_DATE_MASTER ." where sr_no='$Date_sr_no' and SnNo='$SnNo' and ExmId='$ExmId'","date_of_exam");
                $ExamDate=date("d-m-Y", strtotime($GetDate));

                $Stime=get_val("select Stime from ". TABLE_TIME_MASTER ." where SrNo='$Time_sr_no' and SnNo='$SnNo' and ExmId='$ExmId'","Stime"); 
                $Etime=get_val("select Etime from ". TABLE_TIME_MASTER ." where SrNo='$Time_sr_no' and SnNo='$SnNo' and ExmId='$ExmId'","Etime");

                ?>
            <tr>
                <td><?echo /*  $sub_code." : ". */ $sub_name.$paper_name; ?></td>
                <td align="center"><?echo  $ExamDate; ?></td>
                <td align="center"><?echo $Stime ."-". $Etime; ?></td>
            </tr>
                <?
            }
            ?>
            <tr>
                <td style="padding:60px" colspan="3"></td>
                <td colspan="2">
                    <br><br><hr>
                    Signature of Candidate
                    <hr><br><br>
                    Controller of Examinations
                </td>
            </tr>
        </tbody>
        </table>
    </div>
    <h5 style="text-align:center">SPECIAL INSTRUCTIONS TO CANDIDATE</h5>
    <ol>
        <li>Candidate will not be allowed in examination hall without this Hall Ticket.</li>
        <li>Practical Examination Centre shall be as notified by the University .</li>
        <li>If there is any change of candidate name, subject(s), etc.; he/she will contact University through College Authority before commencement of the examination.</li>
        <li>Issuance of Hall Ticket to the candidate cannot be the right for appearance to University Examinations.</li>
        <li>Candidates are requested to be present at their respective places of examination 30 minutes before the time of each paper.</li>
        <li>No supplement shall be provided to any candidate in any case.</li>
        <li>DO NOT write Seat Number at any place in the answer-book except where space is provided for candidate’s Seat Number.</li>
        <li>DO NOT REVEAL YOUR IDENTITY IN ANY FORM IN THE ANSWERS WRITTEN BY YOU OR ANY OTHER PART OF THE ANSWER BOOK. Writing number or name or putting signature shall be construed as identity revelation matter. Use of religious invocations or any writing that is not relevant to the answers, outside or inside of the body of the answers, will be treated as attempt to reveal identity.</li>
        <li>Candidate shall Check/Enter the cover page of the answer-book, Seat Number,Name of Examination, Date, Subject of the question-papers,Number of the paper and/or the section and the language of the answer (when it is other than English). Do not write your answers in any other color ink except blue or black.</li>
        <li>Each section shall be answered in specific answer-books provided for,failing which answers written in wrong section will not be assessed.</li>
        <li>(a) Candidates are forbidden to (i) bring any books, notes, mobile phones, any electronic gadgets or scribbling papers into the examination hall,(ii) speak or communicate in any manner to any other candidate, while examination is in progress and (iii) carry with them any answer-book, written in or blank, while leaving the examination hall.<br>
        (b) Candidates are requested to go through the provision of the Maharashtra Act, No. XXXI of 1982 i.e. an Act to provide for preventing malpractices at University, Board and Other specified examinations, published in the Maharashtra Government Gazette, dated 14th October, 1982. Every offence under this Act is cognizable and non-bailable offence.</li> 
       <li>Candidates should write their answers in a legible writing. No marks will be allotted to answer which cannot be assessed by the examinersowing to illegible handwriting.</li>
       <li>If candidates want anything, they should approach the Junior Supervisor without leaving seat & without disturbing other candidates.</li>
       <li>For MBBS/Nursing Courses only: 35% / (33% / 50%) Eligibility Criteria in concerned subject 'Internal Assessment'/ College level subject head is mandatory for appearing in University Examination of that subject / University Examination.</li>
       <li>Attendance of 75% in Theory and 80% in Practical, unless otherwise specified, is eligibility criteria for appearing in University Examination of that subject.</li>
       <li>Performance of candidate,who fails to fulfil above criteria shall stand cancelled inspite of his appearance in the University Examination.</li>
    </ol>
   
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>
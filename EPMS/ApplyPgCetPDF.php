<?
ob_start();
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$date=date("d-m-y h:i:s A");
include('MPDF/mpdf.php');

require_once("shared/config.php");
require_once("shared/table_config.php");
include('shared/pdf_header.php');

$mpdf=new mPDF('win-1252','A4-L','','',15,1,10,15,5,6);
$mpdf->SetDisplayMode('fullpage');
$footer = '';

$header='';

$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
?>
<!DOCTYPE html>
<html>
<head>
    <title></title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <style type="text/css">

    .instructiondiv li{list-style: decimal; font-size: 15px;font-weight: 800;}
    table td {
       text-align: center;
       padding: 15px; 
    }

    .table {
       width: 95% !important; 
    }

    </style>
</head>
<body style="width: 100%;">
    <div class="instructiondiv">
        <table class="table" border="1">
            <tr>
                <td>
                    <center><img src="<? echo UNIVERSITY_LOGO_FRONT;?>" height="75" width="80" class="img img-responsive"></center>
                </td>
                <td align="left" colspan="0">
                    <div style="padding-bottom:05px !important;font-size:18x;"><? echo UNIVERSITY_NAME; ?></div>
                </td>
            </tr>
        </table>
        <br>
        <h3 style="text-align: center;"><b>Instructions For Filing Up Online Application Form</b></h3><br>
                    <ul>
                        <li>Before filling up the form Candidates are requested to read the Prospectus thoroughly provided in "Prospectus PET 2018" link.</li>
                        <li>Candidates are requested to ensure that they fulfill the eligibility criteria before filling up the form.</li>
                        <li>ELIGIBILITY:
                            <ol>
                                <li style="list-style: lower-alpha;">Any PG Student with 55% marks (open candidate) and 50% marks or equivalent grades for the candidates belonging to SC/ST/PH & OBC/DT(A)/NT(B)/NT(C)/NT(D)/SBC categories with valid Non-Creamy Layer wherever required to appear for PET.</li>
                            </ol>
                        </li>
                        <li>REGISTRATION (Including entrance test) FEES: </li>
                        <ul>
                            <li>All the candidates including those who are requesting for exemption from PET need to pay processing cum examination fee of </li>
                            <li>Rs. 1200  (SC/ST category)</li>
                            <li>Rs. 1500 (All other categories)</li>
                        </ul>
                        <li>MODE OF PAYMENT:</li>
                        <ul>
                            <h4 style="color: red;"><b>Online Payment through RTGS/NEFT</b></h4>
                            <li>Name of the A/c holder- Finance & Account Officer, S.R.T.M. University, Nanded.</li>
                            <li>Name of the Bank: IDBI Bank, Nanded</b></li>
                            <li>IFSC Code: IBKL0000500</li>
                            <li>A/C Number 0500104000152044</li>
                            <h4>OR</h4>
                            <li>By paying Cash at the Cash counter of the S.R.T.M. University, Nanded. (During working hours / days)</li>
                            <li>By paying Cash at the Cash counter of the Sub-centre, Latur of S.R.T.M. University (During working hours / days)</li>
                        </ul><br>
                        <li>The Candidate applying for PET-2018 (Examination) has to submit the form online only and no need to send the hard copy.</li>
                        <li>Candidates applying for PET-2018 (Exemption)(Submission: online and hard copy)</li>
                        <ol>
                            <li style="list-style: lower-alpha;">Fill up all the entries correctly in the registration form available at the University website (http://www.srtmun.ac.in), including your recent passport size photograph, specimen signature and proof of your payment of fees (scanned copy of NEFT/Cash receipt) and upload the completed form on or before September 20th, 2018.</li>
                            <li style="list-style: lower-alpha;">Only the candidate who have applied for exemption take the printout of the online submitted form attach the necessary documents supporting your claim of exemption and send the hard copy to the following address within one week after submitting the online form.</li>
                            <li style="list-style: lower-alpha;">Mention top of the envelop.</li>
                            <ul>
                                <li>To, <br>
                                    &nbsp;&nbsp;&nbsp; Deputy Registrar, P.G. Section <br>
                                    &nbsp;&nbsp;&nbsp; Swami Ramanand Teerth Marathwada University<br>
                                    &nbsp;&nbsp;&nbsp; Vishnupuri, Nanded - 431 606 <br>
                                    &nbsp;&nbsp;&nbsp; Maharashtra, India<br>
                                </li>
                                <li>Valid Email id [Very important]- All future communications will be made by email.</li>
                                <li>Marks obtained in PG examinations (if applicable) .Refer to the prospectus & pre-decide on the zone & exam centre name. You have to submit these informations during submission.</li>
                                <li>Scan copy of your stamp size photograph.</li>
                                <li>Scanned copy of your signature.</li>
                                <li>Scanned copy of your payment receipt.</li>
                                <li>Upload formats (JPEG/ PNG/ GIF) and file size should be below 500 KB per picture.</li>
                                <ul>
                                    <li>Sample Receipt / RTGS/NEFT slip</li>
                                    <img src="images/instruction/img1.jpg"><br><br>
                                    <li>Sample passport size photograph</li>
                                    <img src="images/instruction/img2.jpg"><br><br>
                                    <li>Sample signature</li>
                                    <img src="images/instruction/img3.jpg"><br><br>
                                </ul>
                            </ul>
                        </ol>
                        <li>Admission to the test will be purely provisional without verification of education qualification and other information furnished in the form submitted online.</li>
                        <li>As far as possible candidates will be allotted to a centre of his/her choice. However, S.R.T.M. University reserves the right to allot the candidates to any centre other than the one he/she has opted for.</li>
                        <li>Selected candidates will have to produce original marks sheets, category proof etc at the time of admission.</li>
                        <li>Detection of any information wrongly provided at any time during the process may lead to cancellation of admission.</li>
                    </ul>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
//$mpdf->Output(); 
$mpdf->Output('instruction.pdf', 'D');
exit;
?>
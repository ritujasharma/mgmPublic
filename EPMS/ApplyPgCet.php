<?php
require_once ("shared/config.php");
require_once ("shared/ParamConfig.php");
require_once ("shared/header_index.php");
$AM=$_REQUEST['AM'];
?>
<html>
<hr style="margin-top:0px; margin-bottom:20px; border:0; border-top:10px solid #b71515;">
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style type="text/css">
    p{
        font-size: 13px;
    }
    li{
        font-size: 13px;
    }
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }

    .instructiondiv li{list-style: none; font-size: 15px;list-style: decimal;}

    .instructiondiv{max-height: 360px;overflow-y: scroll;}

	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script type="text/javascript">
	function EnableDisable()
    {
		if($("#AcceptChkBox").prop("checked") == true)
        {
            $("#BtnProceed").prop("disabled",false);
        }
        else
        {
            $("#BtnProceed").prop("disabled",true);
        }
	}
</script>
</head>
<body>

<div class="container-fluid" style="width: 95%;">

<form method="post" name="ApplyPgCet" id="ApplyPgCet" autocomplete="off" class="form-group">
    <div style="margin-top:50px;">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-6" style="margin-bottom:0px;">
                        <h4><b>Instructions For Filing Up Online Application Form</b></h4>
                    </div>
                    <div class="col-md-6">
                       <!--  <input class="btn btn-primary" type="button" name="Entpdf" id="Entpdf" onclick='ToPdf();' value="Download PDF" style="margin-top:3px; float: right;" /> -->
                       <?php if(PARAM_CONFIG_MODE=='SRTMU' && $_GET['AM'] == 'Nw=='){ ?>
                       <a href="ApplyPgCetPDF.php" style="margin-top:3px; float: right;" class="btn btn-primary" target="_blank">Download PDF</a>
                       <?php } ?>
                    </div>
                </div>
            </div>
        
			<div class="panel-body" style="background-color:#eeeeee;">
                <?php if(PARAM_CONFIG_MODE=='SRTMU' && $_GET['AM'] == 'Nw=='){ ?>
                <div class="instructiondiv">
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
                </div>
                <?php }elseif(PARAM_CONFIG_MODE=='HBSU' && $_GET['AM'] == 'Mg=='){ ?>
                	<b>I am a New Admission seeker in this University / ह्या विद्यापीठात मी पहिल्यांदाच प्रवेश घेत आहे. </b> 
					<b>Candidate/Student Agreement (उमेदवार/विद्यार्थी करारनामा).</b>
                <ol>
                	<li> Please ensure that you have following information, required for application, ready in your hand before you proceed.</li>
                	<li>I have soft copy of my passport size colour photograph (scanned with min.72 to max.150 dpi).</li>
                	<li>I have my own valid email ID.</li>
                	<li>I have Proof of Date of Birth (D.O.B.) (Aadhaar Card, PAN card, School Leaving, Driving License)</li>
                	<li>I have Caste Certificate / Caste validity certificate / Non Creamy Layer for Backward Class.</li>
                	<li>I have mark-sheet/passing certificate for qualifying exam.</li>
                	<li>I have Gazette Notification (if name on documents are different than the name in which you want to apply)</li>
                	<li>I confirm that I am in valid possession of above mentioned documents and I have read the prospects of academic program and I have satisfied myself that I am eligible for the said program.</li>
                	<li>I am submitting all the above which may include other personally identifiable information, voluntarily.</li>
                	<li>I am fully aware that Colleges, University, Government, their associated agencies (IUMS) and their employees will use this information for Academic, Administrative, Research, Internal Quality Audits and Legal purposes and I am authorizing them for the same.</li>
                	<li>I have no objection if details and updates about various career options or job opportunities are sent to my mobile number or email ID.</li>
                	<li>I authorize University to send text messages to my cell phone from time to time to convey academic and administrative information.</li>
                	<li>I have read the prospectus and rules about admission, thus clicking the below ‘I Agree’ checkbox.</li>
                	<li>विद्यापीठाच्या अटी व शर्ती मंजूर करण्याकरिता <b> “Proceed” </b> बटनवर क्लिक करा.</li>
                    <li>In-house admissions are subject to rule laid down by the university and college.</li>
                    <li>University/College reserve its rights to change/allot subject to students as per rules.</li>
    			</ol>
                <?php }elseif(PARAM_CONFIG_MODE=='PAHSU' && $_GET['AM'] == 'MA=='){ ?>
                    <h3>I am a New Admission seeker in this University / ह्या विद्यापीठात मी पहिल्यांदाच प्रवेश घेत आहे.  Candidate/Student Agreement (उमेदवार/विद्यार्थी करारनामा)</h3>
                    <p>Please ensure that you have following information, required for application, ready in your hand before you proceed.</p>
                    <ol>
                        <li>I have soft copy of my passport size colour photograph (scanned with min.72 to max.150 dpi).</li>
                        <li>I have Proof of Date of Birth (D.O.B.) (Aadhaar Card, PAN card, School Leaving, Driving License)</li>
                        <li>I have Caste Certificate / Caste validity certificate / Non Creamy Layer for Backward Class.</li>
                        <li>I have mark-sheet/passing certificate for qualifying exam.
                        I have Gazette Notification (if name on documents are different than the name in which you want to apply)</li>
                        <li>I confirm that I am in valid possession of above mentioned documents and I have read the prospects of academic program and I have satisfied myself that I am eligible for the said program.</li>
                        <li>I am submitting all the above which may include other personally identifiable information, voluntarily. I am fully aware that Colleges, University, Government, their associated agencies (IUMS) and their employees will use this information for Academic, Administrative, Research, Internal Quality Audits and Legal purposes and I am authorizing them for the same.</li>
                        <li>I have no objection if details and updates about various career options or job opportunities are sent to my mobile number or email ID.</li>
                        <li>I authorize University to send text messages to my cell phone from time to time to convey academic and administrative information.</li>
                        <li>I have read the prospectus and rules about admission, thus clicking the below ‘Agree’ button.</li>
                        <li>विद्यापीठाच्या अटीवशर्ती मंजूरकरण्याकरिता “Proceed” बटनवर क्लिक करा.</li>
                    </ol>
                <?}if(PARAM_CONFIG_MODE=="BATU"){?>
                    <ol style="list-style: decimal;margin: 0px 25px;">
                        <li style="padding: 5px;">Candidates has to read all information before filling registration form,  after reading all information click  "I hereby confirm" check box and click to proceed button.</li>
                        <li style="padding: 5px;">Candidates has to enter correct Email id and Mobile number, once enter Email Id and Mobile number cannot be change and its validate by sending OTP.</li>
                        <li style="padding: 5px;">Candidate will get Username & Password through SMS and Email Id. </li>
                        <li style="padding: 5px;">Candidates has to enter correct information ask in registration form and upload proper document.</li>
                        <li style="padding: 5px;">Admission taken for first year candidate has to choose 
                            <ul style="list-style: lower-roman;">
                                <li>For First Year - S.S.C / H.S.C / CET</li>
                                <li>For Second Year - S.S.C / H.S.C / Diploma</li>
                            </ul>
                        </li>
                        <li style="padding: 5px;">After filling all data & upload required document, candidate has To click on "I hereby confirm" check box and click on Submit Profile button.</li>
                        <li style="padding: 5px;">Candidate will goes to applied college which enter in registration Form. College will check all information enter in form, they Approve, Reject candidate form.</li>
                        <li style="padding: 5px;">Approve candidates again login and pay " UNIVERSITY FEE ", University campus college has to College and University both.</li>
                    </ol>
                    <p style="padding: 5px;color: red;"><a href="Notification/Batu_WorkFlow.pdf" target="_BLANK">Admission Workflow</a></p>
                    <p style="padding: 5px;color: red;">
                        Note : - University fee paid student will get PRN number and
                        Consider for further process.
                    </p>
                <?}elseif(PARAM_CONFIG_MODE=="SSUHS"){?>
                    <p style="padding: 5px;color: red;"><a href="Notification/student_direct_admission.pdf" target="_BLANK">Student Guide </a></p>
                    <p style="padding: 5px;color: red;">
                    Technical Helpline Number (Only Working Days) Working Hours (10.00 AM to 5.00 PM)<br>
                    Contact No.:- 9742488193
                    </p>
                <?}else {?>
				<table id="myTable" class="table table-hover abc">
				<thead>
					<tr>
						<th style="text-align:center; width:10%;">No.</th>
						<th style="text-align:left; width:90%;">Instruction</th>
					</tr>
				</thead>
				<tbody>
				<? for($I=0; $I<10; $I++){?>
					<tr>
						<td style="text-align:center"><? echo ++$Counter; ?></td>
						<td style="text-align:left"><? echo "Instruction ".$Counter;?></td>
					</tr>
				<? } ?>
				</tbody>
				</table>
                <?php } ?>
			</div>
		</div>
        <div class="col-md-12">
        <p class="instru1"><Input type="checkbox" name="AcceptChkBox" id="AcceptChkBox" value="1" onclick="EnableDisable();"><u>&nbsp;&nbsp;I hereby confirm that i have read all instructions carefully.(Please tick the checkbox if you want to proceed)</u></p>
        </div>
        <div class="col-md-1 col-md-offset-5">
            <input style="margin-top:22px; width:100%;" type="button" name="BtnProceed" id="BtnProceed" value="Proceed" class="btn btn-primary btn-sm" onclick="location.href='PgCetRegistration.php?AM=<? echo $AM; ?>';" disabled />
        </div>
		<div class="col-md-1">
			<button style="margin-top:22px; width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('stud_login.php');">Back</button>
		</div>
    </div>
</form>
</div>
<?php require_once("./shared/footer.php"); ?>
</html>
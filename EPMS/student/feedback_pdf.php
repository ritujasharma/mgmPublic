<?
require_once("../shared/shared_files.php");
include('../MPDF/mpdf.php');
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$mpdf=new mPDF('win-1252','A4','','',10,10,55,25,5,5);
// $mpdf->useActiveForms = true;
$mpdf->SetDisplayMode('fullpage');
$mpdf->text_input_as_HTML = true;
$FormNo=$sid=$_SESSION['FormNo'];
$m_uniq_id=$uniq_id=$_SESSION['uniq_id'];

$is_call_api = 1;
if($_GET['UniqId'])
{
	$m_uniq_id=$_GET['UniqId'];
	$FormNo=$_GET['FormNo'];
}
if($sid){
	$condition="FormNo='$sid'";
}
elseif($m_mode=='view'){
	$condition="FormNo='$FormNo'";
}

$query="select * from " . TABLE_ICRREGN . " where $condition";
$result=fexecute($query);
$fetch = farray_fetch($result);
$SignImg=$fetch['SignImg'];
$stu_fname = $fetch['Name'];
$stu_mname = $fetch['Father'];
$stu_lname = $fetch['CfLastName'];
$stu_mothname = $fetch['Mother'];
$uniq_id = $fetch['uniq_id'];
$CfFcId =  $fetch['CfFcId'];
$CgCode = $fetch['CgCode'];
$FormNo = $fetch['FormNo'];

$FacName=GetMasterName("Faculty", $CfFcId);
$currentDate = date('Y-m-d');

// $sql_code = "select CdCode,CdDesc,CdId from codes where CdType = 'fdbk'";
$sql_code = "SELECT CdCode, CdDesc, CdId, CdType FROM codes WHERE CdType IN ('fdbk', 'q13')";
$result_code = fexecute($sql_code);

// Initialize arrays for the different CdType values
$fdbk_code = [];
$q13_code = [];

while ($code_data = farray_fetch($result_code)) {
    if ($code_data['CdType'] === 'fdbk') {
        $fdbk_code[] = $code_data;
    } elseif ($code_data['CdType'] === 'q13') {
        $q13_code[] = $code_data;
    }
}

$Text = urldecode($_REQUEST['cluster']);
$Mixed = json_decode($Text);

//fetch all data of student_feedback table 
$stdnt_fdbk_sql = "select * from student_feedback where UniqId ='$uniq_id' and EmId= '$Mixed->EfEmId'";
$stdnt_fdbk_rslt = fexecute($stdnt_fdbk_sql);
while($stdnt_fdbk_data = farray_fetch($stdnt_fdbk_rslt)){
    $stdnt_fdbk_data_arr = $stdnt_fdbk_data;
}
// print_r($stdnt_fdbk_data_arr['q13']); die;

$theoryQuestions = [
    "The University theory examination time table and its timely display on notice board of college, website and concerned department notice board.",
    "The seating arrangement for theory examination.",
    "The briefing of examination rules and necessary instructions to students before commencement of examination by the Invigilators.",
    "The announcement regarding prohibition of mobile phone or any other electronic gadget, note books etc.",
    "The invigilators appointed during the examination and their ability to address problems/observations raised by students.",
    "The physical verification done by Junior supervisor/ Invigilator to check seating plan.",
    "Random visits by Internal Vigilance Squad (IVS).",
    "Clarity and Understanding of questions in question paper given to you.",
    "Question paper was as per curriculum of the subject.",
    "Question paper envelopes were sealed & opened in examination hall two students signature obtained on sealed envelope of question paper.",
    "The time allotted, venue and environment for Theory examination.",
    "Overall conduction of examination."
];

$practicalQuestions = [
    "The briefing done regarding process of practical examinations and necessary instructions given by the convener/examiner/faculty.",
    "The curriculum content and the pattern of practical examination.",
    "The practical questions and time allotted to complete the question.",
    "The quality and condition of all examination/clinical material/hand-outs provided.",
    "The neatness in Lab / wards, labelling and marking of equipment’s.",
    "Suitability of the venue and environment for an examination?",
    "Give your opinion about the way in which practical examiantion was conducted."
];
$header='
    <table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td width="20%" align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td width="80%" align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>STUDENT FEEDBACK FORM</h4></td>
        </tr>
    </tbody>
    </table>
        <table border="1" width="100%" style="border-collapse: collapse;">
        <tbody>
        <tr>
            <td width="40%"><b>Student Name: </b>'.$stu_fname.'</td>
            <td width="60%"><b>Name of the Department/Institute: </b>'.$FacName.'</td>
        </tr>
        <tr>
            <td width="40%"><b>Session: </b>'.$Mixed->SnName.'</td>
            <td width="60%"><b>Class: </b>'.$Mixed->ExmName.'</td>
        </tr>
        <tr>
            <td width="40%"><b>Year/Semester: </b>'.$Mixed->EmName.'</td>
            <td width="60%"><b>Roll No: </b>'.$Mixed->EfRollNo.' </td>
        </tr>
      </tbody>
    </table>
    <br><br><br><br><br><br><br><br><br><br><br><br>
    ';
$footer='
    <table width="100%" style="border:0px !important;">
        <tr>
            <td width="33.33%" align="left" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
            <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
        </tr>
    </table>';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
ob_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Feedback Form</title>
    <style>
        #tdh {height: 20px;}
        body {
            font-family: Arial, sans-serif;
        }
        .form-group {
            margin-bottom: 1em;
        }
        .form-group label {
            margin-bottom: 0.5em;
        }
        .form-group input[type="text"],
        .form-group textarea {
            width: 100%;
            padding: 0.5em;
            box-sizing: border-box;
        }
        .form-group input[type="radio"] {
            margin-right: 0.5em;
        }
        .form-group span {
            color: red;
        }
        .form-control-plaintext {
            padding: 0.375rem 0.75rem;
            margin-bottom: 1rem;
            background-color: #f8f9fa;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            font-size:13px !important;
        }
        span{
            color:#000000 !important;
        }
        /* table {
            border-collapse: collapse;
            width: 100%;
            }

            th, td {
            text-align: left;
            padding: 16px;
            } */
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2>Theory Examination</h2>
        <?php foreach ($theoryQuestions as $index => $question) { ?>
            <div class="form-group">
                <label><?= $index + 1 ?>. <?= htmlspecialchars($question) ?></label>
                <div>
                    <?php foreach($fdbk_code as $code) { ?>
                        <input type="radio" id="q<?= $index + 1 ?>_<?= $code['CdCode'];?>" name="q<?= $index + 1 ?>" value="<?= $code['CdId'];?>" <?php echo $stdnt_fdbk_data_arr['q' . ($index + 1)] == $code['CdId'] ? 'checked="checked"' : null ?> required />
                        <label for="q<?= $index + 1 ?>_<?= $code['CdCode'];?>"><?= $code['CdDesc'];?></label>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
        <h2>Practical Examination</h2>
        <div class="form-group">
            <label for="programme">Exam for which programme/phase/year/semester : </label>
            </br>
            <div >
                <?= $Mixed->CoName." / ". $Mixed->BrName." / ". $Mixed->EmName?>
            </div>
        </div>
        <div class="form-group">
            <label>Was the practical time table was displayed on time</label>
            <div>
                <?php foreach($q13_code as $code){?>
                <input type="radio" id="q13_<?= $code['CdCode'];?>" name="q13" value="<?= $code['CdId'];?>"
                <?php echo $stdnt_fdbk_data_arr['q13'] == $code['CdId'] ? 'checked="checked"' : null ?>
                required><label for="q13_<?= $code['CdCode'];?>"><?= $code['CdDesc'];?></label>
                <?php } ?>
            </div>
        </div>
        <?php foreach ($practicalQuestions as $index => $question) { ?>
            <div class="form-group">
                <label><?= $index + 1 ?>. <?= $question ?></label>
                <div>
                    <?php foreach($fdbk_code as $code){ ?>
                        <input type="radio" id="pq<?= $index + 1 ?>_<?= $code['CdCode'];?>" name="pq<?= $index + 1 ?>" value="<?= $code['CdId'];?>" 
                        <?php echo $stdnt_fdbk_data_arr['pq' . ($index + 1)] == $code['CdId'] ? 'checked="checked"' : null ?> required />
                        <label for="pq<?= $index + 1 ?>_<?= $code['CdCode'];?>"><?= $code['CdDesc'];?></label>
                    <?php }?>
                </div>
            </div>
        <?php } ?>
        <table width="100%" style="border-collapse: collapse;">
            <thead>
                <tr>
                    <td><b><label>Date : </label></b><?php echo date("d-m-Y", strtotime($stdnt_fdbk_data_arr['date'])); ?></td> 
                    <td align="right"><?
                        $SignPath="../uploads/".$m_uniq_id."/".$SignImg;
                        if(!file_exists($SignPath))
                        {
                            $SignPath="../uploads/NoImgProf.jpg";
                        }
                        $time = date("H:i:s");
                        ?>
                        <img style="margin-bottom:35px;" id="sign_img" name="sign_img" src="<?echo $SignPath;?>?time=<?=$time;?>" width="190px" height="100px" alt="Signature Image" />
                    </td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td></td>
                    <td align="right"><label>Signature of the student</label></td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>
<? 
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>
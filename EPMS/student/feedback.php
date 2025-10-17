<?php
require_once("../shared/shared_files.php");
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

$CoCode = $fetch['CoCode'];
$FacName = get_val("SELECT Faculty.FcDesc as Facultyname FROM Courses INNER JOIN Faculty ON Courses.CoFcCode = Faculty.FcCode WHERE Courses.CoCode = '$CoCode'","Facultyname");
// $FacName=GetMasterName("Faculty", $CoFcCode);
$currentDate = date('Y-m-d');
// $sql_code = "select CdCode,CdDesc,CdId from codes where CdType = 'fdbk'";
$sql_code = "SELECT CdCode, CdDesc, CdId, CdType FROM codes WHERE CdType IN ('fdbk', 'q13')";
$result_code = fexecute($sql_code);

// Initialize arrays for the different CdType values
$fdbk_code = [];
$q13_code = [];

// Loop through the results and categorize them
while ($code_data = farray_fetch($result_code)) {
    // Check the CdType and add to the corresponding array
    if ($code_data['CdType'] === 'fdbk') {
        $fdbk_code[] = $code_data;
    } elseif ($code_data['CdType'] === 'q13') {
        $q13_code[] = $code_data;
    }
}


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

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Feedback Form</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .modal-header, .modal-body, .modal-footer {
            padding: 1em 2em;
        }
        .modal-body{
            font-size:13px !important;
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
       
        .form-group span {
            color: red;
        }
        .submit-button {
            padding: 1em 2em;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        .form-control-plaintext {
            padding: 0.375rem 0.75rem;
            margin-bottom: 1rem;
            background-color: #f8f9fa;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            font-size:13px !important;
        }
        
        .modal-dialog.custom-width {
            max-width: 60% !important; /* Ensure this overrides Bootstrap default */
            margin: 30px auto; /* Center the modal */
        }
        span{
            color:#000000 !important;
        }
        input[type="radio"] + label {
            margin-right: 1em;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="modal fade" id="feedbackModal" tabindex="-1" role="dialog" aria-labelledby="feedbackModalLabel" aria-hidden="true">
            <div class="modal-dialog custom-width" style="left:auto !important; width:100% !important;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title" id="feedbackModalLabel">Student Feedback Form</h1>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="feedbackForm" method="post">
                            <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Name of the Student<font color='red'>*</font></label>
                                <div class="form-control-plaintext"><?php echo $stu_fname; ?></div>
                            </div>
                            
                            <div class="col-md-6 form-group">
                                <label>Name of the Department/Institute<font color='red'>*</font></label>
                                <div class="form-control-plaintext"><?php echo $FacName;?></div> 
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Session<font color='red'>*</font></label>
                                <div class="form-control-plaintext"  id="SnName"></div>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="class">Class<font color='red'>*</font></label>
                                <div class="form-control-plaintext" id="ExmName"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                            <label for="year_semester">Year/Semester<font color='red'>*</font></label>
                                <div class="form-control-plaintext" id="EmName"></div>
                            </div>
                            
                            <div class="col-md-6 form-group">
                            <label for="roll_no">Roll No.<font color='red'>*</font></label>
                                <div class="form-control-plaintext" id="EfRollNo"></div>
                            </div>
                            <div>
                                <!-- Submit datas -->
                                <input type="hidden" id="hiddenSnNo" name="SnNo">
                                <input type="hidden" id="hiddenEmName" name="EmName" value="">
                                <input type="hidden" id="hiddenConame" name="CoName">
                                <input type="hidden" id="hiddenBrname" name="BrName">
                                <input type="hidden" id="hiddenEmname" name="EmName">
                                <input type="hidden" id="hiddenEfrollno" name="EfRollNo">
                                <input type="hidden" id="hiddenSname" name="SnName">
                                <input type="hidden" id="hiddenmybrid" name="MyBrId">
                                <input type="hidden" id="hiddenmycoid" name="MyCoId">
                                <input type="hidden" id="hiddenexmid" name="ExmId">
                                <input type="hidden" name="uniq_id" value="<?= $uniq_id;?>">
                                <input type="hidden" name="CfFcId" value="<?= $CfFcId;?>">
                                <input type="hidden" name="CgCode" value="<?= $CgCode;?>">
                                <input type="hidden" id="hiddenefemid" name="EfEmId">
                                <input type="hidden" name="currentDate" value="<?= $currentDate;?>">
                            </div>
                        </div>
                            <!-- Theory Examination Q & A -->
                            <h1>Theory Examination</h1>
                            <!-- Questions 1 to 12 -->
                            <!-- Example for one question -->
                            <?php foreach ($theoryQuestions as $index => $question) { ?>
                                <div class="form-group">
                                    <!-- <label><?= $index + 1 ?>. <?= $question ?></label> -->
                                    <label><?= $index + 1 ?>. <?= htmlspecialchars($question) ?></label>
                                    <div>
                                        <?php foreach($fdbk_code as $code){ ?>
                                            <input type="radio" id="q<?= $index + 1 ?>_<?= $code['CdCode'];?>" name="q<?= $index + 1 ?>" value="<?= $code['CdId'];?>" required>
                                            <label for="q<?= $index + 1 ?>_<?= $code['CdCode'];?>"><?= $code['CdDesc'];?></label>
                                        <?php }?>
                                    </div>
                                </div>
                            <?php } ?>
                            <!-- Theory Examination Q & A END-->
                            <!-- Practical Examination Q & A END-->
                            <h1>Practical Examination</h1>
                            <div class="form-group">
                                <label for="programme">Exam for which programme/phase/year/semester</label>
                                <div class="form-control-plaintext">
                                    <span id="CoName"></span> / <span id="BrName"></span> / <span id="EmName"></span>
                                </div>
                                <!-- coname/brname/semester -->
                            </div>
                            <div class="form-group">
                                <label>Was the practical time table was displayed on time</label>
                                <div>
                                    <?php foreach($q13_code as $code){?>
                                    <input type="radio" id="q13_<?= $code['CdCode'];?>" name="q13" value="<?= $code['CdId'];?>" required><label for="q13_<?= $code['CdCode'];?>"><?= $code['CdDesc'];?></label>
                                    <?php } ?>
                                </div>
                            </div>
                            <!-- Example for another practical question -->
                            <?php foreach ($practicalQuestions as $index => $question) { ?>
                                <div class="form-group">
                                    <label><?= $index + 1 ?>. <?= $question ?></label>
                                    <div>
                                        <?php foreach($fdbk_code as $code){ ?>
                                            <input type="radio" id="pq<?= $index + 1 ?>_<?= $code['CdCode'];?>" name="pq<?= $index + 1 ?>" value="<?= $code['CdId'];?>" required>
                                            <label for="pq<?= $index + 1 ?>_<?= $code['CdCode'];?>"><?= $code['CdDesc'];?></label>
                                        <?php }?>
                                    </div>
                                </div>
                            <?php } ?>
                            <div class="row">
                                <div class="form-group col-md-3">
                                    <label>Date : </label><?php echo " ".date("d-m-Y", strtotime($currentDate)); ?>
                                </div>
                                <div class="form-group col-md-9 text-right" id="targetLayer1">
                                    <?
                                        $SignPath="../uploads/".$m_uniq_id."/".$SignImg;
                                        if(!file_exists($SignPath))
                                        {
                                            $SignPath="../uploads/NoImgProf.jpg";
                                        }
                                        $time = date("H:i:s");
                                    ?>
                                    <img style="margin-bottom:35px;" id="sign_img" name="sign_img" src="<?echo $SignPath;?>?time=<?=$time;?>" width="190px" height="100px" alt="Signature Image" /><br>
                                    <label>Signature of the student</label>

                                </div>
                            </div>
                                
                            <div class="form-group">
                                <input type="submit" id="submitFeedback" name="submit" class="btn btn-success btn-lg" value="Submit">
                            <!-- <button type="button" id="submitFeedback" class="btn btn-primary">Submit Feedback</button> -->
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-lg" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>    
    </div>
   <!-- Replace this line -->
    <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.slim.min.js"></script> -->
    <!-- With this line -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    <script>
 
    $(document).ready(function() {
        // $('#submitFeedback').on('click', function() {
        $('#feedbackForm').on('submit', function(e) {
        e.preventDefault(); // Prevent the default form submission

        var confirmation = confirm("Do you want to submit the feedback?");
        if (confirmation){
            var formData = $('#feedbackForm').serialize();
                $.ajax({
                    url: '../student/submit_feedback.php',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        var jsonResponse = JSON.parse(response);
                        if (jsonResponse.success) {
                            alert('Feedback submitted successfully!');
                            // $('#feedbackForm')[0].reset();
                            // $('#feedbackModal').modal('hide');
                            location.reload();
                            $(this).modal('hide');
                           
                        } else {
                            alert('Error: ' + jsonResponse.message);
                        }
                    },
                    error: function() {
                        alert('An error occurred while submitting feedback.');
                    }
                });
            }
        });
    });
    </script>
</body>
</html>

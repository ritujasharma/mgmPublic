<?php
$is_call_api = 1;
require_once("../shared/shared_files.php");
session_start(); // Ensure session is started

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process the form data
    $feedbackData = $_POST;

  // Sanitize and escape inputs
  $uniq_id = mysqli_real_escape_string($conn, $feedbackData['uniq_id']);
  $EfRollNo = mysqli_real_escape_string($conn, $feedbackData['EfRollNo']);
  $SnNo = mysqli_real_escape_string($conn, $feedbackData['SnNo']);
  $MyBrId = mysqli_real_escape_string($conn, $feedbackData['MyBrId']);
  $MyCoId = mysqli_real_escape_string($conn, $feedbackData['MyCoId']);
  $CfFcId = mysqli_real_escape_string($conn, $feedbackData['CfFcId']);
  $ExmId = mysqli_real_escape_string($conn, $feedbackData['ExmId']);
  $CgCode = mysqli_real_escape_string($conn, $feedbackData['CgCode']);
  $EfEmId = mysqli_real_escape_string($conn, $feedbackData['EfEmId']);
  $q1 = (int)$feedbackData['q1'];
  $q2 = (int)$feedbackData['q2'];
  $q3 = (int)$feedbackData['q3'];
  $q4 = (int)$feedbackData['q4'];
  $q5 = (int)$feedbackData['q5'];
  $q6 = (int)$feedbackData['q6'];
  $q7 = (int)$feedbackData['q7'];
  $q8 = (int)$feedbackData['q8'];
  $q9 = (int)$feedbackData['q9'];
  $q10 = (int)$feedbackData['q10'];
  $q11 = (int)$feedbackData['q11'];
  $q12 = (int)$feedbackData['q12'];
  $q13 = (int)$feedbackData['q13'];
  $pq1 = (int)$feedbackData['pq1'];
  $pq2 = (int)$feedbackData['pq2'];
  $pq3 = (int)$feedbackData['pq3'];
  $pq4 = (int)$feedbackData['pq4'];
  $pq5 = (int)$feedbackData['pq5'];
  $pq6 = (int)$feedbackData['pq6'];
  $pq7 = (int)$feedbackData['pq7'];
  $currentDate = mysqli_real_escape_string($conn, $feedbackData['currentDate']);
//   print_r($_POST);
// die;

  $sql = "INSERT INTO `student_feedback` (
    `UniqId`, `RollNo`, `SnNo`, `CfBrId`, `CfCoId`, `FcId`, `ExmId`, `CgCode`, `EmId`, 
    `q1`, `q2`, `q3`, `q4`, `q5`, `q6`, `q7`, `q8`, `q9`, `q10`, `q11`, `q12`, `q13`, 
    `pq1`, `pq2`, `pq3`, `pq4`, `pq5`, `pq6`, `pq7`, `date`, `submit_date`
    ) VALUES (
        '$uniq_id', '$EfRollNo', '$SnNo', '$MyBrId', '$MyCoId', '$CfFcId', '$ExmId', '$CgCode', '$EfEmId', 
        '$q1', '$q2', '$q3', '$q4', '$q5', '$q6', '$q7', '$q8', '$q9', '$q10', '$q11', '$q12', '$q13', 
        '$pq1', '$pq2', '$pq3', '$pq4', '$pq5', '$pq6', '$pq7', '$currentDate', NOW()
    )";

    // Execute the query
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success' => true, 'message' => 'Data inserted successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error inserting data: ' . mysqli_error($conn)]);
    }

    // Close the connection
    mysqli_close($conn);
    } else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    }

    // Return a JSON response
//     echo json_encode(['success' => true ,'message' => $_POST]);
// } else {
//     echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
// }

?>

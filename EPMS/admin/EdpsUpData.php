<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

//patch to insert the branches for the cousres who dont have the branches...
// $SqlCourse="select CfCoId, CoCode from Courses";
// $ResCourse=fexecute($SqlCourse);
// while($GetCourse=farray_fetch($ResCourse))
// {
//     extract($GetCourse);
//     $CfCoIdArr[]=$CfCoId;
//     $CoCodeArr[]=$CoCode;
// }


// foreach($CfCoIdArr as $CoIndex => $CoValue)
// {
//     $CheckDup=get_val("select CfCoId from branch where CfCoId='$CoValue' limit 1","CfCoId");
//     if($CheckDup=='')
//     {
//         $CourseCode=$CoCodeArr[$CoIndex];
//         echo "<br>".$SqlInsertBranch="insert into branch (`branch_code`, `branch_name`, `course_code`, `CfCoId`, `IsActive`, `CfShortFac`) VALUES ('NA','Not Applicable','$CourseCode','$CoValue','1','')";
//         $ResInsertBranch=fexecute($SqlInsertBranch);
//     }
// }


//patch for Exam Master
// $SqlCourse="select CfCoId, CoCode from Courses";
// $ResCourse=fexecute($SqlCourse);
// while($GetCourse=farray_fetch($ResCourse))
// {
//     extract($GetCourse);
//     $CfCoIdArr[]=$CfCoId;
//     $CoCodeArr[]=$CoCode;
// }

// foreach($CfCoIdArr as $CoIndex => $CoValue)
// {
//     $CoCode=$CoCodeArr[$CoIndex];
//     $SqlSelectFromExams="select * from Exams where EmCoCode='$CoCode'";
//     $ResSelectFromExams=fexecute($SqlSelectFromExams);
//     while($GetSelectFromExams=farray_fetch($ResSelectFromExams))
//     {
//         extract($GetSelectFromExams);
//         $SqlBranch="select CfBrId from branch where CfCoId='$CoValue'";
//         $ResBranch=fexecute($SqlBranch);
//         while($GetBranch=farray_fetch($ResBranch))
//         {
//             extract($GetBranch);
//             $SqlInsert="insert into Exams (`EmId`, `EmCoCode`, `EmSrNo`, `EmCode`, `EmName`, `EmStreams`, `CfBrId`, `EmLatEntry`, `EmTotSub`, `EmMaxTot`, `EmPassPC`, `EmColg`, `CfCoId`, `CfIntrnShpExam`, `CfOptGrpCnt`, `CfOptCompSub`, `CfOptMaxSub`, `EmMaxCr`) values ('', '$CoCode', '$EmSrNo', '$EmCode', '$EmName', '', '$CfBrId', '$EmLatEntry', '$EmTotSub', '$EmMaxTot', '$EmPassPC', '$EmColg', '$CoValue', '$CfIntrnShpExam', '$CfOptGrpCnt', '$CfOptCompSub', '$CfOptMaxSub', '$EmMaxCr')";
//             $ResInsert=fexecute($SqlInsert);
//         }
//     }
// }

// $SqlExamSub="select EsId, EsStrId, EsEmId from ExamSub where EsType='S' and (EsStrId='0' or EsEmId < 226)";
// $ResExamSub=fexecute($SqlExamSub);
// while($GetExamSub=farray_fetch($ResExamSub))
// {
//     extract($GetExamSub);
//     //if($EsStrId=='0')
//     {
//         $GetEmCode=get_val("select EmCode from Exams where EmId='$EsEmId' limit 1","EmCode");   
//     }
    
//     $GetEmSrNo=get_val("select EmSrNo from Exams where EmId='$EsEmId' limit 1","EmSrNo");

    

//     $GetRealCfBrId=get_val("select CfBrId from Exams where EmCode='$GetEmCode' and EmId>225 and EmSrNo='$GetEmSrNo' limit 1","CfBrId");

//     $RealEmId=get_val("select EmId from Exams where EmSrNo='$GetEmSrNo'  and EmId>225 and CfBrId='$GetRealCfBrId' limit 1","EmId");

//     $UpdExamSub="update ExamSub set EsEmId='$RealEmId', EsStrId='$GetRealCfBrId' where EsId='$EsId' limit 1";
//     $ResExamSubs=fexecute($UpdExamSub);
//     $Count++;
// }
// echo $Count;
?>
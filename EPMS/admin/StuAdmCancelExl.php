<?php
$JqueryInclude='1'; 
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=AdmissionCanceledStudent.xls");  
header("Pragma: no-cache");  
header("Expires: 0"); 

	$SessionName = GetSnName($sel_session);
    // Faculty Array
    $SqlFac = "SELECT CfFacId, FcDesc FROM ".TABLE_FACULTY." WHERE EntryStat='1'";
    $ResFac = fexecute($SqlFac);
    while ($GetFac = farray_fetch($ResFac))
    {
        extract($GetFac);$ArrFacId[] = $CfFacId; $ArrFaculty[$CfFacId] = $FcDesc;
    }
    if($sel_course!=''){ $CourseComboCondition=" and CfCoId='$sel_course' limit 1"; }
    //query to get all the courses if course selection is empty
    $SqlCourseMaster="select CfCoId, CoName from Courses where CfFcId='$FacId' and EntryStat='1' $CourseComboCondition";
    $ResCourseMaster=fexecute($SqlCourseMaster);
    while($GetCourseMaster=farray_fetch($ResCourseMaster))
    {
        extract($GetCourseMaster);
        $ArrOfCfCoId[]=$CfCoId;
        $ArrOfCoName[]=$CoName;
        $ArrOfCoIdCoName[$CfCoId]=$CoName;
    }

    $SqlBranchMaster="select CfBrId, branch_code, branch_name, pattern_name from branch where CfCoId IN ( '" . implode($ArrOfCfCoId, "', '") . "' ) and EntryStat='1'";
    $ResBranchMaster=fexecute($SqlBranchMaster);
    while($GetBranchMaster=farray_fetch($ResBranchMaster))
    {
        extract($GetBranchMaster);
        $ArrOfBrId[]=$CfBrId;
        $ArrOfBrName[]=$branch_name;
        $ArrOfBrCode[$CfBrId]=$branch_code;
        $ArrOfBrIdBrName[$CfBrId]=$branch_name;
    }

    //query to get all the exams if exam selection is empty
    $SqlExamMaster="select EmId, EmName, CfBrId, CfCoId from Exams where CfBrId IN ( '" . implode($ArrOfBrId, "', '") . "' ) and CfCoId IN ( '" . implode($ArrOfCfCoId, "', '") . "' ) and EntryStat='1'";
    $ResExamMaster=fexecute($SqlExamMaster);
    while($GetExamMaster=farray_fetch($ResExamMaster))
    {
        extract($GetExamMaster);
        $ArrOfEmId[]=$EmId;
        $ArrOfEmName[]=$EmName;
        $ArrOfEmIdEmName[$EmId]=$EmName;
        $ArrOfEmIdBrName[$EmId]=$ArrOfBrIdBrName[$CfBrId];
        $ArrOfEmIdCrName[$EmId]=$ArrOfCoIdCoName[$CfCoId];
    }

    if($_SESSION['CgId']!='')
    { 
        $sel_college=$_SESSION['CgId']; // For College Login...
        $CollegeComboCondition = " and CgId='$sel_college' limit 1";
    }

    $SqlCollegeMaster="select CgCode, CgName, CgId from Colleges where EntryStat='1' $CollegeComboCondition";
    $ResCollegeMaster=fexecute($SqlCollegeMaster);
    while($GetCollegeMaster=farray_fetch($ResCollegeMaster))
    {
        extract($GetCollegeMaster);
        $ArrOfCgId[]=$CgId;
        $ArrOfCgIdCgName[$CgId]=$CgCode." - ".$CgName;
    }

    // Student Personal Data
    $SqlPerStuId = "SELECT StuId,StuUniqId,StuFullNameEng,StuEnrollNo,StuRgNo,StuBirthDate,StuGender FROM TabStuPersonal WHERE StuSnNo='$sel_session' AND RejectStat='D' AND StuStat=0";
    $ResPerStuId=fexecute($SqlPerStuId);
    while($RowPerStuId=farray_fetch($ResPerStuId))
    {
        extract($RowPerStuId);
        if ($StuGender == 'F') { $StuGender='Female'; }elseif ($StuGender == 'M') { $StuGender='Male'; }
        $ArrOfStuId[] = $StuId;
        $ArrOfPersonal[$StuId] = array('StuName' => $StuFullNameEng,'EnrollNo' => $StuEnrollNo, 'RgNo' => $StuRgNo,'UniqId' => $StuUniqId,'DOB' => $StuBirthDate,'Sex' => $StuGender);
        $ArrOfRg[] = $StuRgNo;
    }
    // Student Address Data
    $SqlAddrData = "SELECT StuId,StuMobNo,StuEmailId FROM TabStuAddress WHERE StuId IN (  '" . implode($ArrOfStuId, "', '") . "' )";
    $ResAddrData=fexecute($SqlAddrData);
    while($RowAddrData=farray_fetch($ResAddrData))
    {
        extract($RowAddrData);
        $ArrOfAddress[$StuId] = array('Mobile' => $StuMobNo,'Email' => $StuEmailId);
    }
    // Student Academic Data
    $SqlAcadDetail = "SELECT StuAcadFacId,StuAcadCoId,StuAcadBrId,StuAcadEmId,StuAcadCoLvl,StuAcadCgId,StuId FROM TabStuAcademic AS acad WHERE StuAcadFacId='$FacId' AND StuId IN (  '" . implode($ArrOfStuId, "', '") . "' ) AND StuAcadCoId IN ( '" . implode($ArrOfCfCoId, "', '") . "' ) AND StuAcadBrId IN ( '" . implode($ArrOfBrId, "', '") . "' ) AND StuAcadEmId IN ( '" . implode($ArrOfEmId, "', '") . "' ) AND StuAcadCgId IN ( '" . implode($ArrOfCgId, "', '") . "' ) ORDER BY StuAcadCgId,StuAcadEmId,StuAcadBrId";
    $ResAcadDetail=fexecute($SqlAcadDetail);
    while($RowAcadDetail=farray_fetch($ResAcadDetail))
    {
        extract($RowAcadDetail);
        $StuBranchCode = $ArrOfBrCode[$StuAcadBrId];
        $ArrStuAcad[$StuId] = array('Faculty' => $StuAcadFacId,'Course' => $StuAcadCoId,'Level' => $StuAcadCoLvl,'Branch' => $StuAcadBrId,'Exam' => $StuAcadEmId,'College' => $StuAcadCgId,'BrCode' => $StuBranchCode);
        $ArrOfStuCourse[] = $StuAcadCoId;
    }

    // $StuAcadFacId,$StuAcadCoId,$StuAcadCoLvl,$StuAcadBrId,$StuAcadEmId,$StuAcadCgId
    foreach ($ArrStuAcad as $StuIndex => $SinStuId) 
    {
        // print_r($SinStuId);
        // exit;
        if($AlreadyVisitedComb[$SinStuId['Faculty']."_".$SinStuId['Course']."_".$SinStuId['Level']."_".$SinStuId['Branch']."_".$SinStuId['Exam']."_".$SinStuId['College']]=='')
        {
            $AlreadyVisitedComb[$SinStuId['Faculty']."_".$SinStuId['Course']."_".$SinStuId['Level']."_".$SinStuId['Branch']."_".$SinStuId['Exam']."_".$SinStuId['College']]=$SinStuId['College'];
            $FacultyName = $ArrFaculty[$SinStuId['Faculty']];
            $CourseLevelName = $ArrCoLvl[$SinStuId['Level']];
            $CourseName = $ArrOfCoIdCoName[$SinStuId['Course']];
            $BranchName = $ArrOfBrIdBrName[$SinStuId['Branch']];
            $ExamName = $ArrOfEmIdEmName[$SinStuId['Exam']];
            $CollegeName = $ArrOfCgIdCgName[$SinStuId['College']];

            $HeadArr = ['Sr. No.','PR No.','Eligibility No.','Student Name','Course Code','DOB','Gender','Mobile No.','Email Id'];
            $HeadPos = ['text-center','text-center','text-center','text-left','text-center','text-center','text-left','text-center','text-left'];
            
            ?>
            <table id="Header" class="table table-hover" width="100%">
                <thead>
                    <tr>
                        <th colspan="4">Academic Year: <?php echo $SessionName;?></th>
                        <th colspan="4">Faculty: <?php echo $FacultyName;?></th>
                        <th colspan="4">Course Level: <?php echo $CourseLevelName;?></th>
                    </tr>
                    <tr>
                        <th colspan="4"><?php echo COURSE_CAPTION; ?>: <?php echo $CourseName;?></th>
                        <th colspan="4">Branch - Pattern: <?php echo $BranchName;?></th>
                        <th colspan="4">Exam: <?php echo $ExamName;?></th>
                    </tr>
                    <tr>
                        <th colspan="12">College: <?php echo $CollegeName;?></th>
                    </tr>
                    <?php
                    foreach ($HeadArr as $HeadIndex => $HeadVal) 
                    {
                        ?>
                        <th class="<?php echo $HeadPos[$HeadIndex]; ?>"><?php echo $HeadVal; ?></th>
                        <?php
                    }
                    ?>
            </thead>
            <tbody>
            <?php
            $Count = 0;
        }
        // $StudPaidFeesSql = "SELECT PaymentAmnt from PaymentResponse  JOIN StuAdmPaymentDetails  ON StuId=StuAdmPayStuId and PaymentId=StuAdmPayResId and EmId=StuAdmPayEmId  where Module='AF' and StuAdmPayModule='AF' and PaymentStat='1' and StuId='$StuIndex' and StuAdmPayStuId='$StuIndex' and StuAdmPaidStat='1' and StuAdmPayStat='1' and StuAdmPaySnNo='$sel_session' and SnNo='$sel_session' and StuAdmPayCoId='$SinStuId[1]' and StuAdmPayEmId='$SinStuId[4]' and EmId='$SinStuId[4]'";
        // $StudPaidFees = get_val($StudPaidFeesSql,"PaymentAmnt");
        //if ($StudPaidFees=="") { continue; }
        $StuData = $ArrOfPersonal[$StuIndex];
        $StuAddrData = $ArrOfAddress[$StuIndex];
        // echo "<pre>"; print_r($StuData);
        ?>
        <tr>
            <td class="text-center"><? echo ++$Count; ?></td>
            <td class="text-center"><? echo $StuData['RgNo']; ?></td>
            <td class="text-center"><? echo $StuData['EnrollNo']; ?></td>
            <td><? echo $StuData['StuName']; ?></td>
            <td class="text-center"><? echo $SinStuId['BrCode']; ?></td>
            <td class="text-center"><? echo $StuData['DOB']; ?></td>
            <td><? echo $StuData['Sex']; ?></td>
            <td class="text-center"><? echo $StuAddrData['Mobile']; ?></td>
            <td><? echo $StuAddrData['Email']; ?></td>
        </tr>
        <?php
    } // for end

    if ($Count == 0) { ?><tr><td style="color: red;">No Data Found...!</td></tr><?php }
    ?>
    </tbody>
    </table>
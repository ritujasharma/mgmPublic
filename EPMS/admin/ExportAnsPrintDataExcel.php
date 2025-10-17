<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
   
$SnName=GetSnName($sel_session); 
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$ExmName=GetExmName($ExmId);

$file_name= $faculty_name."_".date("d-m-Y");
header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-type: application/x-msdownload");
header("Content-Disposition: attachment; filename=$file_name.xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html>
<head>
</head>
<body>
<center><h3><?echo UNIVERSITY_NAME_HALLTICKET;?></h3></center>
<center><h3>Answersheet Printing Data</h3></center>
<center><h3>Academic Year : <?echo $SnName; ?></h3></center>
<center><h3>Faculty : <?echo $faculty_name; ?></h3></center>
<center><h3>Name of Examination : <?echo $ExmName; ?></h3></center>
<br><br>
<?
$SqlGetAllFaculty="select CfFacId from Faculty where CfFacId='$sel_faculty' and EntryStat='1'";
$ResGetAllFaculty=fexecute($SqlGetAllFaculty);
while($GetAllFaculty=farray_fetch($ResGetAllFaculty))
{
    extract($GetAllFaculty);
    $SqlCourse="select CfCoId, CoCode, CoName from Courses where CfFcId='$CfFacId' and EntryStat='1'";
    $ResCourse=fexecute($SqlCourse);
    while($GetCourse=farray_fetch($ResCourse))
    {
        extract($GetCourse);
        $SqlBranch="select CfBrId, branch_code, branch_name from branch where CfCoId='$CfCoId' and EntryStat='1'";
        $ResBranch=fexecute($SqlBranch);
        while($GetBranch=farray_fetch($ResBranch))
        {
            extract($GetBranch);
            $SqlExams="select EmId, EmName, EmCode from Exams where CfBrId='$CfBrId' and EntryStat='1'";
            $ResExams=fexecute($SqlExams);
            while($GetExams=farray_fetch($ResExams))
            {
                extract($GetExams);
                $ArrOfEmId[]=$EmId;
                $SqlSub="select EsId, EsCode, EsName from ExamSub where EsEmId='$EmId' and EsType='S' and EntryStat='1'";
                $ResSub=fexecute($SqlSub);
                while($GetSub=farray_fetch($ResSub))
                {
                    extract($GetSub);
                    $ArrOfEmIdss[]=$EmId;
                    $ArrOfEmName[]=$EmName;
                    $ArrOfEmCode[]=$EmCode;
                    $ArrOfCfCoId[]=$CfCoId;
                    $ArrOfCoCode[]=$CoCode;
                    $ArrOfCoName[]=$CoName;
                    $ArrOfBrCode[]=$branch_code;
                    $ArrOfBrName[]=$branch_name;
                    $ArrOfEsId[]=$EsId;
                    $ArrOfEsCode[]=$EsCode;
                    $ArrOfEsName[]=$EsName;

                    //Code to get exam time table
                    $SqlTimeTable="select Paper, Date_sr_no, Time_sr_no from CtTimeTable where ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and Verified='FS'";
                    $ResTimeTable=fexecute($SqlTimeTable);
                    while($GetTimeTable=farray_fetch($ResTimeTable))
                    {
                        $ExmTblEsIds[]=$EsId;
                        $ExmTblPprId[]=$GetTimeTable['Paper'];
                        $ExmTblDateSrNo[]=$DateSrNo=$GetTimeTable['Date_sr_no'];
                        $ExmTblTimeSrNo[]=$TimeSrNo=$GetTimeTable['Time_sr_no'];
                        $ExmTblMoEve[]=get_val("select Exm_session from CtTimeMaster where SrNo='$TimeSrNo' and SnNo='$sel_session' and ExmId='$ExmId' and EntryStat='1' limit 1","Exm_session"); //To get time session ...morning, evening
                        $ExmTblDates[]=get_val("select date_of_exam from CtDateMaster where sr_no='$DateSrNo' and SnNo='$sel_session' and ExmId='$ExmId' limit 1","date_of_exam"); //To get date of exam
                        //Key for which exam time table is defined...at paper, subject
                        if($GetTimeTable['Paper']!='')
                        {
                            $ExmTblForId[]=$GetTimeTable['Paper'];
                        }
                        elseif($EsId!='')
                        {
                            $ExmTblForId[]=$EsId;
                        }
                    }
                }
            }
        }
    }
}


if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
{
    $SqlCollegeMaster="select CgId, CgName, CgCode from Colleges";
}
elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
{
    $SqlCollegeMaster="select CgId, CgName, CgCode from Colleges";
}
$ResCollegeMaster=fexecute($SqlCollegeMaster);
while($GetCollegeMaster=farray_fetch($ResCollegeMaster))
{
    extract($GetCollegeMaster);
    $ArrOfCgId[$CgId]=$CgId;
    $ArrOfCgName[$CgId]=$CgName;
    $ArrOfCgCode[$CgId]=$CgCode;
}

//Center No Master
$SqlCenterNo="select CgId as CenterAssignId, th_sr_no as CenterAssignNo from CtAssiColgThEx where ExmId='$ExmId' and EntryStat='1' and Centre_type='TH'";
$ResCenterNo=fexecute($SqlCenterNo);
while($GetCenterNo=farray_fetch($ResCenterNo))
{
	extract($GetCenterNo);
	$ArrOfCenterAssignNo[$CenterAssignId]=$CenterAssignNo;
}

?>
<table width="100%" border="1">
<tr>
	<td>Sr. No.</td>
	<td>Center Code</td>
	<td>Center No.</td>
	<td>Center Name</td>
	<td>Exam Date</td>
	<td>Session</td>
	<td>Course Code</td>
	<td>Course Name</td>
	<td>Branch Code</td>
	<!--<td>Branch Name</td>-->
	<td>Exam Name</td>
	<td>Exam Code</td>
	<td>Subject Name</td>
	<td>Subject Code</td>
	<td>Paper</td>
	<td>Section</td>
	<td style="text-align:center;">Seat No.</td>
	<td style="text-align:center;">PR No.</td>
	<td>College Code</td>
	<td>College Name</td>
	<td>Answersheet Sr No.</td>
	<td>Answersheet BNo.</td>
	<td>Answersheet Top Barcode</td>
	<td>Answersheet Examiner Barcode</td>
	<!-- <td>Exxon Identifier 1</td>
	<td>Exxon Identifier 2</td>
    <td>MUHS Answersheet Sr No.</td>
	<td>MUHS Answersheet BNo.</td>
	<td>MUHS Answersheet Top Barcode</td>
	<td>MUHS Answersheet Examiner Barcode</td> -->
</tr>
<?
foreach($ArrOfEmId as $EmIdssIndex => $SingleEmId)
{
    $SqlAnsData="select * from AnsExmPrintMaster where EmId='$SingleEmId' and EntryStat='1' and AnsStat='1'";
    $ResAnsData=fexecute($SqlAnsData);
    while($GetAnsData=farray_fetch($ResAnsData))
    {
        extract($GetAnsData);
        
        //to find cap center code in array
        $CapCenterCodeIndex=array_search($CapCentId, $ArrOfCgId);
        $CapCenterCode=$ArrOfCgCode[$CapCenterCodeIndex];
        $CapCenterName=$ArrOfCgName[$CapCenterCodeIndex];

		//to find exam center code in array
        $ExmCentIdIndex=array_search($ExmCentId, $ArrOfCgId);
        $ExamCenterCode=$ArrOfCgCode[$ExmCentIdIndex];
        $ExamCenterName=$ArrOfCgName[$ExmCentIdIndex];
		
        //to find cap clg code , name in array
        $CollegeCodeIndex=array_search($CollegeId, $ArrOfCgId);
        $CollegeCode=$ArrOfCgCode[$CollegeCodeIndex];
        $CollegeName=$ArrOfCgName[$CollegeCodeIndex];

        //to find course code ,name in array (EmId)
        $EmIdIndex=array_search($EmId, $ArrOfEmIdss);
        $CourseCode=$ArrOfCoCode[$EmIdIndex];
        $CourseName=$ArrOfCoName[$EmIdIndex];

        //to find branch code ,name in array (EmId)
        $BranchCode=$ArrOfBrCode[$EmIdIndex];
        $BranchName=$ArrOfBrName[$EmIdIndex];

        //to find exam code ,name in array (EmId)
        $ExamCode=$ArrOfEmCode[$EmIdIndex];
        $ExamName=$ArrOfEmName[$EmIdIndex];

        //to find subject code ,name in array (EsId)
        $EsIdIndex=array_search($EsId, $ArrOfEsId);
        $SubjectCode=$ArrOfEsCode[$EsIdIndex];
        $SubjectName=$ArrOfEsName[$EsIdIndex];

        $ArrOfChildEsId=array_unique(array_filter(explode("|",$ChildEsId)));
        //print_r($ArrOfChildEsId);
        $AnsChildEsId=end($ArrOfChildEsId);
        if(!in_array($AnsChildEsId,$ArrAnsChildEsIdssss) and sizeof($ArrOfChildEsId)=='5')
        {
            $SqlAnsChildDetails="select EsType, EsName, EsThPr, EsParent from ExamSub where EsId='$AnsChildEsId' and EntryStat='1' limit 1";
            $ResAnsChildEsId=fexecute($SqlAnsChildDetails);
            while($GetAnsChildEsId=farray_fetch($ResAnsChildEsId))
            {
                $ArrAnsChildEsIdssss[]=$AnsChildEsId;
                $ArrAnsChildEsNamess[]=$GetAnsChildEsId['EsName'];
                $SectionParentId=$GetAnsChildEsId['EsParent'];
                $ArrAnsChildPprNames[]=get_val("select EsName from ExamSub where EsId='$SectionParentId' and EntryStat='1' limit 1","EsName");
                
            }
        }
        elseif(!in_array($AnsChildEsId,$ArrAnsChildEsIdssss) and sizeof($ArrOfChildEsId)=='4')
        {
            $SqlAnsChildDetails="select EsType, EsName, EsThPr, EsParent from ExamSub where EsId='$AnsChildEsId' and EntryStat='1' limit 1";
            $ResAnsChildEsId=fexecute($SqlAnsChildDetails);
            while($GetAnsChildEsId=farray_fetch($ResAnsChildEsId))
            {
                $ArrAnsChildEsIdssss[]=$AnsChildEsId;
                $ArrAnsChildPprNames[]=$GetAnsChildEsId['EsName'];
                $ArrAnsChildEsNamess[]='-';
            }
        }
        elseif(!in_array($AnsChildEsId,$ArrAnsChildEsIdssss) and sizeof($ArrOfChildEsId)=='3')
        {
            $ArrAnsChildEsIdssss[]=$AnsChildEsId;
            $ArrAnsChildPprNames[]='-';
            $ArrAnsChildEsNamess[]='-';
        }

        //To get the time table => Date of Exam, Session of Exam
        foreach($ExmTblForId as $Index => $SingleExamTimeRecord)
        {
            if(in_array($SingleExamTimeRecord,$ArrOfChildEsId))
            {
                $TimeTableIndex=array_search($SingleExamTimeRecord,$ArrOfChildEsId);
                $ExamDate=date("d/m/Y", strtotime($ExmTblDates[$Index]));
                $Session=$ExmTblMoEve[$Index];
            }
        }

        //to find out section name
        $AnsChildSectName=$ArrAnsChildEsNamess[array_search($AnsChildEsId,$ArrAnsChildEsIdssss)];

        //to find out paper name
        $AnsChildPprNames=$ArrAnsChildPprNames[array_search($AnsChildEsId,$ArrAnsChildEsIdssss)];
        if($AnsChildPprNames=='Not Applicable'){ $AnsChildPprNames="-"; }
        ?>
        <tr>
            <td><? echo ++$SrNo; ?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo $ExamCenterCode; ?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo $ArrOfCenterAssignNo[$ExmCentId]; ?></td>
            <td><? echo $ExamCenterName; ?></td>
			<td style="text-align:center;mso-number-format:'@';"><? echo $ExamDate; ?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo $Session; ?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo $CourseCode; ?></td>
            <td><? echo $CourseName; ?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo $BranchCode; ?></td>
            <!--<td><? //echo $BranchName; ?></td>-->
			<td><? echo $ExamName; ?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo $ExamCode; ?></td>
			<td><? echo $SubjectName; ?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo $SubjectCode; ?></td>
            <td><? echo $AnsChildPprNames; ?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo $AnsChildSectName; ?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo $EfRollNo; ?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo $EfRgId; ?></td>
			<td style="text-align:center;mso-number-format:'@';"><? echo $CollegeCode; ?></td>
            <td><? echo $CollegeName; ?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo $AnsSrNo; ?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo $AnsBNo; ?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo $AnsUniqBarcode; ?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo $AnsExmBarcode; ?></td>
            <!-- <td style="text-align:center;mso-number-format:'@';"><? //echo $ChildEsId; ?></td>
            <td style="text-align:center;mso-number-format:'@';"><? //echo $AnsId; ?></td>
            <td style="text-align:center;mso-number-format:'@';"></td>
            <td style="text-align:center;mso-number-format:'@';"></td>
            <td style="text-align:center;mso-number-format:'@';"></td>
            <td style="text-align:center;mso-number-format:'@';"></td> -->
        </tr>
        <?
    }
}
?>
</table>
</body>
</html>
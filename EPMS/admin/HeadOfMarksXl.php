<?
$XLMode='True';
require_once("../shared/shared_files.php");
extract($_POST);

$ArrayOfEsIds=GetEsId($EmId,$Format);
foreach($ArrayOfEsIds as $SingleEsId)
{
    $SqlEndOfH="select EsId, EsType, EsParent from ExamSub where CfEndOfSub='Y' and EsPSubId='$SingleEsId'";
    $ResEndOfH=fexecute($SqlEndOfH);
    while($DataEndOfH=farray_fetch($ResEndOfH))
    {
        extract($DataEndOfH);
        $ArrayOfEsTypes=['S','E','H','P','Sx','Sbx'];
        $ChildEsType=$EsType;
        //$Key=array_search($EsType,$ArrayOfEsTypes);

        if($ChildEsType=='H')
        {
            $GetHeadId=$EsId;
            $GetPartId=$EsParent;
        }

        elseif($ChildEsType=='P')
        {
            $GetPaperId=$EsId;
            $GetHeadId=$EsParent;
            $GetPartId=get_val("select EsParent from ExamSub where EsId='$GetHeadId' limit 1","EsParent");
        }

        elseif($ChildEsType=='Sx')
        {
            $GetSectionId=$EsId;
            $GetPaperId=$EsParent;
            $GetHeadId=get_val("select EsParent from ExamSub where EsId='$GetPaperId' limit 1","EsParent");
            $GetPartId=get_val("select EsParent from ExamSub where EsId='$GetHeadId' limit 1","EsParent");
        }
        elseif($ChildEsType=='Sbx')
        {
            $GetSubSectionId=$EsId;
            $GetSectionId=$EsParent;
            $GetPaperId=get_val("select EsParent from ExamSub where EsId='$GetSectionId' limit 1","EsParent");
            $GetHeadId=get_val("select EsParent from ExamSub where EsId='$GetPaperId' limit 1","EsParent");
            $GetPartId=get_val("select EsParent from ExamSub where EsId='$GetHeadId' limit 1","EsParent");
        }

        $ArrayChildEsId[]=$EsParent;
        $ArrayChildEsType[]=$ChildEsType;
        $ArrayEsId[]=$SingleEsId;
        $ArrayPartId[]=$GetPartId;
        $ArrayHeadId[]=$GetHeadId;
        $ArrayPaperId[]=$GetPaperId;
        $ArraySection[]=$GetSectionId;
        $ArraySubSection[]=$GetSubSectionId;
        $ArrayEndEsId[]=$EsId;
        unset($GetSectionId);
        unset($GetSubSectionId);
        unset($ChildEsType);
        unset($GetPaperId);
        unset($GetHeadId);
        unset($GetPartId);
        unset($EsParent);
    }
}

$delimiter = ",";
$file_name=$sel_faculty."_".$sel_course."_".$sel_branch."_".$EmId."_".$CurrentTime;
$fp = fopen('php://memory', 'w');

//For Generating Headers
$lineData = array("AutoId", "Faculty", "Course", "Branch", "Exam", "Subject Combination", "PL Template");
fputcsv($fp, $lineData, $delimiter);

$FacultyName=GetMasterName("Faculty",$sel_faculty);
$CourseName=GetMasterName("Courses",$sel_course);
$BranchName=GetMasterName("branch",$sel_branch);
$ExamName=GetMasterName("Exams",$EmId);

foreach($ArrayChildEsId as $SingleIndex => $Value)
{
    $ChildEsIdString="";
    $SubjectName="";
    if($ArrayEsId[$SingleIndex]!='')
    { 
        $SubId=$ArrayEsId[$SingleIndex];
        $ChildEsIdString="|".$ArrayEsId[$SingleIndex]; 
        $SubjectName=get_val("select EsName from ExamSub where EsId='$ArrayEsId[$SingleIndex]' limit 1","EsName");
    }
    if($ArrayPartId[$SingleIndex]!='')
    { 
        $ChildEsIdString=$ChildEsIdString."|".$ArrayPartId[$SingleIndex];
        $EsThPr=get_val("select EsThPr from ExamSub where EsId='$ArrayPartId[$SingleIndex]' limit 1","EsThPr");
        $EsName=get_val("select CdDesc from codes where CdType='part' and CdCode='$EsThPr' limit 1","CdDesc");
        $SubjectName=$SubjectName." | ".$EsName;
    }
    if($ArrayHeadId[$SingleIndex]!='')
    { 
        $ChildEsIdString=$ChildEsIdString."|".$ArrayHeadId[$SingleIndex];
        $EsThPr=get_val("select EsThPr from ExamSub where EsId='$ArrayHeadId[$SingleIndex]' limit 1","EsThPr");
        $EsName=get_val("select CdDesc from codes where CdType='EHIH' and CdCode='$EsThPr' limit 1","CdDesc");
        $SubjectName=$SubjectName." | ".$EsName;
    }
    if($ArrayPaperId[$SingleIndex]!='')
    { 
        $ChildEsIdString=$ChildEsIdString."|".$ArrayPaperId[$SingleIndex]; 
        $EsName=get_val("select EsName from ExamSub where EsId='$ArrayPaperId[$SingleIndex]' limit 1","EsName");
        $SubjectName=$SubjectName." | ".$EsName;
    }
    if($ArraySection[$SingleIndex]!='')
    { 
        $ChildEsIdString=$ChildEsIdString."|".$ArraySection[$SingleIndex];
        $EsName=get_val("select EsName from ExamSub where EsId='$ArraySection[$SingleIndex]' limit 1","EsName");
        $SubjectName=$SubjectName." | ".$EsName;
    }
    if($ArraySubSection[$SingleIndex]!='')
    { 
        $ChildEsIdString=$ChildEsIdString."|".$ArraySubSection[$SingleIndex]; 
        $EsName=get_val("select EsName from ExamSub where EsId='$ArraySubSection[$SingleIndex]' limit 1","EsName");
        $SubjectName=$SubjectName." | ".$EsName;
    }
    $ChildEsIdString=$ChildEsIdString."|";
    
    $ChkDupli=get_val("select AutoId from ChkAppMarksHead where FacId='$sel_faculty' and CfCoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$SubId' and EsIdComb='$ChildEsIdString' limit 1","AutoId");
    if($ChkDupli=="")
    {
        $SqlChkAppMarksHead="insert into ChkAppMarksHead (`FacId`, `CfCoId`, `BrId`, `EmId`, `EsId`, `EsIdComb`, `EsNameComb`) values ('$sel_faculty', '$sel_course', '$sel_branch', '$EmId', '$SubId', '$ChildEsIdString', '$SubjectName')";
        $ResChkAppMarksHead=fexecute($SqlChkAppMarksHead);
    }
}

$SqlChkAppMarksHead1="select * from ChkAppMarksHead where FacId='$sel_faculty' and CfCoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId'";
$ResChkAppMarksHead1=fexecute($SqlChkAppMarksHead1);
while($Data=farray_fetch($ResChkAppMarksHead1))
{
    extract($Data);
    $lineData = array($AutoId, $FacultyName, $CourseName, $BranchName, $ExamName, $EsNameComb);
    fputcsv($fp, $lineData, $delimiter);
}
//move back to beginning of file
fseek($fp, 0);
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename='.$file_name.'.csv');
header('Pragma: no-cache');
header('Expires: 0'); 

//output all remaining data on a file pointer
fpassthru($fp);
?>
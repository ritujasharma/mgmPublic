<?php
ini_set ( 'max_execution_time', 1200000); 
$JqueryInclude='1'; 
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");

extract($_POST);


header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=RegistrationList.xls");  
header("Pragma: no-cache");  
header("Expires: 0"); 
?>
<?
$GetSession=get_val("select SnYear from Sessions where SnNo='$sel_session' limit 1","SnYear"); 
$GetExamination=get_val("select ExmFullName from CtDefExam where ExmId='$ExmId' limit 1","ExmFullName"); 
$GetFaculty=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty' limit 1","FcDesc"); 
$GetCourse=get_val("select CoName from Courses where CfCoId='$sel_course' limit 1","CoName");
$GetBranch=get_val("select branch_name from branch where CfBrId='$sel_branch' limit 1","branch_name");
$GetExam=get_val("select EmName from Exams where EmId='$EmId' limit 1","EmName");
$GetClg=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");

?>
<table class="Table" Border="1">
    <thead>
        <tr>
            <th>Academic Year</th>
            <th>Name of Examination </th>
            <th>Faculty </th>
            <th>Course</th>
            <th>Branch</th>
            <th>Exam</th>
            <th colspan="2">College Name</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <th><?= $GetSession?></th>
            <th><?= $GetExamination?></th>
            <th><?= $GetFaculty?></th>
            <th><?= $GetCourse?></th>
            <th><?= $GetBranch?></th>
            <th><?= $GetExam?></th>
            <th colspan="2"><?= $GetClg?></th>
        </tr>
        <tr>
        </tr>
    </tbody>
</table>

</table>
<table class="table" border="1">
    <thead>
        <tr>
            <th>Sr. No.</th>
            <th>PRN No.</th>
            <th>Student Name</th>
            <th>Gender</th>
            <th>Date Of Birth</th>
            <th>Mobile No.</th>
            <th>Email Id</th>
            <th>Aadhaar</th>
        </tr>
    </thead>
    <tbody>
        <?
        if($_SESSION['CgId'])
        {
         $sel_college=$CgId;
     }
     ?><script>$(".abc").hide();</script><?
     if($EmId=='' and $sel_course!='')
     {
        ?><script>$(".abc").show();</script><?
        $CoCode=get_val("select CoCode from Courses where CfCoId='$sel_course' limit 1","CoCode");
        $SqlICR="select * from icrregnforms where CoCode='$CoCode' order by Mobile";
    }
    elseif($EmId!=''and $sel_course!='') {
        $SqlICR="select * from icrregnforms where EmId='$EmId' and CgId='$sel_college' order by Mobile desc";
    }
    $ResICR=fexecute($SqlICR);
    $count=$Complete=$Pending=0;
    while($DataICR=farray_fetch($ResICR))
    {
        extract($DataICR);
        $StudName=$CfLastName." ".$Name." ".$Father;
        if(PARAM_CONFIG_MODE=='MGM')
        {
            $StudName=$Name;
            if($_SESSION['CgId'])
            {
                $EMail="-";
                $password="-";
            }
        }
        elseif(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
        {
            $StudName=$FullName;
        }
        if($Sex=="F"){ $Sex="Female"; }
        elseif($Sex=="M"){ $Sex="Male"; }
        if($Mobile=='' and $EMail==''){ $Pending++; $EMail=$Mobile="<font color='red'>Pending</font>";}
        elseif($Mobile!='' or $EMail!=''){ $Complete++; }
        ?>
        <tr>
            <td><? echo ++$count; ?></td>
            <td style="mso-number-format:'@';"><? echo $RgNo; ?></td>
            <td style="mso-number-format:'@';"><? echo $StudName; ?></td>
            <td style="mso-number-format:'@';"><? echo $Sex; ?></td>
            <td style="mso-number-format:'@';"><? echo $BirthDate; ?></td>
            <td style="mso-number-format:'@';"><? echo $Mobile; ?></td>
            <td style="mso-number-format:'@';"><? echo $EMail; ?></td>
            <td style="mso-number-format:'@';"><? echo $Aadhar; ?></td>
        </tr>
        <?
    }
    ?>
</tbody>
</table>

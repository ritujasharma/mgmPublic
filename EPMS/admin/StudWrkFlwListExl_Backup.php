<?php
ini_set ( 'max_execution_time', 1200000); 
$JqueryInclude='1'; 
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);
$SnName=GetSnName($sel_session);
$EmName=GetEmName($EmId);
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$CoName=GetMasterName("Courses",$sel_course);
$ExmName=GetExmName($ExmId);
$CgName=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");
$BrName=GetMasterName("branch",$sel_branch);

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=SubjectWiseTeacherList.xls");  
header("Pragma: no-cache");  
header("Expires: 0"); 


echo '<table border="1" width="100%" style="border-collapse: collapse;">
        <tr>
            <td colspan="17"><b><h3> '.UNIVERSITY_NAME_HALLTICKET.'</h3></b></td>
        </tr>
        <tr>
            <td colspan="17"><b><h3> Pre Exam Data </h3></b></td>
        </tr>
        <tr>
            <td colspan="8"><b>Academic Year : </b>'.$SnName.'</td>
            <td colspan="9"><b>Name of Examination : </b>'.$ExmName.'</td>
        </tr>
        <tr>
            <td colspan="8"><b>Faculty : </b>'.$faculty_name.'</td>
            <td colspan="9"><b>Course : </b>'.$CoName.'</td>
        </tr>
        <tr>
            <td colspan="8"><b>Branch : </b>'.$BrName.'</td>
            <td colspan="9"><b>Exam : </b>'.$EmName.'</td>
        </tr> 
         <tr>
            <td colspan="17"><b>College : </b>'.$CgName.'</td>
        </tr>
</table>';
$ConditionCgId="";
if($_SESSION['CgId']!=""){
    $CgId=$_SESSION['CgId'];
    $ConditionCgId=" and CgId='$CgId'";
}
else
{
    $CgId=$sel_college;
    if($CgId!="")
    {
        $ConditionCgId=" and CgId='$CgId'";
    }
}
$SqlColleges="select CgName, CgId from Colleges where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from cocolleges where CfCoId='$sel_course') and CfCgAffTo='1' ORDER BY CgName REGEXP '^[A-Za-z]+$' ,CAST(CgName as SIGNED INTEGER) ,CAST(REPLACE(CgName,'-','')AS SIGNED INTEGER) ,CgName";
$ResultSqlColleges=fexecute($SqlColleges);
unset($ArrCgName);unset($ArrCgId);
while($DataColleges=farray_fetch($ResultSqlColleges))
{
    $ArrCgName[]=$DataColleges['CgName'];
    $ArrCgId[]=$DataColleges['CgId'];
}

$SqlExamSub="select EsName,EsId,EsCode from ExamSub where EsEmId='$EmId'";
$ResultSqlExamSub=fexecute($SqlExamSub);
unset($ArrEsName);unset($ArrEsId);unset($ArrEsCode);
while($DataExamSub=farray_fetch($ResultSqlExamSub))
{
    $ArrEsName[]=$DataExamSub['EsName'];
    $ArrEsId[]=$DataExamSub['EsId'];
    $ArrEsCode[]=$DataExamSub['EsCode'];
}

if($sel_course!='' and PARAM_CONFIG_MODE=="MGM")
{
    $Condition=" and EmId IN (select EmId from Exams where CfCoId='$sel_course')";
}
if($EmId!='')
{
    $Condition=" and EmId='$EmId'";
}
if($Condition!='')
{
    $sql="select RgNo, Extra1, FormStat, CgId, EmId from CtStuWrkFlwElgMaster where SnNo='$m_sel_session' and ExmId='$ExmId' and WrkFlwId='$sel_workflow_type' and ElgStat='1' $ConditionCgId $Condition order by CgId, EmId";
    $Result=fexecute($sql);
}
?>
<table border="1" width="100%" style="border-collapse: collapse;">
    <thead repeat_header="1">
    <tr>
 	<td width="8%"> <b>Sr No</b></td>
 	<td align="center" ><b>PR No</b></td>
 	<td ><b>FIRST Name</b></td>
 	<td ><b>Middle Name</b></td>
 	<td ><b>LAST Name</b></td>
 	<td ><b>Mother FIRST Name</b></td>
 	<td ><b>Category</b></td>
 	<td ><b>Gender</b></td>
 	<td ><b>College/Study Center Code</b></td>
 	<td ><b>College/Study Center Name</b></td>
 	<td ><b>Exam Appearance TYPE</b></td>
    <td align="center" ><b>Seat No</b></td>
 	<td ><b>Center Code</b></td>
 	<td ><b>Center Name</b></td>
 	<td ><b>Venue Code</b></td>
 	<td ><b>Venue Name</b></td>
 	<td ><b>Subjects</b></td>
 	</tr>
 </thead>
<tbody>
        <?
        $AdmFormFilled=0; $AdmFormNotFilled=0;
        $ExamFormFilled=0; $ExamFormFeePaid=0; $ExamFormApproved=0; $ExamFormFeePend=0;
        while($Data=farray_fetch($Result))
        {
            extract($Data);
            unset($EsNameArr);
            unset($SubjectArr);
            $EsNamesPipe='';
            $EmName=get_val("select EmName from Exams where EmId='$EmId' limit 1","EmName");
            $SubjectArr=array_filter(explode('|',$Extra1));
            foreach($SubjectArr as $EsId)
            {
                $KeyEsId=array_search($EsId,$ArrEsId);
                $EsNameArr[]=$ArrEsCode[$KeyEsId] ."-" .$ArrEsName[$KeyEsId];
                //$EsNameArr[]=get_val("select EsName from ExamSub where EsId='$EsId' limit 1","EsName");
            }
            $EsNamesPipe=implode(" <font color='red'><b>|</b></font> ",$EsNameArr);

            if($sel_workflow_type=="2") 
            {
                if($FormStat=='1') 
                {
                    $Status="<font color='green'><b>Admission Form Filled</b></font>"; $AdmFormFilled++;
                }else
                {
                    $Status="<font color='red'><b>Admission Form Not Filled</b></font>"; $AdmFormNotFilled++;
                }
                $AdmForm++;
            }
            elseif($sel_workflow_type=="3") 
            {
                $EfRollNo=get_val("select EfRollNo from ExamForms where SnNo='$m_sel_session' and ExmId='$ExmId' and EfEmId='$EmId' and EfRgId='$RgNo' limit 1","EfRollNo");
                $Status=get_val("select EfPayStat from ExamForms where SnNo='$m_sel_session' and ExmId='$ExmId' and EfEmId='$EmId' and EfRgId='$RgNo' limit 1","EfPayStat");
                
                if($FormStat=='1' and $Status=='N')
                {
                    $Status='<font color="green"><b>Form Filled</b></font>'; $ExamFormFilled++;
                }
                elseif($Status=='S' and $FormStat=='1')
                { 
                    $Status='<font color="blue"><b>Paid By Student</b></font>'; $ExamFormFeePaid++; $ExamFormFilled++;
                }
                elseif($Status=='E' and $FormStat=='1')
                { 
                    $Status='<font color="green"><b>Approved By Admin</b></font>'; $ExamFormApproved++; $ExamFormFeePaid++; $ExamFormFilled++;
                }
                elseif($Status=='' and $FormStat=='1')
                { 
                    $Status='<font color="red"><b>Payment Pending</b></font>'; $ExamFormFeePend++; $ExamFormFilled++;
                }
                else
                {
                    $Status='<font color="red"><b>Form Not Filled</b></font>';
                }
                
                if($Extra1==''){ $Status='<font color="red"><b>Not Eligible</b></font>'; }
                $ExamForm++;
            }
            elseif($sel_workflow_type=="5") 
            {
                $EfRollNo=get_val("select EfRollNo from ExamForms where SnNo='$m_sel_session' and ExmId='$ExmId' and EfEmId='$EmId' and EfRgId='$RgNo' limit 1","EfRollNo");
                $Status='<font color="green"><b>Generated</b></font>';
            }

            if(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
            {
                $NameColumns="FullName";
            }
            else
            {
                $NameColumns="concat(Name,' ',Father,' ',CfLastName)";
            }
            $Sqlicrregnforms="select $NameColumns as Name, Cate, Sex, CgCode, CgId from icrregnforms where RgNo='$RgNo' and CfCoId='$sel_course' limit 1";
            $Resulticrregnforms=fexecute($Sqlicrregnforms);
            $Dataicrregnforms=farray_fetch($Resulticrregnforms);
            extract($Dataicrregnforms);
            $KeyCgId=array_search($CgId,$ArrCgId);
            $CgName=$ArrCgName[$KeyCgId];

        ?>
        <tr>
            <td style="text-align:center"><?echo ++$Count;?></td>
            <td align="center" style="mso-number-format:'@';"><? echo $RgNo; ?></td>
            <td ><? echo $Name; ?></td>
            <td ><? echo $Father; ?></td>
            <td><? echo $CfLastName; ?></td>
            <td ><? echo $Mother; ?></td>
            <td ><? if($Cate=='R'){ echo "Regular";} else{ echo "Repeater";}?></td>
            <td ><? if($Sex=='M'){ echo "Male";} else{ echo "FeMale";}?></td>
            <td ><? echo $CgCode; ?></td>
            <td ><? echo $CgName; ?></td>
            <td ></td>
            <td style="mso-number-format:'@';" align="center"><? echo $EfRollNo; ?></td>
            <td ></td>
            <td ></td>
            <td ></td>
            <td ></td>
            <td ><? echo $EsNamesPipe; ?></td>

        </tr>
        <? 
    } ?>
</table>

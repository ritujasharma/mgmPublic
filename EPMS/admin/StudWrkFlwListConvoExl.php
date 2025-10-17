<?php
require_once("../shared/shared_files.php");
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=ConvocationData_".rand().".xls");  
header("Pragma: no-cache");  
header("Expires: 0");
$AcadSesName=GetSnName($sel_session);
$ExmName=GetExmName($ExmId);
$FacName=GetMasterName('Faculty',$sel_faculty);
$CgName=GetMasterName('Colleges',$sel_college);
$CoName=GetMasterName('Courses',$sel_course);
$BrName=GetMasterName('branch',$sel_branch);
$EmName=GetMasterName('Exams',$EmId);
$HeaderColspan=9;
?>
<table border='1'>
    <tr><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center;color:green;">Academic Session : <? echo $AcadSesName; ?></th></tr>
    <tr><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center;color:green;">Name of Examination : <? echo $ExmName; ?></th></tr>
    <tr><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center;color:green;">Faculty : <? echo $FacName; ?></th></tr>
    <tr><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center;color:green;">College : <? echo $CgName;?></th></tr>
    <tr><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center;color:green;">Course : <? echo $CoName;?></th></tr>
    <tr><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center;color:green;">Branch : <? echo $BrName;?></th></tr>
    <tr><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center;color:green;">Exam : <? echo $EmName;?></th></tr>
    <tr><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center;color:green;">Examination Passed Student Information List</th></tr>
</table>
<br>
<br>
<?
if($_SESSION['CgId']!="")
{
    $CgId=$_SESSION['CgId'];
}
else
{
	$CgId=$sel_college;
}

if(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
{
    $NameColumns="FullName";
}
elseif(PARAM_CONFIG_MODE=='MGM')
{
    $NameColumns="Name";
}
else
{
    $NameColumns="concat(Name,' ',Father,' ',CfLastName)";
}
$sql="select a.EfRgId, a.EfRollNo, $NameColumns as Name, b.CfIsProv, b.Mobile, b.EMail, b.Sex, b.BirthDate from ExamForms as a inner join icrregnforms as b on a.EfRgId=b.RgNo and  a.EfFormNo=b.FormNo where a.EfEmId='$EmId' and a.EfCgId='$CgId' and a.ExmId='$ExmId' and a.EfResult='P'";
$Result=fexecute($sql);
?>
<table border='1'>
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th style="text-align:left">PR No.</th>
            <th style="text-align:left">Seat No.</th>
            <th style="text-align:left">Candidate Name</th>
            <th style="text-align:left">Father Name</th>
            <th style="text-align:left">Mother Name</th>
            <th style="text-align:left">Date of Birth</th>
            <th style="text-align:left">Mobile No.</th>
            <th style="text-align:left">Email Id</th>
			<th style="text-align:center">Gender</th>
        </tr>
    </thead>
    <tbody>
        <?
        while($Data=farray_fetch($Result))
        {
            extract($Data);
            $PROV_PRN_IDENTIFIER='';
            if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
            {
                $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
            }
        ?>
        <tr>
            <td style="text-align:center"><?echo ++$Count;?></td>
            <td nowrap style="mso-number-format:'@';text-align:left"><? echo $PROV_PRN_IDENTIFIER.$EfRgId; ?></td>
            <td nowrap style="mso-number-format:'@';text-align:left"><? echo $EfRollNo; ?></td>
            <td nowrap style="mso-number-format:'@';text-align:left"><? echo $Name; ?></td>
            <td nowrap style="mso-number-format:'@';text-align:left"><? echo $Father; ?></td>
            <td nowrap style="mso-number-format:'@';text-align:left"><? echo $Mother; ?></td>
            <td nowrap style="mso-number-format:'@';"><? echo date("d/m/Y", strtotime($BirthDate)); ?></td>
            <td nowrap style="mso-number-format:'@';"><? echo $Mobile; ?></td>
            <td nowrap style="mso-number-format:'@';"><? echo $EMail; ?></td>
			<td style="text-align:center"><? echo $Sex; ?></td>
        </tr>
        <? 
        } ?>
    </tbody>
</table>
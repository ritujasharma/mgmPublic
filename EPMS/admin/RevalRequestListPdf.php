<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',5,5,55,25,15,10);
$mpdf->SetDisplayMode('fullpage');
require_once("../shared/shared_files.php");
$CfFcId=$_SESSION['CfFcId'];
if($_SESSION['CgId']!="")
{
    $CgId=$_SESSION['CgId'];
}
else
{
	$CgId=$sel_college;
}

$SqlRevalTypes="select CdDesc, CdId from codes where CdType='REVAL' order by CdSeq";
$ResRevalTypes=fexecute($SqlRevalTypes);
while($GetRevalTypes=farray_fetch($ResRevalTypes))
{
    extract($GetRevalTypes);
    $ArrOfCdDesc[]=$CdDesc;
    $ArrOfCdId[]=$CdId;
}

$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$ShId=GetShId($sel_session,$ExmId,$EmId);
if($_SESSION['CgId']==""){
    $CgId=$sel_college;
}
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>Revluation Report</h4></td>
</tr>
</tbody>
</table>
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td><b>Academic Year: </b>'.$SnName.'</td>
    <td><b>Name Of Examination: </b>'.$ExmName.'</td>
</tr>
<tr>
    <td><b>Course: </b>'.$CoName.'</td>
    <td><b>Branch: </b>'.$BrName.'</td>
</tr>
<tr>
    <td><b>Exam : </b>'.$EmName.'</td>
    <td><b>Exam : </b>'.$EmName.'</td>
</tr>
</tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="80%" align="left" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
        <td width="20%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
     </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>
<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:10px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
<table border="1" width="100%" style="border-collapse:collapse;margin-top:25px !important;">
    <thead>
        <tr>
            <th nowrap style="text-align:center" rowspan='2'>Sr. No.</th>
            <th nowrap style="text-align:center" rowspan='2'>Subject Code</th>
            <th nowrap style="text-align:left" rowspan='2'>Subject Name</th>
            <th nowrap style="text-align:left" rowspan='2'>Head Name</th>
            <th nowrap style="text-align:center" rowspan='2'>PR No.</th>
            <th nowrap style="text-align:center" rowspan='2'>Seat No.</th>
            <th nowrap style="text-align:left" rowspan='2'>Student Name</th>
            <th nowrap style="text-align:center" colspan='4'>After Revaluation</th>
            <th nowrap style="text-align:center" colspan='4'>Before Revaluation</th>
        </tr>
        <tr>
            <th nowrap style="text-align:center">Marks Obt.</th>
            <th nowrap style="text-align:center">Entry By</th>
            <th nowrap style="text-align:center">Entry Date</th>
            <th nowrap style="text-align:center">IP Address</th>
            <th nowrap style="text-align:center">Marks Obt.</th>
            <th nowrap style="text-align:center">Entry By</th>
            <th nowrap style="text-align:center">Entry Date</th>
            <th nowrap style="text-align:center">IP Address</th>
        </tr>
    </thead>
    <tbody>
    <?
        $SqlRevalStud="select a.RgNo, b.EsId, b.ChildEsId from CtStuRevalRequest as a inner join CtStuRevalReqChild as b on a.RevalId=b.RevalId where a.ExmId='$ExmId' and a.EmId='$EmId' and a.CgId='$CgId' and b.EntryStat='1' and b.EntryFlag='E' and a.EntryStat='1' and a.EntryFlag='E' and b.ReqFor='3' order by b.ChildEsId";
        $ResRevalStud=fexecute($SqlRevalStud);
        while($GetRevalStud=farray_fetch($ResRevalStud))
        {
            extract($GetRevalStud);
            if(!in_array($RgNo,$ArrOfRgNo))
            {
                $Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName, CfIsProv from icrregnforms where RgNo='$RgNo' and CfCoId='$sel_course' limit 1";
                $ResQueryicrregnforms=fexecute($Queryicrregnforms);
                $DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
                $StudName=$DataQueryicrregnforms['FullName'];
                $CfIsProv=$DataQueryicrregnforms['CfIsProv'];
                $PROV_PRN_IDENTIFIER='';
                
                if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
                {
                    $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
                }

                $ArrOfRgNo[]=$RgNo;
                $ArrOfRgName[]=$StudName;
            }
            elseif(in_array($RgNo,$ArrOfRgNo))
            {
                $StudName=$ArrOfRgName[array_search($RgNo,$ArrOfRgNo)];
            }

            if(!in_array($EsId,$ArrOfEsId))
            {
                $SqlExamSub="select EsName, EsCode from ExamSub where EsId='$EsId' and EntryStat='1' limit 1";
                $ResExamSub=fexecute($SqlExamSub);
                $GetExamSub=farray_fetch($ResExamSub);
                extract($GetExamSub);
                $ArrOfEsId[]=$EsId;
                $ArrOfEsName[]=$EsName;
                $ArrOfEsCode[]=$EsCode;
            }
            elseif(in_array($EsId,$ArrOfEsId))
            {
                $EsName=$ArrOfEsName[array_search($EsId,$ArrOfEsId)];
                $EsCode=$ArrOfEsCode[array_search($EsId,$ArrOfEsId)];
            }

            if(!in_array($RgNo,$ArrOfEfRgId))
            {
                $EfRollNo=get_val("select EfRollNo from ExamForms where EfRgId='$RgNo' and ExmId='$ExmId' and EfEmId='$EmId' limit 1","EfRollNo");
                $ArrOfEfRollNo[]=$EfRollNo;
                $ArrOfEfRgId[]=$RgNo;
            }
            elseif(in_array($RgNo,$ArrOfEfRgId))
            {
                $EfRollNo=$ArrOfEfRollNo[array_search($RgNo,$ArrOfEfRgId)];
            }

            if(!in_array($ChildEsId,$ArrOfChildEsId))
            {
                $ChildEsName=GetHeaderName($ChildEsId,$Var,'1');
                $ArrOfChildEsId[]=$ChildEsId;
                $ArrOfChildEsName[]=$ChildEsName;
            }
            elseif(in_array($ChildEsId,$ArrOfChildEsId))
            {
                $ChildEsName=$ArrOfChildEsName[array_search($ChildEsId,$ArrOfChildEsId)];
            }

            $SqlMarksBeforeReval="select ObtMarks, PassMarks, MaxMarks, EntryUser, EntryTime, IpAddress, MacAddress from CtStuMarksMaster where RgNo='$RgNo' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and ChildEsId='$ChildEsId' and IsReval='1' order by MarksId desc limit 1";
            $ResMarksBeforeReval=fexecute($SqlMarksBeforeReval);
            $GetMarksBeforeReval=farray_fetch($ResMarksBeforeReval);
            extract($GetMarksBeforeReval);

            $SqlMarksAfterReval="select ObtMarks as RevObtMarks, EntryUser as RevEntryUser, EntryTime as RevEntryTime, IpAddress as RevIpAddress, MacAddress as RevMacAddress from CtStuMarksMasterPreReval where RgNo='$RgNo' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and ChildEsId='$ChildEsId' order by MarksId desc limit 1";
            $ResMarksAfterReval=fexecute($SqlMarksAfterReval);
            $GetMarksAfterReval=farray_fetch($ResMarksAfterReval);
            extract($GetMarksAfterReval);

            if(!in_array($EntryUser,$ArrOfUserId))
            {
                $UserName1=get_val("select uname from CtLogin where login_id='$EntryUser' limit 1","uname");
                $ArrOfUserName[]=$UserName1;
                $ArrOfUserId[]=$EntryUser;
            }
            elseif(in_array($EntryUser,$ArrOfUserId))
            {
                $UserName1=$ArrOfUserName[array_search($EntryUser,$ArrOfUserId)];
            }

            if(!in_array($RevEntryUser,$ArrOfUserId))
            {
                $UserName2=get_val("select uname from CtLogin where login_id='$RevEntryUser' limit 1","uname");
                $ArrOfUserName[]=$UserName2;
                $ArrOfUserId[]=$RevEntryUser;
            }
            elseif(in_array($RevEntryUser,$ArrOfUserId))
            {
                $UserName2=$ArrOfUserName[array_search($RevEntryUser,$ArrOfUserId)];
            }
            ?>
            <tr>
                <td nowrap style="text-align:center"><? echo ++$Counter; ?></td>
                <td nowrap style="text-align:center"><? echo $EsCode; ?></td>
                <td nowrap style="text-align:left"><? echo $EsName; ?></td>
                <td nowrap style="text-align:left"><? echo implode(" ",$ChildEsName); ?></td>
                <td nowrap style="text-align:center"><? echo $PROV_PRN_IDENTIFIER.$RgNo; ?></td>
                <td nowrap style="text-align:center"><? echo $EfRollNo; ?></td>
                <td nowrap style="text-align:left"><? echo $StudName; ?></td>
                <td nowrap style="text-align:center"><? echo $ObtMarks; ?></td>
                <td nowrap style="text-align:center"><? echo $UserName1; ?></td>
                <td nowrap style="text-align:center"><? echo $EntryTime; ?></td>
                <td nowrap style="text-align:center"><? echo $IpAddress; ?></td>
                <td nowrap style="text-align:center"><? echo $RevObtMarks; ?></td>
                <td nowrap style="text-align:center"><? echo $UserName2; ?></td>
                <td nowrap style="text-align:center"><? echo $RevEntryTime; ?></td>
                <td nowrap style="text-align:center"><? echo $RevIpAddress; ?></td>
            </tr>
            <?
        }
    ?>
    </tbody>
</table>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>

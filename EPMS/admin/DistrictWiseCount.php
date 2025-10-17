<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=DistricWiseStat.xls");  
header("Pragma: no-cache");  
header("Expires: 0");

$SnName=GetSnName($sel_session);
?>
<html>
<head>
<style type="text/css">
table thead tr {

}
table thead th {
font-size:12px;
padding:3px !important;
padding-left:05px !important;
}
table tbody td {
font-size:12px;
padding:2px !important;
padding-left:05px !important;
}
</style>
</head>
<body>
<h4> <?echo UNIVERSITY_NAME_HALLTICKET;?></h4>

<h4>Districtwise Admissions submitted for [Academic Year <?echo $SnName;?>]</h4>
<br>
<table border="1" style="border-collapse: collapse;">
<thead>
    <th style="text-align:left;">Sr No.</th>
    <th style="text-align:center;">District</th>
    <th style="text-align:center;">Taluka</th>
    <th style="text-align:center;">College Code</th>
    <th style="text-align:center;">College Name</th>
    <th style="text-align:center;">Course Code</th>
    <th style="text-align:center;">Course Name</th>
    <th style="text-align:center;">Part</th>
    <th style="text-align:center;">Term</th>
    <th style="text-align:center;">Total Intake Capacity</th>
    <th style="text-align:center;">Total Admissions submitted</th>
    <th style="text-align:center;">Eligible</th>
    <th style="text-align:center;">Not Eligible</th>
    <th style="text-align:center;">Invoice Generation Count</th>
    <th style="text-align:center;">Invoice Paid Count</th>

</thead>
<tbody>
<?
$SqlClg="select distinct(a.CgCoBrKey), a.CCgCode, a.CfCgId, a.CfBrId, a.CfIntkLvl, a.CCoCode, a.CfCoId, a.Intake from cocolleges as a inner join Courses as b where a.SnNo='$sel_session' and b.EntryStat='1'";
$ResultClg=fexecute($SqlClg);
$sr_no=1;
while($GetResult=farray_fetch($ResultClg))
{
    extract($GetResult);
    $DistrictName=get_val("select DsName from Colleges where CgId='$CfCgId' limit 1","DsName");
    $TalukaName=get_val("select TnName from Colleges where CgId='$CfCgId' limit 1","TnName");
    $CollageName=get_val("select CgName from Colleges where CgId='$CfCgId'","CgName");
    $CourseName=get_val("select CoName from Courses where CfCoId='$CfCoId'","CoName");
    $TermName=get_val("select EmName from Exams where CfBrId='$CfBrId'","EmName");
    $EmId=get_val("select EmId from Exams where CfBrId='$CfBrId'","EmId");
    $AdmConfirm=get_val("select count(AfId) as AfIdCnt from CtAdmsnForm where SnNo='$sel_session' and CgId='$CfCgId' and CfCoId='$CfCoId' and CfBrId='$CfBrId'  limit 1","AfIdCnt");

    $TotEligible=get_val("select count(AfId) as Eligibl from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo where a.SnNo='$sel_session' and a.CgId='$CfCgId' and a.RgNo!='' and b.CfApprovStat='H' and a.CfBrId='$sel_branch' limit 1","Eligibl");

    $NotEligible= $AdmConfirm- $TotEligible;
    //$TotEligible=get_val("select count(AfId) as Eligibl from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo where a.SnNo='$sel_session' and  a.RgNo!='' and b.CfApprovStat='H'  limit 1","Eligibl");
   // $NotEligible=$AdmConfirm-$TotEligible;

        $AdmFeesInvChIdGen="select AdmFeesInvChAppNo from AdmFeesInvoiceChild where AdmFeesInvMId in (select AdmFeesInvMId from AdmFeesInvoiceMaster where AdmFeesInvSnNo='$sel_session' and AdmFeesInvEmId='$EmId' and AdmFeesInvCgId='$CfCgId' and AdmFeesInvGenStat='1')";
        $ResAdmFeesInvChId=fexecute($AdmFeesInvChIdGen);
        unset($AllArray);
        while($GetResAdmFeesInvChId=farray_fetch($ResAdmFeesInvChId))
        {
            extract($GetResAdmFeesInvChId);

            $ExplodeInvChAppNo = array_filter(explode('|',$GetResAdmFeesInvChId['AdmFeesInvChAppNo']));
            foreach($ExplodeInvChAppNo as $SingleArray)
            {
                $AllArray[]=$SingleArray;
            }


        }

        $AdmFeesInvChIdProcess="select AdmFeesInvChAppNo from AdmFeesInvoiceChild where AdmFeesInvMId in (select AdmFeesInvMId from AdmFeesInvoiceMaster where AdmFeesInvSnNo='$sel_session'  and AdmFeesInvEmId='$EmId' and AdmFeesInvCgId='$CfCgId' and AdmFeesInvGenStat='1' and AdmFeesInvPayStat='1')";
        $ResAdmFeesInvChIdProcess=fexecute($AdmFeesInvChIdProcess);
        unset($AllArrayProcess);
        while($GetResAdmFeesInvChIdProcess=farray_fetch($ResAdmFeesInvChIdProcess))
        {
            extract($GetResAdmFeesInvChIdProcess);

            $ExplodeInvChAppNoPr = array_filter(explode('|',$GetResAdmFeesInvChIdProcess['AdmFeesInvChAppNo']));
            foreach($ExplodeInvChAppNoPr as $SingleArray1)
            {
                $AllArrayProcess[]=$SingleArray1;
            }
        }

        $InvoceGen=count($AllArray);
        $InvoceProcess=count($AllArrayProcess);

    ?>
        <tr>
        <td  style="padding-left:15px;"><?php echo $sr_no++; ?></td>
        <td  style="padding-left:15px;"><?php echo $DistrictName; ?></td>
        <td  style="padding-left:15px;"><?php echo $TalukaName; ?></td>
        <td  style="padding-left:15px;"><?php echo $CCgCode; ?></td>
        <td  style="padding-left:15px;"><?php echo $CollageName; ?></td>
        <td  style="padding-left:15px;"><?php echo $CCoCode; ?></td>
        <td  style="padding-left:15px;"><?php echo $CourseName; ?></td>
        <td  style="padding-left:15px;"><?php //echo $PartName; ?></td>
        <td  style="padding-left:15px;"><?php echo $TermName; ?></td>
        <td align="center" style="padding-left:30px;"><?php echo $Intake; ?></td>
        <td align="center" style="padding-left:30px;"><?php echo $AdmConfirm; ?></td>
        <td align="center" style="padding-left:30px;"><?php echo $TotEligible; ?></td>
        <td align="center" style="padding-left:30px;"><?php echo $NotEligible; ?></td>
        <td align="center" style="padding-left:30px;"><?php echo $InvoceGen; ?></td>
        <td align="center" style="padding-left:30px;"><?php echo $InvoceProcess; ?></td>
        </tr>
    <?
}
?>
</tbody>
</table>

</body>
</html>
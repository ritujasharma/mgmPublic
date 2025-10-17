<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=CollegeCourseWiseStat.xls");  
header("Pragma: no-cache");  
header("Expires: 0");

$SnName=GetSnName($sel_session);
$FacName=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$EmName=GetEmName($EmId);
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
<table border="0" style="border-collapse: collapse;">
<thead>
    <tr>
        <td align="left">Academic Year :  <?echo $SnName;?></td>
    </tr>
    <tr>
        <td align="left">Faculty : <?echo $FacName;?></td>
    </tr>
    <tr>
        <td align="left">Course : <?echo $CoName;?></td>
    </tr>
    <tr>
        <td align="left">Branch : <?echo $BrName;?></td>
    </tr>
    <tr>
        <td align="left">Course Part : <?echo $EmName;?></td>
    </tr>
</thead>
</table>

<br><br>
<table border="1" style="border-collapse: collapse;">
<thead>
<th style="text-align: center">Sr No</th>
<th align="center" >College Code</th>
<th style="text-align: left" width="25%">College Name</th>
<th align="center">Intake</th>
<th align="center">Admissions confirmed</th>
<th align="center">Total Eligibility Processed</th>
<th align="center">Eligibility not Processed</th>
<th align="center">Invoice Generated</th>
<th align="center">Invoice Processed</th>
<th align="center">Invoice not processed</th>
</thead>
<tbody>
<?
    $SqlClg="select distinct(a.CgCoBrKey), a.CCgCode, a.CfCgId, a.CfBrId, a.CfIntkLvl, a.CCoCode, a.CfCoId, a.Intake from cocolleges as a inner join Courses as b where a.CfCoId=b.CfCoId and b.CfFcId='$sel_faculty' and a.CfBrId in (select CfBrId from Exams where EmId='$EmId') and b.EntryStat='1'";
    $Result=fexecute($SqlClg);
    $sr_no=1;
    while($GetResult=farray_fetch($Result))
    {
        extract($GetResult);
        $clg_name=get_val("select CgName from Colleges where CgId='$CfCgId'","CgName");
        $AdmConfirm=get_val("select count(AfId) as AfIdCnt from CtAdmsnForm where SnNo='$sel_session' and ExmId='$ExmId' and CfCoId='$sel_course' and CgId='$CfCgId' and CfBrId='$sel_branch' and EmId='$EmId' limit 1","AfIdCnt");

        $TotEligible=get_val("select count(AfId) as Eligibl from CtAdmsnForm as a inner join icrregnforms as b on a.RgNo=b.RgNo where a.SnNo='$sel_session' and a.CgId='$CfCgId' and a.RgNo!='' and b.CfApprovStat='H' and a.CfBrId='$sel_branch' and a.EmId='$EmId'  limit 1","Eligibl");

        $NotEligible=$AdmConfirm-$TotEligible;

        $AdmFeesInvChIdGen="select AdmFeesInvChAppNo from AdmFeesInvoiceChild where AdmFeesInvMId in (select AdmFeesInvMId from AdmFeesInvoiceMaster where AdmFeesInvSnNo='$sel_session' and AdmFeesInvExmId='$ExmId' and AdmFeesInvEmId='$EmId' and AdmFeesInvCgId='$CfCgId' and AdmFeesInvGenStat='1')";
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

        $AdmFeesInvChIdProcess="select AdmFeesInvChAppNo from AdmFeesInvoiceChild where AdmFeesInvMId in (select AdmFeesInvMId from AdmFeesInvoiceMaster where AdmFeesInvSnNo='$sel_session' and AdmFeesInvExmId='$ExmId' and AdmFeesInvEmId='$EmId' and AdmFeesInvCgId='$CfCgId' and AdmFeesInvGenStat='1' and AdmFeesInvPayStat='1')";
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

        $AdmFeesInvChIdNotProcess="select AdmFeesInvChAppNo from AdmFeesInvoiceChild where AdmFeesInvMId in (select AdmFeesInvMId from AdmFeesInvoiceMaster where AdmFeesInvSnNo='$sel_session' and AdmFeesInvExmId='$ExmId' and AdmFeesInvEmId='$EmId' and AdmFeesInvCgId='$CfCgId' and AdmFeesInvGenStat='1' and AdmFeesInvPayStat='0')";
        $ResAdmFeesInvChIdNotProcess=fexecute($AdmFeesInvChIdNotProcess);
        unset($AllArrayNotProcess);
        while($GetResAdmFeesInvChIdNotProcess=farray_fetch($ResAdmFeesInvChIdNotProcess))
        {
            extract($GetResAdmFeesInvChIdNotProcess);

            $ExplodeInvChAppNoNotPros = array_filter(explode('|',$GetResAdmFeesInvChIdNotProcess['AdmFeesInvChAppNo']));
            foreach($ExplodeInvChAppNoNotPros as $SingleArray2)
            {
                $AllArrayNotProcess[]=$SingleArray2;
            }
        }

        $InvoceGen=count($AllArray);
        $InvoceProcess=count($AllArrayProcess);
        $InvoceNotProcess=count($AllArrayNotProcess);

        ?>
        <tr>
        <td align="center"><?php echo $sr_no++; ?></td>
            <td align="center" ><?php echo $CCgCode; ?></td>
            <td style="padding-left:10px;"><?php echo $clg_name; ?></td>
            <td align="center" ><?php echo $Intake; ?></td>
            <td align="center" ><?php echo $AdmConfirm; ?></td>
            <td align="center" ><?php echo $TotEligible; ?></td>
            <td align="center" ><?php echo $NotEligible; ?></td>
            <td align="center" ><?php echo $InvoceGen; ?></td>
            <td align="center" ><?php echo $InvoceProcess; ?></td>
            <td align="center" ><?php echo $InvoceNotProcess; ?></td>
        </tr>
        <?

    }
?>
</tbody>
</table>

</body>
</html>
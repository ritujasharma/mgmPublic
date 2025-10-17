<?php
if($_SESSION['CgId']!='')
{
    $CentId=$_SESSION['CgId'];
    $CondOfCapCent=" and CapCentId='$CentId'";
}

$SqlBundleMaster="select BundleId, CapCentId, BundleNo, BundleSize, BundleSizeReg from BundleMaster where ExmId='$ExmId' and EmId='$EmId' and ChildEsId='$AnsChildEsId' and BundleStat='1' and EntryStat='1' $CondOfCapCent order by CapCentId, BundleNo";
$ResBundleMaster=fexecute($SqlBundleMaster);
while($GetBundleMaster=farray_fetch($ResBundleMaster))
{
    extract($GetBundleMaster);
    $ArrOfBundleMaster[]=array('BundleId'=>$BundleId,'CapCenterId'=>$CapCentId,'BundleNo'=>$BundleNo,'BundleSize'=>$BundleSize,'BundleSizeReg'=>$BundleSizeReg);
    $ArrOfCapCentId[]=$CapCentId;
}

$ArrOfCapCentId=array_unique($ArrOfCapCentId);

$SqlCollegeMaster="select CgId, CgName, CgCode from Colleges where CgId IN ( '" . implode($ArrOfCapCentId, "', '") . "' )";
$ResCollegeMaster=fexecute($SqlCollegeMaster);
while($GetCollegeMaster=farray_fetch($ResCollegeMaster))
{
    extract($GetCollegeMaster);
    $ArrOfCgMaster[$CgId]=$CgCode." - ".$CgName;
}
?>
<table id="myTable" width="100%" class="table mytable table-hover table-bordered">
<thead>
    <tr style="font-weight:bold;">
        <th style="text-align:center;">No.</th>
        <th style="text-align:left;">CAP Center Name</th>
        <th style="text-align:center;">Bundle No.</th>
        <!-- <th style="text-align:center;">Mark Entry Report</th>
        <th style="text-align:center;">Verification Report</th> -->
        <th style="text-align:center;">Confirmation Report</th>
    </tr>
</thead>
<tbody>
    <?php
    foreach($ArrOfBundleMaster as $Index => $SingleElement)
    {
        $BundleId=$SingleElement['BundleId'];
        $CapCneterId=$SingleElement['CapCenterId'];
        $BundleNo=$SingleElement['BundleNo'];
        $CapCneterId=$SingleElement['CapCenterId'];
        $BundleSize=$SingleElement['BundleSize'];
        $BundleSizeReg=$SingleElement['BundleSizeReg'];

        $MarksEntryReport="";
        $MarksVerifReport="";
        $MarksCnfrmReport="";

        if($BundleSizeReg!=$BundleSize)
        {
            $MarksEntryReport="<font color='red'>Registration Pending</font>";
            $MarksVerifReport="<font color='red'>Registration Pending</font>";
            $MarksCnfrmReport="<font color='red'>Registration Pending</font>";
        }
        else
        {
            $MarksEntryReport="<a target='_blank' href='CapMksEntryReportPdf.php?ParmXE=".base64_encode($BundleId)."&ParmEv=".$Exminr."'><i class='fa fa-file-pdf-o' aria-hidden='true' title='PDF' style='color:red;height:15px;font-size:18px;'></i></a>";
            $MarksVerifReport="<a target='_blank' href='CapMksEntryReportPdf.php?ParmXV=".base64_encode($BundleId)."&ParmEv=".$Exminr."'><i class='fa fa-file-pdf-o' aria-hidden='true' title='PDF' style='color:red;height:15px;font-size:18px;'></i></a>";
            $MarksCnfrmReport="<a target='_blank' href='CapMksEntryReportPdf.php?ParmXC=".base64_encode($BundleId)."&ParmEv=".$Exminr."'><i class='fa fa-file-pdf-o' aria-hidden='true' title='PDF' style='color:red;height:15px;font-size:18px;'></i></a>";
        }
    ?>
    <tr>
        <td width="05%" style="text-align:center;"><?php echo ++$SrNo1;?></td>
        <td width="55%" style="text-align:left;"><?php echo $ArrOfCgMaster[$CapCneterId];?></td>
        <td width="07%" style="text-align:center;"><?php echo $BundleNo;?></td>
        <!-- <td width="10%" style="text-align:center;"><?php //echo $MarksEntryReport;?></td>
        <td width="10%" style="text-align:center;"><?php //echo $MarksVerifReport;?></td> -->
        <td width="11%" style="text-align:center;"><?php echo $MarksCnfrmReport;?></td>
    </tr>
    <?php
    }
    ?>
</tbody>
</table>
<?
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
?>
<table id="myTable" class="table table-hover abc">
    <thead>
        <tr>
            <th style="text-align:center">Sr. No.</th>
            <th style="text-align:center">PR No.</th>
            <th style="text-align:left">Student Name</th>
            <th style="text-align:left">Student Name</th>
        </tr>
    </thead>
    <tbody>
    <?
    $SqlRevalReqParent="select RgNo, EsId from CtStuClassImpRequest where ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and EntryStat='1'";
    $ResRevalReqParent=fexecute($SqlRevalReqParent);
    while($GetRevalReqParent=farray_fetch($ResRevalReqParent))
    {
        extract($GetRevalReqParent);
        $StudName=get_val("select concat(Name,' ',Father,' ',CfLastName) as StudeName from icrregnforms where RgNo='$RgNo' limit 1","StudeName");
        $ArrOfEsId=array_filter(explode("|",$EsId));
        unset($ArrOfEsName);
        foreach($ArrOfEsId as $EsIdIndex => $SingleEsId)
        {
            $ArrOfEsName[]=get_val("select EsName from ExamSub where EsId='$SingleEsId' and EsType='S' and EsEmId='$EmId' limit 1","EsName");
        }
    ?>
        <tr>
            <td style="text-align:center"><? echo ++$Counter; ?></td>
            <td style="text-align:center"><? echo $RgNo; ?></td>
            <td style="text-align:left"><? echo $StudName; ?></td>
            <td style="text-align:left"><? foreach($ArrOfEsName as $SingleEsName){ echo $SingleEsName."<br>"; } ?></td>
        </tr>
    <?
    }
    ?>
    </tbody>
</table>

<?
require_once("../shared/BarcodeFunctions.php");
$SqlBarcodeSheet="select b.EfRgId, b.EfRollNo, b.EfRgId, b.EfFormNo from CtStuWrkFlwElgMaster as a inner join ExamForms as b where a.ExmId='$ExmId' and a.ExmId=b.ExmId and a.EmId=b.EfEmId and a.EmId='$EmId' and a.CgId='$sel_college' and a.WrkFlwId='5' and b.EfAprEsId like '%|$sel_subject|%' and a.AfId=b.AfId and a.ElgStat=1 and b.EfPayStat in('E','S')  order by b.EfRollNo";

$ResBarcodeSheet=fexecute($SqlBarcodeSheet);

$ChildEsId=GetChildEsId($EndOfSeq);
$GetInsStuMarksParentId=GetInsStuMarksParentId($sel_session, $ExmId, $EmId, $sel_subject, $ChildEsId, $ChildSeq, $Mode, $EsMaxMarks);
//$GetPlTemplate=get_val("select ChkAppId from ChkAppMarksHead where EsIdComb='$ChildEsId' and EmId='$EmId' limit 1","ChkAppId");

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
?>
<div class="col-md-10 col-md-offset-1">
<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center">Sr No.</th>
            <th>PR No.</th>
            <th>Roll No.</th>
            <th>Candidate Name</th>
            <th>Barcode Key</th>
        </tr>
    </thead>
    <tbody>
        <?
        while($DataBarcodeSheet=farray_fetch($ResBarcodeSheet))
        {
            extract($DataBarcodeSheet);
            $Queryicrregnforms="select $NameColumns as FullName, CfIsProv from icrregnforms where RgNo='$EfRgId' and CfCoId='$sel_course' limit 1";
            $ResQueryicrregnforms=fexecute($Queryicrregnforms);
            $DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
            $StudName=$DataQueryicrregnforms['FullName'];
            $CfIsProv=$DataQueryicrregnforms['CfIsProv'];
            $PROV_PRN_IDENTIFIER='';
            
            if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
            {
                $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
            }

            $Key=encode('0', $GetInsStuMarksParentId, $EfFormNo, '1');
        ?>
        <tr>
            <td style="text-align:center"><?echo ++$count;?></td>
            <td><? echo $PROV_PRN_IDENTIFIER.$EfRgId; ?></td>
            <td><? echo $EfRollNo; ?></td>
            <td><? echo $StudName; ?></td>
            <td><? echo $Key; ?></td>
        </tr>
        <? } ?>
    </tbody>
</table>
</div>

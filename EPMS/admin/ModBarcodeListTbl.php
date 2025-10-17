<?
require_once("../shared/BarcodeFunctions.php");

$GetExtId=get_val("select EsId from ExamSub where EsPSubId='$sel_subject' and EsParent='$sel_subject' and EsThPr='EX' and EsType='E' and EsEmId='$EmId' limit 1","EsId");
$GetThId=get_val("select EsId from ExamSub where EsPSubId='$sel_subject' and EsParent='$GetExtId' and EsThPr='TH' and EsType='H' and EsEmId='$EmId' limit 1","EsId");
$CheckFor="|".$GetExtId."|".$GetThId."|";

$SqlEndOfHierarchy="select EsId, EsName from ExamSub where EsPSubId='$sel_subject' and CfEndOfSub='Y' and EsEmId='$EmId'";
$ResEndOfHierarchy=fexecute($SqlEndOfHierarchy);
while($GetEndOfHierarchy=farray_fetch($ResEndOfHierarchy))
{
    extract($GetEndOfHierarchy);
    $ChildEsId=GetChildEsId($EsId);
    if(stristr($ChildEsId,$CheckFor))
    {
        unset($ArrayOfChildEsId);
        $ArrayOfAllChildEsId[]=$ChildEsId;
        $ArrayOfChildEsId=array_filter(explode("|",$ChildEsId));
        $SizeOfChildEsId=sizeof($ArrayOfChildEsId);
        $ParentChildEsId=$ArrayOfChildEsId[$SizeOfChildEsId-1];
        $GetParentName=get_val("select EsName from ExamSub where EsId='$ParentChildEsId' limit 1","EsName");
        $HeaderName[]=$GetParentName." ".$EsName;

        $ArrInsStuMarksParentId[]=GetInsStuMarksParentId($sel_session, $ExmId, $EmId, $sel_subject, $ChildEsId, $ChildSeq, $Mode, $EsMaxMarks);
        $ArrPlTemplate[]=get_val("select ChkAppId from ChkAppMarksHead where EsIdComb='$ChildEsId' and EmId='$EmId' limit 1","ChkAppId");
    }
}

if($_SESSION['CgId']!="")
{
    $sel_college=$CgId;
}

$SqlBarcodeSheet="select b.EfRgId, b.EfRollNo, b.EfFormNo from CtStuWrkFlwElgMaster as a inner join ExamForms as b where a.ExmId='$ExmId' and a.ExmId=b.ExmId and a.EmId=b.EfEmId and a.EmId='$EmId' and a.CgId='$sel_college' and a.ElgStat=1 and a.WrkFlwId='5' and b.EfAprEsId like '%|$sel_subject|%' $ShowFailCond and a.AfId=b.AfId order by b.EfRollNo";
$ResBarcodeSheet=fexecute($SqlBarcodeSheet);
?>
<div class="col-md-12 col-md-offset-0">
<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th>PR No.</th>
            <th>Roll No.</th>
            <th>Candidate Name</th>
            <? foreach($HeaderName as $SingleHeader){ ?>
            <th style="text-align:center" nowrap><? echo $SingleHeader; ?></th>
            <? } ?>
        </tr>
    </thead>
    <tbody>
        <?
        while($DataBarcodeSheet=farray_fetch($ResBarcodeSheet))
        {
            extract($DataBarcodeSheet);
            $StudName=get_val("select concat(CfLastName,' ',Name,' ', Father) as FullName from icrregnforms where RgNo='$EfRgId' limit 1","FullName");
            if($_SESSION['CgId']!="")
            {
                $EfRollNo="XXXXX";
                $StudName="XXXXX";
            }
        ?>
        <tr>
            <td style="text-align:center"><?echo ++$count;?></td>
            <td><? echo $EfRgId; ?></td>
            <td><? echo $EfRollNo; ?></td>
            <td><? echo $StudName; ?></td>
            <? foreach($HeaderName as $index => $SingleHeader){
            $GetInsStuMarksParentId=$ArrInsStuMarksParentId[$index];
            //$GetPlTemplate=$ArrPlTemplate[$index];
            $Key=encode('0', $GetInsStuMarksParentId, $EfFormNo, '1');    
            ?>
            <td style="text-align:center" nowrap><? echo $Key; ?></td>
            <? } ?>
        </tr>
        <? } ?>
    </tbody>
</table>
</div>


<?
$Row1=array("1"=>"HEADS OF PASSING","2"=>"GRAND TOTAL COLUMNS");
$ROW2=ARRAY("1"=>ARRAY("P",'H'),"2"=>"NA");

require_once("../shared/shared_files.php");
 $SqlExamsub="SELECT EsName,EsCode,EsId,EsCredit,EsMaxMarks,EsPassMarks,EsOmrCode,EsDistMarks FROM `ExamSub` WHERE EsType='S' and EsEmId='1' and EntryStat=1 order by EsPrint asc";
 $res=fexecute($SqlExamsub); unset($PaperLvlEsId);
 while($data=farray_fetch($res))
 {
    extract($data);
    $ArrEsPassMarks[]=$EsPassMarks;
   unset($ArrHeadLvlEsId);
     $SqlEsThPr="select EsThPr,EsId from ExamSub where EspSubId='$EsId' and EsType='H' and EntryStat=1";
    $ResSqlEsThPr=fexecute($SqlEsThPr);
    while($DataResSqlEsThPr=farray_fetch($ResSqlEsThPr))
    {
        $ArrEsThPr[]=$DataResSqlEsThPr['EsThPr'];
        $ArrHeadLvlEsId[]=$HeadEsId=$DataResSqlEsThPr['EsId'];
        echo $SqlEsThPr="select EsThPr,EsId from ExamSub where EsParent='$HeadEsId' and EsType='P' and EntryStat=1";
        $ResSqlEsThPr=fexecute($SqlEsThPr);
        while($DataResSqlPr=farray_fetch($ResSqlEsThPr))
        {
            $PaperLvlEsId[]=$DataResSqlPr['EsId'];
        }
        print_r($PaperLvlEsId);
        $`1
    }
 }

?>
<table BORDER="1" WIDTH="100%">
    <?
    echo '<tr>';
    foreach($Row1 as $key => $r1)
    {
        $colspan=sizeof($ROW2[$key]);
       echo '<td colspan="'.$colspan.'">'.$r1.'</td>';
    }
    echo '</tr>';
    echo '<tr>';
    foreach($ROW2 as $r2)
    {
        foreach($ROW2 as $r2)
        {
            echo '<td>'.$r1.'</td>';
        }
    }
    echo '</tr>';

    ?>

</table>



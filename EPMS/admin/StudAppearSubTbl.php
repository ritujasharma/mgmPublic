<?
if($_SESSION['CgId']==""){
    $CgId=$sel_college;
}
if (PARAM_CONFIG_MODE=='MGM') 
{
    $pamentCond="and EfPayStat in ('S','E')";
}else{$pamentCond="and EfPayStat='E'";}
$SqlStudentlist="select EfRgId as RgNo, EfAprEsId as Extra1, EfRollNo from ExamForms where ExmId='$ExmId' and EfCgId='$CgId' and EfEmId='$EmId' and EfRollNo!='' $pamentCond order by EfRollNo";
$ResStudentlist=fexecute($SqlStudentlist);
?>
<table id="myTable" class="table table-hover abc">
    <thead>
        <tr>
            <th style="text-align:center">Sr No.</th>
            <th>PRN No.</th>
            <th>Seat No.</th>
            <th>Candidate Name</th>
            <th>Appearing Subject</th>  
        </tr>
    </thead>
    <tbody>
        <?
        $Count=0;
        while($DataStudentlist=farray_fetch($ResStudentlist))
        {
            unset($sub_name);
            extract($DataStudentlist);
            unset($EsNameArr);
            unset($SubjectArr);
            $EsNamesPipe='';
            $SubjectArr=array_filter(explode('|',$Extra1));
            foreach($SubjectArr as $EsId)
            {
                $EsNameArr[]=get_val("select EsName from ExamSub where EsId='$EsId' limit 1","EsName");
            }
            $EsNamesPipe=implode(" <font color='red'><b>|</b></font> ",$EsNameArr);
            if(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
            {
                $NameColumns="FullName";
            }
            else
            {
                $NameColumns="concat(Name,' ',Father,' ',CfLastName)";
            }

            $Queryicrregnforms="select  $NameColumns as FullName, CfIsProv from icrregnforms where RgNo='$RgNo' and CfCoId='$sel_course' limit 1";
            $ResQueryicrregnforms=fexecute($Queryicrregnforms);
            $DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
            $StudName=$DataQueryicrregnforms['FullName'];
            $CfIsProv=$DataQueryicrregnforms['CfIsProv'];
            $PROV_PRN_IDENTIFIER='';
            
            if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
            {
                $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
            }
        ?>
        <tr>
            <td style="text-align:center"><?echo ++$Count;?></td>
            <td><? echo $PROV_PRN_IDENTIFIER.$RgNo; ?></td>
            <td><? echo $EfRollNo; ?></td>
            <td><? echo $StudName; ?></td>
            <td><? echo $EsNamesPipe; ?></td>
        </tr>
        <? } ?>
    </tbody>
</table>

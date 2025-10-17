<?
if($spcl_value=="cts_exam1"){
    $condition=" where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='S'";
    // if($tsel_subject_mast!="N" and $tsel_subject_mast!=""){
    //     $condition=" where EsId='$tsel_subject_mast' limit 1";
    // }
    $sql_CtTaughtSub="select * from CtTaughtSub $condition";
    $ressql_CtTaughtSub=fexecute($sql_CtTaughtSub);
    $condition="";
?>
<table class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center">Sr No.</th>
            <th>Subject</th>
            <th style="text-align:center">No. Of Papers</th>
            <th style="text-align:center">No. Of Parts</th>
            <th style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
    <?
        $count=0;
        while($data_table=farray_fetch($ressql_CtTaughtSub))
        {
            $EsId=$data_table['EsId'];
            $EsCode=$data_table['EsCode'];
            $EsName=$data_table['EsName'];
            $CfNoChld=$data_table['CfNoChld'];
            $DelSub="";
            $DelCursor="cursor:not-allowed";
            if($CfNoChld==0){
                $CfNoChld="-";
            }

            $ChkIfChld=get_val("select EsId from CtTaughtSub where EsParent='$EsId' limit 1","EsId");
            if($ChkIfChld==""){
                $DelSub="return DelSub($EsId);";
                $DelCursor="cursor:pointer;";
            }

            $sql1="select CfNoChld from CtTaughtSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='P' and EsParent='$EsId'";
            $res1=fexecute($sql1);
            $CfNoChld_Paper=0;
            while($data1=farray_fetch($res1))
            {
                $CfNoChld_Paper=$CfNoChld_Paper+$data1['CfNoChld'];
            }
            if($CfNoChld_Paper==0){$CfNoChld_Paper="-";}
    ?>
             <tr>
                <td style="text-align:center"><?echo ++$count;?></td>
                <td><?echo $EsCode." - ".$EsName;?></td>
                <td style="text-align:center"><?echo $CfNoChld;?></td>
                <td style="text-align:center"><?echo $CfNoChld_Paper;?></td>
                <td style="text-align:center">
                    <a href="#" onclick="return EditSub(<?echo $EsId;?>);"><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:14px;"></i></a>
                    <? echo " <b>|</b> ";?>
                    <a href="#" onclick="<?echo $DelSub;?>"><i class="fa fa-trash-o" aria-hidden="true" style="color:black;font-size:14px;<?echo $DelCursor;?>"></i></a>
                </td>
            </tr>
    <?
        }
    ?>
    </tbody>
</table>
<?}
elseif($spcl_value=="cts_entrytyp5"){
    if($sel_entry=="P"){
    $condition=" where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='P' and EsParent='$tsel_subject_mast'";
    $sql_CtTaughtSub="select * from CtTaughtSub $condition order by EsThPr";
    $ressql_CtTaughtSub=fexecute($sql_CtTaughtSub);
    $condition="";
?>
    <table class="table table-hover">
        <thead>
            <tr>
                <th style="text-align:center">Sr No.</th>
                <th>Subject</th>
                <th>Paper</th>
                <th style="text-align:center">No. Of Parts</th>
                <th style="text-align:center">Action</th>
            </tr>
        </thead>
        <tbody>
        <?
            $count=0;
            while($data_table=farray_fetch($ressql_CtTaughtSub))
            {
                $EsId=$data_table['EsId'];
                $EsCode=$data_table['EsCode'];
                $EsThPr=$data_table['EsThPr'];
                $EsName=$data_table['EsName'];
                $SubName=get_val("select EsName from CtTaughtSub where EsId='$tsel_subject_mast' limit 1","EsName");
                $CfNoChld=$data_table['CfNoChld'];
                $DelPpr="";
                $DelCursor="cursor:not-allowed";
                if($CfNoChld==0){
                    $CfNoChld="-";
                }
                $ChkIfChld=get_val("select EsId from CtTaughtSub where EsParent='$EsId' limit 1","EsId");
                if($ChkIfChld==""){
                    $DelPpr="return DelPpr($EsId);";
                    $DelCursor="cursor:pointer;";
                }
        ?>
                 <tr>
                    <td style="text-align:center"><?echo ++$count;?></td>
                    <td><?echo $EsCode." - ".$SubName;?></td>
                    <td><?echo $EsThPr." - ".$EsName;?></td>
                    <td style="text-align:center"><?echo $CfNoChld;?></td>
                    <td style="text-align:center">
                        <a href="#" onclick="return EditPpr(<?echo $EsId;?>);"><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:14px;"></i></a>
                        <? echo " <b>|</b> ";?>
                        <a href="#" onclick="<?echo $DelPpr;?>"><i class="fa fa-trash-o" aria-hidden="true" style="color:black;font-size:14px;<?echo $DelCursor;?>"></i></a>
                    </td>
                </tr>
        <?
            }
        ?>
        </tbody>
    </table>
<?  }
    elseif($sel_entry=="E" and $tsel_ppr1!=''){
        $condition=" where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='E'";
        if($tsel_ppr1!='')
        {
            $condition=$condition." and EsParent='$tsel_ppr1'";
        }
        $sql_CtTaughtSub="select * from CtTaughtSub $condition order by EsParent, EsThPr";
        $ressql_CtTaughtSub=fexecute($sql_CtTaughtSub);
        $condition="";
?>
    <table class="table table-hover">
        <thead>
            <tr>
                <th style="text-align:center">Sr No.</th>
                <th>Subject</th>
                <th>Paper</th>
                <th>Part</th>
                <th style="text-align:center">Action</th>
            </tr>
        </thead>
        <tbody>
        <?
            $count=0;
            while($data_table=farray_fetch($ressql_CtTaughtSub))
            {
                $EsId=$data_table['EsId'];
                $EsCode=$data_table['EsCode'];
                $EsThPr=$data_table['EsThPr'];
                $EsName=$data_table['EsName'];
                $EsParent=$data_table['EsParent'];
                $SubName=get_val("select EsName from CtTaughtSub where EsId='$tsel_subject_mast' limit 1","EsName");
                $PaperCode=get_val("select EsThPr from CtTaughtSub where EsId='$EsParent' limit 1","EsThPr");
                $PaperName=get_val("select EsName from CtTaughtSub where EsId='$EsParent' limit 1","EsName");
                
                $DelPart="return DelPart($EsId);";
                $DelCursor="cursor:pointer;";
        ?>
                <tr>
                    <td style="text-align:center"><?echo ++$count;?></td>
                    <td><?echo $EsCode." - ".$SubName;?></td>
                    <td><?echo $PaperCode." - ".$PaperName;?></td>
                    <td><?echo $EsThPr." - ".$EsName;?></td>
                    <td style="text-align:center">
                        <a href="#" onclick="return EditPart(<?echo $EsId;?>);"><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:14px;"></i></a>
                        <? echo " <b>|</b> ";?>
                        <a href="#" onclick="<?echo $DelPart;?>"><i class="fa fa-trash-o" aria-hidden="true" style="color:black;font-size:14px;<?echo $DelCursor;?>"></i></a>
                    </td>
                </tr>
        <?
            }
        ?>
        </tbody>
    </table>
<?  }
}
?>
<style>
table thead tr {
    background-color:#d8d6d4;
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
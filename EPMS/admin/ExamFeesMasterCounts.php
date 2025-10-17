<div class="panel panel-default">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Subject Count</strong></div>
<div class="panel-body" style="background-color:#eeeeee;">
<div class="wrap">
    <table class="table responsive">
        <thead>
            <tr>
                <th style='text-align:left'>Operator</th>
                <th style='text-align:center'>Count</th>
                <th style='text-align:center'>Fee</th>
            </tr>
        </thead>
        <?
        $GetCount=get_val("select EmTotSub from Exams where EmId='$EmId' limit 1","EmTotSub");
        //$SqlSubHeads="select EsId, EsName from ExamSub where EsEmId='$EmId' and EsType='S'";
        //$ResSubHeads=fexecute($SqlSubHeads);
        for($SubCount=1;$SubCount<=$GetCount;$SubCount++)
        {
            ?>
            <tbody>
            <tr>
                <td style="text-align:left"><? //select_operator($refresh,$required,"100",$m_bootstrap_css,$disabled,$condition,$onclick,"None"); 
                sel_property("CondCriteria[]","select CdId, CdDesc from codes where CdType='OPRTR' $condition","CdId","CdDesc",$CondCriteria,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
                ?></td>
                <td style="text-align:center"><? echo $SubCount; ?></td>
                <td style="text-align:center;"><input type="textbox" size="10" name="TxtSub_<? echo $EsId; ?>" id="TxtSub_<? echo $EsId; ?>"></td>
            </tr>
            </tbody>
            <?
        }
        ?>
    </table>
</div>
</div>
</div>
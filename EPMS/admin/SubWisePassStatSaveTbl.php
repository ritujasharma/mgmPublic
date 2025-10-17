<style type="text/css">
table tr tr {
background-color:#d8d6d4;
}
table tr th {
font-size:12px;
padding:3px !important;
padding-left:05px !important;
}
table tbody td {
font-size:12px;
padding:2px !important;
padding-left:05px !important;
height: 40px;
}
.th-subhead{
    background: #21315e !important;
    color: #fff;
    height: 10px;
}
.th-subhead:hover{
   background: #21315e !important;
}
</style>
<div class="col-md-8 col-md-offset-2">
    <?php
    $B= $sel_college;
    $A=  explode("|",$B);
    $SinglCgId=array_filter($A);

    $GetCollege="select CgId,CgName from Colleges where CfFcId like '%|$sel_faculty|%' and CgId in ('" . implode($SinglCgId, "', '") . "')";
    $ResultClg=fexecute($GetCollege);
    unset($ArrCgId); unset($ArrCgName);
    while($GetResult=farray_fetch($ResultClg))
    {
        extract($GetResult);
        $ArrCgId[]=$CgId;
        $ArrCgName[]=$CgName;
    }

    foreach($ArrCgId as $Key => $SingleCgId)
    {
        $ColgName=$ArrCgName[$Key];

       ?>
        <table id="abc" class="table table-hover" border="1" style="width:100%!important;">
                <thead>
                    <tr>
                        <th colspan="2">Collage : <?echo $ColgName;?></th>
                    </tr>
                    <tr>
                        <th>Subjects</th>
                        <th>Count</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                     $SqlSubMaster="select EsId, EsName from ExamSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='S' and EntryStat='1'";
                     $ResultSub=fexecute($SqlSubMaster);
                     while($GetResult=farray_fetch($ResultSub))
                     {
                         extract($GetResult);

                         $TotalNoOfStudPass = get_val("SELECT count(EfId) as cnt FROM `ExamForms` where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId'  and EntryFlag='E'  and ResProStat='1' and EfCgId='$SingleCgId'  and EfPasEsId LIKE '%|$EsId|%'","cnt");

                         //echo "<br>SELECT count(EfId) as cnt FROM `ExamForms` where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId'  and EntryFlag='E'  and ResProStat='1' and EfCgId='$SingleCgId'  and EfPasEsId LIKE '%|$EsId|%'";
                         ?>
                         <tr>
                            <td><?echo $EsName;?></td>
                            <td><?echo $TotalNoOfStudPass;?></td>
                        </tr>
                         <?
                     }
                    ?>
                    
                </tbody>
        </table>
       <?php
    }
    ?>
</div>
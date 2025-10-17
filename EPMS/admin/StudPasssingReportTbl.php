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
<?
$SqlCategoy="select * from CtCatMaster where IsActive='1'";
$ResCategoy=fexecute($SqlCategoy);
unset($ArrCatId); unset($ArrCatCode);
while($GetCategoy=farray_fetch($ResCategoy))
{
    extract($GetCategoy);
    $ArrCatId[]=$CatId;
    $ArrCatCode[]=$CatCode;
}
?>
<div class="col-md-8 col-md-offset-2">
    <table id="abc" class="table table-hover" border="1" style="width:100%!important;">
    <thead>
        <tr>
            <th></th>
            <th style="text-align:center;">Boys</th>
            <th style="text-align:center;">Girls</th>
        </tr>
    </thead>
    <tbody>
        <?
        ///$Sql ="SELECT count(EfRgId) as cnt FROM `ExamForms` WHERE `SnNo` ='$sel_session' and `ExmId` ='$ExmId' and `EfStrId`='$sel_branch'and `EfEmId`='$EmId' ";
        $TotalNoOfStud = get_val("SELECT count(EfRgId) as cnt FROM `ExamForms` WHERE `SnNo` ='$sel_session' and `ExmId` ='$ExmId' and `EfStrId`='$sel_branch'and `EfEmId`='$EmId' and EfCgId='$sel_college'","cnt");

        $TotalNoOfStudPass = get_val("SELECT count(EfRgId) as cnt FROM `ExamForms` WHERE `SnNo` ='$sel_session' and `ExmId` ='$ExmId' and `EfStrId`='$sel_branch'and `EfEmId`='$EmId' and EfResult='P' and EfCgId='$sel_college'","cnt");
        ?>
        <tr>
            <td style="vertical-align: middle!important;">Student Registered for Exam - <?echo $TotalNoOfStud;?></td>
            <td align="center">
                <?
                $MaleGetSql="SELECT count(icr.RgNo) as cnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfStrId='$sel_branch'and exm.EfEmId='$EmId' and exm.EfCgId='$sel_college' and icr.Sex='M'";
                echo $MaleCountOfStud = get_val($MaleGetSql,"cnt");
                ?>
            </td>
            <td align="center">
                <?
                $FemaleGetSql="SELECT count(icr.RgNo) as cnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfStrId='$sel_branch'and exm.EfEmId='$EmId' and exm.EfCgId='$sel_college' and  icr.Sex='F'";
                echo $FemaleCountOfStud = get_val($FemaleGetSql,"cnt");
                ?>
            </td>
        </tr>
        <tr><td colspan="3" align="center" valign="middle"><h5>No of Passed Students : <?echo $TotalNoOfStudPass;?></h5></td></tr>
        <?
        foreach($ArrCatId as $Key=>$SingleCatId)
        {
            $CategoryName=$ArrCatCode[$Key];
            ?>
                <tr>
                    <td>
                        <?echo $CategoryName;?>
                    </td>
                    <td align="center">
                        <?
                        $MGetSql="SELECT count(icr.RgNo) as cnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfStrId='$sel_branch'and exm.EfEmId='$EmId' and exm.EfCgId='$sel_college' and exm.EfResult='P'and icr.Caste='$SingleCatId' and icr.Sex='M'";
                        echo $MCountOfStud = get_val($MGetSql,"cnt");
                        ?>
                    </td>
                    <td align="center">
                        <?
                        $FGetSql="SELECT count(icr.RgNo) as cnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfStrId='$sel_branch'and exm.EfEmId='$EmId' and exm.EfCgId='$sel_college' and exm.EfResult='P'and icr.Caste='$SingleCatId' and icr.Sex='F'";
                        echo $FCountOfStud = get_val($FGetSql,"cnt");
                        ?>
                    </td>
                </tr>
            <?
            $TotMCountOfStud = $TotMCountOfStud+$MCountOfStud;
            $TotFCountOfStud = $TotFCountOfStud+$FCountOfStud;
        }
        ?>
        <tr>
            <td>Total</td>
            <td align="center"><?echo $TotMCountOfStud;?></td>
            <td align="center"><?echo $TotFCountOfStud;?></td>
        </tr>
    </tbody>
    </table>
</div>
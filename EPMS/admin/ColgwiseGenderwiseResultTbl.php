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
    <table id="abc" class="table table-hover" border="1" style="width:100%!important;">
    <thead>
        <tr>
            <th style="text-align:left;vertical-align: middle;">Center</th>
            <th style="text-align:center;vertical-align: middle;">Boys (Total)</th>
            <th style="text-align:center;vertical-align: middle;">Boys (Pass)</th>
            <th style="text-align:center;vertical-align: middle;">Girls (Total)</th>
            <th style="text-align:center;vertical-align: middle;">Girls (Pass)</th>
            <th style="text-align:center;vertical-align: middle;">Total Students(Pass)</th>
        </tr>
    </thead>
    <tbody>
        <?
        $GetColgSql = "SELECT distinct(`EfCent`) as CollegeId FROM `ExamForms` where `SnNo`='$sel_session' and `ExmId`='$ExmId' and `EfEmId` in ( SELECT `EmId` FROM `Exams` WHERE `CfCoId` = '$sel_course') and `EfCent`!='0'";
        $ResColgSql = fexecute($GetColgSql);
        while($GetColleges=farray_fetch($ResColgSql))
        {
            extract($GetColleges);
            ?>
            <tr>
                <td style="vertical-align:middle;">
                    <?echo $CenterName = get_val("SELECT CgName FROM `Colleges` where CgId='$CollegeId' limit 1","CgName");?>
                </td>
                <td align="center" style="vertical-align:middle;">
                    <?
                    $MGetSql="SELECT count(icr.RgNo) as cnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfCent='$CollegeId' and icr.Sex='M'";
                    echo $MCountOfStud = get_val($MGetSql,"cnt");
                    ?>
                </td>
                <td align="center" style="vertical-align:middle;">
                    <?
                    $PassMGetSql="SELECT count(icr.RgNo) as cnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfCent='$CollegeId' and exm.EfResult='P' and icr.Sex='M' ";
                    echo $PassMCountOfStud = get_val($PassMGetSql,"cnt");
                    ?>
                </td>
                <td align="center" style="vertical-align:middle;">
                    <?
                    $FGetSql="SELECT count(icr.RgNo) as cnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfCent='$CollegeId' and icr.Sex='F'";
                    echo $FCountOfStud = get_val($FGetSql,"cnt");
                    ?>
                </td>
                <td align="center" style="vertical-align:middle;">
                    <?
                    $PassFGetSql="SELECT count(icr.RgNo) as cnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfCent='$CollegeId' and exm.EfResult='P' and icr.Sex='F'";
                    echo $PassFCountOfStud = get_val($PassFGetSql,"cnt");
                    ?>
                </td>
                <td align="center" style="vertical-align:middle;text-align:center;">
                    <?echo $TotalPassStudent = $PassMCountOfStud+$PassFCountOfStud;?>
                </td>
            </tr>
            <?
        }
        ?>
    </tbody>
    </table>
</div>
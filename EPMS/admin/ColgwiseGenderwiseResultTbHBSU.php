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
<?php 
$B= $sel_course;
$A=  explode("|",$B);

?>
<div class="col-md-8 col-md-offset-2">
<table id="abc" class="table table-hover" border="1" style="width:100%!important;">
<thead>
        <tr>
            <th style="text-align:left;vertical-align: middle;">Course</th>
            <th style="text-align:center;vertical-align: middle;">Boys (Total)</th>
            <th style="text-align:center;vertical-align: middle;">Boys (Pass)</th>
            <th style="text-align:center;vertical-align: middle;">Girls (Total)</th>
            <th style="text-align:center;vertical-align: middle;">Girls (Pass)</th>
            <th style="text-align:center;vertical-align: middle;">Total Students(Pass)</th>
        </tr>
    </thead>
    <tbody>
        <?
        $GetCourse="select *  from Exams where EmId in (select EfEmId from ExamForms where SnNo='$sel_session' and ExmId='$ExmId' and EfCent!='0') and CfCoId in (select CfCoId from Courses where CfFcId='$sel_faculty' and CfCoId in ('" . implode($A, "', '") . "'))";
       
        $ResCoSql = fexecute($GetCourse);
        while($GetRes=farray_fetch($ResCoSql))
        {
            extract($GetRes);
            ?>
            <tr>
                <td><?echo $CfCoName=get_val("select CoName from Courses where CfCoId='$CfCoId'","CoName");?></td>
                <td align="center" style="vertical-align:middle;">
                    <?
                    $MGetSql="SELECT count(icr.RgNo) as cnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and icr.CfCoId='$CfCoId' and icr.Sex='M' and  exm.EfCent!='0'";
                    echo $MCountOfStud = get_val($MGetSql,"cnt");
                    ?>
                </td>
                <td align="center" style="vertical-align:middle;">
                    <?
                    $PassMGetSql="SELECT count(icr.RgNo) as cnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and icr.CfCoId='$CfCoId' and exm.EfResult='P' and icr.Sex='M' and  exm.EfCent!='0'";
                    echo $PassMCountOfStud = get_val($PassMGetSql,"cnt");
                    ?>
                </td>
                <td align="center" style="vertical-align:middle;">
                    <?
                    $FGetSql="SELECT count(icr.RgNo) as cnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and icr.CfCoId='$CfCoId' and icr.Sex='F' and  exm.EfCent!='0'";
                    echo $FCountOfStud = get_val($FGetSql,"cnt");
                    ?>
                </td>
                <td align="center" style="vertical-align:middle;">
                    <?
                    $PassFGetSql="SELECT count(icr.RgNo) as cnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and  icr.CfCoId='$CfCoId' and exm.EfResult='P' and icr.Sex='F' and  exm.EfCent!='0'";
                    echo $PassFCountOfStud = get_val($PassFGetSql,"cnt");
                    ?>
                </td>
                <td align="center" style="vertical-align:middle; text-align:center;">
                    <?echo $TotalPassStudent = $PassMCountOfStud+$PassFCountOfStud;?>
                </td>
            </tr>
            <?
        }
        ?>
    </tbody>
</table>
</div>
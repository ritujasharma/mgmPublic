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
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<?
$condition=" where LevelId in ( '" . implode($sel_level, "', '") . "' )";
$sql="select LevelId, LevelName from ". TABLE_COURSE_LEVEL ." ".$condition. " ORDER BY LevelSeq ";
$Result=fexecute($sql);
unset($ArrLevelId); unset($ArrLevelDesc);
while($GetResult=farray_fetch($Result))
{
    extract($GetResult);
    $ArrLevelId[]=$LevelId;
    $ArrLevelName[]=$LevelName;
}

$colspan = count($ArrLevelId);
?>
<table id="myTable" class="table table-hover">
<thead>
    <tr>
		<th style="text-align: center; vertical-align:middle;" rowspan="2">Sr No</th>
		<th style="text-align: left; vertical-align:middle;" rowspan="2">College Name</th>
        <th style="text-align: center; " colspan="<?echo $colspan;?>">Students</th>
    </tr>
</thead>
<tbody>
    <tr>
        <td></td>
        <td></td>
        
            <?
            foreach($ArrLevelId as $Index=>$SingleId)
            {
                $CoLvl=$ArrLevelName[$Index];
                ?><td style="text-align: center;"><?echo $CoLvl;?></td><?
            }
            ?>
    </tr>
    <tr>
        <?
       
       $CocollegesSql="SELECT * FROM `Colleges` where CfFcId='$sel_faculty' and CgId in (select distinct CfCgId from cocolleges where SnNo='$sel_session' and CfLevelId in ( '" . implode($sel_level, "', '") . "' ))"; 
    
        $Rescocolleges=fexecute($CocollegesSql);
        $sr_no=1;
        while($GetRes=farray_fetch($Rescocolleges))
        {
            extract($GetRes);
           // $clg_name=get_val("select CgName from Colleges where CgId='$CfCgId' limit 1","CgName");

            ?>
            <tr>
                <td><? echo $sr_no++; ?></td>
                <td><? echo $CgName; ?></td>
                <?
                foreach($ArrLevelId as $Index=>$SingleId)
                {
                    $GetStuCnt=get_val("select count(FormNo) as FormNo from icrregnforms where BatchNo='$sel_session' and CgId='$CgId' and RgNo!='' and  CfCoId in (select CfCoId from Courses where CfFcId='$sel_faculty' and CfLevelId='$SingleId' and EntryStat='1')","FormNo");

                    ?><td style="text-align: center; "><?echo $GetStuCnt;?></td><?
                }
                ?>
            </tr>
            <?
        }

        ?>
    </tr>
</tbody>
</table>
<?
//echo $SqlClg="select distinct(a.CgCoBrKey), a.CCgCode, a.CfCgId, a.CfBrId, a.CfIntkLvl, a.CCoCode, a.CfCoId, a.Intake from cocolleges as a inner join Courses as b where a.SnNo='$sel_session' and b.CfFcId='$sel_faculty' and b.EntryStat='1'";
?>
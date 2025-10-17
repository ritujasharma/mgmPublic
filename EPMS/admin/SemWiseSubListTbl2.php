<html>
<head>
<style type="text/css">
table tr tr {
background-color:#d8d6d4;
}
table thead tr th
{
    text-align: center;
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
}
</style>
</head>
<body>
<?
$B= $sel_course;
$A=  explode("|",$B);

$Count=0;
$SqlCoName="select  distinct(CfCoId) ,CoName from Courses where  CfCoId in ('" . implode($A, "', '") . "') and IsExamDept='1' and CoStat='1'";
$ResCoName=fexecute($SqlCoName);
unset($ArrCfCoId); unset($ArrCoName);
while($GetCoName=farray_fetch($ResCoName))
{
    extract($GetCoName);
    $ArrCfCoId[]=$CfCoId;    //1
    $ArrCoName[]=$CoName;    //1

    $SemSql="select EmId,EmName from Exams where CfCoId='$CfCoId' and EntryStat='1' order by EmSrNo";
    $ResSem=fexecute($SemSql);
    unset($ArrEmId); unset($ArrEmName); unset($ArrEsId); unset($ArrEsName);
    while($GetSem=farray_fetch($ResSem))
    {
        extract($GetSem);
        $ArrEmId[]=$EmId;   //2
        $ArrEmName[]=$EmName;   //2

        echo "<br>".$SqlExamSub="select EsId, EsName,EsEmId from ExamSub where EsEmId='$EmId' and EsType='S' and EntryStat='1'";
        $ResExamSub=fexecute($SqlExamSub);
        unset($ArrayEsIdSub); unset($ArrayEsNameSub);
        while($GetExamSub=farray_fetch($ResExamSub))
        {
            extract($GetExamSub);
            $ArrayEsIdSub[]=$EsId;
            $ArrayEsNameSub[]=$EsName;
        }
        $ArrEsId[]= $ArrayEsIdSub;   //2
        $ArrEsName[]= $ArrayEsNameSub;   //2
    }

    $AllArrEmId[]=$ArrEmId;             //1 exam
    $AllArrEmName[]=$ArrEmName;         //1

    $AllArrEsIdSub[]=$ArrEsId;             //1 subject
    $AllArrEsNameSub[]=$ArrEsName;         //1
    echo "<br>";
}
print_r($AllArrEsIdSub); 



foreach($ArrCfCoId as $Index => $SingleCourse)
{
    $CourseName=$ArrCoName[$Index];
    $ArrSingleEmId= $AllArrEmId[$Index];
    $ArrSingleEmName= $AllArrEmName[$Index];

    $SingleEsId=$AllArrEsNameSub[$Index];
    $SingleEsName=$AllArrEsNameSub[$Index];
    ?>
    <table id="myTable" width="100%" class="table mytable table-hover table-bordered">
        <thead>
            <tr>
                <th width="4%">Sr No</th>
                <th width="15%" style="text-align: left">Course Name</th>
                <? 
                    foreach($ArrSingleEmId as $Index2 => $SingleEmId)
                    {
                        $SingleEmName=$ArrSingleEmName[$Index2];
                        echo "<br>";
                        ?>
                        <th style="text-align: left"><?echo $SingleEmName;?></th>
                      
                        <?
                    } 
                ?>
            </tr>
        </thead>
        <tbody>
            <tr>
            <td align="center" ><? echo ++$Count; ?></td>
            <td align="left" ><? echo $CourseName; ?></td>
            <?
                foreach($ArrSingleEmId as $Index2 => $SingleEmId)
                {
                    ?><td><?
                    foreach($SingleEsName[$Index2] as $KeySub=> $SingleSub)
                    {
                       ?><font style="margin-top: 20%;"><?echo $SingleSub. "<br>";?></font> <?
                    }
                    ?></td><?
                }
            ?>
            </tr>
        </tbody>
    </table>
    <?
}
?>
</body>
</html>
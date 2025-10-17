<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=SemWiseSubListXsl.xls");  
header("Pragma: no-cache");  
header("Expires: 0");




$B= $sel_course;
$A=  explode("|",$B);
$Count=0;
$SqlCoName="select  distinct(CfCoId) ,CoName from Courses where  CfCoId in ('" . implode($A, "', '") . "') and IsExamDept='1' and CoStat='1'";
$ResCoName=fexecute($SqlCoName);
unset($ArrCfCoId); unset($ArrCoName);  unset($AllArrEsName); 
while($GetCoName=farray_fetch($ResCoName))
{
    extract($GetCoName);
    $ArrCfCoId[]=$CfCoId;
    $ArrCoName[]=$CoName;

    $SemSql="select EmId,EmName from Exams where CfCoId='$CfCoId' and EntryStat='1' order by EmSrNo";
    $ResSem=fexecute($SemSql);
    unset($ArrEmId); unset($ArrEmName); unset($ArrEsIdval); unset($ArrEsNameVal); 
    while($GetSem=farray_fetch($ResSem))
    {
        extract($GetSem);
        $ArrEmId[]=$EmId;
        $ArrEmName[]=$EmName;
    }
    $AllArrEmId[]=$ArrEmId;
    $AllArrEmName[]=$ArrEmName;
}

foreach($ArrCfCoId as $Index => $SingleCourse)
{
    $CourseName=$ArrCoName[$Index];
    ?>
    <table border="1" style="border-collapse: collapse;">
        <tr>
            <th width="4%" style="text-align:center">Sr No.</th>
            <th>Course Name</th>
           <?
           foreach($AllArrEmName[$Index] as $Index2 => $SingleEmName)
           {
                ?><th style="text-align: left"><?echo $SingleEmName;?></th>
                <th style="text-align: left">Part</th>
                <th style="text-align: left">Head</th>
                <?
           }
           ?>
        </tr>
        <tr>
            <td style="vertical-align:top"><? echo ++$Count; ?></td>
            <td style="vertical-align:top"><? echo $CourseName; ?></td>
            <?
            foreach($AllArrEmId[$Index] as $Index3 => $SingleEmId)
            {
                ?><td><?
                $SqlExamSub="select EsId, EsName,EsEmId from ExamSub where EsEmId='$SingleEmId' and EsType='S' and EntryStat='1'";
                $ResExamSub=fexecute($SqlExamSub);
                unset($AllEsNmPart); unset($AllEsNmHead);  
                while($GetExamSub=farray_fetch($ResExamSub))
                {
                    extract($GetExamSub);
                    echo $EsName."<br><br><br><br>";
                    echo "<br>";
                    $SqlPart= "select EsName, EsId from ExamSub where EsEmId='$SingleEmId' and  EsParent='$EsId' and EsType='E' and EntryStat='1'";
                    $ResPart=fexecute($SqlPart);
                    unset($ArrEsNamePart); unset($ArrEsNameHead);
                    while($GetPart=farray_fetch($ResPart))
                    {
                        extract($GetPart);
                        //echo "<br>".$EsName;
                        $ArrEsNamePart[]=$EsName;
                        $sqlHead="select EsName from ExamSub where EsType='H' and EsParent='$EsId' and EntryStat='1' ORDER BY EsId";
                        $ResHead=fexecute($sqlHead);
                        unset($AEsNameHead); 
                        while($GetHead=farray_fetch($ResHead))
                        {
                            extract($GetHead);
                            // echo "<br>".$EsName;
                            $AEsNameHead[]=$EsName;
                        }
                        $ArrEsNameHead[]=$AEsNameHead;
                    }
                    $AllEsNmPart[]=$ArrEsNamePart;
                    $AllEsNmHead[]=$ArrEsNameHead;
                }
                ?></td>
                <td><?
                 foreach($AllEsNmPart as $Key => $ArrSinglePart)
                 {
                    $PartCnt= count($ArrSinglePart);
                    foreach($ArrSinglePart as $Key2 => $SinglePart)
                    {
                        if($PartCnt!=2)
                        {
                        echo $SinglePart. "<br><br><br>";
                        }
                        else
                        {
                        echo $SinglePart. "<br><br>";
                        }
                    }
                    echo "<br>";
                    //echo "<br>";
                 }
                 ?></td>
                 <td><?
                 foreach($AllEsNmHead as $KeyHead => $ArrSingleHead)
                 {
                    $HeadCnt= count($ArrSingleHead);
                    foreach($ArrSingleHead as $KeyHead2 => $SingleHead)
                    {
                        foreach($SingleHead as $KeyHead3 => $SingleHead2)
                        {
                            if($HeadCnt!= 2)
                            {
                                echo $SingleHead2; echo "<br><br>";
                            }
                            else
                            {
                                echo $SingleHead2; echo "<br>";
                            }
                        }
                        echo "<br>";
                    }
                    echo "<br>";
                 }
                 ?></td><?
            }
            ?>
        </tr>
    </table>
    <br>
    <?
}
?>
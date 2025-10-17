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
   //echo "<br>";
}

    
    foreach($ArrCfCoId as $Index => $SingleCourse)
    {
        $CourseName=$ArrCoName[$Index];
        ?>
        <table id="myTable" width="100%" class="table mytable table-hover table-bordered">
            <thead>
                <tr>
                    <th width="4%">Sr No</th>
                    <th width="15%" style="text-align: left">Course Name</th>
                    <? 
                    foreach($AllArrEmName[$Index] as $Index2 => $SingleEmName)
                    {
                        ?><th style="text-align: left"><?echo $SingleEmName;?></th>
                         <th style="text-align: left">Part</th>
                         <th style="text-align: left">Head</th><?
                    } 
                    ?>
                   
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td align="center"><? echo ++$Count; ?></td>
                    <td align="left"><? echo $CourseName; ?></td>
                <?
                    foreach($AllArrEmId[$Index] as $Index3 => $SingleEmId)
                    {
                        ?>
                        <td>
                            <?
                            $SqlExamSub="select EsId, EsName,EsEmId from ExamSub where EsEmId='$SingleEmId' and EsType='S' and EntryStat='1'";
                            $ResExamSub=fexecute($SqlExamSub);
                            unset($AllEsNmPart); unset($AllEsNmHead);
                            while($GetExamSub=farray_fetch($ResExamSub))
                            {
                                extract($GetExamSub);
                                echo $EsName."<br><br><br><br>";
                              // echo "______________________________________________________<br>";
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
                            //print_r($AllEsNmHead);
                            ?>
                        </td>
                        <td >
                        <?
                        //print_r($A);
                        
                            foreach($AllEsNmPart as $Key => $ArrSinglePart)
                            {
                              
                               //print_r($ArrSinglePart);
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
                        ?>
                        </td>

                        <td> 
                        <?
                        foreach($AllEsNmHead as $KeyHead => $ArrSingleHead)
                        {
                           $HeadCnt= count($ArrSingleHead);
                            foreach($ArrSingleHead as $KeyHead2 => $SingleHead)
                            {
                             // print_r($SingleHead);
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
                          //  echo "_______";
                            echo "<br>";
                        }
                        ?>
                        </td>
                        <?
                    }
                ?>
                </tr>
            </tbody>
        </table>
    <? } ?>
</body>
</html>
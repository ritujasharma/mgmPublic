<?
//$sel_center=array('36');
    foreach ($sel_center as $key => $ThCenter) 
    {  
        $CgName=get_val("SELECT CgName FROM `Colleges` where CgId='$ThCenter' limit 1","CgName");
        $date_of_exam=get_val("select date_of_exam from CtDateMaster where sr_no='$sel_exam_date'  limit 1","date_of_exam");
        $sqlCtAssiColgThEx="SELECT FcId FROM `CtAssiColgThEx` where CgId='$ThCenter' and SnNo='$RecentSnNo' and ExmId='$RecentExmId'";
        $ResCtAssiColgThEx=fexecute($sqlCtAssiColgThEx);
        while($GetCtAssiColgThEx=farray_fetch($ResCtAssiColgThEx))
        {
            $FcId=$GetCtAssiColgThEx['FcId'];
            $SqlCourse="select CfCoId ,CoName from Courses where CfFcId='$FcId' and EntryStat='1'";
            $ResCourse=fexecute($SqlCourse);
            while($GetCourse=farray_fetch($ResCourse))
            {
                extract($GetCourse);
                $SqlBranch="select CfBrId, branch_name from branch where CfCoId='$CfCoId' and EntryStat='1'";
                $ResBranch=fexecute($SqlBranch);
                while($GetBranch=farray_fetch($ResBranch))
                {
                    extract($GetBranch);
                    $SqlExams="select EmId,EmName from Exams where CfBrId='$CfBrId' and EntryStat='1'";
                    $ResExams=fexecute($SqlExams);
                    while($GetExmas=farray_fetch($ResExams))
                    {
                        extract($GetExmas);
                        $sqqlCtTimeTable="SELECT EsId,Paper FROM CtTimeTable where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$FcId' and CoId='$CfCoId' and BrId='$CfBrId' and EmId='$EmId' and Sr_No='$sel_exam_date'";
                        $RessqqlCtTimeTable=fexecute($sqqlCtTimeTable);
                        while($GetRessqqlCtTimeTable=farray_fetch($RessqqlCtTimeTable))
                        {
                            unset($ArrEfRollNo);
                            $EsId=$GetRessqqlCtTimeTable['EsId'];
                            $Paper=$GetRessqqlCtTimeTable['Paper'];
                            $EsName=get_val("select EsName from ExamSub where EsId='$EsId' limit 1","EsName");
                            $PaperEsName=get_val("select EsName from ExamSub where EsId='$Paper' limit 1","EsName");
                            $SqlStudents="select a.EfRollNo from ExamForms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.ExmId='$ExmId' and a.EfEmId='$EmId' and EfPayStat='E' and EfAprEsId like '%|$EsId|%' and EfRollNo!='' and EfCgId='$ThCenter' order by a.EfCgId, b.Name "; echo "<br>";
                            $ResStudents=fexecute($SqlStudents);
                            $StudCount=mysqli_num_rows($ResStudents);
                            if($StudCount > 0)
                            {
                                while($GetStudents=farray_fetch($ResStudents))
                                {
                                    $ArrEfRollNo[]=$GetStudents['EfRollNo'];
                                }
                            ?>
                            
                            <table width="100%" border=1 style="border-collapse: 0">
                               
                            <tr>
                                <td colspan='10'><span style="padding-left:30px;font-weight:bold">Center Name: <? echo $CgName;?></span></td>
                            </tr>
                            <tr>
                                <td colspan='5'><span style="padding-left:30px;font-weight:bold">Course: <?echo $CoName;?></span></td>
                                <td colspan='5'><span style="padding-left:30px;font-weight:bold"> Branch :<?echo $branch_name;?></span></td>
                            </tr>
                            <tr>
                                <td  colspan='10'><span style="padding-left:30px;font-weight:bold">Exam : <?echo $EmName;?></span></td>
                            </tr>
                            <tr>
                                <td colspan='5'> <b><span style="padding-left:30px;float:left;">Subject : <? echo $EsName .'-'. $PaperEsName; ?></span> </b></td>

                                <td colspan='5'> <b><span style="padding-left:30px;float:left;">Total Student Appearing : <? echo $StudCount;?></span>   </b></td>
                            </tr>
                            <tr>
                                <td colspan='10'><b><span style="padding-left:30px;float:left;"><? echo "Exam Date : ". $date_of_exam; ?></span></td>
                            </tr><?
                            $breakPoint = 10;
                            array_unshift($ArrEfRollNo, "NA");
                            unset($ArrEfRollNo[0]);

                            $RollNoCount=sizeof($ArrEfRollNo);
                            $NoofTd=10;
                            $RollNoCount % $NoofTd;
                            $counter=$RollNoCount+($NoofTd-$RollNoCount % $NoofTd);

                            echo "<tr>";
                            for($i = 1; $i <= $counter; $i++)
                            {
                            echo "<td>{$ArrEfRollNo[$i]}</td>";
                           
                            if ($i % $breakPoint == 0)
                            echo "</tr><tr>";    // Close and reopen the <tr> tag
                            }

                            echo "</tr>";?>
                            </table> <?
                        }
                    }
                    }
                }
            }
        }
    }?>
    </tbody>
</table>
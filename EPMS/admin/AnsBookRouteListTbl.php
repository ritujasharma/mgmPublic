
<?
foreach ($sel_center as $key => $ThCenter) 
    {  
        $Counter=1;
        $CgName=get_val("SELECT CgName FROM `Colleges` where CgId='$ThCenter' limit 1","CgName");
       
        ?>
        <table width="100%" border=1 style="border-collapse: 0" class="table">
            <tbody>
            <tr>
                <td colspan="8" style="color: green;padding-top: 10px;padding-bottom: 10px;font-weight: bold;font-size: 15px;">College / Center Name: <?echo $CgName; ?></td>
            </tr>
           
            <tr >
                <th style="font-weight: bold;text-align: center;">Sr.No.</th>
               <!--  <td>Course</td> -->
                <th style="font-weight: bold;text-align: left;">Class</th>
                <th style="font-weight: bold;text-align: left;">Subject</th>
                <th style="font-weight: bold;text-align: left;">Date</th>
                <th style="font-weight: bold">Session</th>
                <th style="font-weight: bold;text-align: center;">Start Seat No.</th>
                <th style="font-weight: bold;text-align: center;">End Seat No.</th>
                <th width="10%" style="font-weight: bold;text-align: center;">Total Student</th>
            </tr><?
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
                        foreach ($sel_exam_date as $keyExmDt => $ExmDt) 
                        {
                            $date_of_exam=get_val("select date_of_exam from CtDateMaster where sr_no='$ExmDt' limit 1","date_of_exam");
                            $Exm_session=get_val("select Exm_session from CtTimeMaster where SrNo='$ExmDt' and SnNo='$sel_session' and ExmId='$ExmId' limit 1","Exm_session");
                            $sqqlCtTimeTable="SELECT EsId,Paper FROM CtTimeTable where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$FcId' and CoId='$CfCoId' and BrId='$CfBrId' and EmId='$EmId' and Sr_No='$ExmDt'";
                                $RessqqlCtTimeTable=fexecute($sqqlCtTimeTable);
                                
                                while($GetRessqqlCtTimeTable=farray_fetch($RessqqlCtTimeTable))
                                {
                                    unset($ArrEfRollNo);
                                    $EsId=$GetRessqqlCtTimeTable['EsId'];
                                    $Paper=$GetRessqqlCtTimeTable['Paper'];
                                    $EsName=get_val("select EsName from ExamSub where EsId='$EsId' limit 1","EsName");
                                    $PaperEsName=get_val("select EsName from ExamSub where EsId='$Paper' limit 1","EsName");
                                    $SqlStudents="select a.EfRollNo from ExamForms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.ExmId='$ExmId' and a.EfEmId='$EmId' and EfPayStat='E' and EfAprEsId like '%|$EsId|%' and EfRollNo!='' and EfCgId='$ThCenter' order by EfRollNo asc"; 
                                    $ResStudents=fexecute($SqlStudents);
                                    $StudCount=mysqli_num_rows($ResStudents);
                                    if($StudCount > 0)
                                    {
                                        while($GetStudents=farray_fetch($ResStudents))
                                        {
                                            $ArrEfRollNo[]=$GetStudents['EfRollNo'];
                                        }
                                    }
                                    $ArrCount=sizeof($ArrEfRollNo);
                                    $MaxCounter=sizeof($ArrEfRollNo)-1;?>
                                     <tr>
                                        <td align="center"><? echo $Counter++;?></td>
                                        <!-- <td><? echo $CoName;?></td> -->
                                        <td><? echo $EmName;?></td>
                                        <td><? echo $EsName." - ".$PaperEsName;?></td>
                                        <td align="center"><? echo $newDate = date("d-m-Y", strtotime($date_of_exam));  ?></td>
                                        <td><?  if($Exm_session=='M'){ echo "Morning";}else{ echo "Evening";}?></td>
                                        <td align="center"><? echo $ArrEfRollNo[0];?></td>
                                        <td align="center"><? echo $ArrEfRollNo[$MaxCounter];?></td>
                                        <td align="center" ><? echo $ArrCount;?></td>
                                        
                                    </tr><?
                                }
                        }
                    }
                }
            }
        }
    }?></tbody>
</table>
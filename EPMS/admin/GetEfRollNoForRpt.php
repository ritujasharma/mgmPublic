<?
$sel_center=array('36');
foreach ($sel_center as $key => $ThCenter) 
    {  
        $CgName=get_val("SELECT CgName FROM `Colleges` where CgId='$ThCenter' limit 1","CgName");
       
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
		                        $Counter=1;
		                        while($GetRessqqlCtTimeTable=farray_fetch($RessqqlCtTimeTable))
		                        {
		                            unset($ArrEfRollNo);
		                            $EsId=$GetRessqqlCtTimeTable['EsId'];
		                            $Paper=$GetRessqqlCtTimeTable['Paper'];
		                            $EsName=get_val("select EsName from ExamSub where EsId='$EsId' limit 1","EsName");
		                            $PaperEsName=get_val("select EsName from ExamSub where EsId='$Paper' limit 1","EsName");
		                            $SqlStudents="select a.EfRollNo from ExamForms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.ExmId='$ExmId' and a.EfEmId='$EmId' and EfPayStat='E' and EfAprEsId like '%|$EsId|%' and EfRollNo!='' and EfCgId='$ThCenter' order by EfRollNo asc"; echo "<br>";
		                            $ResStudents=fexecute($SqlStudents);
		                            $StudCount=mysqli_num_rows($ResStudents);
		                            if($StudCount > 0)
		                            {
		                                while($GetStudents=farray_fetch($ResStudents))
		                                {
		                                    $ArrEfRollNo[]=$GetStudents['EfRollNo'];
		                                }
		                            }
		                            //include 'AnsBookRouteListTbl.php';
		                        }

                        }
                        
                    }
                }
            }
        }
    }
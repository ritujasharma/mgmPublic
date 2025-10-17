<? 

if(!empty($_SESSION['CgId']))
{
    $sel_college=$CgId=$_SESSION['CgId'];
}
$ArrEmId="'".implode("','",$EmId)."'";
$sqlExamSub="SELECT EsId,EsName FROM `ExamSub` where EsStrId='$sel_branch' and EsEmId in ($ArrEmId)";
$RessqlExamSub=fexecute($sqlExamSub);unset($ArrEsId);unset($ArrEsName);
while($GetRessqlExamSub=farray_fetch($RessqlExamSub))
{     
    $ArrEsId[]=$GetRessqlExamSub['EsId'];
    $ArrEsName[]=$GetRessqlExamSub['EsName'];
}

foreach ($EmId as $key => $EmIdVal) 
{
    
    $SqlStudents="select a.EfRollNo,a.EfRgId,a.EfFormNo,a.EfAprEsId,b.Name,a.EfCgId from ExamForms as a inner join icrregnforms as b on a.EfRgId=b.RgNo where a.ExmId='$ExmId' and SnNo='$sel_session' and EfStrId='$sel_branch'  and EfEmId='$EmIdVal' and EfPayStat='E' and EfRollNo!='' and EfCent='$sel_center' order by EfRollNo asc"; 
    $ResStudents=fexecute($SqlStudents);
    $StudCount=mysqli_num_rows($ResStudents);
    if($StudCount > 0)
    {
        $Counter=1;
        $ExmName=get_val("SELECT EmName FROM `Exams` where EmId='$EmIdVal' limit 1","EmName");?>
        <h3 style="text-align: center;"><? echo $ExmName;?> </h3>
        <table width="100%" border=1 style="border-collapse: 0;" class="table">
            <tbody>
            <tr>
                 <th style="font-weight: bold;text-align: center;">Sr.No.</th>
               <th style="font-weight: bold;text-align: center;">PR No.</th>
                <th style="font-weight: bold;text-align: center;" >Seat No.</th>
                <th style="font-weight: bold;text-align: left;">Name of the Student</th>
                <th style="font-weight: bold;text-align: left;">College Name</th>
                <th style="font-weight: bold;text-align: left;">Subjects</th>
            </tr><?
            while($GetStudents=farray_fetch($ResStudents))
            {
                unset($EfAprEsId);
                $EfRollNo=$GetStudents['EfRollNo'];
                $EfRgId=$GetStudents['EfRgId'];
                $EfFormNo=$GetStudents['EfFormNo'];
                $StuName=$GetStudents['Name'];
                $EfCgId=$GetStudents['EfCgId'];
                $ColgName=get_val("SELECT CgName FROM `Colleges` where CgId='$EfCgId' limit 1","CgName");
                $EfAprEsId=explode('|',$GetStudents['EfAprEsId']);?>
                <tr>      
                    <td align="center"><? echo $Counter++;?></td>
                    <td align="center"><? echo $EfRgId;?></td>
                    <td align="center"><? echo $EfRollNo;?></td>
                    <td><? echo $StuName;?></td>
                    <td><? echo $ColgName;?></td>
                    <td><?
                        foreach ($ArrEsId as $key => $EsId) 
                        {
                           if(in_array($EsId, $EfAprEsId))
                           {
                              echo "|".$ArrEsName[$key];
                           }
                        }echo "|"; ?>
                            
                    </td>
                </tr> <?
            }
        }?></tbody>
</table><br><?
    }

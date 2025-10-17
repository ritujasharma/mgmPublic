<table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th style="text-align:center">Exam Form Generated Count</th>
            <th style="text-align:center">Exam Form Available for Generation Count</th>
            <th style="text-align:center">Fresher Student Count</th>
            <th style="text-align:center">Repeated Student Count</th>
            <th style="text-align:center">Not Appeared Student Count</th>
        </tr>
    </thead>
    <tbody>
    <?
		$B= $sel_college;
		$A=  explode("|",$B);
		
	    $SqlGetFStudents="select * from ExamForms where SnNo='$sel_session' and EfCate='R' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfCgId in ('" . implode($A, "', '") . "') ";
        $ResFStudentList=fexecute($SqlGetFStudents);
		$Frowcount=mysqli_num_rows($ResFStudentList);
		
		$SqlGetRStudents="select * from ExamForms where SnNo='$sel_session' and EfCate='X' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfCgId in ('" . implode($A, "', '") . "') ";
        $ResRStudentList=fexecute($SqlGetRStudents);
		$Rrowcount=mysqli_num_rows($ResRStudentList);
		
		$SqlGetAllStudents="select * from ExamForms where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfCgId in ('" . implode($A, "', '") . "') ";
        $ResAllStudentList=fexecute($SqlGetAllStudents);
		$Allrowcount=mysqli_num_rows($ResAllStudentList);
		
		$SqlGetAdmStudents="select * from icrregnforms where CfApprovStat='H' and EmId='$EmId' and CgId in ('" . implode($A, "', '") . "') ";
        $ResAdmStudentList=fexecute($SqlGetAdmStudents);
		$Admrowcount=mysqli_num_rows($ResAdmStudentList);
		
		$Avlrowcount = $Admrowcount - $Allrowcount;
		
		$checkNA = '|'.$ExmId.'=>0|';
		$SqlGetNAStudents="select * from CtAdmsnForm where EmId='$EmId' and CgId in ('" . implode($A, "', '") . "') and EfApprovStat like '%$checkNA%'";
        $ResNAStudentList=fexecute($SqlGetNAStudents);
		$NArowcount=mysqli_num_rows($ResNAStudentList);
		
	?>
			<tr>
				 <td style="text-align:center"><?echo $Allrowcount;?></td>
				 <td style="text-align:center"><?echo $Avlrowcount;?></td>
				 <td style="text-align:center"><?echo $Frowcount;?></td>
				 <td style="text-align:center"><?echo $Rrowcount;?></td>
				 <td style="text-align:center"><?echo $NArowcount;?></td>
			</tr>

    </tbody>
</table>
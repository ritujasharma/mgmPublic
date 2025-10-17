<table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th style="text-align:left">Student Name</th>
            <th style="text-align:center">Gender</th>
            <th style="text-align:center">Category</th>
            <th style="text-align:center">Specially Abled</th>
            <th style="text-align:center">Date of Birth</th>
            <th style="text-align:center">Tie 1</th>
            <th style="text-align:center">Tie 2</th>
            <th style="text-align:center">Tie 3</th>
            <th style="text-align:center">Merit No.</th>
            <th style="text-align:center">View Profile</th>
        </tr>
    </thead>
    <tbody>
    <?
        $SqlStudentList="select a.StuId, a.StuUniqId, b.StuFirstNameEng, b.StuMidNameEng, b.StuLastNameEng, b.StuGender, b.StuBirthDate, a.MeritNo, a.Tie1, a.Tie2, a.Tie3 from CtMeritPrefMaster as a inner join TabStuPersonal as b where a.SnNo='$sel_session' and a.CfCoId='$AppliedCourse' and a.CfBrId='$AppliedBranch' and a.CgId='$sel_college' and a.StuId=b.StuId and a.SnNo=b.StuSnNo and a.PrefStat='1' and b.StuStat='1' order by a.MeritNo";
        $ResStudentList=fexecute($SqlStudentList);
        $Count=0;
        while($GetStudentList=farray_fetch($ResStudentList))
        {
            extract($GetStudentList);
            $StudentName=$StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
            $StuCaste=get_val("select CatCode from CtCatMaster where CatId=(select StuConstiCate from TabStuReservation where StuUniqId='$StuUniqId' limit 1) limit 1","CatCode");
            $StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId=(select StuPhyHand from TabStuReservation where StuUniqId='$StuUniqId' limit 1) limit 1","PhyHandName");
            if( $StuPhyHand==''){$StuPhyHand="NA";}
    ?>
            <tr>
                <td style="text-align:center"><? echo ++$Count; ?></td>
                <td style="text-align:left"><? echo $StudentName; ?></td>
                <td style="text-align:center"><? echo $StuGender; ?></td>
                <td style="text-align:center"><?echo $StuCaste;?></td>
                <td style="text-align:center"><?echo $StuPhyHand;?></td>
                <td style="text-align:center"><? echo date("d-m-Y", strtotime($StuBirthDate)); ?></td>
                <td style="text-align:center"><? echo $Tie1; ?></td>
                <td style="text-align:center"><? echo $Tie2; ?></td>
                <td style="text-align:center"><? echo $Tie3; ?></td>
                <td style="text-align:center"><? echo $MeritNo; ?></td>
				<td style="text-align:center"><a href="TabStudRegFormPdf.php?A=<? echo base64_encode($StuUniqId); ?>" target="_blank" style="color:green; text-decoration:none;" title="View Profile">View Profile</a></td>
                
            </tr>
    <?
        }
        if($Count==0)
        {
    ?>
            <tr>
                <td style="text-align:center;color:red" colspan="11">No Records Found...!</td>
            </tr>
             <script>$("#Entpdf").prop("disabled", true);$("#Entexcl").prop("disabled", true);</script>
             
    <?
        }
    ?>
    </tbody>
</table>
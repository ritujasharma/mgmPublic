<style type="text/css">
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
</style>
<div class="container-fluid" id="abc">
    <div class="row">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th style="text-align:center">No.</th>
                    <th style="text-align:left">Student Name</th>
                    <th style="text-align:center">Seat No.</th>
                    <th style="text-align:center">Gender</th>
                    <th style="text-align:center">Specially Abled</th>
                    <th style="text-align:center">Date of Birth</th>
                    <th style="text-align:center">Marks Obtained</th>
                    <th style="text-align:center">Tie 1</th>
                    <th style="text-align:center">Tie 2</th>
                    <th style="text-align:center">Tie 3</th>
                    <th style="text-align:center">General Merit No.</th>
                    <th style="text-align:center">Category</th>
                    <th style="text-align:center">Category Merit No.</th>
                    <th style="text-align:center">View Profile</th>
                </tr>
            </thead>
            <tbody>
                <?
                $SqlStudentList="select a.StuId, a.StuRollNo, a.StuUniqId, a.StuConstiCate, b.StuFirstNameEng, b.StuMidNameEng, b.StuLastNameEng, b.StuGender, b.StuBirthDate, a.MeritNo, a.Tie1, a.Tie2, a.Tie3 from CtCetStuMarksMaster as a inner join TabStuPersonal as b where b.StuSnNo='$sel_session' and a.EntId='$EntId' and a.StuId=b.StuId and a.EntryStat='1' order by a.MeritNo";
                $ResStudentList=fexecute($SqlStudentList);
                while($GetStudentList=farray_fetch($ResStudentList))
                {
                    $GetMarks="NA";
                    extract($GetStudentList);
                    $StudentName=$StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
                    $ArrOfStuConstiCate[]=$StuConstiCate;
                    $GetMarks=get_val("select StuMarks from CtCetStuMarksMaster where SnNo='$sel_session' and EntId='$EntId' and StuId='$StuId' and StuRollNo='$StuRollNo' order by MarksId desc limit 1","StuMarks");
                    $StuCaste=get_val("select CatCode from CtCatMaster where CatId='$StuConstiCate' limit 1","CatCode");
                    $StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId=(select StuPhyHand from TabStuReservation where StuUniqId='$StuUniqId' limit 1) limit 1","PhyHandName");
                    if( $StuPhyHand==''){$StuPhyHand="NA";}
                    $counts = array_count_values($ArrOfStuConstiCate);
                ?>
                <tr>
                    <td style="text-align:center"><? echo ++$Count; ?></td>
                    <td style="text-align:left"><? echo $StudentName; ?></td>
                    <td style="text-align:center"><? echo $StuRollNo; ?></td>
                    <td style="text-align:center"><? echo $StuGender; ?></td>
                    <td style="text-align:center"><?echo $StuPhyHand;?></td>
                    <td style="text-align:center"><? echo date("d-m-Y", strtotime($StuBirthDate)); ?></td>
                    <td style="text-align:center"><? echo $GetMarks; ?></td>
                    <td style="text-align:center"><? echo $Tie1; ?></td>
                    <td style="text-align:center"><? echo $Tie2; ?></td>
                    <td style="text-align:center"><? echo $Tie3; ?></td>
                    <td style="text-align:center"><? echo $MeritNo; ?></td>
                    <td style="text-align:center"><?echo $StuCaste;?></td>
                    <td style="text-align:center"><? echo $counts[$StuConstiCate]; ?></td>
                    <td style="text-align:center"><a href="TabStudRegFormPdf.php?A=<? echo base64_encode($StuUniqId); ?>" target="_blank" style="color:green; text-decoration:none;" title="View Profile">View Profile</a></td>
                </tr>
                <?
                }
                if($Count==0)
                {
                ?>
                    <tr>
                        <td style="text-align:center;color:red; vertical-align:middle;" colspan="13">No Records Found...!</td>
                    </tr>
                    <script>$("#Entpdf").prop("disabled", true);</script>
                <?
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
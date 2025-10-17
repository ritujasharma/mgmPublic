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
                    <th style="text-align:left">Seat No.</th>
                    <th style="text-align:center">Gender</th>
                    <th style="text-align:center">Date of Birth</th>
					<th style="text-align:center">View Profile</th>
                </tr>
            </thead>
            <tbody>
                <?
                $SqlStudentList="select a.StuId, a.StuRollNo, a.StuExmCent, a.StuUniqId, b.StuFirstNameEng, b.StuMidNameEng, b.StuLastNameEng, b.StuGender, b.StuBirthDate from CtCetStuRequest as a inner join TabStuPersonal as b where b.StuSnNo='$sel_session' and a.EntId='$EntId' and a.StuId=b.StuId and a.StuExmCent='$sel_college' order by a.StuPrefLocation";
                $ResStudentList=fexecute($SqlStudentList);
                $Count=0;
                while($GetStudentList=farray_fetch($ResStudentList))
                {
                    extract($GetStudentList);
                    $StudentName=$StuLastNameEng." ".$StuFirstNameEng." ".$StuMidNameEng;
                ?>
                <tr>
                    <td style="text-align:center"><? echo ++$Count; ?></td>
                    <td style="text-align:left"><? echo $StudentName; ?></td>
                    <td style="text-align:left"><? echo $StuRollNo; ?></td>
                    <td style="text-align:center"><? echo $StuGender; ?></td>
                    <td style="text-align:center"><? echo date("d-m-Y", strtotime($StuBirthDate)); ?></td>
                    <td style="text-align:center"><a href="TabStudRegFormPdf.php?A=<? echo base64_encode($StuUniqId); ?>" target="_blank" style="color:green; text-decoration:none;" title="View Profile">View Profile</a></td>
                </tr>
                <?
                }
                if($Count==0)
                {
                ?>
                    <tr>
                        <td style="text-align:center;color:red; vertical-align:middle;" colspan="6">No Records Found...!</td>
                    </tr>
                    <script>$("#Entpdf").prop("disabled", true);</script>
                <?
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
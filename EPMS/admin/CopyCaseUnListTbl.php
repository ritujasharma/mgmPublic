<script>$(".abc").show();</script>
<div class="col-md-12">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="" style="text-align:center">Sr No.</th>
                    <th width="" style="text-align:center">Pr No.</th>
                    <th width="">Exam Name</th>
					<th width="">Subject </th>
					<th width="">Student Description  </th>
					<th width="">Remark Of Incharge  </th>
                </tr>
            </thead>
            <tbody>
			 <?
			$query = "select * from CopyCaseUnFair where EntryStat ='1'";
			$result = fexecute($query);
			$m_count = 0;
			
			while($rows = farray_fetch($result))
			{	
				extract($rows);
				$SubName=get_val("select EsName from ExamSub where EsId='$EsId' limit 1","EsName");
				$EmName=get_val("select EmName from Exams where EmId='$EmId' limit 1","EmName");
				$Remark=get_val("select Remark from CtStuExamAttend where EmId='$EmId' and EsId='$EsId' and RgNo='$RgNo' and AtndFlag='3' and EntryFlag='E' and SnNo='$SnNo' and ExmId='$ExmId' limit 1","Remark");
				$getDesc = get_val("SELECT UnfairType from CtUnfairTypeMaster where Ut_Id='$Remark'","UnfairType");
		   ?>
			<tr>
				<td style="text-align: center;"><? echo ++$m_count; ?></td>
				<td style="text-align: center;"><? echo $RgNo; ?></td>
				<td width=""><? echo $EmName; ?></td>
				<td width=""><? echo $SubName; ?></td>
				<td width=""><? echo $CQuery; ?></td>
				<td width=""><? echo $getDesc; ?></td>
			</tr>
		<?
			}if ($m_count==0) 
			{
				?> <tr>
					<td colspan="6" align="center"><span style="color: red;font-size: 12px;padding: 10px;">No Record Found..!</span></td>
				</tr> <?
			}
		?>
            </tbody>
        </table>
</div>

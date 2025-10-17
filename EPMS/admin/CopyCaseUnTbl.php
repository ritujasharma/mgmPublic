
<div class="col-md-12">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="" style="text-align:center">Sr No.</th>
					<th width="">Subject </th>
					<th width="">Description  </th>
                </tr>
            </thead>
            <tbody>
			<?
			$query = "SELECT * from CopyCaseUnFair where EntryStat ='1' AND RgNo in ( '" . implode($ArrOfStuRgNo, "', '") . "' )";
			$result = fexecute($query);
			$m_count = 0;
			
			while($rows = farray_fetch($result))
			{	
				extract($rows);
				$SubName=get_val("select EsName from ExamSub where EsId='$EsId' limit 1","EsName");
		   ?>
			<tr>
				<td style="text-align: center;"><? echo ++$m_count; ?></td>
				<td width=""><? echo $SubName; ?></td>
				<td width=""><? echo $CQuery; ?></td>
			</tr>
		<?
			}
		?>
            </tbody>
        </table>
</div>


<div class="col-md-12">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="" style="text-align:center">Sr No.</th>
					<th width="">Subject </th>
					<th width="">Type Of Grievance</th>
					<th width="">Description  </th>
					<th width="">View  </th>
                </tr>
            </thead>
            <tbody>
			 <?
			$query = "select * from Grievance where EntryStat ='1'";
			$result = fexecute($query);
			$m_count = 0;
			
			while($rows = farray_fetch($result))
			{	
				extract($rows);
				$SubName=get_val("select EsName from ExamSub where EsId='$EsId' limit 1","EsName");
				$TypOfG=get_val("select CdDesc from codes where CdId='$TypeOfG' and CdType='G_TYPE' limit 1","CdDesc");
				$path="../GrievanceUploads/".$GPath;
		   ?>
			<tr>
				<td style="text-align: center;"><? echo ++$m_count; ?></td>
				<td width=""><? echo $SubName; ?></td>
				<td width=""><? echo $TypOfG; ?></td>
				<td width=""><? echo $GQuery; ?></td>
				<td width=""><?if ($GPath!=''){ ?><a href="<?echo $path;?>" target="_blank" >Click Here</a><? }elseif($GPath==''){ echo "File Not Uploaded"; } ?></td>
			</tr>
		<?
			}
		?>
            </tbody>
        </table>
</div>

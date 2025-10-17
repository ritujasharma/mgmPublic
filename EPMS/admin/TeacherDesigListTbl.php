<table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th>Sn No.</th>
            <th>College Name</th>
            <th>Teacher Name</th>
            <th>Designation</th>
            <th>Mobile Number</th>
            <th style="text-align: center">Email Address</th>
            <th>Residential Address</th>
        </tr>
    </thead>
    <tbody>
    <?
	    $SqlGetStudents="select * from TeacherProfile as a inner join Colleges as b on a.CgId=b.CgId and a.CfFacId='$FacId' and b.CfDsId='$CfDsId'";
		$Count = 0;
		$ResGetStudents=fexecute($SqlGetStudents);
		while($Row=farray_fetch($ResGetStudents))
		{
			extract($Row);
	?>
			<tr>
				 <td><?echo ++$Count;?></td>
				 <td><?echo $CgName;?></td>
				 <td><?echo $FullName." ".$MiddleName." ".$LastName;?></td>
				 <td>
					<?
						$SqlGetDesignation="select DISTINCT (DesigId), TeacherId from TeacherAcadDesig where TeacherId='$TeacherId'";
						$ResGetDesignation=fexecute($SqlGetDesignation);
						while($RowDesignation=farray_fetch($ResGetDesignation))
						{
							extract($RowDesignation);
							$GetDesig=get_val("select DesName from CtDesigMaster where DesId='".$DesigId."' limit 1","DesName");
							
					?>
							<li><?echo $GetDesig;?></li>
					<?
						}
					?>
				</td>
				 <td><?echo $Mobile;?></td>
				 <td style="text-align: center"><?echo $EmailId;?></td>
				 <td><?echo $Address;?></td>
			</tr>
	<?
		}
             if($Count==0)
                {
            ?>
                    <tr>
                        <td style="text-align:center;color:red" colspan="5">No Records Found...!</td>
                    </tr>
            <?
                }
            ?>

    </tbody>
</table>
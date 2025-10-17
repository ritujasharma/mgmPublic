<?
echo $sel_desig_type=$_REQUEST['sel_desig_type'];
?>
<div class="col-md-12">
    <div class="col-md-8 col-md-offset-2 table-responsive" style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="10%" style="text-align:center">Sr No.</th>
					<th width="58%">Designation Name</th>
					<th width="24%">Designation Type</th>
					<th width="12%">Action</th>
                </tr>
            </thead>
            <tbody>
			 <?
			 $condition="";
                if($sel_desig_type!="")
                {
                    $condition="and DesType='$sel_desig_type'";
                }
			$query = "select * from " . TABLE_DESIGMASTER ." where DesStat ='1' $condition";
			$result = fexecute($query);
			$m_count = 0;
			
			while($rows = farray_fetch($result))
			{	
				$Designation_Id = $rows['DesId'];
				$Designation_Name = $rows['DesName'];
				$Designation_Type = $rows['DesType'];
				$m_count ++;
			
		   ?>
			<tr>
				<td width="5%"><? echo $m_count; ?></td>
				<td width="60%"><? echo $Designation_Name; ?></td>
				<td width="25%"><? echo $Designation_Type; ?></td>
				<td width="10%"><a href="desig_master.php?mode=edit&DesId=<?echo $rows['DesId'];?>"><i class="fa fa-pencil" style="color: #000;"></i></a> | <a href="desig_master.php?mode=delete&DesId=<?echo $rows['DesId'];?>" onclick="return confirm('Are you sure?')"><i class="fa fa-trash-o" style="color: #ff0000;"></i></a></td>
			</tr>
		<?
			}
		?>
			
			
			
           
            </tbody>
        </table>
    </div>
</div>

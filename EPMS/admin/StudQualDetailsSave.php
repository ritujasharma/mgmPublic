<style>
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
<?
require_once("../shared/shared_files.php");
extract($_POST);

if($_GET['spcl_value']=='SaveQualification')
{
    $ValidArray=["txt_mob_no","QualLevel", "QualBoard", "QualName","QualPasYr","QualMarkObt","QualMarkTot"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }

    $SqlStudQual="insert into `CtStuQualification`(`QualId`, `UniqId`, `QualLevel`, `QualBoard`, `QualName`, `QualPasYr`, `QualMarkObt`, `QualMarkTot`, `QualGrade`, `QualStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('','$txt_mob_no','$QualLevel','$QualBoard','$QualName','$QualPasYr','$QualMarkObt','$QualMarkTot','$QualGrade','1','E','$login_id','$CurrentTime')";
    $ResStudQual=fexecute($SqlStudQual);
    ?><script>ajax_combo3("StudQualDetailsSave.php","#stu_app","#QualList","",".body_overlay","ShowQualification");</script><?

    $ValidArray=["QualLevel", "QualBoard", "QualName","QualPasYr","QualMarkObt","QualMarkTot"];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    if($ResStudQual)
	{
		new_alert('fa fa-success', 'Success', 'Qualifications Details Saved Succsessfully...!', 'Green', 'close','','','','');
		exit();
	}
    else 
    {
		new_alert('fa fa-warning', 'WARNING', 'Unable To Save Qualifications Details...!', 'Red', 'close','','','','');
		exit();
	}
}

if($_GET['spcl_value']=='ShowQualification')
{
    ?>
    <div class="col-md-12">
		<div class="table-responsive">
			<table id="myTable" class="table table-hover">
				<thead>
					<tr>
						<th>Sr No.</th>
						<th>Qualification Level</th>
						<th>Qualification Name</th>
						<th>Board / University Name</th>
						<th>Passing Year</th>
						<th>Marks Obtained</th>
						<th>Total Marks</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
				<?
					$Sql="select * from CtStuQualification where UniqId='$txt_mob_no' and QualStat='1'"; 
					$Result=fexecute($Sql);
					$Counter=0;
					while($Row=farray_fetch($Result))
					{
						extract($Row);
					?>
						<tr>
                            <td><? echo ++$Counter;?></td>
                            <td><? echo $QualLevel;?></td>
                            <td><? echo $QualBoard;?></td>
                            <td><? echo $QualName;?></td>
                            <td><? echo $QualPasYr;?></td>
                            <td><? echo $QualMarkObt;?></td>
                            <td><? echo $QualMarkTot;?></td>
                            <td><a style="color:red;" href="#" onclick="ajax_combo3('StudQualDetailsSave.php','#stu_app','#QualListSaveMsg','','.body_overlay','DeleteQualification','<? echo $QualId; ?>')">Delete</a></td>
						</tr>
					<?
					}
					if($Counter==0)
					{
					?>
						<tr>
							<td colspan="8" style="text-align:center; color:red;">No Records Found...!</td>
						</tr>
					<?
					}
					?>
				</tbody>
			</table>
		</div>
	</div>
    <?
}

if($_GET['spcl_value']=='DeleteQualification')
{
    $DeleteId=$_REQUEST['del_id'];
    $SqlDelete="update CtStuQualification set QualStat='0' where QualId='$DeleteId' limit 1";
    $ResDelete=fexecute($SqlDelete);
    ?><script>ajax_combo3("StudQualDetailsSave.php","#stu_app","#QualList","",".body_overlay","ShowQualification");</script><?
    if($ResDelete)
	{
		new_alert('fa fa-success', 'Success', 'Qualifications Details Deleted Succsessfully...!', 'Green', 'close','','','','');
		exit();
	}
    else 
    {
		new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Qualifications Details...!', 'Red', 'close','','','','');
		exit();
	}
}
?>
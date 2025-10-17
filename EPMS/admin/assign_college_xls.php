<?
$JqueryInclude='1'; 
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);
$ExmName=GetExmName('1');
$SnName=GetSnName('1'); 
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=TheoryCenterDetails.xls");  
header("Pragma: no-cache");  
header("Expires: 0"); 
echo "<h3>".UNIVERSITY_NAME_HALLTICKET."</h3>"; 
echo "<h4>".UNIVERSITY_ADDRESS."</h4>";
echo "<h4><b>All Theory Center Details</b></h4>";
echo "<h4>Academic Year: ".$SnName. "</h4>";
echo "<h4>Name of Examination: ".$ExmName. "</h4>";

?>

<table border="1" width="100%" style="border-collapse: collapse;">
       	<thead repeat_header="1">
            <tr>		
				<th>Center No</th> 
				<th>Seating Capacity</th>
				<th align="center">Center Session</th>
				<th>Center Code</th> 
				<th align="left">Theory Center</th>
				<th align="left">Name Of Faculty</th>
			</tr>
		</thead>
		<?
		$query="select * from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='TH' and ExmId='1' and th_sr_no!='0' and EntryStat='1' and SnNo='1' order by th_sr_no "; 
		$res=fexecute($query);
		$count=fnum_rows($res);
		while ($data=farray_fetch($res)) 
		{
			extract($data);
			$IntekCp=$data['IntekCp'];
			$cap_sr_no=$data['th_sr_no'];
			$CgId=$data['CgId'];
			$center_code=get_val("select CgCode from ". TABLE_COLLEGE ." where CgId='$CgId'","CgCode");
			$center_name=get_val("select CgName from ". TABLE_COLLEGE ." where CgId='$CgId'","CgName");
			if ($IntekCp=='0')
			{
				$IntekCp="";
			}
			if($CenterSession == '|M|'){$CenterSession ="Morning";}
			elseif($CenterSession == '|E|'){$CenterSession="Evening" ;}
			elseif ($CenterSession=='|M|E|') 
			{
				$CenterSession ="Morning And Evening";
			}
			//print_r($exp=array_filter(explode("|", $CenterSession)));	
			$FacultyName=get_val("select FcDesc from Faculty where CfFacId='$FcId'","FcDesc");
			?>
 			<tr>
				<td align="center"><? echo $cap_sr_no;?></td>
				<td align="center"><?echo $IntekCp;?></td>
				<td align="center"><?echo $CenterSession;?></td>
				<td align="center"><?echo $center_code;?></td>
				<td align="left"><? echo $center_name;?></td>
				<td align="left"><? echo $FacultyName;?></td>
			 </tr>
		<?}?>
	</tbody>
</table><br>

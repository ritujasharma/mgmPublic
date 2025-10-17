
<? 

require("../shared/shared_files.php");
$table_name='Courses';
$sql="select distinct column_name from information_schema.columns where table_name='$table_name'";
$save_result = fexecute($sql);
while($chk = farray_fetch($save_result))
{
	 $column_name[]=$chk['column_name'];
}

$Sql="SELECT  * FROM $table_name";
$res=fexecute($Sql);

$filename = "internal_assesment_".$sel_subject.".csv"; 
$fp = fopen('php://output', 'w');
header('Content-type: application/csv');
header('Content-Disposition: attachment; filename='.$filename); 
$m_count=1;
fputcsv($fp, $column_name);
while($row = farray_fetch($res))
{
    extract($row);
    unset($aa);
    
    foreach($row as $d)
    {
          $aa[]=$d;  
    }
    fputcsv($fp,$aa);
}
fclose($fp);
exit;
?>
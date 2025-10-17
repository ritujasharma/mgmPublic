

<?

require_once("../shared/shared_files.php");

echo $Sql="SELECT * FROM  information_schema.COLUMNS WHERE TABLE_SCHEMA='EDPS1' AND COLUMN_KEY='PRI' AND EXTRA!='auto_increment' AND TABLE_NAME NOT IN ('EsGrades','EsOptions','UnivBoardMaster')";
$Res=fexecute($Sql);
while($Data=farray_fetch($Res))
{
    extract($Data);
  echo  $SqlAuto="ALTER TABLE EDPS1.".$TABLE_NAME." CHANGE ".$COLUMN_NAME."  ".$COLUMN_NAME." ". $COLUMN_TYPE." NOT NULL AUTO_INCREMENT";
  echo "<br>";
    $Res2=fexecute($SqlAuto);
}
    
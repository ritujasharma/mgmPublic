<?
require_once("../shared/shared_files.php");
echo $SqlDocUpload="SELECT FormNo FROM `doc_upload` where FormNo !=0 group by FormNo,DocId having count(DocId) > 1 ORDER BY `doc_upload`.`FormNo` desc limit 4000";
$ResSqlDocUpload=fexecute($SqlDocUpload);
unset($ArrFormNo);
while($DataResDocUpload=farray_fetch($ResSqlDocUpload))
{
	extract($DataResDocUpload);
	$ArrFormNo[]=$FormNo;
}
$ArrFormNo=array_unique($ArrFormNo);

echo $SqlDocForm= "SELECT * FROM `doc_upload` where FormNo IN ('" . implode($ArrFormNo, "', '") . "')  ORDER BY `doc_upload`.`id` DESC";
$ResDocForm=fexecute($SqlDocForm);
$DocumentArray=array();
$DeleteArray=array();
while($FormData=farray_fetch($ResDocForm))
{
	extract($FormData);
	$Key=$FormNo.'_'.$DocId;
	if(!empty($FileName))
	{
		if (array_key_exists($Key,$DocumentArray))
		{
			$DeleteArray[$Key]=$id;
			$Insert="INSERT INTO `Dupli_doc_upload`(`id`, `FormNo`, `RgNo`, `uniq_id`, `FileName`, `DocId`, `DocName`, `LastUpload`, `Remark`, `RmkStatus`, `RmkBy`) VALUES ('$id','$FormNo','$RgNo','$uniq_id','$FileName','$DocId','$DocName','$LastUpload','$Remark','$RmkStatus','$RmkBy')";
			$ResInsert=fexecute($Insert);
			$Delete="delete from doc_upload where id='$id' limit 1";
			$ResDelete=fexecute($Delete);
		}
		else
		{
			$DocumentArray[$Key]=$id;
		}
	}
	else
	{
		$SqlSelect=get_val("select a.id as Ids FROM doc_upload a inner join doc_upload b where a.FormNo=b.FormNo and a.uniq_id=b.uniq_id and a.DocId=b.DocId and a.FormNo='$FormNo' and a.FileName='' and a.uniq_id='$uniq_id' and a.id!=b.id and a.DocId='$DocId' limit 1","Ids");
        if(!empty($SqlSelect))
        {
            $SqlDelete="delete FROM doc_upload where id='$SqlSelect' limit 1";
            $ResDelete=fexecute($SqlDelete);
        }
	}
}
// echo "<br>DeleteArray"; print_r($DeleteArray);
// echo "<br>DocumentArray"; print_r($DocumentArray);
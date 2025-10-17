<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
//delete FROM doc_upload  where id in (select a.id as Ids FROM doc_upload a inner join doc_upload b where a.FormNo=b.FormNo and a.uniq_id=b.uniq_id and a.DocId=b.DocId and a.FormNo='50724' and a.id!=b.id and a.DocId='55' and a.id > b.id)


if(PARAM_CONFIG_MODE=="MUHS")
{
	require("stu_enrollement_muhs.php");
}
elseif(PARAM_CONFIG_MODE=="AHS")
{
	require("stu_enrollement_asam.php");
}
elseif(PARAM_CONFIG_MODE=="DACSTU")
{
	require("stu_enrollement_muhs.php");
}
echo "<br>";
echo "<br>";
echo "<br>";
?>
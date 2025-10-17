<?
ini_set ( 'max_execution_time', 1200000); 
require_once("../shared/shared_files.php");

for($i=0; $i < 4; $i++)
{
	echo "select a.id as Ids FROM doc_upload a inner join doc_upload b where a.id < b.id and a.FormNo=b.FormNo and a.DocId=b.DocId and a.FileName=''  and a.FormNo >= 50086 limit 1,2";die();
	$SqlSelect=get_val("select a.id as Ids FROM doc_upload a inner join doc_upload b where a.id < b.id and a.FormNo=b.FormNo and a.DocId=b.DocId and a.FileName=''  and a.FormNo >= 50086 limit 1","Ids");
	
	echo "<br>".$SqlDelete="delete FROM doc_upload where id='$SqlSelect' limit 1";
	$ResDelete=fexecute($SqlDelete);
}
die();
//http://192.168.1.151:81/Dev/EDPS/admin/DeleteDuplicate.php#



 	//select * from icrregnforms where BatchNo='6' and RgNo='' and CfCoId='5' and stage4='' and CgId='59' and CfApprovStat=''
		//echo $sql="select * from " . TABLE_ICRREGN . " where BatchNo='$m_sel_session' and RgNo='' $QuertCouCondi and CgId='$sel_college'  and $QueryCond";
		//$sql="SELECT * FROM `icrregnforms` WHERE `FormNo` >='50000' and RgNo='' and stage4='' and CfApprovStat='' and FormNo='50054'";
		//$sql="SELECT * FROM `icrregnforms` WHERE `FormNo` >='50000' and RgNo='' and stage4='' and CfApprovStat='' ";
		//echo $sql="SELECT * FROM `icrregnforms` WHERE `FormNo` not in (SELECT `FormNo` FROM `doc_upload` where FormNo >=50232) and FormNo >=50232 limit 1,5";	//die();	
		/*echo $sql="SELECT * FROM `icrregnforms` WHERE `FormNo` not in (SELECT `FormNo` FROM `doc_upload`) and FormNo in ('50337','51436')";	die();	
		$result=fexecute($sql);
		$i=1;
		unset($fetch);
		while($fetch=farray_fetch($result))
		{
			$FormNo=$fetch['FormNo']; //echo "<br>";
			$CfCoId=$fetch['CfCoId']; //echo "<br>";
			$BatchNo=$fetch['BatchNo']; //echo "<br>";
			$uniq_id=$fetch['uniq_id']; //echo "<br>";
			$sel_caste_cert=$fetch['CfCastCert']; //echo "<br>";
			$sel_caste_val=$fetch['CfCastVal']; //echo "<br>";
			$sel_creamy=$fetch['CfCrmLayr']; //echo "<br>";
			$sel_ph=$fetch['PhyHand'];//echo "<br>";
		    $InServiceQuoto=$fetch['InSrvcQuota'];// echo "<br>";
		    $CfFcId=$fetch['CfFcId'];// echo "<br>";


			 $voter=$fetch['CfVoterId'];// echo "<br>";
			 $DegFromMuhs=$fetch['IsMuhsStud'];// echo "<br>";
			echo $Level=get_val("SELECT CfLevelId FROM `Courses` where CfCoId='$CfCoId' and CfFcId='$CfFcId' limit 1","CfLevelId");
			 $DocCondi=GetAsignDocCondi($BatchNo,$CfCoId,$Level);echo "<br>";
			 $sql_Compdoc="select distinct l.DocId, l.DocName from CtListDoc as l join CtAsignDoc as a on l.DocId=a.DocId where $DocCondi  and DocIsDel='1'  order by a.DocOrder";//die();
			$res_Compdoc=fexecute($sql_Compdoc);
			unset($data_Compdoc);
			unset($CompuDocId);
			while($data_Compdoc=farray_fetch($res_Compdoc))
			{
				$CompuDocId[]=$data_Compdoc['DocId'];
			}

			$sql_doc="select distinct l.DocId, l.DocName from CtListDoc as l join CtAsignDoc as a on l.DocId=a.DocId where $DocCondi   order by a.DocOrder";//die();
			$res_doc=fexecute($sql_doc);
			unset($data_doc);
			while($data_doc=farray_fetch($res_doc))
			{
				$DocId=$data_doc['DocId'];
				$DocName=$data_doc['DocName'];
				
				if($sel_caste_cert=='1' and $DocId=='3'){$FileName=$DocId;}
				if($sel_caste_cert=='0' and $DocId=='3'){$FileName=$DocId;}
				
				if($sel_caste_val=='1'  and $DocId=='4'){$FileName=$DocId;}
				if($sel_caste_val=='0'  and $DocId=='4'){$FileName=$DocId;}
				if($sel_creamy=='1'  and $DocId=='15'){$FileName=$DocId;}
				if($sel_creamy=='0'  and $DocId=='15'){$FileName=$DocId;}
				
				if($sel_ph=='y' and $DocId=='19'){$FileName=$DocId;}
				if($InServiceQuoto=='1' and $DocId=='42'){  $FileName=$DocId;}
				if($InServiceQuoto=='1' and $DocId=='43'){ $FileName=$DocId;}
				if($InServiceQuoto=='1' and $DocId=='44'){ $FileName=$DocId;}
				if($InServiceQuoto=='1' and $DocId=='45'){ $FileName=$DocId;}
				//if($voter=='Not Issued' and $DocId=='20'){$FileName=$DocId;}
				if($voter=='Upload Form C' and $DocId=='20'){$FileName=$DocId;}
				if($sel_caste_val=='2' and $DocId=='47'){$FileName=$DocId;}
				if($DegFromMuhs=='2' and $DocId=='46'){$FileName=$DocId;}
				if($DegFromMuhs=='3' and $DocId=='12'){$FileName=$DocId;}
				$last_updated=date("Y-m-d h:i:s");
				//echo "select count(*) as num from doc_upload where FormNo='$FormNo' and uniq_id='$uniq_id' and DocId='$DocId' limit 1";
				$ChkDupli=get_val("select count(*) as num from doc_upload where FormNo='$FormNo' and uniq_id='$uniq_id' and DocId='$DocId' limit 1","num");
				if($ChkDupli =='0')
				{
					if($FileName==$DocId){
						echo $sql_insert="INSERT INTO `doc_upload`(`id`, `FormNo`, `RgNo`, `uniq_id`, `FileName`, `DocId`, `DocName`, `LastUpload`)
					VALUES ('','$FormNo','','$uniq_id','','$DocId','','$last_updated')"; echo "<br>";
					$res_insert=fexecute($sql_insert);
					}
					if(in_array($DocId, $CompuDocId))
					{
						echo $sql_insert="INSERT INTO `doc_upload`(`id`, `FormNo`, `RgNo`, `uniq_id`, `FileName`, `DocId`, `DocName`, `LastUpload`)
						VALUES ('','$FormNo','','$uniq_id','','$DocId','','$last_updated')"; echo "<br>";
						$res_insert=fexecute($sql_insert);
					}
					
				}
				
			}
		}*/
?>
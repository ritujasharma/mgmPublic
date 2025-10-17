<? 
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$CdCode=$_REQUEST['CdCode'];
$ExmSrNo=GetExmSrNo($ExmId);
$SnSrNo=GetSnSrNo($sel_session);
if($sel_sup_fact!="" and $sel_faculty=="")
{
	$sql_sf="select CfFacId from Faculty where SFacId='$sel_sup_fact'";
	$res_sql=fexecute($sql_sf);
	while ($data=farray_fetch($res_sql)) 
	{
		$CfFacId[]=$data['CfFacId'];
	}

	$Condi=" where CfFcId in ( '" . implode($CfFacId, "', '") . "' ) and CfCgActiveStat!='0' order by CgCode";
}elseif($sel_faculty!="" and $sel_sup_fact!="") 
{
	$Condi=" where CfCgActiveStat!='0' and CfFcId='$sel_faculty' order by CgCode";
}else{
	$Condi=" where CfCgActiveStat!='0'";
}
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=College_Master.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  
$setSql = "SELECT * FROM Colleges $Condi";  
$setRec = fexecute($setSql); 
		echo "<table border='1' style=' border-collapse: collapse;'>";
		echo "<tr><th style='text-align:left'>Sr. No.</th><th style='text-align:left'>College Code </th><th style='text-align:left'>College Name</th><th style='text-align:left'>Faculty Name</th><th style='text-align:left'>College Type</th><th style='text-align:left'>Address</th><th style='text-align:left'>Affilation Status</th><th style='text-align:left'>District</th><th style='text-align:left'>Division</th><th style='text-align:left'>Taluka</th><th style='text-align:left'>Principal Name</th><th style='text-align:left'>Principal Mobile No.</th><th style='text-align:left'>Principal Email ID</th><th style='text-align:left'>Website Address</th><th style='text-align:left'>Eligibility College Type</th><th style='text-align:left'>Academic College Type</th><th style='text-align:left'>Affilated To</th></tr>"; 
			$count=0;
			while ($rec = farray_fetch($setRec)) 
			{ 
				extract($rec);
				$Fac_name = get_val("select FcDesc from Faculty where CfFacId='$CfFcId'","FcDesc");

				$col_type=get_val("select CoType from CtCoType where CTypeId='$CfCgType'","CoType");

				$Aff_stat=get_val("select CdCode FROM codes where CdType='AFL' and CdCode='$CfCgAffStat'","CdCode");
				if($Aff_stat == 'CA')
				{
					$Aff_stat = "Currently Affilated";
				}
				elseif ($Aff_stat == 'PA') {
					$Aff_stat = "Previously Affilated";
				}
				elseif ($Aff_stat == 'NA') {
					$Aff_stat = "Not Affilated";
				}

				$District = get_val("select DsName from Districts where CfDsId='$CfDsId'","DsName");

				$CfDivId = get_val("select CfDivId from Districts where CfDsId='$CfDsId'","CfDivId");
				$Division = get_val("select DivName from CfDivision where DivId='$CfDivId'","DivName");
				$EliColType=get_val("select CoType from CtCoType where CTypeId='$CfCgType'","CoType");
				$AcadmicColType=get_val("select CoType from CtCoType where CTypeId='$CfCgTypeAcad'","CoType");
				if($CfCgAffTo == '1' and $CfCgAffTo != '')
				{
					$CfCgAffTo = "MUHS";
				}
				elseif ($CfCgAffTo == '0' and $CfCgAffTo != '') {
					$CfCgAffTo = "Other Than MUHS";
				}
			
				echo "<tr><td>".++$count."</td><td>".$CgCode."</td><td style='text-align:left'>".$CgName."</td><td style='text-align:left'>".$Fac_name."</td><td style='text-align:left'>".$col_type."</td><td style='text-align:left'>".$CfAdd1." ".$CfAdd2."</td><td style='text-align:left'>".$Aff_stat."</td><td style='text-align:left'>".$District."</td><td style='text-align:left'>".$Division."</td><td style='text-align:left'>".$TnName."</td><td style='text-align:left'>".$CfCgPrinName."</td><td style='text-align:left'>".$CfCgPrinContact."</td><td style='text-align:left'>".$CfCgPrinEmail."</td><td style='text-align:left'>".$CfCgWeb."</td><td style='text-align:left'>".$EliColType."</td><td style='text-align:left'>".$AcadmicColType."</td></td><td style='text-align:left'>".$CfCgAffTo."</td></tr>";	  
			}  
				echo "</table>";
?>
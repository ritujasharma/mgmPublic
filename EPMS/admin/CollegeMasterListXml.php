<? 
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
 extract($_POST);
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$CdCode=$_REQUEST['CdCode'];
$ExmSrNo=GetExmSrNo($ExmId);
$SnSrNo=GetSnSrNo($sel_session);
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=College_Master.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  
$setSql = "SELECT CgCode,CgName,CfFcId,CfCgType,CfAdd1,CfAdd2 ,CfCgAffStat,CfDsId FROM Colleges";  
$setRec = fexecute($setSql); 
		echo "<table border='1' style=' border-collapse: collapse;'>";
		echo "<tr><th style='text-align:left'>Sr. No.</th><th style='text-align:left'>College Code </th><th style='text-align:left'>College Name</th><th style='text-align:left'>Faculty Name</th><th style='text-align:left'>College Type</th><th style='text-align:left'>Address</th><th style='text-align:left'>Affilation Status</th><th style='text-align:left'>District</th><th style='text-align:left'>Division</th></tr>"; 
		//echo "select DivName from CfDivision where DivId='$CfDivId'";
			$count=0;
			while ($rec = farray_fetch($setRec)) 
			{ 
				extract($rec);
				$Fac_name = get_val("select FcDesc from Faculty where CfFacId='$CfFcId'","FcDesc");

				$col_type=get_val("select CoType from CtCoType where CTypeId='$CfCgType'","CoType");

				$Aff_stat=get_val("select CdCode FROM codes where CdType='AFL' and CdCode='$CfCgAffStat'","CdCode");

				$District = get_val("select DsName from Districts where CfDsId='$CfDsId'","DsName");

				$CfDivId = get_val("select CfDivId from Districts where CfDsId='$CfDsId'","CfDivId");
				$Division = get_val("select DivName from CfDivision where DivId='$CfDivId'","DivName");
				
				echo "<tr><td>".++$count."</td><td>".$CgCode."</td><td style='text-align:left'>".$CgName."</td><td style='text-align:left'>".$Fac_name."</td><td style='text-align:left'>".$col_type."</td><td style='text-align:left'>".$CfAdd1." ".$CfAdd2."</td><td style='text-align:left'>".$Aff_stat."</td><td style='text-align:left'>".$District."</td><td style='text-align:left'>".$Division."</td></tr>";	  
			}  
				echo "</table>";
?>
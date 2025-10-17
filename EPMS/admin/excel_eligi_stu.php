<?
/*require_once("../shared/shared_files.php");

$col=array('RgNo','CgCode','CoCode','Name','Father','CfLastName','Mother','Sex','BirthDate','Caste','Nation','Country','Addr1','Mobile','EMail','Aadhar', 'PhyHand','app_date','CfVoterId','CfQuotaId','CfDomicile','CfState','CfAdmiDate','CfAdmiCate','CfCetType','CfCetMk','CfCetPer','CfFnameMar','CfMnameMar','CfLnameMar','CfMotherMar','CfUrduMk','CfEngliMk','CfPhyMk','CfChemMk','CfBioMk','CfPcbMk','CfRegElgFee','CfFcId', 'CfCoId','CfEligiDate','CfSpclRes','CfOthRes','CfOrgDonate','CfBoardName','CfCastCert','CfCastVal','CfCrmLayr','CfOthDetails','FormNo');

//print_r($col);

$header_col=array('RegistrationNo','College','Course','Name','Father','LastName','Mother','Gender','BirthDate','Caste','Nation','Country','Address','Mobile','EMail','Aadhar', 'PhyHand','app_date','VoterId','QuotaId','Domicile','State','AdmissionDate','AdmissionCategory','CetType','CetMarks','CetPercentage','Marathi Firstname','Marathi Middlename','Marathi Lname','Marathi Mother Name','Urdu Marks','Englih Marks','Physics Marks','Chemistry Marks','Biology Marks','Pcb Marks','RegElgFee','FcId', 'CoId','EligibilityDate','SpecialReservation','OtherReservation','OrganDonate','BoardName','CasteCertificate','CasteValidity','CreamLayer','OtherDetails','FormNo');


$sql2 = "select DocId,DocName FROM CtListDoc order by DocId";

$result2 = fexecute($sql2);
while($row2=farray_fetch($result2))

{
$Arr_MstDocId[]=$row2['DocId'];
$col2[]=$row2['DocName'];
}



//$merg_col= array_merge($col,$col2);
$merg_col= array_merge($header_col,$col2);



//implode function to fetch the values of selected column names only

$sql_fetch="select ". implode(",",$col) ." from icrregnforms where BatchNo='$m_sel_session' and RgNo!='' and CfCoId='$m_sel_course' and stage4='yes' and CfApprovStat='H' and CgId='$sel_college'";

$file_name="eligible_stu_list";
header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-type: application/x-msdownload");
header("Content-Disposition: attachment; filename=$file_name.xls");
header("Pragma: no-cache");
header("Expires: 0");   

echo "$header\n<h4><center><b>Maharashtra University of Health Sciences</b></center></h4>";
echo "<table border='1' style=' border-collapse: collapse;'>";
//to print the column names
echo "<tr><th>". implode("</th><th>",$merg_col) ."</th></tr>";
			$res_fetch=fexecute($sql_fetch);
			while($data_fetch=farray_fetch($res_fetch))
			{
				for($i=0;$i<sizeof($col);$i++)
				{
					$array[]=$data_fetch[$col[$i]];
				} 
				if($array[49])
				{
					$sqlcheck = "select DocId from doc_upload where FormNo ='$array[49]' order by DocId";
					$rescheck=fexecute($sqlcheck);
					while($datacheck=farray_fetch($rescheck))
					{
						$Arr_DocUpl[]=$datacheck['DocId'];
					}
					foreach($Arr_MstDocId as $key => $val)
					{
						if(in_array($val,$Arr_DocUpl))
						{
							$Arr_FinalDoc[]="Yes";
						}else{
							$Arr_FinalDoc[]="No";
						}
					}
				}
				
				$Arr_Disp=array_merge($array,$Arr_FinalDoc);
				//print_r($Arr_Disp); 
				
				if($Arr_Disp[1]) //CgCode 
				{   
					$Arr_Disp[1]=get_val("select CgName from Colleges where CgCode='$Arr_Disp[1]'","CgName");
				}
				
				if($Arr_Disp[2]) //CoCode 
				{   
					$Arr_Disp[2]=get_val("select CoName from Courses where CoCode='$Arr_Disp[2]'","CoName");
				}
				
				if($Arr_Disp[7]=='M'){$Arr_Disp[7]='Male';} //Sex
				elseif($Arr_Disp[7]=='F'){$Arr_Disp[7]='Female';}
				elseif($Arr_Disp[7]=='T'){$Arr_Disp[7]='Transgender';}
				
				
				if($Arr_Disp[10]=='IN'){$Arr_Disp[10]='Indian';} //Nation
				elseif($Arr_Disp[10]=='O'){$Arr_Disp[10]='Other';}
				
				if($Arr_Disp[11]) //Country
				{   
					$Arr_Disp[11]=get_val("select CountryName from CtCountryMaster where CountryId='$Arr_Disp[11]'","CountryName");
				} 
				
				
				if($Arr_Disp[16]=='n'){$Arr_Disp[16]='No';} //phy handicap
				elseif($Arr_Disp[16]=='y'){$Arr_Disp[16]='Yes';}
				
				
				 if($Arr_Disp[19]) //CfQuotaId
				{   
					$Arr_Disp[19]=get_val("select QuotaName from CtQuotaType where QuotaId='$Arr_Disp[19]'","QuotaName");
				} 
				
				if($Arr_Disp[21]) //CfState
				{   
					$Arr_Disp[21]=get_val("select state_name from CtState where state_id='$Arr_Disp[21]'","state_name");
				}
				
				
				if($Arr_Disp[38]) //CfFcId 
				{   
					$Arr_Disp[38]=get_val("select FcDesc from Faculty where CfFacId='$Arr_Disp[38]'","FcDesc");
				}
				
				if($Arr_Disp[39]) //CfCoId 
				{   
					$Arr_Disp[39]=get_val("select CoName from Courses where CfCoId='$Arr_Disp[39]'","CoName");
				}
				
				if($Arr_Disp[41]) //CfSpclRes 
				{   
					
					$search = 'ABC' ;
					$Arr_Disp[41] = str_replace($search, '', $Arr_Disp[41]) ;
				}
				
				if($Arr_Disp[43]=='0'){$Arr_Disp[43]='No';} //CfOrgDonate
				elseif($Arr_Disp[43]=='1'){$Arr_Disp[43]='Yes';}
				
				if($Arr_Disp[45]=='0'){$Arr_Disp[45]='No';} //CfCastCert
				elseif($Arr_Disp[45]=='1'){$Arr_Disp[45]='Yes';}
				elseif($Arr_Disp[45]==''){$Arr_Disp[45]='NA';}
				
				if($Arr_Disp[46]=='0'){$Arr_Disp[46]='No';} //CfCastVal
				elseif($Arr_Disp[46]=='1'){$Arr_Disp[46]='Yes';}
				elseif($Arr_Disp[46]==''){$Arr_Disp[46]='NA';} 
				
				if($Arr_Disp[47]=='0'){$Arr_Disp[47]='No';} //CfCrmLayr
				elseif($Arr_Disp[47]=='1'){$Arr_Disp[47]='Yes';}
				elseif($Arr_Disp[47]==''){$Arr_Disp[47]='NA';}  
				
				
			//to print the data
            echo "<tr><td>". implode("</td><td>",$Arr_Disp) ."</td></tr>";	
			//array flushed for reuse
            unset($array);
            unset($Arr_DocUpl);
            unset($Arr_FinalDoc);
            unset($Arr_Disp); 
            }		
echo "</table>";*/
?>
<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
$sel_faculty=$_REQUEST['sel_faculty'];
$m_sel_course = $_REQUEST['sel_course']; 
$sel_level = $_REQUEST['sel_level'];  
$sel_college=$_REQUEST['sel_college'];
$m_sel_session=$_REQUEST['sel_session'];
$condi="LevelId='0' and SnNo='$m_sel_session' and CoId='$m_sel_course' order by DocOrder asc";
 $sqlAssi="SELECT * FROM ".TABLE_AsignDoc." where $condi";
$resAssi=fexecute($sqlAssi);
 
 if(mysql_num_rows($resAssi) > 0)
 {
    while($Assi=farray_fetch($resAssi)) {  $ArrDocId[]=$Assi['DocId']; $ArrIsCompl[]=$Assi['IsCompl'];}
 }
 else
 {
 	 $condi="LevelId='$sel_level' and SnNo='$sel_session' and CoId='0' order by DocOrder asc";
      $sqlAssi="SELECT * FROM ".TABLE_AsignDoc." where $condi";
    $resAssi=fexecute($sqlAssi);
    while($Assi=farray_fetch($resAssi)) {  $ArrDocId[]=$Assi['DocId']; $ArrIsCompl[]=$Assi['IsCompl']; }
 }
 
$ImpDocId="'".implode("','", $ArrDocId)."'";
$SqlDocList="select DocId,DocName,DocShName from CtListDoc where DocId in ($ImpDocId) and IsReport='1'";
$ResDocList=fexecute($SqlDocList);
while($GetDocList=farray_fetch($ResDocList))
{
	extract($GetDocList);
	$ArrayDocId[]=$DocId;
	//$ArrayDocName[]=$DocName;
	$DocShName=$DocShName;
	if(!empty($DocShName))
	{
		$ArrayDocName[]=$DocShName;
	}else{

	$ArrayDocName[]=$DocName;
	}
}

$file_name="eligible_stu_list";
header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-type: application/x-msdownload");
header("Content-Disposition: attachment; filename=$file_name.xls");
header("Pragma: no-cache");
header("Expires: 0");   
?>
<!DOCTYPE html>
<html>
<head>
<style type="text/css">
	.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:10px!important;
	text-align:center;
	  /*width: 100%;*/  

}

table tr td {
    border: 1px solid #eee;
	font-size:12px!important;
	text-align:center;
}
</style>
</head>
<body>
	<table width="100%"  border="1">
	<tr>
	 <? include 'ElistudListTbl.php' ?>
	</table> 
	<?  $intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$m_sel_session' And CfCoId='$m_sel_course' And CfCgId='$sel_college' and CfLevelId='$sel_level'","Intake");
	
		  $Admitd_stud=get_val("select count(*) As num from icrregnforms where BatchNo='$m_sel_session' AND CfCoId='$m_sel_course' AND CgId='$sel_college'","num");
	?>
	<br>
	<table width="100%" border="1">
		<tr>
			<td style="font-size: 10px;"><?echo"<b>Intake:</b> " .$intake;?></td>
			<td style="font-size: 10px;"><? echo"<b>Admitted: </b>" .$Admitd_stud; ?></td>
			<td style="font-size: 10px;"><? echo"<b>Vacant:</b>" .$vacant=($intake - $Admitd_stud);?></td>
			
		</tr>
	</table>
</body>
</html>

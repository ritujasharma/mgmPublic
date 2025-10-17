
			<table class="table mytable table-hover table-bordered" style="margin-bottom:0px;">
			<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
			<th style="font-size: 22px;" width="4%" rowspan="2">Sr.No.</th>
			<th style="font-size: 22px;" width="20%" rowspan="2">Name of the Studentas per Last Qualifying Degree</th>
			<th style="font-size: 22px;" rowspan="2">Mobile</th>
			<th style="font-size: 22px;" rowspan="2">Graduated from MUHS</th>
			<th style="font-size: 22px;" rowspan="2">Organ Donor </th>
			<th style="font-size: 22px;" rowspan="2">Quota</th>
			<th style="font-size: 22px;" rowspan="2">Date of Admission</th>
			<th style="font-size: 22px;" rowspan="2">Student Category</th>
			<th style="font-size: 22px;" rowspan="2">Admitted under Category</th>
			<th style="font-size: 22px;" rowspan="2">CET Type</th>
			<!-- <th style="font-size: 22px;">Nationality / Domicile</th> -->
			<!-- <th>CET Marks</th> -->

			<?
				foreach($ArrayDocId as $Index => $DocIds) 
				{
					$DocNames=$ArrayDocName[$Index];
					//$Reportorder=$ArrayReportorder[$Index];

			?>
			
			<th style="font-size: 22px;"><? echo $DocNames;?></th>

			<? } ?>
			</tr>

			<tr style="background-color: #d8d6d4;">
				<?foreach($ArrayDocId as $Index2 => $DocIds) 
				{ 
					$Reportorder=$ArrayReportorder[$Index2];?>
				<td style="font-size: 22px;"> <? echo "(". $Reportorder.")";?></td>
				<? } ?>
			</tr>
				<?php 
				//$sql="select FormNo,uniq_id,RgNo,Name,Father,CfLastName,Mobile,IsMuhsStud,CfOrgDonate,Sex,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date,CfQuotaId,CfState,CfIsProv,Branch,CfCastVal,CfCrmLayr,CfCastCert from " . TABLE_ICRREGN . " where BatchNo='$m_sel_session' and CfCoId='$m_sel_course' and stage4='yes' and CfApprovStat='H' and CgId='$sel_college'";
				  $sql="select FormNo,uniq_id,RgNo,Name,Father,CfLastName,Mobile,IsMuhsStud,CfOrgDonate,Sex,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date,CfQuotaId,CfState,CfIsProv,Branch,CfCastVal,CfCrmLayr,CfCastCert,CfAdmiDate from " . TABLE_ICRREGN . " where BatchNo='$m_sel_session' and CfCoId='$m_sel_course' and  CgId='$sel_college'";
				/*if($sel_college=='All')
				{
				   $sql="select FormNo,uniq_id,RgNo,Name,Father,CfLastName,Mobile,IsMuhsStud,CfOrgDonate,Sex,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date,CfQuotaId,CfState,CfIsProv,Branch,CfCastVal,CfCrmLayr,CfCastCert,CfAdmiDate from " . TABLE_ICRREGN . " where BatchNo='$m_sel_session' and CfCoId='$m_sel_course' and  CgId='$sel_college'";
				}*/
			
				$result=fexecute($sql);
				$sr_no=1;
				while($rows=farray_fetch($result))
				{
						
						$fname=$rows['Name'];
						$mname=$rows['Father'];
						$lname=$rows['CfLastName'];
						$Mobile=$rows['Mobile'];
						$FormNo=$rows['FormNo'];
						$uniq_id=$rows['uniq_id'];
						$IsMuhsStud=$rows['IsMuhsStud'];
						if($IsMuhsStud=='0')
						{
							$IsMuhsStud='N';
						}
						elseif ($IsMuhsStud=='1') {
							$IsMuhsStud='Y';
						}
						else{
							$IsMuhsStud='N';
						}
						$CfOrgDonate=$fetch['CfOrgDonate'];
						if($CfOrgDonate=='0')
						{
							$CfOrgDonate='N';
						}
						elseif ($CfOrgDonate=='1') {
							$CfOrgDonate='Y';
						}
						else{
							$CfOrgDonate='N';
						}
						$Caste=$rows['Caste'];
						$CasteName=get_val("Select CatName from CtCatMaster where CatId='$Caste'","CatName");
						$CfAdmiCate=$rows['CfAdmiCate'];
						$AdmiCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$CfAdmiCate'","CatCode");
						$CfCetType=$rows['CfCetType'];
						$CfCetTypeName=get_val("select EntName from ". TABLE_EntranceExm ." where EntId='$CfCetType'","EntName");
						 $sqldoc="select FormNo,uniq_id from icrregnforms where BatchNo='$m_sel_session' and CfCoId='$m_sel_course' and stage4='yes' and CfApprovStat='H' and CgId='$sel_college'";
											
						 $Docid=get_val("select DocId,FormNo,uniq_id from doc_upload  where FormNo in(select FormNo from icrregnforms where  BatchNo='$m_sel_session' and CfFcId='$sel_faculty' and CgId='$sel_college' and CfCoId='$sel_course') " ,"DocId");
						
						//$Docuploded = get_val("select id from doc_upload where FormNo='$FormNo' and uniq_id='$uniq_id' and DocId='$Docid' limit 1","id");
						
						
						$admi_date1=$rows['CfAdmiDate'];	
						$admi_date = date("d-m-y", strtotime($admi_date1));
						$clg_name=get_val("select CgName from Colleges where CgId='$clg_id'","CgName");
						$course_code=$rows['CCoCode'];
						$course_id=$rows['CfCoId'];
						$course_name=get_val("select CoName from Courses where CfCoId='$course_id'","CoName");
						$intake=$rows['Intake'];
						$QuotaId=$rows['CfQuotaId'];
						$QuotaName=get_val("Select QuotaName from " . TABLE_QUOTA . " where QuotaId='$QuotaId'","QuotaName");		
						$state_id=$rows['CfState'];
						$domicile=get_val("Select state_name from " . TABLE_STATE . " where state_id='$state_id'","state_name");
						if($domicile=='')
						{
							$domicile='N';
						}
						$Caste=$rows['Caste'];	
						$CasteName=get_val("Select CatName from CtCatMaster where CatId='$Caste'","CatName");
						$CfAdmiCate=$rows['CfAdmiCate'];
						$AdmiCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$CfAdmiCate'","CatCode");	
						$CfCetType=$rows['CfCetType'];
						$CfCetTypeName=get_val("select EntName from ". TABLE_EntranceExm ." where EntId='$CfCetType'","EntName");		
						$CfCetMk=$rows['CfCetMk'];		
						
					?>
					<tr>
						<td style="font-size: 22px;" ><? echo $sr_no++;?></td>
						<td style="font-size: 22px; text-align: left;"><? echo $lname." ".$fname." ".$mname; ?></td>
						<td style="font-size: 22px;"><? echo $Mobile;?></td>
						<td style="font-size: 22px;" ><? echo $IsMuhsStud;?></td>
						<td style="font-size: 22px;"><? echo $CfOrgDonate;?></td>
						<td style="font-size: 22px;"><? echo $QuotaName;?></td>
						<td style="font-size: 22px;"><? echo $admi_date;?></td>
						<td style="font-size: 22px;"><? echo $CasteName;?></td>
						<td style="font-size: 22px;"><? echo $AdmiCatName;?></td>
						<td style="font-size: 22px;"><? echo $CfCetTypeName;?></td>
						<!-- <td style="font-size: 22px;"><? echo $domicile;?></td> -->
					<!-- 	<td><? echo $CfCetMk;?></td> -->
						<? 
							foreach ($ArrayDocId as $Index2 => $DocId2) 
							{
							 	$ChkUplodStatus = get_val("select DocId from doc_upload where FormNo='$FormNo' and uniq_id='$uniq_id' and DocId='$DocId2' limit 1","DocId");
							 	//echo "select DocId from doc_upload where FormNo='$FormNo' and uniq_id='$uniq_id' and DocId='$DocId2' limit 1";
							 	if($ChkUplodStatus != '')
							 	{
							 		$ChkUplodStatus = '';
							 	}
							 	else{
							 		$ChkUplodStatus='';
							 	}
							 	?>
						<td style="font-size: 22px;"><?echo $ChkUplodStatus;?></td>
							<? } ?>
					</tr>

					
				<? } 
				
				?>
				</tbody>
			</table>
			

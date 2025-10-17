<div class="container-fluid" id="ListDiv">
<div class="col-md-12">
	<h4>Block Master Details</h4>
		<div class="row">
			<div class="">
				<table class="table mytable table-bordered table-inverse" style="margin-bottom:0px;width: 100%;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="5%" style="text-align:center;">Center No</th>
						<th width="5%" style="text-align:center;">Seating Capacity</th>
						<th width="15%" style="padding-left:10px;">Theory Center College Code</th>
						
						<th width="15%" style="padding-left:10px;">Course</th>
						<th width="10" style="text-align:center;">No.Of Block</th>
						<th width="10%" style="text-align:center;">Block Capacity</th>
						<th width="10%" style="text-align:center;">Block Name</th>
						<th width="15%" style="text-align:center;display: none;">Block Session</th>
					</tr>
				
				<div class="">
					<?
						
					$query="select distinct(CoId), FacId from CtAssign_student_th where CenterId='$sel_center' and ExmId='$ExmId' and EntryStat='1' and SnNo='$sel_session'";
					$disabled="";
					$res=fexecute($query);unset($CoIdExplode);unset($NoOfBlock);
					while ($data1=farray_fetch($res)) 
					{	
						extract($data1);
						$Collegequery="select * from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='TH' and ExmId='$ExmId' and SnNo='$sel_session' and EntryStat='1' and CgId='$sel_center' order by th_sr_no limit 1";//and CoId Like '%|$CoId|%'
						
						$ResCollege=fexecute($Collegequery);
						while ($data=farray_fetch($ResCollege)) 
						{
						$disabled="readonly";
						$id=$data['id'];
						$cap_sr_no=$data['th_sr_no'];
						$IntekCp=$data['IntekCp'];
						if ($cap_sr_no=='0') 
						{
						 	$cap_sr_no="";
						}
						if ($IntekCp=='0') {
							$IntekCp="";
						} 
						$CgId=$data['CgId'];
						$NoOfBlockexp=explode("|",$data['NoOfBlock']);
						$ArrNoOfBlock=array_filter($NoOfBlockexp);
						$CodeExpl=explode("|",$data['CoId']);
						$ArrCoIdExplode=array_filter($CodeExpl);

						/*if ($NoOfBlock=='0')
						{
							$NoOfBlock="";
						}*/
						$SessionCenter=$data['CenterSession'];
						$exp=explode("|", $SessionCenter);
						$center_code=get_val("select CgCode from ". TABLE_COLLEGE ." where CgId='$sel_center'","CgCode");
						$center_name=get_val("select CgName from ". TABLE_COLLEGE ." where CgId='$sel_center'","CgName");
				 ?>

					<tr>
						<td width="5%" style="text-align:center;">
							<input type="text" id="sr_no_cap_<?echo $CoId?>" name="sr_no_cap_<?echo $CoId?>" maxlength="4" value="<? echo $cap_sr_no; ?>" style="width: 60%" <? if($m_mode=='edit' or $cap_sr_no==''){$disabled=''; }else echo $disabled; ?> onmouseleave="myFunction(this.value,'#sr_error_<?echo $CoId?>','sr_no_cap_<?echo $CoId?>','sr_no_th','<? echo $ExmId ?>');" onkeypress="return isNumber(event)" ><br>
							
							<input type="hidden" name="hid_<?echo $CoId?>" value="<? echo $cap_sr_no; ?>">
							<span id="sr_error_<?echo $CoId?>" style="color: red;font-size: 12px;"></span>
						</td>
						<td width="5%" style="text-align:center;">
							<input type="text" id="sit_cap_<?echo $CoId?>" name="sit_cap_<?echo $CoId?>" maxlength="4" value="<? echo $IntekCp; ?>" style="width: 60%" <? if($m_mode=='edit' or $IntekCp==''){$disabled=''; }else echo $disabled; ?> onmouseleave="myFunction(this.value,'#int_error_<?echo $CoId?>','sit_cap_<?echo $CoId?>','IntekCp','<? echo $ExmId ?>');" onkeypress="return isNumber(event)" ><br>
							
							<input type="hidden" name="hidint_<?echo $CoId?>" value="<? echo $IntekCp; ?>">
							<span id="int_error_<?echo $CoId?>" style="color: red;font-size: 12px;"></span>
						</td>
						<td width="15%" style="padding-left:10px;"><input type="hidden" name="<? echo $center_code;?>" value="<? echo $center_code;?>"><? echo $center_code;?>
						</td>
						<?	
							
							
						?>
						
						<td width="30%" style="padding-left:10px;">
							<?
							echo $CourseName=get_val("select CoName from Courses where CfCoId='$CoId' and EntryStat='1' limit 1","CoName")."<br>";
							?>
						</td>
						<?
							$CoIdIndex=array_search($CoId, $ArrCoIdExplode);
							$NoOfBlock=$ArrNoOfBlock[$CoIdIndex];
						?>
						<td width="10%" style="text-align:center;">
							<?

							?>
							<input type="text" min="1" name="block_<?echo $CoId?>" id="block_<?echo $CoId;?>" value="<? echo $NoOfBlock; ?>" maxlength="4" onchange="return addFields('block_<?echo $CoId;?>','addno_<?echo $CoId;?>','<?echo $CoId;?>','<? echo $IntekCp;?>'),ajax_combo3('assign_sitting_capacity_save.php','#assign_center','#addno1_<?echo $CoId?>','','.body_overlay','BlockName_<?echo $CoId?>'),ajax_combo3('assign_sitting_capacity_save.php','#assign_center','#addno2_<?echo $CoId?>','','.body_overlay','BlockSession_<?echo $CoId?>');" onkeypress="return isNumber(event)" >
							
							
						</td>
						<?
						if ($NoOfBlock!='') 
						{
							
							$sqlCtAssiColgThExChild="select BolckCapacity,BlockName,BlockSession from CtAssiColgThExChild where CtAssignId='$id' and CoId='$CoId' and EntryStat='1'";
							unset($ArrBolckCapacity);unset($ArrExpBlock);
							unset($ArrBlockName);unset($ArrExpBlockName);
							unset($ArrBlockSession);unset($ArrBlkSes);
							$resCtAssiColgThExChild=fexecute($sqlCtAssiColgThExChild);
							while ($dataCtAssiColgThExChild=farray_fetch($resCtAssiColgThExChild)) 
							{
								$ExpBlockCap=$dataCtAssiColgThExChild['BolckCapacity'];
								$ArrExpBlock=explode("|", $ExpBlockCap);
								$ArrBolckCapacity=array_filter($ArrExpBlock);
								$ExpBlockName=$dataCtAssiColgThExChild['BlockName'];
								$ArrExpBlockName=explode("|", $ExpBlockName);
								$ArrBlockName=array_filter($ArrExpBlockName);
								$BlkSes=$dataCtAssiColgThExChild['BlockSession'];
								$ArrBlkSes=array_filter(explode("|", $BlkSes));	
								$ArrBlockSession=$ArrBlkSes;	
							}
							
						}
						?>
						<td  width="10%" style="text-align:center;">
							<div id="addno_<?echo $CoId?>">
								<?php
									if ($NoOfBlock!="") 
									{
										foreach ($ArrBolckCapacity as $key => $BolckCapacity) 
										{
											?>
											<input type="text" min="1" onkeypress="return isNumber(event)" maxlength="4" name="BlockCapacity<?echo $CoId.$key?>" value="<? echo $BolckCapacity; ?>">
											<?
										}
									}
								?>
							</div>
						</td>
						<td  width="10%" style="text-align:center;">
							<div id="addno1_<?echo $CoId?>">
								<?php
									if ($NoOfBlock!="") 
									{
										foreach ($ArrBlockName as $key => $BlockName) 
										{?>
											<input type="text" name="BlockName_<?echo $CoId.$key?>" value="<? echo $BlockName; ?>" maxlength="100" >
											<?
										}

									}
								?>
							</div>
						</td>
						<td width="10%" style="text-align:center;display: none;">
							<div id="addno2_<?echo $CoId?>">
							<?
							if(STUDENT_CENTER_ASSIGN_TH=='MFACULTY')
							{
								$SessionCenter=get_val("select CenterSession from CtAssiColgThEx where CgId='$sel_center' and Centre_type='TH' and EntryStat='1' and ExmId='$ExmId' and SnNo='$sel_session' limit 1","CenterSession");
							}
							elseif(STUDENT_CENTER_ASSIGN_TH=='SFACULTY')
							{
								$SessionCenter=get_val("select CenterSession from CtAssiColgThEx where CgId='$CgId' and Centre_type='TH' and EntryStat='1' and ExmId='$ExmId' and SnNo='$sel_session' and FcId='$sel_faculty' limit 1","CenterSession");
							}
								
								unset($CEnterExpFilter);
								$CEnterExp=explode("|", $SessionCenter);
								$CEnterExpFilter=array_filter($CEnterExp);
								
								for ($i=1; $i <= sizeof($ArrBlockName); $i++) 
								{
									$ArrBlkSes1=$ArrBlockSession[$i];
									foreach ($CEnterExpFilter as $Fkey => $Fvalue) 
									{
										$desc=get_val("select CdDesc from codes where CdType='SESSIONTYP' and CdCode='$Fvalue' limit 1","CdDesc");
										$CdId=get_val("select CdId from codes where CdType='SESSIONTYP' and CdCode='$Fvalue' limit 1","CdId");
									?>
									<label><? echo $desc; ?></label>
									<input type="checkbox" name="<? echo $CdId."_".$CoId."_".$i; ?>" value='<? echo $CdId; ?>' <?php if (in_array ($CdId,$ArrBlkSes1)){ echo "checked"; } ?> ><?
									}
									echo "<br>";
								}
							?>	
							</div>
						</td>
					</tr>
						<input type="hidden" name="CoId[]" value="<? echo $CoId;?>">
				
				<? } } ?>
						
				</table>
				</div>
			</div>
		</div>
	</div>
</div>

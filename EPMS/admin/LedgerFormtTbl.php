<link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
<?
unset($TableHead);
$TableHead=array($ArrMsHeadName);
unset($CopyOfArrMsGroupName);
unset($ArrMsGroupNameNew);
$ArrMsGroupNameOld=$ArrMsGroupName;
foreach($ArrMsGroupName as $key => $value)
{
  if($value=='G')
  {
        $ArrMsGroupNameNew[]='NG';
  }
  else{
    $ArrMsGroupNameNew[]=$value;
  }
}
$ArrMsGroupName=$ArrMsGroupNameNew;
foreach ($ArrMsGroupName as $key => $GpName) 
{
    if($GpName=='NG')
    {
        $CopyOfArrMsGroupName[]=rand();
    }
    else 
    {
        $CopyOfArrMsGroupName[]=$GpName;
    }
}
$ArrNonDisplayHead=array('G','C','CG','EXM','CM','GP','ST','REMARK');

$CopyOfArrMsGroupName=array_unique($CopyOfArrMsGroupName);
?> 
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="<? echo UNIVERSITY_LOGO;?>"  height="25%" width="55"/> </td>
            <td align="center" colspan="3">
				<h2><? echo UNIVERSITY_NAME_HALLTICKET;?></h2> <font><? echo UNIVERSITY_ADDRESS; ?></font>
			</td>
        </tr>
    </tbody>
</table>
<center> <h3>Result Ledger </h3> </center>
<table border="1" width="100%" style="border-collapse: collapse;margin-top:25px;" class="table table-bordered">
    <tr> 
        <td> <b>Faculty :</b> <span> <? echo $FacName;?></span> </td> <td><b> Course : <span> <? echo $CoName;?></span> </td>
        <td> <b>Course Code :</b> <span> <? echo $CoCode;?></span> </td> 
    </tr>
    <tr> 
        <td><b> Pattern :</b> <span> <? echo $PatternName;?></span> </td>
        <td><b> Branch :</b> <span> <? echo $BrName;?></span> </td>
        <td> <b>Course Part : </b><span> <? echo $EmName;?></span> </td>
    </tr>
    <tr> </tr>
    <tr> <td colspan="3"> <b>Event : </b><span> <? echo $SnName." ". $ExmName;?></span> </td></tr>
</table>
<h3>Paper Level Details:- </h3>
<table border="1" width="100%" style="border-collapse: collapse;font-size:Arial;font-size:10px;margin-top:25px;">
	<thead><?
		if(count(array_unique($ArrMsGroupName))=='1' and in_array('NG',array_unique($ArrMsGroupName)))
		{?>
			<tr><?
			foreach($CopyOfArrMsGroupName as $key => $CopyGrpName)
			{
				$CheckShoTYp=$ArrMsShowType[$key];
				if($ArrMsGroupNameOld[$key]!='G')
				{
					$MsHeadCode=array_filter(explode('|',$ArrMsHeadCode[$key]));
				}
				else{
					$MsHeadCode=$ArrMsHeadCode[$key];
				}
				
				if(!in_array($CheckShoTYp,$ArrNonDisplayHead) and count($MsHeadCode)=='1')
				{
					$GrpName=$ArrMsGroupName[$key];
					$MsWidth='';$MsAlign='';
					$MsWidth=$ArrMsWidth[$key];
					$MsHeight=$ArrMsHeight[$key];
					$MsAlign=$ArrMsAlign[$key]; unset($ArrForordercols);
					$ArrForordercols=array_filter(explode('|',$ArrMsOrder[$key]));
					if(in_array('Obt',$ArrForordercols) and $ArrMsShowType[$key]=='M')
					{
						unset($ArrForordercols[array_search('Obt',$ArrForordercols)]);
					}
					$colspan=count($ArrForordercols);
					if($colspan=='1' and count(array_unique($ArrMsOrder))=='1')
					{  
						$RowSpanForShowMks='1';
					}elseif($colspan=='1')
					{  
						$RowSpanForShowMks='2';
					}
					else
					{ 
						$RowSpanForShowMks='1';
					} ?>
						<th colspan='<?echo $colspan; ?>' rowspan="<?echo $RowSpanForShowMks; ?>" style="font-size:9px;text-align:<?echo $MsAlign; ?>"  width="<? echo $MsWidth."%";?>" height="<? echo $MsHeight."px";?>" ><? echo $ArrMsHeadName[$key]; ?></th><?
					}
                }?>
		    	</tr><?
                if(count(array_unique($ArrMsOrder))!='1')
                { ?>
                    <tr><?
                        foreach($CopyOfArrMsGroupName as $key => $GrpName1)
                        {
							$CheckShoTYp=$ArrMsShowType[$key];
							if($ArrMsGroupNameOld[$key]!='G')
							{
								$MsHeadCode=array_filter(explode('|',$ArrMsHeadCode[$key]));
							}
							else{
								$MsHeadCode=$ArrMsHeadCode[$key];
							}
							if(!in_array($CheckShoTYp,$ArrNonDisplayHead) and count($MsHeadCode)=='1')
							{
								$GrpName=$ArrMsGroupName[$key];
								$MsWidth='';$MsAlign='';
								$MsSubHeadArrays=array_filter(explode('|',$ArrMsOrder[$key]));
								if(in_array('Obt',$MsSubHeadArrays))
								{
								   unset($MsSubHeadArrays[array_search('Obt',$MsSubHeadArrays)]);
								}
								$CountArrMsOrder=count($MsSubHeadArrays);
								$MsWidth=$ArrMsWidth[$key];
								$MsHeight=$ArrMsHeight[$key];
								$MsAlign=$ArrMsAlign[$key];
								if($CountArrMsOrder!='1')
								{
									foreach($MsSubHeadArrays as $SingleSubHead)
									{ $c++?>
										<th style="font-size:9px;text-align:<?echo $MsAlign; ?>" width="<? echo $MsWidth."%";?>" height="<? echo $MsHeight."px";?>" ><? echo $SingleSubHead; ?></th><?
									} 
								}
                            }
                        }?>
                    </tr><?
                }
	        }
            else
            {?>
                <tr><?
                    foreach($CopyOfArrMsGroupName as $key => $CopyGrpName)
                    {
                        $CheckShoTYp=$ArrMsShowType[$key];
						if($ArrMsGroupNameOld[$key]!='G')
						{
							$MsHeadCode=array_filter(explode('|',$ArrMsHeadCode[$key]));
						}
						else{
							$MsHeadCode=$ArrMsHeadCode[$key];
						}
						if(!in_array($CheckShoTYp,$ArrNonDisplayHead) and count($MsHeadCode)=='1')
						{
							$GrpName=$ArrMsGroupName[$key];
							$MsWidth='';$MsAlign='';
							$MsWidth=$ArrMsWidth[$key];
							$MsHeight=$ArrMsHeight[$key];
							$MsAlign=$ArrMsAlign[$key];
							if($GrpName=='NG')
							{
								$ArrForordercols=array_filter(explode('|',$ArrMsOrder[$key]));
								if(in_array('Obt',$ArrForordercols) and $ArrMsShowType[$key]=='M')
								{
									unset($ArrForordercols[array_search('Obt',$ArrForordercols)]);
								}
								$colspan=count($ArrForordercols);
								if($colspan=='1' and count(array_unique($ArrMsOrder))=='1')
								{  
									$RowSpanForShowMks='2';
								}
								elseif($colspan=='1')
								{
									$RowSpanForShowMks='3';
								}
								else
								{ 
									$RowSpanForShowMks='2';
								} ?>
								<th colspan='<?echo $colspan; ?>' rowspan="<?echo $RowSpanForShowMks; ?>" style="font-size:9px;text-align:<?echo $MsAlign; ?>"  width="<? echo $MsWidth."%";?>" height="<? echo $MsHeight."px";?>" ><? echo $ArrMsHeadName[$key]; ?></th><? 
							}
							else
							{
								$ArrForordercols=array_filter(explode('|',$ArrMsOrder[$key]));
								if(in_array('Obt',$ArrForordercols) and $ArrMsShowType[$key]=='M')
								{
									unset($ArrForordercols[array_search('Obt',$ArrForordercols)]);
								}
								
								$ArrCountOfValOccurence=array_count_values($ArrMsGroupName);
								$colspan= $ArrCountOfValOccurence[$GrpName]*count($ArrForordercols);?>
								<th colspan='<?echo $colspan; ?>' style="font-size:9px;text-align:<?echo $MsAlign; ?>"  width="<? echo $MsWidth."%";?>" height="<? echo $MsHeight."px";?>" ><? echo $GrpName; ?></th><? 
							}
						}
                    }?>
                </tr>
                <tr><?
                    foreach($ArrMsGroupName as $key => $GrpName)
                    {
                        if($GrpName!='NG')
                        {
                            $CheckShoTYp=$ArrMsShowType[$key];
							$MsHeadCode=array_filter(explode('|',$ArrMsHeadCode[$key]));
							if(!in_array($CheckShoTYp,$ArrNonDisplayHead) and count($MsHeadCode)=='1')
							{
								$ArrForordercols=array_filter(explode('|',$ArrMsOrder[$key]));
								if(in_array('Obt',$ArrForordercols) and $ArrMsShowType[$key]=='M')
								{
									unset($ArrForordercols[array_search('Obt',$ArrForordercols)]);
								}
								
								$RowSpanCondiForShowMks=count($ArrForordercols);
								$RowSpanForShowMks='';
								$MsWidth='';
								$MsAlign='';
								$MsWidth=$ArrMsWidth[$key];
								$MsHeight=$ArrMsHeight[$key];
								$MsAlign=$ArrMsAlign[$key];
								$colspan='';
								if(count(array_unique($ArrMsOrder))=='1' and $RowSpanCondiForShowMks=='1')
								{
									$RowSpanForShowMks='1';
								}
								elseif(count(array_unique($ArrMsOrder))!='1' and $RowSpanCondiForShowMks!='1')
								{
									$RowSpanForShowMks='1';
									$colspan=$RowSpanCondiForShowMks;
								}
								elseif($RowSpanCondiForShowMks=='1')
								{ 
									$RowSpanForShowMks='2';
								}?>
								<th colspan='<?echo $colspan; ?>' rowspan='<?echo $RowSpanForShowMks; ?>' style="font-size:9px;text-align:<?echo $MsAlign; ?>" width="<? echo $MsWidth."%";?>" height="<? echo $MsHeight."px";?>"><? echo $ArrMsHeadName[$key]; ?></th><? 
							}
                        }
                    }?>
                </tr><? 
                if(count(array_unique($ArrMsOrder))!='1')
                { ?>
                    <tr><?
                        foreach($ArrMsGroupName as $key => $GrpName)
                        {
                            $CheckShoTYp=$ArrMsShowType[$key];
							if($ArrMsGroupNameOld[$key]!='G')
							{
								$MsHeadCode=array_filter(explode('|',$ArrMsHeadCode[$key]));
							}
							else{
								$MsHeadCode=$ArrMsHeadCode[$key];
							}
							if(!in_array($CheckShoTYp,$ArrNonDisplayHead) and count($MsHeadCode)=='1')
							{
								$MsWidth='';
								$MsAlign=''; 
								$ArrForordercols=array_filter(explode('|',$ArrMsOrder[$key]));
								if(in_array('Obt',$ArrForordercols) and $ArrMsShowType[$key]=='M')
								{
									unset($ArrForordercols[array_search('Obt',$ArrForordercols)]);
								}
								
								$MsSubHeadArrays=$ArrForordercols;
								$CountArrMsOrder=count($MsSubHeadArrays);
								$MsWidth=$ArrMsWidth[$key];
								$MsHeight=$ArrMsHeight[$key];
								$MsAlign=$ArrMsAlign[$key];
								if($CountArrMsOrder!='1')
								{
									foreach($MsSubHeadArrays as $SingleSubHead)
									{ $c++?>
										<th style="font-size:9px;text-align:<?echo $MsAlign; ?>" width="<? echo $MsWidth."%";?>" height="<? echo $MsHeight."px";?>" ><? echo $SingleSubHead; ?></th><?
									} 
								}
							}
                            
                        }?>
                    </tr>
                <?
                }  
	        }?>
        </thead>
    <tbody>
    <?$SrNo=0;

    
    foreach ($ArrOfMEsId as $IndexOfEsId => $SingleSubjectEsId)
    {?>
        <tr><?
			$SubjectWiseChildArr=$ArrSubjeForChildEsIdValu[$IndexOfEsId]; 
			$SubjectWiseMsOrder=$ArrSubjeForMsOrder[$IndexOfEsId];
			$SubjectWiseMinMax=$ArrSubjeForMinMax[$IndexOfEsId];
			$EsThPr=$ArrGetEsThPr[$IndexOfEsId];
			$EsName=$ArrOfMEsName[$IndexOfEsId];
			$EsCode=$ArrOfMEsCode[$IndexOfEsId];
			$EsCredit=$ArrExamSubEsCredit[$IndexOfEsId];
			$SubjectWiseGrpName=$ArrSubjectGrpNameForMaster[$IndexOfEsId];
			foreach ($SubjectWiseChildArr as $keychildId => $ChildId)
			{
				$ChildWiseOrder=array_filter(explode('|',$SubjectWiseMsOrder[$keychildId]));
				
				$ShowType=$ArrMsShowType[$keychildId];
				$MsWidth=$ArrMsWidth[$keychildId];
				$MsHeight=$ArrMsHeight[$keychildId];
				$MsAlign=$ArrMsAlign[$keychildId];
				$GrpName=$SubjectWiseGrpName[$keychildId];
								
				if($GrpName!='G')
				{
					$ChildWiseMinMax=array_filter(explode('|',$SubjectWiseMinMax[$keychildId]));
				}
				else
				{
					$KeyOfGroupsHeadId=array_search($ChildId, $GroupsHeadId);
					if(!empty($KeyOfGroupsHeadId))
					{
						 $ChildWiseMinMax[1]=$GroupsMaxMks[$KeyOfGroupsHeadId];
						 $ChildWiseMinMax[2]=$GroupsMinMks[$KeyOfGroupsHeadId];
					}
				}
				if(!in_array($ShowType,$ArrNonDisplayHead))
				{
					if(in_array('Obt',$ChildWiseOrder) and $ShowType=='M')
					{
						unset($ChildWiseOrder[array_search('Obt',$ChildWiseOrder)]);
					}
						
					foreach($ChildWiseOrder as $kk => $Order)
					{
						$Marks='';
						
						if($ShowType=='M')
						{
							if($Order=='Min')
							{
								$Marks=$ChildWiseMinMax[2];
							}
							elseif($Order=='Max'){
								$Marks=$ChildWiseMinMax[1];
							}
						}
						elseif($ShowType=='EC')
						{
							$Marks='';  $Marks=$EsCode;
						}
						elseif($ShowType=='SN')
						{
							$Marks='';$Marks=$EsName;
						}
						elseif($ShowType=='SC')
						{
							$Marks='';$Marks=$EsCredit;
						}
						elseif($ShowType=='AM')
						{
							$Marks='';$Marks=$EsThPr;
						}
						elseif($ShowType=='NO')
						{
							$Marks='';$Marks=$SrNo;
						}
						?><td align="<? echo $MsAlign;?>" width="<? echo $MsWidth."%";?>" height="<? echo $MsHeight."px";?>" ><?echo $Marks;?></td><?
					}
				}
			}?> 
		</tr><?
    }?>
    </tbody>
</table>
<? 
if($CoMarkList=='2')
{
	$c=1; ?>

	<div class="col-md-6">
		<h3> ------------ Grade Template Used:  ---------------------------  </h3>
		<span style="font-size:11px;">
			Template Name    : <? echo $CoName;?> <br>
			Grade Scale      : 10 Point Grade Scale<br>
			No. Of Intervals : 7<br>
		</span>
		<table width="50%" class="table table-bordered">
			<thead>
				<th style='text-align:center'> Sr. No. </th>
				<th style="text-align:left"> Grade Abbreviation </th>
				<th style='text-align:center'> From (Marks) </th>
				<th style='text-align:center'> To (Marks) </th>
				<th style='text-align:center'> GradePoint </th>
				<th style="float:left"> Description </th>
			</thead><?
			
			$ArrGradePointMaster=GradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
			foreach($ArrGradePointMaster as $Grade)  
			{?>
				<tr>
					<td align="center"><? echo $c++;?></td>
					<td> <? echo $Grade['GradeName'];?></td>
					<td align="center"> <? echo $Grade['MarksFrom'];?></td>
					<td align="center"> <? echo $Grade['MarksTo'];?></td>
					<td align="center"> <? echo  $Grade['GradePoints'];?></td>
					<td> <? echo $Grade['GradeDesc'];?></td>
				</tr><?
			}?>
		</table>
	</div>
	<div class="col-md-6">
		<h3> ---------------------GPA TEMPLATE: ----------------------</h3>
		<span style="font-size:11px;">Template Name    : 10 point Grade Scale <br>
			Grade Scale      : 10 Point Grade Scale <br>
			No. Of Intervals : 7</span>
		<table width="50%" class="table table-bordered">
			<thead >
				<th style='text-align:center'> Sr. No. </th>
				<th style="text-align:left"> Grade Abbreviation </th>
				<th style='text-align:center'> From (GPA) </th>
				<th style='text-align:center'> To (GPA) </th>
				<th style="float:left"> Description </th>
			</thead>
			<tbody><?
				$ArrGradePointMaster=CgpaGradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
				$c=1;
				foreach($ArrGradePointMaster as $Grade)  
				{ ?>
					<tr>
					<td align="center"><? echo $c++;?></td>
						<td> <? echo $Grade['GradeName'];?></td>
						<td align="center"> <? echo $Grade['MarksFrom'];?></td>
						<td align="center"> <? echo $Grade['MarksTo'];?></td>
						<td> <? echo $Grade['GradeDesc'];?></td>
					</tr> <?
				}?>
			</tbody>
		</table></div>
		<?
	}
	elseif($CoMarkList=='1')
	{
		$ClassCounter=1;?>
		<div class="col-md-6">
			<h3> ---------------------Class TEMPLATE: ----------------------</h3>
			
			<table width="50%" class="table table-bordered">
				<thead >
					<th style='text-align:center'> Sr. No. </th>
					<th style="text-align:left"> Class Description </th>
					<th style='text-align:center'> From (% Marks) </th>
					<th style='text-align:center'> To (% Marks) </th>
				</thead>
				<tbody>
					<tr>
						<td align="center"> <? echo $ClassCounter++;?></td>
						<td> Fail</td><td  align="center"> 0.00</td><td  align="center"> <? echo $CombineClass[SC] - 0.01;?></td>
					</tr>
					<tr>
						<td align="center"> <? echo $ClassCounter++;?></td>
						<td> Third Division </td><td  align="center"> <? echo $CombineClass[SC];?></td><td  align="center"> <? echo $CombineClass[HSC] - 0.01;?></td>
					</tr>
					<tr>
						<td align="center"> <? echo $ClassCounter++;?></td>
						<td> Second Division </td><td  align="center"> <? echo $CombineClass[HSC];?></td><td  align="center"> <? echo $CombineClass[FC] - 0.01;?></td>
					</tr>
					<tr>
						<td align="center"> <? echo $ClassCounter++;?></td>
						<td> First Division </td><td  align="center"> <? echo $CombineClass[FC];?></td><td  align="center">100</td>
					</tr>
				</tbody>
			</table>
		</div><?
	}
$ArrAbbreCode=array('CA','UA','D','DV','IS','Or','Pr','PS','Th','TW','Vi','Cr','AM','AB');
$ArrAbbreName=array('College Assessment','University Assessment','Descriptive','Dissertation and Viva','Internal Assessment','Oral','Practical','Project, Seminar','Theory','Term Work','Viva','Credit','Assessment Method',"Absent");
$ArrAbbreCode=array_merge($ArrAbbreCode, $ArrOrdinanceSymbol);
$ArrAbbreName=array_merge($ArrAbbreName, $ArrOrdinanceName);

$c=1;
?>
<div class="col-md-6 col-md-offset-3">
<table width="30%" class="table table-bordered">
    <thead> <tr> <td colspan="3"> Abbreviations Used: </td>   </tr></thead><?
    foreach($ArrAbbreCode as $CodeIndex => $Code)
    {?>
        <tr>
            <td align="center"> <? echo $c++;?> </td>
            <td > <? echo $Code . " :";?> </td>
            <td > <? echo $ArrAbbreName[$CodeIndex];?> </td>
        </tr><?
    } ?>
</table>
</div>	

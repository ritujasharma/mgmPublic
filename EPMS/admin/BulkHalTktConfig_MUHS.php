<?php
//code to check condtions of hallticket generation & exam form generation
$GetCondExmId=get_val("select ExmId from CtExmElgMaster where WrkFlwId=$sel_workflow_type and EmId='$EmId' and ExmSrNo<=$ExmSrNo order by Id desc limit 1","ExmId");

unset($ArrOfCondId);
unset($ArrOfCondId);
$SqlElgConditions="select CondId from CtExmElgMaster where WrkFlwId=$sel_workflow_type and EmId='$EmId' and CondEmId='$EmId' and ExmId='$GetCondExmId' and EntryStat='1'";
$ResElgConditions=fexecute($SqlElgConditions);
while($GetElgConditions=farray_fetch($ResElgConditions))
{
	extract($GetElgConditions);
	$ArrOfCondId[]=$CondId;
}

$ElgId=get_val("select ElgId from CtStuCondElgMaster where WrkFlwId=$sel_workflow_type and ExmId='$ExmId' and EmId='$EmId' limit 1","ElgId");

foreach ($ArrRgNo as $keys => $SingleRgNo) 
{
	$ArrAprEsId=$ArrOfArrAprEsId[$keys];
	unset($ArrOfPassedEsId);

	$SqlPrevExamForms="select EfPasEsId from ExamForms where ExmSrNo<=$ExmSrNo and EfEmId=$EmId and EfRgId='$SingleRgNo'";
	$ResPrevExamForms=fexecute($SqlPrevExamForms);
	while($GetPrevExamForms=farray_fetch($ResPrevExamForms))
	{
		extract($GetPrevExamForms);
		$ArrOfPassedEsId[]=$EfPasEsId;
	}

	//this is a pipe separated passsed subject of candidate
	$ImplodedArrOfPassedEsId=implode("|",$ArrOfPassedEsId);
	
	//this is a pipe separated admission subject of candidate
	$PipeAllSubjects=get_val("select AdmEsId from CtAdmsnForm where EmId='$EmId' and RgNo='$SingleRgNo' limit 1","AdmEsId");
	unset($ArrOfCondWiseElgSub);
	foreach($ArrOfCondId as $SingleCondId)
	{
		$GetElgEsId=get_val("select Extra1 from CtStuCondElgEntry where ElgId=$ElgId and CondId=$SingleCondId and RgNo='$SingleRgNo' and ElgStat='1' order by Id desc limit 1","Extra1");
		$ArrOfCondWiseElgSub[$SingleCondId]=$GetElgEsId;
	}

	$Data=array(
		"SingleRgNo"=>$SingleRgNo,
		"AllSubjects"=>$PipeAllSubjects,
		"PrevPassedSub"=>$ImplodedArrOfPassedEsId,
		"CondWiseElgSub"=>$ArrOfCondWiseElgSub);
	$ArrayOfData[]=$Data;
}

$EnCodedStudentData=json_encode($ArrayOfData, JSON_PRETTY_PRINT);

$JsonDecodedData=json_decode($EnCodedStudentData,true);

foreach ($ArrRgNo as $key => $RgNo) 
{
	unset($NotElgiInAttend);
	unset($NotElgiInIA);
	foreach($JsonDecodedData as $DecodeIndex => $DecodeData)
	{
		
		unset($CondWiseElgSub);
		if($DecodeData[SingleRgNo]==$RgNo)
		{
			$CondWiseElgSub=$DecodeData[CondWiseElgSub];
			$AllSubjects=array_filter(explode('|',$DecodeData[AllSubjects]));
			
			$NotElgiInAttend=array_filter(explode('|',$CondWiseElgSub[2]));
			$NotElgiInIA=array_filter(explode('|',$CondWiseElgSub[4]));
		}
	}
    $CandidateName=$ArrCandidateName[$key];
    $MarathiName1=$ArrMarathiName[$key];
    $StudCateName=$ArrStudCateName[$key];
    $SeatNo=$ArrSeatNo[$key];
    $Gender=$ArrGender[$key];
    $SizeOfRowSpan=$ArrSizeOfRowSpan[$key];
    $ProfilePath=$ArrProfilePath[$key];
	$SignPath=$ArrSignPath[$key];
    $ArrAprEsId=$ArrOfArrAprEsId[$key];
    $ArrEfPrevPasEsId=$ArrOfArrEfPrevPasEsId[$key];
    $PhyHand=$ArrPhyHand[$key];
    $PhyHandTyp=$ArrPhyHandTyp[$key];
    $EfCate=$ArrEfCate[$key];

    unset($ArrHeadLvl);
    if($EfCate=='X')
    {
        $SqlStuMArks="SELECT distinct EsId, ChildEsId FROM `CtStuMarksMaster` WHERE RgNo='$RgNo' and ExmSrNo < '$ExmSrNo'  and  EmId='$EmId' and EsId IN ( '" . implode($ArrAprEsId, "', '") . "' ) and ChildEsId IN ( '" . implode($ArrHeadLvlChildEsId, "', '") . "' ) and CgId='$CgId' and PassFailStat='0' and EntryFlag='E'";
        $ResSqlStuMArks=fexecute($SqlStuMArks);  
        unset($ArrHeadLvl);
        unset($ArrFailedEsId);
        while($DataStuMArks=farray_fetch($ResSqlStuMArks))
        {
            $FailedChildEsId=$DataStuMArks['ChildEsId'];
            $FailedEsId=$DataStuMArks['EsId'];

            if(in_array($FailedChildEsId,$ArrHeadLvlChildEsId))
            {
                $ArrHeadLvl[]=$ArrEsThPr[array_search($FailedChildEsId,$ArrHeadLvlChildEsId)];
                $ArrFailedEsId[]=$FailedEsId;
            }
        }
    }
    
    if($key!='0'){ ?><pagebreak><?}
    ?>
    <table border="1"  style=" border-collapse: collapse;font-size:12px;" width="100%">
    <tbody>
        <tr>
            <td align="center"  ><img src="<? echo UNIVERSITY_LOGO;?>" height="08%" width="08%" /></td>
            <td align="center" colspan="6" >
                <h2><? echo UNIVERSITY_NAME_HALLTICKET;?></h2>
                <? echo UNIVERSITY_ADDRESS; ?><h2>Examination Hall Ticket</h2><br>
                <?
                if(in_array("SHEADERWITHCSE",$HallticketShowTyp))
                {
                    echo $CoName." ".$ExmShName." ".$EmName." ".$SnName;?>
                    <h4>College:  <?echo $CgCode." ".$CgName;?></h4><?
                }?>
            </td><?
            if(in_array("SPHOTOONTOP",$HallticketShowTyp))
            {?>
                <td>
                    <img style="vertical-align:top;" src="<? echo $ProfilePath;?>" width="55px" height="55px" />
                </td><?
            }?>
        </tr>
    </tbody>
    </table>
	<? 
	if($PhyHand=='y')
	{  
		$Status="Yes";
		$Type=$ArrPhyHandName[array_search($PhyHandTyp,$ArrPhyHandId)];
	}
	else
	{  
		$Status="No";$Type="-";
	}
	
		$TestArr=array(
			"0"=> array("SACDYEAR"=>$SnName,"SNOEXM"=>$ExmName,"SSHNEXM"=>$ExmShName),
			"1"=> array("SPC"=>$CoName),
			"2"=> array("SBRANCH"=>$BrName,"SEXAM"=>$EmName),
			"3"=> array("SCLGNAME"=>$CgName." ".$CgAddr),
			"4"=> array("SEXMCENTER"=>$CenterCgName." ".$CgAddr),
			"6"=> array("SCN"=>$CandidateName,"SPRN"=>$PROV_PRN_IDENTIFIER.$RgNo),
			"7"=> array("SCNINMAR"=>"<span style='font-family: mangal'>".$MarathiName1."</span>","SSEN"=>$SeatNo,"SGENDER"=>$Gender),
			"8"=> array("SELG"=>'Eligible',"SMEDIUM"=>$LangName,"APPEARANCETYP"=>$StudCateName),
			"9"=> array("SPHSTATUS"=>$Status,"SPHTYPE"=>$Type,""=>""),
		);
		$CssStyle="padding-top:5px;padding-bottom:5px;padding-left:5px;";
	?>
	<table border="1"  style=" border-collapse: collapse;font-size:10px;" width="100%">
		<tbody><?
			$TotTd=6;
			foreach($TestArr as $KeyFirstTR => $SubTestArr)
			{
				echo "<tr>";
				$Colspan="";$Colspan=$TotTd/count($SubTestArr);
				foreach($SubTestArr as $ChildSubTestArrKey => $ChildSubTestArr)
				{
					if(in_array($ChildSubTestArrKey,$HallticketShowTyp))
					{
						?><td style="<? echo $CssStyle;?>" colspan="<? echo $Colspan;?>"><b><? echo $HallticketShowTypLabel[array_search($ChildSubTestArrKey,$HallticketShowTyp)].' : </b>'.$ChildSubTestArr ; ?></td><?
					}
				
				}
				echo "</tr>";
			}?>
		</tbody>
	</table>
	<br>
	<table border="1"  style=" border-collapse: collapse;font-size:10px;" width="100%">
    <tbody><?
		$ArrShoeTypSeq=array_filter($ArrShoeTypSeq);
		$ArrOrder=array();
		foreach($ArrShoeTypSeq as $key =>$SeqName)
		{
			if(in_array($SeqName,$HallticketShowTyp))
			{
                $Seq=$HallticketHeadSeq[array_search($SeqName,$HallticketShowTyp)];
                if($Seq!='0' and  $Seq!=''){$ArrOrder[$Seq]=$SeqName;}
			}
        }
		ksort($ArrOrder);?>
		<tr>
			<?
			$A=1;
			foreach($ArrOrder as $KeYOrder => $ShowTy)
			{
				$Label=$HallticketShowTypLabel[array_search($ShowTy,$HallticketShowTyp)];
				$align="";
				$align=$ArrFirstTdAlign[array_search($ShowTy,$ArrShoeTypSeq)];
				?><td style="<? echo $CssStyle;?>" align="<? echo $align;?>"><b><? echo $Label;?></b></td><?
				$A++;
			}
			if(in_array("SPHOTO",$HallticketShowTyp))
			{?>
				<td rowspan="<?echo count($ArrEsIdTT)+1;?>" style="vertical-align:top;" align="center" width="15%">
					<img src="../uploads/NoImgProf.jpg" width="95px" height="120px" /> 
				</td><?
			}?>
		</tr> <?
		$SrNo=1;
		
		foreach($ArrEsIdTT as $Key => $EsId)
		{
			
			if(in_array($EsId,$ArrEsIdTT))
			{
				unset($AllFailedHeads);
				if($EfCate=='X')
				{
					foreach($ArrFailedEsId as $Indexing => $SingleFailedEsId)
					{
						$ShowHead=$ArrHeadLvl[$Indexing];
						if($SingleFailedEsId==$EsId)
						{
							$AllFailedHeads[]=$ShowHead;
						}
					}
					$HeadLvlForRepeater=implode(" | ",$AllFailedHeads);
					if(empty($HeadLvlForRepeater)){ echo "-";} else{ echo $HeadLvlForRepeater;}
				}
				else
				{
					foreach($ArrFailedEsId1 as $Indexing => $SingleFailedEsId)
					{
						$ShowHead=$ArrEsThPr[$Indexing];
						if($SingleFailedEsId==$EsId)
						{
							$AllFailedHeads[]=$ShowHead;
						}
					}
					$HeadLvlForRepeater=implode(" | ",$AllFailedHeads);
					if(empty($HeadLvlForRepeater)){  $HeadLvlForRepeater="-";} else{  $HeadLvlForRepeater;}
				}
				$Exempted='';
				$DateNtimeWithEx='';
				$Dt='';
				$Tym='';
				$DateNTime='';
				if(in_array($EsId,$ArrAprEsId))
				{ 
					$DateNTime=date("d-m-Y", strtotime($ArrExmDate[$Key]))." <br> ".$ArrExmFrmTime[$Key]." To ".$ArrExmToTime[$Key];
					$Dt=date("d-m-Y", strtotime($ArrExmDate[$Key]));
					$Tym=$ArrExmFrmTime[$Key]." To ".$ArrExmToTime[$Key];
					$DateNtimeWithEx=$DateNTime;
					
				}
				else
				{
					$DateNTime=date("d-m-Y", strtotime($ArrExmDate[$Key]))." <br> ".$ArrExmFrmTime[$Key]." To ".$ArrExmToTime[$Key];
					$Dt=date("d-m-Y", strtotime($ArrExmDate[$Key]));
					$Tym=$ArrExmFrmTime[$Key]." To ".$ArrExmToTime[$Key];
					$DateNtimeWithEx=$DateNTime;
				}
				if(in_array($EsId,$ArrEfPrevPasEsId) and (in_array('SEXEMPTED',$ArrOrder) or in_array('SEXMDTNTYMWITHEX',$ArrOrder)))
				{
					$Exempted="Exempted";
					$DateNtimeWithEx="Exempted";
					
				}
				
				$ElgStatus='';
				if(!in_array($EsId,$NotElgiInAttend) and !in_array($EsId,$NotElgiInIA))
				{
					$ElgStatus='NE*$';
				}
				elseif(!in_array($EsId,$NotElgiInAttend))
				{
					$ElgStatus='NE*';
				}
				elseif(!in_array($EsId,$NotElgiInIA))
				{
					$ElgStatus='NE$';
				}
				else{
					$ElgStatus='';
				}
					
				?>
				<tr>
					<?$A=1;
					foreach($ArrOrder as $KeYOrder => $ShowTy)
					{
						$LabelVal=$ArrFirstTdVal[array_search($ShowTy,$ArrShoeTypSeq)];
						$align="";
						$align=$ArrFirstTdAlign[array_search($ShowTy,$ArrShoeTypSeq)];
						if($ShowTy=='NO'){  $LabelVal=$SrNo++; }					
						elseif($ShowTy=='EC') {	$LabelVal=$ArrEsIdCodeTT[$Key]; }
						elseif($ShowTy=='ECOMR') {	$LabelVal=$ArrEsOmrCode[$Key]; }
						elseif($ShowTy=='SN') { $LabelVal=$ArrEsIdNameTT[$Key].' '.$ElgStatus;}
						elseif($ShowTy=='AM') { $LabelVal=$HeadLvlForRepeater;}
						elseif($ShowTy=='SC') {	$LabelVal=$ArrEsCredit[$Key];	}
						elseif($ShowTy=='SEXMDTNTYM') { $LabelVal=$DateNTime;}
						elseif($ShowTy=='SSUPSIGN') { $LabelVal='';}
						elseif($ShowTy=='SEXEMPTED') { $LabelVal=$Exempted;}
						elseif($ShowTy=='SDATE') { $LabelVal=$Dt;}
						elseif($ShowTy=='STIME') { $LabelVal=$Tym;}
						elseif($ShowTy=='SEXMDTNTYMWITHEX') { $LabelVal=$DateNtimeWithEx;}
						elseif($ShowTy=='SDAY') { $LabelVal=date("l",strtotime($Dt));}
						?><td style="<? echo $CssStyle;?>" align="<? echo $align;?>"><? echo $LabelVal;?></td><?
						$A++;
					}?>
				</tr><?
			}
			
		}
		?>
		<tr ><?
			if(in_array("SSIGN",$HallticketShowTyp))
			{?>
				<td align="center" colspan="<?echo count($ArrOrder);?>" style="border: 0;"></td>
				<td style="padding: 30px;">
					<!--   <img src="<?echo $SignPath;?>" width="125px" height="55px" /> -->
					<b><? echo $HallticketShowTypLabel[array_search("SSIGN",$HallticketShowTyp)];?></b>
				</td><?
			}?>
		</tr>
		<tr ><?
			if(in_array("SCONTROLLER",$HallticketShowTyp))
			{?>
				<td align="center" colspan="<?echo count($ArrOrder);?>" style="border: 0;">
					<?
					if(in_array("SPRINCISIGN",$HallticketShowTyp))
					{ 
						?>
						<b><? echo $HallticketShowTypLabel[array_search("SPRINCISIGN",$HallticketShowTyp)];?></b>
							<!--     <img src="..\uploads\AuthFile\<? echo $GetPrinciSignFile;?>" width="125px" height="55px" />  --><?
					}?>   
				</td>
				<td  align="center">
				<div ><img src="../images/MUHSCOE.jpg" style="height: 80px;width:80px;"></div> Dr. Ajit Pathak<br><? echo $HallticketShowTypLabel[array_search("SCONTROLLER",$HallticketShowTyp)];?>,<br>MUHS
				</td>
			<?}?> 
		</tr>
        </tbody>
	    </table>
		<table border="0"  style=" border-collapse: collapse;font-size:10px;" width="100%">
			<tbody>
					<tr>
						<td align="center" style="<? echo $CssStyle;?>">  <h4 style="text-align: center; color:red;"><u>INSTRUCTIONS</u></h4></td>
					</tr>
					<tr>
						<td style="<? echo $CssStyle;?>">  <pre style="font-family:Times New Roman"><? echo $HallticketAbbr;?></pre> </td>
					</tr>
			</tbody>
		</table>
        <?
}
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
?>
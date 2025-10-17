<?
foreach ($ArrRgNo as $key => $RgNo) 
{
    $CandidateName=$ArrCandidateName[$key];
    $MarathiName1=$ArrMarathiName[$key];
    $Mother=$ArrMother[$key];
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
    <table border="0"  style=" border-collapse: collapse;font-size:12px;" width="100%">
		<tbody>
			<tr>
				<td align="center"  rowspan="6" style="vertical-align: top;"><img src="<? echo "../".UNIVERSITY_LOGO_FRONT;?>" height="10%" width="18%" /></td>
				<td height="35px;"></td>
				<?
				if(in_array("SPHOTOONTOP",$HallticketShowTyp))
				{?>
					<td rowspan="4" width="12%" align='center' >
						<img style="vertical-align:top;" src="<? echo $ProfilePath;?>" width="65px" height="65px" />
					</td><?
				}?>
			</tr>
			<tr>   <td align="center"  ><h2><? echo UNIVERSITY_NAME_HALLTICKET;?></h2></td>        </tr>
			<tr><td  align="center"><? echo UNIVERSITY_ADDRESS; ?></td></tr><tr><td ></td></tr>

			<tr>
				<td  align="center"><h2><? echo $HallticketTitle;?>Examination Hall Ticket</h2></td>
				<?	if(in_array("SSIGNONTOP",$HallticketShowTyp))
				{?>
					<td width="12%" align="center" rowspan="2">
					<img src="<? echo $SignPath;?>" style="width:50px; height:35px" /></td><?
				}?>
			</tr>
			<tr>
				<td  align="center"><?
					if(in_array("SHEADERWITHCSE",$HallticketShowTyp))
					{
						echo $CoName." ".$ExmName." ".$EmName." ".$SnName;?>
						<h4>College:  <?echo $CgCode." ".$CgName;?></h4><?
					}?>
			</td>
			</tr>
		</tbody>
    </table>
    
    <table border="1"  style=" border-collapse: collapse;font-size:12px;" width="100%">
    <tbody>
		<?
			if($PhyHand=='y')
			{  
				$Status="Yes";
				$Type=$ArrPhyHandName[array_search($PhyHandTyp,$ArrPhyHandId)];
			}
			else
			{  
				$Status="No";$Type="NA";
			}
			

			$ArrFirstTdCol=array("2","2","2","2","4","4","4","4","2","2","2","1","1","1","1","1","1","1","1");
			
			$ArrFirstTR=array("SACDYEAR","SPC","SBRANCH","SEXAM","SNOEXM","SSHNEXM","SCLGNAME","SEXMCENTER","SCN","SCNINMAR","SMN","SPRN","SSEN","SMEDIUM","APPEARANCETYP","SGENDER","SELG","SPHSTATUS","SPHTYPE");
			
			$ArrFirstTdVal=array($SnName,$CoName,$BrName,$EmName,$ExmName,$ExmShName,$CgName." ".$CgAddr,$CenterCgName ." ".$CgAddr,$CandidateName,"<span style='font-family: mangal'>".$MarathiName1."</span>",$Mother,$PROV_PRN_IDENTIFIER.$RgNo,$SeatNo,$LangName,$StudCateName,$Gender,'Eligible',$Status,$Type);
			$D=1;
			foreach($ArrFirstTR as $KeyFirstTR =>$FirstTR)
			{
				
				if(in_array($FirstTR,$HallticketShowTyp)) 
				{$Colspan='';
					$Colspan=$ArrFirstTdCol[$KeyFirstTR];
					if($D=='1'){?><tr><? }
					$D=$D+$Colspan;
					?> 
					<td style="padding-top:5px;padding-bottom:5px;padding-left:5px;" colspan="<? echo $Colspan;?>" > <? 
						echo "<b>".$HallticketShowTypLabel[array_search($FirstTR,$HallticketShowTyp)]. "</b> :  " .$ArrFirstTdVal[$KeyFirstTR]; ?> 
					</td><?
					if($D=='5'){ $D=1;?></tr><? }
				} 
			}?>
	</tbody>
	</table>
		<br>
	<table border="1"  style=" border-collapse: collapse;font-size:12px;" width="100%">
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
				?><td style="padding-top:5px;padding-bottom:5px;" align="<? echo $align;?>"><b><? echo $Label;?></b></td><?
				$A++;
			}
			if(in_array("SPHOTO",$HallticketShowTyp) or in_array("SSIGN",$HallticketShowTyp))
			{
			?>
			<td rowspan="<?echo $SizeOfRowSpan+1;?>" style="vertical-align:top;" align="center" width="12%">
				<?
				if(in_array("SPHOTO",$HallticketShowTyp))
				{?>
					<img src="<? echo $ProfilePath;?>" width="75px" height="70px" /><br><label>Candidate Photo</label> <?
				}
				if(in_array("SSIGN",$HallticketShowTyp))
				{
					if(empty($SizeOfRowSpan)){ $SizeOfRowSpan=1;}
					$W=1;
					while($W!=$SizeOfRowSpan){ echo "<br>";$W++;}
					// echo "<b>".$HallticketShowTypLabel[array_search("SSIGN",$HallticketShowTyp)]."</b>";
					?><img src="<? echo $SignPath;?>" style="width:75px; height:70px" /><br><label>Candidate Sign</label><?

				}?>
			</td><?
			}?>
			
		</tr> <?
		$SrNo=1;
		foreach($ArrEsIdTT as $Key => $EsId)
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
			if(in_array($EsId,$ArrAprEsId))
			{
				$DateNTime=date("d-m-Y", strtotime($ArrExmDate[$Key]))." <br> ".$ArrExmFrmTime[$Key]." To ".$ArrExmToTime[$Key];
				$Dt=date("d-m-Y", strtotime($ArrExmDate[$Key]));
				$Tym=$ArrExmFrmTime[$Key]." To ".$ArrExmToTime[$Key];
				$DateNtimeWithEx=$DateNTime;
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
						elseif($ShowTy=='SN') { $LabelVal=$ArrEsIdNameTT[$Key]. " ". $ArrChildEsIdNameTT[$Key];}
						elseif($ShowTy=='AM') { $LabelVal=$HeadLvlForRepeater;}
						elseif($ShowTy=='SC') {	$LabelVal=$ArrEsCredit[$Key];	}
						elseif($ShowTy=='SEXMDTNTYM') { $LabelVal=$DateNTime;}
						elseif($ShowTy=='SSUPSIGN') { $LabelVal='';}
						elseif($ShowTy=='SEXEMPTED') { $LabelVal=$Exempted;}
						elseif($ShowTy=='SDATE') { $LabelVal=$Dt;}
						elseif($ShowTy=='STIME') { $LabelVal=$Tym;}
						elseif($ShowTy=='SEXMDTNTYMWITHEX') { $LabelVal=$DateNtimeWithEx;}
						elseif($ShowTy=='SDAY') { $LabelVal=date("l",strtotime($Dt));}
						?><td style="padding-top:5px;padding-bottom:5px;padding-left:5px" align="<? echo $align;?>"><? echo $LabelVal;?></td><?
						$A++;
					}?>
				</tr><?
				
			}
			if(in_array($EsId,$ArrEfPrevPasEsId) and (in_array('SEXEMPTED',$ArrOrder) or in_array('SEXMDTNTYMWITHEX',$ArrOrder)))
			{
				$Exempted="Exempted";
				$DateNtimeWithEx="Exempted";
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
						elseif($ShowTy=='SN') { $LabelVal=$ArrEsIdNameTT[$Key]. " ". $ArrChildEsIdNameTT[$Key];;}
						elseif($ShowTy=='AM') { $LabelVal=$HeadLvlForRepeater;}
						elseif($ShowTy=='SC') {	$LabelVal=$ArrEsCredit[$Key];	}
						elseif($ShowTy=='SEXMDTNTYM') { $LabelVal=$DateNTime;}
						elseif($ShowTy=='SSUPSIGN') { $LabelVal='';}
						elseif($ShowTy=='SEXEMPTED') { $LabelVal=$Exempted;}
						elseif($ShowTy=='SDATE') { $LabelVal=$Dt;}
						elseif($ShowTy=='STIME') { $LabelVal=$Tym;}
						elseif($ShowTy=='SEXMDTNTYMWITHEX') { $LabelVal=$DateNtimeWithEx;}
						elseif($ShowTy=='SDAY') { $LabelVal=date("l",strtotime($Dt));}
						?><td style="padding-top:5px;padding-bottom:5px;padding-left:5px" align="<? echo $align;?>"><? echo $LabelVal;?></td><?
						$A++;
					}?>
				</tr><?
			}
			
		}?>
	 </tbody>
	    </table>
		<table border="1" width="100%" style="font-size:12px;">
		<?
		if(in_array("SCONTROLLER",$HallticketShowTyp) or in_array("SPRINCISIGN",$HallticketShowTyp))
		{?>
			<tr ><?
				if(in_array("SCONTROLLER",$HallticketShowTyp))
				{?>
					
					<td  align="center" width="50%" style="border-left-style: none;border-right-style: none;">
						<div >
							<? if(file_exists($CoeImgPath)){?>
							<img src="<? echo $CoeImgPath;?>" style="height: 80px;width:80px;"><?}?>
						</div><? echo $CoeImgPath;?> <br><? echo $HallticketShowTypLabel[array_search("SCONTROLLER",$HallticketShowTyp)];?>,<br><? echo UNIVERSITY_NAME;?>
					</td>
				<?}
				else
				{?>
					<td  align="center" width="50%" style="border-left-style: none;border-right-style: none;"></td><?
				}
				if(in_array("SPRINCISIGN",$HallticketShowTyp))
				{ ?> 
					<td align="center" width="50%" style="border-right-style: none;border-left-style: none;height: 80px;">
						<b><? echo $HallticketShowTypLabel[array_search("SPRINCISIGN",$HallticketShowTyp)];?></b>
					</td>
				<?
				}
				else
				{?>
					<td align="center" width="50%" style="border-right-style: none;border-left-style: none;height: 80px;"></td><?
				}?>
			</tr><?
		}?>
        </tbody>
	    </table>
		
        <div style="font-size:8px;">
            <h4 style="text-align: center; color:red;"><u>INSTRUCTIONS</u></h4>
            <pre><? echo $HallticketAbbr;?></pre>          
        </div>
        <?
}
 $html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
?>
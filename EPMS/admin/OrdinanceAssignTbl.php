<?
$Sql="select group_concat(OrAsOrdId) as GroupOfOrAsOrdId,group_concat(OrAsSymbol) as GroupOfOrAsSymbol,group_concat(OrAsSeq) as GroupOfOrAsSeq,group_concat(OrAsSubCount) as GroupOfOrAsSubCount,group_concat(OrAsHeadCount) as GroupOFOrAsHeadCount,group_concat(OrAsDisplay) as GroupOFOrAsDisplay from OrdinanceAssign where SnNo='$sel_session' and SnSrNo='$SnSrNO' and ExmId='$ExmId' and ExmSrNo='$ExmSrNo' and MasterId='$MasterId' and OrAsStat='1' group by MasterId order by OrAsOrdId asc";
  $Res=fexecute($Sql);
  $NumRows=mysqli_num_rows($Res);
  while($Data=farray_fetch($Res))
  {
    extract($Data);
    $ArrOfOrAsOrdId=explode(',',$GroupOfOrAsOrdId);
    $ArrOfOrAsSymbol=explode(',',$GroupOfOrAsSymbol);
    $ArrOfOrAsSeq=explode(',',$GroupOfOrAsSeq);
    $ArrOfOrAsSubCount=explode(',',$GroupOfOrAsSubCount);
    $ArrOfOrAsHeadCount=explode(',',$GroupOFOrAsHeadCount);
    $ArrOfGroupOFOrAsDisplay=explode(',',$GroupOFOrAsDisplay);
  }
?>
<style type="text/css">
    table thead tr {
		background-color:#d8d6d4;
	}
	table thead th {
		font-size:12px;
		padding:3px !important;
		padding-left:05px !important;
	}
	table tbody td {
		font-size:12px;
		padding:2px !important;
		padding-left:05px !important;
	}
    </style>
<div class="container-fluid" id="abc">
<div class="row">
<table class="table table-bordered responsive table-hover">
    <thead>
        <tr><th style='text-align:center' colspan="9"> Ordinance</th></tr>
        <tr>
            <th style='text-align:center' width="5%">Sr No.</th>
            <th style='text-align:center' width="5%">Code</th>
            <th width="10%">Name</th>
            <th>Description</th>
            <th style='text-align:center' width="5%">Action</th>
            <th style='text-align:center'>Symbol</th>
            <th style='text-align:center'> Sequence</th>
            <th style='text-align:center' width="28%" colspan="2"> Marks Display </th>
        </tr>
        
    </thead>
    <tbody>
        <?$PARAM_CONFIG_MODE=PARAM_CONFIG_MODE;
        $SqlOrdinance="SELECT * FROM `OrdinanceMaster` as M join OrdinanceRule01 as R on M.OrdinanceId=R.OrdinanceId where M.OrdinanceStat='1' and M.OrdinanceInstance like '%|$PARAM_CONFIG_MODE|%' order by M.OrdinanceId asc";
        $ResOrdinance=fexecute($SqlOrdinance);$A=1;
        $ArrForDisplay=array("TotMks"=>" Total Marks","PlusSym"=>" + Symbol ","GraceSym"=>" Grace Symbol ","GraceMks"=>" Grace Marks","TotMksWithGrace"=>" Combine Grace Marks With Total Marks");
        while($DataOrdinance=farray_fetch($ResOrdinance))
        {
            extract($DataOrdinance);
            $Symbol='';
            $Seq='';
            $SubCou='';
            $HeadCou='';
            unset($MarksDisplay);
            if(in_array($OrdinanceId,$ArrOfOrAsOrdId))
            {
                $Index=array_search($OrdinanceId,$ArrOfOrAsOrdId);
                $Symbol=$ArrOfOrAsSymbol[$Index];
                $Seq=$ArrOfOrAsSeq[$Index];
                $SubCou=$ArrOfOrAsSubCount[$Index];
                $HeadCou=$ArrOfOrAsHeadCount[$Index];
                $MarksDisplay=array_filter(explode('|',$ArrOfGroupOFOrAsDisplay[$Index]));
                
               
            }
            if(empty($SubCou)){ $SubCou=$OrdSubCount;}
            if(empty($HeadCou)){ $HeadCou=$OrdHeadCount;}
            
            $Rowspan=count($ArrForDisplay)+1;
            ?>
            <tr>
                <td align="center" rowspan="<? echo $Rowspan;?>"><?echo $A++;?></td>
                <td style='text-align:center' rowspan="<? echo $Rowspan;?>" ><? echo $OrdinanceName;?></td>
                <td rowspan="<? echo $Rowspan;?>"><? echo $OrdinanceShortDesc;?></td>
                <td rowspan="<? echo $Rowspan;?>"><? echo $OrdinanceDesc;?></td>
               
                    <input type="hidden" name="OrdiSubCou[]" id="OrdiSubCou" value="<? echo $SubCou;?>" readonly style="background:#eeeeee">
                
                    <input type="hidden" name="OrdiHeadCou[]" id="OrdiHeadCou" value="<? echo $HeadCou;?>" readonly style="background:#eeeeee">
                
                <td align="center" rowspan="<? echo $Rowspan;?>"> 
                    <input type="checkbox" name="OrdinanceId[]" id="<?echo $OrdinanceId.'OrdinanceId';?>" value="<? echo $OrdinanceId;?>" <? if(in_array($OrdinanceId,$ArrOfOrAsOrdId)){ ?> checked <? }?> onclick="return checkthis('<?echo $OrdinanceId.'OrdinanceId';?>', '<?echo $OrdinanceId.'OrdiSymbol';?>','<?echo $OrdinanceId.'OrdiSequence';?>','<?echo $OrdinanceId.'DisplayFrmt';?>','<?echo $OrdinanceId.'DisplayFrmtSeq';?>')">
                    <input type="hidden" name="AllOrdinance[]" id="AllOrdinance" value="<? echo $OrdinanceId;?>">
                </td>
                <td rowspan="<? echo $Rowspan;?>">
                    <input type="text" name="OrdiSymbol[]" id="<?echo $OrdinanceId.'OrdiSymbol';?>" value="<? echo $Symbol;?>" <?if(empty($Symbol)){?> disabled <?}?> maxlength="10">
                </td>
                <td rowspan="<? echo $Rowspan;?>"><input type="number" name="OrdiSequence[]" id="<?echo $OrdinanceId.'OrdiSequence';?>" value="<? echo $Seq;?>" <?if(empty($Seq)){?> disabled <?}?>></td>
                
            </tr> <?

            foreach($ArrForDisplay as $indexForDis =>$DisPara)
            { 
                unset($ArrShowDisplay);$ShowDisSeq='';$ShowDisVal='';
                foreach($MarksDisplay as $Display)
                {
                  if (strpos($Display, '*'.$indexForDis.'*') !== false) 
                    {
                        $ArrShowDisplay=explode('*',$Display);
                        $ShowDisSeq=$ArrShowDisplay[2];
                        $ShowDisVal=$ArrShowDisplay[1];
                    }
                }
                ?>
                <tr>
                    <td> 
                        <input type="checkbox" name="DisplayFrmt<?echo $OrdinanceId;?>[]" class="<?echo $OrdinanceId.'DisplayFrmt';?>" id="<?echo $OrdinanceId.$indexForDis.'DisplayFrmt';?>" value="<? echo $indexForDis;?>"  <?if($MarksDisplay=='' ){?> disabled <?}?> onclick="return checkthis('<?echo $OrdinanceId.$indexForDis.'DisplayFrmt';?>','<?echo $OrdinanceId.$indexForDis.'DisplayFrmtSeq';?>')"  <? if($ShowDisVal==$indexForDis and $ShowDisSeq!='-11'){ ?> checked <? }?> > <? echo $DisPara;?> 
                    </td>
                    <td> <input type="number" name="DisplayFrmtSeq<?echo $OrdinanceId;?>[]" id="<?echo $OrdinanceId.$indexForDis.'DisplayFrmtSeq';?>"  class="<?echo $OrdinanceId.'DisplayFrmtSeq';?>" <? if($ShowDisSeq!='-11'){?> value="<? echo $ShowDisSeq;?>" <? }?> placeholder="Enter Sequence" <?if($ShowDisSeq=='-11' or empty($ShowDisSeq)){?> disabled <?}?>> </td>
                </tr><?

            } 
           
        }
        ?>
    </tbody>
    
</table>
</div>
</div>
<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
extract($_POST);
$HallticketId=$_REQUEST['HallticketId'];
 $SqlMarkSheetMaster="select * from HallticketMaster where HallticketStat='1' and HallticketId='$HallticketId' limit 1";
$ResMarkSheetMaster=fexecute($SqlMarkSheetMaster);
while($GetMarkSheetMaster=farray_fetch($ResMarkSheetMaster))
{
    extract($GetMarkSheetMaster);
    $ArrForShowTyp=array_filter(explode('|',$HallticketShowTyp));
    $ArrHallticketHeadSeq=(explode('|',$HallticketHeadSeq));
    $ArrHallticketShowTypLabel=array_filter(explode('|',$HallticketShowTypLabel));
}

?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">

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
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
   
    

</style>

</head>
<body>
<form method="post" name="HallTicket" id="HallTicket" autocomplete="off" class="form-group">

<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-11" style="margin-bottom:0px;">
                        <strong>Hallticket Master</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <label>Hallticket Name<font color='red'>*</font></label>
                        <input type="text" id="HallticketName" name="HallticketName" value="<? echo $HallticketName;?>" class="form-control input-sm">
                    </div>
                    <div class="form-group col-md-2">
                        <? select_orientation($condition,'0',$required,$size,"form-control input-sm",$disabled,'HallticketOrient','','1'); ?>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Hallticket Title</label>
                         <textarea id="HallticketTitle" name="HallticketTitle" class="form-control input-sm" value="<? echo $HallticketTitle;?>"> </textarea>
                    </div>
					 
                   
                   
                    
                </div>
				<div class="row form-group">
					<?
					$SqlHallticketHeads="SELECT * FROM `HallticketHeads` where HtHeadEntryStat='1' order by HtHeadOrder asc";
					$ResHallticketHeads=fexecute($SqlHallticketHeads);
					unset($ArrShoeTypVal); unset($ArrShowTyp); UNSET($ArrShoeTypSeq);
					$ArrShoeTypSeq[]='';
					?>
					<input type="hidden" name="ArrShoeTypSeq[]" value="">
					<?
					while($DataHallticketHeads=farray_fetch($ResHallticketHeads))
					{
						extract($DataHallticketHeads);
						$ArrShoeTypVal[]=$HtHeadCode;
						$ArrShowTyp[]=$HtHeadName;
						$ArrShowTypLabel[]=$HtHeadLabel;
						
						if($HtHeadSeq=='1')
						{
							$ArrShoeTypSeq[]=$HtHeadCode;
							?><input type="hidden" name="ArrShoeTypSeq[]" value="<? echo $HtHeadCode;?>"><?
						}
					}
					?>
					
					<table class="table table-bordered table-hover">
						<tr>
							<th width="5%" style="text-align:center;">Sr.No</th>
							<th width="5%" style="text-align:center;">Action</th>
							<th width="15%">  Heads Type</th>
							<th width="15%"> Heads Label</th>
							<th width="5%"> Heads Sequence</th>
						</tr>
						<?$C=1;
						foreach($ArrShowTyp as $KeyShowTp =>$ShowTyp)
						{
							$ShowTypVal=$ArrShoeTypVal[$KeyShowTp];
							$Seq=0;
							if(in_array($ShowTypVal,$ArrForShowTyp))
							{
								$ShowTypLabel=$ArrHallticketShowTypLabel[array_search($ShowTypVal,$ArrForShowTyp)];
								$Seq=$ArrHallticketHeadSeq[array_search($ShowTypVal,$ArrForShowTyp)];
								if(empty($Seq)){$Seq=0;}
							}
							else
							{
								$ShowTypLabel=$ArrShowTypLabel[$KeyShowTp];
								
							}
							
							if(in_array($ShowTypVal,$ArrShoeTypSeq))
							{
								$disableLabel="";
								$Style="";
							}
							else
							{
								$disableLabel="readonly";
								$Style="background: #ccd6d6!important ";
							}
							?>
							<tr>
								<td align="center"><? echo $C++;?></td>
								<td align="center">
								<input type="checkbox" name="HallticketShowTyp[]" id="HallticketShowTyp" value="<? echo $ShowTypVal;?>" <?  if(in_array($ShowTypVal,$ArrForShowTyp)){ ?> checked <?}?>>
								</td>
								<td><? echo $ShowTyp;?></td>
								<td>
									<input type="text" name="LabeForShowTyp[]" id="LabeForShowTyp" value="<? echo $ShowTypLabel;?>" style="width: 80%" >
								</td>
								<td align="center">
									<input type="text" name="LabeForShowSeq[]" id="LabeForShowSeq" value="<? echo $Seq;?>" style="width: 80%;<? echo $Style;?>"  <? echo $disableLabel;?>  >
									<input type="hidden" name="ArrShowTyp[]" id="ArrShowTyp" value="<? echo $ShowTypVal;?>" >
								</td>
								
							</tr><?
							
						}
						?>
					</table>
				</div>
                <div class="row form-group">
                    <div class="form-group col-md-12">
                       <label>Hallticket Instruction:</label>
                       <textarea id="HallticketAbbr" name="HallticketAbbr" class="form-control input-sm" rows="10" cols="100">  <? echo $HallticketAbbr."";?></textarea>
                    </div>
                </div>
					 <div class="form-group col-md-2">
							<div style="margin-top:25px;">
								<input type="button" style="width:100%;" class="btn btn-primary btn-sm" type="button" name="BtnSave" id="BtnSave" value="Define Hallticket" onclick='ajax_combo3("HallticketConfigSave.php","#HallTicket","#SaveMsg","",".body_overlay","DefineHallticket")'>
							</div>
					</div>
                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
							<input type="Button" name="BtnCancel" class="btn btn-danger btn-sm" style="width:100%;" value="Cancel" onclick="window.location.href='HallticketMaster.php'"> 
                          
                        </div>
                    </div>
            </div>
        </div>
    </div>

    
    <input type='hidden' name='HallticketId' id='HallticketId' value='<? echo $HallticketId; ?>'>
    <div id="SaveMsg"></div>
    <div id="ViewHeads"></div>
</form>
</body>
</html>

<?
if(!empty($HallticketId))
{
	$SqlAssign="SELECT group_concat(ExmId) as ExmId,group_concat(EmId) as EmId FROM `AssignHallticket` where HallticketId='$HallticketId' and EntryStat='1' group by HallticketId";
	$ResAssign=fexecute($SqlAssign);
	$DataAssign=farray_fetch($ResAssign);
	extract($DataAssign);
	$ImpExmId="'".implode("','",explode(',',$ExmId))."'";
	$ImpEmId="'".implode("','",explode(',',$EmId))."'";
	
	$IsResultProcess=get_val("SELECT Id FROM `CtExmWrkFlwTrack` WHERE `WrkFlwId` = '5' and ExmId in($ImpExmId) and EmId in($ImpEmId) order by Id desc limit 1","Id");
	if(!empty($IsResultProcess))
    {
        ?><script>
		$("#BtnSave").val("Update HallTicket"); 
		// $('#BtnSave').prop('disabled', true);
        //  $('#BtnSave').attr('onclick','');
		$("#BtnSaveHead").prop("disabled",false);
		
		$('#BtnSave').attr('onclick','return ajax_combo3("HallticketConfigSave.php","#HallTicket","#SaveMsg","",".body_overlay","UpdateHallTicket");');
		
		</script><?
	}
	else
	{?>
		<script>
		$("#BtnSave").val("Update HallTicket"); 
		$("#BtnSaveHead").prop("disabled",false);
		
		$('#BtnSave').attr('onclick','return ajax_combo3("HallticketConfigSave.php","#HallTicket","#SaveMsg","",".body_overlay","UpdateHallTicket");');
		
		</script><?
	}	
}
$TblArray=array('HallticketMaster');
$TabFields=array('HallticketName','HallticketTitle','HallticketAbbr');
$InfoSchem=GetINFORMATION_SCHEMA($TblArray,$TabFields,$mysql_database,'');



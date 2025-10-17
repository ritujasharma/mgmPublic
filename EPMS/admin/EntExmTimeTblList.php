<?
$SqlCtCetTimeTable="select EntDate,EntStartTime,EntEndTime,EntId from  CtCetTimeTable  where SnNo='$sel_session' and EntId in (select AdmModeId from `AdmModeConfig` where AdmModeStat='1' and AdmModeType='$AdmModeType') and EntryStat='1' ";
  $ResCtCetTimeTable=fexecute($SqlCtCetTimeTable);
  $CetTimeRows=mysqli_num_rows($ResCtCetTimeTable);
  if($CetTimeRows > 0){ $mode='edit';} else{ $mode='fresh';}
  $ArrEntDate=array();   $ArrEntStartTime=array();   $ArrEntEndTime=array(); unset($ArrEntId);
  while($CetTimeData=farray_fetch($ResCtCetTimeTable))
  {
      extract($CetTimeData);
      $ArrEntDate[$EntId]=$EntDate;
      $ArrEntStartTime[$EntId]=$EntStartTime;
      $ArrEntEndTime[$EntId]=$EntEndTime;
      $ArrEntId[]=$EntId;
  }
?>
<style type="text/css">
    table thead tr {
		background-color:#d8d6d4;
	}
	table thead th {
		font-size:12px!important;
		padding:3px !important;
		padding-left:05px !important;
	}
	table tbody td {
		font-size:12px!important;
		padding:2px !important;
		padding-left:05px !important;
	}
</style>
    <table id="myTable" class="table table-hover">
        <thead>
            <tr>
                <th width="5%" style="text-align:center">Sr No.</th>
                <th style="text-align:left">Admission Mode Level</th>
                <th style="text-align:left">Admission Mode Child</th>
                <th style="text-align:center">Date of Examination</th>
                <th style="text-align:left">Day</th>
                <th style="text-align:center">From Time</th>
                <th style="text-align:center">To Time</th>
            </tr>
        </thead>
        <tbody>
            <?
            $SqlCtCourseLevel="SELECT LevelId,LevelDesc FROM `CtCourseLevel` where EntryStat='E' order by LevelSeq asc ";
            $ResCoLvl = fexecute($SqlCtCourseLevel);
            
            while($CoLvlData=farray_fetch($ResCoLvl))
            {
                extract($CoLvlData);
                
                $SqlAdmModeConfig="select AdmModeName, AdmModeId from `AdmModeConfig` where AdmModeStat='1'  and AdmModeLevel='$LevelId' and AdmModeType='$AdmModeType' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='$sel_session' and CShStatus>='1')";
                $ResAdmMode = fexecute($SqlAdmModeConfig);
                $NumRows = mysqli_num_rows($ResAdmMode);
                if($NumRows > 0)
                {
                    while($AdmModeData=farray_fetch($ResAdmMode))
                    {
                        extract($AdmModeData);
                        $ExmDt='';
                        $ToTym='';
                        $FrmTym='';
                        if(in_array($AdmModeId,$ArrEntId))
                        {
                            $ExmDt=$ArrEntDate[$AdmModeId];
                            $FrmTym=$ArrEntStartTime[$AdmModeId];
                            $ToTym=$ArrEntEndTime[$AdmModeId];
                        }
                        ?>
                            <tr>
                                <td style="text-align:center" ><? echo ++$Counter; ?></td>
                                <td style="text-align:left"><? echo $LevelDesc; ?></td>
                                <td style="text-align:left"><? echo $AdmModeName; ?></td>
                                <td style="text-align:center">
                                    <input type='date' name='ExmDt<? echo $AdmModeId?>'  value='<? echo $ExmDt; ?>'  onchange='ajax_combo3("EntExmTimeTblSave.php","#ExamTimeTable","#Days<? echo $AdmModeId?>","",".body_overlay","ShowDays",this.value)' >
                                    <input type="hidden" name="HidExmDt<? echo $AdmModeId?>" value='<? echo $ExmDt; ?>'>
                                </td>
                                <td id="Days<? echo $AdmModeId?>"  style="text-align:left" > <? if(!empty($ExmDt)){  echo date("l",strtotime($ExmDt)); }?></td>
                                <td style="text-align:center">
                                    <? SelectTime("","","","",$disabled,$condition,"","","FrmTym".$AdmModeId."",'FrmTym'); ?>
                                    <input type="hidden" name="HidFrmTym<? echo $AdmModeId?>" value='<? echo $FrmTym; ?>'>
                                </td>
                                <td style="text-align:center">
                                    <? SelectTime("","","","",$disabled,$condition,"","","ToTym".$AdmModeId."",'ToTym'); ?>
                                    <input type="hidden" name="HidToTym<? echo $AdmModeId?>" value='<? echo $ToTym; ?>'>
                                </td>
                            </tr>
                            <input type='hidden' name='ArrAdmModeId[]' id='ArrAdmModeId[]' value='<? echo $AdmModeId; ?>'>
                            <input type='hidden' name='ArrAdmModeName[]' id='ArrAdmModeName[]' value='<? echo $AdmModeName; ?>'>    
                        <?
                    }
                }
               
            }?> 
            <input type="hidden" name="mode" value="<? echo $mode;?>" >
        </tbody>   
    </table>
<!-- <div class="col-md-12" id="abc">
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;"> -->
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th  style="text-align:center" width="03%">No.</th>
                    <th width="15%">Academic Year</th>
                    <th style="text-align:left;"  width="05%">Season</th>
                    <th style="text-align:left;"  width="05%">Phase</th>
                    <th style="text-align:left;"  width="35%">Full Name of Examination</th>
                    <th style="text-align:center;"  width="10%">Active Status</th>
                    <th style="text-align:left;"  width="10%">Examination Type</th>
                    <th style="text-align:center;"  width="10%">Publising Status</th>
                    <th style="text-align:center" width="10%">Action</th>
                </tr>
            </thead>
            <tbody>
            <?
            	$SqlExmType="select CdDesc, CdCode from codes where CdType='ExmType' order by CdSeq limit 4";
                $ResExmType=fexecute($SqlExmType); $ArrCodes=array();
                while($GetExmType=farray_fetch($ResExmType))
                {
                    extract($GetExmType);
                    $ArrCodes[$CdCode]=$CdDesc;
                }
                $SqlExams="select * from " . TABLE_DEFINE_EXM . " where SnNo='$sel_session'"; 
                $ResExams=fexecute($SqlExams);
                $count=0;
                while($DataExams=farray_fetch($ResExams))
                {
					extract($DataExams);
					$AcadYear=get_val("select concat(SnName,' - ',SnYear) as AcdSession from Sessions where SnNo='$SnNo' limit 1","AcdSession");
					$SeasonName=get_val("select CdDesc from codes where CdCode='$ExmSeason' and CdType='SN' limit 1","CdDesc");
					$PhaseName=get_val("select CdDesc from codes where CdCode='$ExmPhase' and CdType='Phase' limit 1","CdDesc");
					if($ExmPub=='1'){$Pub='Yes';} else{$Pub='No';}
					if($ExmStat=='1'){$Stat='Yes';} else{$Stat='No';}
					++$count;
                    $ArrExmType=array_filter(explode('|',$ExmType));
            ?>
				<tr>
					<td width="03%"  style="text-align:center;"><? echo ++$Count; ?></td>
					<td width="15%"><? echo $AcadYear;?></td>
					<td style="text-align:left;"  width="05%"><? echo $SeasonName;?></td>
					<td style="text-align:left;"  width="05%"><? echo $PhaseName;?></td>
					<td style="text-align:left;"  width="35%"><? echo $ExmFullName;?></td>
					<td style="text-align:center;"  width="10%"><? echo $Stat;?></td>
					<td style="text-align:left;"  width="10%"><? 
                    foreach($ArrExmType as $ExmTypCode)
                    {
                        echo $ArrCodes[$ExmTypCode].'<br>';
                    }
                    ?></td>
					<td style="text-align:center;"  width="10%"><? echo $Pub;?></td>
					<td style="text-align:center" width="10%">
						<a href="#" onclick='return ajax_combo3("DefineExamMasterSave.php","#DefineExamMaster","#DefExmDisplay","",".body_overlay","EditExams","<? echo $ExmId; ?>");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
						<? echo " <b>|</b> ";?>
						<a href="#" onclick='return ajax_combo3("DefineExamMasterSave.php","#DefineExamMaster","#DefExmDisplay","",".body_overlay","DeleteExams","<? echo $ExmId; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
					</td>
				</tr>
            <?
                }?>
                </tbody>
        </table>
                <?if($count==0)
                {
            ?>
                <div style="text-align:center;color:red" colspan="4">No Records Found...!</div>
            <?
                }
            ?>
    <!-- </div>
    </div> -->
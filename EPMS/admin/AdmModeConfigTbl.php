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
<table id="myTable" border='1' class="table table-hover abc">
    <thead>
        <tr>
            <th width="5%" style="text-align:center">Sr No.</th>
            <th width="20%" style="text-align:left">Admission Mode Child Code</th>
            <th width="50%" style="text-align:left">Admission Mode Child Name</th>
            <? 
            if($AdmModeType=='3')
            {
                ?><th width="10%" style="text-align:center">Center Pref Count</th><?
            }
            ?>
            <th width="10%" style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?
        //Referential Integrity
        $ChkRefIntegrity="SELECT distinct PrefAdmModeId FROM `AdmModePref` where PrefAdmStat=1 and PrefAdmMode='$AdmModeType'";
        $ResChkRefIntegrity=fexecute($ChkRefIntegrity); unset($ArrForRefIntegrity);
        while($GetRefIntegrity=farray_fetch($ResChkRefIntegrity))
        {
            $ArrForRefIntegrity[]=$GetRefIntegrity['PrefAdmModeId'];
        }
       
        $SqlEntExamMaster="select * from AdmModeConfig where AdmModeLevel='$AdmModeLevel' and AdmModeType='$AdmModeType' and AdmModeStat='1' and EntryStat='E'";
        $ResEntExamMaster=fexecute($SqlEntExamMaster);
        while($GetEntExamMaster=farray_fetch($ResEntExamMaster))
        {
            extract($GetEntExamMaster);
            $JsDecodeAdmModeExtra=json_decode($AdmModeExtra);
            $CenterPrefC=$JsDecodeAdmModeExtra->CenterPrefCount;
            $PreferenceMode=get_val("select CdDesc from codes where CdId='$AdmModePrefType' and CdType='CO_SEAT_TY' limit 1","CdDesc");
        ?>
        <tr>
            <td style="text-align:center"><? echo ++$SrCnt; ?></td>
            <td style="text-align:left"><? echo $AdmModeCode; ?></td>
            <td style="text-align:left"><? echo $AdmModeName; ?></td>
            <? 
            if($AdmModeType=='3')
            {
                ?><td style="text-align:center"><? echo $CenterPrefC; ?></td><?
            }
            ?>
            <td style="text-align:center">
                <a href="#" onclick='return ajax_combo3("AdmModeConfigSave.php","#AdmModeConfig","#DefExmDisplay","",".body_overlay","EditExam","<? echo $AdmModeId; ?>");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
                
                <?
                if(!in_array($AdmModeId,$ArrForRefIntegrity))
                {
                    echo " <b>|</b> ";
                    ?><a href="#" onclick='return ajax_combo3("AdmModeConfigSave.php","#AdmModeConfig","#DefExmDisplay","",".body_overlay","DeleteExam","<? echo $AdmModeId; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a><?
                }?>
                
            </td>
           
        </tr>
        <?
        }
        ?>
    </tbody>
</table>
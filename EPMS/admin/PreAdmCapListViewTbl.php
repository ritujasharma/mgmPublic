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
            <th nowrap width="05%" style="text-align:center">Sr No.</th>
            <th nowrap width="20%" style="text-align:left">CAP Name</th>
            <th nowrap width="10%" style="text-align:center">CAP Rounds</th>
            <th nowrap width="10%" style="text-align:center">Preference Mode</th>
            <th nowrap style="text-align:center">Round No.</th>
            <th nowrap style="text-align:center">Round Name</th>
            <th nowrap style="text-align:center">Min. Pref.</th>
            <th nowrap style="text-align:center">Max. Pref.</th>
            <th nowrap style="text-align:center">Thr. Pref.</th>
            <th nowrap width="25%" style="text-align:left">Applicable To</th>
            <th nowrap width="05%" style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?
        $SqlCapConfig="select * from PreAdmCapConfig where CapConfigSnNo='$sel_session' and CapConfigAdmModeType='$CapConfigAdmModeType' and CapConfigStat='1' and EntryStat='E'";
        $ResCapConfig=fexecute($SqlCapConfig);
        while($GetCapConfig=farray_fetch($ResCapConfig))
        {
            extract($GetCapConfig);
            $AreCapConfigRndSrNo=array_filter(explode("|",$CapConfigRndSrNo));
            $AreCapConfigRndName=array_filter(explode("|",$CapConfigRndName));
            $AreCapConfigPrefMin=array_filter(explode("|",$CapConfigPrefMin));
            $AreCapConfigPrefMax=array_filter(explode("|",$CapConfigPrefMax));
            $AreCapConfigPrefThr=array_filter(explode("|",$CapConfigPrefThr));
            $PreferenceMode=get_val("select CdDesc from codes where CdId='$CapConfigPrefMode' and CdType='CO_SEAT_TY' limit 1","CdDesc");

            $ArrOfAdmModeId=array_unique(explode("|",$CapConfigAdmModeId));
            $ArrOfAdmModeName='';
            $SqlFetchAdmMode="select AdmModeName from AdmModeConfig where AdmModeId IN ( '" . implode($ArrOfAdmModeId, "', '") . "' )";
            $ResFetchAdmMode=fexecute($SqlFetchAdmMode);
            while($GetFetchAdmMode=farray_fetch($ResFetchAdmMode))
            {
                extract($GetFetchAdmMode);
                $ArrOfAdmModeName=$ArrOfAdmModeName.$AdmModeName."<br>";
            }
        ?>
        <tr>
            <td nowrap style="text-align:center;vertical-align: middle;"><? echo ++$SrCnt; ?></td>
            <td nowrap style="text-align:left;vertical-align: middle;">  <? echo $CapConfigCode." : ".$CapConfigName; ?></td>
            <td nowrap style="text-align:center;vertical-align: middle;"><? echo $CapConfigRnd; ?></td>
            <td nowrap style="text-align:center;vertical-align: middle;"><? echo $PreferenceMode; ?></td>
            <td nowrap style="text-align:center;vertical-align: middle;"><? foreach($AreCapConfigRndSrNo as $SingleCapConfigRndSrNo){ echo $SingleCapConfigRndSrNo."<br>"; } ?></td>
            <td nowrap style="text-align:center;vertical-align: middle;"><? foreach($AreCapConfigRndName as $SingleCapConfigRndName){ echo $SingleCapConfigRndName."<br>"; } ?></td>
            <td nowrap style="text-align:center;vertical-align: middle;"><? foreach($AreCapConfigPrefMin as $SingleCapConfigPrefMin){ echo $SingleCapConfigPrefMin."<br>"; } ?></td>
            <td nowrap style="text-align:center;vertical-align: middle;"><? foreach($AreCapConfigPrefMax as $SingleCapConfigPrefMax){ echo $SingleCapConfigPrefMax."<br>"; } ?></td>
            <td nowrap style="text-align:center;vertical-align: middle;"><? foreach($AreCapConfigPrefThr as $SingleCapConfigPrefThr){ echo $SingleCapConfigPrefThr."<br>"; } ?></td>
            <td nowrap style="text-align:left;vertical-align: middle;"><? echo $ArrOfAdmModeName; ?></td>
            <td nowrap style="text-align:center;vertical-align: middle;">
            <a href="PreAdmCapConfig.php?Mode=Edit&A=<? echo base64_encode($CapConfigId); ?>"><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
            <? echo " <b>|</b> ";?>
            <a href="#" onclick='return ajax_combo3("PreAdmCapListViewSave.php","#PreAdmCapListViewSave","#DefExmDisplay","",".body_overlay","DeleteCap","<? echo $CapConfigId; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
            </td>
        </tr>
        <?
        }
        ?>
    </tbody>
</table>
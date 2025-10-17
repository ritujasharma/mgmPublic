<?php
require_once("../shared/shared_files.php");
extract($_POST);
require_once("../shared/pagination.class.php");

    $SqlPreAdmCapConfig="SELECT CapConfigPrefMode,CapConfigPrefMin,CapConfigPrefMax,CapConfigRndSrNo FROM `PreAdmCapConfig` WHERE `CapConfigSnNo`='$StuSnNo' and `CapConfigAdmModeType`='3' and `CapConfigAdmModeId` like '%|$AdmModeId|%' and `CapConfigStat`='1' and `EntryStat`='E' limit 1";
    $DataPreAdmCapConfig=farray_fetch(fexecute($SqlPreAdmCapConfig)); 
    extract($DataPreAdmCapConfig);
    $HiddenCapConfigPrefMax=array();
    $ArrForCapConfigRndSrNo=array_filter(explode('|',$CapConfigRndSrNo));
    $ArrForCapConfigPrefMax=array_filter(explode('|',$CapConfigPrefMax));
    $ArrForCapConfigPrefMin=array_filter(explode('|',$CapConfigPrefMin));
    foreach($ArrForCapConfigRndSrNo as $IndexRndSrNo => $RndSrNo)
    {
        $HiddenCapConfigPrefMax[$RndSrNo]=$ArrForCapConfigPrefMax[$IndexRndSrNo];
        $HiddenCapConfigPrefMin[$RndSrNo]=$ArrForCapConfigPrefMin[$IndexRndSrNo];
        ?>
            <input type="hidden" name="HiddenCapConfigPrefMax[<?php echo $RndSrNo;?>]" value="<? echo $ArrForCapConfigPrefMax[$IndexRndSrNo]; ?>">
            <input type="hidden" name="HiddenCapConfigPrefMin[<?php echo $RndSrNo;?>]" value="<? echo $ArrForCapConfigPrefMin[$IndexRndSrNo]; ?>">
            <input type="hidden" name="CapConfigPrefMode" id="CapConfigPrefMode" value="<? echo $CapConfigPrefMode; ?>">
        <?
    }
    if($CapConfigPrefMode=='1'){ $StudPrefCapId='1';}
    ?>
    <script>
        max='<?php echo $HiddenCapConfigPrefMax[$StudPrefCapId] ?>';
        min='<?php echo $HiddenCapConfigPrefMin[$StudPrefCapId] ?>';
        $('#MaxPref').html('<span style="color:red;"> Maximun Preference : '+max+' <span>');
        $('#MinPref').html('<span style="color:red;"> Minimum Preference : '+min+' <span>');
    </script>
    <?php
    $mode='';
    $GetPreAdmStudPref="SELECT `StudPrefId`,`StudPrefSeqNo` FROM `PreAdmStudPref` WHERE `StudPreStudId`='$StuId' and `StudPrefAdmMode`='3' and `StudPrefAdmModeId`='$AdmModeId' and `StudPrefCapId`='$StudPrefCapId' and `StudPrefStat`='1'";
    $ResGetPreAdmStudPref=fexecute($GetPreAdmStudPref);
    $ArrToGetStudPrefSeqNo=array();unset($ArrToGetStudPrefId);
    while($GetPreAdmStudPrefData=farray_fetch($ResGetPreAdmStudPref))
    {
        $mode='edit';
        extract($GetPreAdmStudPrefData);
        $ArrToGetStudPrefId[]=$StudPrefId;
        $ArrToGetStudPrefSeqNo[$StudPrefId]=$StudPrefSeqNo;
    }
    

    $perPage = new PerPage("10");
    $paginationlink = "CetPreferenceFormList.php?page=";
    $formid='#CetPrefForm';
    $responseid='#ShowPrefList';
    $loaderclass='.body_overlay';
    $page = 1;
    if(!empty($_REQUEST["page"]))
    {
        $page = $_REQUEST["page"];
    }
    $start = ($page-1)*$perPage->perpage;
    if($start < 0) { $start = 0; }

    $PagiCondi=" limit " . $start . "," . $perPage->perpage;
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
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<div class="container">
<table id="myTable1" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center;">Sr. No.</th>
            <th style="text-align:left;">Course Name</th>
            <th style="text-align:left;">College Name</th>
            <th style="text-align:center;">Preference No.</th>
            <th style="text-align:center;"><input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onclick="AssignRightsDoThis()"> </th>
        </tr>
    </thead>
    <tbody>
        <?
        
        $SqlFetchPref="SELECT `PrefAdmFacId`,`PrefAdmCoId`,`PrefAdmBrId`,`PrefAdmCgId`,PrefId FROM `AdmModePref` WHERE `PrefSnNo`='$StuSnNo' and `PrefAdmMode`='3' and `PrefAdmModeId`='$AdmModeId' and `PrefAdmEmSrNo`='1' and `PrefAdmStat`='1' and `EntryStat`='E'";
        $SqlFetchPrefPagi=$SqlFetchPref.$PagiCondi;
        $ResFetchPref=fexecute($SqlFetchPrefPagi);
        $PrefCount = mysqli_num_rows($ResSqlColleges);
        $SrCounter=1;
        while($GetFetchPref=farray_fetch($ResFetchPref))
        {
            extract($GetFetchPref);
            $CourseNames=get_val("select CoName from Courses where CfCoId='$PrefAdmCoId' limit 1","CoName");
            $BranchNames=get_val("select branch_name from branch where CfBrId='$PrefAdmBrId' limit 1","branch_name");
            $CollegNames=get_val("select CgName from Colleges where CgId='$PrefAdmCgId' limit 1","CgName");
            ?>
            <tr>
            <td style="text-align:center;"><? echo $start+$SrCounter++; ?></td>
            <td style="text-align:left;"><? echo $CourseNames." - ".$BranchNames; ?></td>
            <td style="text-align:left;"><? echo $CollegNames; ?></td>
            <td style="text-align:center;">
                <input type="number" name="EditPrefNo[]" id="EditPrefNo<?echo $PrefId;?>" value="<? echo $ArrToGetStudPrefSeqNo[$PrefId]; ?>"   class="ShowText"  <? if(empty($ArrToGetStudPrefSeqNo[$PrefId])) { ?> disabled <?php }?> >
            </td>
            <td style="text-align:center;">
                <input type="checkbox" name="SelectedPref[]" id="SelectedPref<? echo $PrefId; ?>" value="<? echo $PrefId; ?>" onclick='checkthis("SelectedPref<? echo $PrefId; ?>", "EditPrefNo<?echo $PrefId;?>");' <?php if(in_array($PrefId,$ArrToGetStudPrefId)){ ?> checked <?php }?> >
            </td>
           
            </tr>
            <input type="hidden" name="MasterInfo[<? echo $PrefId; ?>]" id="MasterInfo" value="<? echo $PrefAdmCoId."|".$PrefAdmBrId."|".$PrefAdmCgId; ?>">
            <?
        }
        $Result=fexecute($SqlFetchPref);
		$rowcount=mysqli_num_rows($Result);
		$perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);?>
		<script>
			$("#rowcount").val('<? echo $rowcount; ?>');
		</script>
     <input type="hidden" name="mode" id="mode" value="<? echo $mode; ?>">
    </tbody>
</table>

<div id="pagination"><? echo $perpageresult; ?></div>
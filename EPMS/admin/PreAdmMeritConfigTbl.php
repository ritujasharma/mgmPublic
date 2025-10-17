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
    .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
    .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th width="10%" style="text-align:center;">Sr No.</th>
            <th width="10%" style="text-align:center;">Group Name</th>
            <th width="50%" style="text-align:left;">Qualification Name</th>
            <th width="10%" style="text-align:center;">Tie Id</th>
            <th width="10%" style="text-align:center;">Percentage</th>
            <th width="10%" style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>
<?php
$MeritMasterEmSrNo=$AdmEmSrNo;
$SqlFetchData="select * from PreAdmMeritMaster where MeritMasterSnNo='$sel_session' and MeritMasterFcId='$sel_faculty' and MeritMasterCoId='$sel_course' and MeritMasterBrId='$sel_branch' and MeritMasterEmSrNo='$MeritMasterEmSrNo' and MeritMasterAdmMode='$MeritMasterAdmMode' and MeritMasterEntryStat='1'";
$ResFetchData=fexecute($SqlFetchData);
while($GetFetchData=farray_fetch($ResFetchData))
{
    extract($GetFetchData);
    $ArrOfMeritMasterTieJson=json_decode($MeritMasterTieJson);
    $InsideCounter='0';
    foreach($ArrOfMeritMasterTieJson as $SingleMeritMasterTieJson)
    {
        $Qualifications=$SingleMeritMasterTieJson->Qualifications;
        $TieId=$SingleMeritMasterTieJson->TieId;
        $MarksPercent=$SingleMeritMasterTieJson->MarksPercent;

        unset($ArrOfValues);
        foreach($Qualifications as $SingleQualification)
        {
            if(strpos($SingleQualification, 'AdmModeId-') !== false)
            {
                $ArrOfSingleQualification=explode('-',$SingleQualification);
                $SqlAdmMode="select AdmModeName from AdmModeConfig where AdmModeId='$ArrOfSingleQualification[1]' limit 1";
                $ResAdmMode=fexecute($SqlAdmMode);
                $GetAdmMode=farray_fetch($ResAdmMode);
                extract($GetAdmMode);
                $ArrOfValues[]=$AdmModeName;
            }
            else
            {
                $ArrOfQualificationTree=explode('-',$SingleQualification);
                
                if(sizeof($ArrOfQualificationTree)>1)
                {
                    $SingleQualification=$ArrOfQualificationTree[0];
                    $SingleQualiRowValue=$ArrOfQualificationTree[1];
                    $SingleQualiColValue=$ArrOfQualificationTree[2];
                }

                $SqlQuery="select ElgCoName, ElgCoMustJson from CoursesElg where ElgCoId=$SingleQualification and ElgCoStat='1' limit 1";
                $ResQuery=fexecute($SqlQuery);
                $GetQuery=farray_fetch($ResQuery);
                extract($GetQuery);

                if(sizeof($ArrOfQualificationTree)==1)
                {
                    $ArrOfValues[]=$ElgCoName;
                }
                else
                {
                    $JsonDecodedCoMust=json_decode($ElgCoMustJson);
                    $ArrRowName=$JsonDecodedCoMust[1]->ArrRowName;
                    $ArrColName=$JsonDecodedCoMust[1]->ArrColName;
                    $ArrRowValRand=$JsonDecodedCoMust[2]->ArrRowValRand;
                    $ArrColValRand=$JsonDecodedCoMust[2]->ArrColValRand;
                    $ArrOfValues[]=$ElgCoName.' - '.$ArrRowName[array_search($SingleQualiRowValue,$ArrRowValRand)].' - '.$ArrColName[array_search($SingleQualiColValue,$ArrColValRand)];
                }
            }
        }
        ?>
        <tr>
            <td style="text-align:center;"><?php  echo ++$Counts; ?></td>
            <td style="text-align:center;"><?php  echo $MeritMasterGrpCode	; ?></td>
            <td style="text-align:left;"><?php  foreach($ArrOfValues as $SingleValues){ echo $SingleValues."<br>"; } ?></td>
            <td style="text-align:center;"><?php  echo $TieId; ?></td>
            <td style="text-align:center;"><?php  echo $MarksPercent; ?></td>
            <td style="text-align:center">
                <a href="#" onclick='return ajax_combo3("PreAdmMeritConfigSave.php","#AdmElg","#SaveMsg","",".body_overlay","EditMeritConfiguration","<?php  echo $MeritMasterGrpCode."|".$InsideCounter; ?>")'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
                <?php  echo " <b>|</b> ";?>
                <a href="#" onclick='return ajax_combo3("PreAdmMeritConfigSave.php","#AdmElg","#SaveMsg","",".body_overlay","DeleteMeritConfiguration","<?php  echo $MeritMasterGrpCode."|".$InsideCounter; ?>")'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
            </td>
        </tr>
        <?php 
        $InsideCounter++;
    }
}
?>
    </tbody>
</table>
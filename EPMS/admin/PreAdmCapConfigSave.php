<?
session_start();
require_once("../shared/shared_files.php");
extract($_POST);
$EntryBy=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$EntryTime=date('Y-m-d h:i:sa');

if($_GET['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    ?><script>$("#CapConfigTbl").hide();</script><?
    $ArrFlush=['CapConfigAdmModeType','CapConfigAdmModeLevel','CapConfigId', 'CapConfigCode', 'CapConfigName', 'CapConfigAdmModeId', 'CapConfigRnd', 'CapConfigPrefMode', 'CapConfigPrefMax', 'CapConfigPrefMin', 'CapConfigPrefThr'];
    foreach($ArrFlush as $SingleFlush)
    {
        ?><script>$("#<? echo $SingleFlush;?>").val("");</script><?
    }
}
elseif($_GET['spcl_value']=='FlushTextBoxes1')
{
    ?><script>$(".abc").hide();</script><?
    ?><script>$("#CapConfigTbl").hide();</script><?
    $ArrFlush=['CapConfigAdmModeLevel','CapConfigId', 'CapConfigCode', 'CapConfigName', 'CapConfigAdmModeId', 'CapConfigRnd', 'CapConfigPrefMode', 'CapConfigPrefMax', 'CapConfigPrefMin', 'CapConfigPrefThr'];
    foreach($ArrFlush as $SingleFlush)
    {
        ?><script>$("#<? echo $SingleFlush;?>").val("");</script><?
    }
}
elseif($_GET['spcl_value']=='FlushTextBoxes2')
{
    ?><script>$("#CapConfigTbl").hide();</script><?
    $ArrFlush=['CapConfigId', 'CapConfigCode', 'CapConfigName', 'CapConfigAdmModeId', 'CapConfigRnd', 'CapConfigPrefMode', 'CapConfigPrefMax', 'CapConfigPrefMin', 'CapConfigPrefThr'];
    ?><script>ajax_combo3("PreAdmCapConfigSave.php","#CapConfig","#ExmListView","",".body_overlay","ShowDefExam");</script><?
    foreach($ArrFlush as $SingleFlush)
    {
        ?><script>$("#<? echo $SingleFlush;?>").val("");</script><?
    }
}
elseif($_GET['spcl_value']=='SaveDefCap' and $CapConfigId=='')
{
    $ArrFlush=['CapConfigCode', 'CapConfigName', 'CapConfigRnd', 'CapConfigPrefMode'];
    foreach($ArrFlush as $SingleFlush)
    {
        if(empty($$SingleFlush))
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter <font color="red"><b>*</b></font> Marked Compulsory Fields...!', 'Red', 'close','','','',$SingleFlush);
            exit();
        }
    }

    $ArrFlush=['CapConfigRnd'];
    foreach($ArrFlush as $SingleFlush)
    {
        if($$SingleFlush<0)
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Enter Positive Values Only...!', 'Red', 'close','','','',$SingleFlush,$SingleFlush);
            exit();
        }
    }

    if(sizeof($ArrOfAdmModeId)==0)
    {
        new_alert('fa fa-warning', 'WARNING', 'Select Atleast One Admission Mode Child...!', 'Red', 'close');
        exit();
    }
    else
    {
        foreach($ArrOfAdmModeId as $MyAdmModeId)
        {
            $GetDuplicate=get_val("select CapConfigId from PreAdmCapConfig where CapConfigAdmModeId like '%|$MyAdmModeId|%' and CapConfigStat='1' and CapConfigSnNo='$sel_session' limit 1","CapConfigId");
            if($GetDuplicate!='')
            {
                new_alert('fa fa-warning', 'WARNING', 'Selected Admission Mode Child Is Already Assigned To Another CAP...!', 'Red', 'close','','','');
                exit();
            }
        }
    }
    $PipeArrOfAdmModeId="|".implode("|",$ArrOfAdmModeId)."|";

    for($CapCounter=1;$CapCounter<=$CapConfigRnd;$CapCounter++)
    {
        $ArrOfCapSrNo[]=$CapCounter;
        $ArrOfCapName[]=$CapName=$_POST['CapName_'.$CapCounter];
        $ArrOfMinPref[]=$MinPref=$_POST['MinPref_'.$CapCounter];
        $ArrOfMaxPref[]=$MaxPref=$_POST['MaxPref_'.$CapCounter];
        $ArrOfThrPref[]=$ThrPref=$_POST['ThrPref_'.$CapCounter];

        if($MinPref=='' or $MaxPref=='' or $ThrPref=='' or $CapName=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Preference Details Should Not Be Blank...!', 'Red', 'close','','','');
            exit();
        }
        elseif($MinPref<=0 or $MaxPref<=0 or $ThrPref<=0)
        {
            new_alert('fa fa-warning', 'WARNING', 'Preference Details Should Be Greater Than Zero...!', 'Red', 'close','','','');
            exit();
        }
        elseif($MinPref>$MaxPref)
        {
            new_alert('fa fa-warning', 'WARNING', 'Minimum Preferences Should Be Less Than Maximum Preferences...!', 'Red', 'close','','','');
            exit();
        }
        elseif($ThrPref>$MaxPref)
        {
            new_alert('fa fa-warning', 'WARNING', 'Threshold Preferences Should Be Less Than Maximum Preferences...!', 'Red', 'close','','','');
            exit();
        }
    }

    $PipeArrOfCapSrNo="|".implode("|",$ArrOfCapSrNo)."|";
    $PipeArrOfCapName="|".implode("|",$ArrOfCapName)."|";
    $PipeArrOfMinPref="|".implode("|",$ArrOfMinPref)."|";
    $PipeArrOfMaxPref="|".implode("|",$ArrOfMaxPref)."|";
    $PipeArrOfThrPref="|".implode("|",$ArrOfThrPref)."|";

    $SqlCapConfig="INSERT INTO `PreAdmCapConfig`(`CapConfigId`, `CapConfigCode`, `CapConfigName`, `CapConfigSnNo`, `CapConfigAdmModeType`, `CapConfigAdmModeId`, `CapConfigRnd`, `CapConfigPrefMode`, `CapConfigPrefMax`, `CapConfigPrefMin`, `CapConfigPrefThr`, `CapConfigStat`, `EntryStat`, `EntryBy`, `EntryTime`, `CapConfigAdmModeLevel`, `CapConfigRndSrNo`, `CapConfigRndName`) VALUES ('', '$CapConfigCode', '$CapConfigName', '$sel_session', '$CapConfigAdmModeType', '$PipeArrOfAdmModeId', '$CapConfigRnd', '$CapConfigPrefMode', '$PipeArrOfMaxPref', '$PipeArrOfMinPref', '$PipeArrOfThrPref', '1', 'E', '$EntryBy', '$EntryTime', '$CapConfigAdmModeLevel', '$PipeArrOfCapSrNo', '$PipeArrOfCapName')";
    $ResCapConfig=fexecute($SqlCapConfig);
    ?><script>ajax_combo3("PreAdmCapConfigSave.php","#CapConfig","#ExmListView","",".body_overlay","ShowDefExam");</script><?
    if($ResCapConfig)
    {
        new_alert('fa fa-success', 'Success', 'CAP Configuration Details Saved Successfully...!', 'Green', 'close','PreAdmCapListView.php','','');
        exit();
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Save CAP Configuration Details...!', 'Red', 'close','PreAdmCapListView.php','','','');
        exit();
    }
}
elseif($_GET['spcl_value']=='SaveDefCap' and $CapConfigId!='')
{
    $ArrFlush=['CapConfigCode', 'CapConfigName', 'CapConfigRnd', 'CapConfigPrefMode'];
    foreach($ArrFlush as $SingleFlush)
    {
        if(empty($$SingleFlush))
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter <font color="red"><b>*</b></font> Marked Compulsory Fields...!', 'Red', 'close','','','',$SingleFlush);
            exit();
        }
    }

    $ArrFlush=['CapConfigRnd'];
    foreach($ArrFlush as $SingleFlush)
    {
        if($$SingleFlush<0)
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Enter Positive Values Only...!', 'Red', 'close','','','',$SingleFlush,$SingleFlush);
            exit();
        }
    }

    if(sizeof($ArrOfAdmModeId)==0)
    {
        new_alert('fa fa-warning', 'WARNING', 'Select Atleast One Admission Mode Child...!', 'Red', 'close');
        exit();
    }
    else
    {
        foreach($ArrOfAdmModeId as $MyAdmModeId)
        {
            $GetDuplicate=get_val("select CapConfigId from PreAdmCapConfig where CapConfigAdmModeId like '%|$MyAdmModeId|%' and CapConfigStat='1' and CapConfigSnNo='$sel_session' and CapConfigId!='$CapConfigId' limit 1","CapConfigId");
            if($GetDuplicate!='')
            {
                new_alert('fa fa-warning', 'WARNING', 'Selected Admission Mode Child Is Already Assigned To Another CAP...!', 'Red', 'close','','','');
                exit();
            }
        }
    }
    $PipeArrOfAdmModeId="|".implode("|",$ArrOfAdmModeId)."|";

    for($CapCounter=1;$CapCounter<=$CapConfigRnd;$CapCounter++)
    {
        $ArrOfCapSrNo[]=$CapCounter;
        $ArrOfCapName[]=$CapName=$_POST['CapName_'.$CapCounter];
        $ArrOfMinPref[]=$MinPref=$_POST['MinPref_'.$CapCounter];
        $ArrOfMaxPref[]=$MaxPref=$_POST['MaxPref_'.$CapCounter];
        $ArrOfThrPref[]=$ThrPref=$_POST['ThrPref_'.$CapCounter];

        if($MinPref=='' or $MaxPref=='' or $ThrPref=='' or $CapName=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Preference Details Should Not Be Blank...!', 'Red', 'close','','','');
            exit();
        }
        elseif($MinPref<=0 or $MaxPref<=0 or $ThrPref<=0)
        {
            new_alert('fa fa-warning', 'WARNING', 'Preference Details Should Be Greater Than Zero...!', 'Red', 'close','','','');
            exit();
        }
        elseif($MinPref>$MaxPref)
        {
            new_alert('fa fa-warning', 'WARNING', 'Minimum Preferences Should Be Less Than Maximum Preferences...!', 'Red', 'close','','','');
            exit();
        }
        elseif($ThrPref>$MaxPref)
        {
            new_alert('fa fa-warning', 'WARNING', 'Threshold Preferences Should Be Less Than Maximum Preferences...!', 'Red', 'close','','','');
            exit();
        }
    }

    $PipeArrOfCapSrNo="|".implode("|",$ArrOfCapSrNo)."|";
    $PipeArrOfCapName="|".implode("|",$ArrOfCapName)."|";
    $PipeArrOfMinPref="|".implode("|",$ArrOfMinPref)."|";
    $PipeArrOfMaxPref="|".implode("|",$ArrOfMaxPref)."|";
    $PipeArrOfThrPref="|".implode("|",$ArrOfThrPref)."|";

    $SqlCapConfig="UPDATE PreAdmCapConfig set `CapConfigCode`='$CapConfigCode',`CapConfigName`='$CapConfigName',`CapConfigAdmModeId`='$PipeArrOfAdmModeId',`CapConfigRnd`='$CapConfigRnd',`CapConfigPrefMode`='$CapConfigPrefMode',`CapConfigPrefMax`='$PipeArrOfMaxPref',`CapConfigPrefMin`='$PipeArrOfMinPref',`CapConfigPrefThr`='$PipeArrOfThrPref',`EntryBy`='$EntryBy',`EntryTime`='$EntryTime', `CapConfigRndSrNo`='$PipeArrOfCapSrNo', `CapConfigRndName`='$PipeArrOfCapName' where CapConfigId='$CapConfigId' limit 1";
    $ResCapConfig=fexecute($SqlCapConfig);
    ?><script>ajax_combo3("PreAdmCapConfigSave.php","#CapConfig","#ExmListView","",".body_overlay","ShowDefExam");</script><?
    if($ResCapConfig)
    {
        new_alert('fa fa-success', 'Success', 'CAP Configuration Details Updated Successfully...!', 'Green', 'close','PreAdmCapListView.php','','');
        exit();
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update CAP Configuration Details...!', 'Red', 'close','PreAdmCapListView.php','','','');
        exit();
    }
}
elseif($_GET['spcl_value']=='ShowDefExam')
{
    include("PreAdmCapConfigTbl.php");
}
elseif($_GET['spcl_value']=='CapRoundConfig')
{
    if($CapConfigRnd<=0)
    {
        ?><script>$("#CapConfigRnd").val("");</script><?
        new_alert('fa fa-warning', 'WARNING', 'CAP Rounds Should Be Greater Than Zero...!', 'Red', 'close','','','','');
        exit();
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
    <table border='1' class="table table-hover" style="margin-top:20px;" id="CapConfigTbl">
    <thead>
        <tr>
            <th nowrap style="text-align:center;">Round No.</th>
            <th nowrap style="text-align:left;">Round Name</th>
            <th nowrap style="text-align:center;">Min. Pref.</th>
            <th nowrap style="text-align:center;">Max. Pref.</th>
            <th nowrap style="text-align:center;">Threshold Pref.</th>
        </tr>
    </thead>
    <tbody>
    <?
    for($CapCounter=1;$CapCounter<=$CapConfigRnd;$CapCounter++)
    {
        ?>
        <tr>
            <td style="text-align:center;"><? echo $CapCounter; ?></td>
            <td style="text-align:left;">  <input type="text" size="30" id="CapName_<? echo $CapCounter; ?>" name="CapName_<? echo $CapCounter; ?>"></td>
            <td style="text-align:center;"><input type="text" size="10" id="MinPref_<? echo $CapCounter; ?>" name="MinPref_<? echo $CapCounter; ?>"></td>
            <td style="text-align:center;"><input type="text" size="10" id="MaxPref_<? echo $CapCounter; ?>" name="MaxPref_<? echo $CapCounter; ?>"></td>
            <td style="text-align:center;"><input type="text" size="10" id="ThrPref_<? echo $CapCounter; ?>" name="ThrPref_<? echo $CapCounter; ?>"></td>
        </tr>
        <?
    }
    ?>
    </tbody>
    </table>
    <?
}
?>
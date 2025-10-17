<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];

if($_REQUEST['spcl_value']=='ShowConfigType')
{
    $ValidArray=['NumConfigType','NumConfigName'];
    foreach($ValidArray as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($_REQUEST['spcl_value']=='ShowList')
{
   $ArrForConfigIndex=array("CoCode","BrId","EmCode","CgCode","UnivCode","SnYear","AdmDetYer");
   $ArrForConfigField=array("CoCode"=>"Course Code","BrId"=>"Branch Code","EmCode"=>"Exam Code","CgCode"=>"College Code","UnivCode"=>"University Code","SnYear"=>"Year of Session","AdmDetYer"=>"Year of Admission Date","RndNo"=>"Random Number");
   ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th style="text-align:center">Sr No.</th>
                <th>Field Name</th>
                <th  style="text-align:center">Action</th>
                <th  style="text-align:center">Serial Number</th>
                <th style="text-align:center">Number of Digit </th>
                
            </tr>
        </thead>
        <tbody>
            <?php
                $Counter=1;
                foreach($ArrForConfigField as $ConfigFieldIndex => $ConfigField)
                {?>
                    <tr>
                        <td align="center"><? echo $Counter++;?></td>
                        <td> <? echo $ConfigField;?></td>
                        <td align="center"> <input type="checkbox" name="CheckedField[<?php echo $ConfigFieldIndex;?>]" value="1" ></td>
                        <td align="center"> 
                            <input type="number" name="CheckedFieldSrNo[<?php echo $ConfigFieldIndex;?>]"  min="0">
                        </td>
                        <td align="center">  
                            <input type="number" name="CheckedFieldNoDigit[<?php echo $ConfigFieldIndex;?>]"  min="0" value="0">
                        </td>
                    </tr><?
                }
            ?>
           
        </tbody>
    </table>
   <?
}
elseif($_REQUEST['spcl_value']=='DefineNumConfig')
{
    unset($ExtraInfo);
    unset($ArrForExtraInfo);
    foreach($CheckedField as $index => $FieldName)
    {
        $ExtraInfo=array("FieldName"=>$index,"SerialNo"=>$CheckedFieldSrNo[$index],"NoOfDigit"=>$CheckedFieldNoDigit[$index]);
        $ArrForExtraInfo[]=$ExtraInfo;
    }

    $EncodedString=json_encode($ArrForExtraInfo);
    $SqlInsert="INSERT INTO `NumberConfig`(`NumConfigFor`, `NumConfigType`, `NumConfigName`, `NumConfigExtra`, `NumConfigBy`, `NumConfigStat`, `NumConfigTime`) VALUES ('$NumConfigFor','$NumConfigType','$NumConfigName','$EncodedString','$login_id','1','$NumConfigType')";
    $ResSqlInsert=fexecute($SqlInsert);
    ?>
    <script>ajax_combo3("NumberConfigSave.php","#AdminConfig","#SaveMsg","",".body_overlay","DefineNumConfig");</script>
    <?
    if($ResSqlInsert)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Number Configuration Schema Defined Successfully...!', 'Green', 'close','','',''); exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Define Number Configuration Schema...!', 'Red', 'close','','',''); exit();
    }
}
?>
<?
session_start();
$upload = '1';
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:s');
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
require_once("../shared/excel_common.php");
/* Using Spreadsheet Reader php*/

$SuperFaculty = "SELECT SFacId FROM " .TABLE_SUP_FACULTY. " WHERE EntryStat='1'";
$SupaerFacultyQry = fexecute($SuperFaculty);
while($SuperFacultyData = mysqli_fetch_assoc($SupaerFacultyQry)) {
    extract($SuperFacultyData);
   $ArrSuperFaculty[] = $SFacId;
}
$Faculty = "SELECT CfFacId FROM " .TABLE_FACULTY. " WHERE EntryStat='1'";
$FacultyQry = fexecute($Faculty);

while($FacultyData = mysqli_fetch_assoc($FacultyQry)) {
    extract($FacultyData);
   $ArrFaculty[] = $CfFacId;
}
// College Status
$ClgStat="SELECT CdId from " .TABLE_CODES. " where CdType='ClgStat' ORDER BY CdId";
$ClgStatQry = fexecute($ClgStat);
while($ClgStatData = mysqli_fetch_assoc($ClgStatQry)) {
    extract($ClgStatData);
   $ArrClgStat[] = $CdId;
}
// College Category
$ClgCategory="SELECT CdId from " .TABLE_CODES. " where CdType='ClgCate' ORDER BY CdId";
$ClgCategoryQry = fexecute($ClgCategory);
while($ClgCategoryData = mysqli_fetch_assoc($ClgCategoryQry)) {
    extract($ClgCategoryData);
   $ArrCollegeCate[] = $CdId;
} 
// College Type
$ClgType="SELECT CTypeId from " .TABLE_COL_TYPE. " where EntryStat='E' ORDER BY CTypeId";
$ClgTypeQry = fexecute($ClgType);
while($ClgTypeData = mysqli_fetch_assoc($ClgTypeQry)) {
    extract($ClgTypeData);
   $ArrCollegeType[] = $CTypeId;
}  
// College Minority
$ClgMinority="SELECT MinorityId FROM `MinorityMaster` WHERE MinorityStat='1' ORDER BY MinorityId";
$MinorityQry = fexecute($ClgMinority);
while($MinorityData = mysqli_fetch_assoc($MinorityQry)) {
    extract($MinorityData);
   $ArrClgMinority[] = $MinorityId;
} 
// state
$State = "SELECT StateId FROM " .TABLE_STATE. " WHERE StateStat='1' ORDER BY StateId";
$SQry = fexecute($State);
while($Statedata = mysqli_fetch_assoc($SQry)) {
    extract($Statedata);
    $ArrState[] = $StateId;
}
$ArrClgAffi = ['1','0'];
$ArrCfCgAffStat = ['CA','PA','NA','DU','OM','NV','ca','pa','na','du','om','nv'];


if ($_REQUEST['spcl_value']=='BtnSave')
{
    $FileName = $_FILES['MasterUpload']['name'];
    $TempFileName = $_FILES['MasterUpload']['tmp_name'];
    $FileType = $_FILES["MasterUpload"]["type"];

    if ($FileName != '')
    {
        $allowedFileType = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
      
        if(in_array($FileType,$allowedFileType))
        {
            $path = '../MasterUploads';
            if (!file_exists($path)){ mkdir($path, 0777, true); } 
            $targetPath = $path.'/'.$FileName;
            move_uploaded_file($TempFileName, $targetPath);
            $Insert=0;
            $TempDisable = 'False';
            $Reader = new SpreadsheetReader($targetPath);

            $Reader->ChangeSheet(0);
            // to skip first 2 row
            $counter = 1; 
            foreach ($Reader as $column)
            {
                if( $counter > 2 )
                { 
                    // echo COLLEGE_MASTER_MODE;
                    // CollegeMaster2.php
                    if(COLLEGE_MASTER_MODE=='TECHNICAL'){ include 'ClgUpload2.php'; }
                    // CollegeMaster1.php
                    elseif(COLLEGE_MASTER_MODE=='HELATH_SCIENCE'){ include 'ClgUpload1.php'; }
                }// counter condition end
                $counter = $counter + 1; 
            } //for each end
                
            // If wrong values in array 
                if (isset($DisplayMessage) && $DisplayMessage != '')
                {?>
                    <table class="table table-bordered" id="table">
                        <thead>
                        <tr>
                            <th style="text-align: center;">Record Id</th>
                            <th>College Code</th>
                            <th>College Name</th>
                            <th>Record Status</th>
                        </tr>
                        </thead>
                        <?
                            foreach ($ArrError as $key => $value)
                            { ?>
                                <tr>
                                    <?
                                    foreach ($value as $Newkey => $Newvalue)
                                        {
                                            if ($Newkey == 3) {$ChangeStyle = "style='color:red;'";}
                                            elseif ($Newkey == 0) {$ChangeStyle = "style='text-align:center;'";}
                                            else{$ChangeStyle='';}

                                            ?><td <?=$ChangeStyle;?>><?echo $Newvalue;?></td><?
                                        } ?>
                                </tr>
                        <?  }   ?>
                        
                    </table>
                    <script type="text/javascript">$('#DivResponse').val('');</script>
                    <?
                }
            // If wrong values in array 
                           
            /* error msg excel download */
                if($DisplayMessage == 'TemporaryHold')
                {
                   echo '<p style="color:blue;margin-top:10px;">Please Correct the values in document and upload...!</p>';?>

                    <script type="text/javascript">
                        $(document).ready(function(){
                            document.frm1.submit()
                        });
                    </script>
                    <form method="post" action="CollegeUploadTemplate.php" name="frm1" id="frm1">
                        
                    <?php 
                    if(COLLEGE_MASTER_MODE=='TECHNICAL')
					{
                    
                        $LastKey = key(array_slice($ArrCfFcId, -1, 1, true));
                        $Pipe = '|';

                        foreach ($ArrCfFcId as $key => $value)
                        {
                            if ($key == $LastKey) {
                                $FacultyIds .= $value;
                            }
                            else{
                                $FacultyIds .= $value.$Pipe;
                            }
                        }

                        ?>
                        <input type="hidden" name="ArrCfFcId" 
                        value="<?php echo $FacultyIds; ?>">
                        <?php 
                    
                        $LastKey = key(array_slice($ArrCfCgStat, -1, 1, true));
                        $Pipe = '|';

                        foreach ($ArrCfCgStat as $key => $value)
                        {
                            if ($key == $LastKey) {
                                $CollState .= $value;
                            }
                            else{
                                $CollState .= $value.$Pipe;
                            }
                        }

                        ?>
                        <input type="hidden" name="ArrCfCgStat" 
                        value="<?php echo $CollState; ?>">
                         <?php 
                    
                        $LastKey = key(array_slice($ArrCfCgCate, -1, 1, true));
                        $Pipe = '|';

                        foreach ($ArrCfCgCate as $key => $value)
                        {
                            if ($key == $LastKey) {
                                $CollCate .= $value;
                            }
                            else{
                                $CollCate .= $value.$Pipe;
                            }
                        }

                        ?>
                        <input type="hidden" name="ArrCfCgCate" 
                        value="<?php echo $CollCate; ?>">
                        <?php 
                    
                        $LastKey = key(array_slice($ArrCfCgType, -1, 1, true));
                        $Pipe = '|';

                        foreach ($ArrCfCgType as $key => $value)
                        {
                            if ($key == $LastKey) {
                                $CollType .= $value;
                            }
                            else{
                                $CollType .= $value.$Pipe;
                            }
                        }

                        ?>
                        <input type="hidden" name="ArrCfCgType" 
                        value="<?php echo $CollType; ?>">
                        <input type="hidden" name="ArrCfCgMin" 
                        value="<?php echo implode(',', $ArrCfCgMin); ?>">
                        <input type="hidden" name="ArrCfState" 
                        value="<?php echo implode(',', $ArrCfState); ?>">
                        <input type="hidden" name="ArrDivision" 
                        value="<?php echo implode(',', $ArrDivision); ?>">
                        <input type="hidden" name="ArrCfDsId" 
                        value="<?php echo implode(',', $ArrCfDsId); ?>">
                        <input type="hidden" name="ArrCfTnId" 
                        value="<?php echo implode(',', $ArrCfTnId); ?>">
                        <input type="hidden" name="ArrCfCgAffTo" 
                        value="<?php echo implode(',', $ArrCfCgAffTo); ?>">
                        <input type="hidden" name="ArrAffStat" 
                        value="<?php echo implode(',', $ArrAffStat); ?>">
                        <input type="hidden" name="ArrCgCode" 
                        value="<?php echo implode(',', $ArrCgCode); ?>">
                        <input type="hidden" name="ArrCgName" 
                        value="<?php echo implode(',', $ArrCgName); ?>">
                         <?php 
                    
                        $LastKey = key(array_slice($ArrCgAddress, -1, 1, true));
                        $Pipe = '|';

                        foreach ($ArrCgAddress as $key => $value)
                        {
                            if ($key == $LastKey) {
                                $ArrCollegeAddress .= $value;
                            }
                            else{
                                $ArrCollegeAddress .= $value.$Pipe;
                            }
                        }

                        ?>
                        <input type="hidden" name="ArrCgAddress" 
                        value="<?php echo $ArrCollegeAddress; ?>">
                        <input type="hidden" name="ArrCfCgPrinName" 
                        value="<?php echo implode(',', $ArrCfCgPrinName); ?>">
                        <input type="hidden" name="ArrCfCgPrinEmail" 
                        value="<?php echo implode(',', $ArrCfCgPrinEmail); ?>">
                        <input type="hidden" name="ArrCfCgPrinContact" 
                        value="<?php echo implode(',', $ArrCfCgPrinContact); ?>">
                        <input type="hidden" name="ArrCfCgWeb" 
                        value="<?php echo implode(',', $ArrCfCgWeb); ?>">
                    
               		<?php }
                    else
                    {
                    	?>

                    	
                        <input type="hidden" name="ArrSuperFac" 
                        value="<?php echo implode(',', $ArrSuperFac); ?>">
                        <input type="hidden" name="ArrFac" 
                        value="<?php echo implode(',', $ArrFac); ?>">
                        <input type="hidden" name="ArrCgCode" 
                        value="<?php echo implode(',', $ArrCgCode); ?>">
                        <input type="hidden" name="ArrCgName" 
                        value="<?php echo implode(',', $ArrCgName); ?>">
                        <input type="hidden" name="ArrCgAddress" 
                        value="<?php echo implode(',', $ArrCgAddress); ?>">
                        <input type="hidden" name="ArrCfState" 
                        value="<?php echo implode(',', $ArrCfState); ?>">
                        <input type="hidden" name="ArrDivision" 
                        value="<?php echo implode(',', $ArrDivision); ?>">
                        <input type="hidden" name="ArrCfDsId" 
                        value="<?php echo implode(',', $ArrCfDsId); ?>">
                        <input type="hidden" name="ArrCfTnId" 
                        value="<?php echo implode(',', $ArrCfTnId); ?>">
                        <input type="hidden" name="ArrCfCgPrinName" 
                        value="<?php echo $ArrCfCgPrinName; ?>">
                        <input type="hidden" name="ArrCfCgPrinEmail" 
                        value="<?php echo $ArrCfCgPrinEmail; ?>">
                        <input type="hidden" name="ArrCfCgPrinContact" 
                        value="<?php echo $ArrCfCgPrinContact; ?>">
                        <input type="hidden" name="ArrCfCgWeb" 
                        value="<?php echo $ArrCfCgWeb; ?>">
                        <input type="hidden" name="ArrCfCgType" 
                        value="<?php echo $ArrCfCgType; ?>">
                        <input type="hidden" name="ArrCfCgAffTo" 
                        value="<?php echo implode(',', $ArrCfCgAffTo); ?>">
                        <input type="hidden" name="ArrAffStat" 
                        value="<?php echo implode(',', $ArrAffStat); ?>">

                    	<?
                    }
                    ?>
                    </form>
                    <?
                }
            /* error msg excel download */
        }
        else
        { 
            ?><script type="text/javascript">$('#MasterUpload').val('');</script><?
            $message = "Invalid File Type, Please Upload Excel File...!";
            new_alert('fa fa-warning', 'Warning', $message, 'Red', 'close','','','','');
            exit();
        }
    }
    else
    {
        ?><script type="text/javascript">$('#MasterUpload').val('');</script><?
        new_alert('fa fa-warning', 'Warning', "Please Select File to Upload...!", 'Red', 'close','','','','');
        exit();
    }
}

?>
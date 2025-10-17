<?php
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
require_once("../shared/BarcodeFunctions.php");
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
if($_REQUEST['spcl_value']=='BtnSave')
{
    $upload_date = date('d-m-Y');
	$path="../DataUpload/".$upload_date;
    $name = $_FILES['stud_attend_csv']['name'];
    $ext = strtolower(end(explode('.', $name)));
    $type = $_FILES['stud_attend_csv']['type'];
    $tmpName = $_FILES['stud_attend_csv']['tmp_name'];

    $check_csv = ChkFileExt($tmpName,$ArrAllowedFile=array('text/plain','text/x-c'));
    if($check_csv != '1' OR $name == '')
    {
        new_alert('fa fa-warning', 'WARNING', 'Invalid File, Please Upload Only CSV File...!', 'Red', 'close','','','','');
        ?><script>$("#stud_attend_csv").val("");</script><?php
        exit();
    }

    if($ext==='csv')
    {
        $ArrDisplayMsg = array();
        $SnSrNo = "";
        $ExmSrNo = "";
        $CritLevel = "";
        $EsThPr = "";

        $row=1;
        $file_data = fopen($tmpName, 'r');
        $ChkThPr = '';
        while($column = fgetcsv($file_data))  
        { 
            if($row==10 && $column['6']=='Theory Attendance Criteria')
            {
                $ChkThPr = 'yes';
            }
            if($row>10)
            { 
                $PRN=$column['1'];
                $SeatNo=$column['3'];
                $UniKey = $column['4'];
                $UniKey1 = $column['5'];

                $ExpUniKey1 = explode('|',$UniKey1);
                // $DecPart1 = decode($ExpUniKey1[0]);
                $DeKey = decode($ExpUniKey1[0]);
                $DecPart2 = decode($ExpUniKey1[1]);
                
                $WrkFlwId = $DeKey[1];
                $EfFormNo = $DeKey[2];
                $ExmId = $DeKey[3];
                $EmId = $DecPart2[1];
                $SnNo = $DecPart2[2];
                $AfId = $DecPart2[3];

                //Get AfId from EfFormNo
                // $getAFid = "SELECT AfId,SnNo from ".TABLE_ADMFORMS." where FormNo='$EfFormNo'";
                // $QAfId=fexecute($getAFid);
                // $IsDataFound = fnum_rows($QAfId);
                // if($IsDataFound > 0)
                // {
                //     $FetchAfId = farray_fetch($QAfId);
                //     extract($FetchAfId);
                // }
                
                if($ChkThPr=='yes')
                {
                    $ThMinAtt = $column['6'];
                    $ThAtt = $column['7'];
                    $PrMinAtt = $column['8'];
                    $PrAtt = $column['9'];
                }
                else
                {
                    $MiAtt = $column['6'];
                    $Attendance=$column['7'];
                }
                
                $EsId = $UniKey; // $UniKey is subId
               
                $SubRegNo="SELECT * from CtStuWrkFlwElgMaster where WrkFlwId='$WrkFlwId' and SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EmId' and AfId='$AfId' and RgNo='$PRN' and Extra1 like '%|$EsId|%' and ElgStat = 1";
                $SubRegNoRes=fexecute($SubRegNo);
               	$FetchRes = farray_fetch($SubRegNoRes);
               	extract($FetchRes);
                
                if($SnSrNo == '')
                {
                    $SnSrNo=GetSnSrNo($SnNo);
                }
                if($ExmSrNo == '')
                {
                    $ExmSrNo=GetExmSrNo($ExmId);
                }
                if ($CritLevel == '')
                {
                    $CritLevel=get_val("select CritLevel from CtAttendMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EsId='$EsId' order by AtndId desc limit 1","CritLevel");
                    $EsThPr=GetThPrArray($CritLevel);
                }

    		    if($CritLevel == "3" or $CritLevel=="4" or $CritLevel=="7")
                {
                    if($EsThPr[0]=='TH')
                    {
                        if($PRN!='' && $ThAtt != '')
                        {
                            if($ThAtt < 100 && $ThAtt != 0)
                            {
                                if($ThAtt<$ThMinAtt){ $AtndFlag = 0; }else{ $AtndFlag = 1; }
                                $ThAttEntry = UploadAttendanceEntry($SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$EsId,$EsThPr[0],$CgId,$PRN,$AfId,$ThAtt,$AtndFlag,'E',$login_id,$TimeStamp); 
                                if($ThAttEntry)
                                {
                                    // echo "<p style=\"color:green;\"><b>Theory  Attendance of PRN no:</b> $PRN Uploaded Successfully!<p>";
                                    $ArrDisplayMsg['theory attendance']['success'][] = $PRN;
                                }
                                else
                                {
                                    // echo "<p style=\"color:red;\"><b>Theory  Attendance of PRN no:</b> $PRN Not Uploaded !<p>";
                                    $ArrDisplayMsg['theory attendance']['fail'][] = $PRN;
                                }
                            }
                            else
                            {
                                // echo "<p style=\"color:red;\"><b>Theory Attendance of PRN no:</b> $PRN is greater than 100% or less than 0!<p>";
                                $ArrDisplayMsg['theory attendance']['grater'][] = $PRN;
                            }
                        }
                        else
                        {
                            // echo "<p style=\"color:red;\"><b>Theory Attendance of PRN no:</b> $PRN is Empty!<p>";
                            $ArrDisplayMsg['theory attendance']['empty'][] = $PRN;
                        }
                    }
                    if($EsThPr[1]=='PR')
                    {
                        if($PRN!='' && $PrAtt != '')
                        {
                            if($PrAtt < 100 && $PrAtt != 0)
                            {
                                if($PrAtt<$PrMinAtt){ $AtndFlag = 0; }else{ $AtndFlag = 1; }
                                $PrAttEntry = UploadAttendanceEntry($SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$EsId,$EsThPr[1],$CgId,$PRN,$AfId,$PrAtt,$AtndFlag,'E',$login_id,$TimeStamp); 
                                if($PrAttEntry)
                                {
                                //   echo "<p style=\"color:green;\"><b>Practical  Attendance of PRN no:</b> $PRN Uploaded Successfully!<p>";
                                  $ArrDisplayMsg['practical attendance']['success'][] = $PRN;
                                }
                                else
                                {
                                    // echo "<p style=\"color:red;\"><b>Practical  Attendance of PRN no:</b> $PRN Not Uploaded !<p>";
                                    $ArrDisplayMsg['practical attendance']['fail'][] = $PRN;
                                }
                            }
                            else
                            {
                                // echo "<p style=\"color:red;\"><b>Practical Attendance of PRN no:</b> $PRN is greater than 100% or less than 0!<p>";
                                $ArrDisplayMsg['practical attendance']['grater'][] = $PRN;
                            }
                        }
                        else
                        {
                            // echo "<p style=\"color:red;\"><b>Theory Attendance of PRN no:</b> $PRN is Empty!<p>";
                            $ArrDisplayMsg['practical attendance']['empty'][] = $PRN;
                        }
                    }
                }
                elseif($CritLevel == "2" or $CritLevel=="5" or $CritLevel=="6")
                {
                    if($PRN!='' && $Attendance != '')
                    {
                        if($Attendance < 100 && $Attendance != 0)
                        {
                            if($Attendance<$MiAtt){ $AtndFlag = 0; }else{ $AtndFlag = 1; }
    		                   //Function To Insert Student Attendance...
		                  	$AttendanceEntry = UploadAttendanceEntry($SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$EsId,$EsThPr[0],$CgId,$PRN,$AfId,$Attendance,$AtndFlag,'E',$login_id,$TimeStamp);
                            if($AttendanceEntry)
                            {
                                // echo "<p style=\"color:green;\"><b>Attendance of PRN no:</b> $PRN Uploaded Successfully!<p>";
                                $ArrDisplayMsg['subject attendance']['success'][] = $PRN;
                            }
                            else
                            {
                                // echo "<p style=\"color:red;\"><b>Attendance of PRN no:</b> $PRN not Uploaded!<p>";
                                $ArrDisplayMsg['subject attendance']['fail'][] = $PRN;
                            } 
                        }
                        else
                        {
                            // echo "<p style=\"color:red;\"><b>Attendance of PRN no:</b> $PRN is greater than 100% or less than 0!<p>";
                            $ArrDisplayMsg['subject attendance']['grater'][] = $PRN;
                        }
                    }
                    else
                    {
                        // echo "<p style=\"color:red;\"><b>Attendance of PRN no:</b> $PRN is Empty!<p>";
                        $ArrDisplayMsg['subject attendance']['empty'][] = $PRN;
                    }
                }
            }
	        $row++;
        } // while end
        ?>
        <table class="table table-hover">
            <thead>
            <?php
            foreach ($ArrDisplayMsg as $KeyTblHeading => $ArrSucceFail) 
            {
                $ThColspan = count($ArrSucceFail);
                ?>
                <th colspan="<?php echo $ThColspan;?>" class="text-center"><?php echo ucwords($KeyTblHeading); ?></th>
                <?php
            }
            ?>
            </thead>
            <tbody>
                <?php
                foreach ($ArrDisplayMsg as $keyMsg => $ArrSucceFail) 
                {
                    foreach ($ArrSucceFail as $MsgIndex => $ArrStuPrn) 
                    {
                        if($MsgIndex == 'success')
                        { 
                            $MsgIndex = '<h6 class="text-success">Uploaded Successfully...!</h6>'; 
                        }
                        elseif($MsgIndex == 'empty')
                        { 
                            $MsgIndex = '<h6 class="text-warning">Please Enter Attendance Of...!</h6>'; 
                        }
                        elseif($MsgIndex == 'fail')
                        { 
                            $MsgIndex = '<h6 class="text-danger">Upload Failed...!</h6>'; 
                        }
                        elseif($MsgIndex == 'grater')
                        { 
                            $MsgIndex = '<h6 class="text-info">Attendance Is Greater Than 100% OR less Than 0...!</h6>'; 
                        }
                        ?>
                        <td>
                            <?php 
                            echo $MsgIndex;
                            print_r(implode('<br>',$ArrStuPrn)); 
                            ?>
                        </td>
                        <?php
                    }
                }
                ?>
            </tbody>
        </table>
        <?php
	}
    elseif($ext!='csv')
	{
	    new_alert('fa fa-warning', 'Warning', "Please Upload CSV File Only...!", 'Red', 'close','','','','');
	    exit();
	}
    fclose($file_data);
    $TargetPath = $path."/".$name; 
    if (!file_exists($path)){ mkdir($path, 0777, true); } 
    move_uploaded_file($_FILES['stud_attend_csv']['tmp_name'],$TargetPath);
    ?><script>$("#stud_attend_csv").val("");</script><?php
    exit();
}
?>
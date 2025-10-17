<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$spclVal = $_REQUEST['spcl_value'];
if($spclVal=='ViewBarcode')
{
    $ValidArray=["Barcode"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Enter Barcode/Top Barcode/Answersheet Sr.No./Batch No. ...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }
    if (!isset($_POST['dataof'])){ new_alert('fa fa-check', 'WARNING', 'Please Select Search In..!', 'Red', 'close','','',''); exit();}
            
    // Trim first digit/letter
    $ExaminerBarcode = trim(substr($Barcode,1));

    if ($dataof == 'BufferData')
    {
        $IsBuffer = get_val("SELECT AnsUsed FROM AnsBufferMaster WHERE AnsExmBarcode='$ExaminerBarcode' OR AnsBatchNo='$Barcode' OR AnsUniqBarcode='$Barcode' OR AnsSerialNo='$Barcode' LIMIT 1","AnsUsed");
        // if buffer is used it is availabe in PrintMaster table 1=available,0=not available
        if ($IsBuffer == 1)
        {
            $table= 'AnsExmPrintMaster';
            $condi = " WHERE ( AnsExmBarcode='$ExaminerBarcode' OR AnsBNo='$Barcode' OR AnsUniqBarcode='$Barcode' OR AnsSrNo='$Barcode' ) AND AnsStat='1' AND EntryStat='1' LIMIT 1";
        }
        else
        {
            $table= 'AnsBufferMaster';
            $condi = " WHERE ( AnsExmBarcode='$ExaminerBarcode' OR AnsBatchNo='$Barcode' OR AnsUniqBarcode='$Barcode' OR AnsSerialNo='$Barcode' ) AND AnsStat='1' LIMIT 1";

        }
    }
    elseif($dataof == 'AnsData')
    {
        $table= 'AnsExmPrintMaster';
        $condi = " WHERE ( AnsExmBarcode='$ExaminerBarcode' OR AnsBNo='$Barcode' OR AnsUniqBarcode='$Barcode' OR AnsSrNo='$Barcode' ) AND AnsStat='1' AND EntryStat='1'LIMIT 1";
    }
    
    $SqlAnsheetDetail = "SELECT * FROM $table $condi";
    $ResAnsheetDetail = fexecute($SqlAnsheetDetail);
    $NumRow = fnum_rows($ResAnsheetDetail);
    // If barcode not found
    if ($NumRow == 0)
    {
    	new_alert('fa fa-check', 'WARNING', 'Answersheet Barcode / BNo. Not Found...!', 'Red', 'close','','','','Barcode');
		    exit();
    }
    $RowAnsheetDetail = farray_fetch($ResAnsheetDetail);
    extract($RowAnsheetDetail);
    $CapCenter = GetMasterName('Colleges',$CapCentId);
    $College = GetMasterName('Colleges',$CollegeId);
    $Exam = GetMasterName('Exams',$EmId);
    $Subject = GetMasterName('ExamSub',$EsId);
    $SingleChildEsNm=GetMasterName('ExamSub',$EsId)."|".implode("|",GetHeaderName($ChildEsId,'','1'));

    // variables of Buffer table
    if ($dataof == 'BufferData' &&  $IsBuffer == 0)
    { 
        $AnsBNo = $AnsBatchNo;
        $AnsSrNo=$AnsSerialNo;  
    }
    ?>
    <table class="table table-bordered table-responsive">
        <?php if ($IsBuffer==0 && $dataof == 'BufferData') {?>
            <tr>
                <td><b>Answersheet Examiner Barcode : </b><?php echo $AnsExmBarcode;?></td>
                <td><b>Answersheet Unique Barcode : </b><?php echo $AnsUniqBarcode;?></td>
            </tr>
            <tr>
                <td><b>Answersheet Batch No.: </b><?php echo $AnsBNo;?></td>
                <td><b>Answersheet Sr. No.: </b><?php echo $AnsSrNo;?></td>
            </tr>
        <?php }else{ ?>
    	<tr>
    		<td><b>College Name: </b><?php echo $College;?></td>
    		<td><b>Center Name: </b><?php echo $CapCenter;?></td>
    		<td><b>Exam: </b><?php echo $Exam;?></td>
    	</tr>
    	<tr>
    		<td><b>Subject: </b><?php echo $Subject;?></td>
    		<td><b>Subject Detail: </b><?php echo $SingleChildEsNm;?></td>
    		<td><b>PR No.: </b><?php echo $EfRgId;?></td>
    	</tr>
    	<tr>
    		<td><b>Roll No.: </b><?php echo $EfRollNo;?></td>
    		<td><b>Answersheet Sr. No.: </b><?php echo $AnsSrNo;?></td>
    		<td><b>Answersheet Examiner Barcode : </b><?php echo $AnsExmBarcode;?></td>
    	</tr>
    	<tr>
    		<td><b>Answersheet Unique Barcode : </b><?php echo $AnsUniqBarcode;?></td>
    		<td><b>Answersheet Batch No.: </b><?php echo $AnsBNo;?></td>
    		<td><b>Answersheet Bundle No.: </b><?php echo $AnsBundleNo;?></td>
    	</tr>
        <?php } ?>
    </table>
    <?
}
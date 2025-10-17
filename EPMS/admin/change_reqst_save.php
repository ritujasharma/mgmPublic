<?
$ShowHeader='0';
$ShowFooter='0';
require_once("../shared/shared_files.php");
$TeacherId=$_SESSION['TeacherId'];
$TId=$_SESSION['TId'];
extract($_POST);
if($SelField=='')
{
    echo "<font color='red'>Error: Please Select Field Which You Want To Change</font>"; exit();
}
if($SelField=='1')
{
    if($TextAdhaar==''){ 	echo "<font color='red'>Error: Please Enter New Adhaar Number</font>"; exit(); 					}
    else{   $ChanheValue=$TextAdhaar; }
}

if($SelField=='2')
{
    if($TextPin==''){ 	echo "<font color='red'>Error: Please Enter New Pin Code</font>"; exit(); 					}
    else{   $ChanheValue=$TextPin; }
}
if($SelField=='3')
{
    if($sel_college==''){ 	echo "<font color='red'>Error: Please Select Current Working College</font>"; exit(); 					}
    else{   $ChanheValue=$sel_college; }
}
if($SelField=='4')
{
    if($FullName==''){ 	echo "<font color='red'>Error: Please Enter Full Name</font>"; exit(); 					}
    else{   $ChanheValue=$FullName; }
}
if($SelField=='5')
{
    if($tdob==''){ 	echo "<font color='red'>Error: Please Enter Date of Birth</font>"; exit(); 					}
    else{   $ChanheValue=$tdob; }
}
if($SelField=='6')
{
    if($sel_gender==''){ 	echo "<font color='red'>Error: Please Select Gender</font>"; exit(); 					}
    else{   $ChanheValue=$sel_gender; }
}
if($SelField=='7')
{
    if($tmobile==''){ 	echo "<font color='red'>Error: Please Enter New Mobile Number</font>"; exit(); 					}
    else{   $ChanheValue=$tmobile; }
}
if($SelField=='8')
{
    if($temail==''){ 	echo "<font color='red'>Error: Please Enter Email Id</font>"; exit(); 					}
    else{   $ChanheValue=$temail; }
}
if($SelField=='9')
{
    if($sel_curr_desig==''){ 	echo "<font color='red'>Error: Please Select UG Designation</font>"; exit(); 					}
    else{   $ChanheValue=$sel_curr_desig; }
}
if($SelField=='10')
{
    if($sel_curr_desigpg==''){ 	echo "<font color='red'>Error: Please Select PG Designation</font>"; exit(); 					}
    else{   $ChanheValue=$sel_curr_desigpg; }
}
if($SelField=='11')
{
    if($sel_dept==''){ 	echo "<font color='red'>Error: Please Select Current Department</font>"; exit(); 					}
    else{   $ChanheValue=$sel_dept; }
}
if($SelField=='12')
{
    if($curr_post==''){ 	echo "<font color='red'>Error: Please Select Current Post</font>"; exit(); 					}
    else{   $ChanheValue=$curr_post; }
}
if($SelField=='13')
{
    if($sel_appr_type==''){ 	echo "<font color='red'>Error: Please Select Approval Status</font>"; exit(); 					}
    else{   $ChanheValue=$sel_appr_type; }
}
if($SelField=='14')
{
    if($temp_appr_date==''){ 	echo "<font color='red'>Error: Please Enter Temperory Approval Date</font>"; exit(); 					}
    else{   $ChanheValue=$temp_appr_date; }
}
if($SelField=='15')
{
    if($TextPan==''){ 	echo "<font color='red'>Error: Please Enter Pan Number</font>"; exit(); 					}
    else{   $ChanheValue=$TextPan; }
}
if($ChanheValue!='')
{
    date_default_timezone_set('Asia/Kolkata');
    $end_time=date('Y-m-d h:i:sa');
    
    $sql_CtChngReqstField="select * from CtChngReqstField where Id='$SelField' limit 1";
    $res_CtChngReqstField=fexecute($sql_CtChngReqstField);
    $data2=farray_fetch($res_CtChngReqstField);
    $SaveTblName=$data2['SaveTblName'];
    $SaveTblColumn=$data2['SaveTblColumn'];
    $TeacherId=get_val("select TeacherId from TeacherProfile where TId='$TId' limit 1","TeacherId");
    $PrevVal=get_val("select $SaveTblColumn from $SaveTblName where TeacherId='$TeacherId' limit 1","$SaveTblColumn");

    $sql_insert="insert into TeacherChange (`ReqstNo`, `ReqstFor`, `ReqstChange`, `ReqstTime`, `ReqstBy`, `ReqstStat`, `ReqstRmk`, `OldValue`) 
    values ('','$SelField','$ChanheValue','$end_time','$TId','P',NULL,'$PrevVal')";
    $res_insert=fexecute($sql_insert);

    $sql_CtChngReqstField="select FileReq, DocId from CtChngReqstField where Id='$SelField' limit 1";
	$res_CtChngReqstField=fexecute($sql_CtChngReqstField);
	$data_CtChngReqstField=farray_fetch($res_CtChngReqstField);
	$FileReq=$data_CtChngReqstField['FileReq'];
	if($FileReq=="Y")
	{
		$DocId=$data_CtChngReqstField['DocId'];
        $Arr_DocId=explode(",",$DocId);
    }

	$path="../TeacherDoc";
	if(!file_exists($path))
	{
		mkdir($path,0777);
    }
    
    foreach($Arr_DocId as $DKey => $DVal)
    {
        $document=$_FILES[$DVal]['name'];
        if($document!="")
        {
            $ext=pathinfo($document, PATHINFO_EXTENSION);
            if($ext!='')
            {
                $ReqstNo=get_val("select ReqstNo from TeacherChange where ReqstFor='$SelField' and ReqstChange='$ChanheValue' and ReqstBy='$TId' limit 1","ReqstNo");
                $FileName=$ReqstNo."_".$SelField."_".$DVal."_".$TId.".".$ext;
            }
            else
            {
                $FileName='';
            }
            $FileName_Final="../TeacherDoc/".$FileName;
            move_uploaded_file($_FILES[$DVal]['tmp_name'], $FileName_Final);
            $DocFilePath=$FileName;
            $IssuedBy=$_REQUEST["Iby_".$DVal];
            $IssuedDt=$_REQUEST["Idt_".$DVal];
            $ins_CtChngReqstDoc="insert into CtChngReqstDoc (`TId`,`ReqstNo`,`DocId`,`FileName`,`IssuedBy`,`IssuedDate`) values ('$TId','$ReqstNo','$DVal','$DocFilePath','$IssuedBy','$IssuedDt')";
            $res_CtChngReqstDoc=fexecute($ins_CtChngReqstDoc);
        }
    }
	
    if($res_insert)
    {
        ?>
            <script>
                $(document).ready(function(){
                    $('#change_cred').find('input[type="text"]').val('');
                    $('#change_cred').find('input[type="date"]').val('');
                    $('#change_cred').find('input[type="number"]').val('');
                    $('#change_cred').find('input[type="file"]').val('');
                    $('#change_cred').find('select').val('');
                });
            </script>
        <?
        echo "<font color='green'>Success: Request For Change Sent Successfully...!</font>"; exit();
    }
    else
    {
        echo "<font color='red'>Error: Request For Change Failed, Please Try Again...!</font>"; exit();
    }
}
?>
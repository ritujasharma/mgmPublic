
<?

    session_start();
    // for including pagination file
    $ShowPagination=1;
    require_once("../shared/shared_files.php");
	// echo $CurrentTime;
	if(SESSION_CALENDAR=="True")
	{
		DataEntryStat($ExmId, $EmId, "8", $CurrentDate, $ExtraParam, "0", "Attendance Entry Date Is Closed...!");
	}
	// sel_session ExmId from form 
    $SnSrNo=GetSnSrNo($sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);

// Pagination

    $StudentData="SELECT concat(Name, ' ', Father, ' ', CfLastName) AS Name, RgNo AS PRN, FormNo AS AfId FROM ". TABLE_ICRREGN ." WHERE CfSnSrNo='$SnSrNo' AND CfFcId='$sel_faculty' AND CfCoId='$sel_course' AND CgId='$sel_college' AND EmId='$EmId'";

    $perPage = new PerPage("5");
    $paginationlink = "StuRegularAttendTbl.php?page=";
    $formid='#StudRegAttend';
    $responseid='#StudentAttendList';
    $loaderclass='.body_overlay';

    $page = 1;
    if(!empty($_REQUEST["page"])) {
        $page = $_REQUEST["page"];
    }
    $start = ($page-1)*$perPage->perpage;
    if($start < 0) { $start = 0; }
    $Query =  $StudentData . " limit " . $start . "," . $perPage->perpage; 
    if(empty($rowcount)) {
        $Result  = mysqli_query($conn,$StudentData);
        $rowcount=mysqli_num_rows($Result);
    }
    
    ?><script>
        $("#rowcount").val('<? echo $rowcount; ?>');
    </script><?
    $perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);
    
// Pagination
?>



<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center">Sr No.</th>
            <th>PRN No.</th>
            <th>Student Name</th>
    
            <th style="text-align:center">
                Student Regular Attendance &nbsp;
                <input type="button" style="width:100px;" id="toggle2" value="Select All" class="btn btn-primary btn-xs" onClick="SubAttendDoThis()" />
            </th>
        </tr>
    </thead>
    <tbody>
        <?
            if($_SESSION['CgId']==""){
                $CgId=$sel_college;
            }

            
			//$StudentData="SELECT concat(Name, ' ', Father, ' ', CfLastName) AS Name, RgNo AS PRN, FormNo AS AfId FROM ". TABLE_ICRREGN ." WHERE CfSnSrNo='$SnSrNo' AND CfFcId='$sel_faculty' AND CfCoId='$sel_course' AND CgId='$sel_college' AND EmId='$EmId'";
           

            $resSD=fexecute($Query);
            $count=0;
            while($data=farray_fetch($resSD))
            {  extract($data); 

             $showSelected = get_val("SELECT SnNo,ExmId,EsId,CgId,EmId,Att_Date,AtndMark from sturegattend WHERE SnNo='$sel_session' AND ExmId='$ExmId' AND RgNo='$PRN' AND EsId='$sel_subject' AND CgId='$sel_college' AND EmId='$EmId' AND Att_Date='$date'","AtndMark");

            // To show checked checkbox for attendance is entered before
                if ($showSelected == 1) {
                    $Chked = 'checked';
                }else{
                    $Chked ='';
                }

                ++$count;
            ?>


                <tr>
                    <td style="text-align:center"><?echo $start+$count;?></td>
                    <td><?echo $PRN;?></td>
                    <td><?echo $Name;?></td>
          
                        <td style="text-align:center">
                            <!-- differentiate values using form id -->
                            <input class="AllSubT" type="checkbox" 
                            name="AtndMark_<?=$AfId;?>" id="AtndMark_<?=$AfId;?>" value="1" <?=$Chked;?>/> 
                            <!-- Admission form ID -->
                            <input type="hidden" name="HidAfId[]" id="HidAfId[]" 
                            value="<? echo $AfId;?>">
                            <!-- student Rg no -->
                            <input type="hidden" name="HidRgNo[]" id="HidRgNo[]" 
                            value="<? echo $PRN;?>">
                        </td>
                 
                </tr>
        <? 
            }
            
     
            if($count==0)
            {
        ?>
                <tr>
                    <td style="text-align:center;color:red" colspan="4">No Records Found...!</td>
                </tr>
                <script>//$("#btn_print").prop("disabled",true);
            			//$("#btn_xl").prop("disabled",true);
            			$("#btn_save").prop("disabled",true);
            	</script>
        <?
            }
            else
            {
        ?>
                <script>
                // $("#btn_print").prop("disabled",false);
                // $("#btn_xl").prop("disabled",false);
                $("#btn_save").prop("disabled",false);
            </script>
        <?
            }
        ?>
    </tbody>
</table>
<input type='hidden' name='page_href' id='page_href' value='<? echo $page; ?>'>
<?
if(!empty($perpageresult))
{
    ?> 
    <font style='color:red;font-weight:bold;float:right'>Note: Please Click On Save Button To Save Marks Before Moving To Next Page.</font>
    <br>
    <br>
    <div id="pagination"><? echo $perpageresult; ?></div> <?
}
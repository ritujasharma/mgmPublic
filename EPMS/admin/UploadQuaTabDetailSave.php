<?
session_start();
$upload = '1';
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
$upload_date = date('d_m_y');
require_once("../shared/shared_files.php");
require_once("../shared/BarcodeFunctions.php");
require_once("../shared/excel_common.php");

// To send this array while downloading template
$data[] = $sel_session;
$data[] = $sel_faculty;
$data[] = $sel_course;
$data[] = $sel_branch;
$data[] = $EmId;

$SnSrNo=get_val("select SnSrNo from Sessions where SnNo='$sel_session' limit 1","SnSrNo");
$EmSrNo=get_val("select EmSrNo from Exams where EmId='$EmId' limit 1","EmSrNo");


if($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#TemplateBtn").attr("disabled",true);</script><?
    
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course","sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#TemplateBtn").attr('disabled',true);</script><?
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("UploadQuaTabDetailSave.php","#UploadQualiData","#TdBranch","",".body_overlay","Course")');
}
elseif($_REQUEST['spcl_value']=='Course')
{
    $ArrBlank=["sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#TemplateBtn").attr('disabled', true);</script><?
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("UploadQuaTabDetailSave.php","#UploadQualiData","#DivExam","",".body_overlay","Branch")');
}
elseif($_REQUEST['spcl_value']=='Branch')
{
	$ArrBlank=["EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$("#TemplateBtn").attr('disabled', true);</script><?
  	select_exam("1","","","form-control input-sm",$disabled," and EmId in (select EmId from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1')",'ajax_combo3("UploadQuaTabDetailSave.php","#UploadQualiData","#SaveMsg","",".body_overlay","Exam");',$label,"","1");
}
elseif($_REQUEST['spcl_value']=='Exam')
{
   ?>
   <script>
   		$("#TemplateBtn").attr('disabled',false);
    	$("#TemplateBtn").attr("href", "QualiConfigTemplate.php?data=<?=implode(',',$data);?>");
   </script>
   <?
}
elseif($_REQUEST['spcl_value']=='BtnSave')
{

	$Error=0;
    $Insert=0;
    $Duplicate=0;
    $IncompleteData=0;
 	if ($_FILES['Qualification_csv']['name'] != '')
    {

    	$path="../DataUpload/".$upload_date;
        $target_path = $path."/".$_FILES['Qualification_csv']['name']; 

    	$ext = strtolower(end(explode('.', $_FILES['Qualification_csv']['name'])));
	    $type = $_FILES['Qualification_csv']['type'];
	    $tmpName = $_FILES['Qualification_csv']['tmp_name'];

        if($ext==='xls' || $ext==='xlsx')
        {
        	if (!file_exists($path)){ mkdir($path, 0777, true); } 
		  	move_uploaded_file($tmpName,$target_path);

            $Reader = new SpreadsheetReader($target_path);
            $Reader->ChangeSheet(0);
            // to skip first 2 row
            $counter = 1; 
            foreach ($Reader as $column)
            {
                if( $counter > 2 )
            	{  

			  		++$RowCounter;
			    	echo $StuRgNo = $column[0];
			    	$StuQualLvl = $column[1];
			      	$StuQualName = $column[2];
			      	$StuQualSubjName = $column[3];
			      	$StuQualUni = $column[4];
			      	$StuQualClg = $column[5];
			      	$StuQualPassYr = $column[6];
			      	$StuQualRgNo = $column[7];
			      	$StuQualSeatNo = $column[8];
			      	$StuQualMarksObt = $column[9];
			      	$StuQualMarksTot = $column[10];
			      	$StuQualGrade = $column[11];
			      	$StuQualCgpi = $column[12];
			      	$StuQualClass = $column[13];
			      	$StuQualPlace = $column[14];

			      	$DntInsert="False";
			      		// echo sizeof($column); // Returns Total Column count

					if(sizeof($column)!='15')
					{
						$ErrorType[]="Invalid_Row_Count";
						$ErrorIdss[]=$RowCounter;
						$ErrorRgNo[]=$StuRgNo;
						$DntInsert="True";
					}
					if($StuRgNo=="" and $DntInsert!="True")
					{
						$ErrorType[]="Empty_RG.No/PRN";
						$ErrorIdss[]=$RowCounter;
						$DntInsert="True";
					}

					if($StuQualLvl=="" and $DntInsert!="True")
					{
						$ErrorType[]="Empty_Course_Level";
						$ErrorIdss[]=$RowCounter;
						$ErrorRgNo[]=$StuRgNo;
						$DntInsert="True";
					}
					else{
						//To cehck whether data available in the reusable array
						if (!in_array($StuQualLvl, $LevelId_arr) and 
							$DntInsert!='True')
						{
							
							$CoLvl = "select LevelDesc,LevelId from ". TABLE_COURSE_LEVEL ." WHERE LevelId='$StuQualLvl'";
							
							$QryCoLvl=fexecute($CoLvl);
							$NumCoLvl = fnum_rows($QryCoLvl);
							if ($NumCoLvl == 0 || $NumCoLvl < 1)
							{
								$ErrorType[]="Invalid_Course_Level_Code";
								$ErrorIdss[]=$RowCounter;
								$ErrorRgNo[]=$StuRgNo;
								$DntInsert="True";
							}
							else
							{
								$GetCoLvl=farray_fetch($QryCoLvl);
								extract($GetCoLvl);
								$LevelId_arr[]=$LevelId;
								$ArrLvlDesc[]=$LevelDesc;
							}
							
						}
						$IndexCoLvl=array_search($StuQualLvl,$LevelId_arr);
						$StuQualLvl=$LevelId_arr[$IndexCoLvl];
					}

					if($StuQualName=="" and $DntInsert!="True")
					{
						$ErrorType[]="Empty_Course_Name";
						$ErrorIdss[]=$RowCounter;
						$ErrorRgNo[]=$StuRgNo;
						$DntInsert="True";
					}
					else
					{
						//To cehck whether data available in the reusable array
						if (!in_array($StuQualName, $ElgCoId_arr) and 
							$DntInsert!='True')
						{
							
						    $EliCorse = "SELECT ElgCoId,ElgCoName FROM CoursesElg WHERE ElgCoStat='1' AND ElgCoId='$StuQualName'";
						    $CQry = fexecute($EliCorse);

							$NumCName = fnum_rows($CQry);
							if ($NumCName == 0 || $NumCName < 1)
							{
								$ErrorType[]="Invalid_Course_Name_Code";
								$ErrorIdss[]=$RowCounter;
								$ErrorRgNo[]=$StuRgNo;
								$DntInsert="True";
							}
							else
							{
								$GetCoName=farray_fetch($CQry);
								extract($GetCoName);
								$ElgCoId_arr[]=$ElgCoId;
								$ArrStuQualName[]=$ElgCoName;
							}
							
						}
						$IndexQuaName=array_search($StuQualName,$ElgCoId_arr);
						$StuQualName=$LevelId_arr[$IndexQuaName];

						
					}

					if($DntInsert!="True")
					{
						$StuUniqId = get_val("SELECT StuUniqId FROM `TabStuPersonal` WHERE StuRgNo='$StuRgNo' AND StuStat='1'","StuUniqId");
						$StuId = get_val("SELECT StuId FROM `TabStuPersonal` WHERE StuRgNo='$StuRgNo' AND StuUniqId='$StuUniqId' AND StuStat='1'","StuId");

			      		$SqlQuali = "INSERT INTO `TabStuQualification`(`StuQualId`, `StuUniqId`, `StuId`, `StuRgNo`, `StuQualLvl`, `StuQualStr`, `StuQualClg`, `StuQualUni`, `StuQualName`, `StuQualPassYr`, `StuQualRgNo`, `StuQualSeatNo`, `StuQualMarksObt`, `StuQualMarksTot`, `StuQualPercent`, `StuQualCgpi`, `StuQualClass`, `StuQualSubjName`, `StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`, `StuQualGrade`, `StuQualPlace`, `StuQualDoc`) VALUES ('','$StuUniqId','$StuId','$StuRgNo','$StuQualLvl','$StuQualStr','$StuQualClg','$StuQualUni','$StuQualName','$StuQualPassYr','$StuQualRgNo','$StuQualSeatNo','$StuQualMarksObt','$StuQualMarksTot','$StuQualPercent','$StuQualCgpi','$StuQualClass','$StuQualSubjName','1','$EntryRemark','E','$login_id','$CurrentTime','$StuQualGrade','$StuQualPlace','$StuQualDoc')";
			      		$ResQuali=fexecute($SqlQuali);

			      		$Insert++;
					} // if DntInsert end  
				}
			  	$counter = $counter + 1; 
			}
		}
		else
        { 
            $message = "Invalid File Type, Please Upload Excel File...!";
            new_alert('fa fa-warning', 'Warning', $message, 'Red', 'close','','','','');
            ?>
            <script type="text/javascript">$('#Qualification_csv').val('');</script><?
             exit();
        }
	}
	else
	{
  		?>
  		<script type="text/javascript">$('#Qualification_csv').val('');</script><?
  	    new_alert('fa fa-warning', 'Warning', "Please Upload File...!", 'Red', 'close','','','','');
  	    exit();
  	}

}


?>
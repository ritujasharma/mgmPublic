<?
require_once("../shared/shared_files.php");
require_once("../shared/pagination.class.php");
extract($_POST);
$role_id=$_SESSION['UsrRoleId'];

?>
<script>
function UploadTcLc(Id){
   $.ajax({
	    url: "THRemApproveSave.php?spcl_value=SaveTHRemApprove&Id="+Id,
        type: "POST",
        data:  new FormData(THRemApprove),
        contentType: false,
        processData:false,
        beforeSend: function() {
			$(".body_overlay").show();
		},
		success: function(response) {
			$("#DivResponse").html(response);
			$(".body_overlay").hide();
		}	        
    });
}
</script>
<div class="row" id="abc">
    <?//$role_id=$_SESSION['UsrRoleId'];?>
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>PR No.</th>
                    <? if($role_id=='R2'){?>
                    <th>Students Name</th>
                    <th>Evaluator Name</th>
                    <?}?>
                    <th>Topics</th>
                    <th>Course</th>
                    <th>Branch</th>
                    <th>Documents Name</th>
                    <th>Remarks(By Evaluator)</th>
                    <? if($role_id=='TH1'){?>
                    <th>Response(By Authors)</th>
                    <?}?>
                    <th style="text-align: center;">Status</th>
                    <th style="text-align: center;">Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            //$TeacherId=get_val("select TeacherId from ".TABLE_TPROFILE." where  LoginId='$login_id' ","TeacherId");
			?><script>$(".abc").show();</script><?
           
            // if($role_id=='R2' and $remstat!=''){$condi=" SELECT * FROM ".TABLE_THESIS_RESULTS." WHERE WorkFlowId ='$remstat'";}
			// elseif($role_id=='TH1'){$condi="SELECT * FROM ".TABLE_THESIS_RESULTS." WHERE ThesisId IN (Select StuId from ".TABLE_THESIS." where StuId=ThesisId and TeacherId='$TeacherId') and WorkFlowId IN ('1')";}
            
            $perPage = new PerPage("3");
            $paginationlink = "THRemApproveTbl.php?page=";
            $formid='#THRemApprove';
            $responseid='#StudentList';
            $loaderclass='.body_overlay';
            $page = 1;
            if(!empty($_REQUEST["page"])) {
                $page = $_REQUEST["page"];
              
            }
            
            $start = ($page-1)*$perPage->perpage;
            if($start < 0) { $start = 0; }
            
            if($role_id=='R2' and $remstat!='')
            {
                $condi=" SELECT * FROM ".TABLE_THESIS_RESULTS." WHERE WorkFlowId ='$remstat'";
            }
			elseif($role_id=='TH1')
            {
                $TeacherId=get_val("select TeacherId from ".TABLE_TPROFILE." where  LoginId='$login_id' ","TeacherId");
                $condi="SELECT * FROM ".TABLE_THESIS_RESULTS." WHERE ThesisId IN (Select StuId from ".TABLE_THESIS." where StuId=ThesisId and TeacherId='$TeacherId') and WorkFlowId IN ('1')";
            }
            $query=$condi;
            
            $Query =  $query . " limit " . $start . "," . $perPage->perpage;
            $Result=fexecute($Query); 
            if(empty($rowcount)) {
                $Result1  = mysqli_query($conn,$query);
                $rowcount=mysqli_num_rows($Result1);
            }
            
            ?><script>
                $("#rowcount").val('<? echo $rowcount; ?>');
            </script><?
            $perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);
            
		
            while($DataTH=farray_fetch($Result))
            {
                extract($DataTH);
                $full_name=get_val("select Name from ".TABLE_ICRREGN." where RgNo='$RgNo'","Name");
                $CfCoId=get_val("select CfCoId from ".TABLE_ICRREGN." where RgNo='$RgNo'","CfCoId");
               $EvalName=get_val("select concat(FullName,' ',	MiddleName,' ',LastName) as name  from ".TABLE_TPROFILE." where TeacherId='$TeacherId'","name");
                $DocName=get_val("select DocName from ".TABLE_DOCUMENT." where DocId='$DocId' limit 1","DocName");
				
                $CoName=GetMasterName(Courses,$CfCoId);
                $CfBrId=GetMasterId(branch,$EmId);
                $BrName=GetMasterName(branch,$CfBrId);
                $Topic=get_val("select Topic from ".TABLE_THESIS." where RgNo='$RgNo' limit 1","Topic");
            ?>
                <tr>
                    <td><? echo ++$count; ?></td>
                    <td><? echo $RgNo; ?></td>
                    <? if($role_id=='R2'){?>
                    <td><? echo $full_name; ?></td>
                    <td><? echo $EvalName; ?></td>
                    <?}?>
                    <td><? echo $Topic;?></td>
                    <td><? echo $CoName;?></td>
                    <td><? echo $BrName;?></td>
                    <td><? echo $DocName;?></td>
                    <td class="text-left" width="10%">
                        <a href="#"class="open-AddBookDialog  view_data" id="<?php echo $Id; ?>" >View</a>
                    </td>
                    <? if($role_id=='TH1'){?>
                    <td class="text-left" valign="top">
                        <?if($Stu_Comments==''){echo "---";}else{ echo $Stu_Comments;}?>
                    </td>
                    <?}?>
                    <td style="text-align: center;">
                        <?
                        $app_stat=get_val("select distinct(App_Stat) from  ".TABLE_THESIS_RESULTS." where ThesisId='$Id' and TeacherId='$sel_teachers' limit 1","App_Stat");
									
                        if($app_stat=="Y")
                        {
                            //$disabled="disabled";
                        }
                        elseif($app_stat=="")
                        {
                            $disabled="";
                        }
                        $SqlStatus="select code,name  from ".TABLE_NAMESPACE." where type='status' ";
                            sel_property("chk_approve_".$Id,$SqlStatus,"code","name",$Assign_Stat,'0','0',"combo","form-control input-sm",$disabled);
                        ?>
                    </td> 
                    <td class="text-left" valign="top">
                        <!-- <input style="width:100%;background-color:grey !important;color:white !important" type="button" name="BtnSave" id="BtnSave" value="Submit" class="btn  btn-sm" <?echo $disabled?> onclick='ajax_combo3("THRemApproveSave.php","#THRemApprove","#StuStatus","",".body_overlay","SaveTHRemApprove'","<?echo $Id;?>");'  />  -->
                        <input style="width:100%;background-color:grey !important;color:white !important" type="button" name="BtnSave" id="BtnSave" value="Submit" class="btn  btn-sm" <?echo $disabled?> onclick='return UploadTcLc("<?echo $Id;?>");'  /> 
					</td>
                </tr>
            <?
            }
            ?>
            	<?if($count==0)
				{?>
					<tr>
						<td style="text-align:center;color:red; vertical-align:middle;" colspan="11">No Records Found...!</td>
				   </tr>
				<?}?>
            </tbody>
        </table>
        <?
if(!empty($perpageresult))
{
    ?> 
    <br>
    <div id="pagination"><? echo $perpageresult; ?></div> <?
}
?> 
    </div>
    <input type='hidden' name='page_href' id='page_href' value='<? echo $page; ?>'>

    <div id="dataModal" class="modal fade container"  style="margin-left: -16%!important;">  
        <div class="modal-dialog col-md-12" style="width:50%!important;"> 
            <div class="modal-content">  
                <div class="modal-header">  
                    <button type="button" style="background:#9a626200;"class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title" align="center" style="font-size:20"><b>Thesis Remarks/Comments Details</b></h4> 
                </div>  
                <div class="modal-body" id="document_detail" style="display: inline-block!important;width:100%!important;height: 300px!important"></div>  
                <div class="modal-footer">  
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>  
                </div>  
            </div>  
        </div>  
    </div>
    <div class="col-md-12">
    <table id="myTable" class="table table-hover">
        <tr>
            <th >Total No. Of Candidates: <? echo $count; ?></th>
        </tr>
    </table>
    </div>
    <br><br>
</div>
<script>
	$(document).on('click', '.view_data', function() 
	{
		var Id = $(this).attr("Id");

		if (Id != '') 
		{
			$.ajax({
			url: "ThesisRemModal.php",
			method: "POST",
			data: {
			Id: Id
			},
			success: function(data) 
			{
				$('#document_detail').html(data);
				$('#dataModal').modal('show');
			}
			});
		}
	});
</script>
<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

$sid=base64_decode($_GET['A']);
$CgCode=$_SESSION['CgCode']; //for College login and to know student form fill in which college
$CgId=get_val("select CgId from Colleges where CgCode='$CgCode' limit 1","CgId");


// $chk=get_val("select count(*) as chkcnt from ".TABLE_GUIDE_DETAILS." where GuideNOCDocId !='' and ThesisId='$sid' and EntryStat='1'","chkcnt");
// if($chk=='1'){$disabled="disabled";}else{$disabled="";}
?>
<html>
<head>
<style type="text/css">
#StudDocDetailsTbl thead tr {
        background-color:#d8d6d4;
    }
    #StudDocDetailsTbl thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    #StudDocDetailsTbl tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }

	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
        function SaveDocument11()
        {
			 $.ajax({
                url: "THChangeAssGuideSave.php?spcl_value=SaveStuDetails&del_id=0",
                type: "POST",
                data:  new FormData($('#AssignGuide')[0]),
                beforeSend: function() {
                    $('.body_overlay').show();
                },
                contentType: false,
                processData:false,
                success: function(response) {
					
                    $('#StuStatus').html(response);
                    $('.body_overlay').hide();
                }	        
            });
        }
</script>
</head>
<body onload="changeHashOnLoad();">

<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="ResStudViewDoc" id="ResStudViewDoc" method="POST" enctype="multipart/form-data" autocomplete="off">
<div class="container-fluid">
<div class="panel panel-default" style="border-color: #9a9190;margin-top:-10px;">
    <div class="panel-heading" style="background-color: #9a9190; border-color: #9a9190;">Student Details</div>
     <div class="panel-body">
					<div class="row" style="padding-top:6px; padding-bottom:6px;">
						<?include("ThStudComDetailView.php");
						$TeacherName=get_val("select FullName from ".TABLE_TPROFILE." where TeacherId='$TeacherId' limit 1","FullName");
						?>
                    </div>
					<br>
                    <div class="col-md-12" style="padding-left:0;">
                            <table id="StudDocDetailsTbl" align="center" width="100%" style="padding-top:50px;">
                                <thead>
                                    <tr>
                                        <th  style="text-align:center">Sr No.</th>
                                        <th>Documents Name</th>
                                        <th>Documents Description</th>
                                        <th>Download</th>
                                        <th>Response</th>
                                        <th style="text-align:center">Status</th>
                                        <th style="text-align:center">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?
                                $FileNameFinal="../uploads/Thesis/".$sid."/";
                                $SqlDocMaster="SELECT * from ".TABLE_DOCUPLOAD." where  EntryStat='1' and StuId='$sid' and StuFileDocId NOT IN ('31','35') order by Id  ";
                                $ResSqlDocMaster=fexecute($SqlDocMaster);
                                $Main_count=mysqli_num_rows ( $ResSqlDocMaster );;
                                while($DataDocMaster =farray_fetch($ResSqlDocMaster))
                                {
                                    extract($DataDocMaster);
                                    
                                    $Did[]=$StuFileDocId;
                                    $FileName[]=$StuFileName;
                                   
                                }
                             
                                foreach($Did as $key =>  $DocId)
                                {
                                    $SqlTabStuDocument="select * from ".TABLE_DOCUMENT." where DocId='$DocId' and EntryStat='1' ORDER BY `DocOrder`";
                                    $ResTabStuDocument=fexecute($SqlTabStuDocument);
                                    $DataTabStuDocument=farray_fetch($ResTabStuDocument);
                                    extract($DataTabStuDocument);
                                    $docName[]=$DocName;
                                    $StuFileDesc=get_val("select StuFileDesc from ".TABLE_DOCUPLOAD." where  StuFileDocId='$DocId' and StuId='$sid' limit 1","StuFileDesc");
                                    ?>
                                    <tr>
                                        <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
                                        <td class="text-left"><? echo $docName[$key]; ?></td>
                                        <td class="text-left"><? echo $StuFileDesc; ?></td>
                                        
                                        <td class="text-left">
                                            <a  href="<?echo $FileNameFinal.$FileName[$key];?>" style="background-color:<? echo $style_btn_color;?>"   name="view_lc_cert" target="_blank">View Document</a>
                                        </td>
                                       
                                            <td class="text-left" >
                                                <?$Ids=get_val("select Id from ".TABLE_THESIS_RESULTS." where DocId='$DocId'  and ThesisId='$StuId' and Role_Id='$role_id'","Id")?>
                                                <a href="#"class="open-AddBookDialog  view_data" id="<?php echo $Ids; ?>" >View</a>
                                            </td>
                                        
                                            <td class="text-left">
                                                <?
                                                $SqlStuDoc="select * from ".TABLE_DOCUPLOAD." where StuFileDocId='$DocId'  and StuId='$StuId'";
                                                $ResSqlStuDoc=fexecute($SqlStuDoc);
                                                $DataResSqlStuDoc=farray_fetch($ResSqlStuDoc);
                                                extract($DataResSqlStuDoc);
                                                $AppThesis=get_val("select App_Stat from ".TABLE_THESIS_RESULTS." where DocId='$DocId'  and ThesisId='$StuId' and Role_Id='$role_id' and EntryStat='1'","App_Stat");
                                                if($AppThesis == 'Y')
                                                {
                                                    $dis="disabled";
                                                    $disstatus= $AppThesis;
                                                    ?><input type="hidden" name="disstatus[]" value="<?echo $DocId?>" ><?
                                                }
                                                else{$dis="";}
                                                $SqlStatus="select code,name  from ".TABLE_NAMESPACE." where type='docstatus'  ";
                                                sel_property("chk_approve_".$DocId,$SqlStatus,"code","name",$AppThesis,'0','0',"combo","form-control input-sm",$dis);?>
                                            </td>
                                            <td class="text-center">
                                                <?
                                                
                                                //$Comments=get_val("select Comments from ".TABLE_THESIS_RESULTS." where DocId='$DocId' and App_Stat='Y' and ThesisId='$StuId' and Role_Id='$role_id' and EntryStat='1'","Comments");
                                                $Comments=get_val("select Comments from ".TABLE_THESIS_RESULTS." where DocId='$DocId' and ThesisId='$StuId' and Role_Id='$role_id' and EntryStat='1'","Comments");
                                                if($AppThesis == 'Y')
                                                {
                                                    $dis="disabled";
                                                }
                                                else{$dis="";}
                                                ?>
                                                <textarea  name="chk_remarks<?echo $DocId?>" id="chk_remarks<?echo $DocId?>" value="<? echo $Comments;?>" rows="2" cols="20" <?echo $dis;?>><? echo $Comments;?></textarea>
                                            </td>
                                       
                                        <!--<input type="hidden" name="DocId[]" value="<?echo $DocId;?>" >-->
                                        <input type="hidden" name="DocId[]" value="<?echo $DocId;?>" >
                                        <input type="hidden" name="StuId" value="<?echo $sid;?>" >
                                    </tr>
                                <?}
                                if($Count==0)
                                {?>
                                    <tr>
                                        <td style="text-align:center;color:red; vertical-align:middle;" colspan="11">No Records Found...!</td>
                                    </tr>
                                <?}?>
                            </table>
                    
                            <? //if($role_id=="R7")
                            {
                               $Main_count=get_val("SELECT count(*)cnts from ".TABLE_DOCUPLOAD." where  EntryStat='1' and StuId='$StuId' and StuFileDocId!='31' ","cnts");
                                $appstat=get_val("select count(*) as cnt from ".TABLE_THESIS_RESULTS." where EntryStat='1' and App_Stat='Y'  and ThesisId='$StuId' and Role_Id='$role_id'","cnt");
                                if($appstat == $Main_count)
                                {$disabled="disabled";}else{$disabled="";}
                                ?>
                                <div class="col-md-1" style="padding-top:10px;">
                                    <input style="margin-top:22px;width:100%;background-color:grey !important;color:white !important" type="button" name="BtnSave" id="BtnSave" value="Save" class="btn  btn-sm" <?echo $disabled;?>  onclick='ajax_combo3("THResStudViewDocSave.php","#ResStudViewDoc","#StuStatus","",".body_overlay","SaveStuDetails");'  />		
                                </div>
                            <?}?>
                            
                            <div class="col-md-1" style="padding-top:10px;">
                                <!-- <a href="THResStuDetails.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a> -->
                                <a href="THResStuDetails.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                            </div>
                </div>
							 
					</div>
                </div>
            </div>
			<input type="hidden" name="StuId" value="<?echo $sid;?>"/>
        </div>
		</form>
		<div id="StuStatus">
		</div>
		
</body>
<footer id="main">
<?php require_once("../shared/footer.php"); ?>
</footer>
</html>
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
<script>
	$(document).on('click', '.view_data', function() 
	{
       var Id = $(this).attr("Id");

		if (Id != '') 
		{
            
			$.ajax({
			url: "ThesisComModal.php",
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

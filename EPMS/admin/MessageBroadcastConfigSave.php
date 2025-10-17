<?php
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['login_id'])){ $EntryBy=$_SESSION['login_id']; }

if($_REQUEST['spcl_value']=='SaveDraft' and $BroadCastId==''){
    $HtmlArray=['BroadCastTemplate','EmailSubDraft','SmsTextDraft','EmailBodyDraft'];
    foreach($HtmlArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }

    $EmailBodyDraft = trim(preg_replace('/\s\s+/', ' ', $EmailBodyDraft));
    $path="../uploads/BroadcastMessage";
	if(!file_exists($path))
	{
		mkdir($path,0777);
	}

	$document=$_FILES['EmailPdfAttach']['name'];

	if($document!="")
	{
		$ext=pathinfo($document, PATHINFO_EXTENSION);

		if($ext!='')
		{
            $FileRename=uuid();
			$FileName=$FileRename.".".$ext;
		}

		$EmailPdfAttach=$path."/".$FileName;
		move_uploaded_file($_FILES['EmailPdfAttach']['tmp_name'], $EmailPdfAttach);
	}else{
        $EmailPdfAttach=0;
        if($HidEmailPdfAttach!='' and $RemovePdfAttach!='1'){
            $EmailPdfAttach=$HidEmailPdfAttach;
        }
    }

    $BroadCastData=json_encode(array('EmailSubDraft'=>$EmailSubDraft,'SmsTextDraft'=>$SmsTextDraft,'EmailBodyDraft'=>$EmailBodyDraft,'EmailPdfAttach'=>$EmailPdfAttach), JSON_HEX_QUOT | JSON_HEX_APOS);

    $SqlInsert="insert into BroadcastInformation (`BroadCastId`, `BroadCastTemplate`, `BroadCastData`, `EntryActive`, `EntryStat`, `EntryBy`, `EntryTime`) values ('$BroadCastId', '$BroadCastTemplate', '$BroadCastData', '1', '1', '$EntryBy', '$CurrentTime')";
    $ResInsert=fexecute($SqlInsert);

    $HtmlArray=['BroadCastId','BroadCastTemplate','EmailSubDraft','SmsTextDraft','EmailBodyDraft','EmailPdfAttach','HidEmailPdfAttach'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$('#<?php echo $HtmlEle; ?>').val('');</script><?php
    }

    ?><script>$("#RemovePdfAttach").prop("checked", false); ajax_combo3("MessageBroadcastConfigSave.php","#MessageBoradcastDraft","#ResponseDiv","",".body_overlay","DisplayList");</script><?php

    if($ResInsert){
        new_alert('fa fa-check', 'SUCCESS', 'Information Broadcast Details Saved Successfully...!', 'Green', 'close','','','');
        exit();
    }
}
elseif($_REQUEST['spcl_value']=='SaveDraft' and $BroadCastId!=''){
    $HtmlArray=['BroadCastTemplate','EmailSubDraft','SmsTextDraft','EmailBodyDraft'];
    foreach($HtmlArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }

    $EmailBodyDraft = trim(preg_replace('/\s\s+/', ' ', $EmailBodyDraft));
    $path="../uploads/BroadcastMessage";
	if(!file_exists($path))
	{
		mkdir($path,0777);
	}

	$document=$_FILES['EmailPdfAttach']['name'];

	if($document!="")
	{
		$ext=pathinfo($document, PATHINFO_EXTENSION);

		if($ext!='')
		{
            $FileRename=uuid();
			$FileName=$FileRename.".".$ext;
		}

		$EmailPdfAttach=$path."/".$FileName;
		move_uploaded_file($_FILES['EmailPdfAttach']['tmp_name'], $EmailPdfAttach);
	}else{
        $EmailPdfAttach=0;
        if($HidEmailPdfAttach!='' and $RemovePdfAttach!='1'){
            $EmailPdfAttach=$HidEmailPdfAttach;
        }
    }

    $BroadCastData=json_encode(array('EmailSubDraft'=>$EmailSubDraft,'SmsTextDraft'=>$SmsTextDraft,'EmailBodyDraft'=>$EmailBodyDraft,'EmailPdfAttach'=>$EmailPdfAttach), JSON_HEX_QUOT | JSON_HEX_APOS);

    $SqlInsert="update BroadcastInformation set BroadCastTemplate='$BroadCastTemplate', BroadCastData='$BroadCastData', EntryTime='$CurrentTime', EntryBy='$EntryBy' where BroadCastId=$BroadCastId limit 1";
    $ResInsert=fexecute($SqlInsert);

    $HtmlArray=['BroadCastId','BroadCastTemplate','EmailSubDraft','SmsTextDraft','EmailBodyDraft','EmailPdfAttach','HidEmailPdfAttach'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$('#<?php echo $HtmlEle; ?>').val('');</script><?php
    }
    ?><script>$("#RemovePdfAttach").prop("checked", false); ajax_combo3("MessageBroadcastConfigSave.php","#MessageBoradcastDraft","#ResponseDiv","",".body_overlay","DisplayList");</script><?php

    if($ResInsert){
        new_alert('fa fa-check', 'SUCCESS', 'Information Broadcast Details Updated Successfully...!', 'Green', 'close','','','');
        exit();
    }
}
elseif($_REQUEST['spcl_value']=='DisplayList'){
    ?>
    <table id="myTable" class="table table-hover">
        <thead>
            <tr>
                <th width="02%" style="text-align:center;">No.</th>
                <th width="10%" style="text-align:left;">Template Name</th>
                <th width="15%" style="text-align:left;">Mail Subject</th>
                <th width="29%" style="text-align:left;">Mail Body</th>
                <th width="29%" style="text-align:left;">SMS Body</th>
                <th width="05%" style="text-align:center;">Status</th>
                <th width="05%" style="text-align:center;">Attachment</th>
                <th width="05%" style="text-align:center">Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
            $SqlBroadCastInfo="select * from BroadcastInformation where EntryStat='1' order by BroadCastId desc"; 
            $ResBroadCastInfo=fexecute($SqlBroadCastInfo);
            $count=0;
            while($DataBroadCastInfo=farray_fetch($ResBroadCastInfo))
            {
                extract($DataBroadCastInfo);
                $BroadCastDataArr=json_decode($BroadCastData);
                $EmailPdfAttach=$BroadCastDataArr->EmailPdfAttach;

                if($EntryActive){
                    $ActiveClass="btn btn-success btn-xs";
                    $Caption="Active";
                }else{
                    $ActiveClass="btn btn-danger btn-xs";
                    $Caption="In Active";
                }

                unset($LogId);
                $SqlCheckRefInt="select LogId from BroadcastInformationLog where BroadCastId=$BroadCastId limit 1";
                $ResCheckRefInt=fexecute($SqlCheckRefInt);
                $GetCheckRefInt=farray_fetch($ResCheckRefInt);
                extract($GetCheckRefInt);

                ++$count;
        ?>
                <tr>
                    <td style="text-align:center;"><?php echo ++$SrNo;?></td>
                    <td style="text-align:left;"><?php echo $BroadCastTemplate;?></td>
                    <td style="text-align:left;"><?php echo $BroadCastDataArr->EmailSubDraft;?></td>
                    <td style="text-align:left;"><?php echo $BroadCastDataArr->EmailBodyDraft;?></td>
                    <td style="text-align:left;"><?php echo $BroadCastDataArr->SmsTextDraft;?></td>
                    <td style="text-align:center;">
                        <button style="width:100%" type="button" class="<?php echo $ActiveClass; ?>" onclick='ajax_combo3("MessageBroadcastConfigSave.php","#MessageBoradcastDraft","#ResponseDiv","",".body_overlay","ActiveInActive","<?php echo $BroadCastId."|".$EntryActive; ?>");'><?php echo $Caption; ?></button>
                    </td>
                    <td style="text-align:center;">
                    <?php if($EmailPdfAttach!='0'){ ?>
                        <button type="button" class="ModalDocumentViewer btn btn-primary btn-xs" data-toggle="modal" data-target="#ModalView"data-prod-id="<? echo "Template Name : ".$BroadCastTemplate; ?>" data-id="<? echo $EmailPdfAttach; ?>">View</button>
                    <?php } ?>
                    </td>
                    <td style="text-align:center">
                    <?php if($LogId==''){ ?>
                        <a href="#" onclick='return ajax_combo3("MessageBroadcastConfigSave.php","#MessageBoradcastDraft","#UtilityDiv","",".body_overlay","EditDraft","<?php echo $BroadCastId; ?>");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a> 
                        <? echo " <b>|</b> ";?>
                        <a href="#" onclick='return ajax_combo3("MessageBroadcastConfigSave.php","#MessageBoradcastDraft","#ResponseDiv","",".body_overlay","DeleteDelete","<?php echo $BroadCastId; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
                    <?php } else{
                        echo "In Use";
                    } ?>
                    </td>
                </tr>
        <?php
            }?>
            </tbody>
    </table>
    <div id="ModalView" class="modal fade" role="dialog">
        <div class="modal-dialog" style="left:auto !important; width:80% !important; height:140% !important; padding-top:0px;">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"><p id="Title" style="margin-bottom:0px;"></p></h4>
                </div>
                <div class="modal-body">
                    <embed scr="" id='Show' frameborder="0" width="100%" height="100%"/>
                    <div id="LoadDoc"></div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).on("click", ".ModalDocumentViewer", function () {
            var path = $(this).data('id');
            var GetFileType = path.substring(path.length-3)
            var DocumentName = $(this).data('prod-id');
            if (GetFileType == 'PDF' || GetFileType == 'pdf')
            {
                $("#Show").hide();
                $('#LoadDoc').show();
                var object = "<object data='"+path+"' type='application/pdf' width='100%' height='50%'></object>";
                jQuery('#LoadDoc').html(object);
            }
            else
            {
                $('#LoadDoc').hide();
                $("#Show").show();
                jQuery('embed#Show').attr('src', path);
            }

            $('p#Title').text(DocumentName);

        });
    </script>
    <?php
}
elseif($_REQUEST['spcl_value']=='DeleteDelete'){
    $BroadCastId=$_REQUEST['del_id'];
    $SqlDeleteDraft="update BroadcastInformation set EntryStat=0 where BroadCastId=$BroadCastId limit 1";
    $ResDeleteDraft=fexecute($SqlDeleteDraft);

    ?><script>ajax_combo3("MessageBroadcastConfigSave.php","#MessageBoradcastDraft","#ResponseDiv","",".body_overlay","DisplayList");</script><?php
    
    if($ResDeleteDraft){
        new_alert('fa fa-check', 'SUCCESS', 'Information Broadcast Details Deleted Successfully...!', 'Green', 'close','','','');
        exit();
    }
}
elseif($_REQUEST['spcl_value']=='EditDraft'){
    $BroadCastId=$_REQUEST['del_id'];
    $SqlEditDraft="select * from BroadcastInformation where BroadCastId=$BroadCastId limit 1";
    $ResEditDraft=fexecute($SqlEditDraft);
    $GetEditDraft=farray_fetch($ResEditDraft);
    extract($GetEditDraft);
    $BroadCastDataArr=json_decode($BroadCastData);

    $EmailSubDraft=$BroadCastDataArr->EmailSubDraft;
    $EmailBodyDraft=$BroadCastDataArr->EmailBodyDraft;
    $SmsTextDraft=$BroadCastDataArr->SmsTextDraft;
    $HidEmailPdfAttach=$BroadCastDataArr->EmailPdfAttach;
    
    $HtmlArray=['BroadCastId','BroadCastTemplate','EmailSubDraft','SmsTextDraft','EmailBodyDraft','HidEmailPdfAttach'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$('#<?php echo $HtmlEle; ?>').val('<?php echo $$HtmlEle; ?>');</script><?php
    }
}
elseif($_REQUEST['spcl_value']=='ActiveInActive'){
    $BroadCastArr=explode("|",$_REQUEST['del_id']);
    
    if($BroadCastArr[1]){
        $BroadCastArr[1]=0;
    }else{
        $BroadCastArr[1]=1;
    }

    $SqlInsert="update BroadcastInformation set EntryActive=$BroadCastArr[1] where BroadCastId=$BroadCastArr[0] limit 1";
    $ResInsert=fexecute($SqlInsert);

    $HtmlArray=['BroadCastId','BroadCastTemplate','EmailSubDraft','SmsTextDraft','EmailBodyDraft','EmailPdfAttach','HidEmailPdfAttach'];
    foreach($HtmlArray as $HtmlEle)
    {
        ?><script>$('#<?php echo $HtmlEle; ?>').val('');</script><?php
    }
    ?><script>$("#RemovePdfAttach").prop("checked", false); ajax_combo3("MessageBroadcastConfigSave.php","#MessageBoradcastDraft","#ResponseDiv","",".body_overlay","DisplayList");</script><?php

}
?>
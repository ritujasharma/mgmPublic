<?
require("../shared/shared_files.php");
if($sel_session!="")
{
?>
<html>
<head>
<style>
table thead tr {
    background-color:#d8d6d4;
}
table thead th {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
}
table tbody td {
    font-size:12px;
    padding:2px !important;
    padding-left:05px !important;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<table width="100%" id="myTable" class="table table-hover">
<thead>
    <tr>
        <th style="text-align:center">Sr No</th>
        <th>Exam Name</th>
        <th>Document Type</th>
        <th>College Name</th>
        <th style="text-align:center;">View</th>
        <th style="text-align:center;">Action</th>
    </tr>
</thead>
<tbody>
    <?
      
        $Condition="";
        if($sel_session!='')
        {
            $Condition=$Condition . " and SnNo='$sel_session'"; 
            if($ExmId!='')
            {
                $Condition=$Condition . " and ExmId='$ExmId'"; 
                if($AuthFileType!='')
                {
                    $Condition=$Condition . " and AuthFileType='$AuthFileType'";
                }
            }
        }
        $SqlUpload="select * from AuthFileMaster where AuthFileStat='1' $Condition";
        $ResUpload=fexecute($SqlUpload);
        $Count=0;
        while($GetRes=farray_fetch($ResUpload))
        {
            extract($GetRes);
            $FileName_Final="../uploads/AuthFile/".$AuthFileName;
            
            $GetUpldType=get_val("select CdDesc from codes  where CdId='$AuthFileType' and CdType='UpDocTyp' limit 1","CdDesc");
            $CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
            ?>
            <tr>
                <td align="center"><?echo ++$Count;?> </td>
                <td><?echo $ExmName=GetExmName($ExmId);?></td>
                <td><?echo $GetUpldType;?></td>
                <td><?echo $CgName;?></td>
                <td style="text-align:center;">
                    <a href="#" class="ModalDocumentViewer" style="color:green; text-decoration:none;" data-toggle="modal" data-target="#ModalView" data-prod-id="Profile" data-id="<? echo $FileName_Final; ?>" title="View Document">View File</a>
                </td>
                <td align="center">
					<a href="#" onclick='return ajax_combo3("UploadPrinciSignSave.php","#UpldSignFrm","#Show_list","",".body_overlay","delete_file","<? echo $AuthFileId; ?>")'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
                </td>
            </tr>
            <?
        }
        if($Count==0)
        {
?>
            <tr>
                <td colspan="6" style="text-align:center; color:red;">No Records Found...!</td>
               <!--  <script>$("#BtnPdf").prop("disabled", true);</script> -->
            </tr>
<?
        }
    ?>
</tbody>
</table>
</body>
</html>
<? } ?>

<?
    $DocCondi=GetAsignDocCondi($sel_session,$m_sel_course,$LevelId);
    $ToUnsetArr=array('StuDocId','TotDocs','ReUpdDoc','DefaultDocCon','NotUploadedDocs');
    foreach($ToUnsetArr as $ToUnset)
    {
        unset($$ToUnset);
    }
    $CtAsignDocQuery="select IsCompl,DocId from CtAsignDoc where $DocCondi ";
    $ResCtAsignDocQuery=fexecute($CtAsignDocQuery);
    $IsDocumentCompulsory=array();
    while($DocAssignData=farray_fetch($ResCtAsignDocQuery))
    {
        extract($DocAssignData);
        $IsDocumentCompulsory[$DocId]=$IsCompl;
    }

    $DocUploadQuery="select distinct DocId, FileName, Remark from doc_upload where FormNo='$FormNo' and uniq_id='$m_uniq_id'";
    $ResDocUploadQuery=fexecute($DocUploadQuery);
    $CountofDocs=mysqli_num_rows($ResDocUploadQuery);
    $StuDocFile=array(); $StuRemark=array();
    
    while($DocUploadData=farray_fetch($ResDocUploadQuery))
    {
        extract($DocUploadData);
        $TotDocs[]=$UpDocId=$StuDocId[]=$DocId;
        $StuDocFile[$DocId]=$FileName;
        $StuRemark[$DocId]=$Remark;
        $SqlSelect=get_val("select a.id as Ids FROM doc_upload a inner join doc_upload b where a.FormNo=b.FormNo and a.uniq_id=b.uniq_id and a.DocId=b.DocId and a.FormNo='$FormNo' and a.FileName='' and a.uniq_id='$m_uniq_id' and a.id!=b.id and a.DocId='$DocId' limit 1","Ids");
        if(!empty($SqlSelect))
        {
            $SqlDelete="delete FROM doc_upload where id='$SqlSelect' limit 1";
           // delete FROM doc_upload where id in (select a.id as Ids FROM doc_upload a inner join doc_upload b where a.FormNo=b.FormNo and a.uniq_id=b.uniq_id and a.DocId=b.DocId and a.FormNo='50724' and a.id!=b.id and a.DocId='55' and a.id > b.id)
            $ResDelete=fexecute($SqlDelete);
        }
        $IsCompl=$IsDocumentCompulsory[$DocId];
        ?>
        <input type="hidden" name="UpDocId[]" id="UpDocId[]" value="<? echo $DocId; ?>">
        <input type="hidden" name="StuDocFile[<? echo $DocId; ?>]" id="StuDocFile" value="<? echo $FileName; ?>">
        <input type="hidden" name="StuRemark[<? echo $DocId; ?>]" id="StuRemark" value="<? echo $Remark; ?>">
        <?
        if($FileName=='' and $IsCompl!='0' and !empty($IsCompl))
        {
            $NotUploadedDocs[]=$UpDocId;?>
            <input type="hidden" name="NotUpDocId[]" id="NotUpDocId[]" value="<? echo $DocId; ?>"><?
        }
        elseif($FileName=='' and $IsCompl=='0')
        {?>
            <input type="hidden" name="NotCompUpDocId[]" id="NotCompUpDocId" value="<? echo $DocId; ?>"><?
        }
        else
        {?>
            <input type="hidden" name="NotUpDocId[]" id="NotUpDocId[]" value="<? echo $DocId; ?>"><?
        }
    }
    if($sel_stu_cate=='2')
    {
        $ArrDelDoc=['3','4','15'];
        foreach($ArrDelDoc as $DocKey)
        {
            if(in_array($DocKey,$StuDocId) and $StuDocFile[$DocKey]=='')
            {
                $SqlDelete="delete FROM doc_upload where DocId='$DocKey' and FileName='' and FormNo='$FormNo' and uniq_id='$m_uniq_id' limit 1";
                $ResDelete=fexecute($SqlDelete);
            }
        }
    } 
    $Condition=" and l.DocId  IN ( '" . implode($StuDocId, "', '") . "' )";?>
    <script>
        ajax_combo3('stud_reg_formAjax.php','#stu_app','#ListDoc','','.body_overlay','ShowDocumentList');
    </script>
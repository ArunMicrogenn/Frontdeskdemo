<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$this->pweb->phead();
$this->pcss->wcss();
$this->pweb->wtop();
$this->pweb->sidebar_style();
$this->pweb->wheader($this->Menu,$this->session);
$this->pweb->menu($this->Menu,$this->session);
$this->pweb->Cheader('Configurations','Sms Configuration');
$this->pfrm->FrmHead3('Configurations / Sms Configuration',$F_Class."/".$F_Ctrl,$F_Class."/".$F_Ctrl."_View");
?>

<style>
    

.sms-wrapper {
    width: 100%;
    padding: 30px 50px;
    background: #f5f7fa;
    font-family: "Segoe UI", sans-serif;
    min-height: calc(100vh - 150px);
}


.sms-wrapper h2 {
    font-weight: 600;
    font-size: 24px;
    margin-bottom: 25px;
    color: #222;
    padding-bottom: 10px;
    border-bottom: 2px solid #007bff;
}

.form-container {
    background: #fff;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    margin-bottom: 25px;
}

.form-row {
    display: flex;
    gap: 25px;
    width: 100%;
    margin-bottom: 20px;
    align-items: center;
}

.form-col {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 10px;
}

.form-col label {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 0;
    display: block;
    min-width: 160px;
    text-align: right;
}

input, select, textarea {
    flex: 1;
    padding: 10px 14px;
    border-radius: 6px;
    border: 1px solid #ddd;
    font-size: 14px;
    background: #fff;
    transition: border 0.3s;
}

input:focus, select:focus, textarea:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 2px rgba(0,123,255,0.2);
}


textarea {
    min-height: 120px;
    resize: vertical;
}

/* TABLE STYLES */
.table-container {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    margin-top: 20px;
}

.table-responsive {
    overflow-x: auto;
}

.table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
}

.table th {
    background: #f8f9fa;
    padding: 12px 15px;
    text-align: left;
    font-weight: 600;
    color: #495057;
    border-bottom: 2px solid #dee2e6;
}

.table td {
    padding: 12px 15px;
    border-bottom: 1px solid #dee2e6;
    vertical-align: middle;
}

.table tr:hover {
    background: #f8f9fa;
}


.action-buttons {
    display: flex;
    justify-content: flex-end;
    gap: 15px;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

.btn-primary, .btn-secondary {
    padding: 12px 32px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    font-size: 15px;
    font-weight: 600;
    transition: 0.3s;
    min-width: 120px;
}

.btn-primary {
    background: #007bff;
    color: #fff;
}

.btn-primary:hover {
    background: #0056b3;
    transform: translateY(-1px);
}

.btn-secondary {
    background: #6c757d;
    color: #fff;
}

.btn-secondary:hover {
    background: #545b62;
    transform: translateY(-1px);
}


.table button {
    padding: 6px 12px;
    margin: 0 5px;
    border-radius: 4px;
    border: none;
    cursor: pointer;
    font-size: 13px;
    font-weight: 500;
    transition: 0.2s;
}

.table button:first-child {
    background: #28a745;
    color: white;
}

.table button:first-child:hover {
    background: #218838;
}

.table button:last-child {
    background: #dc3545;
    color: white;
}

.table button:last-child:hover {
    background: #c82333;
}


@media (max-width: 768px) {
    .sms-wrapper {
        padding: 20px;
    }
    
    .form-row {
        flex-direction: column;
        gap: 15px;
    }
    
    .form-col {
        width: auto;
    }
    
    .form-col label {
        text-align: left;
        min-width: auto;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn-primary, .btn-secondary {
        width: 100%;
    }
}

.smallDropdown .select2-results__options {
    max-height: 150px !important;
    overflow-y: auto !important; 
    border-radius: 5px; 
}


.select2-selection {
    height: 40px !important;
    padding: 3px 0px  2px 5px!important;
    border: 1px solid grey;  
    border-radius: 5px !important; 
    font-size: 14px !important;
    display: flex !important;
    align-items: center !important; 
}


.select2-results__option {
    padding: 8px 8px !important; 
    font-size: 13px !important;

}


.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 34px !important;
    border-radius: 5px !important;
}


#templateType.select2-hidden-accessible + .select2-container--default .select2-selection--single {
    border: 1px solid #007bff !important;
    background: #fff !important;
    height: 36px !important;
    padding: 4px 10px !important;
    border-radius: 5px !important; 
    display: flex !important;
    align-items: center !important;
}


#templateType.select2-hidden-accessible + .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 36px !important;
    text-align: left;
}


</style>

<body>


<?php  $selqry = "select * from Mas_smstemplateval where smsvalid = '".$id."' ";

$sel = $this->db->query($selqry)->row_array();


?>

<div class="sms-wrapper">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2>SMS Template Configuration</h2>

        <!-- <a type="button" class="btn-list" href="<php echo scs_index ?>Configurations/tempatelist" style="display:flex;align-items:center;gap:8px;">
    <i class="fa fa-list" style="font-size:16px;"></i> View Template List
</a> -->

    </div>

    <form action='<?php echo scs_index ?>Configurations/save_template' method="post">
    <div class="form-container">
        <div class="form-row">
            <div class="form-col">
                <label for="templateName">Template Name</label>
                <input type="text" id="templateName"  value="<?php echo $sel['smstemplatename'] ?>" name="templateName" placeholder="Enter Template Name" required>
            </div>
        
               <div class="form-col" id="cntbox">
                <label for="smsCount">SMS Template Count</label>
                <input type="number"  id="smsCount" name="smsCount" placeholder="Number of SMS parts" min="1" max="10" value="<?php echo $sel['smstemplatecnt'] ?>"  style="width:20px !important;" >
            </div>
        </div>
        
        <div class="form-row">
        
        <?php  $selqrys = "select * from Mas_smstemplatetype";
            $sels = $this->db->query($selqrys)->result_array();
            ?>
            <div class="form-col">
                <label for="templateType">Template Type</label>
                <select id="templateType" name="templateType" required>
    <option value="">Select Type</option>

    <?php foreach ($sels as $row) { ?>
        <option value="<?php echo $row['stmpid']; ?>"
            <?php if (isset($sel['templatetype']) && $sel['templatetype'] == $row['stmpid']) { echo 'selected'; } ?>>
            <?php echo $row['Templatetype']; ?>
        </option>
    <?php } ?>
</select>


            </div>
            
            <div class="form-col" >
            <input hidden type="text" id="count" name="count" value="1">
            <input hidden type="text" id="id" name="id" value="<?php echo $id ?>">
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-col">
                <!-- <label for="smsMessage">SMS Message</label>
                <textarea id="smsMessage" name="smsMessage" placeholder="Enter your SMS template here. Use {variable} for dynamic content."></textarea> -->
            </div>
        </div>
    </div>
    <?php $qryexe = "select * from Mas_smstemplateval_det where smsvalid = '".$id."'" ;
    
     $qry = $this->db->query($qryexe)->result_array(); ?>
    <div class="table-container" style="overflow-y:scroll;height:300px;">
        <h3 style="margin-bottom: 15px; color: #495057;">Variable Mapping</h3>
        <div class="table-responsive">
            <table class="table table-bordered" id="variableTable">
                <thead>
                    <tr>
                        <th width="40%">Variable Name</th>
                        <th width="40%">Variable Position</th>
                        <th width="20%">Actions</th>
                    </tr>
                </thead>
                <tbody id="variableBody">
                    <?php foreach($qry as $qry) { ?>
                  
                    <tr>
                    
                        <td>
                        <select class="form-control" name="varField[]" id="varname_1" onchange="selfunction()">
    <option value="">Select Field</option>

    <option value="<?php echo $qry['variablename']; ?>" selected>
        <?php echo  $qry['variablename']; ?>
    </option>

</select>

                        </td>
                        <td>
                        <input type="text" class="form-control" placeholder="e.g., {customer_name}" name="varName[]" id="varpos_1"  value="<?php echo $qry['variableval'] ?>" oninput="validateSMSCount(this)">
                         
                        </td>
                        <td>
                            <button type="button" class="btn-add" onclick="addRow()">+</button>
                            <button type="button" class="btn-remove" onclick="removeRow(this)" >-</button>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="action-buttons">
        <button type="button" class="btn-primary" onclick="updateTemplate()">Update</button>
        <button type="button" class="btn-secondary" onclick="resetForm()">Reset</button>
    </div>
    </form>
</div>

</body>

<script>

 function addRow() {
    // Get current row count from actual rows
    const tbody = document.getElementById('variableBody');
    const currentRows = tbody.querySelectorAll('tr');
    const lastRowIndex = currentRows.length; // This is the index of the last existing row
    
    // Get the last row's elements using correct selector
    const lastRow = currentRows[currentRows.length - 1];
    
    // Get values safely
    let vnameField = '';
    let varposField = '';
    
    if (lastRow) {
        const vnameSelect = lastRow.querySelector('select[name="varField[]"]');
        const varposInput = lastRow.querySelector('input[name="varName[]"]');
        
        vnameField = vnameSelect ? vnameSelect.value : '';
        varposField = varposInput ? varposInput.value : '';
    }
    
    // Validate
    if (!vnameField) {
        swal("Missing Field!", "Please select Variable Name in the last row.", "warning");
        return;
    }

    if (!varposField) {
        swal("Missing Field!", "Please enter Position Name in the last row.", "warning");
        return;
    }
    
    // Calculate new row number
    const newRowNumber = lastRowIndex + 1;
    
    // Update counters
    document.getElementById("count").value = newRowNumber;
    document.getElementById("smsCount").value = newRowNumber;
    
   
    const newRow = tbody.insertRow();
    newRow.innerHTML = `
        <td>
            <select class="form-control" name="varField[]" id="varname_${newRowNumber}" onchange="selfunction()">
                <option value="">Select Field</option>
            </select>
        </td>
        <td>
            <input type="text" class="form-control" placeholder="e.g., {customer_name}" name="varName[]" id="varpos_${newRowNumber}" oninput="validateSMSCount(this)">
        </td>
        <td>
            <button type="button" class="btn-add" onclick="addRow()">+</button>
            <button type="button" class="btn-remove" onclick="removeRow(this)">-</button>
        </td>
    `;

    enableRemoveButtons();

    // Populate select options
    const templateTypeId = $('#templateType').val();
    if (templateTypeId) {
        $.ajax({
            type: "POST",
            url: "<?php echo scs_index ?>Configurations/get_template_headers",
            data: { id: templateTypeId },
            dataType: "json",
            success: function(headers) {
                const select = $(`#varname_${newRowNumber}`);
                select.empty().append('<option value="">Select Field</option>');
                headers.forEach(function(val) {
                    select.append(`<option value="${val}">${val}</option>`);
                });
            }
        });
    }
}

function removeRow(button) {
    const row = button.closest('tr');
    if (!row) return;

    const tbody = document.getElementById('variableBody');
    const rows = tbody.querySelectorAll('tr');
    row.remove();
    
  
    rowcount = tbody.querySelectorAll('tr').length;

    document.getElementById("smsCount").value = rowcount;
    document.getElementById("count").value = rowcount;

    const remainingRows = tbody.querySelectorAll('tr');
    remainingRows.forEach((tr, index) => {
        const input = tr.querySelector("input[name='varName[]']");
        const select = tr.querySelector("select[name='varField[]']");

        if (input) {
            input.value = index + 1;  
            input.id = "varpos_" + (index + 1);
        }

        if (select) {
            select.id = "varname_" + (index + 1);
        }
    });

    enableRemoveButtons();
}




function enableRemoveButtons() {
    const removeButtons = document.querySelectorAll('.btn-remove');
    removeButtons.forEach((btn, index) => {
        btn.disabled = (document.querySelectorAll("#variableBody tr").length === 1);
    });
}





function resetForm() {
    document.getElementById('templateName').value = '';
    document.getElementById('templateType').selectedIndex = 0;
    document.getElementById('smsCount').value = '1';
    document.getElementById('status').selectedIndex = 0;
    document.getElementById('smsMessage').value = '';
    

    const tbody = document.getElementById('variableBody');
    while (tbody.rows.length > 1) {
        tbody.deleteRow(1);
    }

    const firstRow = tbody.rows[0];
    firstRow.querySelector('input').value = '';
    firstRow.querySelector('select').selectedIndex = 0;
    
    rowCount = 1;
    enableRemoveButtons();
}


document.addEventListener('DOMContentLoaded', function() {
    enableRemoveButtons();
});
</script>


<?php 
$this->pfrm->FrmFoot();
$this->pweb->wfoot();
$this->pcss->wjs($F_Ctrl);
$this->licscript->LicenPopUp($this->Myclass);
$this->licscript->LicFooter();
?>


<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>



<script>
$(document).ready(function() {
    $('#templateType').select2({
        width: '100%',
        dropdownCssClass: 'smallDropdown'
    });
    
  
    loadTemplateHeaders();
    

    $("#templateType").on('change', loadTemplateHeaders);
});


function loadTemplateHeaders() {
    var id = $('#templateType').val();
    
    if(!id){
        $('#variableBody select[name="varField[]"]').each(function() {
            const select = $(this);
            select.empty();
            select.append('<option value="">Select Field</option>');
        });
        return;
    }

    $.ajax({
        type: "POST",
        url: "<?php echo scs_index ?>Configurations/get_template_headers",
        data: { id: id },
        dataType: "json",
        success: function (headers) {
            $('#variableBody select[name="varField[]"]').each(function() {
                const select = $(this);
                const currentValue = select.val(); 
                select.empty();
                select.append('<option value="">Select Field</option>');

                headers.forEach(function(val) {
                    select.append(`<option value="${val}">${val}</option>`);
                });
                
                
                if (currentValue) {
                    select.val(currentValue);
                }
            });
        }
    });
}


</script>

<script>
function updateTemplate() {
    
    var cnt = parseInt($('#smsCount').val(), 10) || 0;
    if (cnt <= 0) {
        swal("Error", "Invalid total count", "error");
        return;
    }

 
    var rows = [];
    $('#variableBody tr').each(function(index, tr) {
    
        var fieldSelect = $(tr).find('select[name="varField[]"]');
        var nameInput   = $(tr).find('input[name="varName[]"], input[id^="varpos_"]'); 
        var fieldVal    = fieldSelect.val() ? String(fieldSelect.val()).trim() : "";
        var nameVal     = nameInput.val() ? String(nameInput.val()).trim() : "";

      
        rows.push({
            field: fieldVal,
            posRaw: nameVal,
            fieldEl: fieldSelect,
            posEl: nameInput
        });
    });

    if (rows.length === 0) {
        swal("Warning!", "No variable rows to update.", "warning");
        return;
    }


    var seenPositions = {};
    for (var i = 0; i < rows.length; i++) {
        var r = rows[i];

        if (!r.field) {
            swal("Missing Field!", "Please select a Field in row " + (i+1), "warning");
            r.fieldEl.focus();
            return;
        }

   
        if (!r.posRaw) {
            swal("Missing Position!", "Please enter Position in row " + (i+1), "warning");
            r.posEl.focus();
            return;
        }

     
        var numeric = parseInt(r.posRaw, 10);
        if (isNaN(numeric)) {
            swal("Invalid Position!", "Position must be a number in row " + (i+1), "warning");
            r.posEl.focus();
            return;
        }

   
        if (numeric < 1 || numeric > cnt) {
            swal("Warning!", "Position in row " + (i+1) + " must be between 1 and " + cnt, "warning");
            r.posEl.focus();
            return;
        }

     
        if (seenPositions[numeric]) {
            swal("Duplicate Position!", "Position " + numeric + " is already used (row " + (i+1) + ")", "warning");
            r.posEl.focus();
            return;
        }
        seenPositions[numeric] = true;

        r.pos = numeric;
    }

    rows.sort(function(a, b) {
        return a.pos - b.pos;
    });

    var form = $('form')[0];
    var formData = new FormData(form);


    var fd = new FormData();
 
    $(form).serializeArray().forEach(function(pair){
        if (pair.name !== 'varField[]' && pair.name !== 'varName[]') {
            fd.append(pair.name, pair.value);
        }
    });


    rows.forEach(function(r){
        fd.append('varField[]', r.field);
        fd.append('varName[]', r.pos); 
    });

 
    if (!fd.has('count')) fd.append('count', cnt);
    if (!fd.has('id')) {
        var idVal = $('input[name="id"]').val() || $('input#id').val() || '';
        fd.append('id', idVal);
    }

  
    $.ajax({
        url: "<?php echo scs_index ?>Configurations/updateTemplate",
        type: "POST",
        data: fd,
        cache: false,
        contentType: false,
        processData: false,
        success: function(res){
            try {
                var data = (typeof res === 'object') ? res : JSON.parse(res);
            } catch (e) {
                swal("Error", "Invalid response from server", "error");
                return;
            }

            if (data.status === "success") {
                swal("Success", data.msg, "success").then(function(){
                    location.reload();
                });
            } else {
                swal("Error", data.msg || 'Update failed', "error");
            }
        },
        error: function(xhr, status, err){
            swal("Error", "Ajax error: " + err, "error");
        }
    });
}
</script>








<script>
function validateSMSCount(input) {
    var rawVal = $(input).val();
    if (rawVal === undefined || rawVal === null) rawVal = "";
    var val = String(rawVal).trim();

    if (val === "") return;

    var totalRows = $('#variableBody tr').length;
    
    // var numericVal = parseInt(val, 10);
    // if (!isNaN(numericVal)) {
    //     if (numericVal > totalRows) {
    //         swal("Warning!", "Position cannot exceed total number of variables (" + totalRows + ")", "warning");
    //         $(input).val("");
    //         return;
    //     }
        
    //     if (numericVal < 1) {
    //         swal("Warning!", "Position must be at least 1", "warning");
    //         $(input).val("");
    //         return;
    //     }
    // }

    
    var duplicate = false;
    $('#variableBody').find('[name="varName[]"]').each(function () {
        if (this === input) return;

        var otherRaw = $(this).val();
        if (otherRaw === undefined || otherRaw === null) otherRaw = "";
        var otherVal = String(otherRaw).trim();

        if (otherVal !== "" && otherVal === val) {
            duplicate = true;
            return false;
        }
    });

    if (duplicate) {
        swal("Warning!", "This position number is already used in another row", "warning");
        $(input).val("");
        $(input).focus();
    }
}

$(document).ready(function () {
    $('#variableBody').on('blur change', 'input[name="varName[]"]', function () {
        validateSMSCount(this);
    });
    
    
    $('#variableBody input[name="varName[]"]').each(function() {
        validateSMSCount(this);
    });
});
</script>




<script>
    function selfunction(){

    let selected = [];

    $('#variableBody select[name="varField[]"]').each(function () {
        let val = $(this).val();
        if (val) {
            if (selected.includes(val)) {
    swal("warning!", "This field is already selected in another row", "warning");
                $(this).val(""); 
            } else {
                selected.push(val);
            }
        }
    });
}



</script>




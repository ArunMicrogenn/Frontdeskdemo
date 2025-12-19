<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$this->pweb->phead();
$this->pcss->wcss();
$this->pweb->wtop();
$this->pweb->sidebar_style();
$this->pweb->wheader($this->Menu,$this->session);
$this->pweb->menu($this->Menu,$this->session);
$this->pweb->Cheader('Configurations','Sms Configuration');
$this->pfrm->FrmHead3('Configurations / Sms Configuration', $F_Class."/".$F_Ctrl, $F_Class."/".$F_Ctrl."_View");
?>
<style>
#lbutton {
    text-align: right;   
    margin-bottom: 20px; 
    margin-right:10px;
}

#lbutton .btn {
    border: 1px solid #000; 
    padding: 5px 15px;
    background-color: #FFD700;
    color: #000;            
    text-decoration: none;
    border-radius: 4px;     
}

#lbutton .btn:hover {
    background-color: #000;
    color: #fff;
}
</style>
<div class="">

    <h4 class="text-center" style="margin-top:20px;"><b>SMS Template List</b></h4>

    <div class="text-right mb-5" id="lbutton">
    <a href="<?php echo scs_index ?>Configurations/whatsappsms" class="btn"><b>Add Template</b></a>
</div>




    <!-- Search Box -->
    <!-- <label for="search">Search</label>
    <input type="text" id="searchBox" 
           class="form-control" 
           placeholder="Search Templates..." 
           onkeyup="filterTable()"
           style="margin-bottom: 15px; max-width:300px;"> -->

    <?php
        $qry  = $this->db->query("SELECT smsvalid, smstemplatename, smstemplatecnt FROM Mas_smstemplateval");
        $data = $qry->result_array();

        if (empty($data)) {
            echo "<p style='text-align:center; color:red;'>No Templates Found</p>";
        } else {
    ?>

    <table class="table table-bordered table-striped" id="templateTable">
        <thead>
            <tr>
                <th width="10%">ID</th>
                <th width="50%">Template Name</th>
                <th width="10%">Count</th>
                <th width="30%">Action</th>
            </tr>
        </thead>
        <tbody>

        <?php foreach ($data as $row): ?>
            <tr>
                <td><?= $row['smsvalid']; ?></td>
                <td><?= htmlspecialchars($row['smstemplatename']); ?></td>
                <td><?= $row['smstemplatecnt']; ?></td>
                <td>
                <a class="btn btn-sm btn-primary" 
   href="<?php echo scs_index; ?>Configurations/Editemplate/<?php echo $row['smsvalid']; ?>">
    <i class="fa fa-edit"></i> Edit
        </a> 

                    <button class="btn btn-sm btn-danger" onclick="deleteTemplate(<?= $row['smsvalid']; ?>)">
                        <i class="fa fa-trash"></i> Delete
                    </button>
                </td>
            </tr>
        <?php endforeach; ?>

        </tbody>
    </table>

    <?php } ?>

</div>

<?php 
$this->pfrm->FrmFoot();
$this->pweb->wfoot();
$this->pcss->wjs($F_Ctrl);
$this->licscript->LicenPopUp($this->Myclass);
$this->licscript->LicFooter();
?>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
function filterTable() {
    let input = document.getElementById("searchBox").value.toLowerCase();
    let rows = document.querySelectorAll("#templateTable tbody tr");

    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(input) ? "" : "none";
    });
}



</script>
<script>
$(document).ready(function() {
    $('#templateTable').DataTable();
});
</script>




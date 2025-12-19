<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$this->pweb->phead();
$this->pcss->wcss();
$this->pweb->wtop();
$this->pweb->sidebar_style();
$this->pweb->wheader($this->Menu,$this->session);
$this->pweb->menu($this->Menu,$this->session);
$this->pweb->Cheader('Report','Whatsapp Sms Report');
$this->pfrm->FrmHead6('Report / Whatsapp Sms Report',$F_Class."/".$F_Ctrl,$F_Class."/".$F_Ctrl."_View");
?>

<!-- FILTER -->
<div class="col-sm-12">
  <div class="the-box F_ram">
    <form method="POST">
      <table class="FrmTable T-6">
        <tr>
          <td class="F_val">From Date</td>
          <td><input type="date" name="Fdate" value="<?=date('Y-m-d')?>"
              class="scs-ctrl" max="<?=date('Y-m-d')?>"></td>

          <td class="F_val">To Date</td>
          <td><input type="date" name="Tdate" value="<?=date('Y-m-d')?>"
              class="scs-ctrl" max="<?=date('Y-m-d')?>"></td>

          <td><input type="submit" name="submit" value="Get"
              class="btn btn-success"></td>
        </tr>
      </table>
    </form>
  </div>
</div>

<?php if(isset($_POST['submit'])): ?>

<?php
$Fromdate = $_POST['Fdate'].' 00:00:00';
$Todate   = $_POST['Tdate'].' 23:59:59';

$sql = "
SELECT *
FROM outbox
WHERE DateCreated >= ?
AND DateCreated <= ?
";

$exec = $this->db->query($sql, array($Fromdate, $Todate));


?>

<div class="col-sm-12" id="printing">

<h4 class="text-center">
WhatsApp Report
<?=date('d-m-Y',strtotime($Fromdate))?> To <?=date('d-m-Y',strtotime($Todate))?>
</h4>

<table id="smsTable" class="table table-bordered table-hover">
  <thead>
    <tr>
      <th>S.No</th>
      <th>Mobile No</th>
      <th>Msg DateTime</th>
      <th>SMS Type</th>
      <th>Status</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>

<?php $i=1; foreach($exec->result_array() as $row){ 

	// print_r($row);
$status = ($row['smsflag']==1 && $row['notsentflag']==0) ? 'Success' : $row['reason'];
?>

<tr>
  <td><?=$i++?></td>
  <td><?=$row['MobileNumber']?></td>
  <td><?=date('d-m-Y H:i:s',strtotime($row['DateCreated']))?></td>
  <td><?=$row['SMSMessage']?></td>
  <td><?=$status?></td>
  <td>
    <button class="btn btn-info btn-sm viewBtn"
      data-id="<?=$row['msgid']?>"
      data-mobile="<?=$row['MobileNumber']?>"
      data-smstype="<?=$row['SMSMessage']?>">
      View
    </button>
  </td>
</tr>

<?php } ?>

  </tbody>
</table>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){
    $('#smsTable').DataTable();
});


</script>




    


<!-- <script>
	$(document).on('click', '.viewBtn', function(e){
        e.preventDefault(); // Prevent default behavior
        
    
        $('#modalMobile').val($(this).data('mobile'));
        $('#modalSmsType').val($(this).data('smstype'));
        $('#smsVariableBody').html('');

        
        $.post("<php echo  scs_index('Report/getSmsVariables')?>",
            {
                id: $(this).data('id')
            },
            function(res){
                if(res) {
                    var i = 1;
                    $.each(res, function(k, v){
                        $('#smsVariableBody').append(
                            '<tr>'+
                            '<td>'+ i++ +'</td>'+
                            '<td>'+ (v.variable || '') +'</td>'+
                            '<td>'+ (v.smsvalue || '') +'</td>'+
                            '</tr>'
                        );
                    });

                    // Show modal
                    $('#smsModal').modal('show');
                } else {
                    alert('No data found');
                }
            }, 'json')
            .fail(function(){
                alert('Error loading SMS details');
            });
    });
</script> -->

</div>
<?php endif; ?>

<!-- MODAL -->
<div class="modal fade" id="smsModal">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4>SMS Details</h4>
        <button class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">
        <div class="row">
          <div class="col-md-6">
            <label>Mobile No</label>
            <input type="text" id="modalMobile" class="form-control" readonly>
          </div>
          <div class="col-md-6">
            <label>SMS Type</label>
            <input type="text" id="modalSmsType" class="form-control" readonly>
          </div>
        </div>

        <br>

        <table class="table table-bordered">
          <thead>
            <tr>
              <th>S.No</th>
              <th>Variable</th>
              <th>SMS Value</th>
            </tr>
          </thead>
          <tbody id="smsVariableBody"></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php
$this->pfrm->FrmFoot();
$this->pweb->wfoot();
$this->pcss->wjs($F_Ctrl);
$this->licscript->LicenPopUp($this->Myclass);
$this->licscript->LicFooter();
?>



<script>
$(document).ready(function() {

    $(document).on('click', '.viewBtn', function(e) {
        e.preventDefault();

        let msgId   = $(this).data('id');
        let mobile  = $(this).data('mobile');
        let smstype = $(this).data('smstype');

        $('#modalMobile').val(mobile);
        $('#modalSmsType').val(smstype);
        $('#smsVariableBody').html('');

        $('#smsModal').modal('show');

        // AJAX call
        // $.ajax({
        //     url: "<php echo scs_index('Report/getSmsVariables') ?>",
        //     type: "POST",
        //     dataType: "json",
        //     data: { id: msgId },
        //     success: function(res) {
        //         console.log(res); // Debug

        //         if (res && res.length > 0) {
        //             let i = 1;
        //             $.each(res, function(k, v) {
        //                 $('#smsVariableBody').append(
        //                     '<tr>' +
        //                     '<td>' + i++ + '</td>' +
        //                     '<td>' + (v.variable || '') + '</td>' +
        //                     '<td>' + (v.smsvalue || '') + '</td>' +
        //                     '</tr>'
        //                 );
        //             });
        //         } else {
        //             $('#smsVariableBody').html(
        //                 '<tr><td colspan="3" class="text-center">No data found</td></tr>'
        //             );
        //         }
        //     },
        //     error: function(xhr) {
        //         console.error(xhr.responseText);
        //         alert('Error loading SMS variables');
        //     }
        // });

    });

});
</script>

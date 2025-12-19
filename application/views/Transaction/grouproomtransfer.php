<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$this->pweb->phead();
$this->pcss->wcss();
$this->pweb->wtop();
$this->pweb->sidebar_style();
$this->pweb->wheader($this->Menu,$this->session);
$this->pweb->menu($this->Menu,$this->session);
$this->pweb->Cheader('Report','');
$this->pfrm->FrmHead6('Report / ',$F_Class."/".$F_Ctrl,$F_Class."/".$F_Ctrl."_View");
?>

<style>
    .form-container {
        max-width: 400px;
        height:230px;
        margin: 20px auto;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }
    
    .form-header {
      
        color: #0057b7;
        padding: 10px;
        text-align: center;
    }
    
    .form-title {
        font-size: 24px;
        font-weight: bold;
    }
    



#procbtn {
    width: 120px;           
    display: block;
    margin: 0 auto;            
    padding: 8px 12px;        
}

    .form-body {
        padding: 30px;
    }
    
    .input-group {
        margin-bottom: 25px;
    }
    
    label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #495057;
        font-size: 14px;
    }
    

select {
    width: 150px;             
    padding: 8px 12px;       
    border: 1px solid #ced4da;
    border-radius: 4px;
    font-size: 14px;         
    background: white;
    display: block;
    margin: 0 auto 20px auto; 
}
    
    select:focus {
        outline: none;
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }
    
    .btn {
   
        transition: all 0.3s; */
    }
    
    .btn-primary {
        background: #007bff;
        color: white;
        width: 100%;
    }
    
    .btn-primary:hover {
        background: #0056b3;
    }
    
    .btn-secondary {
        background: #6c757d;
        color: white;
    }
    
    .btn-secondary:hover {
        background: #545b62;
    }
    
    .modal-overlay {
    display: none;               
    position: fixed;
    top: 0;                        
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5); 
    z-index: 1000;

    display: flex;              
    justify-content: center;      
    align-items: center;        
}

.modal-content {
    background: white;
    border-radius: 8px;
    width: 90%;
    max-width: 500px;
    max-height: 80vh;
    overflow-y: auto;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
    padding: 20px;                
    position: relative;           
    animation: dropBounce 0.6s ease forwards;
}


@keyframes dropBounce {
    0% {
        opacity: 0;
        transform: translateY(-300px);
    }
    60% {
        opacity: 1;
        transform: translateY(30px);
    }
    80% {
        transform: translateY(-10px);
    }
    100% {
        transform: translateY(0);
    }
}


    

    
    .modal-header {
        background: #2c3e50;
        color: white;
        padding: 20px;
        border-radius: 8px 8px 0 0;
    }
    
    .modal-title {
        font-size: 20px;
        font-weight: bold;
        margin: 0;
    }
    
    .modal-body {
        padding: 25px;
    }
    
    .transfer-options {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 20px;
    }
    
    .option-item {
        display: flex;
        align-items: center;
        padding: 15px;
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .option-item:hover {
        background: #e9ecef;
        border-color: #007bff;
    }
    
    .option-item input[type="radio"] {
        margin-right: 12px;
        width: 18px;
        height: 18px;
    }
    
    .option-item label {
        color: #333;
        cursor: pointer;
        margin: 0;
        flex: 1;
    }
    
    .option-details {
        display: none;
        margin-top: 15px;
        padding: 15px;
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        animation: fadeIn 0.3s ease;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    .option-inputs {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    
    .room-info {
        background: white;
        padding: 15px;
        border-radius: 4px;
        border: 1px solid #e9ecef;
        margin-top: 10px;
    }
    
    .room-info p {
        margin: 5px 0;
        font-size: 14px;
        color: #555;
    }
    
    .room-info strong {
        color: #333;
        margin-right: 5px;
    }
    
    .modal-footer {
        padding: 20px;
        background: #f8f9fa;
        border-top: 1px solid #dee2e6;
        border-radius: 0 0 8px 8px;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }
    
    .close-btn {
        position: absolute;
        top: 28px;
        right: 15px;
        background: none;
        border: none;
        color: white;
        font-size: 35px;
        cursor: pointer;
        padding: 0;
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .close-btn:hover {
        opacity: 0.8;
    }
    
    .info-message {
        margin-top: 15px;
        padding: 10px;
        background: #e7f3ff;
        border: 1px solid #b3d7ff;
        border-radius: 4px;
        color: #0066cc;
       
    }
</style>

<div class="form-container">
    <div class="form-header" style="margin-top:5px;">
        <div class="form-title">Group Room Transfer</div>
    </div>
    
    <?php
$sel = "SELECT rs.Roomid, mr.RoomNo 
        FROM mas_room mr
        INNER JOIN Room_status rs ON rs.Roomid = mr.Room_Id 
        WHERE rs.status = 'Y'";
$rooms = $this->db->query($sel)->result_array();
?>

<div class="form-container">
    <form style="margin-top:20px;">
        <label class="text-center">Select Room</label>
        <select id="roomSelect">
            <option value="">-- Select Room --</option>
            <?php foreach($rooms as $r){ ?>
                <option value="<?= $r['Roomid'] ?>"><?= $r['RoomNo'] ?></option>
            <?php } ?>
        </select>

        <div style="width: 100%; display: flex; justify-content: center; margin-top: 20px;">
    <button type="button" id="proceedBtn" class="btn btn-primary" style="width: 120px;">Proceed</button>
</div>

    </form>
</div>

<!-- MODAL -->
<div class="modal-overlay" id="transferModal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Select Transfer Option</h3>
            <button class="close-btn" id="closeModal">&times;</button>
        </div>

        <div class="modal-body">
            <div id="modalBody"></div>
        </div>

        <div class="modal-footer">
            <button class="btn btn-secondary" id="cancelTransfer">Cancel</button>
            <button class="btn btn-primary" id="confirmTransfer">Submit</button>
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
    document.addEventListener('DOMContentLoaded', function() {
        const roomSelect = document.getElementById('roomSelect');
        const proceedBtn = document.getElementById('proceedBtn');
        const transferModal = document.getElementById('transferModal');
        const closeModal = document.getElementById('closeModal');
        const cancelTransfer = document.getElementById('cancelTransfer');
        const confirmTransfer = document.getElementById('confirmTransfer');
        const roomInfo = document.getElementById('roomInfo');
        
        // Room data for demonstration
        const roomData = {
            '101': { number: '101', guest: 'John Doe', type: 'normal', group: null },
            '102': { number: '102', guest: 'Jane Smith', type: 'normal', group: null },
            '201': { number: '201', guest: 'Conference Guest', type: 'group', group: 'G001' },
            '202': { number: '202', guest: 'Conference Guest', type: 'group', group: 'G001' },
            '301': { number: '301', guest: 'Quick Check-in Guest', type: 'quick', group: null },
            '302': { number: '302', guest: 'Quick Check-in Guest', type: 'quick', group: null }
        };
        
        // Open modal when proceed button is clicked
        proceedBtn.addEventListener('click', function() {
            const selectedRoom = roomSelect.value;
            
            if (!selectedRoom) {
                alert('Please select a room first.');
                return;
            }
            
            // Display room information
            const room = roomData[selectedRoom] || { 
                number: selectedRoom, 
                guest: 'Guest Name', 
                type: 'normal',
                group: null 
            };
            
            roomInfo.innerHTML = `
                <p><strong>Room No:</strong> ${room.number}</p>
                <p><strong>Guest Name:</strong> ${room.guest}</p>
                <p><strong>Type:</strong> ${room.type.charAt(0).toUpperCase() + room.type.slice(1)} Check-in</p>
                ${room.group ? `<p><strong>Current Group:</strong> ${room.group}</p>` : ''}
            `;
            roomInfo.style.display = 'block';
            
            // Show modal
            transferModal.style.display = 'flex';
        });
        
        // Close modal
        closeModal.addEventListener('click', function() {
            transferModal.style.display = 'none';
        });
        
        cancelTransfer.addEventListener('click', function() {
            transferModal.style.display = 'none';
        });
        
        // Close modal when clicking outside
        transferModal.addEventListener('click', function(e) {
            if (e.target === transferModal) {
                transferModal.style.display = 'none';
            }
        });
        
        // Radio button change handler
        const radioButtons = document.querySelectorAll('input[name="transferOption"]');
        radioButtons.forEach(radio => {
            radio.addEventListener('change', function() {
                // Hide all option details
                document.querySelectorAll('.option-details').forEach(detail => {
                    detail.style.display = 'none';
                });
                
                // Show selected option details
                if (this.checked) {
                    const detailsId = `option${this.value}-details`;
                    const details = document.getElementById(detailsId);
                    if (details) {
                        details.style.display = 'block';
                    }
                }
            });
        });
        
        
     
        document.querySelectorAll('.option-item').forEach(item => {
            item.addEventListener('click', function(e) {
                if (e.target.type !== 'radio' && e.target.tagName !== 'LABEL') {
                    const radio = this.querySelector('input[type="radio"]');
                    radio.checked = true;
                    radio.dispatchEvent(new Event('change'));
                }
            });
        });
    });
</script>










<script>

$('#proceedBtn').on('click', function(){

    var room = $('#roomSelect').val();
    if(room === ''){
        alert('Select a room');
        return;
    }

    $.ajax({
        type:'POST',
        url:'<?php echo scs_index; ?>Transaction/getroomdetails/',
        data:{ room:room },
        dataType:'json',
        success:function(res){

            if(!res || res.length === 0){
                alert('No data found');
                return;
            }

            var grpcheckin = res[0].grpcheckin;
            var roomno = res[0].grpcheckin;


            $('#modalBody').empty();
            var roomno = res[0].roomno; 
            var roomid = res[0].roomid; 

$('#modalBody').empty();



if (res[0].grpcheckin != '1') {

    var optionsHtml = '<option value="">-- Select Room --</option>';

    for (var i = 0; i < roomno.length; i++) {
        optionsHtml += `<option value="${roomid[i]}">${roomno[i]}</option>`;
    }

    $('#modalBody').append(`
        <div class="option-item">
            <input type="radio" name="transferOption" id="tans1" value="1"> Link
        </div>
        <div class="option-details" id="option1-details">
            <label>Select Group</label>
            <select id="destGroup1">
                ${optionsHtml}
            </select>
        </div>
        <input type="text" value = "${room}" id="fromroom">
    `);
}


           
        if(grpcheckin == '1'){
                $('#modalBody').append(`
                    <div class="option-item">
                        <input type="radio" name="transferOption" id="tans2" value="2"> D-Link
                    </div>
                    <input type="text" value = "${room}" id="fromroom">
                `);
                
           
            }

            $('#transferModal').fadeIn();
        }
    });
});

$(document).on('change','input[name="transferOption"]',function(){
    $('.option-details').hide();
    if(this.value == 1){
        $('#option1-details').show();
    }
});

$('#confirmTransfer').on('click', function() {
    var roomid = $('#destGroup1').val();
    var fromroomid = $('#fromroom').val();

    var transferType = $('input[name="transferOption"]:checked').val();

    if(!transferType){
        alert('Select transfer option');
        return;
    }

    // if(!roomid){
    //     alert('Select a room');
    //     return;
    // }

   if(transferType == '1') {
    $.ajax({
        type: 'POST',
        url: '<?php echo scs_index; ?>Transaction/mergerooms/',
        data: {
            roomid: roomid,
            fromroomid: fromroomid,
          
        },
        success: function(res) {
           if(res == 'Success'){
            swal("Success", data.msg, "success").then(function(){
                    location.reload();
                });
           } else{
            swal("Error", data.msg, "error").then(function(){
                    location.reload();
                });
           }
        },
        error: function(err){
            swal("Error", data.msg, "error").then(function(){
                    location.reload();
                });
        }
    });
} else {
    $.ajax({
        type: 'POST',
        url: '<?php echo scs_index; ?>Transaction/demergerooms/',
        data: {
            fromroomid: fromroomid
        },
        success: function(res) {
            if(res == 'Success'){
            swal("Success", data.msg, "success").then(function(){
                    location.reload();
                });
           } else{
            swal("Error", data.msg, "error").then(function(){
                    location.reload();
                });
           }
        },
        error: function(err){
            swal("Error", data.msg, "error").then(function(){
                    location.reload();
                });
        }
    });
}
});


/* CLOSE */
$('#closeModal, #cancelTransfer').on('click', function(){
    $('#transferModal').fadeOut();
});
</script>

<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$this->pweb->phead();
$this->pcss->wcss();
$this->pweb->wtop();
$this->pweb->sidebar_style();
$this->pweb->wheader($this->Menu,$this->session);
$this->pweb->menu($this->Menu,$this->session);
$this->pweb->Cheader('Configurations','SmsUsers');
$this->pfrm->FrmHead1('Configurations / SmsUsers',$F_Class."/".$F_Ctrl,$F_Class."/".$F_Ctrl."_View");

 
?>

<style>
/* Toggle Switch */
.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 24px;
}
.switch input {
  opacity: 0;
  width: 0;
  height: 0;
}
.slider {
  position: absolute;
  cursor: pointer;
  top: 0; left: 0; right: 0; bottom: 0;
  background-color: #ccc;
  transition: .4s;
  border-radius: 24px;
}
.slider:before {
  position: absolute;
  content: "";
  height: 18px;
  width: 18px;
  left: 3px;
  bottom: 3px;
  background-color: white;
  transition: .4s;
  border-radius: 50%;
}
input:checked + .slider {
  background-color: #28a745;
}
input:checked + .slider:before {
  transform: translateX(26px);
}

.form-control{
  width:400px;
}


</style>

<div class="col-sm-12">
  <div class="the-box F_ram">
    <fieldset>
      <input type="hidden" name="idv" value="<?php echo @$smsuserid; ?>">

      <table class="FrmTable T-4" style="width:100%; border-collapse: collapse;">
        <tr>
          <td class="F_val" style="width:30%; text-align:right; vertical-align:middle;">User Name</td>
          <td style="width:70%;">
            <input type="text" placeholder="User Name" id="Username" name="Username" value="<?php echo @$smsusername; ?>" class="scs-ctrl form-control"/>
            <div class="Username"></div>
          </td>
        </tr>

        <tr>
          <td class="F_val" style="text-align:right; vertical-align:middle;">Mobile Number</td>
          <td>
            <input type="text" placeholder="Mobile Number" id="mobile" onchange="mobileCheck();" maxlength="10" minlength="10" name="mobile" value="<?php echo @$mobileno; ?>" class="scs-ctrl form-control" oninput="this.value = this.value.replace(/[^0-9]/g, '');"/>
            <div class="mobile"></div>
            <small>(Excluding Country Code)</small>
          </td>
        </tr>

        <tr>
          <td class="F_val" style="text-align:right; vertical-align:middle;">In Active</td>
          <td>
            <input type="hidden" value="500" name="type" id="type">
            <select name="InActive" id="InActive" class="scs-ctrl form-control">
              <option value="0">No</option>
              <option value="1">Yes</option>
            </select>
            <div class="InActive"></div>
          </td>
        </tr>

        <tr>
  <td class="F_val" style="text-align:right; vertical-align:middle;">Enable Check-in SMS</td>
  <td>
   
    <input type="hidden" name="md_checkin_sms" value="0">

    <label class="switch">
      <input type="checkbox" name="md_checkin_sms" value="1" <?php echo (!empty($checkin) && $checkin == 1) ? 'checked' : ''; ?>>
      <span class="slider"></span>
    </label>
  </td>
</tr>


        
        <tr>
          <td class="F_val" style="text-align:right; vertical-align:middle;">Enable Check-Out SMS</td>
          <td>
    <input type="hidden" name="md_checkout_sms" value="0">

           
            <label class="switch">
            <input type="checkbox" name="md_checkout_sms" value="1" <?php echo (!empty($checkout) && $checkout == 1) ? 'checked' : ''; ?>>
              <span class="slider"></span>
            </label>
          </td>
        </tr>

        
        <tr>
          <td class="F_val" style="text-align:right; vertical-align:middle;">Enable Room Transfer</td>
          <td>
    <input type="hidden" name="md_roomswap_sms" value="0">
        
            <label class="switch">
            <input type="checkbox" name="md_roomswap_sms" value="1" <?php echo (!empty($roomswap) && $roomswap == 1) ? 'checked' : ''; ?>>
              <span class="slider"></span>
            </label>
          </td>
        </tr>

        <tr>
          <td class="F_val" style="text-align:right; vertical-align:middle;">Enable Reservation </td>
          <td>
    <input type="hidden" name="md_reservation_sms" value="0">
        
            <label class="switch">
            <input type="checkbox" name="md_reservation_sms" value="1" <?php echo (!empty($reserve) && $reserve == 1) ? 'checked' : ''; ?>>
              <span class="slider"></span>
            </label>
          </td>
        </tr>

        <tr>
          <td></td>
          <td>
            <input type="button" class="btn btn-success btn-sm" id="EXEC" name="EXEC" value="<?php echo $BUT; ?>"/>
          </td>
        </tr>
      </table>
    </fieldset>
  </div>
</div>

<?php
$this->pfrm->FrmFoot();
$this->pweb->wfoot();
$this->pcss->wjs($F_Ctrl);
$this->licscript->LicenPopUp($this->Myclass);
$this->licscript->LicFooter();
?>

<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

 $(document).ready(function(e) {
    
	$('#InActive').val(<?php echo @$InActive; ?>);
	
});

const mobileCheck = () =>{
    
    a = document.getElementById('mobile').value;
    if(Number(a.length) < 10){
        var msg = 'Enter a valid mobile number';
        return alert(msg);
    }
}





 </script>

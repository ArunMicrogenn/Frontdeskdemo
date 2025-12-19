<?php
defined('BASEPATH') or exit('No direct script access allowed');
$this->pweb->phead();
$this->pcss->wcss();
$this->pweb->wtop();
$this->pweb->sidebar_style();
$this->pweb->wheader($this->Menu, $this->session);
$this->pweb->menu($this->Menu, $this->session);
$this->pweb->Cheader('Setting', 'Fo Settings');
$this->pfrm->FrmHead3('Setting / Fo Settings', $F_Class . "/" . $F_Ctrl, $F_Class . "/" . $F_Ctrl . "_View");

?>

<style>
  .not-active {
    display: none;
  }

  .is-active {
    display: block;
  }

  .tab-bar {
    /* background-color:#0057b7; */
    padding: 6px;
  }

  .tab-bar>a {
    color: black;
    margin-right: 10px;
  }

  .tab-active {
    background-color: #0057b7;
    color: #fff;
  }

  #tab-head {
    background-color: #A9A9A9;
  }

  .textColor {
    color: white;
  }

  /* Tab Style */
  .tab-container {
    display: flex;
    gap: 8px;
    margin-bottom: 12px;
  }

  .tab-btn {
    padding: 8px 16px;
    background: #e8e8e8;
    border-radius: 4px;
    cursor: pointer;
    transition: 0.3s;
    border: 1px solid #d0d0d0;
    font-weight: 600;
    font-size: 14px;
  }

  .tab-btn.active {
    background: #4d79ff;
    color: white;
    border-color: #4d79ff;
  }

  /* Panel */
  .sms-panel {
    padding: 12px;
    background: #fafbff;
    border: 1px solid #dfe3ee;
    border-radius: 4px;
    display: none;
    margin-top: 8px;
  }

  .title {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 10px;
    color: #333;
  }

  /* Grid layout for toggle rows - COMPACT VERSION */
  .toggle-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr); /* 4 items per row */
    gap: 20px;
    margin-bottom: 12px;
  }

  .toggle-row {
    background: #ffffff;
    border: 1px solid #d1d1d1; /* Decreased from #ddd to make it lighter */
    padding: 10px 12px; /* Reduced padding */
    border-radius: 4px; 
    display: flex;
    align-items: center;
    gap: 20px; 
    transition: 0.2s;
    min-height: 50px; /* Reduced height */
    font-size: 13px; /* Smaller font */
  }

  .toggle-row:hover {
    background: #eef3ff;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1); /* Smaller shadow */
    border-color: #b0b0b0; /* Slightly darker border on hover */
  }

  .toggle-row input[type="checkbox"] {
    width: 16px; /* Smaller checkbox */
    height: 16px; /* Smaller checkbox */
    cursor: pointer;
    min-width: 16px; /* Prevent shrinking */
  }

  /* Responsive adjustments */
  @media (max-width: 1200px) {
    .toggle-grid {
      grid-template-columns: repeat(3, 1fr);
      gap: 8px;
    }
    .toggle-row {
      padding: 9px 10px;
      min-height: 48px;
    }
  }

  @media (max-width: 768px) {
    .toggle-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 8px;
    }
    .toggle-row {
      padding: 8px 10px;
      min-height: 46px;
      font-size: 12px;
    }
  }

  @media (max-width: 480px) {
    .toggle-grid {
      grid-template-columns: 1fr;
      gap: 6px;
    }
    .toggle-row {
      padding: 8px;
      min-height: 44px;
    }
  }


  .text-muted {
    margin-bottom: 10px;
  }
  
  #iswhatsapp {
    width: 16px;
    height: 16px;
    margin-right: 6px;
  }


  .switch {
    position: relative;
    display: inline-block;
    width: 55px;
    height: 28px;
}

.switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #ccc;
    transition: .4s;
    border-radius: 30px;
}

.slider:before {
    position: absolute;
    content: "";
    height: 22px;
    width: 22px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: .4s;
    border-radius: 50%;
}

input:checked + .slider {
    background-color: blue;
}

input:checked + .slider:before {
    transform: translateX(26px);
}
</style>

<?php
$sql = "select * from  ExtraOption";
$exe = $this->db->query($sql);
foreach ($exe->result_array() as $row) {
   $smsaftngtaudt =  $row['enablesmsoccafternightaudit'];
   $enableguestcheckinsms =  $row['enableguestcheckinsms'];
   $enableguestcheckoutsms =  $row['enableguestcheckoutsms'];
   $enableguestadvancesms =  $row['enableguestadvancesms'];
   $enableguestreservesms =  $row['enableguestreservesms'];
   $enablemdcheckinsms =  $row['enablemdcheckinsms'];
   $enablemdcheckoutsms =  $row['enablemdcheckoutsms'];
   $enablemdadvancesms =  $row['enablemdadvancesms'];
   $enablemdreservesms =  $row['enablemdreservesms'];
   $whatsapphotelcode =  $row['whatsapphotelcode'];
   $iswhatsapp   = $row['enablewhatsappsms'];

}
?>
</div>

<div class="col-sm-12 " style="margin-top:5px;">
  <div class="row">
    <div class="col-sm-2">
      <div class="card text-center tab-active" id="tab1-div" style="padding:4px;">
        <a href="#tab1-panel" id="tab1-anchor" class="tab-active text-muted tab" style="padding:2px;" onclick="activeChange(1)">Whatsapp SMS</a>
      </div>
    </div>
   

    <!-- <div class="col-sm-2 mt-5" style="margin-top:10px;">
      <div class="card text-center mt-5"   id="tab8-div" style="padding:4px;">
        <a href="#tab-panel" class="text-muted tab mt-5" id="tab8-anchor" style="padding:2px;" onclick="activeChange(7)">Power</a>
      </div>
    </div> -->
    
  </div>
</div>
<div class="col-sm-12 card text-muted " style="margin-top:10px; padding:5px; border:none;min-height:200px">
  <div id="tab1-panel" class="is-active table-responsive" style="color:black; border:none;">


<?php   $mshot = "select Company from mas_hotel"; 

$msexe = $this->db->query($mshot)->row_array(); ?>


  <input type="hidden" id="companyName" value="<?php echo $msexe['Company']; ?>">
  




    <div class="text-muted" style="margin-bottom: 12px;">
    <input type="checkbox" id="iswhatsapp" value="1" <?= ($iswhatsapp == 1) ? "checked" : "" ?>>
    Enable / Disable Whatsapp Sms
</div>


<div class="mb-3" id="wraps">
    <form id="power-form" style="margin-top:30px; display: <?php echo ($iswhatsapp == 1) ? "checked" : ""; ?>;">

        <label class="form-label">WhatsApp Hotel Code</label>

        <div class="toggle-wrapper">
            <label class="switch">
                <input type="checkbox" id="hotelToggle"
                    <?php echo !empty($whatsapphotelcode) ? 'checked' : ''; ?>>
                <span class="slider"></span>
            </label>
            <span class="toggle-text">Enable</span>
        </div>

        <div id="codeWrapper" style="margin-top:8px; font-weight:bold; display:<?php echo !empty($whatsapphotelcode) ? 'block' : 'none'; ?>">
            <input type="text" id="showCode" name="showCode"
                   placeholder="Enter password"
                   value="<?php echo $whatsapphotelcode ?>"
                   class="form-control" style="width: 300px;" readonly>
        </div>

    </form>
</div>


<div id="cont"  style="display:none;margin-top:20px;">

    <!-- TAB BUTTONS -->
    <div class="tab-container">
        <div class="tab-btn active" data-tab="guestPanel">Guest WhatsApp</div>
        <div class="tab-btn" data-tab="mdPanel">MD WhatsApp</div>
    </div>

    <!-- GUEST PANEL -->
   <!-- GUEST PANEL -->
<div id="guestPanel" class="sms-panel ">
    <div class="title">Guest WhatsApp Messages</div>
    <div class="toggle-grid">
        <div class="toggle-row">
            <input type="checkbox" id="guest_checkin_sms" <?php if ($enableguestcheckinsms == 1) {
        echo "checked";
      } ?>>
            Enable / Disable Checkin SMS
        </div>

        <div class="toggle-row">
            <input type="checkbox" id="guest_checkout_sms" <?php if ($enableguestcheckoutsms == 1) {
        echo "checked";
      } ?>>
            Enable / Disable Checkout SMS
        </div>

        <div class="toggle-row">
            <input type="checkbox" id="guest_advance_sms">
            Enable / Disable Advance SMS
        </div>

        <div class="toggle-row">
            <input type="checkbox" id="guest_reserve_sms">
            Enable / Disable Reserve SMS
        </div>
    </div>
</div>

<!-- MD PANEL -->
<div id="mdPanel" class="sms-panel" style="display:none">
    <div class="title">MD WhatsApp Messages</div>
    <div class="toggle-grid">
        <div class="toggle-row">
            <input type="checkbox" id="md_checkin_sms" <?php if ($enablemdcheckinsms == 1) {
        echo "checked";
      } ?>>
            Enable / Disable Checkin SMS
        </div>

        <div class="toggle-row">
            <input type="checkbox" id="md_checkout_sms" <?php if ($enablemdcheckoutsms == 1) {
        echo "checked";
      } ?>>
            Enable / Disable Checkout SMS
        </div>

        <div class="toggle-row">
            <input type="checkbox" id="md_advance_sms">
            Enable / Disable Advance SMS
        </div>

        <div class="toggle-row">
            <input type="checkbox" id="md_reserve_sms" >
            Enable / Disable Reserve SMS
        </div>

        <div class="toggle-row">
            <input type="checkbox" id="md_sms_afternight" <?php if ($smsaftngtaudt == 1) {
        echo "checked";
      } ?>>
            Enable / Disable Occupancy Sms After night Audit 
        </div>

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
  let tab =document.querySelectorAll('.tab');
  tabCount = tab.length;

  const activeChange = (a) =>{

    for(i = 1; i<= tabCount; i++){
      if(a != i){
      document.getElementById('tab'+(i)+'-div').removeAttribute('class', 'tab-active')
      document.getElementById('tab'+(i)+'-anchor').removeAttribute('class', 'tab-active')
      document.getElementById('tab'+(i)+'-div').setAttribute('class', 'card text-center ');
      document.getElementById('tab'+(i)+'-anchor').setAttribute('class', 'text-muted tab')
      document.getElementById('tab'+(i)+'-panel').removeAttribute('class','is-active table-responsive');
      document.getElementById('tab'+(i)+'-panel').setAttribute('class','not-active table-responsive');
      }
    }
    document.getElementById('tab'+(a)+'-div').setAttribute('class', 'card text-center tab-active');
    document.getElementById('tab'+(a)+'-anchor').setAttribute('class', 'text-muted tab tab-active')
    document.getElementById('tab'+a+'-panel').removeAttribute('class','not-active table-responsive');
    document.getElementById('tab'+a+'-panel').setAttribute('class','is-active table-responsive');
  }

</script>
<script>

let a = document.getElementById("guest_checkin_sms");
let b = document.getElementById("guest_checkout_sms");
let c = document.getElementById("guest_advance_sms");
let d = document.getElementById("guest_reserve_sms");

let e = document.getElementById("md_checkin_sms");
let f = document.getElementById("md_checkout_sms");
let g = document.getElementById("md_advance_sms");
let h = document.getElementById("md_reserve_sms");
let i = document.getElementById("md_sms_afternight");
let j = document.getElementById("iswhatsapp");


// guest_checkin_sms
// ---------------------
a.addEventListener("click", () => {


if (a.checked == true) {

    var val = 1;

  $.ajax({
    type: "POST",
    url: "<?php echo scs_index; ?>Setting/guest_checkin_sms",
    data: {
        val : val
    },
    success: function (html) {

        // alert(html);
     }
  });
} else {
    var val = 0;
  $.ajax({
    type: "POST",
    url: "<?php echo scs_index; ?>Setting/guest_checkin_sms",
    data: {
        val : val
    },
    success: function (html) { 

        // alert(html);

    }
  });
}

})



// guest_checkout_sms
// ---------------------
b.addEventListener("click", () => {


if (b.checked == true) {

    var val = 1;

  $.ajax({
    type: "POST",
    url: "<?php echo scs_index; ?>Setting/guest_checkout_sms",
    data: {
        val : val
    },
    success: function (html) {

        // alert(html);
     }
  });
} else {
    var val = 0;
  $.ajax({
    type: "POST",
    url: "<?php echo scs_index; ?>Setting/guest_checkout_sms",
    data: {
        val : val
    },
    success: function (html) { 

        // alert(html);

    }
  });
}

})



// guest_advance_sms
// ---------------------
c.addEventListener("click", () => {


if (c.checked == true) {

    var val = 1;

  $.ajax({
    type: "POST",
    url: "<?php echo scs_index; ?>Setting/guest_advance_sms",
    data: {
        val : val
    },
    success: function (html) {

        // alert(html);
     }
  });
} else {
    var val = 0;
  $.ajax({
    type: "POST",
    url: "<?php echo scs_index; ?>Setting/guest_advance_sms",
    data: {
        val : val
    },
    success: function (html) { 

        // alert(html);

    }
  });
}

})



// guest_reserve_sms
// ---------------------
d.addEventListener("click", () => {


if (d.checked == true) {

    var val = 1;

  $.ajax({
    type: "POST",
    url: "<?php echo scs_index; ?>Setting/guest_reserve_sms",
    data: {
        val : val
    },
    success: function (html) {

        // alert(html);
     }
  });
} else {
    var val = 0;
  $.ajax({
    type: "POST",
    url: "<?php echo scs_index; ?>Setting/guest_reserve_sms",
    data: {
        val : val
    },
    success: function (html) { 

        // alert(html);

    }
  });
}

})



// md_checkin_sms
// ---------------------
e.addEventListener("click", () => {


if (e.checked == true) {

    var val = 1;

  $.ajax({
    type: "POST",
    url: "<?php echo scs_index; ?>Setting/md_checkin_sms",
    data: {
        val : val
    },
    success: function (html) {

        // alert(html);
     }
  });
} else {
    var val = 0;
  $.ajax({
    type: "POST",
    url: "<?php echo scs_index; ?>Setting/md_checkin_sms",
    data: {
        val : val
    },
    success: function (html) { 

        // alert(html);

    }
  });
}

})



// md_checkout_sms
// ---------------------
f.addEventListener("click", () => {


if (f.checked == true) {

    var val = 1;

  $.ajax({
    type: "POST",
    url: "<?php echo scs_index; ?>Setting/md_checkout_sms",
    data: {
        val : val
    },
    success: function (html) {

        // alert(html);
     }
  });
} else {
    var val = 0;
  $.ajax({
    type: "POST",
    url: "<?php echo scs_index; ?>Setting/md_checkout_sms",
    data: {
        val : val
    },
    success: function (html) { 

        // alert(html);

    }
  });
}

})



// md_advance_sms
// ---------------------
g.addEventListener("click", () => {


if (g.checked == true) {

    var val = 1;

  $.ajax({
    type: "POST",
    url: "<?php echo scs_index; ?>Setting/md_advance_sms",
    data: {
        val : val
    },
    success: function (html) {

        // alert(html);
     }
  });
} else {
    var val = 0;
  $.ajax({
    type: "POST",
    url: "<?php echo scs_index; ?>Setting/md_advance_sms",
    data: {
        val : val
    },
    success: function (html) { 

        // alert(html);

    }
  });
}

})


// md_reserve_sms
// ---------------------
h.addEventListener("click", () => {


if (h.checked == true) {

    var val = 1;

  $.ajax({
    type: "POST",
    url: "<?php echo scs_index; ?>Setting/md_reserve_sms",
    data: {
        val : val
    },
    success: function (html) {

        // alert(html);
     }
  });
} else {
    var val = 0;
  $.ajax({
    type: "POST",
    url: "<?php echo scs_index; ?>Setting/md_reserve_sms",
    data: {
        val : val
    },
    success: function (html) { 

        // alert(html);

    }
  });
}
});





i.addEventListener("click", () => {


if (i.checked == true) {

   

    var val = 1;

  $.ajax({
    type: "POST",
    url: "<?php echo scs_index; ?>Setting/md_sms_afternight",
    data: {
        val : val
    },
    success: function (html) {

        // alert(html);
     }
  });
} else {
    var val = 0;
  $.ajax({
    type: "POST",
    url: "<?php echo scs_index; ?>Setting/md_sms_afternight",
    data: {
        val : val
    },
    success: function (html) { 

        // alert(html);

    }
  });
}

})



j.addEventListener("click", () => {


if (j.checked == true) {

   

    var val = 1;

  $.ajax({
    type: "POST",
    url: "<?php echo scs_index; ?>Setting/iswhatsapp",
    data: {
        val : val
    },
    success: function (html) {
        // $('#wraps').show();        

        // alert(html);
     }
  });
} else {
    var val = 0;
  $.ajax({
    type: "POST",
    url: "<?php echo scs_index; ?>Setting/iswhatsapp",
    data: {
        val : val
    },
    success: function (html) { 
        // $('#wraps').hide();        

        // alert(html);

    }
  });
}

})

</script>



<script>
 
    const tabs = document.querySelectorAll(".tab-btn");
    const panels = document.querySelectorAll(".sms-panel");

    tabs.forEach(tab => {
        tab.addEventListener("click", function () {

           
            tabs.forEach(t => t.classList.remove("active"));
            this.classList.add("active");
            
            panels.forEach(panel => panel.style.display = "none");

            document.getElementById(this.dataset.tab).style.display = "block";
        });
    });
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const mainToggle = document.getElementById("iswhatsapp");
    const cont = document.getElementById("cont");

    cont.style.display = mainToggle.checked ? "block" : "none";


    mainToggle.addEventListener("click", function () {
        cont.style.display = this.checked ? "block" : "none";
    });

    const tabs = document.querySelectorAll(".tab-btn");
    const panels = document.querySelectorAll(".sms-panel");

    tabs.forEach(tab => {
        tab.addEventListener("click", function () {

            tabs.forEach(t => t.classList.remove("active"));
            this.classList.add("active");

            panels.forEach(panel => panel.style.display = "none");

            document.getElementById(this.dataset.tab).style.display = "block";
        });
    });

});
</script>

<script>
$('#hotelToggle').change(function () {

    if (this.checked) {

        let company = $('#companyName').val().trim();
        let prefix = company.substring(0, 2).toUpperCase();
        let hotelcode = prefix + Math.floor(1000000000 + Math.random() * 9000000000);

        $.ajax({
            url: "<?php echo scs_index ?>Setting/inserthotelcode",
            type: "POST",
            data: { whatsapphotelcode: hotelcode },
            success: function(result) {
                if(result.trim() == 'success'){
                    $('#codeWrapper').show();        
                    $('#showCode').val(hotelcode);     
                } else {
                    $('#codeWrapper').hide();         
                    $('#showCode').val('');           
                }
            }
        });

    } else {
        $('#codeWrapper').hide();
        $('#showCode').val('');
    }

});
</script>



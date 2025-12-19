<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Configurations extends CI_Controller {

function __construct() {
        parent::__construct();
		$this->load->library('session');

		if (empty($this->session->userdata('POS'))) {
			echo '
			<!DOCTYPE html>
			<html>
			<head>
				<!-- Load SweetAlert v1 -->
				<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
			</head>
			<body>
				<script>
					swal("Session Expired", "Your session has ended. You will be logged out.", "warning")
					.then(() => {
						window.location.href = "' . scs_index . 'login/logout";
					});
				</script>
			</body>
			</html>';
			exit;
		}
         define('ActMenu','Reprint');
		$ci =& get_instance();
		$ci->router->class;  
		$ci->router->method; 
    }
	 
    public function SmsConfiguration($ID=-1,$BUT='SAVE')
	{
		$data=array('F_Class'=>'Configurations','F_Ctrl'=>'SmsConfiguration');
	    $this->load->view($data['F_Class'].'/'.$data['F_Ctrl'],$data);
		if($ID!=-1)
		{ 
			$REC=$this->Myclass->SmsConfiguration($ID);	
			$data=array_merge($data,$REC[0]);
		}
		
	}
	public function SmsConfiguration_Val()
	{ 
		$this->load->model('Configurations/SmsConfiguration');
		$this->SmsConfiguration->SmsConfiguration_Val();
	}
	public function SmsConfiguration_Edit($ID=-1,$BUT='SAVE')
	{
		$data=array('F_Class'=>'Configurations','F_Ctrl'=>'SmsConfiguration_Edit','ID'=>$ID,'BUT'=>$BUT);
		if($ID!=-1)
		{ 
			$REC=$this->Myclass->SmsConfiguration($ID);
			$data=array_merge($data,$REC[0]);
		}
		 
	    $this->load->view($data['F_Class'].'/'.$data['F_Ctrl'],$data);
	}

	// public function SmsUsers()
	// {
        
	// 	$data=array('F_Class'=>'Configurations','F_Ctrl'=>'SmsUsers');
	//     $this->load->view($data['F_Class'].'/'.$data['F_Ctrl'],$data);
		
	// }

	public function SmsUsers($ID=-1,$BUT='SAVE')
	{
		
		$data=array('F_Class'=>'Configurations','F_Ctrl'=>'SmsUsers','ID'=>$ID,'BUT'=>$BUT);
		if($ID!=-1)
		{ 
			$REC=$this->Myclass->Smsuser($ID);
			$data=array_merge($data,$REC[0]); 
		}
		 
	    $this->load->view($data['F_Class'].'/'.$data['F_Ctrl'],$data);
		
	}
	public function SmsUsers_Val()
	{ 
		$this->load->model('Configurations/SmsUsers');
		$this->SmsUsers->SmsUsers_Val();
	}
	public function SmsUsers_View()
	{
		$data=array('F_Class'=>'Configurations','F_Ctrl'=>'SmsUsers');
	    $this->load->view($data['F_Class'].'/'.$data['F_Ctrl']."_View",$data);
	
	}

	public function whatsappsms_report()
	{
		$data=array('F_Class'=>'Configurations','F_Ctrl'=>'whatsappsms_report');
	    $this->load->view($data['F_Class'].'/'.$data['F_Ctrl'],$data);
	}
    

	public function whatsappsms(){
		
		$data=array('F_Class'=>'Configurations','F_Ctrl'=>'whatssms');
	    $this->load->view($data['F_Class'].'/'.$data['F_Ctrl'],$data);
		
	}

	// public function get_template_headers()
	// {
	// 	$id = $this->input->post('id');
	
	// 	$sql = "SELECT Query FROM Mas_smstemplatetype WHERE stmpid = '".$id."'";
	// 	$row = $this->db->query($sql)->row_array();  
	
	// 	if (!$row) {
	// 		echo json_encode([]);
	// 		return;
	// 	}
	

	// 	// echo $row['Query'];
	// 	$query = $this->db->query($row['Query'])->row_array();

	// 	$headers = array_keys($query);
	
	// 	echo json_encode($headers);
	// }
	
	public function get_template_headers()
{
    $id = $this->input->post('id');

    $sql = "SELECT Query FROM Mas_smstemplatetype WHERE stmpid = '".$id."'";
    $row = $this->db->query($sql)->row_array();  

    if (!$row) {
        echo json_encode([]);
        return;
    }

  
    $query = $this->db->query($row['Query']);

    $headers = $query->list_fields();

    echo json_encode($headers);
}



public function savetemplate()
{
    $templateName  = $this->input->post('templateName');
    $templateType  = $this->input->post('templateType');
    $varField      = $this->input->post('varField');
    $varName       = $this->input->post('varName');
    $count         = $this->input->post('count');

    if (!$templateName || !$templateType) {
        echo json_encode(['status' => 'error', 'msg' => 'Required fields missing']);
        return;
    }

    
    $rows = [];
    for ($i = 0; $i < $count; $i++) {
        if (!empty($varField[$i]) && !empty($varName[$i])) {
            $rows[] = [
                'field' => $varField[$i],
                'name'  => intval($varName[$i])  
            ];
        }
    }


    usort($rows, function($a, $b) {
        return $a['name'] - $b['name'];
    });

    $sql  = "BEGIN TRY
                BEGIN TRANSACTION;

                INSERT INTO Mas_smstemplateval
                (templatetype, tempid, Selectquery, wherecondition, smstemplatename, smstemplatecnt)
                VALUES ('$templateType', '', '', '', '$templateName', '".count($rows)."');

                DECLARE @Siden INT = SCOPE_IDENTITY();
            ";

  
    foreach ($rows as $row) {
        $sql .= "
            INSERT INTO Mas_smstemplateval_det
            (smsvalid, variablename, variableval, groupno)
            VALUES (@Siden, '".$row['field']."', '".$row['name']."', '');
        ";
    }

    $sql .= "
                COMMIT TRANSACTION;
            END TRY
            BEGIN CATCH
                ROLLBACK TRANSACTION;
                SELECT ERROR_NUMBER() AS ErrorNumber, ERROR_MESSAGE() AS ErrorMessage;
            END CATCH;
    ";

    $result = $this->db->query($sql);

    echo json_encode([
        'status' => $result ? 'success' : 'error',
        'msg'    => $result ? 'Template Inserted successfully' : 'Insert failed'
    ]);
}




public function Editemplate($id)
{
    $data['id'] = $id; 

    $data['F_Class'] = 'Configurations';
    $data['F_Ctrl']  = 'edit_whatssms';

    $this->load->view($data['F_Class'].'/'.$data['F_Ctrl'], $data);
}


public function tempatelist(){
	$data=array('F_Class'=>'Configurations','F_Ctrl'=>'whatsapp_viewlist');
	$this->load->view($data['F_Class'].'/'.$data['F_Ctrl']."",$data);

}



public function updateTemplate(){

    $templateName  = $this->input->post('templateName');
    $templateType  = $this->input->post('templateType');
    $varField      = $this->input->post('varField');  
    $varName       = $this->input->post('varName');    
    $id            = $this->input->post('id');

    if (!$templateName || !$templateType) {
        echo json_encode(['status' => 'error', 'msg' => 'Required fields missing']);
        return;
    }

    $rows = [];
    for ($i = 0; $i < count($varField); $i++) {

        $field = trim($varField[$i] ?? "");
        $name  = trim($varName[$i] ?? "");

        if ($field !== "" && $name !== "") {
            $rows[] = [
                "field" => $field,
                "name"  => $name,
                "pos"   => (int)$name  // numeric position
            ];
        }
    }

    usort($rows, function($a, $b) {
        return $a['pos'] <=> $b['pos'];
    });

    $rowCount = count($rows);


    $sql  = "
    BEGIN TRY
        BEGIN TRANSACTION;

        UPDATE Mas_smstemplateval 
        SET templatetype     = '".$templateType."', 
            smstemplatename = '".$templateName."', 
            smstemplatecnt  = '".$rowCount."'
        WHERE smsvalid = '".$id."';

        DELETE FROM Mas_smstemplateval_det WHERE smsvalid = '".$id."';
    ";

   
    foreach ($rows as $r) {
        $sql .= "
            INSERT INTO Mas_smstemplateval_det
            (smsvalid, variablename, variableval, groupno)
            VALUES ('".$id."', '".$r['field']."', '".$r['name']."', '');
        ";
    }

    $sql .= "
        COMMIT TRANSACTION;
    END TRY
    BEGIN CATCH
        ROLLBACK TRANSACTION;
        SELECT ERROR_NUMBER() AS ErrorNumber, ERROR_MESSAGE() AS ErrorMessage;
    END CATCH;
    ";

    $result = $this->db->query($sql);

    if ($result) {
        echo json_encode(['status' => 'success', 'msg' => 'Template Updated successfully']);
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'Update failed']);
    }
}





	
}

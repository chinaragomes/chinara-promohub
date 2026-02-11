<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validation;
use App\Models\Customer;

class ClientController extends Controller
{

    public function index()
    {
        $this->authorize('staff');

        $model = new Customer();
        $customers = $model->all($_GET); // Pass search filters

        $this->view('admin.customers.index', ['customers' => $customers]);
    }

    public function create()
    {
        $this->authorize('staff');
        $this->view('admin.customers.create');
    }

    public function store()
    {
        $this->authorize('staff');

        // Verify CSRF token
        if (isset($_POST['csrf_token'])) {
            verify_csrf($_POST['csrf_token']);
        }

        // Validate required fields
        $required = ['name'];
        $errors = Validation::validateRequired($_POST, $required);
        
        if (!empty($errors)) {
            $this->view('admin.customers.create', ['errors' => $errors]);
            return;
        }

        // Validate email if provided
        if (!empty($_POST['email']) && !Validation::validateEmail($_POST['email'])) {
            $this->view('admin.customers.create', ['errors' => ['Email inválido.']]);
            return;
        }

        // Sanitize input data
        $data = [
            'name' => Validation::sanitizeString($_POST['name']),
            'phone' => !empty($_POST['phone']) ? Validation::sanitizeString($_POST['phone']) : null,
            'email' => !empty($_POST['email']) ? filter_var($_POST['email'], FILTER_SANITIZE_EMAIL) : null,
            'birth_date' => !empty($_POST['birth_date']) ? Validation::sanitizeString($_POST['birth_date']) : null,
            'cpf_cnpj' => !empty($_POST['cpf_cnpj']) ? Validation::sanitizeString($_POST['cpf_cnpj']) : null,
            'address' => !empty($_POST['address']) ? Validation::sanitizeString($_POST['address']) : null,
            'observations' => !empty($_POST['observations']) ? Validation::sanitizeString($_POST['observations']) : null,
            'tags' => !empty($_POST['tags']) ? Validation::sanitizeString($_POST['tags']) : null
        ];

        // Validate birth date if provided
        if (!empty($data['birth_date']) && !Validation::validateDate($data['birth_date'])) {
            $this->view('admin.customers.create', ['errors' => ['Data de nascimento inválida. Use o formato YYYY-MM-DD.']]);
            return;
        }

        $model = new Customer();
        $model->create($data, $_SESSION['user_id']);

        flash_success('Cliente cadastrado com sucesso!');
        $this->redirect('/clients');
    }

    public function edit($id)
    {
        $this->authorize('staff');
        $model = new Customer();
        $customer = $model->find($id);

        if (!$customer) {
            $this->redirect('/clients');
        }

        $this->view('admin.customers.edit', ['customer' => $customer]);
    }

    public function update($id)
    {
        $this->authorize('staff');

        // Verify CSRF token
        if (isset($_POST['csrf_token'])) {
            verify_csrf($_POST['csrf_token']);
        }

        $model = new Customer();
        $customer = $model->find($id);

        if (!$customer) {
            flash_error('Cliente não encontrado.');
            $this->redirect('/clients');
            return;
        }

        // Validate required fields
        $required = ['name'];
        $errors = Validation::validateRequired($_POST, $required);
        
        if (!empty($errors)) {
            $this->view('admin.customers.edit', ['customer' => $customer, 'errors' => $errors]);
            return;
        }

        // Validate email if provided
        if (!empty($_POST['email']) && !Validation::validateEmail($_POST['email'])) {
            $this->view('admin.customers.edit', ['customer' => $customer, 'errors' => ['Email inválido.']]);
            return;
        }

        // Sanitize input data
        $data = [
            'name' => Validation::sanitizeString($_POST['name']),
            'phone' => !empty($_POST['phone']) ? Validation::sanitizeString($_POST['phone']) : null,
            'email' => !empty($_POST['email']) ? filter_var($_POST['email'], FILTER_SANITIZE_EMAIL) : null,
            'birth_date' => !empty($_POST['birth_date']) ? Validation::sanitizeString($_POST['birth_date']) : null,
            'cpf_cnpj' => !empty($_POST['cpf_cnpj']) ? Validation::sanitizeString($_POST['cpf_cnpj']) : null,
            'address' => !empty($_POST['address']) ? Validation::sanitizeString($_POST['address']) : null,
            'observations' => !empty($_POST['observations']) ? Validation::sanitizeString($_POST['observations']) : null,
            'tags' => !empty($_POST['tags']) ? Validation::sanitizeString($_POST['tags']) : null
        ];

        // Validate birth date if provided
        if (!empty($data['birth_date']) && !Validation::validateDate($data['birth_date'])) {
            $this->view('admin.customers.edit', ['customer' => $customer, 'errors' => ['Data de nascimento inválida. Use o formato YYYY-MM-DD.']]);
            return;
        }

        $model->update($id, $data);
        flash_success('Cliente atualizado com sucesso!');
        $this->redirect('/clients');
    }
}

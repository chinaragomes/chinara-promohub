<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Validation;
use App\Models\Promotion;

class PromotionController extends Controller
{

    public function index()
    {
        $this->authorize('staff');
        $model = new Promotion();
        $promotions = $model->all($_GET);
        $this->view('admin.promotions.index', ['promotions' => $promotions]);
    }

    public function create()
    {
        $this->authorize('staff');
        $this->view('admin.promotions.create');
    }

    public function store()
    {
        $this->authorize('staff');

        // Verify CSRF token
        if (isset($_POST['csrf_token'])) {
            verify_csrf($_POST['csrf_token']);
        }

        // Validate required fields
        $required = ['title', 'start_date', 'end_date'];
        $errors = Validation::validateRequired($_POST, $required);
        
        if (!empty($errors)) {
            $this->view('admin.promotions.create', ['errors' => $errors]);
            return;
        }

        // Sanitize input data
        $data = [
            'title' => Validation::sanitizeString($_POST['title'] ?? ''),
            'description' => $_POST['description'] ?? '',
            'rules' => $_POST['rules'] ?? '',
            'start_date' => Validation::sanitizeString($_POST['start_date'] ?? ''),
            'end_date' => Validation::sanitizeString($_POST['end_date'] ?? ''),
            'status' => $_POST['status'] ?? 'draft',
            'is_highlighted' => isset($_POST['is_highlighted']),
            'is_public' => isset($_POST['is_public'])
        ];

        // Validate dates
        if (!Validation::validateDate($data['start_date']) || !Validation::validateDate($data['end_date'])) {
            $this->view('admin.promotions.create', ['errors' => ['Datas inválidas. Use o formato YYYY-MM-DD.']]);
            return;
        }

        if (strtotime($data['start_date']) > strtotime($data['end_date'])) {
            $this->view('admin.promotions.create', ['errors' => ['Data de início deve ser anterior à data de término.']]);
            return;
        }

        // Handle Image Upload with validation
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $validation = Validation::validateImage($_FILES['image']);
            
            if (!$validation['valid']) {
                $this->view('admin.promotions.create', ['errors' => [$validation['error']]]);
                return;
            }

            $uploadDir = UPLOAD_DIR;
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $filename = uniqid() . '-' . time() . '.' . $validation['extension'];
            $targetPath = $uploadDir . $filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $data['image_url'] = '/uploads/' . $filename;
            } else {
                $this->view('admin.promotions.create', ['errors' => ['Erro ao salvar a imagem.']]);
                return;
            }
        }

        // Generate Slug
        if (empty($_POST['slug'])) {
            $data['slug'] = $this->slugify($data['title']);
        }
        else {
            $data['slug'] = $this->slugify(Validation::sanitizeString($_POST['slug']));
        }

        // Ensure uniqueness
        $model = new Promotion();
        $originalSlug = $data['slug'];
        $counter = 1;
        while ($model->findBySlug($data['slug'])) {
            $data['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        $model->create($data, $_SESSION['user_id']);
        flash_success('Promoção criada com sucesso!');
        $this->redirect('/promotions');
    }

    public function edit($id)
    {
        $this->authorize('staff');
        $model = new Promotion();
        $promotion = $model->find($id);

        if (!$promotion) {
            $this->redirect('/promotions');
        }

        $this->view('admin.promotions.edit', ['promotion' => $promotion]);
    }

    public function update($id)
    {
        $this->authorize('staff');

        // Verify CSRF token
        if (isset($_POST['csrf_token'])) {
            verify_csrf($_POST['csrf_token']);
        }

        $model = new Promotion();
        $current = $model->find($id);

        if (!$current) {
            $this->redirect('/promotions?error=not_found');
            return;
        }

        // Validate required fields
        $required = ['title', 'start_date', 'end_date'];
        $errors = Validation::validateRequired($_POST, $required);
        
        if (!empty($errors)) {
            $this->view('admin.promotions.edit', ['promotion' => $current, 'errors' => $errors]);
            return;
        }

        // Sanitize input data
        $data = [
            'title' => Validation::sanitizeString($_POST['title'] ?? ''),
            'description' => $_POST['description'] ?? '',
            'rules' => $_POST['rules'] ?? '',
            'start_date' => Validation::sanitizeString($_POST['start_date'] ?? ''),
            'end_date' => Validation::sanitizeString($_POST['end_date'] ?? ''),
            'status' => $_POST['status'] ?? 'draft',
            'is_highlighted' => isset($_POST['is_highlighted']),
            'is_public' => isset($_POST['is_public'])
        ];

        // Validate dates
        if (!Validation::validateDate($data['start_date']) || !Validation::validateDate($data['end_date'])) {
            $this->view('admin.promotions.edit', ['promotion' => $current, 'errors' => ['Datas inválidas. Use o formato YYYY-MM-DD.']]);
            return;
        }

        if (strtotime($data['start_date']) > strtotime($data['end_date'])) {
            $this->view('admin.promotions.edit', ['promotion' => $current, 'errors' => ['Data de início deve ser anterior à data de término.']]);
            return;
        }

        // Handle Image Upload with validation
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $validation = Validation::validateImage($_FILES['image']);
            
            if (!$validation['valid']) {
                $this->view('admin.promotions.edit', ['promotion' => $current, 'errors' => [$validation['error']]]);
                return;
            }

            $uploadDir = UPLOAD_DIR;
            $filename = uniqid() . '-' . time() . '.' . $validation['extension'];
            $targetPath = $uploadDir . $filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                // Delete old image if exists
                if (!empty($current['image_url'])) {
                    $oldImagePath = __DIR__ . '/../../public' . $current['image_url'];
                    if (file_exists($oldImagePath)) {
                        @unlink($oldImagePath);
                    }
                }
                $data['image_url'] = '/uploads/' . $filename;
            } else {
                $this->view('admin.promotions.edit', ['promotion' => $current, 'errors' => ['Erro ao salvar a imagem.']]);
                return;
            }
        }
        else {
            $data['image_url'] = $current['image_url'];
        }

        // Slug update check
        if (empty($_POST['slug'])) {
            $data['slug'] = $this->slugify($data['title']);
        }
        else {
            $data['slug'] = $this->slugify(Validation::sanitizeString($_POST['slug']));
        }

        // Uniqueness check if slug changed
        if ($data['slug'] !== $current['slug']) {
            $originalSlug = $data['slug'];
            $counter = 1;
            while ($model->findBySlug($data['slug']) && $data['slug'] !== $current['slug']) {
                $data['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        $model->update($id, $data);
        flash_success('Promoção atualizada com sucesso!');
        $this->redirect('/promotions');
    }

    public function delete($id)
    {
        $this->authorize('staff');

        // Verify CSRF token (should be in POST body or header)
        if (isset($_POST['csrf_token'])) {
            verify_csrf($_POST['csrf_token']);
        }

        $model = new Promotion();
        $promotion = $model->find($id);

        if (!$promotion) {
            flash_error('Promoção não encontrada.');
            $this->redirect('/promotions');
            return;
        }

        // Soft delete: Update status to 'canceled' instead of hard delete
        // This preserves data integrity and allows recovery if needed
        $model->update($id, ['status' => 'canceled']);

        // Optionally delete image file
        if (!empty($promotion['image_url'])) {
            $imagePath = __DIR__ . '/../../public' . $promotion['image_url'];
            if (file_exists($imagePath)) {
                @unlink($imagePath);
            }
        }

        flash_success('Promoção removida com sucesso!');
        $this->redirect('/promotions');
    }

    private function slugify($text)
    {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);
        return $text ?: 'n-a';
    }
}

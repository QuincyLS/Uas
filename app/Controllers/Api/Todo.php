<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\TodoModel;
use CodeIgniter\API\ResponseTrait;

class Todo extends BaseController
{
    use ResponseTrait;

    protected TodoModel $todoModel;

    public function __construct()
    {
        $this->todoModel = new TodoModel();
    }

    public function index()
    {
        $userId  = session()->get('user_id');
        $keyword = $this->request->getGet('q');
        $status  = $this->request->getGet('status');

        return $this->respond([
            'status' => 'success',
            'data'   => $this->todoModel->searchForUser($userId, $keyword, $status),
        ]);
    }

    public function create()
    {
        $userId = session()->get('user_id');
        $data   = $this->request->getJSON(true) ?? $this->request->getPost();

        if (! $this->validateData($data, ['title' => 'required|min_length[3]|max_length[255]'])) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $id = $this->todoModel->insert([
            'user_id'     => $userId,
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'is_done'     => 0,
        ]);

        return $this->respondCreated([
            'status'  => 'success',
            'message' => 'Tugas berhasil ditambahkan.',
            'data'    => $this->todoModel->find($id),
        ]);
    }

    public function update($id = null)
    {
        $userId = session()->get('user_id');
        $todo   = $this->todoModel->findForUser((int) $id, $userId);

        if (! $todo) {
            return $this->failNotFound('Tugas tidak ditemukan.');
        }

        $data = $this->request->getJSON(true) ?? $this->request->getRawInput();

        if (! $this->validateData($data, ['title' => 'required|min_length[3]|max_length[255]'])) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $this->todoModel->update($id, [
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
        ]);

        return $this->respond([
            'status'  => 'success',
            'message' => 'Tugas berhasil diperbarui.',
            'data'    => $this->todoModel->find($id),
        ]);
    }

    public function toggle($id = null)
    {
        $userId = session()->get('user_id');
        $todo   = $this->todoModel->findForUser((int) $id, $userId);

        if (! $todo) {
            return $this->failNotFound('Tugas tidak ditemukan.');
        }

        $this->todoModel->update($id, ['is_done' => $todo['is_done'] ? 0 : 1]);

        return $this->respond(['status' => 'success', 'data' => $this->todoModel->find($id)]);
    }

    public function delete($id = null)
    {
        $userId = session()->get('user_id');
        $todo   = $this->todoModel->findForUser((int) $id, $userId);

        if (! $todo) {
            return $this->failNotFound('Tugas tidak ditemukan.');
        }

        $this->todoModel->delete($id);

        return $this->respond(['status' => 'success', 'message' => 'Tugas berhasil dihapus.']);
    }
}
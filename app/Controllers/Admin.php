<?php
namespace App\Controllers;
use App\Models\ArticleModel;
use App\Models\FeedbackModel;

class Admin extends BaseController {
    protected $articleModel;
    protected $feedbackModel;

    public function __construct() {
        $this->articleModel = new ArticleModel();
        $this->feedbackModel = new FeedbackModel();
        helper(['form', 'url']);
    }

    public function index() {
        $data = [
            'title' => 'Dashboard Admin',
            'article_count' => $this->articleModel->countAll(),
            'feedback_count' => $this->feedbackModel->countAll(),
            
            'recent_feedbacks' => $this->feedbackModel->orderBy('created_at', 'DESC')->findAll(10)
        ];
        return view('admin/dashboard', $data);
    }

    public function articles() {
        $data = [
            'title' => 'Daftar Artikel',
            'articles' => $this->articleModel->findAll()
        ];
        return view('admin/articles/index', $data);
    }

    public function create_article() {
        return view('admin/articles/form', ['title' => 'Tambah Artikel']);
    }

    public function save_article() {
        $rules = [
            'title' => 'required|min_length[5]',
            'status' => 'required|in_list[draft,published]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->articleModel->save([
            'id' => $this->request->getPost('id'), 
            'title' => $this->request->getPost('title'),
            'content' => $this->request->getPost('content'),
            'status' => $this->request->getPost('status')
        ]);

        session()->setFlashdata('success', 'Artikel berhasil disimpan!');
        return redirect()->to('/admin/articles');
    }

    public function edit_article($id) {
        $article = $this->articleModel->find($id);
        
        $data = [
            'title' => 'Edit Artikel',
            'article' => $article
        ];
        return view('admin/articles/form', $data);
    }

    public function delete_article($id) {
        $this->articleModel->delete($id);
        session()->setFlashdata('success', 'Artikel berhasil dihapus!');
        return redirect()->to('/admin/articles');
    }

    public function feedbacks() {
        $data = [
            'title' => 'Daftar Feedback',
            'feedbacks' => $this->feedbackModel->findAll()
        ];
        return view('admin/feedbacks/index', $data);
    }
}
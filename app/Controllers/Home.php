<?php
namespace App\Controllers;
use App\Models\FeedbackModel;
use App\Models\ArticleModel;

class Home extends BaseController
{
    protected $feedbackModel;
    protected $articleModel;

    public function __construct() {
        $this->feedbackModel = new FeedbackModel();
        $this->articleModel = new ArticleModel(); 
        helper(['form', 'url']);
    }

    
    public function index()
    {
        $data = [
            'articles' => $this->articleModel->where('status', 'published')
                                             ->orderBy('id', 'DESC')
                                             ->findAll()
        ];
        
        return view('public_home', $data); 
    } 
    
    public function feedback() {
        return view('feedback_form', ['title' => 'Kirim Feedback']);
    }

    public function save_feedback() {
        $rules = [
            'name' => 'required|min_length[3]',
            'email' => 'required|valid_email',
            'message' => 'required'
        ];

        $messages = [
            'name' => [
                'required' => 'Nama tidak boleh kosong.',
                'min_length' => 'Nama minimal 3 karakter.'
            ],
            'email' => [
                'required' => 'Email tidak boleh kosong.',
                'valid_email' => 'Format email tidak valid.'
            ],
            'message' => [
                'required' => 'Pesan tidak boleh kosong.'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->feedbackModel->save([
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'message' => $this->request->getPost('message')
        ]);

        session()->setFlashdata('success', 'Terima kasih! Feedback Anda berhasil dikirim.');
        
        return redirect()->to('/feedback');
    }
}
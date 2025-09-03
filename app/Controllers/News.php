<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class News extends BaseController
{
    protected $news_model; 

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        // Add your code after initializing parent
        // Create a shared instance of the model.
        $this->news_model = model('NewsModel');
    }

    public function index() {
        $data["articles"] = $this->news_model->get_news();
        $_SESSION["user"] = 'js';
        return view('news.php', $data);
    }
}

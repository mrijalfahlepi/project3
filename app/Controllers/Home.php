<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $postModel = new \App\Models\PostModel();
        
        $data['posts'] = $postModel->where('status', 'published')
                                   ->findAll(6);

        return view('home', $data);
    }
}

<?php

namespace App\Controllers;

use App\Libraries\Inertia;
use App\Models\MessageModel;

class ContactController extends BaseController
{
    public function index()
    {
        return Inertia::render('Contact', [
            'title' => 'Contact',
        ]);
    }

    public function store()
    {
        $request = service('request');
        $messageModel = new MessageModel();

        // Get JSON data from request body (Inertia sends JSON)
        $json = $request->getJSON(true);
        
        // Validation rules
        $rules = [
            'name' => 'required|min_length[2]|max_length[255]',
            'email' => 'required|valid_email',
            'subject' => 'required|min_length[3]|max_length[255]',
            'message' => 'required|min_length[10]|max_length[5000]',
        ];

        if (!$this->validate($rules, [], $json)) {
            return Inertia::render('Contact', [
                'title' => 'Contact',
                'errors' => $this->validator->getErrors(),
            ]);
        }

        // Save message
        $messageModel->save([
            'name' => $json['name'],
            'email' => $json['email'],
            'subject' => $json['subject'],
            'message' => $json['message'],
        ]);

        return redirect()->to('/contact')->with('success', 'Message sent successfully!');
    }
}

<?php

namespace App\Livewire;

use Livewire\Component;
use Gemini\Laravel\Facades\Gemini;

class ChatBot extends Component
{
    public $message = '';
    public $chats = [];

    public function mount()
    {
        $this->chats[] = [
            'role' => 'bot',
            'content' => 'Halo! Saya asisten Gemini AI. Ada yang bisa saya bantu?'
        ];
    }

    public function sendMessage()
    {
        if (empty($this->message)) return;

        $userContent = $this->message;
        $this->chats[] = ['role' => 'user', 'content' => $userContent];
        $this->message = '';

        try {
            $client = \Gemini::factory()
                ->withApiKey(env('GEMINI_API_KEY'))
                ->withBaseUrl(env('GEMINI_BASE_URL')) 
                ->make();

            $response = $client->generativeModel('gemini-2.5-flash-lite')->generateContent($userContent);
            
            $this->chats[] = [
                'role' => 'bot',
                'content' => $response->text()
            ];
        } catch (\Exception $e) {
            $this->chats[] = [
                'role' => 'bot',
                'content' => 'Gagal: ' . $e->getMessage()
            ];
        }
    }

    public function render()
    {
        return view('livewire.chat-bot');
    }
}
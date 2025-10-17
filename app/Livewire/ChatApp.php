<?php

namespace App\Livewire;

use App\Services\GoogleAIAPI;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Livewire\Component;

class ChatApp extends Component
{
    public $prompt;
    public $history = [];

    public function render()
    {
        return view('livewire.chat-app');
    }

    /**
     * @throws ConnectionException
     */
    public function submit(): void
    {
//        $this->validate([
//            'prompt' => 'required|string|max:2500',
//        ]);

        $text = GoogleAIAPI::callAPI($this->prompt);
        $this->history[] = ['prompt' => $this->prompt, 'response' => $text];
        return;
    }
}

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
        $text = GoogleAIAPI::callAPI($this->prompt);
        dd($text);
    }
}

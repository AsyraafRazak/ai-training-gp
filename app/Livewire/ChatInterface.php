<?php

namespace App\Livewire;

use App\Models\FAQ;
use App\Models\QueryLog;
use Livewire\Component;
use Illuminate\Support\Str;

class ChatInterface extends Component
{
    public $messages = [];
    public $userInput = '';
    public $isLoading = false;
    public $currentLanguage = 'en';
    public $sessionId;

    public function mount()
    {
        $this->sessionId = session()->getId();
        $this->messages = [
            [
                'type' => 'bot',
                'source' => 'system',
                'text' => $this->currentLanguage === 'en'
                    ? 'Hello! I\'m here to help answer your questions. What would you like to know?'
                    : 'Halo! Saya di sini untuk membantu menjawab soalan anda. Apa yang ingin anda tahu?',
                'timestamp' => now(),
            ]
        ];
    }

    public function sendMessage()
    {
        if (empty(trim($this->userInput))) {
            return;
        }

        $userQuery = trim($this->userInput);

        // Add user message to chat
        $this->messages[] = [
            'type' => 'user',
            'text' => $userQuery,
            'timestamp' => now(),
        ];

        $this->userInput = '';
        $this->isLoading = true;

        // Detect language
        $detectedLanguage = $this->detectLanguage($userQuery);
        $this->currentLanguage = $detectedLanguage;

        // Search for FAQ
        $faq = $this->searchFAQ($userQuery, $detectedLanguage);

        if ($faq) {
            // Found matching FAQ
            $this->messages[] = [
                'type' => 'bot',
                'source' => 'database',
                'text' => $faq->answer,
                'timestamp' => now(),
            ];

            // Log the query
            QueryLog::create([
                'user_query' => $userQuery,
                'response' => $faq->answer,
                'response_type' => 'database',
                'language' => $detectedLanguage,
                'faq_id' => $faq->id,
                'session_id' => $this->sessionId,
                'responded_at' => now(),
            ]);

            // Increment FAQ usage
            $faq->incrementUsage();
        } else {
            // No FAQ found, use AI (placeholder for now)
            $aiResponse = $this->getAIResponse($userQuery, $detectedLanguage);

            $this->messages[] = [
                'type' => 'bot',
                'source' => 'ai',
                'text' => $aiResponse,
                'timestamp' => now(),
            ];

            // Log the AI query
            QueryLog::create([
                'user_query' => $userQuery,
                'response' => $aiResponse,
                'response_type' => 'ai',
                'language' => $detectedLanguage,
                'session_id' => $this->sessionId,
                'responded_at' => now(),
            ]);
        }

        $this->isLoading = false;
    }

    public function clearChat()
    {
        $this->messages = [
            [
                'type' => 'bot',
                'source' => 'system',
                'text' => $this->currentLanguage === 'en'
                    ? 'Chat cleared. How can I help you?'
                    : 'Chat dibersihkan. Bagaimana saya boleh membantu anda?',
                'timestamp' => now(),
            ]
        ];
    }

    public function switchLanguage($language)
    {
        $this->currentLanguage = $language;
        $this->messages[] = [
            'type' => 'bot',
            'source' => 'system',
            'text' => $language === 'en'
                ? 'Language switched to English. How can I help you?'
                : 'Bahasa ditukar kepada Bahasa Malaysia. Bagaimana saya boleh membantu anda?',
            'timestamp' => now(),
        ];
    }

    private function detectLanguage($text)
    {
        // Simple language detection based on common Malay words
        $malayWords = ['saya', 'anda', 'dan', 'atau', 'dengan', 'yang', 'di', 'ke', 'dari', 'untuk', 'bagaimana', 'apa', 'bila', 'kenapa'];
        $text = strtolower($text);

        foreach ($malayWords as $word) {
            if (Str::contains($text, $word)) {
                return 'ms';
            }
        }

        return 'en'; // Default to English
    }

    private function searchFAQ($query, $language)
    {
        $query = strtolower($query);

        return FAQ::active()
            ->byLanguage($language)
            ->where(function ($q) use ($query) {
                $q->whereRaw('LOWER(question) LIKE ?', ["%{$query}%"])
                  ->orWhereRaw('LOWER(answer) LIKE ?', ["%{$query}%"]);
            })
            ->first();
    }

    private function getAIResponse($query, $language)
    {
        // Placeholder for Ollama integration
        // In real implementation, this would call the Ollama API

        $responses = [
            'en' => "I'm sorry, I don't have a specific answer for that question in my knowledge base. This is an AI-generated response and may not be fully accurate. Please verify with your department head or contact the relevant department for more information.",
            'ms' => "Maaf, saya tidak mempunyai jawapan khusus untuk soalan tersebut dalam pangkalan pengetahuan saya. Ini adalah respons yang dijana oleh AI dan mungkin tidak sepenuhnya tepat. Sila sahkan dengan ketua jabatan anda atau hubungi jabatan yang berkaitan untuk maklumat lanjut."
        ];

        return $responses[$language] ?? $responses['en'];
    }

    public function render()
    {
        return view('livewire.chat-interface');
    }
}

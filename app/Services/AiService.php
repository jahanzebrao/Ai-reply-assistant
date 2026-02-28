<?php

namespace App\Services;

class AiService
{
    public function emailReply(string $email, string $tone): string
    {
        return $this->call('You are an expert at writing professional email replies.', $email, $tone);
    }

    public function supportReply(string $message, string $tone): string
    {
        return $this->call('You are a helpful customer support agent. Write a kind solution-focused reply.', $message, $tone);
    }

    public function reviewResponder(string $review, string $tone): string
    {
        return $this->call('You write professional business responses to customer reviews.', $review, $tone);
    }

    public function linkedinWriter(string $context, string $tone): string
    {
        return $this->call('You write professional LinkedIn messages for networking and business.', $context, $tone);
    }

    private function call(string $system, string $input, string $tone): string
    {
        $apiKey = config('services.groq.key');

        $response = \Illuminate\Support\Facades\Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type'  => 'application/json',
        ])->post('https://api.groq.com/openai/v1/chat/completions', [
            'model' => 'llama-3.3-70b-versatile',
            'messages' => [
                ['role' => 'system', 'content' => $system],
                ['role' => 'user',   'content' => "Tone: {$tone}\n\n{$input}"],
            ],
            'max_tokens' => 500,
        ]);

        return $response->json('choices.0.message.content', 'Error generating response.');
    }
}
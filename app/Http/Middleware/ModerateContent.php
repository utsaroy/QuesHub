<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Http;

class ModerateContent
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('POST') || $request->isMethod('PUT') || $request->isMethod('PATCH')) {
            $contentToCheck = '';
            
            if ($request->has('title')) {
                $contentToCheck .= $request->input('title') . '. ';
            }
            if ($request->has('body')) {
                $contentToCheck .= $request->input('body');
            }

            if (!empty(trim($contentToCheck))) {
                $token = env('HUGGING_FACE_TOKEN');
                if ($token) {
                    try {
                        $response = Http::withoutVerifying()
                            ->withToken($token)
                            ->timeout(10)
                            ->post('https://router.huggingface.co/hf-inference/models/unitary/toxic-bert', [
                                'inputs' => $contentToCheck,
                            ]);

                        if ($response->successful()) {
                            $results = $response->json();
                            
                            if (isset($results[0]) && is_array($results[0])) {
                                foreach ($results[0] as $prediction) {
                                    if (in_array($prediction['label'], ['toxic', 'severe_toxic', 'obscene', 'threat', 'insult', 'identity_hate']) && $prediction['score'] > 0.8) {
                                        return back()->withInput()->withErrors(['body' => 'Your content contains inappropriate or toxic language and cannot be posted.']);
                                    }
                                }
                            }
                        } elseif ($response->status() === 503) {
                            return back()->withInput()->withErrors(['body' => 'Content moderation service is warming up. Please try again in a few seconds.']);
                        }
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Toxic-BERT API error: ' . $e->getMessage());
                    }
                }
            }
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Smalot\PdfParser\Parser;
use Exception;
use Illuminate\Support\Facades\Log;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::orderBy('created_at', 'desc')->get();
        
        $todo = $tasks->where('status', 'To-Do');
        $inProgress = $tasks->where('status', 'In Progress');
        $done = $tasks->where('status', 'Done');
        
        return view('tasks.index', compact('todo', 'inProgress', 'done', 'tasks'));
    }

    public function store(Request $request)
    {
        // 1. Validation
        $request->validate([
            'document' => 'required|file|mimes:pdf|max:10240', // Max 10MB
        ]);

        set_time_limit(0);

        try {
            $file = $request->file('document');
            $pathname = $file->getPathname();

            // 2. PDF Text Extraction
            $parser = new Parser();
            $pdf = $parser->parseFile($pathname);
            $text = $pdf->getText();

            if (empty(trim($text))) {
                return back()->with('error', 'Gagal mengekstrak teks dari PDF. Pastikan PDF memiliki teks yang dapat dibaca.');
            }

            // 3. AI Processing (Gemini API)
            $apiKey = config('services.gemini.key');
            if (empty($apiKey)) {
                return back()->with('error', 'Google Gemini API Key belum dikonfigurasi di file .env.');
            }

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->timeout(90)->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "Berikut adalah isi teks dari dokumen project requirement (PRD):\n\n" . $text]
                        ]
                    ]
                ],
                'systemInstruction' => [
                    'parts' => [
                        ['text' => 'Analisis dokumen proyek ini. Buatkan daftar task teknis dalam format JSON array murni: [{"title": "...", "description": "...", "priority": "High/Medium/Low", "status": "To-Do"}].']
                    ]
                ],
                'generationConfig' => [
                    'responseMimeType' => 'application/json'
                ]
            ]);

            if ($response->failed()) {
                Log::error('Gemini API Error: ' . $response->body());
                return back()->with('error', 'Gagal memproses dokumen dengan Gemini AI: ' . $response->reason());
            }

            $responseData = $response->json();
            $jsonText = $responseData['candidates'][0]['content']['parts'][0]['text'] ?? '';

            // Clean markdown blocks if Gemini returned them despite responseMimeType
            $jsonText = preg_replace('/^```json\s*/i', '', $jsonText);
            $jsonText = preg_replace('/```$/', '', $jsonText);
            $jsonText = trim($jsonText);

            $tasksData = json_decode($jsonText, true);

            if (!is_array($tasksData)) {
                Log::warning('Gemini response is not a valid JSON array: ' . $jsonText);
                return back()->with('error', 'Format respons AI tidak valid. Harap coba lagi.');
            }

            // 4. Database Insert
            $insertedCount = 0;
            foreach ($tasksData as $taskData) {
                if (!empty($taskData['title'])) {
                    $priority = $taskData['priority'] ?? 'Medium';
                    if (!in_array($priority, ['High', 'Medium', 'Low'])) {
                        $priority = 'Medium';
                    }

                    $status = $taskData['status'] ?? 'To-Do';
                    if (!in_array($status, ['To-Do', 'In Progress', 'Done'])) {
                        $status = 'To-Do';
                    }

                    Task::create([
                        'title' => $taskData['title'],
                        'description' => $taskData['description'] ?? null,
                        'priority' => $priority,
                        'status' => $status,
                    ]);
                    $insertedCount++;
                }
            }

            // 5. Discord Webhook Notification
            $discordUrl = env('DISCORD_WEBHOOK_URL');
            if ($discordUrl && $insertedCount > 0) {
                Http::post($discordUrl, [
                    'embeds' => [
                        [
                            'title' => '🚀 Dokumen baru diproses!',
                            'description' => "**{$insertedCount}** task baru telah ditambahkan ke dashboard.",
                            'color' => 3447003, // Color code for light blue
                            'fields' => [
                                [
                                    'name' => 'Aplikasi',
                                    'value' => 'AI Project Manager',
                                    'inline' => true
                                ],
                                [
                                    'name' => 'Sumber File',
                                    'value' => $file->getClientOriginalName(),
                                    'inline' => true
                                ]
                            ],
                            'footer' => [
                                'text' => 'AI Project Manager Notification'
                            ],
                            'timestamp' => now()->toIso8601String()
                        ]
                    ]
                ]);
            }

            return back()->with('success', "🚀 Berhasil memproses dokumen! {$insertedCount} task baru telah ditambahkan.");

        } catch (Exception $e) {
            Log::error('Upload & Processing error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan sistem saat memproses berkas: ' . $e->getMessage());
        }
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'status' => 'required|in:To-Do,In Progress,Done',
            'priority' => 'sometimes|in:High,Medium,Low',
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|nullable|string',
        ]);

        $task->update($request->only(['status', 'priority', 'title', 'description']));

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'task' => $task]);
        }

        return back()->with('success', 'Task berhasil diperbarui.');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        
        return back()->with('success', 'Task berhasil dihapus.');
    }

    public function ping()
    {
        return response()->json(['status' => 'OK']);
    }
}

<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use ZipArchive;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class GameUserController extends Controller
{
    public function index(Request $request)
{
    $query = Game::orderBy('created_at', 'desc');

    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where('title', 'like', '%' . $search . '%');
    }

    $games = $query->paginate(12);

    return view('user.games.index', compact('games'));
}


  public function show(Game $game)
{
    $userId = auth()->id();

    // Cek apakah user sudah membeli game ini dan status order 'completed'
    $hasBought = \App\Models\Order::where('user_id', $userId)
        ->where('game_id', $game->id)
        ->where('status', 'completed')
        ->exists();

    return view('user.games.show', compact('game', 'hasBought'));
}

    public function home()
{
    // Ambil game terbaru, misalnya 6 saja untuk tampilan home
    $games = Game::orderBy('created_at', 'desc')->take(6)->get();

    return view('user.home', compact('games'));
}

    public function play(Game $game)
    {
        // 1) Pastikan user sudah membeli
        $order = Order::where('user_id', Auth::id())
                      ->where('game_id', $game->id)
                      ->where('status', 'completed')
                      ->first();

        if (! $order) {
            abort(403, 'Anda belum membeli game ini.');
        }

        // 2) Path ZIP di storage
        $zipInStorage = storage_path('app/public/' . $game->zip_path);
        if (! File::exists($zipInStorage)) {
            abort(404, 'File game tidak ditemukan di server.');
        }

        // 3) Folder ekstraksi di public
        $extractTo = public_path('games_extracted/' . $game->id);

        // 4) Ekstrak ZIP jika belum ada folder
        if (! is_dir($extractTo)) {
            mkdir($extractTo, 0755, true);
            $zip = new ZipArchive;
            if ($zip->open($zipInStorage) === TRUE) {
                $zip->extractTo($extractTo);
                $zip->close();
            } else {
                abort(500, 'Gagal mengekstrak file ZIP.');
            }
        }

        // 5) Cari index.html untuk WebGL build
        $files = File::allFiles($extractTo);
        $relativeIndex = null;
        foreach ($files as $f) {
            if (strtolower($f->getFilename()) === 'index.html') {
                $full = $f->getRealPath();
                $pos = strpos($full, DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR);
                if ($pos !== false) {
                    $relativeIndex = str_replace(
                        '\\',
                        '/',
                        substr($full, $pos + strlen(DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR))
                    );
                    break;
                }
            }
        }

        // Prepare base data
        $data = [
            'gameType'  => 'webgl',
            'gameIndex' => $relativeIndex,
            'game'      => $game
        ];

        if ($relativeIndex) {
            return view('user.games.play', $data + ['imageUrl' => $game->image_url]);
        }

        // 6) Cari exe jika WebGL tidak ditemukan
        $exeFiles = collect(File::files($extractTo))
                     ->filter(fn($f) => strtolower($f->getExtension()) === 'exe');

        if ($exeFiles->isNotEmpty()) {
            $exe = $exeFiles->first();
            $fullExe = $exe->getRealPath();
            $posExe = strpos($fullExe, DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR);
            $relativeExe = null;
            if ($posExe !== false) {
                $relativeExe = str_replace(
                    '\\',
                    '/',
                    substr($fullExe, $posExe + strlen(DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR))
                );
            }
            if (! $relativeExe) {
                abort(500, 'Gagal mendapatkan path executable.');
            }

            return view('user.games.play', [
                'gameType'  => 'standalone',
                'exePath'   => $relativeExe,
                'game'      => $game,
                'imageUrl'  => $game->image_url
            ]);
        }

        // 7) Jika tidak valid
        abort(404, 'Build game tidak valid atau tidak didukung.');
    }

    /**
     * Download original ZIP
     */
    public function download(Game $game): BinaryFileResponse
    {
        $zipInStorage = storage_path('app/public/' . $game->zip_path);
        if (! File::exists($zipInStorage)) {
            abort(404);
        }
        return response()->download($zipInStorage, $game->title . '.zip');
    }
}

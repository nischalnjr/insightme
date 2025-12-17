<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Controllers\ChatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\DocumentScannerController;
use App\Http\Controllers\OllamaChatController;

/*
|--------------------------------------------------------------------------
| Public Routes (no login required)
|--------------------------------------------------------------------------
*/

// 🏠 Home page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// 💬 Gemini Chat Assistant (your existing one)
Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
Route::post('/chat/send', [ChatController::class, 'send'])->name('chat.send');

// 🔐 Authentication pages
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// 🧠 LLaMA / Ollama Chat Assistant (PUBLIC)
Route::get('/assistant-ollama', [OllamaChatController::class, 'index'])->name('ollama.chat');
Route::post('/assistant-ollama/send', [OllamaChatController::class, 'send'])->name('ollama.chat.send');

// 📄 OCR Document Scanner (PUBLIC – full page)
Route::get('/scan-document', [DocumentScannerController::class, 'index'])->name('scanner.index');
Route::post('/scan-document', [DocumentScannerController::class, 'extract'])->name('scanner.extract');

// 📄 OCR for Chat (AJAX JSON – used by + button in Ollama chat)
Route::post('/ocr-extract-chat', [DocumentScannerController::class, 'extractForChat'])
    ->name('ocr.extract.chat');

/*
|--------------------------------------------------------------------------
| Protected Routes (require login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // 📦 Inventory
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory');

    // Folders
    Route::post('/inventory/folders', [InventoryController::class, 'storeFolder'])->name('inventory.folders.store');
    Route::patch('/inventory/folders/{folder}', [InventoryController::class, 'renameFolder'])->name('inventory.folders.rename');

    // Files
    Route::post('/inventory/files', [InventoryController::class, 'storeFile'])->name('inventory.files.store');
    Route::patch('/inventory/files/{material}', [InventoryController::class, 'renameFile'])->name('inventory.files.rename');
    Route::delete('/inventory/files/{material}', [InventoryController::class, 'destroyFile'])->name('inventory.files.destroy');

    // 📊 Analyze Me
    Route::view('/analyzeme', 'analyzeme')->name('analyzeme');

    // 🚪 Logout
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    })->name('logout');

});

<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class InventoryController extends Controller
{
    const STORAGE_LIMIT_BYTES = 209715200; // 200 MB

    public function index()
    {
        $user = Auth::user();

        $folders = Folder::where('user_id', $user->id)
            ->withCount('materials')
            ->orderBy('name')
            ->get();

        $materials = Material::where('user_id', $user->id)
            ->with('folder')
            ->latest()
            ->get();

        $usedBytes  = Material::where('user_id', $user->id)->sum('size_bytes');
        $limitBytes = self::STORAGE_LIMIT_BYTES;

        $usedMb  = round($usedBytes / (1024 * 1024), 1);
        $limitMb = round($limitBytes / (1024 * 1024), 0);
        $percent = $limitBytes > 0 ? min(100, round(($usedBytes / $limitBytes) * 100)) : 0;
        $isFull  = $usedBytes >= $limitBytes;

        return view('inventory', compact(
            'folders',
            'materials',
            'usedMb',
            'limitMb',
            'percent',
            'isFull'
        ));
    }

    public function storeFolder(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
        ]);

        Folder::create([
            'user_id' => Auth::id(),
            'name'    => $request->name,
        ]);

        return back()->with('status', 'Folder created.');
    }

    public function renameFolder(Request $request, Folder $folder)
    {
        $this->authorizeFolder($folder);

        $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $folder->update(['name' => $request->name]);

        return back()->with('status', 'Folder renamed.');
    }

    public function storeFile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'file' => [
                'required',
                'file',
                // allow text-y formats only
                'mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/plain,text/rtf',
                'max:51200', // 50 MB per file (optional)
            ],
            'folder_id' => 'nullable|exists:folders,id',
        ]);

        $file = $request->file('file');

        // Check total storage usage
        $usedBytes = Material::where('user_id', $user->id)->sum('size_bytes');
        $newBytes  = $file->getSize();

        if ($usedBytes + $newBytes > self::STORAGE_LIMIT_BYTES) {
            return back()->withErrors([
                'file' => 'You have reached the 200 MB free limit. Subscribe to get more storage.',
            ]);
        }

        $storedName = $file->store('materials/' . $user->id, 'public');

        Material::create([
            'user_id'       => $user->id,
            'folder_id'     => $request->folder_id,
            'original_name' => $file->getClientOriginalName(),
            'stored_name'   => $storedName,
            'size_bytes'    => $newBytes,
            'mime_type'     => $file->getMimeType(),
        ]);

        return back()->with('status', 'File uploaded.');
    }

    public function renameFile(Request $request, Material $material)
    {
        $this->authorizeMaterial($material);

        $request->validate([
            'original_name' => 'required|string|max:255',
        ]);

        $material->update([
            'original_name' => $request->original_name,
        ]);

        return back()->with('status', 'File renamed.');
    }

    /**
     * 🗑 Delete a folder and all its files
     */
    public function deleteFolder(Folder $folder)
    {
        $this->authorizeFolder($folder);

        // Load related materials
        $folder->load('materials');

        // Delete each file from storage + DB
        foreach ($folder->materials as $material) {
            if ($material->stored_name) {
                Storage::disk('public')->delete($material->stored_name);
            }
            $material->delete();
        }

        // Delete the folder
        $folder->delete();

        return back()->with('status', 'Folder deleted successfully.');
    }

    /**
     * 🗑 Delete a single file
     */
    public function deleteFile(Material $material)
    {
        $this->authorizeMaterial($material);

        if ($material->stored_name) {
            Storage::disk('public')->delete($material->stored_name);
        }

        $material->delete();

        return back()->with('status', 'File deleted successfully.');
    }

    protected function authorizeFolder(Folder $folder)
    {
        if ($folder->user_id !== Auth::id()) {
            abort(403);
        }
    }

    protected function authorizeMaterial(Material $material)
    {
        if ($material->user_id !== Auth::id()) {
            abort(403);
        }
    }
}

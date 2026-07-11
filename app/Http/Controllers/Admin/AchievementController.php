<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Achievement;
use Illuminate\Support\Facades\Storage;

class AchievementController extends Controller
{
    public function index() {
        $achievements = Achievement::latest()->get();
        return view('admin.achievements', compact('achievements'));
    }

    public function store(Request $request) {
        $request->validate(['photo' => 'required|image|max:2048']);
        $data = $request->all();
        $data['photo'] = $request->file('photo')->store('achievements', 'public');
        Achievement::create($data);
        return back()->with('success', 'Penghargaan berhasil ditambahkan!');
    }

    public function update(Request $request, $id) {
        $ach = Achievement::findOrFail($id);
        $data = $request->except(['photo', '_token', '_method']);
        
        if ($request->hasFile('photo')) {
            $request->validate(['photo' => 'image|max:2048']);
            Storage::disk('public')->delete($ach->photo);
            $data['photo'] = $request->file('photo')->store('achievements', 'public');
        }
        
        $ach->update($data);
        return back()->with('success', 'Penghargaan berhasil diperbarui!');
    }

    public function destroy($id) {
        $ach = Achievement::findOrFail($id);
        Storage::disk('public')->delete($ach->photo);
        $ach->delete();
        return back()->with('success', 'Penghargaan berhasil dihapus!');
    }
}
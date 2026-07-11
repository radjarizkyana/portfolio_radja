<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Education;
use App\Models\CampusActivity;
use Illuminate\Support\Facades\Storage;

class EducationController extends Controller
{
    public function index() {
        $education = Education::first();
        $activities = CampusActivity::latest()->get();
        return view('admin.education', compact('education', 'activities'));
    }

    public function update(Request $request) {
        $education = Education::first();
        $education->update($request->all());
        return back()->with('success', 'Data Edukasi berhasil diperbarui!');
    }

    public function storeActivity(Request $request) {
        $request->validate(['photo' => 'required|image|max:2048']);
        $data = $request->all();
        $data['photo'] = $request->file('photo')->store('activities', 'public');
        CampusActivity::create($data);
        return back()->with('success', 'Aktivitas berhasil ditambahkan!');
    }

    public function updateActivity(Request $request, $id) {
        $activity = CampusActivity::findOrFail($id);
        $data = $request->except(['photo', '_token', '_method']);
        
        if ($request->hasFile('photo')) {
            $request->validate(['photo' => 'image|max:2048']);
            Storage::disk('public')->delete($activity->photo);
            $data['photo'] = $request->file('photo')->store('activities', 'public');
        }
        
        $activity->update($data);
        return back()->with('success', 'Aktivitas berhasil diperbarui!');
    }

    public function destroyActivity($id) {
        $activity = CampusActivity::findOrFail($id);
        Storage::disk('public')->delete($activity->photo);
        $activity->delete();
        return back()->with('success', 'Aktivitas berhasil dihapus!');
    }
}
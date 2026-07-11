<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Experience;
use Illuminate\Support\Facades\Storage;

class ExperienceController extends Controller
{
    public function index() {
        $experiences = Experience::latest()->get();
        return view('admin.experiences', compact('experiences'));
    }

    public function store(Request $request) {
        // Validasi diperketat untuk semua kolom
        $request->validate([
            'type' => 'required',
            'photo' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'title_id' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'desc_id' => 'required',
            'desc_en' => 'required',
            'project_link' => 'nullable|url'
        ], [
            // Custom pesan error agar mudah dipahami
            'photo.max' => 'Ukuran foto maksimal adalah 2MB.',
            'photo.image' => 'File yang diupload harus berupa gambar.',
        ]);

        $data = $request->all();
        $data['photo'] = $request->file('photo')->store('experiences', 'public');
        Experience::create($data);
        
        return back()->with('success', 'Pengalaman/Proyek berhasil ditambahkan!');
    }

    public function update(Request $request, $id) {
        $exp = Experience::findOrFail($id);
        $data = $request->except(['photo', '_token', '_method']);
        
        if ($request->hasFile('photo')) {
            $request->validate(['photo' => 'image|max:2048']);
            Storage::disk('public')->delete($exp->photo);
            $data['photo'] = $request->file('photo')->store('experiences', 'public');
        }
        
        $exp->update($data);
        return back()->with('success', 'Pengalaman berhasil diperbarui!');
    }

    public function destroy($id) {
        $exp = Experience::findOrFail($id);
        Storage::disk('public')->delete($exp->photo);
        $exp->delete();
        return back()->with('success', 'Data berhasil dihapus!');
    }
}
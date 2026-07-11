<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Counter;

class CounterController extends Controller
{
    public function index() {
        $counter = Counter::first();
        return view('admin.counters', compact('counter'));
    }

    public function update(Request $request) {
        $counter = Counter::first();
        $counter->update($request->all());
        return back()->with('success', 'Angka Counter berhasil diperbarui!');
    }
}
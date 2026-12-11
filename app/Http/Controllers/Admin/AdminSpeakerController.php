<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Speaker;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminSpeakerController extends Controller
{
    public function index()
    {
        $speakers = Speaker::orderBy('id', 'desc')->get();
        return view('admin.speakers.index', compact('speakers'));
    }

    public function create()
    {
        return view('admin.speakers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'power_rating' => ['required', 'string', 'max:100'],
            'impedance' => ['required', 'string', 'max:50'],
            'frequency_response' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['required', 'string'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('images/uploads/products'), $filename);
            $validated['image'] = 'images/uploads/products/' . $filename;
        }

        Speaker::create($validated);

        return redirect()->route('admin.speakers.index')->with('success', 'Data produk speaker berhasil ditambahkan.');
    }

    public function edit(Speaker $speaker)
    {
        return view('admin.speakers.edit', compact('speaker'));
    }

    public function update(Request $request, Speaker $speaker)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'power_rating' => ['required', 'string', 'max:100'],
            'impedance' => ['required', 'string', 'max:50'],
            'frequency_response' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($speaker->image && str_starts_with($speaker->image, 'images/uploads/') && File::exists(public_path($speaker->image))) {
                File::delete(public_path($speaker->image));
            }
            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('images/uploads/products'), $filename);
            $validated['image'] = 'images/uploads/products/' . $filename;
        } else {
            unset($validated['image']);
        }

        $speaker->update($validated);

        return redirect()->route('admin.speakers.index')->with('success', 'Data produk speaker berhasil diperbarui.');
    }

    public function destroy(Speaker $speaker)
    {
        if ($speaker->image && str_starts_with($speaker->image, 'images/uploads/') && File::exists(public_path($speaker->image))) {
            File::delete(public_path($speaker->image));
        }

        $speaker->delete();

        return redirect()->route('admin.speakers.index')->with('success', 'Data produk speaker berhasil dihapus.');
    }

    public function exportPdf()
    {
        $speakers = Speaker::orderBy('id', 'asc')->get();
        $pdf = Pdf::loadView('admin.speakers.pdf', compact('speakers'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('Laporan-Produk-Speaker-BlackSpider.pdf');
    }
}
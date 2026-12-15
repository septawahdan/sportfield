<?php

namespace App\Http\Controllers;

use App\Models\SportField;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SportFieldController extends Controller
{
    // Halaman publik
    public function index()
    {
        $sportFields = SportField::latest()->get();

        return view('sport-fields.index', compact('sportFields'));
    }

    // Daftar data admin
    public function adminIndex()
    {
        $sportFields = SportField::latest()->get();

        return view('admin.sport-fields.index', compact('sportFields'));
    }

    // Form tambah
    public function create()
    {
        return view('admin.sport-fields.create');
    }

    // Simpan data
    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_lapangan' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'kondisi' => 'required|string|max:255',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('sport-fields', 'public');
        }

        SportField::create($validated);

        return redirect()->route('admin.sport-fields.index')
            ->with('success', 'Data lapangan berhasil ditambahkan.');
    }

    // Form edit
    public function edit(SportField $sportField)
    {
        return view('admin.sport-fields.edit', compact('sportField'));
    }

    // Update data
    public function update(Request $request, SportField $sportField)
    {
        $validated = $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_lapangan' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'kondisi' => 'required|string|max:255',
        ]);

        if ($request->hasFile('gambar')) {
            if ($sportField->gambar) {
                Storage::disk('public')->delete($sportField->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('sport-fields', 'public');
        }

        $sportField->update($validated);

        return redirect()->route('admin.sport-fields.index')
            ->with('success', 'Data lapangan berhasil diperbarui.');
    }

    // Hapus data
    public function destroy(SportField $sportField)
    {
        if ($sportField->gambar) {
            Storage::disk('public')->delete($sportField->gambar);
        }

        $sportField->delete();

        return redirect()->route('admin.sport-fields.index')
            ->with('success', 'Data lapangan berhasil dihapus.');
    }

    // Export semua data PDF
    public function exportPdf()
    {
        $sportFields = SportField::latest()->get();

        $pdf = new \TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);

        $pdf->SetCreator('SportField');
        $pdf->SetAuthor('Septa Wahdan Aditya');
        $pdf->SetTitle('Laporan Lapangan Olahraga');

        $pdf->SetMargins(10, 15, 10);
        $pdf->SetAutoPageBreak(true, 15);

        $pdf->AddPage();

        // Menggunakan font DejaVu Sans
        $pdf->SetFont('dejavusans', '', 10);

        $html = '
        <h2 align="center">LAPORAN DATA LAPANGAN OLAHRAGA</h2>
        <h4 align="center">SPORTFIELD - SISTEM INFORMASI LAPANGAN OLAHRAGA</h4>
        <br>
        <table border="1" cellpadding="6">
            <tr bgcolor="#dce9df">
                <th width="8%">No</th>
                <th width="12%">ID Lapangan</th>
                <th width="22%">Nama Lapangan</th>
                <th width="18%">Jenis</th>
                <th width="25%">Lokasi</th>
                <th width="15%">Kondisi</th>
            </tr>';

        $no = 1;

        foreach ($sportFields as $field) {
            $html .= '
            <tr>
                <td>'.$no++.'</td>
                <td>'.$field->id.'</td>
                <td>'.htmlspecialchars($field->nama_lapangan, ENT_QUOTES, 'UTF-8').'</td>
                <td>'.htmlspecialchars($field->jenis, ENT_QUOTES, 'UTF-8').'</td>
                <td>'.htmlspecialchars($field->lokasi, ENT_QUOTES, 'UTF-8').'</td>
                <td>'.htmlspecialchars($field->kondisi, ENT_QUOTES, 'UTF-8').'</td>
            </tr>';
        }

        $html .= '</table>';

        $pdf->writeHTML($html, true, false, true, false, '');

        $pdf->Output('laporan-lapangan-olahraga.pdf', 'D');
        exit;
    }

    // Export satu data lapangan PDF
    public function exportPdfSingle($id)
    {
        $sportField = SportField::findOrFail($id);

        $pdf = new \TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);

        $pdf->SetCreator('SportField');
        $pdf->SetAuthor('Septa Wahdan Aditya');
        $pdf->SetTitle('Detail Lapangan Olahraga');

        $pdf->SetMargins(15, 15, 15);
        $pdf->SetAutoPageBreak(true, 15);

        $pdf->AddPage();

        // Menggunakan font DejaVu Sans
        $pdf->SetFont('dejavusans', '', 11);

        $html = '
        <h2 align="center">DETAIL DATA LAPANGAN OLAHRAGA</h2>
        <h4 align="center">SPORTFIELD - SISTEM INFORMASI LAPANGAN OLAHRAGA</h4>
        <br>
        <table border="1" cellpadding="8">
            <tr bgcolor="#dce9df">
                <td width="35%"><b>ID Lapangan</b></td>
                <td width="65%">'.$sportField->id.'</td>
            </tr>
            <tr>
                <td><b>Nama Lapangan</b></td>
                <td>'.htmlspecialchars($sportField->nama_lapangan, ENT_QUOTES, 'UTF-8').'</td>
            </tr>
            <tr>
                <td><b>Jenis</b></td>
                <td>'.htmlspecialchars($sportField->jenis, ENT_QUOTES, 'UTF-8').'</td>
            </tr>
            <tr>
                <td><b>Lokasi</b></td>
                <td>'.htmlspecialchars($sportField->lokasi, ENT_QUOTES, 'UTF-8').'</td>
            </tr>
            <tr>
                <td><b>Kondisi</b></td>
                <td>'.htmlspecialchars($sportField->kondisi, ENT_QUOTES, 'UTF-8').'</td>
            </tr>
        </table>';

        $pdf->writeHTML($html, true, false, true, false, '');

        $pdf->Output(
            'laporan-lapangan-'.$sportField->id.'.pdf',
            'D'
        );
        exit;
    }
}
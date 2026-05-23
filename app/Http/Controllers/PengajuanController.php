<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Illuminate\Http\Request;
use App\Models\ActivityLog;
use App\Models\Dokumen;
use Illuminate\Support\Facades\Storage;
use Spatie\PdfToText\Pdf;

class PengajuanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
       $query = Pengajuan::query();

/*
|--------------------------------------------------------------------------
| FILTER ROLE
|--------------------------------------------------------------------------
*/

// Operator Kecamatan
if(auth()->user()->role == 'operator_kecamatan'){

    $query->where(
        'kecamatan',
        auth()->user()->kecamatan
    );

}

// Operator Dinas
elseif(auth()->user()->role == 'operator_dinas'){

    $query->whereNotIn('status', [

        'DRAFT'

        ]);

    }

    // Admin lihat semua

    /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */

    if($request->search){

        $query->where(function($q) use ($request){

            $q->where(
                'nama',
                'like',
                '%' . $request->search . '%'
            )

            ->orWhere(
                'nik',
                'like',
                '%' . $request->search . '%'
            )

            ->orWhere(
                'nomor_surat_upt',
                'like',
                '%' . $request->search . '%'
            )
            ->orWhere(
                'nomor_rekomendasi',
                'like',
                '%' . $request->search . '%'
            );

        });

    }

    /*
    |--------------------------------------------------------------------------
    | PAGINATION
    |--------------------------------------------------------------------------
    */

    $pengajuan = $query
        ->latest()
        ->paginate(10);

    return view(
        'kecamatan.pengajuan.index',
        compact('pengajuan')
    );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kecamatan.pengajuan.create');
    }


        /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi
        $validated = $request->validate([

            'nomor_surat_upt'   => 'required',
            'tanggal_surat_upt'=> 'required|date',

            'nik'              => 'required',
            'nama'             => 'required',

            'jenis_kelamin'   => 'required',

            'tempat_lahir'    => 'required',
            'tanggal_lahir'   => 'required|date',

            'anak_ke'         => 'required|integer',

            'nama_ayah'       => 'required',
            'nik_ayah'        => 'required',

            'nama_ibu'        => 'required',
            'nik_ibu'         => 'required',

            'alamat'          => 'required',

            'desa_kelurahan' => 'required',
            'kecamatan'       => 'required',

        ]);

        // Simpan Pengajuan
        $pengajuan = Pengajuan::create([

            ...$validated,

            'status'      => 'DRAFT',

            'created_by'  => auth()->id(),

            'updated_by'  => auth()->id(),

        ]);

        // Activity Log
        ActivityLog::create([

            'pengajuan_id' => $pengajuan->id,

            'user_id'      => auth()->id(),

            'aktivitas'    => 'Membuat Draft Pengajuan',

            'deskripsi'    => 'Draft pengajuan baru dibuat',

            'ip_address'   => request()->ip(),

            'user_agent'   => request()->userAgent(),

        ]);

        return redirect()
            ->route('pengajuan.index')
            ->with(
                'success',
                'Draft pengajuan berhasil dibuat'
            );
    }

            /**
         * Halaman dokumen
         */
        public function dokumen($id)
        {
            $pengajuan = Pengajuan::findOrFail($id);

            $dokumen = Dokumen::where(
                'pengajuan_id',
                $id
            )->latest()->get();

            return view(
                'kecamatan.pengajuan.dokumen',
                compact('pengajuan', 'dokumen')
            );
        }


        /**
         * Upload dokumen
         */
        public function uploadDokumen(Request $request, $id)
        {
            $pengajuan = Pengajuan::findOrFail($id);

            // Validasi
            $request->validate(

            [

                'jenis_dokumen' => 'required',

                'file' =>'required|mimes:pdf,jpg,jpeg,png|max:1024'
                

            ],

            [

                'jenis_dokumen.required' =>
                    'Jenis dokumen wajib dipilih',

                'file.required' =>
                    'File dokumen wajib diupload',

                'file.mimes' =>
                    'Dokumen harus berupa PDF atau gambar (JPG, JPEG, PNG)',

                'file.max' =>
                    'Ukuran file maksimal 1 MB'
                

            ]

        );

            // File upload
            $file = $request->file('file');

            // Nama file unik
            $filename = time() . '_' . $file->getClientOriginalName();

            // Simpan file
            $path = $file->storeAs(

                'pengajuan/' . $pengajuan->id,

                $filename,

                'public'

            );

            /*
            |--------------------------------------------------------------------------
            | VALIDASI RINGAN PDF
            |--------------------------------------------------------------------------
            */

            $warning = null;

            try {

                $pdfPath = storage_path(
                    'app/public/' . $path
                );

                $text = Pdf::getText(
                    $pdfPath,
                    'C:\poppler\Library\bin\pdftotext.exe'
                );

                $text = strtoupper($text);

                /*
                |--------------------------------------------------------------------------
                | KEYWORD DOKUMEN
                |--------------------------------------------------------------------------
                */

                $keywords = [

                    // KK
                    'KK' => [

                        'KARTU KELUARGA'

                    ],

                    // Surat Pengantar
                    'SURAT_PENGANTAR_UPT' => [

                        'SURAT PENGANTAR',
                        'UPTD',
                        'DUKCAPIL'

                    ],

                    // Buku Nikah
                    'BUKU_NIKAH' => [

                        'BUKU NIKAH',
                        'AKTA PERKAWINAN'

                    ],

                    // SPTJM Perkawinan
                    'SPTJM_PERKAWINAN' => [

                        'SPTJM',
                        'TANGGUNG JAWAB MUTLAK',
                        'PERKAWINAN'

                    ],

                    // Surat Kelahiran
                    'SURAT_KELAHIRAN' => [

                        'SURAT KELAHIRAN',
                        'KELAHIRAN'

                    ],

                    // SPTJM Kelahiran
                    'SPTJM_KELAHIRAN' => [

                        'SPTJM',
                        'KELAHIRAN',
                        'TANGGUNG JAWAB MUTLAK'

                    ]

                ];

                if(
                    isset(
                        $keywords[
                            $request->jenis_dokumen
                        ]
                    )
                ){

                    $matched = false;

                    foreach(
                        $keywords[
                            $request->jenis_dokumen
                        ] as $keyword
                    ){

                        if(
                            str_contains(
                                $text,
                                strtoupper($keyword)
                            )
                        ){

                            $matched = true;
                            break;

                        }

                    }

                    if(!$matched){

                        $warning =
                            'Dokumen kemungkinan tidak sesuai dengan jenis yang dipilih';

                    }

                }

            } catch (\Exception $e) {

                $warning =
                    'Text PDF tidak dapat dibaca sistem';

            }

            // Simpan database
            Dokumen::create([

                'pengajuan_id' => $pengajuan->id,

                'jenis_dokumen' => $request->jenis_dokumen,

                'file' => $path,

                'original_name' => $file->getClientOriginalName(),

                'file_size' => $file->getSize(),

                'mime_type' => $file->getMimeType(),

                'status_ocr' => 'PENDING',

                'uploaded_by' => auth()->id(),

            ]);

            // Activity log
            ActivityLog::create([

                'pengajuan_id' => $pengajuan->id,

                'user_id' => auth()->id(),

                'aktivitas' => 'Upload Dokumen',

                'deskripsi' => 'Upload dokumen ' . $request->jenis_dokumen,

                'ip_address' => request()->ip(),

                'user_agent' => request()->userAgent(),

            ]);

            return back()

                ->with(
                    'success',
                    'Dokumen berhasil diupload'
                )

                ->with(
                    'error',
                    $warning
                );
        }
            
        
        
        /**
         * Hapus dokumen
         */
        public function destroyDokumen($id)
        {
            $dokumen = Dokumen::findOrFail($id);

            // Cek status pengajuan
            if (
                !in_array(
                    $dokumen->pengajuan->status,
                    ['DRAFT', 'DITOLAK']
                )
            ) {

                return back()->with(
                    'error',
                    'Dokumen tidak bisa dihapus'
                );
            }

            // Hapus file storage
            if (Storage::disk('public')->exists($dokumen->file)) {

                Storage::disk('public')
                    ->delete($dokumen->file);

            }

            // Activity log
            ActivityLog::create([

                'pengajuan_id' => $dokumen->pengajuan_id,

                'user_id' => auth()->id(),

                'aktivitas' => 'Hapus Dokumen',

                'deskripsi' =>
                    'Menghapus dokumen ' .
                    $dokumen->jenis_dokumen,

                'ip_address' => request()->ip(),

                'user_agent' => request()->userAgent(),

            ]);

            // Hapus database
            $dokumen->delete();

            return back()->with(
                'success',
                'Dokumen berhasil dihapus'
            );
        }


        /**
         * Form edit pengajuan
         */
        public function edit($id)
        {
            $pengajuan = Pengajuan::findOrFail($id);

            // Hanya draft & ditolak yang boleh diedit
            if (
                !in_array(
                    $pengajuan->status,
                    ['DRAFT', 'DITOLAK']
                )
            ) {

                return back()->with(
                    'error',
                    'Pengajuan tidak bisa diedit'
                );
            }

            return view(
                'kecamatan.pengajuan.edit',
                compact('pengajuan')
            );
        }

        /**
         * Update pengajuan
         */
        public function update(Request $request, $id)
        {
            $pengajuan = Pengajuan::findOrFail($id);

            // Hanya draft & ditolak
            if (
                !in_array(
                    $pengajuan->status,
                    ['DRAFT', 'DITOLAK']
                )
            ) {

                return back()->with(
                    'error',
                    'Pengajuan tidak bisa diedit'
                );
            }

            // Validasi
            $validated = $request->validate([

                'nomor_surat_upt'   => 'required',
                'tanggal_surat_upt'=> 'required|date',

                'nik'              => 'required',
                'nama'             => 'required',

                'jenis_kelamin'   => 'required',

                'tempat_lahir'    => 'required',
                'tanggal_lahir'   => 'required|date',

                'anak_ke'         => 'required|integer',

                'nama_ayah'       => 'required',
                'nik_ayah'        => 'required',

                'nama_ibu'        => 'required',
                'nik_ibu'         => 'required',

                'alamat'          => 'required',

                'desa_kelurahan' => 'required',
                'kecamatan'       => 'required',

            ]);

            $validated['updated_by'] = auth()->id();

            $pengajuan->update($validated);

            // Activity Log
            ActivityLog::create([

                'pengajuan_id' => $pengajuan->id,

                'user_id' => auth()->id(),

                'aktivitas' => 'Edit Pengajuan',

                'deskripsi' => 'Mengedit data pengajuan',

                'ip_address' => request()->ip(),

                'user_agent' => request()->userAgent(),

            ]);

            return redirect()
                ->route('pengajuan.index')
                ->with(
                    'success',
                    'Pengajuan berhasil diupdate'
                );
        }

        /**
         * Detail pengajuan
         */
        public function show($id)
        {
            $pengajuan = Pengajuan::with([
                'dokumen',
                'creator',
                'updater'
            ])->findOrFail($id);

            return view(
                'kecamatan.pengajuan.show',
                compact('pengajuan')
            );
        }

        /**
         * Hapus pengajuan
         */
        public function destroy($id)
        {
            $pengajuan = Pengajuan::findOrFail($id);

            // Hanya draft & ditolak
            if(
                !in_array(
                    $pengajuan->status,
                    ['DRAFT', 'DITOLAK']
                )
            ){

                return back()->with(
                    'error',
                    'Pengajuan tidak bisa dihapus'
                );

            }

            // Hapus dokumen file
            foreach($pengajuan->dokumen as $dokumen){

                if(
                    Storage::disk('public')
                        ->exists($dokumen->file)
                ){

                    Storage::disk('public')
                        ->delete($dokumen->file);

                }

                $dokumen->delete();

            }

            // Activity log
            ActivityLog::create([

                'pengajuan_id' => $pengajuan->id,

                'user_id' => auth()->id(),

                'aktivitas' => 'Hapus Pengajuan',

                'deskripsi' => 'Menghapus pengajuan',

                'ip_address' => request()->ip(),

                'user_agent' => request()->userAgent(),

            ]);

            // Hapus pengajuan
            $pengajuan->delete();

            return redirect()
                ->route('pengajuan.index')
                ->with(
                    'success',
                    'Pengajuan berhasil dihapus'
                );
            }


       /**
         * Proses Ajukan pengajuan Rekomendasi
         */
        public function ajukan($id)
        {
            $pengajuan = Pengajuan::with('dokumen')
                            ->findOrFail($id);

            /*
            |--------------------------------------------------------------------------
            | VALIDASI STATUS
            |--------------------------------------------------------------------------
            */

            if($pengajuan->status != 'DRAFT'){

                return back()->with(
                    'error',
                    'Pengajuan sudah diajukan'
                );

            }

            /*
            |--------------------------------------------------------------------------
            | VALIDASI DOKUMEN
            |--------------------------------------------------------------------------
            */

            $jenisDokumen = $pengajuan->dokumen
                ->pluck('jenis_dokumen')
                ->toArray();

            // Wajib ada
            $required = [

                'SURAT_PENGANTAR_UPT',
                'KK'

            ];

            // Salah satu wajib ada
            $kelahiran = [

                'SURAT_KELAHIRAN',
                'SPTJM_KELAHIRAN'

            ];

            // Salah satu wajib ada
            $perkawinan = [

                'BUKU_NIKAH',
                'SPTJM_PERKAWINAN'

            ];

            // Cek wajib
            foreach($required as $doc){

                if(!in_array($doc, $jenisDokumen)){

                    return back()->with(
                        'error',
                        'Dokumen belum lengkap'
                    );

                }

            }

            // Cek kelahiran
            if(
                !array_intersect(
                    $kelahiran,
                    $jenisDokumen
                )
            ){

                return back()->with(
                    'error',
                    'Dokumen kelahiran belum ada'
                );

            }

            // Cek perkawinan
            if(
                !array_intersect(
                    $perkawinan,
                    $jenisDokumen
                )
            ){

                return back()->with(
                    'error',
                    'Dokumen perkawinan belum ada'
                );

            }//

            /*
            |--------------------------------------------------------------------------
            | UPDATE STATUS
            |--------------------------------------------------------------------------
            */

            $pengajuan->update([

                'status' => 'DIPROSES_SISTEM',

                'updated_by' => auth()->id()

            ]);

            /*
            |--------------------------------------------------------------------------
            | ACTIVITY LOG
            |--------------------------------------------------------------------------
            */

            ActivityLog::create([

                'pengajuan_id' => $pengajuan->id,

                'user_id' => auth()->id(),

                'aktivitas' => 'Ajukan Pengajuan',

                'deskripsi' => 'Pengajuan dikirim ke sistem',

                'ip_address' => request()->ip(),

                'user_agent' => request()->userAgent(),

            ]);

            return back()->with(
                'success',
                'Pengajuan berhasil diajukan'
            );
        }     


}
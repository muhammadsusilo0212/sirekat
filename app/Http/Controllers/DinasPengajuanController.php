<?php

namespace App\Http\Controllers;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Models\Pengajuan;
use thiagoalessio\TesseractOCR\TesseractOCR;
use App\Models\Dokumen;
use App\Models\HasilOcr;
use Imagick;
use App\Models\HasilExtraction;

class DinasPengajuanController extends Controller
{
    /**
     * List pengajuan masuk dinas
     */
    public function index(Request $request)
    {
        $query = Pengajuan::query();

        // Hanya pengajuan masuk
        $query->whereNotIn('status', [

            'DRAFT'

        ]);

        // Search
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
                    'nomor_rekomendasi',
                    'like',
                    '%' . $request->search . '%'
                );

            });

        }

        $pengajuan = $query
            ->latest()
            ->paginate(10);

        return view(
            'dinas.pengajuan.index',
            compact('pengajuan')
        );
    }

   
    /*
        |--------------------------------------------------------------------------
        | OCR
        |--------------------------------------------------------------------------
        */

        /**
         * Proses OCR pada pengajuan dinas
         */
        public function prosesOcr($id)
        {
            $pengajuan = Pengajuan::with([

    'dokumen.hasilOcr'

])->findOrFail($id);
            

            // Validasi status
            if(
                $pengajuan->status != 'DIPROSES_SISTEM'
            ){

                return back()->with(

                    'error',

                    'Pengajuan tidak dapat diproses OCR'

                );

            }

            // Ambil semua dokumen
            $dokumen = Dokumen::where(
                'pengajuan_id',
                $pengajuan->id
            )->get();

            foreach($dokumen as $item){

                try {

                    /*
                    |--------------------------------------------------------------------------
                    | FILE PATH
                    |--------------------------------------------------------------------------
                    */

                    $filePath = storage_path(
                        'app/public/' . $item->file
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | OCR PROCESS
                    |--------------------------------------------------------------------------
                    */

                   /*
                    |--------------------------------------------------------------------------
                    | MIME TYPE
                    |--------------------------------------------------------------------------
                    */

                    $mimeType = mime_content_type($filePath);

                    /*
                    |--------------------------------------------------------------------------
                    | PDF → IMAGE
                    |--------------------------------------------------------------------------
                    */

                    if(
                        str_contains(
                            $mimeType,
                            'pdf'
                        )
                    ){

                        $imagePath = storage_path(

                            'app/temp/' .

                            pathinfo(
                                $item->file,
                                PATHINFO_FILENAME
                            ) . '.jpg'

                        );

                        // Buat folder temp
                        if(
                            !file_exists(
                                storage_path('app/temp')
                            )
                        ){

                            mkdir(
                                storage_path('app/temp'),
                                0777,
                                true
                            );

                        }

                        // Convert PDF -> JPG
                        $imagick = new Imagick();

                        $imagick->setResolution(300, 300);

                        $imagick->readImage($filePath . '[0]');
                     
                        // Grayscale
                        $imagick->setImageColorspace(
                            Imagick::COLORSPACE_GRAY
                        );

                        // Tingkatkan contrast
                        $imagick->contrastImage(true);

                        // Sharpen
                        $imagick->sharpenImage(0, 1);

                        // Threshold hitam putih
                        $imagick->thresholdImage(18000);

                        $imagick->setImageFormat('jpg');

                        $imagick->writeImage($imagePath);

                        $imagick->clear();

                        $imagick->destroy();

                        // OCR pakai image hasil convert
                        $ocrFile = $imagePath;

                    }

                    /*
                    |--------------------------------------------------------------------------
                    | IMAGE LANGSUNG OCR
                    |--------------------------------------------------------------------------
                    */

                    else {

                        $ocrFile = $filePath;

                    }

                    /*
                    |--------------------------------------------------------------------------
                    | OCR PROCESS
                    |--------------------------------------------------------------------------
                    */

                    $text = (new TesseractOCR($ocrFile))

                        ->executable(
                            'C:\Program Files\Tesseract-OCR\tesseract.exe'
                        )

                        ->lang('ind')
                        
                        ->psm(6)
                        ->run();

                    /*
                    |--------------------------------------------------------------------------
                    | SAVE OCR
                    |--------------------------------------------------------------------------
                    */

                    $ocr = HasilOcr::create([

                        'dokumen_id' => $item->id,

                        'hasil_text' => $text,

                        'status' => 'SUCCESS',

                        'processed_at' => now(),

                        'processed_by' => auth()->id()

                    ]);
                    /*
                    |--------------------------------------------------------------------------
                    | RULE ENGINE
                    |--------------------------------------------------------------------------
                    |
                    | Bagian ini mengambil field penting
                    | dari hasil OCR dokumen Dukcapil.
                    |
                    */

                    $cleanText = strtoupper($text);

                    /*
                    |--------------------------------------------------------------------------
                    | KK EXTRACTION
                    |--------------------------------------------------------------------------
                    |
                    | Extraction field global Kartu Keluarga.
                    |
                    */

                    /*
                    |--------------------------------------------------------------------------
                    | NOMOR KK
                    |--------------------------------------------------------------------------
                    |
                    | Mencari angka 16 digit.
                    |
                    */

                    preg_match(

                        '/\b\d{16}\b/',

                        $cleanText,

                        $matchNomorKk

                    );

                    if(isset($matchNomorKk[0])){

                        HasilExtraction::create([

                            'hasil_ocr_id' => $ocr->id,

                            'field_name' => 'nomor_kk',

                            'field_value' => $matchNomorKk[0],

                            'confidence' => 95,

                            'is_valid' => true

                        ]);

                    }

                    /*
                    |--------------------------------------------------------------------------
                    | NAMA KEPALA KELUARGA
                    |--------------------------------------------------------------------------
                    |
                    | Mengambil nama setelah text:
                    | NAMA KEPALA KELUARGA
                    |
                    */

                    preg_match(

                        '/NAMA\s+KEPALA\s+KELUARGA\s*[:\-]?\s*(.+)/i',

                        $text,

                        $matchNamaKk

                    );

                    if(isset($matchNamaKk[1])){

                        HasilExtraction::create([

                            'hasil_ocr_id' => $ocr->id,

                            'field_name' => 'nama_kepala_keluarga',

                            'field_value' => trim($matchNamaKk[1]),

                            'confidence' => 90,

                            'is_valid' => true

                        ]);

                    }

                    /*
                    |--------------------------------------------------------------------------
                    | ALAMAT
                    |--------------------------------------------------------------------------
                    */

                    preg_match(

                        '/ALAMAT\s*[:\-]?\s*(.+)/i',

                        $text,

                        $matchAlamat

                    );

                    if(isset($matchAlamat[1])){

                        HasilExtraction::create([

                            'hasil_ocr_id' => $ocr->id,

                            'field_name' => 'alamat',

                            'field_value' => trim($matchAlamat[1]),

                            'confidence' => 85,

                            'is_valid' => true

                        ]);

                    }






                } catch (\Exception $e) {

                    HasilOcr::create([

                        'dokumen_id' => $item->id,

                        'hasil_text' => null,

                        'status' => 'FAILED',

                        'catatan' => $e->getMessage(),

                        'processed_at' => now(),

                        'processed_by' => auth()->id()

                    ]);

                }

            }

            /*
            |--------------------------------------------------------------------------
            | UPDATE STATUS
            |--------------------------------------------------------------------------
            */

            $pengajuan->update([

                'status' => 'DIPROSES_DINAS',

                'updated_by' => auth()->id()

            ]);

            return back()->with(

                'success',

                'OCR berhasil diproses'

            );
        }


        /**
     * Tolak pengajuan
     */
    public function tolak(Request $request, $id)
    {
        $pengajuan = Pengajuan::findOrFail($id);

        // Validasi
        $request->validate([

            'catatan_penolakan' =>
                'required'

        ]);

        /*
        |--------------------------------------------------------------------------
        | UPDATE STATUS
        |--------------------------------------------------------------------------
        */

        $pengajuan->update([

            'status' => 'DRAFT',

            'catatan_penolakan' =>
                $request->catatan_penolakan,

            'ditolak_by' => auth()->id(),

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

            'aktivitas' => 'Tolak Pengajuan',

            'deskripsi' => 'Pengajuan ditolak dinas',

            'ip_address' => request()->ip(),

            'user_agent' => request()->userAgent(),

        ]);

        return back()->with(

            'success',

            'Pengajuan berhasil ditolak'

        );
    }

    /**
         * Detail pengajuan dinas
         */
        public function show($id)
        {
            $pengajuan = Pengajuan::with([

                'dokumen.hasilOcr.extraction',

                'creator'

            ])->findOrFail($id);

            return view(

                'dinas.pengajuan.show',

                compact('pengajuan')

            );
        }

        
}
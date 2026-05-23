<?php

namespace App\Http\Controllers;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Models\Pengajuan;
use thiagoalessio\TesseractOCR\TesseractOCR;
use App\Models\Dokumen;
use App\Models\HasilOcr;
use App\Models\KkAnggota;
use App\Models\HasilExtraction;
use App\Services\Ocr\TextNormalizer;
use App\Services\Ocr\KkParser;
use App\Services\Ocr\SuratPengantarParser;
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
                    | OPENCV PREPROCESSING
                    |--------------------------------------------------------------------------
                    */

                    // lokasi hasil preprocess
                    $processedImage = base_path(

                        'temp/' .

                        pathinfo(
                            $item->file,
                            PATHINFO_FILENAME
                        ) . '_processed.jpg'

                    );

                 
                    // jalankan Python OpenCV
                   $command =

                    '"C:\\laragon\\bin\\python\\python-3.13\\python.exe" '

                    . base_path('python/preprocess.py') . ' '

                    . escapeshellarg($filePath)

                    . ' '

                    . escapeshellarg($processedImage)

                    . ' 2>&1';

                    shell_exec($command);


                    // OCR pakai hasil preprocess
                    $ocrFile = $processedImage;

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
                        
                        ->psm(4)
                        ->run();


                    /*
                    |--------------------------------------------------------------------------
                    | NORMALIZER
                    |--------------------------------------------------------------------------
                    */

                        // normalisasi text hasil OCR
                        $text = TextNormalizer::normalize($text);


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
                    | PARSING BERDASARKAN JENIS DOKUMEN
                    |--------------------------------------------------------------------------
                    */

                    if($item->jenis_dokumen == 'KK'){

                        KkParser::process(
                            $ocr,
                            $text
                        );

                    }

                    elseif(
                        $item->jenis_dokumen
                        == 'SURAT_PENGANTAR_UPT'
                    ){

                        SuratPengantarParser::process(
                            $ocr,
                            $text
                        );

                    }


                                        
                } catch (\Exception $e) {
                    // Simpan hasil OCR gagal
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
<?php

namespace App\Http\Controllers;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Models\Pengajuan;
use App\Models\Dokumen;
use App\Models\HasilOcr;
use App\Models\KkAnggota;
use App\Models\HasilExtraction;
use App\Services\Ocr\TextNormalizer;
use App\Services\Ocr\KkParser;
use App\Services\Ocr\SuratPengantarParser;
use App\Services\LevenshteinService;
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

                    $command =

                        '"' . base_path('venv/Scripts/python.exe') . '" '

                        . base_path('python/ocr_service.py') . ' '

                        . escapeshellarg($ocrFile);

                    $text = shell_exec($command);

                    /*/*
                    |--------------------------------------------------------------------------
                    | DECODE JSON OCR
                    |--------------------------------------------------------------------------
                    */
                    $text = trim($text);

                    // hapus karakter aneh UTF
                    $text = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $text);

                    // decode JSON OCR
                    $data = json_decode($text, true);

                    // cek error decoding JSON
                    if (json_last_error() !== JSON_ERROR_NONE) {

                        throw new \Exception(json_last_error_msg());

                    }

                    $plainText = '';

                    $totalScore = 0;
                    $totalText  = 0;

                    if (is_array($data)) {

                        foreach ($data as $ocrItem) {

                            // ambil text OCR
                            $ocrText = $ocrItem['text']
                                ?? $ocrItem['TEXT']
                                ?? '';

                            // ambil score OCR
                            $ocrScore = (float) (

                                $ocrItem['score']
                                ?? $ocrItem['SCORE']
                                ?? 0

                            );

                            // pastikan text string
                            $ocrText = trim((string) $ocrText);

                            // gabungkan text
                            if ($ocrText != '') {

                                $plainText .= $ocrText . "\n";

                            }

                            // hitung confidence
                            if ($ocrScore > 0) {

                                $totalScore += $ocrScore;
                                $totalText++;

                            }

                        }

                    }

                    /*
                    |--------------------------------------------------------------------------
                    | HITUNG CONFIDENCE
                    |--------------------------------------------------------------------------
                    */

                    $confidence = 0;

                    if ($totalText > 0) {

                        $confidence = ($totalScore / $totalText) * 100;

                        // bulatkan 2 angka belakang
                        $confidence = round($confidence, 2);

                    }
                    /*
                    |--------------------------------------------------------------------------
                    | CLEAN JSON OCR
                    |--------------------------------------------------------------------------
                    */

                    $text = mb_convert_encoding(
                        $text,
                        'UTF-8',
                        'UTF-8'
                    );

                    $text = preg_replace(
                        '/[^\x20-\x7E\s]/u',
                        '',
                        $text
                    );
                    /*
                    |--------------------------------------------------------------------------
                    | NORMALIZER
                    |--------------------------------------------------------------------------
                    */

                    // normalisasi plain text hasil OCR
                    $plainText = TextNormalizer::normalize($plainText);

                    // hapus karakter non-printable
                    $plainText = preg_replace(
                        '/[\x00-\x1F\x7F-\x9F]/u',
                        '',
                        $plainText
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | SAVE OCR
                    |--------------------------------------------------------------------------
                    */

                    $ocr = HasilOcr::create([

                        'dokumen_id' => $item->id,

                        // simpan JSON OCR lengkap
                        'hasil_text' => $text,

                        // simpan plain text bersih
                        'hasil_plain' => $plainText,

                        // confidence OCR
                        'confidence' => round($confidence, 2),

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

            $hasilExtraction = [];

            foreach ($pengajuan->dokumen as $dokumen) {

                // Ambil hasil OCR terbaru
                $hasilOcr = $dokumen->hasilOcr->first();

                if (!$hasilOcr) {
                    continue;
                }

                foreach ($hasilOcr->extraction as $item) {
               
                    $hasilExtraction[$item->field_name] = $item->field_value;
                   
                }
            }

            // mapping field pengajuan dan hasil OCR
            $mapping = [

                'Nama Bayi' => [
                    'pengajuan' => 'nama',
                    'ocr' => 'nama_bayi',
                ],

                'NIK Bayi' => [
                    'pengajuan' => 'nik',
                    'ocr' => 'nik_bayi',
                ],

                'Jenis Kelamin' => [
                    'pengajuan' => 'jenis_kelamin',
                    'ocr' => 'jenis_kelamin',
                ],

                'Tempat / Tanggal Lahir' => [
                    'pengajuan' => 'tempat_tanggal_lahir',
                    'ocr' => 'tempat_tgl_lahir',
                ],

                'Anak Ke' => [
                    'pengajuan' => 'anak_ke',
                    'ocr' => 'anak_ke',
                ],

                'Nama Ayah' => [
                    'pengajuan' => 'nama_ayah',
                    'ocr' => 'nama_ayah',
                ],

                'NIK Ayah' => [
                    'pengajuan' => 'nik_ayah',
                    'ocr' => 'nik_ayah',
                ],

                'Nama Ibu' => [
                    'pengajuan' => 'nama_ibu',
                    'ocr' => 'nama_ibu',
                ],

                'NIK Ibu' => [
                    'pengajuan' => 'nik_ibu',
                    'ocr' => 'nik_ibu',
                ],

                'Alamat' => [
                    'pengajuan' => 'alamat',
                    'ocr' => 'alamat',
                ],

            ];

            // validasi menggunakan Levenshtein 
            $validasi = [];

            /*
            |--------------------------------------------------------------------------
            | Format Data Operator Menyesuaikan Format Dokumen
            |--------------------------------------------------------------------------
            |
            | Menyesuaikan format data operator dengan format dokumen
            | Surat Pengantar sebelum dilakukan validasi.
            |
            */

            $dataOperator = [

                'nama' => $pengajuan->nama,

                'nik' => $pengajuan->nik,

                'jenis_kelamin' => $pengajuan->jenis_kelamin,

                'tempat_tanggal_lahir' =>
                    $pengajuan->tempat_lahir .
                    ', ' .
                    \Carbon\Carbon::parse($pengajuan->tanggal_lahir)
                        ->format('d-m-Y'),

                'anak_ke' => $pengajuan->anak_ke,

                'nama_ayah' => $pengajuan->nama_ayah,

                'nik_ayah' => $pengajuan->nik_ayah,

                'nama_ibu' => $pengajuan->nama_ibu,

                'nik_ibu' => $pengajuan->nik_ibu,

                'alamat' => $pengajuan->alamat,

            ];

            /*
            |--------------------------------------------------------------------------
            | Format Data Operator Menyesuaikan Format Dokumen
            |--------------------------------------------------------------------------
            |
            | Menyesuaikan format data operator dengan format dokumen
            | Surat Pengantar sebelum dilakukan validasi.
            |
            */

            // lakukan validasi
            foreach ($mapping as $label => $field) {

                
                /*
                |--------------------------------------------------------------------------
                | Mengambil nilai data operator yang telah diformat yang akan di bandingkan dengan hasil OCR.
                |--------------------------------------------------------------------------
                |
                | Data operator tidak lagi langsung diambil dari tabel pengajuan,
                | tetapi menggunakan array $dataOperator agar formatnya sama
                | dengan dokumen hasil OCR.
                |
                */

                $operator = $dataOperator[$field['pengajuan']] ?? '';
                

                // Ambil nilai hasil OCR
                $ocr = $hasilExtraction[$field['ocr']] ?? '';

                // Hitung similarity menggunakan Levenshtein Distance
                $validasi[] = [

                    'label' => $label,

                    'operator' => $operator,

                    'ocr' => $ocr,

                    'similarity' => LevenshteinService::similarity(
                        $operator,
                        $ocr
                    ),

                ];

            }
             /*
            |--------------------------------------------------------------------------
            | RETURN VIEW
            |--------------------------------------------------------------------------
            */

            return view(
                'dinas.pengajuan.show',
               compact(
                    'pengajuan',
                    'hasilExtraction',
                    'validasi'
                )
            );
        }
        
}
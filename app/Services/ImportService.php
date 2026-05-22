<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ImportService
{
    public function previewJadwal(UploadedFile $file, array $mapping, int $actorId): array
    {
        $extension = strtolower($file->getClientOriginalExtension());
        if (in_array($extension, ['xlsx', 'xls'], true) && ! class_exists(\PhpOffice\PhpSpreadsheet\IOFactory::class)) {
            throw ValidationException::withMessages(['file' => 'Preview Excel membutuhkan phpoffice/phpspreadsheet dan ekstensi PHP zip. Gunakan CSV sementara ini.']);
        }

        if (class_exists(\PhpOffice\PhpSpreadsheet\IOFactory::class) && in_array($extension, ['xlsx', 'xls'], true)) {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getRealPath());
            $rows = $spreadsheet->getActiveSheet()->toArray();
        } else {
            $rows = array_map('str_getcsv', file($file->getRealPath()) ?: []);
        }
        $errors = [];

        foreach ($rows as $index => $row) {
            if ($index === 0) {
                continue;
            }

            foreach (['tanggal', 'jam_mulai', 'mahasiswa', 'penguji_1', 'penguji_2', 'pembimbing'] as $field) {
                $column = $mapping[$field] ?? null;
                if ($column === null || ! isset($row[$column]) || trim((string) $row[$column]) === '') {
                    $errors[] = ['row' => $index + 1, 'field' => $field, 'message' => 'Kolom wajib kosong atau belum dimapping.'];
                }
            }
        }

        DB::table('import_logs')->insert([
            'type' => 'jadwal_sidang',
            'filename' => $file->getClientOriginalName(),
            'status' => empty($errors) ? 'validated' : 'preview_error',
            'mapping' => json_encode($mapping),
            'errors' => json_encode($errors),
            'total_rows' => max(count($rows) - 1, 0),
            'created_by' => $actorId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return ['rows' => $rows, 'errors' => $errors];
    }
}

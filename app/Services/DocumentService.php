<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentService
{
    public function __construct(private readonly AuditLogService $auditLog)
    {
    }

    public function generateTextDoc(Model $documentable, string $type, array $lines, int $actorId): string
    {
        $format = class_exists(\PhpOffice\PhpWord\PhpWord::class) ? 'docx' : 'txt';
        $path = 'generated/'.Str::slug($type).'-'.$documentable->getKey().'-'.now()->format('YmdHis').'.'.$format;

        if ($format === 'docx') {
            $phpWord = new \PhpOffice\PhpWord\PhpWord();
            $section = $phpWord->addSection();
            foreach ($lines as $line) {
                $section->addText($line);
            }

            $tmp = tempnam(sys_get_temp_dir(), 'sms-doc-');
            \PhpOffice\PhpWord\IOFactory::createWriter($phpWord)->save($tmp);
            $content = file_get_contents($tmp) ?: '';
            @unlink($tmp);
            Storage::disk('local')->put($path, $content);
        } else {
            $content = implode(PHP_EOL, $lines);
            Storage::disk('local')->put($path, $content);
        }

        DB::table('dokumen_generateds')->insert([
            'documentable_type' => $documentable::class,
            'documentable_id' => $documentable->getKey(),
            'type' => $type,
            'path' => $path,
            'format' => $format,
            'hash' => hash('sha256', $content),
            'version' => 1,
            'generated_by' => $actorId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->auditLog->record('dokumen.generate', $documentable, [], ['type' => $type, 'path' => $path]);

        return $path;
    }
}

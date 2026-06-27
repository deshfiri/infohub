<?php

namespace App\Services;

use App\Models\Business;
use ZipArchive;

class ZipGeneratorService
{
    public function __construct(private TxtGeneratorService $txtGenerator) {}

    public function generate(): string
    {
        $zipPath = storage_path('app/businesses.zip');

        if (file_exists($zipPath)) {
            unlink($zipPath);
        }

        $zip = new ZipArchive();
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        Business::with('credential')->get()->each(function (Business $business) use ($zip) {
            if (!$business->credential) {
                return;
            }
            $content  = $this->txtGenerator->generate($business, $business->credential);
            $filename = $this->txtGenerator->filename($business);
            $zip->addFromString($filename, $content);
        });

        $zip->close();

        return $zipPath;
    }
}

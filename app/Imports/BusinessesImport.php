<?php

namespace App\Imports;

use App\Models\Business;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Validators\Failure;

class BusinessesImport implements
    ToCollection,
    WithHeadingRow,
    SkipsEmptyRows,
    SkipsOnError,
    SkipsOnFailure
{
    public array $errors   = [];
    public array $failures = [];
    public int   $imported = 0;
    public int   $updated  = 0;

    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            // The WithHeadingRow normalizes headers:
            // "CLIENT NAME" -> "client_name", "WHAT'SAPP NUMBER" -> "whatsapp_number"
            $clientName = $row['client_name'] ?? null;

            if (empty($clientName)) {
                continue;
            }

            $dfid = $row['dfid_number'] ?? null;

            $joiningDate = null;
            if (!empty($row['joining_date'])) {
                try {
                    $joiningDate = Carbon::parse($row['joining_date'])->toDateString();
                } catch (\Exception) {
                    $joiningDate = null;
                }
            }

            $data = [
                'client_name'      => $clientName,
                'country'          => $row['country'] ?? null,
                'whatsapp_number'  => $row['whatsapp_number'] ?? ($row['whats_app_number'] ?? null),
                'dfid_number'      => $dfid,
                'serial'           => $row['serial'] ?? null,
                'business_name'    => $row['business_name'] ?? null,
                'business_website' => $row['business_website'] ?? null,
                'payment'          => $row['payment'] ?? null,
                'category'         => $row['category'] ?? null,
                'note'             => $row['note'] ?? null,
                'joining_date'     => $joiningDate,
            ];

            try {
                if (!empty($dfid)) {
                    $exists = Business::where('dfid_number', $dfid)->first();
                    if ($exists) {
                        $exists->update($data);
                        $this->updated++;
                        continue;
                    }
                }

                Business::create($data);
                $this->imported++;
            } catch (\Exception $e) {
                $this->errors[] = "Row for '{$clientName}': " . $e->getMessage();
            }
        }
    }

    public function onError(\Throwable $e): void
    {
        $this->errors[] = $e->getMessage();
    }

    public function onFailure(Failure ...$failures): void
    {
        foreach ($failures as $failure) {
            $this->failures[] = [
                'row'    => $failure->row(),
                'errors' => $failure->errors(),
            ];
        }
    }
}

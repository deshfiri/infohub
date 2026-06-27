<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBusinessRequest;
use App\Http\Requests\UpdateBusinessRequest;
use App\Imports\BusinessesImport;
use App\Models\Business;
use App\Services\ZipGeneratorService;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class BusinessController extends Controller
{
    public function __construct(private ZipGeneratorService $zipGenerator) {}

    public function index()
    {
        $businesses = Business::with('credential')->latest()->get();
        return view('businesses.index', compact('businesses'));
    }

    public function create()
    {
        return view('businesses.create');
    }

    public function store(StoreBusinessRequest $request)
    {
        Business::create($request->validated());
        return redirect()->route('businesses.index')
            ->with('success', 'Business record created successfully.');
    }

    public function show(Business $business)
    {
        $business->load('credential');
        return view('businesses.show', compact('business'));
    }

    public function edit(Business $business)
    {
        return view('businesses.edit', compact('business'));
    }

    public function update(UpdateBusinessRequest $request, Business $business)
    {
        $business->update($request->validated());
        return redirect()->route('businesses.index')
            ->with('success', 'Business record updated successfully.');
    }

    public function destroy(Business $business)
    {
        $business->delete();
        return redirect()->route('businesses.index')
            ->with('success', 'Business record deleted.');
    }

    // Excel Import
    public function importForm()
    {
        return view('businesses.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        $import = new BusinessesImport();
        Excel::import($import, $request->file('file'));

        $msg = "Import complete. {$import->imported} new records imported, {$import->updated} updated.";
        if (!empty($import->errors)) {
            $msg .= ' Some rows had errors.';
        }

        return redirect()->route('businesses.index')->with([
            'success'        => $msg,
            'import_errors'  => $import->errors,
            'import_failures'=> $import->failures,
        ]);
    }

    // ZIP all TXT files
    public function downloadZip()
    {
        $count = Business::has('credential')->count();
        if ($count === 0) {
            return redirect()->route('businesses.index')
                ->with('error', 'No credentials found to generate ZIP.');
        }

        $zipPath = $this->zipGenerator->generate();
        return response()->download($zipPath, 'businesses.zip')->deleteFileAfterSend(true);
    }

    // Search
    public function search(Request $request)
    {
        $q = trim($request->input('q', ''));
        $businesses = Business::with('credential')
            ->where(function ($query) use ($q) {
                $query->where('client_name', 'like', "%{$q}%")
                      ->orWhere('business_name', 'like', "%{$q}%")
                      ->orWhere('business_website', 'like', "%{$q}%")
                      ->orWhere('dfid_number', 'like', "%{$q}%")
                      ->orWhere('whatsapp_number', 'like', "%{$q}%");
            })
            ->latest()
            ->get();

        return view('businesses.index', compact('businesses', 'q'));
    }
}

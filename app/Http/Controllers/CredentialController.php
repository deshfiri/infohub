<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCredentialRequest;
use App\Http\Requests\UpdateCredentialRequest;
use App\Models\Business;
use App\Models\BusinessCredential;
use App\Services\TxtGeneratorService;
use App\Services\TxtParserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CredentialController extends Controller
{
    public function __construct(
        private TxtGeneratorService $txtGenerator,
        private TxtParserService    $txtParser,
    ) {}

    // Show the "Create TXT" form — pre-loads business info
    public function create(Business $business)
    {
        if ($business->hasCredentials()) {
            return redirect()->route('credentials.edit', $business)
                ->with('info', 'Credentials already exist. You can edit them here.');
        }
        return view('credentials.create', compact('business'));
    }

    // Save credentials and download TXT
    public function store(StoreCredentialRequest $request, Business $business): RedirectResponse
    {
        $business->credential()->create($request->validated());

        return redirect()->route('credentials.show', $business)
            ->with('success', 'Credentials saved. You can download the TXT file below.');
    }

    // View credentials + TXT preview
    public function show(Business $business)
    {
        $business->load('credential');
        abort_unless($business->credential, 404, 'No credentials found for this business.');
        $cred    = $business->credential;
        $preview = $this->txtGenerator->generate($business, $cred);
        return view('credentials.show', compact('business', 'cred', 'preview'));
    }

    // Edit form
    public function edit(Business $business)
    {
        $business->load('credential');
        abort_unless($business->credential, 404, 'No credentials found for this business.');
        $cred = $business->credential;
        return view('credentials.edit', compact('business', 'cred'));
    }

    // Update credentials
    public function update(UpdateCredentialRequest $request, Business $business): RedirectResponse
    {
        $data = $request->validated();

        foreach (['hosting_password', 'db_password', 'website_password'] as $field) {
            if (empty($data[$field])) {
                unset($data[$field]);
            }
        }

        $business->credential->update($data);

        return redirect()->route('credentials.show', $business)
            ->with('success', 'Credentials updated successfully.');
    }

    // Download TXT file
    public function download(Business $business)
    {
        $business->load('credential');
        abort_unless($business->credential, 404);

        $content  = $this->txtGenerator->generate($business, $business->credential);
        $filename = $this->txtGenerator->filename($business);

        return response($content, 200, [
            'Content-Type'        => 'text/plain',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    // Delete credentials
    public function destroy(Business $business): RedirectResponse
    {
        $business->credential?->delete();
        return redirect()->route('businesses.show', $business)
            ->with('success', 'Credentials deleted.');
    }

    // Parse uploaded TXT file and return extracted fields as JSON
    public function parseTxt(Request $request): JsonResponse
    {
        $request->validate([
            'txt_file' => 'required|file|mimes:txt|max:512',
        ]);

        $content = file_get_contents($request->file('txt_file')->getRealPath());
        $parsed  = $this->txtParser->parse($content);

        return response()->json([
            'success' => true,
            'data'    => $parsed,
        ]);
    }
}

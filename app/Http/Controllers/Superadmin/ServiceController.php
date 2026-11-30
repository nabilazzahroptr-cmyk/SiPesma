<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\LetterType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::with(['admins', 'letterTypes'])->latest()->get();

        $letterPayload = [];
        foreach ($services as $srv) {
            foreach ($srv->letterTypes as $lt) {
                $letterPayload[$lt->id] = [
                    'id'            => $lt->id,
                    'service_id'    => $srv->id,
                    'service_name'  => $srv->name,
                    'name'          => $lt->name,
                    'description'   => $lt->description ?? '',
                    'estimation'    => $lt->getEffectiveEstimation(),
                    'prerequisites' => $lt->getEffectivePrerequisites(),
                    'form_fields'   => $lt->getEffectiveFormFields(),
                    'file_fields'   => $lt->getEffectiveFileFields(),
                    'update_url'    => route('superadmin.letters.update', $lt),
                ];
            }
        }

        return view('superadmin.services.index', compact('services', 'letterPayload'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100|unique:services,name',
            'description' => 'nullable|string',
        ]);

        $createdAdmin = null;

        DB::transaction(function () use ($request, &$createdAdmin) {
            $slug = Str::slug($request->name);
            if (Service::where('slug', $slug)->exists()) {
                $slug .= '-' . strtolower(Str::random(3));
            }

            $service = Service::create([
                'name'        => $request->name,
                'slug'        => $slug,
                'description' => $request->description,
            ]);

            $adminEmail = "admin.{$slug}@polmed.ac.id";
            $rawPassword = Str::random(8);

            User::create([
                'nama'         => 'Admin ' . $service->name,
                'email_kampus' => $adminEmail,
                'password'     => Hash::make($rawPassword),
                'role'         => 'admin',
                'is_active'    => true,
                'service_id'   => $service->id,
            ]);

            $createdAdmin = [
                'service'  => $service->name,
                'email'    => $adminEmail,
                'password' => $rawPassword,
            ];
        });

        return redirect()->route('superadmin.services.index')->with('admin_created', $createdAdmin);
    }

    public function destroy(Service $service)
    {
        User::where('role', 'admin')->where('service_id', $service->id)->delete();
        $service->delete();

        return back()->with('success', 'Divisi layanan dan akun admin terkait berhasil dihapus.');
    }

    public function storeLetterType(Request $request, Service $service)
    {
        $request->validate([
            'name'             => 'required|string|max:150',
            'description'      => 'nullable|string',
            'estimation'       => 'nullable|string|max:100',
            'prerequisites'    => 'nullable|string|max:200',
            'form_fields_json' => 'nullable|string',
            'file_fields_json' => 'nullable|string',
        ]);

        $formFields = $this->sanitizeFormFields($request->input('form_fields_json'));
        $fileFields = $this->sanitizeFileFields($request->input('file_fields_json'));

        LetterType::create([
            'service_id'    => $service->id,
            'name'          => trim($request->name),
            'slug'          => Str::slug($request->name) . '-' . strtolower(Str::random(4)),
            'description'   => $request->description,
            'estimation'    => $request->estimation ?: '1 - 2 Hari Kerja',
            'prerequisites' => $request->prerequisites ?: 'KTM Aktif',
            'form_fields'   => $formFields,
            'file_fields'   => $fileFields,
        ]);

        return back()->with('success', 'Jenis surat baru beserta konfigurasi formulir berhasil ditambahkan.');
    }

    public function updateLetterType(Request $request, LetterType $letterType)
    {
        $request->validate([
            'name'             => 'required|string|max:150',
            'description'      => 'nullable|string',
            'estimation'       => 'nullable|string|max:100',
            'prerequisites'    => 'nullable|string|max:200',
            'form_fields_json' => 'nullable|string',
            'file_fields_json' => 'nullable|string',
        ]);

        $formFields = $this->sanitizeFormFields($request->input('form_fields_json'));
        $fileFields = $this->sanitizeFileFields($request->input('file_fields_json'));

        $letterType->update([
            'name'          => trim($request->name),
            'description'   => $request->description,
            'estimation'    => $request->estimation ?: '1 - 2 Hari Kerja',
            'prerequisites' => $request->prerequisites ?: 'KTM Aktif',
            'form_fields'   => $formFields,
            'file_fields'   => $fileFields,
        ]);

        return back()->with('success', "Konfigurasi surat \"{$letterType->name}\" berhasil diperbarui.");
    }

    public function destroyLetterType(LetterType $letterType)
    {
        $letterType->delete();
        return back()->with('success', 'Jenis surat berhasil dihapus.');
    }

    private function sanitizeFormFields(?string $json): array
    {
        $raw = json_decode($json ?: '[]', true);
        if (!is_array($raw)) {
            return [];
        }

        $allowedTypes = ['text', 'textarea', 'number', 'date', 'select'];
        $usedKeys = ['_token', 'service_id', 'letter_type_id', 'email_tujuan', 'draft_id', 'attachments'];
        $clean = [];

        foreach ($raw as $item) {
            $label = trim((string) ($item['label'] ?? ''));
            if ($label === '') {
                continue;
            }

            $baseKey = trim((string) ($item['key'] ?? ''));
            if ($baseKey === '') {
                $baseKey = Str::slug($label, '_');
            }
            $baseKey = preg_replace('/[^a-z0-9_]/', '_', strtolower($baseKey)) ?: 'field';

            $finalKey = $baseKey;
            $counter = 2;
            while (in_array($finalKey, $usedKeys, true)) {
                $finalKey = $baseKey . '_' . $counter++;
            }
            $usedKeys[] = $finalKey;

            $type = in_array($item['type'] ?? 'text', $allowedTypes, true) ? $item['type'] : 'text';

            $clean[] = [
                'key'         => $finalKey,
                'label'       => $label,
                'type'        => $type,
                'placeholder' => trim((string) ($item['placeholder'] ?? '')),
                'options'     => trim((string) ($item['options'] ?? '')),
                'required'    => filter_var($item['required'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ];
        }

        return $clean;
    }

    private function sanitizeFileFields(?string $json): array
    {
        $raw = json_decode($json ?: '[]', true);
        if (!is_array($raw)) {
            return [];
        }

        $usedKeys = [];
        $clean = [];

        foreach ($raw as $item) {
            $label = trim((string) ($item['label'] ?? ''));
            if ($label === '') {
                continue;
            }

            $baseKey = trim((string) ($item['key'] ?? ''));
            if ($baseKey === '') {
                $baseKey = Str::slug($label, '_');
            }
            $baseKey = preg_replace('/[^a-z0-9_]/', '_', strtolower($baseKey)) ?: 'berkas';

            $finalKey = $baseKey;
            $counter = 2;
            while (in_array($finalKey, $usedKeys, true)) {
                $finalKey = $baseKey . '_' . $counter++;
            }
            $usedKeys[] = $finalKey;

            $clean[] = [
                'key'      => $finalKey,
                'label'    => $label,
                'hint'     => trim((string) ($item['hint'] ?? 'Format PDF/JPG/PNG (Maks. 5MB)')),
                'required' => filter_var($item['required'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ];
        }

        return $clean;
    }
}
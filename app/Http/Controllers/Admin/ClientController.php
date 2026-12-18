<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClientDetail;
use App\Services\SmsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $perPage = $this->resolvePerPage($request);

        $clients = ClientDetail::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.clients.index', compact('clients', 'search', 'perPage'));
    }

    public function create(): View
    {
        return view('admin.clients.create');
    }

    public function store(Request $request, SmsService $sms): RedirectResponse
    {
        $data = $request->validate([
            'name_prefix' => ['required', Rule::in(['Mr.', 'Ms.', 'Mrs.'])],
            'name' => ['required', 'string', 'max:90'],
            'relation' => ['required', Rule::in(['Father', 'Husband'])],
            'relation_name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:100'],
            'mobile' => ['required', 'digits:10', 'unique:client_details,mobile'],
            'address' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:4096'],
        ], [
            'mobile.unique' => 'This mobile no is already registered. Please change Mobile No!',
            'mobile.digits' => 'Mobile number must be exactly 10 digits.',
        ]);

        // Legacy behaviour: random 6-digit password, sent to the client by SMS.
        $plainPassword = (string) random_int(100000, 999999);
        $baseName = trim($data['name']);

        ClientDetail::create([
            'name' => $data['name_prefix'].' '.$baseName,
            'email' => $data['email'] ?? '',
            'mobile' => $data['mobile'],
            'relation' => $data['relation'],
            'relation_name' => $data['relation_name'],
            'address' => $data['address'] ?? '',
            'image' => $request->hasFile('image') ? $this->storeClientImage($request->file('image')) : '',
            'password' => Hash::make($plainPassword),
            'status' => 'Active',
        ]);

        $smsSent = $sms->sendClientCredentials($data['mobile'], $baseName, $plainPassword);

        $message = 'Client has been added successfully! Login password: '.$plainPassword
            .($smsSent ? ' (sent by SMS).' : ' (SMS could not be sent, please share manually).');

        return redirect()->route('admin.clients.create')->with('success', $message);
    }

    public function checkMobile(Request $request): JsonResponse
    {
        $mobile = trim((string) $request->query('mobile', ''));
        $exists = $mobile !== '' && ClientDetail::withTrashed()->where('mobile', $mobile)->exists();

        return response()->json([
            'exists' => $exists,
            'message' => $exists ? 'This mobile no is already registered.' : '',
        ]);
    }

    private function storeClientImage(UploadedFile $file): string
    {
        $filename = now()->format('YmdHis').'_'.bin2hex(random_bytes(4)).'.'.strtolower($file->getClientOriginalExtension());
        $file->move(public_path('assets/client_images'), $filename);

        return $filename;
    }

    public function edit(ClientDetail $client): View
    {
        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, ClientDetail $client): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:100'],
            'mobile' => ['required', 'string', 'max:15', Rule::unique('client_details', 'mobile')->ignore($client->id)],
            'relation' => ['nullable', 'string', 'max:100'],
            'relation_name' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string'],
            'password' => ['nullable', 'string', 'min:4'],
            'status' => ['required', Rule::in(['Active', 'Blocked'])],
        ]);

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'] ?? '',
            'mobile' => $data['mobile'],
            'relation' => $data['relation'] ?? '',
            'relation_name' => $data['relation_name'] ?? '',
            'address' => $data['address'] ?? '',
            'status' => $data['status'],
        ];

        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $client->update($payload);

        return redirect()->route('admin.clients.index')->with('success', 'Client updated successfully.');
    }

    public function destroy(ClientDetail $client): RedirectResponse
    {
        $client->delete();

        return back()->with('success', 'Client deleted successfully.');
    }

    /**
     * Log in to the client portal as the selected client while preserving the admin session.
     */
    public function loginAs(Request $request, ClientDetail $client): RedirectResponse
    {
        if (! $client->isActive()) {
            return back()->with('error', 'This client account is blocked. Activate it first to view the client portal.');
        }

        Auth::guard('client')->login($client);
        $request->session()->regenerate();

        return redirect()->route('client.dashboard');
    }
}

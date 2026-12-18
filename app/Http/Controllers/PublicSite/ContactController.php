<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Http\Requests\PublicSite\StoreContactRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('public.contact-us');
    }

    public function store(StoreContactRequest $request): RedirectResponse
    {
        ContactMessage::create([
            'date' => now()->toDateString(),
            'name' => $request->validated('name'),
            'mobile' => $request->validated('mobile'),
            'subject' => $request->validated('subject') ?? '',
            'area' => $request->validated('area') ?? '0',
            'msg' => $request->validated('msg') ?? '',
            'status' => 'New',
        ]);

        return redirect()->route('public.contact')
            ->with('success', 'Your message has been sent successfully! We will contact you soon.');
    }
}

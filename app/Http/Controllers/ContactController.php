<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ContactController extends Controller
{
    public function index()
    {
        return Inertia::render('ContactMessages/Index', [
            'messages' => ContactMessage::latest()->get(),
        ]);
    }

    public function markAsRead(string $id)
    {
        $contactMessage = ContactMessage::findOrFail($id);

        $contactMessage->update([
            'is_read' => true,
        ]);

        return redirect()->route('contact-messages.index');
    }

    public function destroy(string $id)
    {
        $contactMessage = ContactMessage::findOrFail($id);
        $contactMessage->delete();

        return redirect()->route('contact-messages.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        ContactMessage::create($validated);

        return redirect()->route('home')
            ->with('success', 'Your message has been sent successfully!');
    }
}

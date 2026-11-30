<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ContactMessageService;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function __construct(
        protected ContactMessageService $contactMessageService
    ) {}

    public function index()
    {
        $messages = $this->contactMessageService->getPaginated(15);
        $unreadCount = $this->contactMessageService->getUnreadCount();

        return view('admin.contact-messages.index', compact('messages', 'unreadCount'));
    }

    public function show(int $id)
    {
        $message = $this->contactMessageService->getById($id);
        return view('admin.contact-messages.show', compact('message'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $request->validate([
            'status' => ['required', 'in:unread,read,replied'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $this->contactMessageService->updateStatus($id, $request->input('status'), $request->input('admin_notes'));

        return redirect()->back()->with('success', 'Inquiry status updated successfully.');
    }

    public function destroy(int $id)
    {
        $this->contactMessageService->delete($id);
        return redirect()->route('admin.contact-messages.index')->with('success', 'Inquiry deleted successfully.');
    }
}

<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Services\ContactMessageService;

class ContactController extends Controller
{
    public function __construct(
        protected ContactMessageService $contactMessageService
    ) {}

    public function store(ContactRequest $request)
    {
        $data = $request->validated();
        $data['ip_address'] = $request->ip();

        $this->contactMessageService->create($data);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => __('ui.success_message'),
            ]);
        }

        return redirect()->back()->with('success', __('ui.success_message') . '#consultation');
    }
}

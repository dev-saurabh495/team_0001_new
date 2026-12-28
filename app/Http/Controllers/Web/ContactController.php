<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display contact page.
     */
    public function index()
    {
        $contactSettings = [
            'email'   => config('contact.email'),
            'phone'   => config('contact.phone'),
            'address' => config('contact.address'),
        ];

        $socialLinks = [
            [
                'name' => 'Instagram',
                'url'  => config('contact.instagram'),
                'icon' => 'fa-brands fa-instagram',
            ],
            [
                'name' => 'YouTube',
                'url'  => config('contact.youtube'),
                'icon' => 'fa-brands fa-youtube',
            ],
            [
                'name' => 'Facebook',
                'url'  => config('contact.facebook'),
                'icon' => 'fa-brands fa-facebook-f',
            ],
            [
                'name' => 'LinkedIn',
                'url'  => config('contact.linkedin'),
                'icon' => 'fa-brands fa-linkedin-in',
            ],
        ];

        return view('Web.pages.contact', [
            'contactSettings' => $contactSettings,
            'socialLinks'     => $socialLinks,
            'pageTitle'       => __('contact.title'),
        ]);
    }

    /**
     * Store contact form submission.
     */
    public function submit(Request $request)
    {
        // Backend validation
        $validated = $request->validate(
            [
                'name' => [
                    'required',
                    'string',
                    'max:100',
                ],

                'email' => [
                    'required',
                    'email:rfc',
                    'max:150',
                ],

                'phone' => [
                    'nullable',
                    'string',
                    'regex:/^[0-9]{10}$/',
                ],

                'subject' => [
                    'required',
                    'string',
                    'max:50',
                ],

                'message' => [
                    'required',
                    'string',
                    'min:10',
                    'max:2000',
                ],
            ],
            [
                'name.required' => 'Please enter your name.',
                'email.required' => 'Please enter your email address.',
                'email.email' => 'Please enter a valid email address.',
                'phone.regex' => 'Phone number must be exactly 10 digits.',
                'subject.required' => 'Please enter the subject.',
                'message.required' => 'Please enter your message.',
                'message.min' => 'Message must contain at least 10 characters.',
                'message.max' => 'Message cannot exceed 2000 characters.',
            ]
        );

        // Save message in database
        ContactMessage::create([
            'name'       => trim($validated['name']),
            'email'      => strtolower(trim($validated['email'])),
            'phone'      => $validated['phone'] ?? null,
            'subject'    => trim($validated['subject']),
            'message'    => trim($validated['message']),
            'status'     => 'new',
        ]);

        // Backend success response
        return redirect()
            ->route('contact')
            ->with('success', __('contact.success_message'));
    }
}

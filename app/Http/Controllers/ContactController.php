<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }
    public function store(Request $request)
    {
        $request->validate([
            'email'   => 'required|email',
            'message' => 'required|string',
            // Contact form
            'name'           => 'nullable|string|max:255',
            'subject'        => 'nullable|string|max:255',
            // Quote form
            'first_name'     => 'nullable|string|max:255',
            'last_name'      => 'nullable|string|max:255',
            'middle_initial' => 'nullable|string|max:5',
            'business_name'  => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:50',
            'country'        => 'nullable|string|max:100',
            'region'         => 'nullable|string|max:100',
            'city'           => 'nullable|string|max:100',
            'postal_code'    => 'nullable|string|max:20',
            'position'       => 'nullable|string|max:100',
        ]);

        $to = env('MAIL_TO_ADDRESS', 'hello@omnico.com');

        // Build name from either contact form or quote form
        $fullName = $request->name
            ?? trim(($request->first_name ?? '') . ' ' . ($request->middle_initial ?? '') . ' ' . ($request->last_name ?? ''));

        $subject = $request->subject ?: 'New enquiry from ' . $fullName;

        // Build email body
        $body = "Name: {$fullName}\n";
        $body .= "Email: {$request->email}\n";

        if ($request->filled('business_name'))  $body .= "Business: {$request->business_name}\n";
        if ($request->filled('contact_number')) $body .= "Contact Number: {$request->contact_number}\n";
        if ($request->filled('position'))       $body .= "Position: {$request->position}\n";
        if ($request->filled('country'))        $body .= "Country: {$request->country}\n";
        if ($request->filled('region'))         $body .= "Region/Province: {$request->region}\n";
        if ($request->filled('city'))           $body .= "City: {$request->city}\n";
        if ($request->filled('postal_code'))    $body .= "Postal Code: {$request->postal_code}\n";

        $body .= "\nMessage:\n{$request->message}";

        try {
            Mail::raw($body, function ($message) use ($to, $subject, $request, $fullName) {
                $message->to($to)
                    ->subject($subject)
                    ->replyTo($request->email, $fullName);
            });
            return back()->with('success', 'Your message has been sent successfully. We will get back to you within one business day.');
        } catch (\Throwable $e) {
            return back()->withErrors([
                'email' => 'Unable to send the message right now. Please try again later.',
            ])->withInput();
        }
    }
}
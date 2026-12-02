<?php

namespace App\Http\Controllers;

use App\Mail\TripRequestReceived;
use App\Models\Accommodation;
use App\Models\Activity;
use App\Models\Tour;
use App\Models\TripRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Throwable;

class ContactController extends Controller
{
    /**
     * /contact-us: contact details and the booking request form.
     * ?tour=<slug> (or a tour title) pre-selects that tour in the form.
     */
    public function show(Request $request)
    {
        $tours = Tour::cards();
        $wanted = (string) $request->query('tour', '');

        $selected = $tours->firstWhere('slug', $wanted)
            ?? $tours->first(fn ($t) => strcasecmp($t['title'], $wanted) === 0);

        // ?stay=<slug> (accommodation) or ?activity=<slug>: mention it in the message and show it beside the form.
        $stay = Accommodation::cards()->firstWhere('slug', (string) $request->query('stay'));
        $activity = Activity::cards()->firstWhere('slug', (string) $request->query('activity'));

        $prefill = match (true) {
            (bool) $stay => "I would like to stay at {$stay['name']} (".config('accommodations.locations')[$stay['location']].').',
            (bool) $activity => "I'm interested in the {$activity['title']} activity (".config('activities.locations')[$activity['location']].').',
            default => '',
        };

        return view('contact', [
            'tours' => $tours,
            'selectedTour' => $selected,
            'selectedStay' => $stay,
            'selectedActivity' => $activity,
            'prefillMessage' => $prefill,
            'contact' => \App\Models\SitePage::content('contact'),
        ]);
    }

    /** Save a trip request from the contact page or the home page form. */
    public function store(Request $request)
    {
        $source = $request->input('source') === 'home' ? 'home' : 'contact';

        // Spam trap: real visitors never see or fill the "website" field.
        if (filled($request->input('website'))) {
            return $this->thanks($request->input('name'));
        }

        $tourSlugs = Tour::cards()->pluck('slug')->all();

        $validator = Validator::make($request->all(), [
            'tour' => ['nullable', Rule::in(array_merge($tourSlugs, ['custom']))],
            'interest' => ['nullable', Rule::in(config('contact.interests'))],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'country' => ['nullable', 'string', 'max:80'],
            'travel_date' => ['nullable', 'regex:/^\d{4}-\d{2}(-\d{2})?$/'],
            'days' => ['nullable', 'integer', 'min:1', 'max:60'],
            'adults' => ['nullable', 'integer', 'min:1', 'max:50'],
            'children' => ['nullable', 'integer', 'min:0', 'max:50'],
            'accommodation' => ['nullable', Rule::in(array_keys(config('contact.accommodation')))],
            'budget' => ['nullable', Rule::in(array_keys(config('contact.budgets')))],
            'message' => ['nullable', 'string', 'max:3000'],
        ], [
            'travel_date.regex' => 'Please choose a valid travel date.',
        ], [
            'travel_date' => 'travel date',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->to(url()->previous().($source === 'home' ? '#plan' : '#request'))
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();
        $tour = Tour::cards()->firstWhere('slug', $data['tour'] ?? null);

        $tripRequest = TripRequest::create([
            'tour_slug' => $tour['slug'] ?? null,
            'tour_title' => $tour['title'] ?? null,
            'interest' => $data['interest'] ?? null,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'country' => $data['country'] ?? null,
            'travel_date' => $data['travel_date'] ?? null,
            'days' => $data['days'] ?? null,
            'adults' => $data['adults'] ?? 1,
            'children' => $data['children'] ?? 0,
            'accommodation' => $data['accommodation'] ?? null,
            'budget' => $data['budget'] ?? null,
            'message' => $data['message'] ?? null,
            'source' => $source,
            'ip' => $request->ip(),
        ]);

        // Email the team. The request is already saved, so a mail problem must not lose it.
        if ($to = config('navigation.contact.email')) {
            try {
                Mail::to($to)->send(new TripRequestReceived($tripRequest));
            } catch (Throwable $e) {
                report($e);
            }
        }

        return $this->thanks($tripRequest->name);
    }

    private function thanks(?string $name)
    {
        return redirect()
            ->to(route('contact').'#request')
            ->with('request_sent', $name ?: 'there');
    }
}

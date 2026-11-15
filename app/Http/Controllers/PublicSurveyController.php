<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class PublicSurveyController extends Controller
{
    public function show($token)
    {
        $ticket = Ticket::where('token', $token)->firstOrFail();

        if ($ticket->status === 'Closed') {
            return view('public.survey-thanks', ['ticket' => $ticket]);
        }

        return view('public.survey', ['ticket' => $ticket]);
    }

    public function submit(Request $request, $token)
    {
        $ticket = Ticket::where('token', $token)->firstOrFail();

        $request->validate([
            'rating_kepuasan' => 'required|integer|min:1|max:5',
            'rating_respon' => 'required|integer|min:1|max:5',
            'rating_kualitas' => 'required|integer|min:1|max:5',
        ]);

        $ticket->update([
            'rating_kepuasan' => $request->rating_kepuasan,
            'rating_respon' => $request->rating_respon,
            'rating_kualitas' => $request->rating_kualitas,
            'status' => 'Closed',
            'work_date' => $ticket->work_date ?? now(),
        ]);

        return redirect()->route('public.survey.show', $token)->with('success', 'Terima kasih atas feedback Anda!');
    }
}

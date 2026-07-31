<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::latest()->paginate(10);
        return view('events.index', compact('events'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'jenis' => ['required', Rule::in(['3k', '5k', '10k', 'half_maraton', 'full_maraton'])],
            'description' => 'nullable|string',
            'date' => 'required|date|after:today',
            'location' => 'required|string|max:255',
            'kota' => ['required', Rule::in(['Jakarta', 'Yogyakarta', 'Semarang', 'Kendal', 'Probolinggo'])],
            'poster' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'max_participants' => 'required|integer|min:1',
            'registration_fee' => 'required|numeric|min:0',
            'status' => ['required', Rule::in(['draft', 'published', 'completed'])],
        ]);

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('events', 'public');
        }

        $data['slug'] = Str::slug($data['name']) . '-' . Str::random(5);
        $data['created_by'] = auth()->id();

        Event::create($data);

        return redirect()->route('events.index')->with('success', 'Event created successfully.');
    }

    public function show(Event $event)
    {
        $userRegistration = null;
        if (auth()->check()) {
            $userRegistration = $event->participants()->where('user_id', auth()->id())->first();
        }
        return view('events.show', compact('event', 'userRegistration'));
    }

    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'jenis' => ['required', Rule::in(['3k', '5k', '10k', 'half_maraton', 'full_maraton'])],
            'description' => 'nullable|string',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'kota' => ['required', Rule::in(['Jakarta', 'Yogyakarta', 'Semarang', 'Kendal', 'Probolinggo'])],
            'poster' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'max_participants' => 'required|integer|min:1',
            'registration_fee' => 'required|numeric|min:0',
            'status' => ['required', Rule::in(['draft', 'published', 'completed'])],
        ]);

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('events', 'public');
        }

        $event->update($data);

        return redirect()->route('events.index')->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('events.index')->with('success', 'Event deleted successfully.');
    }

    public function daftar(Request $request, Event $event)
    {
        if ($event->sisaKuota() <= 0) {
            return back()->withErrors(['Kuota penuh.']);
        }

        if ($event->participants()->where('user_id', auth()->id())->exists()) {
            return back()->withErrors(['Anda sudah terdaftar di event ini.']);
        }

        $data = $request->validate([
            'nik' => 'required|string|max:20|unique:participants,nik',
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'nomor_hp' => 'required|string|max:20',
            'jenis_kelamin' => ['required', Rule::in(['Laki-Laki', 'Perempuan'])],
            'ukuran_jersey' => ['required', Rule::in(['S', 'M', 'L', 'XL', 'XXL'])],
            'kode_kupon' => ['nullable', Rule::in(['D-10', 'D-20', 'D-50'])],
        ]);

        $data['event_id'] = $event->id;
        $data['user_id'] = auth()->id();

        $diskon = 0;
        if ($data['kode_kupon'] === 'D-10') $diskon = 10000;
        elseif ($data['kode_kupon'] === 'D-20') $diskon = 20000;
        elseif ($data['kode_kupon'] === 'D-50') $diskon = 50000;

        $data['harga_setelah_diskon'] = max(0, $event->registration_fee - $diskon);

        $participant = Participant::create($data);

        return redirect()->route('events.konfirmasi', [
            'event' => $event,
            'participant' => $participant,
        ])->with('success', 'Pendaftaran berhasil! Silakan lakukan pembayaran.');
    }

    public function konfirmasi(Event $event, Participant $participant)
    {
        if ($participant->user_id !== auth()->id()) {
            abort(403);
        }
        return view('events.konfirmasi', compact('event', 'participant'));
    }

    public function bayar(Event $event, Participant $participant)
    {
        if ($participant->user_id !== auth()->id()) {
            abort(403);
        }
        $participant->status_pembayaran = 'lunas';
        $participant->save();
        return redirect()->route('events.daftarSaya')->with('success', 'Pembayaran berhasil! Status: Lunas.');
    }

    public function daftarSaya()
    {
        $participations = Participant::where('user_id', auth()->id())->with('event')->latest()->get();
        return view('events.daftar-saya', compact('participations'));
    }

    public function batalkanPendaftaran(Participant $participant)
    {
        if ($participant->user_id !== auth()->id()) {
            abort(403);
        }
        $participant->delete();
        return redirect()->route('events.daftarSaya')->with('success', 'Pendaftaran dibatalkan.');
    }

    public function participants(Event $event)
    {
        $participants = $event->participants()->with('user')->latest()->get();
        return view('events.participants', compact('event', 'participants'));
    }

    public function participantDestroy(Participant $participant)
    {
        $participant->delete();
        return redirect()->back()->with('success', 'Peserta berhasil dihapus.');
    }

    public function participantToggleBayar(Participant $participant)
    {
        $participant->status_pembayaran = $participant->status_pembayaran === 'lunas' ? 'pending' : 'lunas';
        $participant->save();
        return redirect()->back()->with('success', 'Status pembayaran diubah.');
    }

    public function allParticipants()
    {
        $participants = Participant::with(['event', 'user'])->latest()->paginate(20);
        return view('events.semua-peserta', compact('participants'));
    }
}

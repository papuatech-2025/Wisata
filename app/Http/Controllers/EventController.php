<?php
// app/Http/Controllers/EventController.php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class EventController extends Controller
{
    public function event()
    {
        // Event yang akan datang (upcoming)
        $eventsUpcoming = Event::aktif()->upcoming()->orderBy('tanggal_mulai', 'asc')->get();
        
        // Event utama (bisa diatur berdasarkan urutan atau yang paling populer)
        $mainEvent = Event::aktif()->where('nama', 'like', '%Festival Lembah Baliem%')
                          ->orWhere('nama', 'like', '%Lembah Baliem%')
                          ->orderBy('tanggal_mulai', 'desc')
                          ->first();
        
        // Event lainnya (tidak termasuk yang sudah diambil sebagai main event)
        $eventsOther = Event::aktif()
                           ->where('id', '!=', $mainEvent->id ?? 0)
                           ->orderBy('tanggal_mulai', 'asc')
                           ->get();
        
        return view('Festival Wisata.event', compact('eventsUpcoming', 'mainEvent', 'eventsOther'));
    }

    /**
     * Detail Event
     */
    public function detail($slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        
        // Event terkait (event lain dengan tanggal berdekatan)
        $relatedEvents = Event::aktif()
                              ->where('id', '!=', $event->id)
                              ->where(function($query) use ($event) {
                                  $query->whereBetween('tanggal_mulai', [
                                      Carbon::parse($event->tanggal_mulai)->subDays(30),
                                      Carbon::parse($event->tanggal_selesai)->addDays(30)
                                  ]);
                              })
                              ->orderBy('tanggal_mulai', 'asc')
                              ->limit(3)
                              ->get();
        
        return view('Festival Wisata.detail', compact('event', 'relatedEvents'));
    }
}
<?php

namespace App\Http\Controllers;

use App\Http\Requests\TicketReplyStoreRequest;
use App\Http\Requests\TicketStoreRequest;
use App\Http\Resources\TicketReplyResource;
use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use App\Models\TicketReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Ticket::query();

            $query->orderBy('created_at', 'desc');

            if ($request->search) {
                $query->where(function ($q) use ($request) {
                    $q->where('title', 'like', '%' . $request->search . '%')
                        ->orWhere('description', 'like', '%' . $request->search . '%');
                });
            }

            if ($request->status) {
                $query->where('status', $request->status);
            }

            if ($request->priority) {
                $query->where('priority', $request->priority);
            }

            if (auth()->user()->role === 'user') {
                $query->where('user_id', auth()->user()->id);
            }

            $tickets = $query->get();

            return response()->json([
                'message' => 'Daftar tiket berhasil diambil',
                'data' => TicketResource::collection($tickets),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Terjadi kesalahan saat mengambil tiket',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function store(TicketStoreRequest $request)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try {
            $ticket = new Ticket();
            $ticket->user_id = auth()->user()->id;
            $ticket->code = 'TICK-' . strtoupper(uniqid());
            $ticket->title = $data['title'];
            $ticket->description = $data['description'];
            $ticket->priority = $data['priority'];
            $ticket->save();
            DB::commit();

            return response()->json([
                'message' => 'Ticket berhasil dibuat',
                'ticket' => new TicketResource($ticket),
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'error' => 'Terjadi kesalahan saat membuat tiket',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function show($code)
    {
        try {
            $ticket = Ticket::where('code', $code)->firstOrFail();

            if (!$ticket) {
                return response()->json([
                    'error' => 'Tiket tidak ditemukan',
                ], 404);
            }

            if (auth()->user()->role === 'user' && $ticket->user_id !== auth()->user()->id) {
                return response()->json([
                    'error' => 'Anda tidak memiliki akses ke tiket ini',
                ], 403);
            }

            return response()->json([
                'message' => 'Detail tiket berhasil diambil',
                'data' => new TicketResource($ticket),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Terjadi kesalahan saat mengambil detail tiket',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function storeReply(TicketReplyStoreRequest $request, $code)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try {
            $ticket = Ticket::where('code', $code)->firstOrFail();

            if (!$ticket) {
                return response()->json([
                    'error' => 'Tiket tidak ditemukan',
                ], 404);
            }

            if (auth()->user()->role === 'user' && $ticket->user_id !== auth()->user()->id) {
                return response()->json([
                    'error' => 'Anda tidak memiliki akses ke tiket ini',
                ], 403);
            }

            $ticketReply = new TicketReply();
            $ticketReply->ticket_id = $ticket->id;
            $ticketReply->user_id = auth()->user()->id;
            $ticketReply->content = $data['content'];
            $ticketReply->save();

            if (auth()->user()->role === 'admin') {
                $ticket->status = $data['status'];
                if ($data['status'] === 'resolved') {
                    $ticket->completed_at = now();
                }
                $ticket->save();
            }

            DB::commit();

            return response()->json([
                'message' => 'Balasan berhasil ditambahkan',
                'reply' => new TicketReplyResource($ticketReply),
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'error' => 'Terjadi kesalahan saat menambahkan balasan',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}

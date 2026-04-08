<?php

namespace App\Events;

use App\Models\Cotizacione;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CotizacionEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $cotizacion;
    public $message;
    public $response;

    /**
     * Create a new event instance.
     */
    public function __construct($cotizacion_id, $message)
    {
        $cotizacion = Cotizacione::find($cotizacion_id);                    
        $this->cotizacion = $cotizacion;
        $this->message = $message;
        $this->response = [
            'cotizacion' => $cotizacion,
            'message' => $message,
        ];
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('channel-cotizacion', $this->response),
        ];
    }
}

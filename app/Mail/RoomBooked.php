<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Model\RoomBooking;

class RoomBooked extends Mailable
{
    use Queueable, SerializesModels;

    public $room_booking;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(RoomBooking $room_booking = null)
    {
        $this->room_booking = $room_booking ?? RoomBooking::latest()->first();
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $address = config('mail.from.address');
        $name = config('mail.from.name');
        $subject = 'Room Booking Confirmation';

        return $this->markdown('emails.room_booked')
            ->from($address, $name)
            ->subject($subject)
            ->with([
                'room_booking' => $this->room_booking,
                'room_type' => $this->room_booking->room->room_type,
                'room' => $this->room_booking->room,
                'user' => $this->room_booking->user
            ]);
    }
}

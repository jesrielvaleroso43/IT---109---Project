@component('mail::message')
# Room Booking Confirmation

Dear {{ $user->first_name }} {{ $user->last_name }},

Your room booking has been confirmed. Here are your booking details:

**Room Type:** {{ $room_type->name }}  
**Room Number:** {{ $room->room_number }}  
**Arrival Date:** {{ \Carbon\Carbon::parse($room_booking->arrival_date)->format('F j, Y') }}  
**Departure Date:** {{ \Carbon\Carbon::parse($room_booking->departure_date)->format('F j, Y') }}  
**Total Cost:** {{ config('app.currency') }}{{ $room_booking->room_cost }}

@component('mail::button', ['url' => url('/dashboard/room/booking')])
View Booking Details
@endcomponent

Thank you for choosing our hotel!

Best regards,<br>
{{ config('app.name') }}
@endcomponent
